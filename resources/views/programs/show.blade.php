@extends('layouts.app')

@section('title', $program->name)

@section('content')

<!-- Шапка специальности -->
<div style="background: #B6C4EB; border-radius: 22px; padding: 40px; margin-bottom: 40px; color: black;">
    <div style="position: relative;">
        @auth
            <div style="position: absolute; top: 0; right: 0;">
                <button class="favorite-heart {{ $program->isFavoritedByUser(auth()->id()) ? 'is-favorite' : '' }}" 
                        data-id="{{ $program->program_id }}"
                        style="background: none; border: none; cursor: pointer; font-size: 28px;">
                    {{ $program->isFavoritedByUser(auth()->id()) ? '❤️' : '🤍' }}
                </button>
            </div>
        @endauth
        
        <h1 style="font-size: 36px; font-weight: 600; margin-bottom: 15px; padding-right: 50px;">{{ $program->name }}</h1>
        
        @php
            $isCollege = $program->duration_of_training <= 3;
            $educationBadge = $isCollege ? 'СПО' : 'Бакалавриат';
            $badgeColor = $isCollege ? '#dc3545' : '#323265';
            $formMapping = [
                'full-time' => 'Очная',
                'part-time' => 'Очно-заочная',
                'extramural' => 'Заочная',
                'distance' => 'Дистанционная',
            ];
            $studyForm = $formMapping[$program->study_form ?? 'full-time'] ?? 'Очная';
        @endphp
        
        <div style="display: flex; flex-wrap: wrap; gap: 20px; margin-top: 20px;">
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 20px;"></span>
                <span style="font-size: 18px;">Код: {{ $program->code }}</span>
            </div>
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 20px;"></span>
                <span style="display: inline-block; background: {{ $badgeColor }}; color: white; padding: 4px 12px; border-radius: 20px; font-size: 14px;">{{ $educationBadge }}</span>
            </div>
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 20px;"></span>
                <a href="{{ route('universities.show', $program->university) }}" style="color: #000000; text-decoration: none; font-size: 18px;">{{ $program->university->name }}</a>
            </div>
            <div style="display: flex; align-items: center; gap: 8px;">
                <span style="font-size: 20px;"></span>
                <span style="font-size: 18px;">{{ $program->university->city }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Основная информация (карточки с характеристиками) -->
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 40px;">
    <div style="background: #f5f7fa; border-radius: 16px; padding: 20px; text-align: center;">
        <div style="font-size: 32px; margin-bottom: 8px;"></div>
        <div style="color: #999; font-size: 12px; text-transform: uppercase;">Срок обучения</div>
        <div style="color: #323265; font-size: 24px; font-weight: 600;">{{ $program->duration_of_training }} {{ trans_choice('год|года|лет', $program->duration_of_training) }}</div>
    </div>
    
    <div style="background: #f5f7fa; border-radius: 16px; padding: 20px; text-align: center;">
        <div style="font-size: 32px; margin-bottom: 8px;"></div>
        <div style="color: #999; font-size: 12px; text-transform: uppercase;">Форма обучения</div>
        <div style="color: #323265; font-size: 24px; font-weight: 600;">{{ $studyForm }}</div>
    </div>
    
    <div style="background: #f5f7fa; border-radius: 16px; padding: 20px; text-align: center;">
        <div style="font-size: 32px; margin-bottom: 8px;"></div>
        <div style="color: #999; font-size: 12px; text-transform: uppercase;">Стоимость</div>
        <div style="color: #323265; font-size: 20px; font-weight: 600;">{{ number_format($program->price, 0, ',', ' ') }} ₽/год</div>
    </div>
    
    <div style="background: #f5f7fa; border-radius: 16px; padding: 20px; text-align: center;">
        <div style="font-size: 32px; margin-bottom: 8px;"></div>
        <div style="color: #999; font-size: 12px; text-transform: uppercase;">Бюджетные места</div>
        <div style="color: {{ $program->budget_places > 0 ? '#323265' : '#dc3545' }}; font-size: 24px; font-weight: 600;">
            {{ $program->budget_places > 0 ? $program->budget_places . ' мест' : 'Нет' }}
        </div>
    </div>
</div>

<!-- Описание специальности -->
<div style="background: white; border-radius: 22px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 30px; margin-bottom: 40px;">
    <h2 style="color: #E31E25; font-size: 28px; margin-bottom: 20px;"> О специальности</h2>
    
    @php
        $description = $program->description ?? '';
        $parts = explode('Кем вы сможете работать:', $description);
        $about = str_replace('**Чем занимаются на специальности:**', '', $parts[0] ?? '');
        $career = $parts[1] ?? '';
        $about = trim(str_replace('**', '', $about));
        $career = trim(str_replace('**', '', $career));
    @endphp
    
    @if($about)
        <div style="margin-bottom: 30px;">
            <h3 style="color: #323265; font-size: 20px; margin-bottom: 15px;"> Чем занимаются на специальности</h3>
            <p style="color: #333; font-size: 16px; line-height: 1.6;">{{ $about }}</p>
        </div>
    @endif
    
    @if($career)
        <div>
            <h3 style="color: #323265; font-size: 20px; margin-bottom: 15px;"> Кем вы сможете работать</h3>
            <p style="color: #333; font-size: 16px; line-height: 1.6;">{{ $career }}</p>
        </div>
    @endif
    
    @if(!$about && !$career)
        <p style="color: #666; font-size: 16px;">{{ $description ?: 'Описание специальности пока отсутствует. Обратитесь в приёмную комиссию вуза.' }}</p>
    @endif
</div>

<!-- Вступительные экзамены -->
@if(!$isCollege)
    <div style="background: white; border-radius: 22px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 30px; margin-bottom: 40px;">
        <h2 style="color: #E31E25; font-size: 28px; margin-bottom: 20px;"> Вступительные экзамены (ЕГЭ)</h2>
        
        @php
            $examsList = json_decode($program->exams, true) ?? [];
            $minScores = [
                'Русский язык' => 40,
                'Математика' => 39,
                'Информатика' => 44,
                'Физика' => 39,
                'Химия' => 39,
                'Биология' => 39,
                'История' => 35,
                'Обществознание' => 42,
                'Литература' => 32,
                'География' => 37,
                'Иностранный язык' => 30,
            ];
            $totalScore = 0;
        @endphp
        
        @if(count($examsList) > 0)
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                @foreach($examsList as $exam)
                    @php
                        $minScore = $minScores[$exam] ?? 35;
                        $recommendedScore = $minScore + 25;
                        $totalScore += $recommendedScore;
                    @endphp
                    <div style="background: #f5f7fa; border-radius: 12px; padding: 15px;">
                        <div style="color: #323265; font-weight: 600; margin-bottom: 5px;">{{ $exam }}</div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #999;">Мин. балл:</span>
                            <span style="color: #333;">{{ $minScore }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between;">
                            <span style="color: #999;">Рекомендуемый:</span>
                            <span style="color: #E31E25; font-weight: 600;">{{ $recommendedScore }}+</span>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div style="background: #B6C4EB; border-radius: 16px; padding: 20px; margin-top: 20px; text-align: center;">
                <div style="color: #323265; font-size: 14px; margin-bottom: 5px;">Рекомендуемый проходной балл</div>
                <div style="color: #323265; font-size: 36px; font-weight: 700;">{{ $totalScore }}+</div>
            </div>
        @else
            <p style="color: #666;">Информация о вступительных экзаменах уточняется.</p>
        @endif
    </div>
@else
    <!-- Для колледжей: информация об аттестате -->
    <div style="background: white; border-radius: 22px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 30px; margin-bottom: 40px;">
        <h2 style="color: #323265; font-size: 28px; margin-bottom: 20px;"> Вступительные испытания</h2>
        <div style="background: #B6C4EB; border-radius: 16px; padding: 25px; text-align: center;">
            <div style="font-size: 48px; margin-bottom: 10px;"></div>
            <div style="color: #323265; font-size: 20px; font-weight: 600; margin-bottom: 10px;">Конкурс аттестатов</div>
            <div style="color: #323265; margin-bottom: 15px;">Приём на специальности СПО осуществляется по среднему баллу аттестата</div>
            <div style="background: white; border-radius: 12px; padding: 15px; display: inline-block;">
                <span style="color: black;">Рекомендуемый средний балл:</span>
                <span style="color: #E31E25; font-size: 24px; font-weight: 700; margin-left: 10px;">4.2+</span>
            </div>
        </div>
    </div>
@endif

<!-- Дополнительные баллы -->
<div style="background: white; border-radius: 22px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 30px; margin-bottom: 40px;">
    <h2 style="color: #E31E25; font-size: 28px; margin-bottom: 20px;"> Индивидуальные достижения</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
        <div style="background: #f5f7fa; border-radius: 12px; padding: 15px;">
            <div style="font-size: 24px; margin-bottom: 5px;"></div>
            <div style="font-weight: 600;">Золотая медаль</div>
            <div style="color: #666;">до +10 баллов</div>
        </div>
        <div style="background: #f5f7fa; border-radius: 12px; padding: 15px;">
            <div style="font-size: 24px; margin-bottom: 5px;"></div>
            <div style="font-weight: 600;">Знак ГТО</div>
            <div style="color: #666;">до +3 баллов</div>
        </div>
        <div style="background: #f5f7fa; border-radius: 12px; padding: 15px;">
            <div style="font-size: 24px; margin-bottom: 5px;"></div>
            <div style="font-weight: 600;">Олимпиады</div>
            <div style="color: #666;">до +10 баллов</div>
        </div>
        <div style="background: #f5f7fa; border-radius: 12px; padding: 15px;">
            <div style="font-size: 24px; margin-bottom: 5px;"></div>
            <div style="font-weight: 600;">Волонтёрство</div>
            <div style="color: #666;">до +2 баллов</div>
        </div>
    </div>
    <div style="background: #f5f7fa; border-radius: 16px; padding: 20px; margin-top: 20px;">
        <p style="margin: 0; color: #323265;"> Не забудьте указать в заявлении о своих индивидуальных достижениях!</p>
    </div>
</div>

<!-- Кнопки действий -->
<div style="display: flex; gap: 20px; justify-content: center; margin-bottom: 40px; flex-wrap: wrap;">
    <a href="{{ route('universities.show', $program->university) }}" style="display: inline-block; width: 200px; padding: 14px; background: #B6C4EB; border-radius: 25px; color: #323265; text-decoration: none; font-weight: 500; text-align: center;">Страница вуза</a>
    <a href="{{ url()->previous() }}" style="display: inline-block; width: 200px; padding: 14px; background: #E31E25; border-radius: 25px; color: white; text-decoration: none; font-weight: 500; text-align: center;">Назад</a>
</div>

@endsection