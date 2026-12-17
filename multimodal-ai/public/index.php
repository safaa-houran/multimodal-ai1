<?php
declare(strict_types=1);

require __DIR__ . '/../src/security.php';
$pages = require __DIR__ . '/../src/content.php';

// ===== 5) قائمة بيضاء للصفحات =====
$p = $_GET['p'] ?? 'intro';
if (!is_string($p) || (!isset($pages[$p]) && $p !== 'quiz')) { $p = 'intro'; }

// ===== 6) الاختبار مع حماية CSRF =====
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$quiz = require __DIR__ . '/../src/quiz.php';
$msg = '';
if ($p === 'quiz' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) {
        http_response_code(403);
        exit('طلب غير صالح');
    }
    $score = 0;
    foreach ($quiz as $i => $q) {
        $a = filter_input(INPUT_POST, "q$i", FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 2]]);
        if ($a === $q[2]) { $score++; }
    }
    $msg = "نتيجتك: $score من " . count($quiz);
}
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>الذكاء الاصطناعي متعدد الوسائط</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
<h1>الذكاء الاصطناعي متعدد الوسائط (Multimodal AI)</h1>
<p>إعداد الطالبة: صفاء محمد هادي الحوران | بإشراف المهندس: عبد الله الحاج عمر</p>
</header>
<nav>
<?php foreach ($pages as $key => [$title]): ?>
<a class="<?= $key === $p ? 'on' : '' ?>" href="?p=<?= e($key) ?>"><?= e($title) ?></a>
<?php endforeach; ?>
<a class="<?= $p === 'quiz' ? 'on' : '' ?>" href="?p=quiz">اختبر نفسك</a>
</nav>
<article>
<?php if ($p === 'quiz'): ?>
<h2>اختبر نفسك</h2>
<form method="post" action="?p=quiz">
<input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
<?php foreach ($quiz as $i => [$question, $options]): ?>
<fieldset><legend><?= e($question) ?></legend>
<?php foreach ($options as $j => $option): ?>
<label><input type="radio" name="q<?= $i ?>" value="<?= $j ?>" required> <?= e($option) ?></label><br>
<?php endforeach; ?>
</fieldset>
<?php endforeach; ?>
<button type="submit">صحح إجاباتي</button>
</form>
<p><strong><?= e($msg) ?></strong></p>
<?php else: ?>
<h2><?= e($pages[$p][0]) ?></h2>
<?php foreach ($pages[$p][1] as $text): ?>
<p dir="auto"><?= e($text) ?></p>
<?php endforeach; ?>
<?php endif; ?>
</article>
</body>
</html>
