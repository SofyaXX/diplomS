<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\University;
use Illuminate\Http\Request;

class UniversityController extends Controller
{
    public function index()
    {
        $universities = University::orderBy('name')->paginate(10);
         return view('admin.universities.index', compact('universities'));
    }
    
    public function create()
    {
        return view('admin.universities.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'description' => 'nullable|string',
            'website' => 'nullable|url|max:255',
            'rating' => 'nullable|numeric|min:0|max:5',
        ]);
        
        University::create($validated);
        
        return redirect()->route('admin.universities.index')
                         ->with('success', 'Вуз успешно добавлен');
    }
    
    public function edit(University $university)
    {
        return view('admin.universities.edit', compact('university'));
    }
    
    public function update(Request $request, University $university)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'description' => 'nullable|string',
            'website' => 'nullable|url|max:255',
            'rating' => 'nullable|numeric|min:0|max:5',
        ]);
        
        $university->update($validated);
        
        return redirect()->route('admin.universities.index')
                         ->with('success', 'Вуз успешно обновлён');
    }
    
    public function destroy(University $university)
    {
        $university->delete();
        
        return redirect()->route('admin.universities.index')
                         ->with('success', 'Вуз удалён');
    }
}