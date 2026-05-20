<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\University;
use App\Models\Program;

class CollegeProgramSeeder extends Seeder
{
    public function run(): void
    {
        // ========== КОЛЛЕДЖИ (СПО) ==========
        
        // Москва и Московская область
        $college1 = University::firstOrCreate(
            ['name' => 'Колледж связи №54 имени П.М. Вострухина'],
            ['city' => 'Москва', 'description' => 'Один из старейших и престижнейших колледжей Москвы в сфере IT, связи и информационных технологий.', 'website' => 'https://college54.mskobr.ru', 'rating' => 4.5]
        );
        
        $college2 = University::firstOrCreate(
            ['name' => 'Московский колледж архитектуры и градостроительства'],
            ['city' => 'Москва', 'description' => 'Ведущий колледж в области архитектуры, дизайна и строительства.', 'website' => 'https://moscow-college.ru', 'rating' => 4.3]
        );
        
        $college3 = University::firstOrCreate(
            ['name' => 'Колледж автоматизации и информационных технологий №20'],
            ['city' => 'Москва', 'description' => 'Специализированный колледж в сфере IT, автоматизации и вычислительной техники.', 'website' => 'https://kaits20.mskobr.ru', 'rating' => 4.4]
        );
        
        // Санкт-Петербург
        $college4 = University::firstOrCreate(
            ['name' => 'Санкт-Петербургский технический колледж'],
            ['city' => 'Санкт-Петербург', 'description' => 'Колледж с многолетней историей в сфере технических специальностей и информационных технологий.', 'website' => 'https://sptk.spb.ru', 'rating' => 4.3]
        );
        
        $college5 = University::firstOrCreate(
            ['name' => 'Петровский колледж'],
            ['city' => 'Санкт-Петербург', 'description' => 'Многопрофильный колледж, готовящий специалистов в сфере экономики, права и сервиса.', 'website' => 'https://petrovskiy-college.ru', 'rating' => 4.2]
        );
        
        // Екатеринбург
        $college6 = University::firstOrCreate(
            ['name' => 'Уральский колледж бизнеса и технологий'],
            ['city' => 'Екатеринбург', 'description' => 'Ведущий колледж Урала в сфере экономики, управления и IT.', 'website' => 'https://ukbt.ru', 'rating' => 4.2]
        );
        
        // Челябинск
        $college7 = University::firstOrCreate(
            ['name' => 'Челябинский техникум информационных технологий'],
            ['city' => 'Челябинск', 'description' => 'Специализированный техникум в сфере IT, программирования и компьютерных систем.', 'website' => 'https://chitit.ru', 'rating' => 4.1]
        );
        
        $college8 = University::firstOrCreate(
            ['name' => 'Челябинский педагогический колледж №1'],
            ['city' => 'Челябинск', 'description' => 'Колледж для подготовки педагогов и воспитателей.', 'website' => 'https://chpk1.ru', 'rating' => 4.0]
        );
        
        // Казань
        $college9 = University::firstOrCreate(
            ['name' => 'Казанский колледж информационных технологий'],
            ['city' => 'Казань', 'description' => 'Специализированный колледж в сфере IT, программирования и компьютерных сетей.', 'website' => 'https://kit-kazan.ru', 'rating' => 4.3]
        );
        
        // Нижний Новгород
        $college10 = University::firstOrCreate(
            ['name' => 'Нижегородский колледж экономики и права'],
            ['city' => 'Нижний Новгород', 'description' => 'Колледж экономической и юридической направленности.', 'website' => 'https://nkep.ru', 'rating' => 4.1]
        );
        
        // Краснодар
        $college11 = University::firstOrCreate(
            ['name' => 'Краснодарский технический колледж'],
            ['city' => 'Краснодар', 'description' => 'Технический колледж с подготовкой по IT, автоматизации и строительству.', 'website' => 'https://ktk-kuban.ru', 'rating' => 4.0]
        );
        
        // ========== ОСНОВНЫЕ ПРОГРАММЫ КОЛЛЕДЖЕЙ ==========
        
        // Колледж связи №54 (Москва)
        $this->createCollegeProgram($college1, 'Информационные системы и программирование', '09.02.07', 80000, 50);
        $this->createCollegeProgram($college1, 'Компьютерные сети', '09.02.02', 75000, 45);
        $this->createCollegeProgram($college1, 'Обеспечение информационной безопасности', '10.02.01', 85000, 40);
        
        // Московский колледж архитектуры и градостроительства
        $this->createCollegeProgram($college2, 'Архитектура', '07.02.01', 90000, 35);
        $this->createCollegeProgram($college2, 'Дизайн (по отраслям)', '54.02.01', 85000, 40);
        $this->createCollegeProgram($college2, 'Строительство и эксплуатация зданий', '08.02.01', 75000, 50);
        
        // Колледж автоматизации и информационных технологий №20 (Москва)
        $this->createCollegeProgram($college3, 'Программирование в компьютерных системах', '09.02.03', 80000, 55);
        $this->createCollegeProgram($college3, 'Автоматизация технологических процессов', '15.02.12', 78000, 40);
        $this->createCollegeProgram($college3, 'Информационные системы', '09.02.04', 75000, 45);
        
        // СПб технический колледж
        $this->createCollegeProgram($college4, 'Программная инженерия', '09.02.07', 85000, 50);
        $this->createCollegeProgram($college4, 'Сетевое и системное администрирование', '09.02.06', 80000, 45);
        $this->createCollegeProgram($college4, 'Прикладная информатика', '09.02.05', 78000, 40);
        
        // Петровский колледж (СПб)
        $this->createCollegeProgram($college5, 'Экономика и бухгалтерский учёт', '38.02.01', 70000, 60);
        $this->createCollegeProgram($college5, 'Право и организация соцобеспечения', '40.02.01', 68000, 50);
        $this->createCollegeProgram($college5, 'Туризм и гостеприимство', '43.02.10', 65000, 45);
        
        // Уральский колледж бизнеса и технологий (Екатеринбург)
        $this->createCollegeProgram($college6, 'Банковское дело', '38.02.07', 70000, 40);
        $this->createCollegeProgram($college6, 'Менеджмент по отраслям', '38.02.04', 68000, 45);
        $this->createCollegeProgram($college6, 'Информационная безопасность', '10.02.01', 75000, 35);
        
        // Челябинский техникум информационных технологий
        $this->createCollegeProgram($college7, 'Разработка веб-приложений', '09.02.07', 65000, 50);
        $this->createCollegeProgram($college7, 'Компьютерные системы и комплексы', '09.02.01', 60000, 45);
        $this->createCollegeProgram($college7, 'Техническое обслуживание вычислительной техники', '09.02.02', 58000, 40);
        
        // Челябинский педагогический колледж №1
        $this->createCollegeProgram($college8, 'Преподавание в начальных классах', '44.02.02', 55000, 60);
        $this->createCollegeProgram($college8, 'Дошкольное образование', '44.02.01', 55000, 65);
        $this->createCollegeProgram($college8, 'Коррекционная педагогика', '44.02.03', 58000, 40);
        
        // Казанский колледж информационных технологий
        $this->createCollegeProgram($college9, 'Программирование', '09.02.07', 70000, 55);
        $this->createCollegeProgram($college9, 'Информационные системы', '09.02.04', 68000, 50);
        $this->createCollegeProgram($college9, 'Компьютерные сети', '09.02.02', 65000, 45);
        
        // Нижегородский колледж экономики и права
        $this->createCollegeProgram($college10, 'Экономика и бухгалтерский учёт', '38.02.01', 60000, 50);
        $this->createCollegeProgram($college10, 'Правоохранительная деятельность', '40.02.02', 65000, 40);
        $this->createCollegeProgram($college10, 'Страховое дело', '38.02.02', 58000, 35);
        
        // Краснодарский технический колледж
        $this->createCollegeProgram($college11, 'Информационные технологии', '09.02.07', 65000, 50);
        $this->createCollegeProgram($college11, 'Строительство и эксплуатация', '08.02.01', 60000, 45);
        $this->createCollegeProgram($college11, 'Электроснабжение', '13.02.07', 62000, 40);

// Екатеринбург (дополнительные)
$college12 = University::firstOrCreate([
    'name' => 'Уральский техникум «Рифей»',
    'city' => 'Екатеринбург',
    'description' => 'Специализированный техникум в сфере информационных технологий, программирования и компьютерных систем.',
    'website' => 'https://rifei.ru',
    'rating' => 4.2,
]);

$college13 = University::firstOrCreate([
    'name' => 'Екатеринбургский колледж транспортного строительства',
    'city' => 'Екатеринбург',
    'description' => 'Колледж для подготовки специалистов в области транспортного строительства и автомобильных дорог.',
    'website' => 'https://ekts.ru',
    'rating' => 4.0,
]);

// Пермь
$college14 = University::firstOrCreate([
    'name' => 'Пермский техникум промышленных и информационных технологий',
    'city' => 'Пермь',
    'description' => 'Ведущий техникум Пермского края в сфере IT, промышленной автоматизации и машиностроения.',
    'website' => 'https://ptpit.ru',
    'rating' => 4.1,
]);

// Уфа (дополнительные)
$college15 = University::firstOrCreate([
    'name' => 'Уфимский колледж радиоэлектроники, телекоммуникаций и безопасности',
    'city' => 'Уфа',
    'description' => 'Специализированный колледж в сфере радиотехники, телекоммуникаций и информационной безопасности.',
    'website' => 'https://ukrtb.ru',
    'rating' => 4.2,
]);

// Тюмень
$college16 = University::firstOrCreate([
    'name' => 'Тюменский техникум индустрии питания, коммерции и сервиса',
    'city' => 'Тюмень',
    'description' => 'Колледж для подготовки специалистов в сфере общественного питания, торговли и гостиничного сервиса.',
    'website' => 'https://ttipks.ru',
    'rating' => 4.0,
]);

// Челябинск (дополнительные)
$college17 = University::firstOrCreate([
    'name' => 'Челябинский колледж информационно-промышленных технологий',
    'city' => 'Челябинск',
    'description' => 'Специализированный колледж в сфере промышленных технологий и информационных систем.',
    'website' => 'https://chkipt.ru',
    'rating' => 4.1,
]);

$college18 = University::firstOrCreate([
    'name' => 'Челябинский государственный колледж индустрии питания и торговли',
    'city' => 'Челябинск',
    'description' => 'Колледж для подготовки специалистов в сфере общественного питания, торговли и предпринимательства.',
    'website' => 'https://chgkipt.ru',
    'rating' => 4.0,
]);

// Курган
$college19 = University::firstOrCreate([
    'name' => 'Курганский технологический колледж',
    'city' => 'Курган',
    'description' => 'Технологический колледж с подготовкой по IT, автоматизации и машиностроению.',
    'website' => 'https://ktk-kurgan.ru',
    'rating' => 3.9,
]);

// Магнитогорск
$college20 = University::firstOrCreate([
    'name' => 'Магнитогорский технологический колледж',
    'city' => 'Магнитогорск',
    'description' => 'Колледж с подготовкой специалистов в сфере металлургии, машиностроения и IT.',
    'website' => 'https://mtk-mgn.ru',
    'rating' => 4.0,
]);

// Новосибирск
$college21 = University::firstOrCreate([
    'name' => 'Новосибирский техникум геодезии и картографии',
    'city' => 'Новосибирск',
    'description' => 'Специализированный техникум в сфере геодезии, картографии и землеустройства.',
    'website' => 'https://ntgk.ru',
    'rating' => 4.1,
]);

// Омск
$college22 = University::firstOrCreate([
    'name' => 'Омский колледж информационных технологий',
    'city' => 'Омск',
    'description' => 'Специализированный колледж в сфере информационных технологий и программирования.',
    'website' => 'https://okit.ru',
    'rating' => 4.0,
]);

// ========== НОВЫЕ ПРОГРАММЫ ДЛЯ КОЛЛЕДЖЕЙ ==========

// Уральский техникум «Рифей» (Екатеринбург)
$this->createCollegeProgram($college12, 'Информационные системы и технологии', '09.02.07', 68000, 45);
$this->createCollegeProgram($college12, 'Компьютерные системы и комплексы', '09.02.01', 65000, 40);
$this->createCollegeProgram($college12, 'Программирование', '09.02.07', 70000, 50);

// Екатеринбургский колледж транспортного строительства
$this->createCollegeProgram($college13, 'Строительство автомобильных дорог', '08.02.05', 60000, 50);
$this->createCollegeProgram($college13, 'Транспортное строительство', '08.02.01', 62000, 45);

// Пермский техникум промышленных и информационных технологий
$this->createCollegeProgram($college14, 'Информационные системы', '09.02.04', 65000, 45);
$this->createCollegeProgram($college14, 'Автоматизация технологических процессов', '15.02.12', 68000, 40);
$this->createCollegeProgram($college14, 'Мехатроника и робототехника', '15.02.10', 70000, 35);

// Уфимский колледж радиоэлектроники, телекоммуникаций и безопасности
$this->createCollegeProgram($college15, 'Информационная безопасность', '10.02.01', 72000, 40);
$this->createCollegeProgram($college15, 'Радиотехника', '11.02.01', 68000, 35);
$this->createCollegeProgram($college15, 'Сети связи и телекоммуникации', '11.02.02', 70000, 40);

// Тюменский техникум индустрии питания, коммерции и сервиса
$this->createCollegeProgram($college16, 'Технология продукции общественного питания', '19.02.10', 55000, 50);
$this->createCollegeProgram($college16, 'Коммерция', '38.02.04', 58000, 45);
$this->createCollegeProgram($college16, 'Гостиничный сервис', '43.02.14', 60000, 40);

// Челябинский колледж информационно-промышленных технологий
$this->createCollegeProgram($college17, 'Информационные системы', '09.02.04', 62000, 45);
$this->createCollegeProgram($college17, 'Промышленная автоматизация', '15.02.12', 65000, 40);
$this->createCollegeProgram($college17, 'Программирование', '09.02.07', 68000, 50);

// Челябинский государственный колледж индустрии питания и торговли
$this->createCollegeProgram($college18, 'Поварское и кондитерское дело', '43.02.15', 55000, 60);
$this->createCollegeProgram($college18, 'Торговое дело', '38.02.04', 58000, 50);
$this->createCollegeProgram($college18, 'Предпринимательство', '38.02.01', 60000, 45);

// Курганский технологический колледж
$this->createCollegeProgram($college19, 'Информационные технологии', '09.02.07', 58000, 40);
$this->createCollegeProgram($college19, 'Машиностроение', '15.02.08', 55000, 45);

// Магнитогорский технологический колледж
$this->createCollegeProgram($college20, 'Металлургия', '22.02.02', 60000, 50);
$this->createCollegeProgram($college20, 'Информационные системы', '09.02.04', 62000, 45);
$this->createCollegeProgram($college20, 'Экономика и бухгалтерский учёт', '38.02.01', 58000, 50);

// Новосибирский техникум геодезии и картографии
$this->createCollegeProgram($college21, 'Геодезия и дистанционное зондирование', '21.02.03', 60000, 40);
$this->createCollegeProgram($college21, 'Землеустройство', '21.02.04', 58000, 35);

// Омский колледж информационных технологий
$this->createCollegeProgram($college22, 'Программирование', '09.02.07', 62000, 45);
$this->createCollegeProgram($college22, 'Информационные системы', '09.02.04', 60000, 40);
$this->createCollegeProgram($college22, 'Компьютерные сети', '09.02.02', 58000, 45);

// ========== ЕЩЁ КОЛЛЕДЖИ ДЛЯ ДОСТИЖЕНИЯ 100 ПРОГРАММ ==========

// Ульяновск
$college23 = University::firstOrCreate([
    'name' => 'Ульяновский техникум информационных технологий',
    'city' => 'Ульяновск',
    'description' => 'Специализированный техникум в сфере IT, программирования и компьютерных систем.',
    'website' => 'https://utit.ru',
    'rating' => 4.0,
]);

// Самара
$college24 = University::firstOrCreate([
    'name' => 'Самарский колледж информационных технологий',
    'city' => 'Самара',
    'description' => 'Колледж с подготовкой специалистов в сфере информационных технологий и программирования.',
    'website' => 'https://skit.ru',
    'rating' => 4.1,
]);

// Ростов-на-Дону
$college25 = University::firstOrCreate([
    'name' => 'Ростовский-на-Дону колледж связи и информатики',
    'city' => 'Ростов-на-Дону',
    'description' => 'Ведущий колледж юга России в сфере телекоммуникаций и информационных технологий.',
    'website' => 'https://rksis.ru',
    'rating' => 4.2,
]);

// Ставрополь
$college26 = University::firstOrCreate([
    'name' => 'Ставропольский колледж сервиса и технологий',
    'city' => 'Ставрополь',
    'description' => 'Колледж для подготовки специалистов в сфере сервиса, туризма и предпринимательства.',
    'website' => 'https://skst.ru',
    'rating' => 3.9,
]);

// Воронеж
$college27 = University::firstOrCreate([
    'name' => 'Воронежский техникум информационных технологий',
    'city' => 'Воронеж',
    'description' => 'Специализированный техникум в сфере IT, программирования и компьютерных сетей.',
    'website' => 'https://vtit.ru',
    'rating' => 4.1,
]);

// Ярославль
$college28 = University::firstOrCreate([
    'name' => 'Ярославский колледж индустрии питания',
    'city' => 'Ярославль',
    'description' => 'Колледж для подготовки специалистов в сфере общественного питания и пищевых технологий.',
    'website' => 'https://ykip.ru',
    'rating' => 4.0,
]);

// Томск
$college29 = University::firstOrCreate([
    'name' => 'Томский техникум информационных технологий',
    'city' => 'Томск',
    'description' => 'Специализированный техникум в сфере IT и программирования в Томской области.',
    'website' => 'https://ttit.ru',
    'rating' => 4.2,
]);

// Иркутск
$college30 = University::firstOrCreate([
    'name' => 'Иркутский техникум авиастроения и материалообработки',
    'city' => 'Иркутск',
    'description' => 'Техникум с подготовкой специалистов в сфере авиастроения, машиностроения и обработки материалов.',
    'website' => 'https://itam.ru',
    'rating' => 4.0,
]);

// Хабаровск
$college31 = University::firstOrCreate([
    'name' => 'Хабаровский колледж информационных технологий',
    'city' => 'Хабаровск',
    'description' => 'Колледж для подготовки специалистов в сфере IT на Дальнем Востоке.',
    'website' => 'https://hkit.ru',
    'rating' => 4.1,
]);

// Калининград
$college32 = University::firstOrCreate([
    'name' => 'Калининградский техникум сервиса и туризма',
    'city' => 'Калининград',
    'description' => 'Колледж для подготовки специалистов в сфере сервиса, туризма и гостиничного бизнеса.',
    'website' => 'https://ktst.ru',
    'rating' => 4.0,
    
]);

// ========== ТВОРЧЕСКИЕ КОЛЛЕДЖИ (МУЗЫКА, АКТЁРСТВО, ЖИВОПИСЬ) ==========

// Москва
$artCollege1 = University::firstOrCreate([
    'name' => 'Московский колледж искусств имени С.П. Дягилева',
    'city' => 'Москва',
    'description' => 'Колледж для подготовки музыкантов, артистов и хореографов.',
    'website' => 'https://mki-dyagileva.ru',
    'rating' => 4.5,
]);

// Санкт-Петербург
$artCollege2 = University::firstOrCreate([
    'name' => 'Санкт-Петербургский музыкальный колледж имени М.П. Мусоргского',
    'city' => 'Санкт-Петербург',
    'description' => 'Музыкальный колледж для подготовки пианистов, дирижёров, вокалистов.',
    'website' => 'https://musorgsky-college.ru',
    'rating' => 4.6,
]);

// Челябинск
$artCollege3 = University::firstOrCreate([
    'name' => 'Челябинский областной колледж искусств им. П.И. Чайковского',
    'city' => 'Челябинск',
    'description' => 'Колледж для подготовки музыкантов, хореографов и артистов театра.',
    'website' => 'https://chokich.ru',
    'rating' => 4.3,
]);

// Екатеринбург
$artCollege4 = University::firstOrCreate([
    'name' => 'Уральский колледж искусств и культуры',
    'city' => 'Екатеринбург',
    'description' => 'Колледж для подготовки хореографов, музыкантов, библиотекарей.',
    'website' => 'https://ukik.ru',
    'rating' => 4.2,
]);

// Казань
$artCollege5 = University::firstOrCreate([
    'name' => 'Казанский музыкальный колледж им. И.В. Аухадеева',
    'city' => 'Казань',
    'description' => 'Колледж для подготовки музыкантов, дирижёров, вокалистов.',
    'website' => 'https://kmk-kazan.ru',
    'rating' => 4.4,
]);

// Новосибирск
$artCollege6 = University::firstOrCreate([
    'name' => 'Новосибирский областной колледж культуры и искусств',
    'city' => 'Новосибирск',
    'description' => 'Колледж для подготовки актёров, музыкантов, хореографов.',
    'website' => 'https://nokki.ru',
    'rating' => 4.3,
]);

// ========== ТВОРЧЕСКИЕ ПРОГРАММЫ (СПО) ==========

// Московский колледж искусств
$this->createCollegeProgram($artCollege1, 'Инструментальное исполнительство (фортепиано)', '53.02.03', 120000, 25);
$this->createCollegeProgram($artCollege1, 'Вокальное искусство', '53.02.04', 115000, 20);
$this->createCollegeProgram($artCollege1, 'Хореографическое искусство', '52.02.01', 110000, 15);
$this->createCollegeProgram($artCollege1, 'Актёрское искусство', '52.02.04', 125000, 20);

// СПб музыкальный колледж
$this->createCollegeProgram($artCollege2, 'Инструментальное исполнительство (скрипка)', '53.02.03', 130000, 22);
$this->createCollegeProgram($artCollege2, 'Дирижирование', '53.02.06', 140000, 18);
$this->createCollegeProgram($artCollege2, 'Теория музыки', '53.02.07', 110000, 20);
$this->createCollegeProgram($artCollege2, 'Вокальное искусство (академический вокал)', '53.02.04', 125000, 20);

// Челябинский областной колледж искусств
$this->createCollegeProgram($artCollege3, 'Фортепиано', '53.02.03', 95000, 30);
$this->createCollegeProgram($artCollege3, 'Народные инструменты (баян, аккордеон)', '53.02.03', 90000, 25);
$this->createCollegeProgram($artCollege3, 'Хореографическое творчество', '52.02.01', 100000, 20);
$this->createCollegeProgram($artCollege3, 'Актёрское искусство', '52.02.04', 105000, 18);

// Уральский колледж искусств и культуры
$this->createCollegeProgram($artCollege4, 'Хореографическое творчество', '52.02.01', 98000, 25);
$this->createCollegeProgram($artCollege4, 'Декоративно-прикладное искусство', '54.02.02', 95000, 20);
$this->createCollegeProgram($artCollege4, 'Библиотековедение', '51.02.03', 80000, 30);
$this->createCollegeProgram($artCollege4, 'Социально-культурная деятельность', '51.02.02', 90000, 25);

// Казанский музыкальный колледж
$this->createCollegeProgram($artCollege5, 'Фортепиано', '53.02.03', 105000, 28);
$this->createCollegeProgram($artCollege5, 'Вокальное искусство', '53.02.04', 110000, 22);
$this->createCollegeProgram($artCollege5, 'Оркестровые духовые инструменты', '53.02.03', 100000, 20);
$this->createCollegeProgram($artCollege5, 'Хоровое дирижирование', '53.02.06', 115000, 18);

// Новосибирский областной колледж культуры
$this->createCollegeProgram($artCollege6, 'Актёрское искусство', '52.02.04', 100000, 20);
$this->createCollegeProgram($artCollege6, 'Хореографическое творчество', '52.02.01', 95000, 22);
$this->createCollegeProgram($artCollege6, 'Народное художественное творчество', '51.02.02', 90000, 25);
$this->createCollegeProgram($artCollege6, 'Музыкальное искусство эстрады', '53.02.05', 105000, 18);

$this->command->info('✅ Творческие колледжи и программы добавлены!');

// ========== ПРОГРАММЫ ДЛЯ НОВЫХ КОЛЛЕДЖЕЙ ==========

// Ульяновский техникум информационных технологий
$this->createCollegeProgram($college23, 'Программирование', '09.02.07', 58000, 45);
$this->createCollegeProgram($college23, 'Информационные системы', '09.02.04', 56000, 40);
$this->createCollegeProgram($college23, 'Компьютерные сети', '09.02.02', 55000, 40);

// Самарский колледж информационных технологий
$this->createCollegeProgram($college24, 'Программная инженерия', '09.02.07', 62000, 50);
$this->createCollegeProgram($college24, 'Информационная безопасность', '10.02.01', 65000, 35);
$this->createCollegeProgram($college24, 'Разработка веб-приложений', '09.02.07', 60000, 45);

// Ростовский-на-Дону колледж связи и информатики
$this->createCollegeProgram($college25, 'Сети связи', '11.02.02', 60000, 50);
$this->createCollegeProgram($college25, 'Информационные системы', '09.02.04', 58000, 45);
$this->createCollegeProgram($college25, 'Программирование', '09.02.07', 62000, 50);

// Ставропольский колледж сервиса и технологий
$this->createCollegeProgram($college26, 'Туризм', '43.02.10', 52000, 40);
$this->createCollegeProgram($college26, 'Гостиничное дело', '43.02.14', 55000, 35);
$this->createCollegeProgram($college26, 'Предпринимательство', '38.02.01', 50000, 45);

// Воронежский техникум информационных технологий
$this->createCollegeProgram($college27, 'Программирование', '09.02.07', 58000, 50);
$this->createCollegeProgram($college27, 'Информационные системы', '09.02.04', 56000, 45);
$this->createCollegeProgram($college27, 'Сетевое администрирование', '09.02.06', 55000, 40);

// Ярославский колледж индустрии питания
$this->createCollegeProgram($college28, 'Технология продукции питания', '19.02.10', 52000, 50);
$this->createCollegeProgram($college28, 'Поварское и кондитерское дело', '43.02.15', 55000, 55);

// Томский техникум информационных технологий
$this->createCollegeProgram($college29, 'Программирование', '09.02.07', 60000, 50);
$this->createCollegeProgram($college29, 'Информационные системы', '09.02.04', 58000, 45);
$this->createCollegeProgram($college29, 'Компьютерные системы', '09.02.01', 55000, 40);

// Иркутский техникум авиастроения и материалообработки
$this->createCollegeProgram($college30, 'Машиностроение', '15.02.08', 55000, 45);
$this->createCollegeProgram($college30, 'Авиастроение', '24.02.01', 60000, 40);

// Хабаровский колледж информационных технологий
$this->createCollegeProgram($college31, 'Программирование', '09.02.07', 58000, 45);
$this->createCollegeProgram($college31, 'Информационные системы', '09.02.04', 56000, 40);
$this->createCollegeProgram($college31, 'Компьютерные сети', '09.02.02', 55000, 40);

// Калининградский техникум сервиса и туризма
$this->createCollegeProgram($college32, 'Туризм', '43.02.10', 55000, 40);
$this->createCollegeProgram($college32, 'Гостиничное дело', '43.02.14', 58000, 35);
$this->createCollegeProgram($college32, 'Сервис', '43.02.11', 52000, 40);


// ========== МЕДИЦИНСКИЕ КОЛЛЕДЖИ ==========

$medCollege1 = University::firstOrCreate([
    'name' => 'Челябинский медицинский колледж',
    'city' => 'Челябинск',
    'description' => 'Колледж для подготовки медицинских специалистов среднего звена.',
    'website' => 'https://chmk.ru',
    'rating' => 4.3,
]);

$medCollege2 = University::firstOrCreate([
    'name' => 'Екатеринбургский медицинский колледж',
    'city' => 'Екатеринбург',
    'description' => 'Колледж для подготовки медсестёр, фельдшеров и лаборантов.',
    'website' => 'https://emk.ru',
    'rating' => 4.2,
]);

$medCollege3 = University::firstOrCreate([
    'name' => 'Казанский медицинский колледж',
    'city' => 'Казань',
    'description' => 'Колледж для подготовки медицинских работников.',
    'website' => 'https://kmk.ru',
    'rating' => 4.3,
]);

$medCollege4 = University::firstOrCreate([
    'name' => 'Новосибирский медицинский колледж',
    'city' => 'Новосибирск',
    'description' => 'Колледж для подготовки медицинских специалистов.',
    'website' => 'https://nmk.ru',
    'rating' => 4.2,
]);

// Программы
$this->createCollegeProgram($medCollege1, 'Лечебное дело', '31.02.01', 60000, 50);
$this->createCollegeProgram($medCollege1, 'Сестринское дело', '34.02.01', 55000, 60);

$this->createCollegeProgram($medCollege2, 'Лечебное дело', '31.02.01', 62000, 55);
$this->createCollegeProgram($medCollege2, 'Сестринское дело', '34.02.01', 58000, 65);

$this->createCollegeProgram($medCollege3, 'Лабораторная диагностика', '31.02.03', 58000, 40);
$this->createCollegeProgram($medCollege3, 'Фармация', '33.02.01', 60000, 35);

$this->createCollegeProgram($medCollege4, 'Сестринское дело', '34.02.01', 55000, 70);
$this->createCollegeProgram($medCollege4, 'Лечебное дело', '31.02.01', 60000, 45);

// ========== КОЛЛЕДЖИ МАРКЕТИНГА ==========

$marketCollege1 = University::firstOrCreate([
    'name' => 'Челябинский колледж маркетинга и торговли',
    'city' => 'Челябинск',
    'description' => 'Колледж для подготовки специалистов в сфере маркетинга, рекламы и торговли.',
    'website' => 'https://chkmt.ru',
    'rating' => 4.0,
]);

$marketCollege2 = University::firstOrCreate([
    'name' => 'Пермский колледж маркетинга',
    'city' => 'Пермь',
    'description' => 'Колледж для подготовки маркетологов и менеджеров по продажам.',
    'website' => 'https://pkm.ru',
    'rating' => 4.1,
]);

$this->createCollegeProgram($marketCollege1, 'Маркетинг', '38.02.04', 60000, 40);
$this->createCollegeProgram($marketCollege1, 'Реклама', '42.02.02', 58000, 35);

$this->createCollegeProgram($marketCollege2, 'Маркетинг', '38.02.04', 62000, 45);
$this->createCollegeProgram($marketCollege2, 'Коммерция', '38.02.04', 58000, 40);

// ========== ЭКОНОМИЧЕСКИЕ КОЛЛЕДЖИ ==========

$econCollege1 = University::firstOrCreate([
    'name' => 'Уральский экономический колледж',
    'city' => 'Екатеринбург',
    'description' => 'Колледж для подготовки экономистов и бухгалтеров.',
    'website' => 'https://uek.ru',
    'rating' => 4.1,
]);

$econCollege2 = University::firstOrCreate([
    'name' => 'Казанский экономический колледж',
    'city' => 'Казань',
    'description' => 'Колледж для подготовки экономистов, финансистов и бухгалтеров.',
    'website' => 'https://kek.ru',
    'rating' => 4.2,
]);

$this->createCollegeProgram($econCollege1, 'Экономика и бухгалтерский учёт', '38.02.01', 58000, 50);
$this->createCollegeProgram($econCollege1, 'Финансы', '38.02.06', 60000, 40);

$this->createCollegeProgram($econCollege2, 'Экономика и бухгалтерский учёт', '38.02.01', 60000, 55);
$this->createCollegeProgram($econCollege2, 'Страховое дело', '38.02.02', 58000, 35);

// ========== КОЛЛЕДЖИ УПРАВЛЕНИЕ ПЕРСОНАЛОМ ==========

$hrCollege1 = University::firstOrCreate([
    'name' => 'Новосибирский колледж управления и технологий',
    'city' => 'Новосибирск',
    'description' => 'Колледж для подготовки HR-специалистов, менеджеров и управленцев.',
    'website' => 'https://nkut.ru',
    'rating' => 4.0,
]);

$hrCollege2 = University::firstOrCreate([
    'name' => 'Московский колледж управления',
    'city' => 'Москва',
    'description' => 'Колледж для подготовки управленческих кадров.',
    'website' => 'https://mku.ru',
    'rating' => 4.3,
]);

$this->createCollegeProgram($hrCollege1, 'Управление персоналом', '38.02.04', 60000, 40);
$this->createCollegeProgram($hrCollege1, 'Документационное обеспечение управления', '38.02.04', 58000, 45);

$this->createCollegeProgram($hrCollege2, 'Управление персоналом', '38.02.04', 68000, 35);
$this->createCollegeProgram($hrCollege2, 'Менеджмент', '38.02.04', 65000, 40);

// ========== ЛИНГВИСТИЧЕСКИЕ КОЛЛЕДЖИ ==========



$langCollege2 = University::firstOrCreate([
    'name' => 'Пермский колледж иностранных языков',
    'city' => 'Пермь',
    'description' => 'Колледж для подготовки переводчиков и лингвистов.',
    'website' => 'https://pkiz.ru',
    'rating' => 4.0,
]);



$this->createCollegeProgram($langCollege2, 'Переводческое дело', '45.02.01', 58000, 30);
$this->createCollegeProgram($langCollege2, 'Документационное обеспечение перевода', '45.02.01', 55000, 25);

// ========== ДРУГИЕ ПРОГРАММЫ (разнообразие) ==========

// Юридические
$lawCollege1 = University::firstOrCreate([
    'name' => 'Челябинский юридический колледж',
    'city' => 'Челябинск',
    'description' => 'Колледж для подготовки юристов и правоведов.',
    'website' => 'https://chjuk.ru',
    'rating' => 4.0,
]);

$this->createCollegeProgram($lawCollege1, 'Право и организация социального обеспечения', '40.02.01', 58000, 45);
$this->createCollegeProgram($lawCollege1, 'Правоохранительная деятельность', '40.02.02', 60000, 35);

// Инженерные
$engCollege1 = University::firstOrCreate([
    'name' => 'Свердловский инженерный колледж',
    'city' => 'Екатеринбург',
    'description' => 'Колледж для подготовки инженерных кадров.',
    'website' => 'https://sik.ru',
    'rating' => 4.1,
]);

$this->createCollegeProgram($engCollege1, 'Машиностроение', '15.02.08', 60000, 50);
$this->createCollegeProgram($engCollege1, 'Сварочное производство', '22.02.06', 58000, 45);

// Культура и искусство
$artCollege1 = University::firstOrCreate([
    'name' => 'Челябинский колледж культуры',
    'city' => 'Челябинск',
    'description' => 'Колледж для подготовки работников культуры.',
    'website' => 'https://chkk.ru',
    'rating' => 4.0,
]);

$this->createCollegeProgram($artCollege1, 'Социально-культурная деятельность', '51.02.02', 55000, 40);
$this->createCollegeProgram($artCollege1, 'Библиотековедение', '51.02.03', 52000, 35);

// ========== ПРОГРАММЫ КОЛЛЕДЖЕЙ С РАЗНЫМИ ФОРМАМИ ОБУЧЕНИЯ ==========

// Заочная форма (СПО)
$this->createCollegeProgram($college5, 'Экономика и бухгалтерский учёт (заочная)', '38.02.01', 45000, 40, 'extramural');
$this->createCollegeProgram($college6, 'Менеджмент (заочный)', '38.02.04', 42000, 35, 'extramural');
$this->createCollegeProgram($college8, 'Преподавание в начальных классах (заочное)', '44.02.02', 35000, 40, 'extramural');
$this->createCollegeProgram($college8, 'Дошкольное образование (заочное)', '44.02.01', 35000, 45, 'extramural');
$this->createCollegeProgram($college10, 'Право и организация соцобеспечения (заочное)', '40.02.01', 38000, 30, 'extramural');
$this->createCollegeProgram($college11, 'Информационные технологии (заочные)', '09.02.07', 40000, 30, 'extramural');
$this->createCollegeProgram($college16, 'Технология продукции питания (заочная)', '19.02.10', 35000, 30, 'extramural');
$this->createCollegeProgram($college18, 'Торговое дело (заочное)', '38.02.04', 35000, 35, 'extramural');
$this->createCollegeProgram($medCollege1, 'Сестринское дело (заочное)', '34.02.01', 38000, 35, 'extramural');
$this->createCollegeProgram($medCollege4, 'Лечебное дело (заочное)', '31.02.01', 40000, 30, 'extramural');

// Очно-заочная (вечерняя) для колледжей
$this->createCollegeProgram($college5, 'Право и организация соцобеспечения (очно-заочное)', '40.02.01', 48000, 30, 'part-time');
$this->createCollegeProgram($college6, 'Банковское дело (очно-заочное)', '38.02.07', 48000, 25, 'part-time');
$this->createCollegeProgram($college8, 'Коррекционная педагогика (очно-заочная)', '44.02.03', 40000, 25, 'part-time');
$this->createCollegeProgram($college10, 'Экономика и бухгалтерский учёт (очно-заочное)', '38.02.01', 42000, 30, 'part-time');
$this->createCollegeProgram($college16, 'Гостиничный сервис (очно-заочный)', '43.02.14', 40000, 25, 'part-time');

// Дистанционная для колледжей
$this->createCollegeProgram($college1, 'Информационные системы (дистанционные)', '09.02.04', 45000, 20, 'distance');
$this->createCollegeProgram($college3, 'Информационные системы (дистанционные)', '09.02.04', 45000, 20, 'distance');
$this->createCollegeProgram($college7, 'Техническое обслуживание вычислительной техники (дистанционное)', '09.02.02', 35000, 20, 'distance');
$this->createCollegeProgram($college9, 'Программирование (дистанционное)', '09.02.07', 42000, 25, 'distance');
$this->createCollegeProgram($college22, 'Информационные системы (дистанционные)', '09.02.04', 38000, 20, 'distance');
    }
    
