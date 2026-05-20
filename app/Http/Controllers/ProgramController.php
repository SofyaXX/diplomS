<?php

namespace App\Http\Controllers;

use App\Models\Program;

class ProgramController extends Controller
{
    public function show(Program $program)
    {
        $program->load('university');
        
        return view('programs.show', compact('program'));
    }
}