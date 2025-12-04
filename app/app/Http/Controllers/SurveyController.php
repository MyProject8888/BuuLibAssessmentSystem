<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SurveyController extends Controller
{
    public function create()
    {
        return view('Form/Create-survey');
    }

    public function list()
    {
        return view('Form/List-survey');
    }
}