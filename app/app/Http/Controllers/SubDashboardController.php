<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Form;

class SubDashboardController extends Controller
{
	/**
	 * แสดงหน้า Subdashboard (BUU LIB)
	 * ส่งข้อมูล mock data ไปยัง view
	 */
	public function index($formId = null)
	{
		// ถ้ามี formId ให้โหลดข้อมูลฟอร์มจริงมาใช้ในการแสดงผล
		$form = null;
		if ($formId) {
			$form = Form::find($formId);
		}

		// ตัวอย่างข้อมูล mock (สามารถเปลี่ยนเป็น query จริงได้ภายหลัง)
		$surveyName = $form ? ($form->Form_name ?? 'ชื่อแบบประเมิน') : 'ชื่อแบบประเมิน';
		$totalUsers = 100;
		$createdDate = '10/11/2025';
		$customerLoyalty = 45;
		$barLabels = ['บริการ', 'คุณภาพ', 'ความรวดเร็ว', 'ราคา', 'สิ่งอำนวยความสะดวก'];
		$barData = [4.5, 4.2, 4.0, 3.8, 4.3];
		$pieLabels = ['ดีมาก 45%', 'ดี 35%', 'ปานกลาง 14%', 'พอใช้ 4%', 'ต้องปรับปรุง 1%'];
		$pieData = [45, 35, 14, 4, 1];
		$respondents = 100;
		$answers = 100;

		return view('dashboard.Subdashboard', compact(
			'surveyName',
			'totalUsers',
			'createdDate',
			'customerLoyalty',
			'barLabels',
			'barData',
			'pieLabels',
			'pieData',
			'respondents',
			'answers',
			'formId',
			'form'
		));
	}

	public function userform()
    {
        return view('dashboard.UserForm');
    }
}
