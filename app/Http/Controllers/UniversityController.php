<?php

namespace App\Http\Controllers;

use App\Models\University;

class UniversityController extends Controller
{
    public function show(University $university)
    {
        $programs = $university->programs;
        
        return view('universities.show', compact('university', 'programs'));
    }
}