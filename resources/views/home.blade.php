@extends('layouts.app')

@section('title', 'Главная - Поступление.ру')

@section('content')
    <!-- Баннер / Герой-секция -->
    <!-- Блок 1: Две колонки (Как это работает + Почему мы лучше) -->
<div style="display: flex; flex-wrap: wrap; gap: 36px; justify-content: center; margin-bottom: 80px;">
    
    <!-- ЛЕВАЯ КОЛОНКА: Как это работает -->
    <div style="flex: 1; min-width: 300px; background: #B6C4EB; border-radius: 22px; padding: 40px 30px;">
        <h2 style="text-align: center; color: #323265; font-size: 32px; margin-bottom: 40px;">Как это работает?</h2>
        
        <!-- Пункт 1 -->
        <div style="display: flex; align-items: flex-start; gap: 15px; margin-bottom: 30px;">
            <div style="width: 32px; height: 32px; border-radius: 50%; border: 2px solid #E31E25; background: transparent; flex-shrink: 0;"></div>
            <p style="color: #000; font-size: 22px; line-height: 1.3; margin: 0;">Заполни анкету (предметы, профессия, бюджет, город)</p>
        </div>
        
        <!-- Пункт 2 -->
        <div style="display: flex; align-items: flex-start; gap: 15px; margin-bottom: 30px;">
            <div style="width: 32px; height: 32px; border-radius: 50%; border: 2px solid #E31E25; background: transparent; flex-shrink: 0;"></div>
            <p style="color: #000; font-size: 22px; line-height: 1.3; margin: 0;">Алгоритм подбирает лучшие варианты</p>
        </div>
        
        <!-- Пункт 3 -->
        <div style="display: flex; align-items: flex-start; gap: 15px; margin-bottom: 40px;">
            <div style="width: 32px; height: 32px; border-radius: 50%; border: 2px solid #E31E25; background: transparent; flex-shrink: 0;"></div>
            <p style="color: #000; font-size: 22px; line-height: 1.3; margin: 0;">Получай персонализированные рекомендации</p>
        </div>
        
        <!-- Кнопка НАЧАТЬ -->
        <div style="text-align: center;">
             @auth
                <a href="{{ route('questionnaire.step') }}" style="display: inline-block; width: 275px; height: 64px; background: #E31E25; border-radius: 22px; color: white; text-decoration: none; font-weight: bold; font-size: 24px; line-height: 64px; text-align: center;">НАЧАТЬ</a>
                 @else
                  <a href="{{ route('register') }}" style="display: inline-block; width: 275px; height: 64px; background: #E31E25; border-radius: 22px; color: white; text-decoration: none; font-weight: bold; font-size: 24px; line-height: 64px; text-align: center;">НАЧАТЬ</a> @endauth
        </div>
    </div>
    
   
    <!-- ПРАВАЯ КОЛОНКА: Почему мы лучше -->
<div style="flex: 1; min-width: 300px; background: #B6C4EB; border-radius: 22px; padding: 40px 30px;">
    <!-- Картинка сверху -->
    <div style="text-align: center; margin-bottom: 40px;">
        <img src="{{ asset('images/why-us.png') }}" alt="Почему мы лучше" style="width: 425px; max-width: 100%; height: auto;">
    </div>
    
    <!-- Пункт 1 -->
    <div style="display: flex; align-items: flex-start; gap: 15px; margin-bottom: 30px;">
        <div style="width: 32px; height: 32px; border-radius: 50%; border: 2px solid #E31E25; background: transparent; flex-shrink: 0;"></div>
        <p style="color: #000; font-size: 22px; line-height: 1.3; margin: 0;">Учитываем твои склонности, а не только баллы</p>
    </div>
    
    <!-- Пункт 2 -->
    <div style="display: flex; align-items: flex-start; gap: 15px; margin-bottom: 30px;">
        <div style="width: 32px; height: 32px; border-radius: 50%; border: 2px solid #E31E25; background: transparent; flex-shrink: 0;"></div>
        <p style="color: #000; font-size: 22px; line-height: 1.3; margin: 0;">Экономим время — только подходящие варианты</p>
    </div>
    
    <!-- Пункт 3 -->
    <div style="display: flex; align-items: flex-start; gap: 15px; margin-bottom: 0;">
        <div style="width: 32px; height: 32px; border-radius: 50%; border: 2px solid #E31E25; background: transparent; flex-shrink: 0;"></div>
        <p style="color: #000; font-size: 22px; line-height: 1.3; margin: 0;">Помогаем выбрать осознанно, без перегруза информацией</p>
    </div>
