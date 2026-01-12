<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Form;
use App\Exports\ResponsesExport;
use Maatwebsite\Excel\Facades\Excel;

class UserFormExportController extends Controller
{
    /**
     * Export raw responses (no respondent names) to Excel
     */
    public function export(Request $request, $id)
    {
        // accept either numeric id or uuid
        $form = Form::where('Form_id', $id)->orWhere('Form_uuid', $id)->first();
        if (!$form) {
            return redirect()->back()->with('error', 'Form not found');
        }

        $fileName = preg_replace('/[^A-Za-z0-9-_]/', '_', ($form->Form_name ?? 'form')) . '_responses_' . date('Ymd_His') . '.xlsx';

        $export = new ResponsesExport($form);
        return Excel::download($export, $fileName);
    }
}
