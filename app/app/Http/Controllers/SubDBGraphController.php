<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Form;
use App\Models\Answer;
use App\Models\Response as ResponseModel;

class SubDBGraphController extends Controller
{
    /**
     * Return questions metadata and pie chart data for a given form.
     *
     * Response JSON:
     * {
     *   questions: [{id,label,type,options:[]}, ...],
     *   chart: { questionId, labels: [], data: [] }
     * }
     */
    public function graph(Request $request, $uuid)
    {
        // load form by uuid (or numeric id)
        $form = Form::where('Form_uuid', $uuid)->first();
        if (!$form && ctype_digit((string)$uuid)) {
            $form = Form::where('Form_id', intval($uuid))->first();
        }
        if (!$form) {
            return response()->json(['error' => 'Form not found'], 404);
        }

        $formJson = $form->Form_json ?? [];
        $pages = $formJson['pages'] ?? [];

        $questions = [];
        // collect question-like elements from pages
        foreach ($pages as $page) {
            $elements = $page['elements'] ?? [];
            foreach ($elements as $el) {
                $type = $el['type'] ?? null;
                $id = $el['id'] ?? null;
                if (!$id || !$type) continue;

                // only include elements that can be summarized as options
                $include = in_array($type, ['radio','checkbox','select','multiselect','rating','boolean']);
                if (!$include) continue;

                $opts = [];
                if (isset($el['options']) && is_array($el['options'])) {
                    $opts = $el['options'];
                } elseif ($type === 'rating') {
                    $start = isset($el['start']) ? (int)$el['start'] : 1;
                    $max = isset($el['max']) ? (int)$el['max'] : ($start + 4);
                    for ($i = $start; $i <= $max; $i++) $opts[] = (string)$i;
                } elseif ($type === 'boolean') {
                    $opts[] = ($el['trueLabel'] ?? 'ใช่');
                    $opts[] = ($el['falseLabel'] ?? 'ไม่ใช่');
                }

                $questions[] = [
                    'id' => $id,
                    'label' => $el['label'] ?? $id,
                    'type' => $type,
                    'options' => $opts,
                ];
            }
        }

        // choose questionId to produce chart for
        $questionId = $request->query('questionId') ?: ($questions[0]['id'] ?? null);

        $chart = ['questionId' => $questionId, 'labels' => [], 'data' => []];
        if ($questionId) {
            // Initialize counts by options (if available)
            $qMeta = null;
            foreach ($questions as $q) if ($q['id'] === $questionId) { $qMeta = $q; break; }

            $labels = $qMeta['options'] ?? [];
            $counts = [];
            foreach ($labels as $lab) $counts[$lab] = 0;

            // Fetch answers for this form
            $answers = Answer::whereIn('Response_id', function($q) use ($form) {
                $q->select('Response_id')->from('Response')->where('Form_id', $form->Form_id);
            })->get();

            foreach ($answers as $ans) {
                $text = $ans->Answer_text ?? '';
                if (empty($text)) continue;
                $decoded = @json_decode($text, true);
                if (!is_array($decoded)) continue;

                if (!array_key_exists($questionId, $decoded)) continue;
                $val = $decoded[$questionId];

                // normalize values: arrays (checkbox/multiselect), single values
                if (is_array($val)) {
                    foreach ($val as $v) {
                        $vStr = (string)$v;
                        if (array_key_exists($vStr, $counts)) $counts[$vStr]++;
                        else $counts[$vStr] = ($counts[$vStr] ?? 0) + 1;
                    }
                } else {
                    $vStr = (string)$val;
                    if (array_key_exists($vStr, $counts)) $counts[$vStr]++;
                    else $counts[$vStr] = ($counts[$vStr] ?? 0) + 1;
                }
            }

            // If no predefined labels (e.g., freeform), derive labels from observed keys
            if (empty($labels)) {
                $labels = array_keys($counts);
            }

            $chart['labels'] = array_values($labels);
            $chart['data'] = array_map(function($l) use ($counts) { return $counts[$l] ?? 0; }, $chart['labels']);
        }

        return response()->json(['questions' => $questions, 'chart' => $chart]);
    }
}
