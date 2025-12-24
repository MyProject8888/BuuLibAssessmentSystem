<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Form;
use App\Models\Answer;
use App\Models\Role;
use App\Models\Response as ResponseModel;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SurveyController extends Controller
{
    /**
     * Ensure stored form status reflects current time/limit conditions.
     * Returns an array with participantsCount and limit and flags.
     */
    private function ensureFormStatusUpToDate($form)
    {
        try {
            $participantsCount = ResponseModel::where('Form_id', $form->Form_id)->count();
        } catch (\Exception $e) {
            $participantsCount = $form->Form_view_count ?? 0;
        }

        $limit = intval($form->Form_limit ?? 0);

        // Use local Thailand time for comparisons since DB will store local datetimes
        $nowLocal = Carbon::now('Asia/Bangkok');
        $closedByLimit = ($limit > 0) && ($participantsCount >= $limit);
        $closedByTime = false;
            if (!empty($form->Form_end_date)) {
            try {
                // DB now stores local Asia/Bangkok datetimes (no timezone offset).
                $rawEnd = $form->getAttributes()['Form_end_date'] ?? $form->Form_end_date;
                $end = Carbon::parse($rawEnd, 'Asia/Bangkok')->timezone('Asia/Bangkok');
                $closedByTime = $end->lte($nowLocal);
            } catch (\Exception $e) {
                $closedByTime = false;
            }
        }

        // Check whether the form's start date has arrived (auto-activate)
        $openedByStart = false;
        if (!empty($form->Form_start_date)) {
            try {
                $rawStart = $form->getAttributes()['Form_start_date'] ?? $form->Form_start_date;
                $start = Carbon::parse($rawStart, 'Asia/Bangkok')->timezone('Asia/Bangkok');
                $openedByStart = $start->lte($nowLocal);
            } catch (\Exception $e) {
                $openedByStart = false;
            }
        }

        // Persist state changes: auto-activate when start reached (unless already closed),
        // or auto-close when limit/end reached (only if currently active).
        try {
            // Auto-activate: if start time reached, and not already closed by end/limit,
            // and current status is not active, mark as active (1).
            if ($openedByStart && !($closedByLimit || $closedByTime) && ((int)($form->Form_status ?? 0) !== 1)) {
                $form->Form_status = 1; // mark as active
                $form->save();
            }

            // Auto-close: if closed by limit or time and currently active, mark inactive.
            if (($closedByLimit || $closedByTime) && ((int)($form->Form_status ?? 0) === 1)) {
                $form->Form_status = 0; // mark as inactive
                $form->save();
            }
        } catch (\Exception $e) {
            Log::warning('Failed to update form status for closure/activation: ' . $e->getMessage());
        }

        return [
            'participantsCount' => $participantsCount,
            'limit' => $limit,
            'closedByLimit' => $closedByLimit,
            'closedByTime' => $closedByTime,
        ];
    }

    public function create()
    {
    
        return view('Form/Create-survey');
  
    }

    public function accept(\Illuminate\Http\Request $request, $formId = null)
    {
        // Allow either a path parameter, named route parameter, query or session value for the form id
        $routeId = $request->route('id') ?? $request->route('formId') ?? null;
        $formId = $formId ?: $routeId ?: $request->query('form') ?: $request->session()->get('last_submitted_form');

        // Log incoming routing/params to help debug unexpected redirects
        try {
            Log::info('accept() called', [
                'param_formId' => $formId,
                'route_id' => $routeId,
                'query_form' => $request->query('form'),
                'session_last_submitted' => $request->session()->get('last_submitted_form'),
            ]);
        } catch (\Exception $e) {
            // ignore logging failures
        }

        // If we still don't have a form id, show role alert guidance instead of overview
        if (!$formId) {
            return redirect()->route('rolealert');
        }

        // Load form and refresh status (in case end time/limit closed it)
        $form = Form::find($formId);
        if ($form) {
            try { $this->ensureFormStatusUpToDate($form); } catch (\Exception $e) { Log::warning('Failed to refresh form status in accept(): '.$e->getMessage()); }
                // If form is closed (not active) decide whether to show success ('accept')
                // or the 'disabled' alert. Show 'accept' only when the current user/session
                // has actually just submitted (or the authenticated user has a response).
                if (((int)($form->Form_status ?? 0) !== 1)) {
                    $hasSubmitted = false;
                    try {
                        if (Auth::check()) {
                            $hasSubmitted = ResponseModel::where('Form_id', $form->Form_id)
                                ->where('User_id', Auth::user()->User_id)
                                ->exists();
                        } else {
                            $last = $request->session()->get('last_submitted_form');
                            $hasSubmitted = ($last && $last == $form->Form_id);
                        }
                    } catch (\Exception $e) {
                        $hasSubmitted = false;
                    }

                    if ($hasSubmitted) {
                        return view('Form.AlertPage.Alert', ['variant' => 'accept']);
                    }

                    return view('Form.AlertPage.Alert', ['variant' => 'disabled']);
            }
        }

        // Role restriction for accept page: if form has assigned roles, users without matching role
        // should be sent to rolealert (instead of overview)
        try {
            $assignedRoles = $form ? $form->roles->pluck('Role_id')->map(fn($v)=>intval($v))->toArray() : [];
        } catch (\Exception $e) {
            $assignedRoles = [];
        }
        if (!empty($assignedRoles)) {
            if (!Auth::check()) {
                return redirect()->route('rolealert', ['formId' => $formId]);
            }
            $userRoleId = intval(Auth::user()->Role_id ?? 0);
            if ($userRoleId === 0 || !in_array($userRoleId, $assignedRoles, true)) {
                return redirect()->route('rolealert', ['formId' => $formId]);
            }
        }

        // If user is authenticated, allow view only when they have a response for this form
            if (Auth::check()) {
                $userId = Auth::user()->User_id;
                $completed = ResponseModel::where('Form_id', $formId)
                    ->where('User_id', $userId)
                    ->exists();
                if (!$completed) {
                    return redirect()->route('rolealert', ['formId' => $formId]);
                }
            } else {
                // For guests allow only when session indicates they just submitted this form
                $last = $request->session()->get('last_submitted_form');
                if (!$last || $last != $formId) {
                    return redirect()->route('rolealert', ['formId' => $formId]);
                }
            }

        return view('Form.AlertPage.Alert', ['variant' => 'accept']);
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

            // Calculate stats before pagination
            $statsQuery = $query->clone();
            // We need to remove the order by for count query usually, but Laravel handles it.
            // However, if we have filters applied, we want the stats to reflect the filtered set?
            // The user interface shows "Total : X Items" and then breakdown.
            // If I filter by "Active", the breakdown shows Active(X), Pending(0), Inactive(0).
            // This matches the behavior of counting the result set.
            // So we can just count the filtered query.
            
            // Note: If the user wants to see global counts even when filtered, we would need a fresh query.
            // But based on previous analysis, the current implementation counts the filtered collection.
            // So we stick to that.

            $statusStats = $statsQuery->selectRaw('
                count(*) as total,
                sum(case when Form_status = 1 then 1 else 0 end) as active,
                sum(case when Form_status = 2 then 1 else 0 end) as pending,
                sum(case when Form_status != 1 and Form_status != 2 then 1 else 0 end) as inactive
            ')->first();

            $perPage = $request->input('per_page', 12);
            $forms = $query->paginate($perPage)->withQueryString();

            $surveys = $forms->through(function ($f) {
                $user = $f->user;
                // Blade expects either $survey->owner->name or $survey->owner_name
                $ownerName = optional($user)->User_name ?? null;
                $ownerObj = $ownerName ? (object) ['name' => $ownerName] : null;

                    // Update form status if end date or limit reached, and fetch participants/limit
                    $meta = $this->ensureFormStatusUpToDate($f);
                    $participantsCount = $meta['participantsCount'] ?? ($f->Form_view_count ?? 0);
                    $limitVal = $meta['limit'] ?? ($f->Form_limit ?? 0);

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
                            $raw = $f->getAttributes()['Form_start_date'] ?? $f->Form_start_date;
                            $dt = Carbon::parse($raw, 'Asia/Bangkok')->timezone('Asia/Bangkok');
                            $thaiMonths = [1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน', 5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม', 9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'];
                            $displayStart = $dt->format('d') . ' ' . ($thaiMonths[$dt->month] ?? '') . ' ' . ($dt->year + 543) . ' ' . $dt->format('H:i');
                        } catch (\Exception $e) {
                            $displayStart = $f->Form_start_date;
                        }
                    }

                    $displayCreated = null;
                    if (!empty($f->Form_create_at)) {
                        try {
                            $raw = $f->getAttributes()['Form_create_at'] ?? $f->Form_create_at;
                            $dt = Carbon::parse($raw, 'Asia/Bangkok')->timezone('Asia/Bangkok');
                            $thaiMonths = [1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน', 5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม', 9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'];
                            $displayCreated = $dt->format('d') . ' ' . ($thaiMonths[$dt->month] ?? '') . ' ' . ($dt->year + 543) . ' ' . $dt->format('H:i');
                        } catch (\Exception $e) {
                            $displayCreated = $f->Form_create_at;
                        }
                    }

                    $displayEnd = null;
                    if (!empty($f->Form_end_date)) {
                        try {
                            $raw = $f->getAttributes()['Form_end_date'] ?? $f->Form_end_date;
                            $dt = Carbon::parse($raw, 'Asia/Bangkok')->timezone('Asia/Bangkok');
                            $thaiMonths = [1 => 'มกราคม', 2 => 'กุมภาพันธ์', 3 => 'มีนาคม', 4 => 'เมษายน', 5 => 'พฤษภาคม', 6 => 'มิถุนายน', 7 => 'กรกฎาคม', 8 => 'สิงหาคม', 9 => 'กันยายน', 10 => 'ตุลาคม', 11 => 'พฤศจิกายน', 12 => 'ธันวาคม'];
                            $displayEnd = $dt->format('d') . ' ' . ($thaiMonths[$dt->month] ?? '') . ' ' . ($dt->year + 543) . ' ' . $dt->format('H:i');
                        } catch (\Exception $e) {
                            $displayEnd = $f->Form_end_date;
                        }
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
                        'limit' => $limitVal,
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

        return view('Form/List-survey', [
            'surveys' => $surveys,
            'total' => $statusStats->total ?? 0,
            'activeCount' => $statusStats->active ?? 0,
            'pendingCount' => $statusStats->pending ?? 0,
            'inactiveCount' => $statusStats->inactive ?? 0
        ]);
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

        // Validation: require title and at least one question with a non-empty label
        if (trim((string)$title) === '') {
            return response()->json([
                'error' => 'Title is required',
                'message' => 'กรุณาใส่ชื่อแบบประเมิน'
            ], 422);
        }

        // Helper to walk elements/pages and count question elements
        $totalQuestions = 0;
        $unlabeledQuestions = 0;

        $walkElements = function ($els) use (&$walkElements, &$totalQuestions, &$unlabeledQuestions) {
            if (!is_array($els)) return;
            foreach ($els as $el) {
                if (!is_array($el) && !is_object($el)) continue;
                $e = is_array($el) ? $el : (array) $el;

                $type = $e['type'] ?? $e['Type'] ?? null;
                $isHeading = $e['isHeading'] ?? $e['is_heading'] ?? false;
                $displayOnly = $e['displayOnly'] ?? $e['display_only'] ?? false;

                // Panel templates: treat templateElements as questions
                if ($type === 'paneldynamic') {
                    $tpl = $e['templateElements'] ?? $e['template_elements'] ?? [];
                    $walkElements($tpl);
                    continue;
                }

                // Skip headings and display-only elements
                if ($isHeading || $displayOnly) continue;

                // This counts as a question
                $totalQuestions++;

                $label = trim((string)($e['label'] ?? $e['Label'] ?? ''));
                if ($label === '') $unlabeledQuestions++;
            }
        };

        // Walk pages if provided, otherwise top-level elements
        if (!empty($formJson['pages']) && is_array($formJson['pages'])) {
            foreach ($formJson['pages'] as $p) {
                $els = $p['elements'] ?? $p['Elements'] ?? [];
                $walkElements($els);
            }
        } else {
            $walkElements($formJson['elements'] ?? []);
        }

        if ($totalQuestions < 1) {
            return response()->json([
                'error' => 'No questions',
                'message' => 'ต้องมีคำถามอย่างน้อย 1 ข้อ'
            ], 422);
        }

        if ($unlabeledQuestions > 0) {
            return response()->json([
                'error' => 'Unlabeled questions',
                'message' => "พบคำถามที่ยังไม่มีชื่อ จำนวน {$unlabeledQuestions} ข้อ กรุณากรอกชื่อคำถาม"
            ], 422);
        }

        // Use authenticated user if availablกกกกกe, otherwise fallback to 1
        $userId = Auth::check() ? Auth::user()->User_id : 1;

        // Set reasonable defaults for required columns in the existing schema
        // Determine numeric status to persist: frontend sends 'active' or 'draft'
        $statusStr = strtolower($payload['status'] ?? ($request->input('status') ?? 'draft'));
        $statusNum = ($statusStr === 'active') ? 1 : 2; // 1 = active, 2 = draft/pending

        // Normalize incoming dates:
        // - If client provided startDate/endDate parse them; otherwise default start to current Thailand time and end to null (open-ended).
        // - Store datetimes as local Asia/Bangkok values in DB so they match the user's selection.
        $startDate = null;
        if (isset($payload['startDate']) && trim((string)($payload['startDate'] ?? '')) !== '') {
            try {
                // Payload may include an offset (e.g. 2025-12-22T10:00:00+07:00). Parse it and
                // convert to Asia/Bangkok so the stored value shows the same hour the user selected.
                $dt = Carbon::parse($payload['startDate'])->timezone('Asia/Bangkok');
                $startDate = $dt->format('Y-m-d H:i:s');
            } catch (\Exception $e) {
                $startDate = Carbon::now('Asia/Bangkok')->format('Y-m-d H:i:s');
            }
        } else {
            // default to current Thailand time
            $startDate = Carbon::now('Asia/Bangkok')->format('Y-m-d H:i:s');
        }

        $endDate = null;
        if (array_key_exists('endDate', $payload)) {
            $endDateRaw = $payload['endDate'];
            if ($endDateRaw === null || trim((string)$endDateRaw) === '') {
                $endDate = null;
            } else {
                try {
                    $dt = Carbon::parse($endDateRaw)->timezone('Asia/Bangkok');
                    $endDate = $dt->format('Y-m-d H:i:s');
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

        // Attach roles to the form based on payload 'role'.
        // Accepts: single Role_id (int), Role_name (string), array of ids/names, or 'all'.
        $roleInput = $payload['role'] ?? ($request->input('role') ?? null);
        try {
            if ($roleInput !== null && strtolower((string)$roleInput) !== 'all') {
                $roleIds = [];
                if (is_array($roleInput)) {
                    foreach ($roleInput as $r) {
                        if (is_numeric($r)) {
                            $role = Role::find(intval($r));
                        } else {
                            $role = Role::where('Role_name', $r)->first();
                        }
                        if ($role) $roleIds[] = $role->Role_id;
                    }
                } else {
                    // single value
                    if (is_numeric($roleInput)) {
                        $role = Role::find(intval($roleInput));
                    } else {
                        $role = Role::where('Role_name', $roleInput)->first();
                    }
                    if ($role) $roleIds[] = $role->Role_id;
                }

                if (!empty($roleIds)) {
                    $form->roles()->sync(array_values(array_unique($roleIds)));
                }
            } else {
                // 'all' or null => ensure no role restriction (detach any existing)
                $form->roles()->detach();
            }
        } catch (\Exception $e) {
            Log::warning('Failed to sync form roles: ' . $e->getMessage());
        }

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

        // Ensure status is current (may change if end date reached or limit hit)
        try {
            $meta = $this->ensureFormStatusUpToDate($form);
        } catch (\Exception $e) {
            Log::warning('Failed to refresh form status: ' . $e->getMessage());
            $meta = null;
        }

        // If form is closed in DB, redirect to accept (show closed/accept page)
        if (((int)($form->Form_status ?? 0) !== 1)) {
            return redirect()->route('accept', ['formId' => $id]);
        }

        // If the current user already submitted this form, redirect to the Accept page
        try {
            // Role restriction: if the form has assigned roles, only users with matching Role_id may take it.
            // If no roles are assigned (empty pivot), the form is open to everyone.
            try {
                // use loaded relation (safer) and cast to ints
                $assignedRoles = $form->roles->pluck('Role_id')->map(fn($v) => intval($v))->toArray();
            } catch (\Exception $e) {
                $assignedRoles = [];
            }
            if (!empty($assignedRoles)) {
                if (!Auth::check()) {
                    Log::info('Survey access blocked: unauthenticated user for form with role restrictions', ['form' => $id, 'assigned' => $assignedRoles]);
                    return redirect()->route('rolealert', ['formId' => $id]);
                }
                $userRoleId = intval(Auth::user()->Role_id ?? 0);
                if ($userRoleId === 0 || !in_array($userRoleId, $assignedRoles, true)) {
                    Log::info('Survey access blocked: user role not permitted', ['form' => $id, 'assigned' => $assignedRoles, 'user_role' => $userRoleId]);
                    return redirect()->route('rolealert', ['formId' => $id]);
                }
            }

            if (Auth::check()) {
                $userId = Auth::user()->User_id;
                $already = ResponseModel::where('Form_id', $id)->where('User_id', $userId)->exists();
                if ($already) {
                    return redirect()->route('accept', ['formId' => $id]);
                }
            } else {
                // Guests are allowed to take the survey multiple times — do not redirect based on session.
            }
        } catch (\Exception $e) {
            // If checking fails, allow normal flow (don't block access)
            Log::warning('Failed to check existing responses for redirection: ' . $e->getMessage());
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

        // If user is authenticated use their id. If guest, generate transient guest identifier
        if (Auth::check()) {
            $userId = Auth::user()->User_id;
            $guestIdentifier = null;
        } else {
            $userId = null;
            // Do NOT create or reuse a persistent guest User record.
            // Store a transient guest identifier so responses can be tied to a guest string.
            $guestIdentifier = 'guest' . Str::random(8); // e.g. guestAb3X9kQ1
        }

        // Ensure form still open before saving answers
        try {
            $form = Form::find($id);
            if ($form) {
                try { $this->ensureFormStatusUpToDate($form); } catch (\Exception $e) { Log::warning('Failed to refresh form status in submit(): '.$e->getMessage()); }
                if (((int)($form->Form_status ?? 0) !== 1)) {
                    $acceptUrl = route('accept', ['formId' => $id]);
                    return response()->json([
                        'success' => false,
                        'message' => 'แบบประเมินนี้ปิดไม่รับคำตอบแล้ว',
                        'accept_url' => $acceptUrl
                    ], 409);
                }
            }
        } catch (\Exception $e) {
            // continue (fail-safe: allow submit if status check fails)
            Log::warning('Status check before submit failed: ' . $e->getMessage());
        }

        try {
            DB::beginTransaction();

            $response = ResponseModel::create([
                'User_id' => $userId,
                'Form_id' => $id,
                'Time' => now(),
                'guest_identifier' => $guestIdentifier ?? null,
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

            // After saving response, re-evaluate form status (may close if limit reached)
            try {
                $form = Form::find($id);
                if ($form) {
                    $this->ensureFormStatusUpToDate($form);
                }
            } catch (\Exception $e) {
                Log::warning('Failed to refresh form status after submit: ' . $e->getMessage());
            }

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

    /**
     * Show a role alert page when a user is not permitted to access a form.
     */
    public function rolealert($formId = null)
    {
        $form = null;
        try {
            if ($formId) $form = Form::find($formId);
        } catch (\Exception $e) {
            $form = null;
        }

        return view('Form.AlertPage.Alert', ['variant' => 'role', 'form' => $form]);
    }
}