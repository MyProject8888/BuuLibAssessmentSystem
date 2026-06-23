<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Form;
use App\Models\Answer;

class SubDBGraphController extends Controller
{
    /** Free-text element types (single line / multi line). */
    private const TEXT_TYPES = ['text', 'textarea'];

    /** Element types that can be summarized into a chart. */
    private const CHARTABLE = ['radio', 'checkbox', 'select', 'multiselect', 'rating', 'boolean', 'ranking', 'text', 'textarea'];

    /**
     * Return questions metadata and chart data for a given form.
     *
     * JSON: {
     *   questions: [{id, label, type, options:[], parentPanelId, page}, ...],
     *   chart: { questionId, labels:[], data:[] }          // ชนิดตัวเลือก
     *   chart: { questionId, labels:[], data:[], responses:[], total } // ชนิด text/textarea
     * }
     */
    public function graph(Request $request, $uuid)
    {
        $form = Form::where('Form_uuid', $uuid)->first();
        if (!$form && ctype_digit((string)$uuid)) {
            $form = Form::where('Form_id', (int)$uuid)->first();
        }
        if (!$form) {
            return response()->json(['error' => 'Form not found'], 404);
        }

        // Collect chartable questions from every page (panels are walked recursively).
        $questions = [];
        foreach (($form->Form_json['pages'] ?? []) as $i => $page) {
            $this->collect((array)($page['elements'] ?? $page['questions'] ?? []), $questions, null, $i + 1);
        }

        $questionId = $request->query('questionId') ?: ($questions[0]['id'] ?? null);
        $meta = collect($questions)->firstWhere('id', $questionId);

        return response()->json([
            'questions' => $questions,
            'chart' => $this->buildChart($form, $questionId, $meta),
        ]);
    }

    /**
     * Recursively collect chartable questions, recording panel + page context.
     * Questions inside panels are answered under keys like: panelId_index_questionId.
     */
    private function collect(array $elements, array &$out, $panelId, int $page): void
    {
        foreach ($elements as $el) {
            $type = $el['type'] ?? null;
            $id = $el['id'] ?? null;
            if (!$type) continue;

            if (in_array($type, ['panel', 'paneldynamic', 'page'], true)) {
                $childs = $el['elements'] ?? $el['items'] ?? $el['templateElements'] ?? [];
                if (!empty($childs)) {
                    $this->collect((array)$childs, $out, $id ?: $panelId, $page);
                }
                continue;
            }

            if (!$id || !in_array($type, self::CHARTABLE, true)) continue;

            $label = $el['label'] ?? $id;
            $out[] = [
                'id' => $id,
                'label' => is_array($label) ? ($label['text'] ?? $id) : $label,
                'type' => $type,
                'options' => $this->options($el),
                'parentPanelId' => $panelId,
                'page' => $page,
            ];
        }
    }

    /** Derive the option labels for a question element. */
    private function options(array $el): array
    {
        $raw = $el['options'] ?? $el['choices'] ?? [];

        if (!$raw && $el['type'] === 'rating') {
            $start = (int)($el['start'] ?? 1);
            $raw = range($start, (int)($el['max'] ?? $start + 4));
        } elseif (!$raw && $el['type'] === 'boolean') {
            $raw = [
                $el['trueLabel'] ?? $el['labelTrue'] ?? 'ใช่',
                $el['falseLabel'] ?? $el['labelFalse'] ?? 'ไม่ใช่',
            ];
        }

        $opts = array_map([$this, 'optionLabel'], (array)$raw);
        return array_values(array_filter($opts, fn($v) => $v !== ''));
    }

    /** Normalize a single option entry (string, array or object) into a string label. */
    private function optionLabel($opt): string
    {
        if (is_array($opt)) {
            return (string)($opt['text'] ?? $opt['label'] ?? $opt['value'] ?? reset($opt));
        }
        if (is_object($opt)) {
            return (string)($opt->text ?? $opt->label ?? $opt->value ?? json_encode($opt));
        }
        return (string)$opt;
    }

    /** Build labels/data for the selected question by tallying every answer. */
    private function buildChart(Form $form, $questionId, $meta): array
    {
        $chart = ['questionId' => $questionId, 'labels' => [], 'data' => []];
        if (!$questionId) return $chart;

        $type = $meta['type'] ?? '';

        // Free-text: return the raw list of answers + a frequency tally.
        if (in_array($type, self::TEXT_TYPES, true)) {
            return $this->buildTextChart($form, $questionId);
        }

        $labels = $meta['options'] ?? [];
        $counts = array_fill_keys($labels, 0);

        // Boolean is stored as true/false (or 1/0) but displayed with custom labels.
        $boolMap = [];
        if ($type === 'boolean' && count($labels) >= 2) {
            $boolMap = ['true' => $labels[0], '1' => $labels[0], 'false' => $labels[1], '0' => $labels[1]];
        }

        foreach ($this->answers($form) as $ans) {
            $decoded = json_decode($ans->Answer_text ?? '', true);
            if (!is_array($decoded)) continue;

            foreach ($this->valuesFor($decoded, $questionId) as $val) {
                $type === 'ranking'
                    ? $this->tallyRanking($val, $labels, $counts)
                    : $this->tally($val, $boolMap, $counts);
            }
        }

        // Ranking/freeform questions take their labels from the observed answers.
        if ($type === 'ranking') {
            $counts = array_map(fn($v) => round($v, 2), $counts);
            $labels = array_keys($counts);
        } elseif (!$labels) {
            $labels = array_keys($counts);
        }

        $chart['labels'] = array_values($labels);
        $chart['data'] = array_map(fn($l) => $counts[$l] ?? 0, $chart['labels']);
        return $chart;
    }

