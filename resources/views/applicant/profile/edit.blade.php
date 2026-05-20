@extends('layouts.app')

@section('title', 'Анкета абитуриента')

@push('styles')

@section('content')
    <div class="card" style="max-width: 700px; margin: 0 auto;">
        <h2 class="text-center">Расскажи о себе</h2>
        <p class="text-center" style="color: #666;">Это поможет подобрать идеальный вуз и направление</p>
        
        <form method="POST" action="{{ route('applicant.profile.update') }}">
            @csrf
            
            <!-- Вопрос 1: Любимые школьные предметы -->
            <div class="form-group">
                <label>📚 <strong>Какие школьные предметы тебе нравятся?</strong> (можно выбрать несколько)</label>
                <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px;">
                    @php
                        $savedSubjects = [];
                        if ($profile && $profile->favorite_subjects) {
                            $savedSubjects = json_decode($profile->favorite_subjects, true) ?? [];
                        }
                    @endphp
                    @foreach(['Математика', 'Информатика', 'Русский язык', 'Литература', 'Физика', 'Химия', 'Биология', 'История', 'Обществознание', 'Иностранный язык'] as $subject)
                        <label style="display: flex; align-items: center; gap: 5px;">
                            <input type="checkbox" name="favorite_subjects[]" value="{{ $subject }}"
                                @if(in_array($subject, $savedSubjects)) checked @endif>
                            {{ $subject }}
                        </label>
                    @endforeach
                </div>
            </div>
            
            <hr style="margin: 20px 0;">
            
            <!-- Вопрос 2: Желаемая профессия -->
            <div class="form-group">
                <label>💼 <strong>Какая профессия тебя привлекает?</strong></label>
                <select name="desired_career" class="form-control">
                    <option value="">Выберите...</option>
                    @foreach(['Программист', 'Врач', 'Дизайнер', 'Учитель', 'Инженер', 'Экономист', 'Юрист', 'Журналист', 'Маркетолог', 'Архитектор', 'Психолог'] as $career)
                        <option value="{{ $career }}" @if($profile && $profile->desired_career == $career) selected @endif>{{ $career }}</option>
                    @endforeach
                </select>
            </div>
            
            <hr style="margin: 20px 0;">
            
            <!-- Вопрос 3: Уровень образования -->
            <div class="form-group">
                <label>🎓 <strong>Какой уровень образования тебя интересует?</strong></label>
                <select name="education_level" class="form-control">
                    <option value="">Выберите...</option>
                    @foreach(['СПО', 'Бакалавриат', 'Специалитет', 'Магистратура'] as $level)
                        <option value="{{ $level }}" @if($profile && $profile->education_level == $level) selected @endif>{{ $level }}</option>
                    @endforeach
                </select>
            </div>
            
            <hr style="margin: 20px 0;">
            
            <!-- Вопрос 4: Форма обучения -->
            <div class="form-group">
                <label>📖 <strong>Какая форма обучения подходит?</strong> (можно выбрать несколько)</label>
                <div style="display: flex; flex-wrap: wrap; gap: 15px; margin-top: 10px;">
                    @php
                        $savedForms = [];
                        if ($profile && $profile->study_form) {
                            $savedForms = json_decode($profile->study_form, true) ?? [];
                        }
                    @endphp
                    @foreach(['очная', 'очно-заочная', 'заочная', 'дистанционная'] as $form)
                        <label style="display: flex; align-items: center; gap: 5px;">
                            <input type="checkbox" name="study_form[]" value="{{ $form }}"
                                @if(in_array($form, $savedForms)) checked @endif>
                            {{ $form }}
                        </label>
                    @endforeach
                </div>
            </div>
            
            <hr style="margin: 20px 0;">
            
            <!-- Вопрос 5: Бюджет -->
            <div class="form-group">
                <label>💰 <strong>Какой бюджет на обучение в год?</strong></label>
                <select name="budget_level" class="form-control">
                    <option value="">Выберите...</option>
                    <option value="low" @if($profile && $profile->budget_level == 'low') selected @endif>Низкий (до 150 000 ₽)</option>
                    <option value="middle" @if($profile && $profile->budget_level == 'middle') selected @endif>Средний (150 000 - 350 000 ₽)</option>
                    <option value="high" @if($profile && $profile->budget_level == 'high') selected @endif>Высокий (от 350 000 ₽)</option>
                </select>
            </div>
            
            <hr style="margin: 20px 0;">
            
            <!-- Вопрос 6: География -->
<div class="form-group">
    <label>🏙️ <strong>Где хочешь учиться?</strong></label>
    
    @php
        $selectedCity = $profile->city ?? '';
        $customCitySelected = !in_array($selectedCity, $availableCities) && !empty($selectedCity);
    @endphp
    
    <select name="city" id="city_select" class="form-control" style="margin-bottom: 10px;">
        <option value="">-- Выберите город --</option>
        
        @foreach($availableCities as $city)
            <option value="{{ $city }}" @if($profile && $profile->city == $city) selected @endif>
                {{ $city }}
            </option>
        @endforeach
        
        <option value="other" @if($customCitySelected) selected @endif>--- Другой город (ввести вручную) ---</option>
    </select>
    
    <div id="custom_city_block" style="display: {{ $customCitySelected ? 'block' : 'none' }}; margin-top: 10px;">
        <input type="text" name="custom_city" class="form-control" placeholder="Введите название города" 
               value="{{ $customCitySelected ? $selectedCity : '' }}">
        <small style="color: #666;">Введите город, если его нет в списке выше</small>
    </div>
    
    <label style="margin-top: 15px; display: flex; align-items: center; gap: 8px;">
        <input type="checkbox" name="ready_to_relocate" value="1" @if($profile && $profile->ready_to_relocate) checked @endif>
        Готов(а) к переезду в другой город
    </label>
</div>

@push('scripts')
<script>
    document.getElementById('city_select').addEventListener('change', function() {
        var customBlock = document.getElementById('custom_city_block');
        if (this.value === 'other') {
            customBlock.style.display = 'block';
        } else {
            customBlock.style.display = 'none';
        }
    });
</script>
@endpush
            
            <button type="submit" class="btn btn-success" style="width: 100%; margin-top: 20px;">Получить рекомендации →</button>
        </form>
    </div>
@endsection