<?php
$message = '';
$isLogged = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Берем данні з $_POST, видалення 'space'
    $login    = trim($_POST['login']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($login === '' || $password === '') {
        $message = 'Заповніть усі поля!';
    } else {
        // читання файла
        $file = __DIR__ . '/users.txt';
        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $found = false;
        foreach ($lines as $line) {
            // розділення "login:password"
            $parts = explode(':', $line, 2);
            if (count($parts) !== 2) continue;
            [$fileLogin, $filePassword] = $parts;
            if ($login === $fileLogin && $password === $filePassword) {
                $found = true;
                break;
            }
        }
        if ($found) {
            $isLogged = true;
            $message  = 'Ви увійшли!';
        } else {
            $message = 'Неправильний логін або пароль!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Лабораторна 4 — Логін</title>
    <style>
        body { font-family: sans-serif; max-width: 400px; margin: 40px auto; }
        form { display: flex; flex-direction: column; gap: 10px; }
        input { padding: 8px; font-size: 15px; }
        button { padding: 10px; font-size: 15px; cursor: pointer; }
        .ok   { color: green; font-weight: bold; }
        .err  { color: red;   font-weight: bold; }
    </style>
</head>
<body>
<h2>Форма входу</h2>
<?php if ($message !== ''): ?>
    <p class="<?= $isLogged ? 'ok' : 'err' ?>">
        <?= htmlspecialchars($message) ?>
    </p>
<?php endif; ?>
<?php if (!$isLogged): ?>
    <form method="POST" action="">
        <label>Логін:
            <input type="text" name="login" required>
        </label>
        <label>Пароль:
            <input type="password" name="password" required>
        </label>
        <button type="submit">Увійти</button>
    </form>
<?php endif; ?>

</body>
</html>