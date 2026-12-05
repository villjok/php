<?php
declare(strict_types=1);

/* ЗАДАНИЕ 4: Онлайн-калькулятор */

$result = null;
$error = null;
$num1 = '';
$num2 = '';
$operator = '+';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (isset($_POST['num1']) && isset($_POST['num2']) && $_POST['num1'] !== '' && $_POST['num2'] !== '') {
        
        $num1 = (float) $_POST['num1'];
        $num2 = (float) $_POST['num2'];
        $operator = $_POST['operator'] ?? '+';

        switch ($operator) {
            case '+': 
                $result = $num1 + $num2; 
                break;
            case '-': 
                $result = $num1 - $num2; 
                break;
            case '*': 
                $result = $num1 * $num2; 
                break;
            case '/':
                if ($num2 == 0) {
                    $error = "Ошибка: деление на ноль невозможно!";
                } else {
                    $result = $num1 / $num2;
                }
                break;
            default:
                $error = "Неизвестный оператор.";
        }
    } else {
        $error = "Пожалуйста, заполните оба поля.";
    }
}
?>

<h2>Онлайн-калькулятор</h2>

<?php if ($error !== null): ?>
    <p style="color: red; font-weight: bold;"><?= $error ?></p>
<?php endif; ?>

<?php if ($result !== null): ?>
    <p style="color: green; font-weight: bold; font-size: 1.2em;">
        Результат: <?= $num1 ?> <?= $operator ?> <?= $num2 ?> = <?= $result ?>
    </p>
<?php endif; ?>

<form action="index.php" method="post">
    <!-- Скрытое поле, чтобы сайт оставался на странице калькулятора (id=calc) -->
    <input type="hidden" name="id" value="calc">
    
    <p>
        <label for="num1">Число 1</label><br>
        <input type="number" step="any" name="num1" id="num1" value="<?= htmlspecialchars((string)($_POST['num1'] ?? '')) ?>" required>
    </p>
    
    <p>
        <label for="operator">Оператор</label><br>
        <select name="operator" id="operator">
            <option value="+" <?= (($_POST['operator'] ?? '+') === '+') ? 'selected' : '' ?>>+ (Сложение)</option>
            <option value="-" <?= (($_POST['operator'] ?? '+') === '-') ? 'selected' : '' ?>>- (Вычитание)</option>
            <option value="*" <?= (($_POST['operator'] ?? '+') === '*') ? 'selected' : '' ?>>* (Умножение)</option>
            <option value="/" <?= (($_POST['operator'] ?? '+') === '/') ? 'selected' : '' ?>>/ (Деление)</option>
        </select>
    </p>
    
    <p>
        <label for="num2">Число 2</label><br>
        <input type="number" step="any" name="num2" id="num2" value="<?= htmlspecialchars((string)($_POST['num2'] ?? '')) ?>" required>
    </p>
    
    <button type="submit">Считать!</button>
</form>
