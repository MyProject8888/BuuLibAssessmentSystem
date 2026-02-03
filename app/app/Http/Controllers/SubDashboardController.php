<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Form;
use App\Models\Response as ResponseModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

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

		// คำนวณอัตราการตอบกลับเป็นเปอร์เซ็นต์
		$responseRate = 0;
		if ($quota > 0) {
			$responseRate = round((($respondents / $quota) * 100), 1);
		}

		// ===== Permission Logic (ย้ายมาจาก Blade) =====
		$currentUser = Auth::user();
		$currentUserRole = $currentUser && $currentUser->role ? $currentUser->role->Role_name : null;
		$formOwnerRole = $form && $form->user && $form->user->role ? $form->user->role->Role_name : null;

		$canEdit = false;
		if ($currentUserRole === 'Super Admin') {
			$canEdit = true;
		} elseif ($currentUserRole === 'Admin') {
			if ($form && $form->User_id === ($currentUser->User_id ?? null) && $formOwnerRole !== 'Super Admin') {
				$canEdit = true;
			}
		}

		// If there is at least one respondent, lock editing for everyone
		$lockedByResponses = $respondents > 0;
		if ($lockedByResponses) {
			$canEdit = false;
		}

		// สร้าง edit URL
		$editUrl = null;
		$uuidForEdit = $form->Form_uuid ?? $formUuid ?? null;
		if ($uuidForEdit && $canEdit) {
			$editUrl = route('Form.edit', $uuidForEdit);
		}

		// ===== Question types (for conditional chart rendering) =====
		// Recursively collect question types including those inside panels
		$questionTypes = [];
		if ($form && !empty($form->Form_json) && is_array($form->Form_json)) {
			$pages = $form->Form_json['pages'] ?? [];

			// Recursive function to collect types from elements (including nested panels)
			$collectTypes = function ($elements) use (&$collectTypes, &$questionTypes) {
				if (!is_array($elements)) return;
				foreach ($elements as $el) {
					$type = $el['type'] ?? null;
					if (!$type) continue;

					// If this is a panel-like container, recurse into child elements
					if (in_array($type, ['panel', 'paneldynamic', 'page'])) {
						$childs = $el['elements'] ?? $el['items'] ?? $el['templateElements'] ?? [];
						if (is_array($childs) && !empty($childs)) {
							$collectTypes($childs);
						}
						// Do NOT add 'panel' to questionTypes - only add actual question types
						continue;
					}

					// Add this type (radio, checkbox, select, etc.)
					$questionTypes[] = $type;
				}
			};

			foreach ($pages as $page) {
				$elements = $page['elements'] ?? $page['questions'] ?? [];
				$collectTypes($elements);
			}
			$questionTypes = array_values(array_unique($questionTypes));
		}

		return view('dashboard.Subdashboard', compact(
			'surveyName',
			'createdDate',
			'quota',
			'responseRate',
			'respondents',
			'formId',
			'formUuid',
			'form',
			// Permission variables
			'currentUserRole',
			'formOwnerRole',
			'canEdit',
			'lockedByResponses',
			'editUrl'
			,'questionTypes'
		));
	}

	public function userform()
    {
        return view('dashboard.UserForm');
    }
}
