<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Profile;

class RecommendationController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $profile = $user->profile;
        
        if (!$profile) {
            return view('recommendations.index', [
                'recommendations' => collect(),
                'message' => 'Заполните анкету, чтобы получить персональные рекомендации.'
            ]);
        }
        
        $targetLevel = $profile->target_education_level;
        $programs = Program::with('university')->get();
        $recommendations = [];
        
        foreach ($programs as $program) {
            $programCode = $program->code;
            
            // 1. Фильтрация по уровню образования (по коду)
            if ($targetLevel === 'spo' && !str_contains($programCode, '.02.')) continue;
            if ($targetLevel === 'bachelor' && !str_contains($programCode, '.03.')) continue;
            if ($targetLevel === 'specialist' && !str_contains($programCode, '.05.')) continue;
            if ($targetLevel === 'master' && !str_contains($programCode, '.04.')) continue;
            if ($targetLevel === 'postgraduate' && !str_contains($programCode, '.06.')) continue;
            
            // 2. Фильтрация по форме обучения (ЕСЛИ пользователь выбрал конкретные формы)
            if (!$this->checkStudyFormMatch($profile, $program)) {
                continue;
            }
            
            // 3. География
            $geographyScore = $this->calculateGeographyScore($profile, $program);
            if ($geographyScore == 0) {
                continue;
            }
            
            // 4. Бюджет
            if (!$this->checkBudgetMatch($profile, $program)) {
                continue;
            }
            
            // 5. Полный рейтинг
            $score = $this->calculateRelevanceScore($profile, $program);
            
            if ($score >= 40) {
                $recommendations[] = [
                    'program' => $program,
                    'score' => $score
                ];
            }
        }
        
        // Удаляем дубликаты программ (по названию + коду)
        $uniqueRecommendations = [];
        $seenKeys = [];
        
        foreach ($recommendations as $rec) {
            $key = $rec['program']->name . '|' . $rec['program']->code;
            if (!in_array($key, $seenKeys)) {
                $seenKeys[] = $key;
                $uniqueRecommendations[] = $rec;
            }
        }
        
        $recommendations = $uniqueRecommendations;
        
        usort($recommendations, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });
        
        $recommendedPrograms = collect($recommendations)->pluck('program');
        
        return view('recommendations.index', [
            'recommendations' => $recommendedPrograms,
            'userProfile' => $profile
        ]);
    }
    
    /**
     * Проверка соответствия формы обучения
     */
    private function checkStudyFormMatch($profile, $program)
    {
        $preferredForms = json_decode($profile->study_form, true) ?? [];
        
        // Если пользователь не выбрал конкретные формы — показываем всё
        if (empty($preferredForms)) {
            return true;
        }
        
        $programForm = $program->study_form ?? 'full-time';
        
        // Маппинг форм для сопоставления
        $formMapping = [
            'очная' => 'full-time',
            'очно-заочная (вечерняя)' => 'part-time',
            'заочная' => 'extramural',
            'дистанционная' => 'distance',
        ];
        
        // Преобразуем выбранные пользователем формы в значения из БД
        $preferredFormValues = [];
        foreach ($preferredForms as $form) {
            if (isset($formMapping[$form])) {
                $preferredFormValues[] = $formMapping[$form];
            }
        }
        
        return in_array($programForm, $preferredFormValues);
    }
    
    /**
     * Проверка бюджета
     */
    private function checkBudgetMatch($profile, $program)
{
    $budgetLevel = $profile->budget_level;
    
    if (!$budgetLevel) {
        return true;
    }
    
    $price = $program->price ?? 999999;
    $hasBudgetPlaces = $program->budget_places > 0;
    
    if ($hasBudgetPlaces) {
        return true;
    }
    
    if ($budgetLevel === 'low') {
        return $price <= 150000;
    }
    
    if ($budgetLevel === 'middle') {
        return $price <= 350000;
    }
    
    if ($budgetLevel === 'high') {
        // Высокий бюджет — подходят все программы
        return true;
    }
    
    return true;
}
    
    public function generate()
    {
        return redirect()->route('recommendations.index')
                         ->with('success', 'Рекомендации обновлены!');
    }
    
    /**
     * Полный рейтинг (0-100)
     */
    private function calculateRelevanceScore($profile, $program)
{
    $score = 0;
    
    // 1. Желаемая профессия (40 баллов) — САМЫЙ ВАЖНЫЙ КРИТЕРИЙ
    $score += $this->calculateCareerScore($profile, $program);
    
    // 2. Любимые предметы (20 баллов)
    $score += $this->calculateSubjectsScore($profile, $program);
    
    // 3. Бюджет (15 баллов)
    $score += $this->calculateBudgetScore($profile, $program);
    
    // 4. География (15 баллов)
    $score += $this->calculateGeographyScore($profile, $program);
    
    // 5. Форма обучения (10 баллов)
    $score += $this->calculateFormScore($profile, $program);
    
    return min(100, $score);
}
    
    private function calculateSubjectsScore($profile, $program)
{
    if (!$profile->favorite_subjects) {
        return 0;
    }
    
    $favoriteSubjects = json_decode($profile->favorite_subjects, true) ?? [];
    $programExams = json_decode($program->exams, true) ?? [];
    
    if (empty($programExams)) {
        return 0;
    }
    
    $matchCount = 0;
    foreach ($favoriteSubjects as $subject) {
        if (in_array($subject, $programExams)) {
            $matchCount++;
        }
    }
    
    // Максимум 20 баллов (каждое совпадение ~6.6 баллов)
    return min(20, round($matchCount * 20 / 3));
}
    
    private function calculateCareerScore($profile, $program)
{
    $selectedCareers = json_decode($profile->desired_career, true) ?? [];
    if (empty($selectedCareers)) {
        return 0;
    }
    
    $programName = $program->name;
    
    $careerKeywords = [
        // Творческие профессии
        'Актер' => ['Актёрское', 'Актер', 'Сценическое', 'Театр', 'Драматический'],
        'Музыкант' => ['Музыкально-инструментальное', 'Фортепиано', 'Вокальное', 'Дирижирование', 'Оркестровое', 'Консерватория'],
        'Певец' => ['Вокальное искусство', 'Оперный', 'Камерное пение', 'Эстрадный вокал'],
        'Хореограф' => ['Хореографическое', 'Танец', 'Балет', 'Хореография'],
        
        // IT и программирование
        'Программист' => ['Программная', 'Информатика', 'Разработка', 'Программирование', 'Информационные системы', 'Вычислительная', 'Software', 'Аналитик данных'],
        'Системный администратор' => ['Сетевое администрирование', 'Вычислительная техника', 'Сети', 'Администрирование', 'Компьютерные системы'],
        'Специалист по информационной безопасности' => ['Информационная безопасность', 'Кибербезопасность', 'Безопасность'],
        'Аналитик данных' => ['Аналитика', 'Данные', 'Data', 'Прикладная математика', 'Искусственный интеллект'],
        'Тестировщик' => ['Тестирование', 'QA', 'Качество ПО', 'Программная инженерия'],
        'Веб-дизайнер' => ['Веб-дизайн', 'Интерфейсы', 'UI/UX', 'Графический дизайн'],
        
        // Медицина
        'Врач' => ['Лечебное', 'Медицина', 'Педиатрия', 'Терапия', 'Хирургия', 'Сестринское', 'Фельдшер'],
        'Фельдшер' => ['Лечебное', 'Медицина', 'Фельдшер', 'Скорая'],
        'Медсестра' => ['Сестринское дело', 'Медицина', 'Уход'],
        'Фармацевт' => ['Фармация', 'Лекарства', 'Аптека'],
        
        // Дизайн и творчество
        'Дизайнер' => ['Дизайн', 'Графический', 'Декоративно-прикладное', 'Искусство', 'Живопись', 'Композиция', 'UI', 'UX'],
        
        // Педагогика
        'Учитель' => ['Педагогическое', 'Преподавание', 'Образование', 'Учитель', 'Начальных классов', 'Дошкольное'],
        
        // Инженерия и строительство
        'Инженер' => ['Инженерия', 'Строительство', 'Техника', 'Технология', 'Механика', 'Машиностроение', 'Авиастроение', 'Энергомашиностроение'],
        'Архитектор' => ['Архитектура', 'Проектирование', 'Градостроительство'],
        
        // Экономика и бизнес
        'Экономист' => ['Экономика', 'Финансы', 'Бухгалтерский', 'Банковское'],
        'Финансист' => ['Финансы', 'Экономика', 'Банковское', 'Инвестиции'],
        'Бухгалтер' => ['Экономика', 'Бухгалтерский учёт'],
        'Менеджер' => ['Менеджмент', 'Управление', 'Бизнес', 'Менеджмент по отраслям'],
        'HR-менеджер' => ['Управление персоналом', 'HR', 'Кадры', 'Документационное обеспечение'],
        'Маркетолог' => ['Маркетинг', 'Реклама', 'PR', 'Торговля', 'Коммерция'],
        'Логист' => ['Логистика', 'Транспорт', 'Склад', 'Транспортное строительство'],
        
        // Право
        'Юрист' => ['Юриспруденция', 'Право', 'Правоохранительная', 'Юрист'],
        
        // Журналистика и медиа
        'Журналист' => ['Журналистика', 'Медиа', 'Реклама', 'СМИ', 'Телевидение'],
        
        // Лингвистика
        'Лингвист' => ['Лингвистика', 'Филология', 'Язык', 'Иностранный язык'],
        'Переводчик' => ['Перевод', 'Лингвистика', 'Иностранный язык', 'Переводческое дело'],
        
        // Естественные науки
        'Биолог' => ['Биология', 'Биотехнология', 'Генетика', 'Биология океана'],
        'Химик' => ['Химия', 'Химическая технология', 'Биотехнические системы'],
        'Физик' => ['Физика', 'Радиотехника', 'Авиастроение'],
        'Математик' => ['Прикладная математика', 'Математика', 'Фундаментальная информатика'],
        'Эколог' => ['Экология', 'Природопользование', 'Биология океана'],
        
        // Другие
        'Психолог' => ['Психология', 'Педагогика'],
        'Журналист' => ['Журналистика', 'Медиа', 'Реклама', 'СМИ'],
    ];
    
    $maxScore = 0;
    $bestMatch = '';
    
    foreach ($selectedCareers as $career) {
        $keywords = $careerKeywords[$career] ?? [$career];
        foreach ($keywords as $keyword) {
            if (stripos($programName, $keyword) !== false) {
                if (strlen($keyword) > strlen($bestMatch)) {
                    $bestMatch = $keyword;
                    $maxScore = 40;
                }
            }
        }
    }
    
    // Частичное совпадение (15 баллов)
    if ($maxScore === 0) {
        foreach ($selectedCareers as $career) {
            foreach ($careerKeywords as $key => $keywords) {
                if (stripos($career, $key) !== false || stripos($key, $career) !== false) {
                    foreach ($keywords as $keyword) {
                        if (stripos($programName, $keyword) !== false) {
                            $maxScore = max($maxScore, 20);
                            break 3;
                        }
                    }
                }
            }
        }
    }
    
    return $maxScore;
}
    
    private function calculateFormScore($profile, $program)
{
    $preferredForms = json_decode($profile->study_form, true) ?? [];
    
    if (empty($preferredForms)) {
        return 5;
    }
    
    $programForm = $program->study_form ?? 'full-time';
    
    $formMapping = [
        'очная' => 'full-time',
        'очно-заочная (вечерняя)' => 'part-time',
        'заочная' => 'extramural',
        'дистанционная' => 'distance',
    ];
    
    $preferredFormValues = [];
    foreach ($preferredForms as $form) {
        if (isset($formMapping[$form])) {
            $preferredFormValues[] = $formMapping[$form];
        }
    }
    
    if (in_array($programForm, $preferredFormValues)) {
        return 10;
    }
    
    return 0;
}
    
    private function calculateBudgetScore($profile, $program)
{
    $budgetLevel = $profile->budget_level;
    
    if (!$budgetLevel) {
        return 7;
    }
    
    $price = $program->price ?? 999999;
    $hasBudgetPlaces = $program->budget_places > 0;
    
    // Если есть бюджетные места — всегда хорошо
    if ($hasBudgetPlaces) {
        if ($budgetLevel === 'budget') return 15;
        return 12;
    }
    
    // Логика: показываем программы, которые дешевле или равны бюджету
    if ($budgetLevel === 'low') {
        return ($price <= 150000) ? 15 : 0;
    }
    
    if ($budgetLevel === 'middle') {
        // Средний бюджет: показываем программы до 350 000 ₽ (включительно)
        // И также показываем более дорогие? Нет, по логике "могу заплатить 150, но не дороже"
        return ($price <= 350000) ? 15 : 0;
    }
    
    if ($budgetLevel === 'high') {
        // Высокий бюджет: показываем ВСЕ платные программы
        // (потому что если могу заплатить 350, могу заплатить и 50, и 100, и 200)
        return 15;
    }
    
    return 0;
}
    
    private function calculateGeographyScore($profile, $program)
    {
        $programCity = $program->university->city ?? '';
        $desiredCity = $profile->city;
        $readyToRelocate = $profile->ready_to_relocate;
        
        if (!empty($desiredCity) && !$readyToRelocate) {
            return (strtolower(trim($programCity)) === strtolower(trim($desiredCity))) ? 15 : 0;
        }
        
        if (!empty($desiredCity) && $readyToRelocate) {
            if (strtolower(trim($programCity)) === strtolower(trim($desiredCity))) {
                return 15;
            }
            return 10;
        }
        
        return 10;
    }
    
    public function getRecommendationsForHome($profile)
    {
        $targetLevel = $profile->target_education_level;
        $programs = Program::with('university')->get();
        $recommendations = [];
        
        foreach ($programs as $program) {
            $programCode = $program->code;
            
            if ($targetLevel === 'spo' && !str_contains($programCode, '.02.')) continue;
            if ($targetLevel === 'bachelor' && !str_contains($programCode, '.03.')) continue;
            if ($targetLevel === 'specialist' && !str_contains($programCode, '.05.')) continue;
            if ($targetLevel === 'master' && !str_contains($programCode, '.04.')) continue;
            if ($targetLevel === 'postgraduate' && !str_contains($programCode, '.06.')) continue;
            
            if (!$this->checkStudyFormMatch($profile, $program)) continue;
            
            $geographyScore = $this->calculateGeographyScore($profile, $program);
            if ($geographyScore == 0) continue;
            
            if (!$this->checkBudgetMatch($profile, $program)) continue;
            
            $score = $this->calculateRelevanceScore($profile, $program);
            if ($score >= 30) {
                $recommendations[] = ['program' => $program, 'score' => $score];
            }
        }
        
        usort($recommendations, function ($a, $b) {
            return $b['score'] <=> $a['score'];
        });
        
        return collect(array_slice($recommendations, 0, 6))->pluck('program');
    }
}