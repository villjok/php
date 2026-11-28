<?php
$swap = function(&$x, &$y) {
    $temp = $x;
    $x = $y;
    $y = $temp;
};

function map(array $arr, callable $callback): array {
    $result = [];
    foreach ($arr as $item) {
        $result[] = $callback($item);
    }
    return $result;
}

$a = 5;
$b = 8;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<title>Анонимная функция swap</title>
</head>
<body>
	<h1>Обмен значений через анонимную функцию</h1>
	<?php
	echo "До вызова: a = $a, b = $b<br>";

	$swap($a, $b);

	echo "После вызова: a = $a, b = $b<br>";
	echo 'Проверка 5 === $b: ' . var_export(5 === $b, true) . '<br>';
	echo 'Проверка 8 === $a: ' . var_export(8 === $a, true) . '<br>';

	$numbers = [1, 2, 3, 4, 5];
	$squared = map($numbers, fn($n) => $n ** 2);
	echo "Квадраты: " . implode(', ', $squared) . "<br>";
	?>
</body>
</html>
