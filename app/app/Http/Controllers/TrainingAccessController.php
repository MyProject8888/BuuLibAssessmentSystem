<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class TrainingAccessController extends Controller
{

    public function verify(Request $request, $form, string $uuid)
    {
        $data = $request->query('data');
        $sig  = $request->query('sig');

        if (!$data || !$sig) {
            abort(403, 'This form is only accessible via Training System');
        }

        $secret = env('CROSS_SYSTEM_SECRET');

        if (!hash_equals(
            hash_hmac('sha256', $data, $secret),
            (string) $sig
        )) {
            abort(403, 'Invalid training link signature.');
        }

        [$enrollmentId] = explode('|', $data);

        if (!$enrollmentId) {
            abort(403, 'Invalid enrollment data.');
        }

        $status = $this->checkEnrollmentStatus($enrollmentId);
        // เช็คว่า ถ้าระบบประเมินมีการ login อยู่ แล้วได้ลิงค์มา ต้องเป็นของ user คนเดียวกัน
        $this->checkEmail($status);

        if (!$status['success']) {
            // dd($status);
            abort(403, 'Enrollment: ' . ($status['msg'] ?? 'Invalid'));
        }
        // ทำแบบประเมินแล้ว
        if ($status['evaluated']) {
            // dd($status);
            // return view('Form.AlertPage.Alert', ['variant' => 'accept']);
            return $status;
        }

        session([
            'enrollment_for_form_' . $form->Form_id => $enrollmentId
        ]);
        return $status;
    }

    public function checkEnrollmentStatus(string $enrollmentId): array
    {
        // ติดต่อระบบ TMS เพื่อตรวจสอบสถานะการลงทะเบียน
        $res = Http::withHeaders([
            'X-SERVICE-SIGNATURE' => hash_hmac(
                'sha256',
                $enrollmentId,
                env('CROSS_SYSTEM_SECRET'),
            )
        ])->get(
            config('services.tms.url') . '/status/check',
            ['enrollment_id' => $enrollmentId]
        );
        /** @var \Illuminate\Http\Client\Response $res */
        // @phpstan-ignore-line

        if (!$res || !$res->successful()) {
            abort($res?->status() ?? 500, 'Training system error');
        }

        return $res->json();
    }

    protected function checkEmail(array $status): void
    {
        if (!Auth::check()) {
            return;
        }
        // dd($status);

        if (
            isset($status['user']) &&
            Auth::user()->User_Email !== $status['user']['email']
        ) {
            abort(403, 'This enrollment link belongs to another user. invalid email not match.');
        }
    }
}
