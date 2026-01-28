<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Form;
use App\Models\Response as ResponseModel;
use Carbon\Carbon;

class SubDashboardController extends Controller
{
	/**
	 * แสดงหน้า Subdashboard (BUU LIB)
	 * ส่งข้อมูล mock data ไปยัง view
	 */
	public function index($uuid = null)
	{
		// ถ้ามี uuid ให้โหลดข้อมูลฟอร์มจริงมาใช้ในการแสดงผล
		$form = null;
		$formId = null;
		$formUuid = $uuid;
		if ($uuid) {
			// Try to load by UUID first
			$form = Form::where('Form_uuid', $uuid)->first();
			// If not found and the provided $uuid looks numeric, try load by numeric id
			if (!$form && ctype_digit((string)$uuid)) {
				$form = Form::where('Form_id', intval($uuid))->first();
			}
			$formId = $form ? $form->Form_id : null;
			// if form found, ensure we pass the real Form_uuid to the view
			if ($form && !empty($form->Form_uuid)) {
				$formUuid = $form->Form_uuid;
			}
		}

		// ถ้ามีฟอร์ม ให้ดึงค่าจาก DB แทนใช้ mock
		$surveyName = $form ? ($form->Form_name ?? 'ชื่อแบบประเมิน') : 'ชื่อแบบประเมิน';

		// กำหนดโควต้า (ค่าที่แบบฟอร์มตั้งไว้) หากไม่มี ให้ใช้ 100 เป็นค่าเริ่มต้น
		$quota = $form && isset($form->Form_limit) ? (int) $form->Form_limit : 100;

		// จำนวนผู้ตอบจริงจากตาราง Response (กรองตาม Form_id ถ้ามี)
		$respondents = 0;
		if ($form && $form->Form_id) {
			$respondents = ResponseModel::where('Form_id', $form->Form_id)->count();
		}

		// ใช้วันที่ปิด (Form_end_date) เป็นวันที่แสดง และฟอร์แมตให้อ่านง่าย
		// Form model casts Form_end_date to datetime (Carbon), so use directly
		$createdDate = null;
		if ($form && $form->Form_end_date) {
			try {
				$dt = $form->Form_end_date->copy()->setTimezone('Asia/Bangkok');
				$dayMonth = $dt->locale('th')->translatedFormat('j F');
				$year = (int) $dt->format('Y') + 543;
				$time = $dt->format(' H:i');
				$createdDate = $dayMonth . ' ' . $year . $time;
			} catch (\Exception $e) {
				$createdDate = (string) $form->Form_end_date;
			}
		}

		// เตรียมข้อมูลสำหรับกราฟ (ไม่ใช้ mock ของคำถาม) - แสดงความจุและผู้ตอบเป็นตัวอย่าง
		$barLabels = ['ผู้ตอบ', 'ความจุ'];
		$barData = [$respondents, $quota];

		$remaining = max(0, $quota - $respondents);
		$pieLabels = ['ตอบแล้ว', 'ยังไม่ได้ตอบ'];
		$pieData = [$respondents, $remaining];

		$customerLoyalty = null; // ยังคงไม่มีข้อมูลเชิงสถิติจริงในตอนนี้
		$answers = 0;

		// คำนวณอัตราการตอบกลับเป็นเปอร์เซ็นต์
		$responseRate = 0;
		if ($quota > 0) {
			$responseRate = round((($respondents / $quota) * 100), 1); // เก็บเป็นทศนิยม 1 ตำแหน่ง
		}

		// รูปแบบการแสดงจำนวน: "ตอบแล้ว/โควต้า"
		$totalUsers = $respondents . '/' . $quota;

		return view('dashboard.Subdashboard', compact(
			'surveyName',
			'totalUsers',
			'createdDate',
			'quota',
			'customerLoyalty',
			'responseRate',
			'barLabels',
			'barData',
			'pieLabels',
			'pieData',
			'respondents',
			'answers',
			'formId',
			'formUuid',
			'form'
		));
	}

	public function userform()
    {
        return view('dashboard.UserForm');
    }
}
