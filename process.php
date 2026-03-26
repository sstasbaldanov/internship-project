<?php
// Обработка отправки формы
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Редирект на главную страницу, если запрос не POST
    header('Location: index.html');
    exit();
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');

$error = '';
$message = '';

if ($name === '' || $email === '') {
    $error = 'Пожалуйста, заполните все поля.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Введите корректный email.';
} else {
    $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $message = "Спасибо, <strong>$name</strong>! Мы получили ваш email: <strong>$email</strong>. Скоро свяжемся с вами!";
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Результат отправки</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <header class="site-header">
        <div class="container">
            <h1>Тренажёрный зал "Сибирь"</h1>
            <nav>
                <a href="index.html">Главная</a>
                <a href="trainings.html">Тренировки</a>
                <a href="trainers.html">Тренеры</a>
                <a href="contacts.html">Контакты</a>
            </nav>
        </div>
    </header>

    <main class="site-main">
        <div class="container">
            <?php if ($error): ?>
                <div class="message error"><?= $error ?></div>
                <p><a href="index.html">Вернуться на главную страницу и попробовать снова</a></p>
            <?php else: ?>
                <div class="message success"><?= $message ?></div>
                <p><a href="index.html">Вернуться на главную страницу</a></p>
            <?php endif; ?>
        </div>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>© 2025 Тренажёрный зал "Сибирь". Все права защищены.</p>
        </div>
    </footer>
</body>
</html>
