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
                $type = strtolower($e['type'] ?? $e['Type'] ?? '');
                $isHeading = $e['isHeading'] ?? $e['is_heading'] ?? false;
                $displayOnly = $e['displayOnly'] ?? $e['display_only'] ?? false;
                
                // Handle paneldynamic - process template elements
                if ($type === 'paneldynamic') {
                    $tpl = $e['templateElements'] ?? $e['template_elements'] ?? [];
                    $walk($tpl);
                    continue;
                }
                
                // Handle panel - process nested elements but skip the panel itself
                if ($type === 'panel') {
                    $nested = $e['elements'] ?? $e['Elements'] ?? [];
                    $walk($nested);
                    continue;
                }
                
                if ($isHeading || $displayOnly) continue;
                
                // SurveyJS uses 'name' as the primary key for answers
                $name = $e['name'] ?? null;
                $id = $e['id'] ?? null;
                $label = $e['label'] ?? $e['title'] ?? $name ?? $id;
                
                // Prefer 'name' as it's what SurveyJS uses for answer keys
                $key = $name ?? $id;
                if (!$key) $key = 'idx_' . count($questions);
                
                $questions[] = ['id' => $key, 'name' => $name, 'originalId' => $id, 'label' => $label];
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

        // Headings: Response_id, submitted_at (Bangkok), guest_identifier, ip_address, then question labels
        $headings = array_merge(['Response_id', 'Submitted_at', 'guest_identifier', 'ip_address'], array_map(fn($q) => $q['label'] ?? $q['id'], $questions));

        $rows = [];
        $runningIndex = 1; // ลำดับคำตอบภายในแบบประเมินนี้ (เริ่มที่ 1)

        // helper: find values from decoded answers that match question keys
        // Handles paneldynamic keys like "panelId_0_questionId" by checking if key ends with or contains questionId
        $findAnswerValue = function ($decoded, array $possibleKeys) {
            if (!is_array($decoded) || empty($decoded)) {
                return null;
            }
            
            $results = [];
            
            foreach ($decoded as $answerKey => $answerValue) {
                foreach ($possibleKeys as $qKey) {
                    if (!$qKey) continue;
                    
                    // Exact match
                    if ($answerKey === $qKey) {
                        $results[] = $answerValue;
                        break;
                    }
                    
                    // Paneldynamic pattern: key ends with _questionId or contains _questionId_
                    // e.g., "q_lonmcs6ks_0_q_sdb9hohnj" should match "q_sdb9hohnj"
                    if (str_ends_with($answerKey, '_' . $qKey) || str_contains($answerKey, '_' . $qKey . '_')) {
                        $results[] = $answerValue;
                        break;
                    }
                }
            }
            
            return $results;
        };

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

            // ใช้ลำดับรันภายในไฟล์ export แทน Response_id จากตาราง
            // เพื่อลดความสับสน และให้เริ่มนับใหม่ทุกแบบประเมิน
            $row = [$runningIndex, $submitted, $resp->guest_identifier ?? '', $resp->ip_address ?? ''];

            foreach ($questions as $q) {
                // Try to find the answer by multiple possible keys (name, id, originalId)
                $possibleKeys = array_values(array_unique(array_filter([
                    $q['id'] ?? null,
                    $q['name'] ?? null,
                    $q['originalId'] ?? null,
                ], function ($v) {
                    return $v !== null && $v !== '';
                })));

                $matches = $findAnswerValue($decoded, $possibleKeys);

                if (count($matches) === 0) {
                    $val = null;
                } elseif (count($matches) === 1) {
                    $val = $matches[0];
                } else {
                    // multiple values (e.g., panel rows) -> treat as array
                    // Filter out any values that look like question IDs (start with q_)
                    $filteredMatches = array_filter($matches, function($v) {
                        if (!is_string($v)) return true;
                        // Skip values that look like question keys
                        return !preg_match('/^q_[a-z0-9]+(_\d+_q_[a-z0-9]+)?$/i', $v);
                    });
                    $val = count($filteredMatches) > 0 ? array_values($filteredMatches) : $matches;
                }

                // Handle null values - just show "null" without any ID
                if ($val === null) {
                    $row[] = 'null';
                } elseif (is_array($val)) {
                    // Filter out nulls and question ID patterns, join with | separator
                    $filtered = array_filter(array_map(function($v){ 
                        if ($v === null) return null;
                        if (is_string($v) && preg_match('/^q_[a-z0-9]+(_\d+_q_[a-z0-9]+)?$/i', $v)) return null;
                        return is_scalar($v) ? (string)$v : json_encode($v, JSON_UNESCAPED_UNICODE); 
                    }, $val), function($v) { return $v !== null; });
                    
                    $row[] = count($filtered) > 0 ? implode(' | ', $filtered) : 'null';
                } elseif (is_object($val)) {
                    $row[] = json_encode($val, JSON_UNESCAPED_UNICODE);
                } else {
                    // Check if value looks like a question ID
                    if (is_string($val) && preg_match('/^q_[a-z0-9]+(_\d+_q_[a-z0-9]+)?$/i', $val)) {
                        $row[] = 'null';
                    } else {
                        $row[] = (string)$val;
                    }
                }
            }

            $rows[] = $row;
            $runningIndex++;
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
                $type = strtolower($e['type'] ?? $e['Type'] ?? '');
                $isHeading = $e['isHeading'] ?? $e['is_heading'] ?? false;
                $displayOnly = $e['displayOnly'] ?? $e['display_only'] ?? false;
                
                // Handle paneldynamic - process template elements
                if ($type === 'paneldynamic') {
                    $tpl = $e['templateElements'] ?? $e['template_elements'] ?? [];
                    $walk($tpl);
                    continue;
                }
                
                // Handle panel - process nested elements but skip the panel itself
                if ($type === 'panel') {
                    $nested = $e['elements'] ?? $e['Elements'] ?? [];
                    $walk($nested);
                    continue;
                }
                
                if ($isHeading || $displayOnly) continue;
                
                // SurveyJS uses 'name' as the primary key for answers
                $name = $e['name'] ?? null;
                $id = $e['id'] ?? null;
                $label = $e['label'] ?? $e['title'] ?? $name ?? $id;
                
                $key = $name ?? $id;
                if (!$key) $key = 'idx_' . count($questions);
                
                $questions[] = ['id' => $key, 'label' => $label];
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

        return array_merge(['Response_id', 'Submitted_at', 'guest_identifier', 'ip_address'], array_map(fn($q) => $q['label'] ?? $q['id'], $questions));
    }
}