    /**
     * Build the result payload for a free-text question (text/textarea).
     *
     * ทำอะไร: รวบรวมคำตอบข้อความทั้งหมด แล้วจัดกลุ่มคำตอบที่เหมือน/คล้ายกัน
     * ขั้นตอน:
     *   1) ดึงคำตอบที่ไม่ว่างของคำถามนี้จากทุก Response → $responses
     *   2) จัดกลุ่ม (cluster) คำตอบที่ normalize แล้วเหมือนกัน หรือคล้ายกัน >= 80%
     *   3) เรียงกลุ่มจากจำนวนมาก→น้อย
     * คืนค่า:
     *   - labels/data : ตัวแทนแต่ละกลุ่ม + จำนวนในกลุ่ม (ฝั่ง JS ใช้ทำกราฟโหมด Group)
     *   - responses   : คำตอบดิบทั้งหมด (ฝั่ง JS ใช้แสดงรายการโหมด List)
     */
    private function buildTextChart(Form $form, string $questionId): array
    {
        $responses = [];

        foreach ($this->answers($form) as $ans) {
            $decoded = json_decode($ans->Answer_text ?? '', true);
            if (!is_array($decoded)) continue;

            foreach ($this->valuesFor($decoded, $questionId) as $val) {
                foreach (is_array($val) ? $val : [$val] as $v) {
                    $v = trim((string)$v);
                    if ($v !== '') $responses[] = $v;
                }
            }
        }

        // จัดกลุ่มคำตอบที่ "เหมือน/คล้าย" กัน: normalize แล้วเทียบความคล้าย (>= 80%)
        $clusters = [];                           // [ ['label','norm','count'], ... ]
        foreach ($responses as $r) {
            $norm = $this->normalizeText($r);
            $hit  = null;
            foreach ($clusters as $i => $c) {
                if ($c['norm'] === $norm) { $hit = $i; break; }
                similar_text($c['norm'], $norm, $pct);
                if ($pct >= 80) { $hit = $i; break; }
            }
            if ($hit === null) {
                $clusters[] = ['label' => $r, 'norm' => $norm, 'count' => 1];
            } else {
                $clusters[$hit]['count']++;
            }
        }

        usort($clusters, fn($a, $b) => $b['count'] <=> $a['count']);

        return [
            'questionId' => $questionId,
            'labels'     => array_column($clusters, 'label'), // ตัวแทนของแต่ละกลุ่ม (เรียงตามจำนวน)
            'data'       => array_column($clusters, 'count'), // จำนวนคำตอบในกลุ่ม
            'responses'  => $responses,                       // คำตอบทั้งหมด (สำหรับโหมด List)
            'total'      => count($responses),
        ];
    }

    /** Normalize text for similarity grouping: lower-case, collapse spaces, strip punctuation. */
    private function normalizeText(string $s): string
    {
        $s = mb_strtolower(trim($s));
        $s = preg_replace('/\s+/u', ' ', $s);
        return preg_replace('/[[:punct:]]/u', '', $s) ?? $s;
    }

    /** All answers belonging to the given form. */
    private function answers(Form $form)
    {
        return Answer::whereIn('Response_id', function ($q) use ($form) {
            $q->select('Response_id')->from('Response')->where('Form_id', $form->Form_id);
        })->get();
    }

    /**
     * Values for a question within one decoded answer: the direct key plus any
     * panel-prefixed keys (panelId_index_questionId).
     */
    private function valuesFor(array $decoded, string $questionId): array
    {
        $values = [];
        if (array_key_exists($questionId, $decoded)) {
            $values[] = $decoded[$questionId];
        }
        foreach ($decoded as $key => $value) {
            if ($key !== $questionId && str_ends_with($key, '_' . $questionId)) {
                $values[] = $value;
            }
        }
        return $values;
    }

    /** Count a non-ranking value (single value or checkbox/multiselect array). */
    private function tally($val, array $boolMap, array &$counts): void
    {
        foreach (is_array($val) ? $val : [$val] as $v) {
            $v = (string)$v;
            $v = $boolMap[$v] ?? $v;
            $counts[$v] = ($counts[$v] ?? 0) + 1;
        }
    }

    /**
     * Score a ranking value. Answers may arrive as a JSON string and as numeric
     * indices, so decode + map back to real labels, then weight by position:
     * rank 1 = 1, rank 2 = 0.5, rank n = 1/n.
     */
    private function tallyRanking($val, array $labels, array &$counts): void
    {
        if (is_string($val) && $val !== '' && $val !== '[]') {
            $decoded = json_decode($val, true);
            if (is_array($decoded)) $val = $decoded;
        }

        if (!is_array($val)) {
            $v = (string)$val;
            $counts[$v] = ($counts[$v] ?? 0) + 1;
            return;
        }

        foreach (array_values($val) as $pos => $v) {
            $v = $labels ? $this->mapRankIndex((string)$v, $labels) : (string)$v;
            $counts[$v] = ($counts[$v] ?? 0) + 1 / ($pos + 1);
        }
    }

    /** Map a numeric ranking index (1-based or 0-based) back to its option label. */
    private function mapRankIndex(string $v, array $labels): string
    {
        if (!is_numeric($v) || in_array($v, $labels, true)) return $v;
        $idx = (int)$v;
        if ($idx >= 1 && $idx <= count($labels)) return $labels[$idx - 1];
        if ($idx >= 0 && $idx < count($labels)) return $labels[$idx];
        return $v;
    }
}