</div>
</div>

<!-- Блок 2: Три карточки с шагами -->
<div style="display: flex; flex-wrap: wrap; gap: 32px; justify-content: center; margin: 66px 0 78px 0;">
    
    <!-- Карточка 1 -->
    <div style="width: 302px; min-width: 250px; flex: 1; background: #EEEEEE; border-radius: 22px; padding: 40px 20px; text-align: center;">
        <div style="font-size: 128px; font-weight: bold; color: #E31E25; line-height: 1;">01</div>
        <p style="color: #000; font-size: 20px; line-height: 1.4; margin-top: 20px;">Поможем определиться с профессией</p>
    </div>
    
    <!-- Карточка 2 -->
    <div style="width: 302px; min-width: 250px; flex: 1; background: #EEEEEE; border-radius: 22px; padding: 40px 20px; text-align: center;">
        <div style="font-size: 128px; font-weight: bold; color: #E31E25; line-height: 1;">02</div>
        <p style="color: #000; font-size: 20px; line-height: 1.4; margin-top: 20px;">Проведем бесплатное анкетирование</p>
    </div>
    
    <!-- Карточка 3 -->
    <div style="width: 302px; min-width: 250px; flex: 1; background: #EEEEEE; border-radius: 22px; padding: 40px 20px; text-align: center;">
        <div style="font-size: 128px; font-weight: bold; color: #E31E25; line-height: 1;">03</div>
        <p style="color: #000; font-size: 20px; line-height: 1.4; margin-top: 20px;">Расскажем о подходящих программах обучения</p>
    </div>
    
</div>


<!-- Блок 3: Призыв к анкетированию с картинками -->
<div style="display: flex; justify-content: center; margin-bottom: 70px;">
    <div style="position: relative; width: 1170px; max-width: 100%; min-height: 289px; background: #B6C4EB; border-radius: 22px; padding: 0; overflow: visible;">
        
        <!-- Основное содержимое -->
        <div style="display: flex; flex-wrap: wrap; align-items: center; padding: 50px 78px;">
            <!-- Левый текст -->
            <div style="flex: 0 0 auto; min-width: 250px;">
                <p style="color: #000; font-size: 34px; line-height: 1.3; margin: 0;">Пройди анкетирование, <br>чтобы получить <br>персонализированные<br> рекомендации учебных<br> заведений</p>
            </div>
            
            <!-- Правая часть с кнопкой (сдвинута левее) -->
            <div style="position: relative; flex-shrink: 0; margin-left: 190px;">
                
                <!-- Левая нижняя картинка (стрелка, указывает на кнопку) -->
                <div style="position: absolute; bottom: -85px; left: -120px; width: 255px; height: 70px;">
                    <img src="{{ asset('images/left-down.png') }}" alt="Стрелка снизу" style="width: 100%; height: 100%; object-fit: contain;">
                </div>
                
                <!-- Правая верхняя картинка -->
                <div style="position: absolute; top: -85px; right: -120px; width: 255px; height: 70px; display: flex; align-items: center; justify-content: center;">
                    <img src="{{ asset('images/right-top.png') }}" alt="Стрелка сверху" style="width: 100%; height: 100%; object-fit: contain;">
                </div>
                
                <!-- Кнопка НАЧАТЬ -->
                 @auth
                <a href="{{ route('questionnaire.step') }}" style="display: inline-block; width: 275px; height: 64px; background: #E31E25; border-radius: 22px; color: white; text-decoration: none; font-weight: bold; font-size: 24px; line-height: 64px; text-align: center;">НАЧАТЬ</a>
                 @else
                  <a href="{{ route('register') }}" style="display: inline-block; width: 275px; height: 64px; background: #E31E25; border-radius: 22px; color: white; text-decoration: none; font-weight: bold; font-size: 24px; line-height: 64px; text-align: center;">НАЧАТЬ</a> @endauth
            </div>
        </div>
        
    </div>
