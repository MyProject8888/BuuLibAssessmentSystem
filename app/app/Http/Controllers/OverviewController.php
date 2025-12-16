<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Response;
use App\Models\Form;

class OverviewController extends Controller
{
    public function index()
    {
        return view('overview.overview');
    }
}
