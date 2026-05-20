<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\University;
use App\Models\Program;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::with('university')->orderBy('name')->paginate(10);
         return view('admin.programs.index', compact('programs'));
    }
    
    public function create()
    {
        $universities = University::orderBy('name')->get();
         return view('admin.programs.create', compact('universities'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'university_id' => 'required|exists:universities,university_id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20',
            'description' => 'nullable|string',
            'study_form' => 'required|in:full-time,part-time,extramural,distance',
            'exams' => 'nullable|array',
            'budget_places' => 'nullable|integer|min:0',
            'price' => 'nullable|integer|min:0',
            'duration_of_training' => 'required|integer|min:1|max:6',
        ]);
        
        if (isset($validated['exams'])) {
            $validated['exams'] = json_encode($validated['exams']);
        }
        
        Program::create($validated);
        
        return redirect()->route('admin.programs.index')
                         ->with('success', 'Программа успешно добавлена');
    }
    
    public function edit(Program $program)
    {
        $universities = University::orderBy('name')->get();
        $program->exams = json_decode($program->exams, true) ?? [];
        return view('admin.programs.edit', compact('program', 'universities'));
    }
    
    public function update(Request $request, Program $program)
    {
        $validated = $request->validate([
            'university_id' => 'required|exists:universities,university_id',
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20',
            'description' => 'nullable|string',
            'study_form' => 'required|in:full-time,part-time,extramural,distance',
            'exams' => 'nullable|array',
            'budget_places' => 'nullable|integer|min:0',
            'price' => 'nullable|integer|min:0',
            'duration_of_training' => 'required|integer|min:1|max:6',
        ]);
        
        if (isset($validated['exams'])) {
            $validated['exams'] = json_encode($validated['exams']);
        }
        
        $program->update($validated);
        
        return redirect()->route('admin.programs.index')
                         ->with('success', 'Программа успешно обновлена');
    }
    
    public function destroy(Program $program)
    {
        $program->delete();
        
        return redirect()->route('admin.programs.index')
                         ->with('success', 'Программа удалена');
    }
}