</div>
    
<!-- Персонализированные рекомендации (только для авторизованных) -->
@auth
    @php
        $user = auth()->user();
        $profile = $user->profile;
        
        if ($profile) {
            $recommendationsController = new App\Http\Controllers\RecommendationController();
            $recommendations = $recommendationsController->getRecommendationsForHome($profile);
        } else {
            $recommendations = App\Models\Program::with('university')
                ->inRandomOrder()
                ->take(6)
                ->get();
        }
    @endphp
    
    @if($recommendations->count() > 0)
        <div id="recommendations" style="margin-bottom: 80px; margin-top: 80px;">
            <!-- Заголовок -->
            <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 20px; flex-wrap: wrap;">
                <h2 style="color: #000; font-size: 36px; font-weight: 400; margin: 0;">Рекомендации для вас</h2>
                @if($profile)
                    <a href="{{ route('recommendations.index') }}" style="color: #E31E25; text-decoration: none; font-size: 16px;">Все рекомендации →</a>
                @else
                    <a href="{{ route('questionnaire.step') }}" style="color: #E31E25; text-decoration: none; font-size: 16px;">Заполнить анкету →</a>
                @endif
            </div>
            
            <!-- Подзаголовок с интересами -->
            @if($profile)
                @php
                    $subjects = json_decode($profile->favorite_subjects, true) ?? [];
                    $careers = json_decode($profile->desired_career, true) ?? [];
                    $subjectsText = !empty($subjects) ? implode(', ', $subjects) : 'не указаны';
                    $careersText = !empty($careers) ? implode(', ', $careers) : 'не указана';
                @endphp
                <p style="color: #666; font-size: 16px; margin-bottom: 40px;">Подобрано на основе твоих интересов: <strong>{{ $subjectsText }}</strong>, профессия <strong>{{ $careersText }}</strong></p>
            @else
                <p style="color: #666; font-size: 16px; margin-bottom: 40px;">Заполни анкету, чтобы получить персональные рекомендации</p>
            @endif
            
            <!-- Сетка карточек (3 в ряд) -->
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; max-width: 1200px; margin: 0 auto;">
    @foreach($recommendations as $program)
        @php
    $code = $program->code;
    if (str_contains($code, '.02.')) {
        $educationBadge = 'СПО';
        $badgeColor = '#28a745';
    } elseif (str_contains($code, '.03.')) {
        $educationBadge = 'Бакалавриат';
        $badgeColor = '#2a5298';
    } elseif (str_contains($code, '.04.')) {
        $educationBadge = 'Магистратура';
        $badgeColor = '#17a2b8';
    } elseif (str_contains($code, '.05.')) {
        $educationBadge = 'Специалитет';
        $badgeColor = '#fd7e14';
    } elseif (str_contains($code, '.06.')) {
        $educationBadge = 'Аспирантура';
        $badgeColor = '#6c757d';
    } else {
        $educationBadge = 'Бакалавриат';
        $badgeColor = '#2a5298';
    }
    $totalScore = rand(180, 320);
    $formMapping = [
        'full-time' => 'Очная',
        'part-time' => 'Очно-заочная',
        'extramural' => 'Заочная',
        'distance' => 'Дистанционная',
    ];
    $studyForm = $formMapping[$program->study_form ?? 'full-time'] ?? 'Очная';
