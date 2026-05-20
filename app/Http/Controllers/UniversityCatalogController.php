<?php

namespace App\Http\Controllers;

use App\Models\University;
use Illuminate\Http\Request;

class UniversityCatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = University::query();
    
    // Поиск по названию или городу
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('city', 'like', "%{$search}%");
        });
    }
    
    // Фильтр по городу
    if ($request->filled('city') && $request->city !== 'all') {
        $query->where('city', $request->city);
    }
    
    // Сортировка
    // Сортировка
$sort = $request->get('sort', 'rating');

if ($sort === 'name') {
    $query->orderBy('name', 'asc');
} elseif ($sort === 'city') {
    $query->orderBy('city', 'asc');
} else {
    // rating — сортируем от большего к меньшему
    $query->orderBy('rating', 'desc');
}
    
    // Получаем все вузы, а потом удаляем дубликаты по имени в PHP
    $allUniversities = $query->get();
    
    // Убираем дубликаты по названию (оставляем первый попавшийся)
    $uniqueUniversities = [];
    $seenNames = [];
    
    foreach ($allUniversities as $university) {
        $key = $university->name . '|' . $university->city;
        if (!in_array($key, $seenNames)) {
            $seenNames[] = $key;
            $uniqueUniversities[] = $university;
        }
    }
    
    // Ручная пагинация
    $perPage = 12;
    $currentPage = request()->get('page', 1);
    $offset = ($currentPage - 1) * $perPage;
    $paginatedItems = array_slice($uniqueUniversities, $offset, $perPage);
    
    $universities = new \Illuminate\Pagination\LengthAwarePaginator(
        $paginatedItems,
        count($uniqueUniversities),
        $perPage,
        $currentPage,
        ['path' => request()->url(), 'query' => request()->query()]
    );
    
    // Список городов для фильтра (уникальные)
    $cities = University::select('city')->distinct()->orderBy('city')->pluck('city');
    
    return view('universities.index', compact('universities', 'cities'));
}
    public function show(University $university)
    {
        $programs = $university->programs()->orderBy('name')->get();
        return view('universities.show', compact('university', 'programs'));
    }
}