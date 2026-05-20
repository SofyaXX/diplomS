@extends('layouts.app')

@section('title', 'Анкета - Шаг 6 из 8')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="margin-bottom: 20px;">
        <div style="background: #323265; height: 4px; width: 75%; border-radius: 4px;"></div>
        <p style="margin-top: 10px; color: #666;">Шаг 6 из 8</p>
    </div>
    
    <h2 style="margin-bottom: 20px;"> Какая форма обучения вам подходит?</h2>
    
    @php
        $savedForms = $questionnaireData['study_form'] ?? [];
    @endphp
    
    <form method="POST" action="{{ route('questionnaire.save', 6) }}">
        @csrf
        
        <div class="form-group">
            <div style="display: flex; flex-wrap: wrap; gap: 15px;">
                @foreach(['очная', 'очно-заочная (вечерняя)', 'заочная', 'дистанционная'] as $form)
                    <label style="display: flex; align-items: center; gap: 5px; padding: 8px 12px; border: 1px solid #ddd; border-radius: 8px; cursor: pointer;">
                        <input type="checkbox" name="study_form[]" value="{{ $form }}" 
                               {{ in_array($form, $savedForms) ? 'checked' : '' }}>
                        {{ $form }}
                    </label>
                @endforeach
            </div>
        </div>
        
        <div style="display: flex; justify-content: space-between; margin-top: 30px;">
            <button type="submit" name="action" value="prev" class="btn" style="background: #6c757d; color: white;"> Назад</button>
            <button type="submit" name="action" value="next" class="btn btn-primary" style="background-color: #E31E25;">Далее</button>
        </div>
    </form>
</div>
@endsection