     private function createCollegeProgram($college, $name, $code, $price, $budgetPlaces, $studyForm = 'full-time')
    {
        $exists = Program::where('university_id', $college->university_id)
                        ->where('name', $name)
                        ->where('code', $code)
                        ->exists();
        
        if (!$exists) {
            Program::create([
                'university_id' => $college->university_id,
                'name' => $name,
                'code' => $code,
                'description' => $this->getCollegeDescription($name),
                'exams' => null,
                'budget_places' => $budgetPlaces,
                'price' => $price,
                'duration_of_training' => 4,
                'study_form' => $studyForm,
            ]);
        }
    }
    
    private function getCollegeDescription($programName)
    {
        $descriptions = [
            // IT и программирование
             'Дизайн (по отраслям)' => [
                'about' => 'Студенты изучают графический дизайн, 3D-моделирование, веб-дизайн, дизайн одежды и интерьеров. Осваивают Adobe Photoshop, Illustrator, Figma, CorelDRAW, 3ds Max. Создают макеты сайтов, фирменный стиль, анимацию, разрабатывают дизайн-проекты.',
                'career' => 'Графический дизайнер, веб-дизайнер, UI/UX-дизайнер, дизайнер интерьеров, дизайнер одежды, 3D-дизайнер, иллюстратор.'
            ],
            'Разработка и управление программным обеспечением' => [
                'about' => 'Студенты изучают языки программирования (Python, Java, C++, JavaScript), базы данных, веб-технологии, мобильную разработку, управление IT-проектами, тестирование ПО. Учатся создавать веб- и мобильные приложения.',
                'career' => 'Разработчик ПО, веб-разработчик, мобильный разработчик, программист, специалист по тестированию, менеджер IT-проектов.'
            ],
            'Торговое дело' => [
                'about' => 'Студенты изучают коммерцию, маркетинг, логистику, управление продажами, мерчандайзинг, предпринимательство. Учатся анализировать рынок, управлять ассортиментом, работать с поставщиками и клиентами.',
                'career' => 'Менеджер по продажам, коммерческий директор, товаровед, маркетолог, предприниматель, специалист по закупкам.'
            ],
            'Банковское дело' => [
                'about' => 'Студенты изучают банковские операции (кредитование, вклады, расчёты), банковский учёт, финансовый анализ, работу с клиентами, управление банковскими продуктами.',
                'career' => 'Специалист банка, кредитный специалист, операционист, андеррайтер, менеджер по работе с клиентами.'
            ],
            'Туризм и гостеприимство' => [
                'about' => 'Студенты изучают туризм, гостиничный сервис, экскурсионную деятельность, системы бронирования, маркетинг в туризме, управление отелями.',
                'career' => 'Менеджер по туризму, администратор отеля, экскурсовод, специалист по бронированию, event-менеджер.'
            ],
            'Информационные системы и программирование' => [
                'about' => 'Студенты изучают основы программирования, базы данных, веб-технологии, разработку мобильных приложений, языки программирования (Python, Java, C#, PHP, JavaScript), проектирование информационных систем, тестирование ПО. Учатся создавать и сопровождать информационные системы для предприятий и организаций. Проходят практику в IT-компаниях.',
                'career' => 'Программист, разработчик веб-приложений, специалист по информационным системам, администратор баз данных, тестировщик ПО, технический писатель.'
            ],
            'Программирование в компьютерных системах' => [
                'about' => 'Студенты изучают алгоритмизацию и программирование, языки программирования (C++, C#, Java, Python), объектно-ориентированное программирование, технологии разработки ПО, базы данных, компьютерные сети, системное программирование. Учатся разрабатывать, отлаживать и тестировать программное обеспечение для компьютерных систем.',
                'career' => 'Программист, разработчик ПО, специалист по тестированию, инженер-программист, разработчик приложений, системный программист.'
            ],
            'Программная инженерия' => [
                'about' => 'Студенты изучают современные методологии разработки ПО (Agile, Scrum), языки программирования (Java, Python, C++, JavaScript), управление IT-проектами, архитектуру программного обеспечения, технологии тестирования и сопровождения. Учатся работать в команде разработчиков, использовать системы контроля версий Git, проектировать пользовательские интерфейсы.',
                'career' => 'Разработчик ПО, software engineer, веб-разработчик, разработчик мобильных приложений, системный аналитик, технический лид, менеджер IT-проектов.'
            ],
            'Разработка веб-приложений' => [
                'about' => 'Студенты изучают фронтенд-разработку (HTML, CSS, JavaScript, React/Vue/Angular), бэкенд-разработку (PHP, Python/Django, Node.js), базы данных (MySQL, PostgreSQL), создание REST API, администрирование серверов, веб-дизайн и UX/UI, системы контроля версий Git. Проходят практику в веб-студиях.',
                'career' => 'Фронтенд-разработчик, бэкенд-разработчик, фулстек-разработчик, веб-дизайнер, администратор сайтов, специалист по CMS (WordPress, Bitrix, Tilda).'
            ],
            'Компьютерные сети' => [
                'about' => 'Студенты изучают архитектуру компьютерных сетей, сетевое оборудование (маршрутизаторы, коммутаторы), протоколы TCP/IP, технологии локальных и глобальных сетей, администрирование серверов (Windows/Linux), сетевую безопасность (межсетевые экраны, VPN), беспроводные сети Wi-Fi. Проходят практику в IT-отделах и дата-центрах.',
                'career' => 'Сетевой администратор, инженер по сетевым технологиям, системный администратор, специалист по информационной безопасности, технический специалист поддержки, DevOps-инженер.'
            ],
            'Сетевое и системное администрирование' => [
                'about' => 'Студенты изучают администрирование операционных систем (Windows Server, Linux), сетевое администрирование, управление серверами и инфраструктурой, виртуализацию (VMware, VirtualBox), облачные технологии, мониторинг систем, резервное копирование, bash и PowerShell скриптинг.',
                'career' => 'Системный администратор, сетевой администратор, DevOps-инженер, специалист по облачным решениям (AWS, Azure, Yandex Cloud), инженер технической поддержки, администратор баз данных.'
            ],
            'Информационная безопасность' => [
                'about' => 'Студенты изучают защиту информации, криптографию, антивирусную защиту, безопасность компьютерных сетей (Firewall, VPN, IDS/IPS), анализ защищённости систем (пентест), защиту от хакерских атак, правовые аспекты ИБ (ФСТЭК, персональные данные). Проходят практику в центрах информационной безопасности.',
                'career' => 'Специалист по информационной безопасности, инженер-криптограф, системный администратор безопасности, аналитик ИБ, пентестер, аудитор ИБ, инженер по антивирусной защите.'
            ],
            'Обеспечение информационной безопасности' => [
                'about' => 'Студенты изучают основы информационной безопасности, защиту компьютерных систем и сетей, методы шифрования, электронную подпись, безопасность веб-приложений, защиту персональных данных, нормативно-правовую базу (152-ФЗ, требования ФСТЭК), расследование компьютерных инцидентов.',
                'career' => 'Специалист по защите информации, инженер по информационной безопасности, аудитор ИБ, специалист по защите персональных данных, сотрудник ФСТЭК.'
            ],
            
            // Архитектура, дизайн, строительство
            'Архитектура' => [
                'about' => 'Студенты изучают архитектурное проектирование, композицию и формообразование, строительные материалы и конструкции, инженерную графику (AutoCAD, ArchiCAD, Revit), основы градостроительства, ландшафтную архитектуру, дизайн интерьеров, макетирование. Проходят практику в архитектурных бюро.',
                'career' => 'Архитектор, помощник архитектора, проектировщик, дизайнер интерьеров, ландшафтный архитектор, BIM-специалист, инженер-строитель.'
            ],
            'Дизайн (по отраслям)' => [
                'about' => 'Студенты изучают композицию, цветоведение, типографику, основы рисунка и живописи, графический дизайн, веб-дизайн (Figma, Adobe XD), дизайн интерьеров, ландшафтный дизайн. Осваивают профессиональные программы (Adobe Photoshop, Illustrator, InDesign, CorelDRAW, SketchUp, 3ds Max).',
                'career' => 'Графический дизайнер, веб-дизайнер, UI/UX-дизайнер, дизайнер интерьеров, ландшафтный дизайнер, арт-директор, дизайнер полиграфии.'
            ],
            'Строительство и эксплуатация зданий' => [
                'about' => 'Студенты изучают строительные материалы и технологии, механику грунтов, инженерную геологию, теплогазоснабжение, водоснабжение, вентиляцию, электроснабжение, сметное дело. Осваивают AutoCAD, Revit, ArchiCAD, учатся читать и создавать строительные чертежи, проводить геодезические работы.',
                'career' => 'Инженер-строитель, прораб, техник-строитель, специалист по эксплуатации зданий, инженер-сметчик, технический надзор, геодезист.'
            ],
            'Автоматизация технологических процессов' => [
                'about' => 'Студенты изучают системы автоматизации (SCADA, ПЛК), промышленные контроллеры, датчики и исполнительные механизмы, программирование контроллеров (CoDeSys, TIA Portal), управление промышленными роботами, промышленные сети, мехатронику. Проходят практику на производственных предприятиях.',
                'career' => 'Инженер-автоматизатор, специалист по промышленной автоматизации, программист ПЛК, системный интегратор, наладчик оборудования, инженер АСУ ТП.'
            ],
            
            // Экономика, бухгалтерия, право
            'Экономика и бухгалтерский учёт' => [
                'about' => 'Студенты изучают бухгалтерский учёт, налоги и налогообложение, экономику предприятия, финансовый анализ, аудит, управленческий учёт, бюджетирование. Осваивают 1С:Бухгалтерию, Excel на продвинутом уровне. Проходят практику в бухгалтерских отделах и аудиторских компаниях.',
                'career' => 'Бухгалтер, экономист, помощник аудитора, налоговый консультант, финансовый аналитик, специалист по учёту, экономист на предприятии.'
            ],
            'Банковское дело' => [
                'about' => 'Студенты изучают банковские операции (кредитование, вклады, расчёты), банковский учёт, банковский менеджмент, финансы и кредит, денежное обращение, работу с клиентами. Осваивают банковское программное обеспечение, учатся оценивать кредитоспособность заёмщиков, работать с платёжными системами.',
                'career' => 'Специалист банковского дела, кредитный специалист, операционист, менеджер по работе с клиентами, андеррайтер, сотрудник отдела розничного/корпоративного бизнеса.'
            ],
            'Менеджмент по отраслям' => [
                'about' => 'Студенты изучают основы менеджмента, управление персоналом, маркетинг, бизнес-планирование, логистику, управление качеством, организационное поведение. Учатся принимать управленческие решения, работать с командой, анализировать эффективность бизнес-процессов.',
                'career' => 'Менеджер, руководитель отдела, специалист по управлению персоналом (HR), специалист по управлению качеством, бизнес-аналитик, администратор.'
            ],
            'Право и организация соцобеспечения' => [
                'about' => 'Студенты изучают основы права, гражданское, трудовое, семейное, пенсионное, социальное право, основы судопроизводства. Учатся составлять юридические документы, работать с законодательством, консультировать граждан по вопросам соцобеспечения. Проходят практику в юридических отделах и соцзащите.',
                'career' => 'Юрисконсульт, специалист по социальной работе, помощник юриста, специалист ПФР, сотрудник органов социальной защиты, нотариус, помощник судьи.'
            ],
            'Правоохранительная деятельность' => [
                'about' => 'Студенты изучают уголовное и административное право, криминалистику, оперативно-розыскную деятельность, дознание, предварительное расследование, тактику следственных действий, специальную технику. Проходят практику в правоохранительных органах (полиция, следственный комитет, прокуратура).',
                'career' => 'Сотрудник полиции (ППС, участковый, следователь, дознаватель), сотрудник следственного комитета, сотрудник прокуратуры, судебный пристав, сотрудник ФСИН, специалист-криминалист.'
            ],
            'Страховое дело' => [
                'about' => 'Студенты изучают страхование (ОМС, ДМС, КАСКО, ОСАГО, страхование имущества, ответственности, жизни и здоровья), андеррайтинг, урегулирование убытков, перестрахование, актуарные расчёты. Учатся оценивать риски, рассчитывать страховые премии, работать с клиентами по урегулированию страховых случаев.',
                'career' => 'Страховой агент, андеррайтер, урегулировщик убытков, специалист по продажам страховых продуктов, аналитик в страховой компании, актуарий.'
            ],
            
            // Педагогика
            'Преподавание в начальных классах' => [
                'about' => 'Студенты изучают педагогику, психологию (возрастную, педагогическую), методики преподавания русского языка, математики, чтения, окружающего мира, изобразительного искусства, технологии. Учатся работать с детьми младшего школьного возраста, разрабатывать уроки, взаимодействовать с родителями. Проходят педагогическую практику в школах.',
                'career' => 'Учитель начальных классов, педагог-организатор, воспитатель группы продлённого дня, репетитор, методист, педагог дополнительного образования.'
            ],
            'Дошкольное образование' => [
                'about' => 'Студенты изучают дошкольную педагогику и психологию, методики развития детей раннего возраста (развитие речи, математика, рисование, лепка, музыка, физическая культура). Учатся организовывать игровую и образовательную деятельность, работать с родителями, создавать развивающую среду. Проходят практику в детских садах.',
                'career' => 'Воспитатель детского сада, педагог-психолог, специалист по раннему развитию, методист ДОУ, няня-воспитатель, руководитель кружка, гувернантка.'
            ],
            'Коррекционная педагогика' => [
                'about' => 'Студенты изучают специальную педагогику и психологию, коррекционную педагогику, логопедию, психолого-педагогическую диагностику, коррекционно-развивающее обучение, методики работы с детьми с ОВЗ (ограниченными возможностями здоровья). Проходят практику в коррекционных школах, центрах и реабилитационных учреждениях.',
                'career' => 'Учитель-логопед, педагог-дефектолог, специальный психолог, воспитатель коррекционных групп, специалист по работе с детьми с ОВЗ, сурдопедагог, тифлопедагог.'
            ],
            
            // Туризм и гостеприимство
            'Туризм и гостеприимство' => [
                'about' => 'Студенты изучают организацию туристической деятельности, гостиничный сервис, ресторанное дело, экскурсионную деятельность, технологии продаж туристических продуктов, системы бронирования. Проходят практику в турагентствах, отелях, ресторанах.',
                'career' => 'Менеджер по туризму, администратор гостиницы, экскурсовод, специалист по бронированию, менеджер по работе с клиентами, управляющий отелем, event-менеджер.'
            ],
            
            // Технические специальности
            'Электроснабжение' => [
                'about' => 'Студенты изучают электроснабжение предприятий и городов, электрические сети и системы, электрооборудование, релейную защиту, автоматику, электропривод. Учатся проектировать системы электроснабжения, проводить расчёты нагрузок, обслуживать электрооборудование.',
                'career' => 'Инженер-электрик, энергетик предприятия, специалист по электроснабжению, монтажник электрооборудования, инженер по релейной защите, диспетчер электросетей.'
            ],
            'Техническое обслуживание вычислительной техники' => [
                'about' => 'Студенты изучают устройство и архитектуру компьютеров, периферийное оборудование, диагностику и ремонт компьютерной техники, монтаж и настройку ПО, компьютерные сети, техническое обслуживание оргтехники.',
                'career' => 'Компьютерный мастер, системный администратор, специалист по ремонту и обслуживанию ПК, техник по ремонту ноутбуков и компьютеров, специалист сервисного центра.'
            ],
            'Компьютерные системы и комплексы' => [
                'about' => 'Студенты изучают архитектуру компьютерных систем, микропроцессорные системы, периферийное оборудование, операционные системы, базы данных, компьютерные сети. Учатся собирать, настраивать и обслуживать компьютерные системы и комплексы.',
                'career' => 'Специалист по компьютерным системам, системный администратор, инженер-системотехник, администратор серверов, технический специалист поддержки.'
            ],

            // Дополнительные IT и программирование
'Информационные системы и технологии' => [
    'about' => 'Студенты изучают проектирование, разработку и сопровождение информационных систем. Осваивают базы данных, языки программирования (Python, Java, C#), веб-технологии, системное администрирование, облачные решения. Учатся создавать и внедрять информационные системы на предприятиях.',
    'career' => 'Специалист по информационным системам, разработчик ПО, администратор баз данных, системный аналитик, технический писатель, ИТ-специалист.'
],
'Программирование' => [
    'about' => 'Студенты изучают основы алгоритмизации и программирования, языки программирования (Python, Java, C++, JavaScript), объектно-ориентированное программирование, разработку веб-приложений и мобильных приложений, базы данных, тестирование ПО. Проходят практику в IT-компаниях.',
    'career' => 'Программист, разработчик ПО, веб-разработчик, мобильный разработчик, специалист по тестированию, технический специалист.'
],
'Строительство автомобильных дорог' => [
    'about' => 'Студенты изучают проектирование, строительство и эксплуатацию автомобильных дорог и аэродромов. Осваивают дорожно-строительные материалы, геодезию, организацию дорожного движения, сметное дело, AutoCAD. Проходят практику на дорожно-строительных предприятиях.',
    'career' => 'Инженер-строитель автомобильных дорог, техник-дорожник, мастер строительного участка, геодезист, специалист по эксплуатации дорог, прораб.'
],
'Транспортное строительство' => [
    'about' => 'Студенты изучают проектирование, строительство и эксплуатацию транспортных сооружений (мосты, тоннели, путепроводы). Осваивают строительные конструкции, инженерную графику, геодезию, технологии строительства транспортных объектов.',
    'career' => 'Инженер-строитель транспортных сооружений, техник-строитель, мастер строительного участка, специалист по эксплуатации транспортных объектов.'
],
'Мехатроника и робототехника' => [
    'about' => 'Студенты изучают проектирование, программирование и обслуживание мехатронных систем и промышленных роботов. Осваивают микроконтроллеры (Arduino, STM32), датчики, исполнительные механизмы, системы автоматизации, промышленные сети.',
    'career' => 'Инженер-мехатроник, специалист по промышленной робототехнике, программист ПЛК, наладчик оборудования, системный интегратор.'
],
'Радиотехника' => [
    'about' => 'Студенты изучают радиотехнические системы, электронику, схемотехнику, цифровую обработку сигналов, радиоприёмные и радиопередающие устройства, антенно-фидерные устройства. Проходят практику на радиотехнических предприятиях.',
    'career' => 'Инженер-радиотехник, специалист по радиоэлектронике, техник по ремонту радиооборудования, монтажник РЭА, специалист по системам связи.'
],
'Сети связи и телекоммуникации' => [
    'about' => 'Студенты изучают принципы построения сетей связи, телекоммуникационные технологии, цифровые системы передачи, мобильные и спутниковые системы связи, волоконно-оптические линии связи, оборудование операторов связи.',
    'career' => 'Инженер связи, специалист по телекоммуникациям, техник по обслуживанию сетей связи, монтажник ВОЛС, специалист по мобильной связи.'
],
'Технология продукции общественного питания' => [
    'about' => 'Студенты изучают технологию приготовления блюд, организацию производства на предприятиях общественного питания, санитарные нормы, контроль качества продукции, основы рационального питания. Осваивают технологии обработки продуктов, приготовления горячих и холодных блюд, напитков, мучных изделий.',
    'career' => 'Технолог общественного питания, повар, шеф-повар, калькулятор, менеджер ресторана, организатор питания, предприниматель в сфере общепита.'
],
'Коммерция' => [
    'about' => 'Студенты изучают коммерческую деятельность, торговое дело, маркетинг, логистику, управление продажами, мерчандайзинг, документооборот в торговле. Учатся работать с поставщиками и покупателями, анализировать рынок, управлять ассортиментом.',
    'career' => 'Менеджер по продажам, коммерческий агент, специалист по закупкам, менеджер по работе с клиентами, руководитель отдела продаж, товаровед.'
],
'Гостиничный сервис' => [
    'about' => 'Студенты изучают организацию гостиничного сервиса, стандарты обслуживания, управление гостиничным предприятием, бронирование, приём и размещение гостей, работу с персоналом. Проходят практику в отелях и гостиничных комплексах.',
    'career' => 'Администратор отеля, менеджер рецепции, менеджер по бронированию, специалист по работе с гостями, управляющий отелем.'
],
'Промышленная автоматизация' => [
    'about' => 'Студенты изучают системы автоматизации промышленных процессов, программируемые логические контроллеры (ПЛК), SCADA-системы, промышленные сети, датчики и исполнительные механизмы. Проходят практику на промышленных предприятиях.',
    'career' => 'Инженер-автоматизатор, программист ПЛК, системный интегратор, наладчик оборудования, специалист АСУ ТП.'
],
'Поварское и кондитерское дело' => [
    'about' => 'Студенты изучают технологию приготовления блюд и кондитерских изделий, организацию работы кухни, санитарные нормы, контроль качества. Осваивают европейскую, восточную и русскую кухни, выпечку, десерты, украшение блюд. Проходят практику в ресторанах и кафе.',
    'career' => 'Повар, кондитер, пекарь, шеф-повар, технолог общественного питания, калькулятор, предприниматель в сфере кейтеринга.'
],
'Торговое дело' => [
    'about' => 'Студенты изучают организацию торговли, мерчандайзинг, логистику, управление ассортиментом, ценообразование, работу с кассовым оборудованием, складской учёт, управление розничной точкой.',
    'career' => 'Менеджер торгового зала, товаровед, специалист по закупкам, руководитель розничной точки, менеджер по продажам, управляющий магазином.'
],
'Предпринимательство' => [
    'about' => 'Студенты изучают основы предпринимательской деятельности, бизнес-планирование, финансы, маркетинг, налоговую грамотность, юридические аспекты бизнеса, управление малым бизнесом.',
    'career' => 'Предприниматель, бизнес-консультант, менеджер малого бизнеса, специалист по развитию бизнеса, руководитель стартапа.'
],
'Машиностроение' => [
    'about' => 'Студенты изучают технологию машиностроения, металлорежущие станки и инструменты, автоматизацию производства, машиностроительное черчение, материаловедение. Осваивают CAD-системы (Компас-3D, AutoCAD).',
    'career' => 'Техник-технолог, инженер-технолог машиностроения, конструктор, специалист по металлообработке, мастер цеха.'
],
'Металлургия' => [
    'about' => 'Студенты изучают технологию металлургического производства, металлургические печи, литейное производство, обработку металлов давлением, термическую обработку, металловедение. Проходят практику на металлургических заводах.',
    'career' => 'Техник-металлург, инженер-металлург, специалист по литейному производству, мастер металлургического цеха.'
],
'Геодезия и дистанционное зондирование' => [
    'about' => 'Студенты изучают геодезические приборы, топографическую съёмку, геодезические расчёты, системы координат, основы дистанционного зондирования Земли. Осваивают GPS/ГЛОНАСС, тахеометры, нивелиры, программы обработки данных.',
    'career' => 'Техник-геодезист, топограф, специалист по геодезическим работам, инженер-геодезист, картограф.'
],
'Землеустройство' => [
    'about' => 'Студенты изучают землеустроительное проектирование, земельный кадастр, земельное право, оценку земель, геодезические работы при землеустройстве. Осваивают программы для обработки данных.',
    'career' => 'Землеустроитель, специалист по кадастру, инженер-землеустроитель, специалист по земельно-имущественным отношениям.'
],
// Дополнительные описания для новых специальностей
'Предпринимательство' => [
    'about' => 'Студенты изучают основы предпринимательской деятельности, бизнес-планирование, финансы, маркетинг, налоговую грамотность, юридические аспекты бизнеса, управление малым бизнесом. Учатся разрабатывать бизнес-модели, привлекать инвестиции, вести переговоры, управлять рисками.',
    'career' => 'Предприниматель, бизнес-консультант, менеджер малого бизнеса, специалист по развитию бизнеса, руководитель стартапа, бизнес-аналитик.'
],
'Сети связи' => [
    'about' => 'Студенты изучают принципы построения сетей связи, цифровые системы передачи, мобильные и спутниковые системы связи, волоконно-оптические линии связи, оборудование операторов связи. Осваивают монтаж и настройку сетевого оборудования (Cisco, Huawei).',
    'career' => 'Инженер связи, специалист по телекоммуникациям, техник по обслуживанию сетей связи, монтажник ВОЛС, специалист по мобильной связи, сетевой инженер.'
],
'Сервис' => [
    'about' => 'Студенты изучают организацию сервисной деятельности, стандарты обслуживания клиентов, управление качеством услуг, технологии продаж, работу с обращениями клиентов, клиентский сервис в различных сферах (транспорт, связь, бытовые услуги, финансы).',
    'career' => 'Менеджер по сервису, специалист по работе с клиентами, руководитель отдела сервиса, администратор сервисного центра, клиентский менеджер, специалист сервисной поддержки.'
],
'Авиастроение' => [
    'about' => 'Студенты изучают проектирование, производство и эксплуатацию летательных аппаратов, конструкцию самолётов и вертолётов, авиационные двигатели, технологии авиастроения. Осваивают CAD-системы, методы испытаний авиатехники.',
    'career' => 'Техник-авиастроитель, инженер-конструктор авиационных систем, специалист по эксплуатации летательных аппаратов, техник по обслуживанию авиатехники, сборщик-сварщик авиастроения.'
],
// Медицинские
'Лечебное дело' => [
    'about' => 'Студенты изучают диагностику, лечение и профилактику заболеваний, оказание неотложной помощи, фармакологию, анатомию, физиологию, терапию. Проходят практику в больницах и поликлиниках.',
    'career' => 'Фельдшер, медицинская сестра, ассистент врача, работник скорой помощи, медбрат.'
],
'Сестринское дело' => [
    'about' => 'Студенты изучают уход за пациентами, проведение медицинских манипуляций, сестринский процесс, организацию сестринской деятельности, уход за тяжелобольными. Проходят практику в медицинских учреждениях.',
    'career' => 'Медицинская сестра (медбрат), палатная медсестра, процедурная медсестра, постовой медперсонал, операционная медсестра.'
],
'Лабораторная диагностика' => [
    'about' => 'Студенты изучают методы лабораторных исследований (анализ крови, мочи, кала), биохимию, микробиологию, паразитологию, работу с лабораторным оборудованием.',
    'career' => 'Медицинский лабораторный техник, лаборант КДЛ, работник диагностического центра, лаборант ПЦР-лаборатории.'
],
'Фармация' => [
    'about' => 'Студенты изучают фармакологию, технологию лекарственных средств, фармацевтическую химию, организацию работы аптек, правила отпуска лекарств. Проходят практику в аптеках и медцентрах.',
    'career' => 'Фармацевт, провизор-ассистент, работник аптеки, заведующий аптекой.'
],

// Маркетинг и реклама
'Маркетинг' => [
    'about' => 'Студенты изучают маркетинговые исследования, анализ рынка, рекламу, брендинг, ценообразование, дистрибуцию, упаковку, продвижение товаров. Проходят практику в маркетинговых агентствах.',
    'career' => 'Маркетолог, менеджер по рекламе, специалист по маркетинговым исследованиям, бренд-менеджер.'
],
'Реклама' => [
    'about' => 'Студенты изучают рекламные технологии, медиапланирование, дизайн рекламы, копирайтинг, SMM, рекламный менеджмент, психологию рекламы.',
    'career' => 'Менеджер по рекламе, копирайтер, креативный специалист, специалист по наружной рекламе, менеджер рекламных проектов.'
],
'Коммерция' => [
    'about' => 'Студенты изучают коммерческую деятельность, торговое дело, маркетинг, логистику, управление продажами, мерчандайзинг, документооборот в торговле.',
    'career' => 'Менеджер по продажам, коммерческий агент, специалист по закупкам, менеджер по работе с клиентами, товаровед.'
],

// Экономика
'Финансы' => [
    'about' => 'Студенты изучают финансовый менеджмент, налоги и налогообложение, банковское дело, инвестиции, бюджетную систему, финансовый анализ, бухгалтерский учёт.',
    'career' => 'Финансист, инвестиционный аналитик, налоговый инспектор, финансовый менеджер.'
],
'Страховое дело' => [
    'about' => 'Студенты изучают различные виды страхования (ОМС, ДМС, КАСКО, страхование имущества, жизни, здоровья), андеррайтинг, урегулирование убытков, перестрахование.',
    'career' => 'Страховой агент, андеррайтер, урегулировщик убытков, специалист по продажам страховых продуктов, аналитик в страховой компании.'
],

// Управление персоналом
'Управление персоналом' => [
    'about' => 'Студенты изучают кадровое делопроизводство, подбор персонала, мотивацию и стимулирование, корпоративную культуру, трудовое законодательство, управление персоналом в цифровой среде.',
    'career' => 'HR-менеджер, специалист по подбору персонала, менеджер по персоналу, кадровый специалист.'
],
'Документационное обеспечение управления' => [
    'about' => 'Студенты изучают документооборот на предприятии, делопроизводство, архивное дело, работу с оргтехникой, ведение кадровой документации, приказы и распоряжения.',
    'career' => 'Секретарь-делопроизводитель, офис-менеджер, специалист по кадровому делопроизводству, архивариус.'
],
'Менеджмент' => [
    'about' => 'Студенты изучают теорию управления, управление организацией, управление персоналом, маркетинг, бизнес-планирование, логистику, управление качеством, стратегический менеджмент.',
    'career' => 'Менеджер, руководитель отдела, управляющий предприятием, руководитель проектов, бизнес-аналитик.'
],

// Лингвистика и перевод
'Переводческое дело' => [
    'about' => 'Студенты изучают теорию перевода, практику перевода (письменный, устный, последовательный, синхронный), иностранные языки, основы языкознания, перевод в профессиональной сфере.',
    'career' => 'Переводчик, переводчик-референт, синхронный переводчик, лингвист-переводчик.'
],
'Иностранный язык' => [
    'about' => 'Студенты изучают теорию языка, фонетику, грамматику, лексикологию, практику устной и письменной речи, межкультурную коммуникацию, методику преподавания языков.',
    'career' => 'Учитель иностранного языка, лингвист, переводчик, специалист по международной коммуникации, репетитор.'
],
'Документационное обеспечение перевода' => [
    'about' => 'Студенты изучают письменный перевод, деловую переписку на иностранных языках, документооборот, терминологию, технический перевод, перевод в деловой сфере.',
    'career' => 'Переводчик документов, специалист по переводам, референт-переводчик, технический переводчик.'
],

// ========== ТВОРЧЕСКИЕ СПЕЦИАЛЬНОСТИ (СПО) ==========

'Инструментальное исполнительство (фортепиано)' => [
    'about' => 'Студенты изучают фортепианное исполнительство, музыкальную литературу, сольфеджио, гармонию, полифонию, педагогику фортепиано, ансамблевое исполнительство, концертмейстерское мастерство, историю музыки. Регулярно выступают на концертах и конкурсах, проходят педагогическую практику в музыкальных школах.',
    'career' => 'Концертный пианист, преподаватель фортепиано (ДМШ, колледж), концертмейстер, музыкальный руководитель, артист ансамбля, аккомпаниатор.'
],
'Вокальное искусство' => [
    'about' => 'Студенты изучают академический вокал, сценическое движение, актёрское мастерство, итальянский язык (вокальная фонетика), оперный класс, камерное пение, историю вокального искусства, постановку голоса. Участвуют в оперных спектаклях, концертах и вокальных конкурсах.',
    'career' => 'Оперный певец, камерный певец, артист хора, преподаватель вокала, артист музыкального театра, педагог по вокалу в ДМШ.'
],
'Хореографическое искусство' => [
    'about' => 'Студенты изучают классический танец, народно-сценический танец, современный танец, джаз-танец, историю балета, педагогику хореографии, методику преподавания танца, грим, сценическое движение. Участвуют в концертах, фестивалях и балетных постановках.',
    'career' => 'Артист балета, танцовщик ансамбля, педагог-хореограф (ДШИ, студии), балетмейстер, постановщик танцев, инструктор по танцам.'
],
'Актёрское искусство' => [
    'about' => 'Студенты изучают актёрское мастерство, сценическую речь, сценическое движение, грим, историю театра, танец, вокал, основы режиссуры. Участвуют в учебных спектаклях и театральных постановках, работают над этюдами и отрывками из пьес.',
    'career' => 'Актёр драматического театра, актёр кино, артист театра кукол, ведущий мероприятий, педагог по актёрскому мастерству, член театральной студии, конферансье.'
],
'Инструментальное исполнительство (скрипка)' => [
    'about' => 'Студенты изучают скрипичное исполнительство, оркестровый класс, камерный ансамбль, сольфеджио, гармонию, музыкальную литературу, историю скрипичного искусства, педагогику. Играют в оркестрах, участвуют в конкурсах и фестивалях.',
    'career' => 'Оркестровый музыкант, артист камерного ансамбля, концертный исполнитель, преподаватель скрипки (ДМШ), концертмейстер.'
],
'Дирижирование' => [
    'about' => 'Студенты изучают дирижёрскую технику, хороведение, хоровую аранжировку, вокал, фортепиано, музыкальную литературу, историю хорового искусства, методику работы с хором. Управляют учебным хором, готовят концертные программы.',
    'career' => 'Хормейстер, дирижёр хора, руководитель вокального коллектива, преподаватель хоровых дисциплин, регент церковного хора.'
],
'Теория музыки' => [
    'about' => 'Студенты изучают сольфеджио, гармонию, полифонию, анализ музыкальных произведений, музыкальную литературу, историю музыки, методику преподавания теоретических дисциплин, компьютерную аранжировку, музыкальную информатику.',
    'career' => 'Преподаватель музыкально-теоретических дисциплин (ДМШ, колледж), музыкальный редактор, лектор-музыковед, научный сотрудник, музыкальный критик.'
],
'Народные инструменты (баян, аккордеон)' => [
    'about' => 'Студенты изучают исполнительство на баяне/аккордеоне, ансамбль, оркестр народных инструментов, переложение, импровизацию, историю народных инструментов, педагогику. Участвуют в концертах и фестивалях народной музыки.',
    'career' => 'Артист оркестра народных инструментов, концертный исполнитель, преподаватель (ДМШ), ансамблист, музыкальный руководитель кружка.'
],
'Хореографическое творчество' => [
    'about' => 'Студенты изучают классический, народный, бальный, современный танец, историю хореографии, педагогику, методику преподавания танца, постановочную работу, грим и сценический костюм. Учатся создавать танцевальные номера.',
    'career' => 'Руководитель хореографического коллектива, педагог-хореограф (ДШИ, студии), балетмейстер-постановщик, организатор культурно-массовых мероприятий.'
],
'Декоративно-прикладное искусство' => [
    'about' => 'Студенты изучают рисунок, живопись, композицию, цветоведение, материаловедение, технологии керамики, росписи по ткани, вышивки, резьбы по дереву, авторские техники. Создают художественные изделия, участвуют в выставках.',
    'career' => 'Художник ДПИ, дизайнер, мастер народных промыслов, преподаватель ДПИ, реставратор, оформитель, руководитель кружка декоративно-прикладного искусства.'
],
'Библиотековедение' => [
    'about' => 'Студенты изучают библиотечный фонд, каталогизацию, библиографию, библиотечную педагогику, автоматизацию библиотечных процессов, информационные технологии, работу с читателями, краеведение.',
    'career' => 'Библиотекарь, библиограф, специалист по каталогизации, методист библиотеки, администратор библиотечных систем, руководитель читального зала.'
],
'Социально-культурная деятельность' => [
    'about' => 'Студенты изучают организацию культурно-досуговой деятельности, менеджмент в культуре, сценарное мастерство, режиссуру праздников, педагогику досуга, психологию общения, продюсирование культурных проектов.',
    'career' => 'Культорганизатор, менеджер культурных проектов, руководитель кружка, методист ДК, event-менеджер, специалист по работе с молодёжью, организатор праздников.'
],
'Оркестровые духовые инструменты' => [
    'about' => 'Студенты изучают исполнительство на духовых инструментах (флейта, кларнет, труба, саксофон), оркестровый класс, ансамбль, сольфеджио, гармонию, музыкальную литературу, педагогику. Играют в оркестрах и ансамблях.',
    'career' => 'Музыкант оркестра, артист духового оркестра, преподаватель ДМШ, ансамблист, концертный исполнитель.'
],
'Хоровое дирижирование' => [
    'about' => 'Студенты изучают хоровое дирижирование, вокал, фортепиано, хороведение, аранжировку, музыкальную литературу, историю хорового искусства. Руководят учебным хором, готовят концертные программы.',
    'career' => 'Хормейстер, дирижёр хора, руководитель вокально-хорового коллектива, преподаватель хоровых дисциплин.'
],
'Народное художественное творчество' => [
    'about' => 'Студенты изучают народное творчество, фольклор, этнографию, хореографию народных танцев, народное пение, режиссуру фольклорных праздников, историю народной культуры, организацию фольклорных экспедиций.',
    'career' => 'Руководитель фольклорного ансамбля, хормейстер народного хора, организатор народных праздников, этнограф, преподаватель народного творчества.'
],
'Музыкальное искусство эстрады' => [
    'about' => 'Студенты изучают эстрадный вокал, джазовую гармонию, импровизацию, основы аранжировки, сценическое движение, работу с микрофоном, актёрское мастерство, эстрадный репертуар. Участвуют в концертах и фестивалях.',
    'career' => 'Эстрадный певец, артист музыкального театра, вокалист ансамбля, педагог по эстрадному вокалу, ведущий мероприятий.'
],

// Прочее
'Сварочное производство' => [
    'about' => 'Студенты изучают виды сварки (ручная дуговая, аргонодуговая, газовая, полуавтоматическая), сварочные материалы, оборудование, контроль качества сварных соединений, технику безопасности.',
    'career' => 'Сварщик, инженер-сварщик, мастер сварочного производства, технолог-сварщик.'
],
'Социально-культурная деятельность' => [
    'about' => 'Студенты изучают организацию культурного досуга, проведение праздников, сценарное мастерство, режиссуру, педагогику досуга, работу в культурных центрах.',
    'career' => 'Культорганизатор, специалист по культурно-досуговой деятельности, методист, руководитель творческого коллектива, менеджер культурных проектов.'
],
'Библиотековедение' => [
    'about' => 'Студенты изучают библиотечное дело, каталогизацию, комплектование библиотечного фонда, библиографическую деятельность, информационные технологии в библиотеках, работу с читателями.',
    'career' => 'Библиотекарь, библиограф, специалист библиотечно-информационной деятельности, каталогизатор.'
],
        ];
        
       foreach ($descriptions as $key => $desc) {
            if (str_contains($programName, $key)) {
                return "**Чем занимаются на специальности:**\n" . $desc['about'] . "\n\n**Кем вы сможете работать:**\n" . $desc['career'];
            }
        }
        
        // Базовое описание для остальных программ (из твоего сидера)
        $fallbackAbout = "Студенты специальности «{$programName}» получают практико-ориентированные знания и навыки для работы в своей профессиональной сфере. Обучение включает теоретические занятия, лабораторные работы, производственную практику.";
        $fallbackCareer = "Выпускники могут работать в государственных и частных компаниях, ИТ-отделах, производственных предприятиях, сфере услуг, торговле, логистике, банках.";
        
        return "**Чем занимаются на специальности:**\n{$fallbackAbout}\n\n**Кем вы сможете работать:**\n{$fallbackCareer}";
    }
}