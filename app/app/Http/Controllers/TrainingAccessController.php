<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class TrainingAccessController extends Controller
{

    public function verify(Request $request, $form, string $uuid): array
    {
        $data = $request->query('data');
        $sig  = $request->query('sig');

        if (!$data || !$sig) {
            return $this->error('This form is only accessible via Training System');
        }

        $secret = env('CROSS_SYSTEM_SECRET');

        if (!hash_equals(
            hash_hmac('sha256', $data, $secret),
            (string) $sig
        )) {
            return $this->error('Invalid training link signature.');
        }

        [$enrollmentId] = explode('|', $data);

        if (!$enrollmentId) {
            return $this->error('Invalid enrollment data.');
        }

        $status = $this->checkEnrollmentStatus($enrollmentId);

        if ($emailError = $this->checkEmail($status)) {
            // dd($this->checkEmail($status), $emailError);
            return $emailError;
        }

        if (!$status['success']) {
            return $this->error($status['msg'] ?? 'Enrollment invalid');
        }

        if ($status['evaluated']) {
            return [
                'ok' => false,
                'view' => 'evaluated'
            ];
        }

        session([
            'enrollment_for_form_' . $form->Form_id => $enrollmentId
        ]);

        return [
            'ok' => true,
            'status' => $status
        ];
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

    protected function checkEmail(array $status): ?array
    {
        if (!Auth::check()) {
            return null;
        }

        if (
            isset($status['user']) &&
            Auth::user()->User_Email !== $status['user']['email']
        ) {
            return $this->error(
                'This enrollment link belongs to another user. Plaese logout assess'
            );
        }

        return null;
    }

    protected function error(string $message): array
    {
        return [
            'ok' => false,
            'type' => 'danger',
            'message' => $message
        ];
    }
}
