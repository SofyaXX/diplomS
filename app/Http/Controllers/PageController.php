<?php

namespace App\Http\Controllers;

use App\Models\University;
use App\Models\Program;

class PageController extends Controller
{
    public function home()
    {
        $universities = University::take(6)->get();
        $programs = Program::take(8)->get();
        
        return view('home', compact('universities', 'programs'));
    }
    
    public function search()
    {
        $query = request('q');
        $universities = University::where('name', 'like', "%{$query}%")->get();
        $programs = Program::where('name', 'like', "%{$query}%")->get();
        
        return view('search-results', compact('universities', 'programs', 'query'));
    }
}