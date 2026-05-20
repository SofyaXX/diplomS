<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\University;
use Illuminate\Http\Request;

class ProgramCatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Program::with('university');
        
        // Поиск по названию программы
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%");
        }
        
        // Фильтр по уровню образования (по коду)
        if ($request->filled('level') && $request->level !== 'all') {
            $levelMapping = [
                'spo' => '.02.',
                'bachelor' => '.03.',
                'master' => '.04.',
                'specialist' => '.05.',
                'postgraduate' => '.06.',
            ];
            if (isset($levelMapping[$request->level])) {
                $query->where('code', 'like', '%' . $levelMapping[$request->level] . '%');
            }
        }
        
        // Фильтр по городу (через вуз)
        if ($request->filled('city') && $request->city !== 'all') {
            $universityIds = University::where('city', $request->city)->pluck('university_id');
            $query->whereIn('university_id', $universityIds);
        }
        
        // Сортировка
        // Сортировка
$sort = $request->get('sort', 'name');

if ($sort === 'price') {
    $query->orderBy('price', 'asc');
} elseif ($sort === 'budget_places') {
    $query->orderBy('budget_places', 'desc');
} else {
    $query->orderBy('name', 'asc');
}
        
        $programs = $query->paginate(12);
        
        // Список городов для фильтра
        $cities = University::select('city')->distinct()->orderBy('city')->pluck('city');
        
        return view('programs.index', compact('programs', 'cities'));
    }
    
    public function show(Program $program)
    {
        $program->load('university');
        return view('programs.show', compact('program'));
    }
}