@endphp
        
        <!-- Карточка с flex-контейнером -->
        <div style="background: white; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); transition: transform 0.2s; position: relative; display: flex; flex-direction: column; height: 100%;">
            
            <!-- Сердечко -->
            <div style="position: absolute; top: 15px; right: 15px; z-index: 10;">
                <button class="favorite-heart {{ $program->isFavoritedByUser(auth()->id()) ? 'is-favorite' : '' }}" 
                        data-id="{{ $program->program_id }}"
                        style="background: none; border: none; cursor: pointer; font-size: 22px;">
                    {{ $program->isFavoritedByUser(auth()->id()) ? '❤️' : '🤍' }}
                </button>
            </div>
            
            <!-- Верхняя часть (контент) -->
            <div style="padding: 20px; flex: 1;">
                <h3 style="color: #000; font-size: 20px; font-weight: 600; margin-bottom: 8px; padding-right: 30px;">{{ $program->name }}</h3>
                
                <p style="color: #555; font-size: 14px; margin-bottom: 15px; line-height: 1.4;">
                    {{ $program->university->name ?? 'Вуз' }}<br>
                    <span style="color: #888;">г. {{ $program->university->city ?? 'Не указан' }}</span>
                </p>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px 15px; margin-bottom: 15px;">
                    <div>
                        <p style="color: #999; font-size: 11px; margin-bottom: 2px; text-transform: uppercase;">Срок</p>
                        <p style="color: #333; font-size: 14px; font-weight: 500;">{{ $program->duration_of_training }} года</p>
                    </div>
                    <div>
                        <p style="color: #999; font-size: 11px; margin-bottom: 2px; text-transform: uppercase;">Уровень</p>
                        <p style="color: #333; font-size: 14px; font-weight: 500;">{{ $educationBadge }}</p>
                    </div>
                    <div>
                        <p style="color: #999; font-size: 11px; margin-bottom: 2px; text-transform: uppercase;">Бюджетные места</p>
                        <p style="color: #333; font-size: 14px; font-weight: 500;">{{ $program->budget_places > 0 ? $program->budget_places . ' мест' : 'Нет' }}</p>
                    </div>
                    <div>
                        <p style="color: #999; font-size: 11px; margin-bottom: 2px; text-transform: uppercase;">Стоимость</p>
                        <p style="color: #333; font-size: 14px; font-weight: 500;">{{ number_format($program->price, 0, ',', ' ') }} ₽/год</p>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px; padding-top: 10px; border-top: 1px solid #eee;">
                    <div>
                        <p style="color: #999; font-size: 11px; margin-bottom: 2px; text-transform: uppercase;">Форма</p>
                        <p style="color: #333; font-size: 14px; font-weight: 500;">Очное</p>
                    </div>
                    <div style="text-align: right;">
                        <p style="color: #999; font-size: 11px; margin-bottom: 2px; text-transform: uppercase;">Проходной балл</p>
                        <p style="color: #E31E25; font-size: 18px; font-weight: 700;">{{ $totalScore }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Нижняя часть (кнопка всегда внизу) -->
            <div style="padding: 0 20px 20px 20px;">
                <a href="{{ route('programs.show', $program) }}" style="display: block; width: 100%; padding: 12px; background: #323265; border-radius: 25px; color: white; text-decoration: none; font-weight: 500; text-align: center; transition: opacity 0.2s; box-sizing: border-box;">ПОДРОБНЕЕ</a>
            </div>
        </div>
    @endforeach
</div>
            
        </div>
    @endif
@endauth


    <!-- Блок 4: Лучшие вузы России -->
<div style="margin-bottom: 80px;">
    <h2 style="text-align: center; color: #000; font-size: 36px; margin-bottom: 50px; font-weight:400;">Лучшие вузы России</h2>
    
    <div style="display: flex; flex-wrap: wrap; gap: 30px; justify-content: center;">
        
        @php
            $topUniversities = [
                ['name' => 'Московский государственный университет им. М.В. Ломоносова', 'city' => 'Москва', 'rating' => 4.9, 'shortName' => 'МГУ им. Ломоносова'],
                ['name' => 'Национальный исследовательский университет "Высшая школа экономики"', 'city' => 'Москва', 'rating' => 4.8, 'shortName' => 'НИУ ВШЭ'],
                ['name' => 'Московский физико-технический институт', 'city' => 'Москва', 'rating' => 4.9, 'shortName' => 'МФТИ (Физтех)'],
                ['name' => 'Университет ИТМО', 'city' => 'Санкт-Петербург', 'rating' => 4.8, 'shortName' => 'Университет ИТМО'],
                ['name' => 'Санкт-Петербургский государственный университет', 'city' => 'Санкт-Петербург', 'rating' => 4.8, 'shortName' => 'СПбГУ'],
                ['name' => 'Национальный исследовательский ядерный университет "МИФИ"', 'city' => 'Москва', 'rating' => 4.7, 'shortName' => 'НИЯУ МИФИ'],
            ];
        @endphp
        
        @foreach($topUniversities as $uni)
            @php
                $university = App\Models\University::where('name', $uni['name'])->first();
                $universityId = $university ? $university->university_id : 0;
            @endphp
            <div style="width: 360px; background: #323265; border-radius: 22px; padding: 24px; box-sizing: border-box;">
    <h3 style="color: white; font-size: 22px; margin-bottom: 8px;">{{ $uni['shortName'] }}</h3>
    <p style="color: white; font-size: 15px; margin-bottom: 5px;"> {{ $uni['city'] }}</p>
    <p style="color: white; font-size: 15px; margin-bottom: 24px;"> Рейтинг: {{ $uni['rating'] }}</p>
    
    <div style="display: flex; flex-direction: row; align-items: center; gap: 15px;">
        @if($universityId)
            <a href="{{ route('universities.show', $universityId) }}" style="display: inline-block; width: 130px; height: 40px; background: #B6C4EB; color: #000; padding: 0; border-radius: 22px; text-decoration: none; font-weight: 500; line-height: 40px; text-align: center;">Подробнее</a>
            <img src="{{ asset('images/vuz.png') }}" alt="Вуз" style="height: auto; width: auto; max-height: 120px;margin-top:-40px; margin-left:20px;" >
        @else
            <span style="display: inline-block; background: #999; color: #fff; padding: 10px 50px; border-radius: 22px;">Вуз не найден</span>
        @endif
    </div>
</div>
            
        @endforeach
        
    </div>
    
    <!-- Кнопка УЗНАТЬ БОЛЬШЕ -->
    <div style="text-align: center; margin-top: 50px;">
        <a href="{{ route('universities.index') }}" style="display: inline-block; width: 398px; max-width: 90%; height: 64px; background: #E31E25; border-radius: 22px; color: white; text-decoration: none; font-weight: bold; font-size: 24px; line-height: 64px; text-align: center;">УЗНАТЬ БОЛЬШЕ</a>
    </div>
</div>

  <!-- Блок 5: Популярные специальности -->
<div style="margin-bottom: 80px;">
    <h2 style="text-align: center; color: #000; font-size: 36px; margin-bottom: 50px; font-weight: 400;">Популярные специальности</h2>
    
    <div style="display: flex; flex-wrap: wrap; gap: 30px; justify-content: center;">
        
        @php
            $topPrograms = [
                ['name' => 'Программная инженерия', 'code' => '09.03.04', 'university' => 'МГТУ им. Баумана', 'city' => 'Москва', 'rating' => 4.8],
                ['name' => 'Прикладная математика и информатика', 'code' => '01.03.02', 'university' => 'МГУ им. Ломоносова', 'city' => 'Москва', 'rating' => 4.9],
                ['name' => 'Информационная безопасность', 'code' => '10.03.01', 'university' => 'НИЯУ МИФИ', 'city' => 'Москва', 'rating' => 4.7],
                ['name' => 'Лечебное дело', 'code' => '31.05.01', 'university' => 'СПбГУ', 'city' => 'Санкт-Петербург', 'rating' => 4.8],
                ['name' => 'Экономика', 'code' => '38.03.01', 'university' => 'НИУ ВШЭ', 'city' => 'Москва', 'rating' => 4.8],
                ['name' => 'Дизайн', 'code' => '54.03.01', 'university' => 'МИДиС', 'city' => 'Челябинск', 'rating' => 4.5],
            ];
        @endphp
        
        @foreach($topPrograms as $prog)
            @php
                $program = App\Models\Program::where('name', $prog['name'])->first();
                $programId = $program ? $program->program_id : 0;
            @endphp
            
            <!-- Карточка с flex-контейнером и фиксированным расположением -->
            <div style="width: 360px; height: 255px; background: #B6C4EB; border-radius: 22px; padding: 20px; box-sizing: border-box; display: flex; flex-direction: column; justify-content:center; ">
                
                <!-- Заголовок (всегда сверху) -->
                <div style=" display: flex; flex-direction: column; ">
                    <h3 style="color: #000; font-size: 22px; font-weight: 600; margin-bottom: 8px;">{{ $prog['name'] }}</h3>
                </div>
                
                <!-- Середина (занимает всё свободное место) -->
                <div style="flex: 1;">
                    <p style="color: #000; font-size: 20px; margin-bottom: 4px;">{{ $prog['code'] }}</p>
                    <p style="color: #000; font-size: 20px; margin-bottom: 4px;"> {{ $prog['university'] }}</p>
                    <p style="color: #000; font-size: 20px; margin-bottom: 4px;">{{ $prog['city'] }} | {{ $prog['rating'] }}</p>
                </div>
                
                <!-- Кнопка (всегда снизу) -->
                <div style="display: flex; flex-direction: row; align-items: center; gap: 15px;">
                    @if($programId)
                        <a href="{{ route('programs.show', $programId) }}" style="display: inline-block; width: 170px; height: 50px; background: #323265; color: #ffffff; padding: 0; border-radius: 22px; text-decoration: none; font-weight: 400; line-height: 50px; text-align: center;">Подробнее</a>
                        <img src="{{ asset('images/vuz2.png') }}" alt="Вуз" style="height: auto; width: auto; max-height: 120px;margin-top:-40px; margin-left:20px;" >
                    @else
                        <span style="display: inline-block; width: 130px; height: 40px; background: #999; color: #fff; padding: 0; border-radius: 22px; line-height: 40px; text-align: center;">Не найдено</span>
                    @endif
                </div>
                
            </div>
        @endforeach
         <!-- Кнопка УЗНАТЬ БОЛЬШЕ -->
    <div style="text-align: center; margin-top: 50px;">
        <a href="{{ route('programs.index') }}" style="display: inline-block; width: 398px; max-width: 90%; height: 64px; background: #E31E25; border-radius: 22px; color: white; text-decoration: none; font-weight: bold; font-size: 24px; line-height: 64px; text-align: center;">УЗНАТЬ БОЛЬШЕ</a>
    </div>
    </div>
</div>

<!-- Блок: НАЧНИ СВОЙ ПУТЬ В ВУЗ ПРЯМО СЕЙЧАС! -->
<div style="display: flex; justify-content: center; margin-bottom: 30px;">
    <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; width: 1170px; max-width: 100%; min-height: 258px; background: #EEEEEE; border-radius: 22px; padding: 40px 60px; gap: 40px;">
        
        <!-- Левая часть: картинка -->
        <div style="flex-shrink: 0; text-align: center;">
            <img src="{{ asset('images/start-path.png') }}" alt="Путь в вуз" style="width: 487px; max-width: 100%; height: auto;margin-left:50px;">
        </div>
        
        <!-- Правая часть: текст и кнопка -->
        <div style="flex: 1; text-align: center;">
            <h2 style="margin: 0; font-size: 36px; font-weight: 400; line-height: 1.2;">
                <span style="color: #000;">НАЧНИ СВОЙ</span><br>
                <span style="color: #E31E25;">ПУТЬ В ВУЗ</span><br>
                <span style="color: #000;">ПРЯМО СЕЙЧАС!</span>
            </h2>
            
            <div style="margin-top: 30px;">
                @auth
                    <a href="{{ route('questionnaire.step') }}" style="display: inline-block; width: 275px; max-width: 100%; height: 64px; background: #E31E25; border-radius: 22px; color: white; text-decoration: none; font-weight: bold; font-size: 24px; line-height: 64px; text-align: center;">НАЧАТЬ</a>
                @else
                    <a href="{{ route('register') }}" style="display: inline-block; width: 275px; max-width: 100%; height: 64px; background: #E31E25; border-radius: 22px; color: white; text-decoration: none; font-weight: bold; font-size: 24px; line-height: 64px; text-align: center;">НАЧАТЬ</a>
                @endauth
            </div>
        </div>
        
    </div>
</div>
@endsection