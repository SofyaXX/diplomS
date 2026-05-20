@extends('layouts.app')

@section('title', 'Анкета - Шаг 8 из 8')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="margin-bottom: 20px;">
        <div style="background: #323265; height: 4px; width: 100%; border-radius: 4px;"></div>
        <p style="margin-top: 10px; color: #666;">Шаг 8 из 8 - Финальный</p>
    </div>
    
    <h2 style="margin-bottom: 20px;">Где хочешь учиться?</h2>
    
    @php
        $availableCities = App\Models\University::select('city')->distinct()->orderBy('city')->pluck('city')->toArray();
        $selectedCity = $questionnaireData['city'] ?? '';
    @endphp
    
    <form method="POST" action="{{ route('questionnaire.save', 8) }}">
        @csrf
        
        <div class="form-group">
            <label>Выберите город</label>
            <select name="city" class="form-control">
                <option value="">-- Любой город --</option>
                @foreach($availableCities as $city)
                    <option value="{{ $city }}" {{ $selectedCity == $city ? 'selected' : '' }}>{{ $city }}</option>
                @endforeach
            </select>
        </div>
        
        <div class="form-group">
            <label style="display: flex; align-items: center; gap: 8px;">
                <input type="hidden" name="ready_to_relocate" value="0">
<input type="checkbox" name="ready_to_relocate" value="1" {{ ($questionnaireData['ready_to_relocate'] ?? false) ? 'checked' : '' }}>
                Готов(а) к переезду в другой город
            </label>
        </div>
        
        <div style="display: flex; justify-content: space-between; margin-top: 30px;">
            <button type="submit" name="action" value="prev" class="btn" style="background: #6c757d; color: white;">Назад</button>
            <button type="submit" name="action" value="finish" class="btn btn-success" style="background-color: #E31E25;"> Завершить анкету</button>
        </div>
    </form>
</div>
@endsection