<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $usersCount = \App\Models\User::count();
        // Assuming 1 is active status for forms based on migration comments
        $activeFormsCount = \App\Models\Form::where('Form_status', 1)->count();
        $totalFormsCount = \App\Models\Form::count();
        $totalResponsesCount = \App\Models\Response::count();
        // Placeholder for pending reviews as no clear status field exists in Response
        $pendingReviewsCount = 0;

        return view('dashboard.dashboard', compact('user', 'usersCount', 'activeFormsCount', 'totalFormsCount', 'totalResponsesCount', 'pendingReviewsCount'));
    }
}