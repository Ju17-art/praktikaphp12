<?php
$example_persons_array = [
    ['fullname' => 'Иванов Иван Иванович', 'job' => 'tester'],
    ['fullname' => 'Степанова Наталья Степановна', 'job' => 'frontend-developer'],
    ['fullname' => 'Пащенко Владимир Александрович', 'job' => 'analyst'],
    ['fullname' => 'Громов Александр Иванович', 'job' => 'fullstack-developer'],
    ['fullname' => 'Славин Семён Сергеевич', 'job' => 'analyst'],
    ['fullname' => 'Цой Владимир Антонович', 'job' => 'frontend-developer'],
    ['fullname' => 'Быстрая Юлия Сергеевна', 'job' => 'PR-manager'],
    ['fullname' => 'Шматко Антонина Сергеевна', 'job' => 'HR-manager'],
    ['fullname' => 'аль-Хорезми Мухаммад ибн-Муса', 'job' => 'analyst'],
    ['fullname' => 'Бардо Жаклин Фёдоровна', 'job' => 'android-developer'],
    ['fullname' => 'Шварцнегер Арнольд Густавович', 'job' => 'babysitter'],
];

function getFullnameFromParts($surname, $name, $patronymic) {
    return $surname . ' ' . $name . ' ' . $patronymic;
}

function getPartsFromFullname($fullname) {
    $parts = explode(' ', $fullname);
    return [
        'surname' => $parts[0],
        'name' => $parts[1],
        'patronymic' => $parts[2]
    ];
}

function getShortName($fullname) {
    $parts = getPartsFromFullname($fullname);
    
    $surname = $parts['surname'];
    $firstLetter = '';
    
    if (preg_match('/^(.)/u', $surname, $matches)) {
        $firstLetter = $matches[1];
    } else {
        $firstLetter = $surname[0];
    }
    
    return $parts['name'] . ' ' . $firstLetter . '.';
}

function getGenderFromName($fullname) {
    $parts = getPartsFromFullname($fullname);
    
    $genderScore = 0;
    
    if (preg_match('/ич$/u', $parts['patronymic'])) {
        $genderScore++;
    }
    
    if (preg_match('/(й|н)$/u', $parts['name'])) {
        $genderScore++;
    }
    
    if (preg_match('/в$/u', $parts['surname'])) {
        $genderScore++;
    }
    
    if (preg_match('/вна$/u', $parts['patronymic'])) {
        $genderScore--;
    }
    
    if (preg_match('/а$/u', $parts['name'])) {
        $genderScore--;
    }
    
    if (preg_match('/ва$/u', $parts['surname'])) {
        $genderScore--;
    }
    
    return $genderScore <=> 0;
}

function getGenderDescription($personsArray) {
    $total = count($personsArray);
    
    $males = array_filter($personsArray, function($person) {
        return getGenderFromName($person['fullname']) === 1;
    });
    
    $females = array_filter($personsArray, function($person) {
        return getGenderFromName($person['fullname']) === -1;
    });
    
    $unknown = array_filter($personsArray, function($person) {
        return getGenderFromName($person['fullname']) === 0;
    });
    
    $malePercent = round((count($males) / $total) * 100, 1);
    $femalePercent = round((count($females) / $total) * 100, 1);
    $unknownPercent = round((count($unknown) / $total) * 100, 1);
    
    $result = "Гендерный состав аудитории:\n";
    $result .= "---------------------------\n";
    $result .= "Мужчины - $malePercent%\n";
    $result .= "Женщины - $femalePercent%\n"; 
    $result .= "Не удалось определить - $unknownPercent%\n";
         return $result;
}

function getPerfectPartner($surname, $name, $patronymic, $personsArray) {
    $fullName = getFullnameFromParts($surname, $name, $patronymic);
    
    $gender = getGenderFromName($fullName);
    
    do {
        $randomIndex = array_rand($personsArray);
        $randomPerson = $personsArray[$randomIndex];
        $partnerGender = getGenderFromName($randomPerson['fullname']);
    } while ($partnerGender !== -$gender);
    
    $shortName1 = getShortName($fullName);
    $shortName2 = getShortName($randomPerson['fullname']);
    $compatibility = number_format(rand(5000, 10000) / 100, 2);
    
    $result = $shortName1 . " + " . $shortName2 . " =\n";
    $result .= "♡ Идеально на " . $compatibility . "% ♡";
    return $result;
}

echo "ЗАДАНИЕ 1\n";
echo "==========\n";
echo "\n";

echo "1. Разбиение ФИО:\n";
echo "-----------------\n";
$test_name = $example_persons_array[0]['fullname'];
$parts = getPartsFromFullname($test_name);
echo "Исходные данные: " . $test_name . "\n";
echo "Результат разбиения:\n";
echo "  • Фамилия: " . $parts['surname'] . "\n";
echo "  • Имя: " . $parts['name'] . "\n";
echo "  • Отчество: " . $parts['patronymic'] . "\n";
echo "\n";

echo "2. Объединение ФИО:\n";
echo "-------------------\n";
$fullname = getFullnameFromParts('Иванов', 'Иван', 'Иванович');
echo "Исходные данные: Иванов, Иван, Иванович\n";
echo "Результат объединения: " . $fullname . "\n";
echo "\n";

echo "ЗАДАНИЕ 2\n";
echo "==========\n";
echo "\n";

echo "Сокращение ФИО:\n";
echo "----------------\n";
foreach ($example_persons_array as $person) {
    $short = getShortName($person['fullname']);
    echo $person['fullname'] . " -> " . $short . "\n";
}
echo "\n";

echo "ЗАДАНИЕ 3\n";
echo "==========\n";
echo "\n";

echo "Функция определения пола по ФИО:\n";
echo "--------------------------------\n";
foreach ($example_persons_array as $person) {
    $gender = getGenderFromName($person['fullname']);
    $genderText = match($gender) {
        1 => '♂ мужской',
        -1 => '♀ женский',
        0 => '? неопределенный'
    };
    echo $person['fullname'] . " - " . $genderText . "\n";
}
echo "\n";

echo "ЗАДАНИЕ 4\n";
echo "==========\n";
echo "\n";

echo getGenderDescription($example_persons_array);
echo "\n";

echo "ЗАДАНИЕ 5\n";
echo "==========\n";
echo "\n";

echo "Идеальный подбор пары:\n";
echo "----------------------\n";

$result = getPerfectPartner('Иванов', 'Иван', 'Иванович', $example_persons_array);
echo $result . "\n";

?>