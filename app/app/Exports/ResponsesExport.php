<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\Form;

class ResponsesExport implements FromArray, WithHeadings
{
    protected $form;

    public function __construct(Form $form)
    {
        $this->form = $form;
    }

    /**
     * Build a 2D array for export (rows)
     */
    public function array(): array
    {
        $form = $this->form;
        $json = $form->Form_json ?? [];

        // collect question order and labels
        $questions = [];
        $walk = function ($els) use (&$walk, &$questions) {
            if (!is_array($els)) return;
            foreach ($els as $el) {
                $e = is_array($el) ? $el : (array)$el;
                $type = $e['type'] ?? $e['Type'] ?? null;
                $isHeading = $e['isHeading'] ?? $e['is_heading'] ?? false;
                $displayOnly = $e['displayOnly'] ?? $e['display_only'] ?? false;
                if ($type === 'paneldynamic') {
                    $tpl = $e['templateElements'] ?? $e['template_elements'] ?? [];
                    $walk($tpl);
                    continue;
                }
                if ($isHeading || $displayOnly) continue;
                $id = $e['id'] ?? null;
                $label = $e['label'] ?? $e['title'] ?? $id;
                // fall back to generated key when missing
                if (!$id) $id = 'idx_' . count($questions);
                $questions[] = ['id' => $id, 'label' => $label];
            }
        };

        if (!empty($json['pages']) && is_array($json['pages'])) {
            foreach ($json['pages'] as $p) {
                $els = $p['elements'] ?? $p['Elements'] ?? [];
                $walk($els);
            }
        } else {
            $walk($json['elements'] ?? []);
        }

        // Headings: Response_id, submitted_at (Bangkok), guest_identifier, then question labels
        $headings = array_merge(['Response_id', 'Submitted_at', 'guest_identifier'], array_map(fn($q) => $q['label'] ?? $q['id'], $questions));

        $rows = [];

        $responses = $form->responses()->with('answers')->get();
        foreach ($responses as $resp) {
            $answerRecord = $resp->answers->first();
            $decoded = [];
            if ($answerRecord) {
                $txt = $answerRecord->Answer_text ?? '';
                $decoded = @json_decode($txt, true);
                if (!is_array($decoded)) $decoded = [];
            }

            $submitted = null;
            try {
                $submitted = $resp->Time ? $resp->Time->setTimezone('Asia/Bangkok')->format('Y-m-d H:i:s') : '';
            } catch (\Exception $e) {
                $submitted = $resp->Time ? (string)$resp->Time : '';
            }

            $row = [$resp->Response_id, $submitted, $resp->guest_identifier ?? ''];

            foreach ($questions as $q) {
                $val = $decoded[$q['id']] ?? '';
                if (is_array($val)) {
                    // join arrays with | separator
                    $row[] = implode(' | ', array_map(function($v){ return is_scalar($v) ? (string)$v : json_encode($v, JSON_UNESCAPED_UNICODE); }, $val));
                } elseif (is_object($val)) {
                    $row[] = json_encode($val, JSON_UNESCAPED_UNICODE);
                } else {
                    $row[] = (string)$val;
                }
            }

            $rows[] = $row;
        }

        // Prepend headings as required by FromArray consumers? For FromArray we only return data rows. Headings implemented separately.
        return $rows;
    }

    public function headings(): array
    {
        $json = $this->form->Form_json ?? [];
        $questions = [];
        $walk = function ($els) use (&$walk, &$questions) {
            if (!is_array($els)) return;
            foreach ($els as $el) {
                $e = is_array($el) ? $el : (array)$el;
                $type = $e['type'] ?? $e['Type'] ?? null;
                $isHeading = $e['isHeading'] ?? $e['is_heading'] ?? false;
                $displayOnly = $e['displayOnly'] ?? $e['display_only'] ?? false;
                if ($type === 'paneldynamic') {
                    $tpl = $e['templateElements'] ?? $e['template_elements'] ?? [];
                    $walk($tpl);
                    continue;
                }
                if ($isHeading || $displayOnly) continue;
                $id = $e['id'] ?? null;
                $label = $e['label'] ?? $e['title'] ?? $id;
                if (!$id) $id = 'idx_' . count($questions);
                $questions[] = ['id' => $id, 'label' => $label];
            }
        };
        if (!empty($json['pages']) && is_array($json['pages'])) {
            foreach ($json['pages'] as $p) {
                $els = $p['elements'] ?? $p['Elements'] ?? [];
                $walk($els);
            }
        } else {
            $walk($json['elements'] ?? []);
        }

        return array_merge(['Response_id', 'Submitted_at', 'guest_identifier'], array_map(fn($q) => $q['label'] ?? $q['id'], $questions));
    }
}
