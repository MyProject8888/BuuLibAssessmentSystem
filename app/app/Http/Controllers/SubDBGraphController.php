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

        // Helper: normalize an option entry into a string label
        $normalizeOption = function ($opt) {
            if (is_string($opt) || is_numeric($opt)) return (string)$opt;
            if (is_array($opt)) {
                // common array structures: ['value' => 'x', 'text' => 'Label'] or indexed
                if (isset($opt['text'])) return (string)$opt['text'];
                if (isset($opt['label'])) return (string)$opt['label'];
                if (isset($opt['value'])) return (string)$opt['value'];
                // fallback to first element
                return (string)reset($opt);
            }
            if (is_object($opt)) {
                if (isset($opt->text)) return (string)$opt->text;
                if (isset($opt->label)) return (string)$opt->label;
                if (isset($opt->value)) return (string)$opt->value;
                return (string)json_encode($opt);
            }
            return '';
        };

        // Recursive traversal: collect question-like elements, tracking parent panel context
        // When questions are inside panels, answers are stored with keys like: panelId_instanceIndex_questionId
        $collectElements = function ($elements, $parentPanelId = null, $pageNum = 1) use (&$collectElements, &$questions, $normalizeOption) {
            foreach ($elements as $el) {
                $type = $el['type'] ?? null;
                $id = $el['id'] ?? null;
                if (!$type) continue;

                // If the element is a panel-like container, recurse into its child elements
                if (in_array($type, ['panel', 'paneldynamic', 'page'])) {
                    // For paneldynamic, also check templateElements
                    $childs = $el['elements'] ?? $el['items'] ?? $el['templateElements'] ?? [];
                    if (is_array($childs) && !empty($childs)) {
                        // Pass the panel ID as parent context for nested questions
                        $panelId = $id ?: $parentPanelId;
                        $collectElements($childs, $panelId, $pageNum);
                    }
                    continue;
                }

                // only include elements that can be summarized as options or ratings/boolean/ranking
                $include = in_array($type, ['radio','checkbox','select','multiselect','rating','boolean','ranking']);
                if (!$include) continue;

                // ensure we have an id; some builders may nest without explicit ids (skip those)
                if (!$id) continue;

                $opts = [];
                // Survey definitions may use 'options' or 'choices'
                if (isset($el['options']) && is_array($el['options']) && count($el['options']) > 0) {
                    foreach ($el['options'] as $o) $opts[] = $normalizeOption($o);
                } elseif (isset($el['choices']) && is_array($el['choices']) && count($el['choices']) > 0) {
                    foreach ($el['choices'] as $o) $opts[] = $normalizeOption($o);
                } elseif ($type === 'rating') {
                    $start = isset($el['start']) ? (int)$el['start'] : 1;
                    $max = isset($el['max']) ? (int)$el['max'] : ($start + 4);
                    for ($i = $start; $i <= $max; $i++) $opts[] = (string)$i;
                } elseif ($type === 'boolean') {
                    $opts[] = ($el['trueLabel'] ?? ($el['labelTrue'] ?? 'ใช่'));
                    $opts[] = ($el['falseLabel'] ?? ($el['labelFalse'] ?? 'ไม่ใช่'));
                } elseif ($type === 'ranking') {
                    // Ranking uses choices or options as the items to rank
                    if (isset($el['choices']) && is_array($el['choices'])) {
                        foreach ($el['choices'] as $o) $opts[] = $normalizeOption($o);
                    } elseif (isset($el['options']) && is_array($el['options'])) {
                        foreach ($el['options'] as $o) $opts[] = $normalizeOption($o);
                    }
                }

                $questions[] = [
                    'id' => $id,
                    'label' => isset($el['label']) ? (is_array($el['label']) ? ($el['label']['text'] ?? $id) : $el['label']) : $id,
                    'type' => $type,
                    'options' => array_values(array_filter($opts, function($v){ return $v !== ''; })),
                    'parentPanelId' => $parentPanelId, // Track parent panel for answer matching
                    'page' => $pageNum,                // 1-based page index (for "หน้าที่ : N" display)
                ];
            }
        };

        // collect question-like elements from pages (pages may contain elements and panels)
        foreach ($pages as $pageIndex => $page) {
            $elements = $page['elements'] ?? $page['questions'] ?? [];
            if (is_array($elements) && !empty($elements)) $collectElements($elements, null, $pageIndex + 1);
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

            // Get the parent panel ID if this question is inside a panel
            $parentPanelId = $qMeta['parentPanelId'] ?? null;
            $questionType = $qMeta['type'] ?? '';

            // For boolean type, create a mapping from stored values to display labels
            // Boolean stores "true"/"false" but displays custom labels like "ใช่"/"ไม่ใช่"
            $booleanMap = [];
            if ($questionType === 'boolean' && count($labels) >= 2) {
                $booleanMap['true'] = $labels[0];  // trueLabel
                $booleanMap['false'] = $labels[1]; // falseLabel
                $booleanMap['1'] = $labels[0];     // Also map "1" to trueLabel
                $booleanMap['0'] = $labels[1];     // Also map "0" to falseLabel
            }

            // Fetch answers for this form
            $answers = Answer::whereIn('Response_id', function($q) use ($form) {
                $q->select('Response_id')->from('Response')->where('Form_id', $form->Form_id);
            })->get();

            foreach ($answers as $ans) {
                $text = $ans->Answer_text ?? '';
                if (empty($text)) continue;
                $decoded = @json_decode($text, true);
                if (!is_array($decoded)) continue;

                // Try to find the answer value - check multiple key formats:
                // 1. Direct key: questionId (for questions not in panels)
                // 2. Panel-prefixed keys: panelId_0_questionId, panelId_1_questionId, etc. (for questions inside panels)
                $foundValues = [];
                
                // Check direct key first
                if (array_key_exists($questionId, $decoded)) {
                    $foundValues[] = $decoded[$questionId];
                }
                
                // Check for panel-prefixed keys (panelId_instanceIndex_questionId pattern)
                // This matches keys like: panel1_0_q_radio, panel1_1_q_radio, etc.
                foreach ($decoded as $key => $value) {
                    // Match pattern: {anything}_{digit(s)}_{questionId}
                    // Or: {panelId}_{digit(s)}_{questionId}
                    if (preg_match('/^(.+)_(\d+)_' . preg_quote($questionId, '/') . '$/', $key, $matches)) {
                        $foundValues[] = $value;
                    }
                    // Also match if the key ends with the questionId (simpler pattern)
                    elseif (str_ends_with($key, '_' . $questionId) && $key !== $questionId) {
                        $foundValues[] = $value;
                    }
                }

                // Process all found values
                foreach ($foundValues as $val) {
                    // Ranking answers are stored as JSON string of ordered labels (e.g. ["Dog","Cat","Bunny"])
                    // Or may be stored as array of numeric indices (e.g. [1,2,3] or ["1","2","3"])
                    // Decode them back to array so we can count each label correctly
                    if ($questionType === 'ranking') {
                        if (is_string($val) && $val !== '' && $val !== '[]') {
                            $decodedRank = json_decode($val, true);
                            if (is_array($decodedRank)) {
                                $val = $decodedRank;
                            }
                        }
                        // Hotfix: Map numeric indices to actual option labels from form definition
                        // คำตอบอาจเก็บเป็นตัวเลข (1,2,3) หรือ index (0,1,2) ให้ map กลับไปเป็นชื่อ option จริง
                        if (is_array($val) && !empty($labels)) {
                            $mappedVal = [];
                            foreach ($val as $v) {
                                $vStr = (string)$v;
                                // ถ้าเป็นตัวเลขและไม่ตรงกับ labels ที่มีอยู่ ให้ลอง map
                                if (is_numeric($vStr) && !in_array($vStr, $labels, true)) {
                                    $idx = intval($vStr);
                                    // Try 1-based index first (common: option 1, 2, 3)
                                    if ($idx >= 1 && $idx <= count($labels)) {
                                        $mappedVal[] = $labels[$idx - 1];
                                    }
                                    // Try 0-based index
                                    elseif ($idx >= 0 && $idx < count($labels)) {
                                        $mappedVal[] = $labels[$idx];
                                    } else {
                                        // ใช้ค่าเดิมถ้า map ไม่ได้
                                        $mappedVal[] = $vStr;
                                    }
                                } else {
                                    // ไม่ใช่ตัวเลข หรือตัวเลขที่ตรงกับ labels อยู่แล้ว
                                    $mappedVal[] = $vStr;
                                }
                            }
                            $val = $mappedVal;
                        }
                    }

                    // normalize values: arrays (checkbox/multiselect/ranking), single values
                    if (is_array($val)) {
                        // สำหรับ Ranking: คำนวณคะแนนตามลำดับ
                        // อันดับ 1 (index 0) = 1 คะแนน
                        // อันดับ 2 (index 1) = 1/2 = 0.5 คะแนน
                        // อันดับ n = 1/n คะแนน
                        if ($questionType === 'ranking') {
                            foreach ($val as $position => $v) {
                                $vStr = (string)$v;
                                // คำนวณคะแนน: อันดับ 1 = 1, อันดับ 2 = 0.5, อันดับ 3 = 0.33...
                                $rank = $position + 1; // position เริ่มที่ 0 แต่ rank เริ่มที่ 1
                                $score = 1 / $rank;
                                
                                if (array_key_exists($vStr, $counts)) {
                                    $counts[$vStr] += $score;
                                } else {
                                    $counts[$vStr] = $score;
                                }
                            }
                        } else {
                            // สำหรับ checkbox/multiselect: นับจำนวนครั้งปกติ
                            foreach ($val as $v) {
                                $vStr = (string)$v;
                                // Apply boolean mapping if applicable
                                if (!empty($booleanMap) && isset($booleanMap[$vStr])) {
                                    $vStr = $booleanMap[$vStr];
                                }
                                if (array_key_exists($vStr, $counts)) $counts[$vStr]++;
                                else $counts[$vStr] = ($counts[$vStr] ?? 0) + 1;
                            }
                        }
                    } else {
                        $vStr = (string)$val;
                        // Apply boolean mapping if applicable
                        if (!empty($booleanMap) && isset($booleanMap[$vStr])) {
                            $vStr = $booleanMap[$vStr];
                        }
                        if (array_key_exists($vStr, $counts)) $counts[$vStr]++;
                        else $counts[$vStr] = ($counts[$vStr] ?? 0) + 1;
                    }
                }
            }

            // Ranking: ใช้ key จากคำตอบจริง (หลัง map ถ้ามี) เป็น labels โดยตรง
            // เพื่อให้ชื่อ item ที่ผู้สร้างแบบประเมินกำหนดมาแสดงเป็นชื่อแกนกราฟ
            if ($questionType === 'ranking') {
                // ปัดทศนิยมให้ 2 ตำแหน่งเพื่อความสวยงาม
                foreach ($counts as $k => $v) {
                    $counts[$k] = round($v, 2);
                }
                $labels = array_keys($counts);
            } elseif (empty($labels)) {
                // If no predefined labels (e.g., freeform), derive labels from observed keys
                $labels = array_keys($counts);
            }

            $chart['labels'] = array_values($labels);
            $chart['data'] = array_map(function($l) use ($counts) { return $counts[$l] ?? 0; }, $chart['labels']);
        }

        return response()->json(['questions' => $questions, 'chart' => $chart]);
    }
}
