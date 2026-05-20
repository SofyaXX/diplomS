@extends('layouts.admin')

@section('title', 'Редактировать программу')

@section('content')

<!-- Шапка страницы -->
<div style="background: #B6C4EB; border-radius: 22px; padding: 30px; margin-bottom: 30px;  margin-top: 30px;">
    <h1 style="font-size: 32px; font-weight: 600; margin-bottom: 5px; color: #323265;"> Редактировать программу</h1>
    <p style="color: #323265; opacity: 0.9;">Изменение информации об образовательной программе</p>
</div>

<!-- Сообщения об ошибках -->
@if($errors->any())
    <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 16px; margin-bottom: 30px; border: 1px solid #f5c6cb;">
        <ul style="margin: 0; padding-left: 20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- Форма -->
<div style="background: white; border-radius: 22px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 30px;">
    <form method="POST" action="{{ route('admin.programs.update', $program) }}">
        @csrf
        @method('PUT')
        
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;">
            <!-- Вуз -->
            <div style="grid-column: span 2;">
                <label style="display: block; color: #323265; font-weight: 500; margin-bottom: 8px;">Вуз <span style="color: #E31E25;">*</span></label>
                <select name="university_id" class="form-control" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 12px;">
                    <option value="">Выберите вуз</option>
                    @foreach($universities as $uni)
                        <option value="{{ $uni->university_id }}" {{ old('university_id', $program->university_id) == $uni->university_id ? 'selected' : '' }}>
                            {{ $uni->name }} ({{ $uni->city }})
                        </option>
                    @endforeach
                </select>
                @error('university_id') <small style="color: #E31E25;">{{ $message }}</small> @enderror
            </div>
            
            <!-- Название программы -->
            <div style="grid-column: span 2;">
                <label style="display: block; color: #323265; font-weight: 500; margin-bottom: 8px;">Название программы <span style="color: #E31E25;">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $program->name) }}" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 12px;">
                @error('name') <small style="color: #E31E25;">{{ $message }}</small> @enderror
            </div>
            
            <!-- Код специальности -->
            <div>
                <label style="display: block; color: #323265; font-weight: 500; margin-bottom: 8px;">Код специальности <span style="color: #E31E25;">*</span></label>
                <input type="text" name="code" class="form-control" value="{{ old('code', $program->code) }}" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 12px;">
                @error('code') <small style="color: #E31E25;">{{ $message }}</small> @enderror
            </div>
            
            <!-- Срок обучения -->
            <div>
                <label style="display: block; color: #323265; font-weight: 500; margin-bottom: 8px;">Срок обучения (лет) <span style="color: #E31E25;">*</span></label>
                <input type="number" name="duration_of_training" class="form-control" value="{{ old('duration_of_training', $program->duration_of_training) }}" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 12px;">
                @error('duration_of_training') <small style="color: #E31E25;">{{ $message }}</small> @enderror
            </div>
            
            <!-- Форма обучения -->
            <div>
                <label style="display: block; color: #323265; font-weight: 500; margin-bottom: 8px;">Форма обучения</label>
                <select name="study_form" class="form-control" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 12px;">
                    <option value="full-time" {{ old('study_form', $program->study_form) == 'full-time' ? 'selected' : '' }}>Очная</option>
                    <option value="part-time" {{ old('study_form', $program->study_form) == 'part-time' ? 'selected' : '' }}>Очно-заочная (вечерняя)</option>
                    <option value="extramural" {{ old('study_form', $program->study_form) == 'extramural' ? 'selected' : '' }}>Заочная</option>
                    <option value="distance" {{ old('study_form', $program->study_form) == 'distance' ? 'selected' : '' }}>Дистанционная</option>
                </select>
                @error('study_form') <small style="color: #E31E25;">{{ $message }}</small> @enderror
            </div>
            
            <!-- Бюджетные места -->
            <div>
                <label style="display: block; color: #323265; font-weight: 500; margin-bottom: 8px;">Бюджетные места</label>
                <input type="number" name="budget_places" class="form-control" value="{{ old('budget_places', $program->budget_places) }}" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 12px;">
                @error('budget_places') <small style="color: #E31E25;">{{ $message }}</small> @enderror
            </div>
            
            <!-- Стоимость -->
            <div>
                <label style="display: block; color: #323265; font-weight: 500; margin-bottom: 8px;">Стоимость (₽/год)</label>
                <input type="number" name="price" class="form-control" value="{{ old('price', $program->price) }}" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 12px;">
                @error('price') <small style="color: #E31E25;">{{ $message }}</small> @enderror
            </div>
            
           <!-- Вступительные экзамены -->
<div style="grid-column: span 2;">
    <label style="display: block; color: #323265; font-weight: 500; margin-bottom: 8px;">Вступительные экзамены (ЕГЭ)</label>
    @php
        // Проверяем тип: если строка - декодируем, если массив - используем как есть
        $examsData = $program->exams;
        if (is_string($examsData)) {
            $selectedExams = json_decode($examsData, true) ?? [];
        } else {
            $selectedExams = is_array($examsData) ? $examsData : [];
        }
        $selectedExams = old('exams', $selectedExams);
    @endphp
    <div style="display: flex; flex-wrap: wrap; gap: 15px;">
        @foreach(['Русский язык', 'Математика', 'Информатика', 'Физика', 'Химия', 'Биология', 'История', 'Обществознание', 'Литература', 'География', 'Иностранный язык'] as $exam)
            <label style="display: flex; align-items: center; gap: 5px;">
                <input type="checkbox" name="exams[]" value="{{ $exam }}" {{ in_array($exam, $selectedExams) ? 'checked' : '' }}>
                {{ $exam }}
            </label>
        @endforeach
    </div>
    @error('exams') <small style="color: #E31E25;">{{ $message }}</small> @enderror
</div>
            
            <!-- Описание -->
            <div style="grid-column: span 2;">
                <label style="display: block; color: #323265; font-weight: 500; margin-bottom: 8px;">Описание</label>
                <textarea name="description" class="form-control" rows="6" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 12px;">{{ old('description', $program->description) }}</textarea>
                @error('description') <small style="color: #E31E25;">{{ $message }}</small> @enderror
            </div>
        </div>
        
        <!-- Кнопки -->
        <div style="display: flex; gap: 15px; margin-top: 30px;">
            <button type="submit" style="padding: 12px 30px; background: #E31E25; border: none; border-radius: 25px; color: white; font-weight: 500; cursor: pointer;"> Сохранить изменения</button>
            <a href="{{ route('admin.programs.index') }}" style="padding: 12px 30px; background: #B6C4EB; border-radius: 25px; color: #323265; text-decoration: none; font-weight: 500;">Отмена</a>
        </div>
    </form>
</div>

@endsection