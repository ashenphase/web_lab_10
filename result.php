<?php
$text = $_POST['data'] ?? '';
$text = str_replace(["\r\n", "\r"], "\n", $text);
$empty = trim($text) === '';

if (!$empty) {
    $upper = preg_match_all('/[А-ЯЁA-Z]/u', $text);
    $lower = preg_match_all('/[а-яёa-z]/u', $text);
    $digits = preg_match_all('/[0-9]/', $text);
    $punctuation = preg_match_all('/\p{P}/u', $text);

    $normalized = mb_strtolower($text, 'UTF-8');

    $chars = mb_str_split($normalized, 1, 'UTF-8');
    $charCounts = array_count_values($chars);

    $words = preg_split('/[^а-яёa-z]+/u', $normalized, -1, PREG_SPLIT_NO_EMPTY);
    $wordCounts = array_count_values($words);

    ksort($wordCounts);

    $stats = [
        'Символы с пробелами' => count($chars),
        'Буквы' => $upper + $lower,
        'Строчные буквы' => $lower,
        'Заглавные буквы' => $upper,
        'Знаки препинания' => $punctuation,
        'Цифры' => $digits,
        'Слова' => count($words)
    ];

    $spaces = [
        ' ' => 'Пробел',
        "\n" => 'Перенос строки',
        "\t" => 'Табуляция'
    ];
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Результаты анализа — ЛР №10</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <strong>Лабораторная работа №10</strong>
        <span>Клим Владислав Игоревич · 251-361</span>
    </header>
    <main>
        <h1>Результаты анализа</h1>
        <?php if ($empty): ?>
            <p>Нет текста для анализа</p>
        <?php else: ?>
            <h2>Исходный текст</h2>
            <p class="source"><?= htmlspecialchars($text) ?></p>
            <table>
                <tr><th>Показатель</th><th>Количество</th></tr>
                <?php foreach ($stats as $name => $count): ?>
                    <tr><td><?= $name ?></td><td><?= $count ?></td></tr>
                <?php endforeach; ?>
            </table>
            <div class="columns">
                <table>
                    <tr><th>Символ</th><th>Вхождения</th></tr>
                    <?php foreach ($charCounts as $char => $count): ?>
                        <tr><td><?= htmlspecialchars($spaces[$char] ?? $char) ?></td><td><?= $count ?></td></tr>
                    <?php endforeach; ?>
                </table>
                <table>
                    <tr><th>Слово</th><th>Вхождения</th></tr>
                    <?php foreach ($wordCounts as $word => $count): ?>
                        <tr><td><?= htmlspecialchars($word) ?></td><td><?= $count ?></td></tr>
                    <?php endforeach; ?>
                    <?php if (!$words): ?>
                        <tr><td colspan="2">Слов нет</td></tr>
                    <?php endif; ?>
                </table>
            </div>
        <?php endif; ?>
        <a href="index.html">Другой анализ</a>
    </main>
</body>
</html>
