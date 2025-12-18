<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Form;
use App\Models\Answer;
use App\Models\Response as ResponseModel;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SurveyController extends Controller
{
    public function create()
    {
        return view('Form/Create-survey');
    }

    public function accept(\Illuminate\Http\Request $request, $formId = null)
    {
        // Allow either a path parameter or query/session value for the form id
        $formId = $formId ?: $request->query('form') ?: $request->session()->get('last_submitted_form');

        // If we still don't have a form id, deny access
        if (!$formId) {
            return redirect()->route('overview');
        }

        // If user is authenticated, allow view only when they have a response for this form
        if (\Illuminate\Support\Facades\Auth::check()) {
            $userId = \Illuminate\Support\Facades\Auth::user()->User_id;
            $completed = ResponseModel::where('Form_id', $formId)
                ->where('User_id', $userId)
                ->exists();
            if (!$completed) {
                return redirect()->route('overview');
            }
        } else {
            // For guests allow only when session indicates they just submitted this form
            $last = $request->session()->get('last_submitted_form');
            if (!$last || $last != $formId) {
                return redirect()->route('overview');
            }
        }

        return view('Form/Accept');
    }
   

    public function list(\Illuminate\Http\Request $request)
    {
        // Load forms from DB and normalize fields expected by the blade
        try {
            $query = Form::with('user');

            // Filtering: owner, status, and free-text search
            $filter = $request->query('filter');
            if ($filter === 'mine' && \Illuminate\Support\Facades\Auth::check()) {
                $query->where('User_id', \Illuminate\Support\Facades\Auth::user()->User_id);
            }

            // Status filter (semantic values: active, pending, inactive)
            $statusFilter = $request->query('status');
            if ($statusFilter) {
                $sf = strtolower($statusFilter);
                if ($sf === 'active') {
                    $query->where('Form_status', 1);
                } elseif ($sf === 'pending') {
                    $query->where('Form_status', 2);
                } elseif ($sf === 'inactive') {
                    $query->whereNotIn('Form_status', [1, 2]);
                }
            }

            // Free-text search: match form name or owner's name
            $search = trim((string) $request->query('q', ''));
            if ($search !== '') {
                $term = '%' . str_replace('%', '\\%', $search) . '%';
                $query->where(function ($q) use ($term) {
                    $q->where('Form_name', 'like', $term)
                        ->orWhereHas('user', function ($uq) use ($term) {
                            $uq->where('User_name', 'like', $term);
                        });
                });
            }
            // Sorting
            $sort = $request->query('sort');
            if ($sort === 'participants') {
                $query->orderBy('Form_view_count', 'desc');
            } elseif ($sort === 'newest' || !$sort) {
                $query->orderBy('Form_create_at', 'desc');
            } elseif ($sort === 'oldest') {
                $query->orderBy('Form_create_at', 'asc');
            } else {
                $query->orderBy('Form_create_at', 'desc');
            }

            $forms = $query->get();
            $surveys = $forms->map(function ($f) {
                $user = $f->user;
                // Blade expects either $survey->owner->name or $survey->owner_name
                $ownerName = optional($user)->User_name ?? null;
                $ownerObj = $ownerName ? (object) ['name' => $ownerName] : null;

                    // Map numeric Form_status to semantic status strings used by blade
                    $status = 'inactive';
                    if (isset($f->Form_status)) {
                        // 1 = active, 2 = draft/pending, anything else = inactive
                        if ((int) $f->Form_status === 1) $status = 'active';
                        elseif ((int) $f->Form_status === 2) $status = 'pending';
                        else $status = 'inactive';
                    }

                    // Prepare display dates in Thailand timezone
                    $displayStart = null;
                    if (!empty($f->Form_start_date)) {
                        try {
                            $displayStart = Carbon::parse($f->Form_start_date)->timezone('Asia/Bangkok')->format('d/m/Y H:i');
                        } catch (\Exception $e) {
                            $displayStart = $f->Form_start_date;
                        }
                    }

                    $displayCreated = null;
                    if (!empty($f->Form_create_at)) {
                        try {
                            $displayCreated = Carbon::parse($f->Form_create_at)->timezone('Asia/Bangkok')->format('d/m/Y H:i');
                        } catch (\Exception $e) {
                            $displayCreated = $f->Form_create_at;
                        }
                    }

                    $displayEnd = null;
                    if (!empty($f->Form_end_date)) {
                        try {
                            $displayEnd = Carbon::parse($f->Form_end_date)->timezone('Asia/Bangkok')->format('d/m/Y H:i');
                        } catch (\Exception $e) {
                            $displayEnd = $f->Form_end_date;
                        }
                    }

                    // Real participants count: number of responses saved for this form
                    try {
                        $participantsCount = ResponseModel::where('Form_id', $f->Form_id)->count();
                    } catch (\Exception $e) {
                        // If counting fails, fall back to stored view count
                        $participantsCount = $f->Form_view_count ?? 0;
                    }

                    $arr = [
                        'id' => $f->Form_id,
                        'title' => $f->Form_name,
                        'status' => $status,
                        // Prefer explicit start_date, fall back to created_at
                        'start_date' => $displayStart ?? $displayCreated ?? '-',
                        'created_at' => $displayCreated ?? '-',
                        'end_date' => $displayEnd ?? '-',
                        'participants_count' => $participantsCount,
                        'owner' => $ownerObj,
                        'owner_name' => $ownerName,
                    ];
                return (object) $arr;
            });
        } catch (\Exception $e) {
            // If DB is not available, fall back to empty collection and log error
            Log::error('Failed to load forms: ' . $e->getMessage());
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
        // Determine numeric status to persist: frontend sends 'active' or 'draft'
        $statusStr = strtolower($payload['status'] ?? ($request->input('status') ?? 'draft'));
        $statusNum = ($statusStr === 'active') ? 1 : 2; // 1 = active, 2 = draft/pending

        // Normalize incoming dates:
        // - If client provided startDate/endDate parse them; otherwise default start to current Thailand time and end to null (open-ended).
        // - Store datetimes in UTC so DB is consistent.
        $startDate = null;
        if (isset($payload['startDate']) && trim((string)($payload['startDate'] ?? '')) !== '') {
            try {
                $startDate = Carbon::parse($payload['startDate'])->timezone('UTC')->toDateTimeString();
            } catch (\Exception $e) {
                $startDate = Carbon::now('Asia/Bangkok')->timezone('UTC')->toDateTimeString();
            }
        } else {
            // default to current Thailand time
            $startDate = Carbon::now('Asia/Bangkok')->timezone('UTC')->toDateTimeString();
        }

        $endDate = null;
        if (array_key_exists('endDate', $payload)) {
            $endDateRaw = $payload['endDate'];
            if ($endDateRaw === null || trim((string)$endDateRaw) === '') {
                $endDate = null;
            } else {
                try {
                    $endDate = Carbon::parse($endDateRaw)->timezone('UTC')->toDateTimeString();
                } catch (\Exception $e) {
                    $endDate = null;
                }
            }
        } else {
            $endDate = null;
        }

        $form = Form::create([
            'Form_name' => $title,
            'Form_status' => $statusNum,
            'Form_limit' => intval($payload['limit'] ?? 0),
            'Form_start_date' => $startDate,
            'Form_end_date' => $endDate,
            'Form_create_at' => now(),
            'User_id' => $userId,
            'Form_view_count' => 0,
            'Form_json' => $formJson,
        ]);

        $url = route('Form.users', $form->Form_id);
        return response()->json(['id' => $form->Form_id, 'url' => $url], 201);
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

            // Save last submitted form id in session so accept page can validate guest submissions
            session(['last_submitted_form' => $id]);

            // Always return JSON for submissions. Include a redirect URL so non-AJAX clients
            // or frontend code can navigate to the Accept page without receiving HTML here.
            $acceptUrl = route('accept', ['formId' => $id]);
            return response()->json([
                'success' => true,
                'response_id' => $response->Response_id,
                'accept_url' => $acceptUrl
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to save response: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to save response', 'exception' => $e->getMessage()], 500);
        }
    }
}