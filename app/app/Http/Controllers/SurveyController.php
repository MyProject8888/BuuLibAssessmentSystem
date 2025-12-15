<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Form;
use App\Models\Answer;
use App\Models\Response as ResponseModel;
use Illuminate\Support\Facades\Auth;

class SurveyController extends Controller
{
    public function create()
    {
        return view('Form/Create-survey');
    }

    public function accept()
    {
        return view('Form/Accept');
    }
   

    public function list()
    {
        // Load forms from DB and normalize fields expected by the blade
        try {
            $forms = Form::with('user')->orderBy('Form_create_at', 'desc')->get();
            $surveys = $forms->map(function ($f) {
                $user = $f->user;
                // Blade expects either $survey->owner->name or $survey->owner_name
                $ownerName = optional($user)->User_name ?? null;
                $ownerObj = $ownerName ? (object) ['name' => $ownerName] : null;

                $arr = [
                    'id' => $f->Form_id,
                    'title' => $f->Form_name,
                    'status' => ($f->Form_status == 1 ? 'active' : 'inactive'),
                    'created_at' => $f->Form_create_at,
                    'end_date' => $f->Form_end_date,
                    'participants_count' => $f->Form_view_count,
                    'owner' => $ownerObj,
                    'owner_name' => $ownerName,
                ];
                return (object) $arr;
            });
        } catch (\Exception $e) {
            // If DB is not available, fall back to empty collection and log error
            \Log::error('Failed to load forms: ' . $e->getMessage());
            $surveys = collect([]);
        }

        return view('Form/List-survey', ['surveys' => $surveys]);
    }

    /**
     * Store a survey design into the database (minimal required fields).
     */
    public function store(Request $request)
    {
        $payload = $request->json()->all();

        $title = $payload['title'] ?? ($request->input('title') ?? 'Untitled Survey');
        $description = $payload['description'] ?? ($request->input('description') ?? '');
        $pages = $payload['pages'] ?? ($request->input('pages') ?? null);
        $elements = $payload['elements'] ?? ($request->input('elements') ?? null);

        // Compose JSON structure to store
        $formJson = [
            'title' => $title,
            'description' => $description,
            'pages' => $pages,
            'elements' => $elements,
        ];

        // Use authenticated user if available, otherwise fallback to 1
        $userId = Auth::check() ? Auth::user()->User_id : 1;

        // Set reasonable defaults for required columns in the existing schema
        $form = Form::create([
            'Form_name' => $title,
            'Form_status' => 1,
            'Form_limit' => intval($payload['limit'] ?? 0),
            'Form_start_date' => $payload['startDate'] ?? now(),
            'Form_end_date' => $payload['endDate'] ?? now(),
            'Form_create_at' => now(),
            'User_id' => $userId,
            'Form_view_count' => 0,
            'Form_json' => $formJson,
        ]);

        return response()->json(['id' => $form->Form_id], 201);
    }

    /**
     * Show survey for respondents (take survey).
     * Loads the saved JSON from `Form_json` if available and passes it to the view.
     */
    public function take($id)
    {
        $form = Form::find($id);
        if (!$form) {
            abort(404);
        }

        // If Form_json exists and is an array, use it. Otherwise build a minimal structure.
        $json = $form->Form_json;
        if (!is_array($json) || empty($json)) {
            $json = [
                'title' => $form->Form_name ?? 'Untitled Survey',
                'description' => '',
                'pages' => [
                    [
                        'name' => 'หน้าที่ 1',
                        'elements' => []
                    ]
                ]
            ];
        }

        return view('Form.Form', ['survey' => $json, 'formModel' => $form]);
    }

    /**
     * Submit a completed survey (save response + answers).
     * Accepts JSON body like: { answers: [ { question_id: 1, answer: '...' }, ... ] }
     */
    public function submit(Request $request, $id)
    {
        $payload = $request->json()->all() ?: $request->all();
        $answers = $payload['answers'] ?? $payload['responses'] ?? [];

        $userId = Auth::check() ? Auth::user()->User_id : null;

        try {
            DB::beginTransaction();

            $response = ResponseModel::create([
                'User_id' => $userId,
                'Form_id' => $id,
                'Time' => now(),
            ]);

            foreach ($answers as $ans) {
                // original identifier from client (may be string like 'q_u0zkcq1ie')
                $qidRaw = $ans['question_id'] ?? $ans['questionId'] ?? $ans['Question_id'] ?? null;

                // DB expects integer Question_id; only cast when numeric
                $questionId = null;
                if (is_numeric($qidRaw)) {
                    // safe integer value
                    $questionId = (int) $qidRaw;
                }

                if (isset($ans['answer'])) {
                    $answerValue = $ans['answer'];
                } elseif (isset($ans['value'])) {
                    $answerValue = $ans['value'];
                } elseif (isset($ans['Answer_text'])) {
                    $answerValue = $ans['Answer_text'];
                } else {
                    $answerValue = $ans;
                }

                // Normalize answer text: if array or object store JSON, otherwise string
                if (is_array($answerValue) || is_object($answerValue)) {
                    $answerText = json_encode($answerValue, JSON_UNESCAPED_UNICODE);
                } else {
                    $answerText = (string) $answerValue;
                }

                // If question id is non-numeric, include the original key in the stored JSON
                if ($questionId === null) {
                    // store a JSON blob with the client question key and the answer
                    $store = [
                        'question_key' => $qidRaw,
                        'answer' => (is_array($answerValue) || is_object($answerValue)) ? $answerValue : $answerText,
                    ];
                    $answerTextToStore = json_encode($store, JSON_UNESCAPED_UNICODE);
                } else {
                    $answerTextToStore = $answerText;
                }

                Answer::create([
                    'Response_id' => $response->Response_id,
                    'Question_id' => $questionId,
                    'Answer_text' => $answerTextToStore,
                ]);
            }

            DB::commit();

            return response()->json(['success' => true, 'response_id' => $response->Response_id], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Failed to save response: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to save response', 'exception' => $e->getMessage()], 500);
        }
    }
}