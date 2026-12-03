<!DOCTYPE html>
<html lang="uk">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Автомобільний сервіс | Laravel 11</title>
<link rel="stylesheet" href="/lab2.css">
<script src="/lab2.js" defer></script>
</head>
<body>
<header><h1>Автомобільний сервіс</h1><p>Послуги та ціни | Laravel 11 | Лабораторна робота №2</p></header>
<main class="wrap">
<div class="grid">
<section class="card"><h2 id="formtitle">Нова послуга</h2>
<form id="serviceform">
<label for="name">Назва послуги</label><input id="name" name="name" required minlength="3" maxlength="100" placeholder="Наприклад, заміна гальмівних колодок">
<label for="description">Опис</label><textarea id="description" name="description" maxlength="1000" placeholder="Що входить у послугу"></textarea>
<label for="price">Ціна, грн</label><input id="price" name="price" type="number" min="0.01" max="99999999.99" step="0.01" required placeholder="950.00">
<label for="duration">Тривалість, хв</label><input id="duration" name="duration" type="number" min="1" max="1440" step="1" required placeholder="60">
<div class="buttons"><button class="primary" id="save" type="submit">Додати послугу</button><button id="cancel" type="button">Очистити</button></div>
<div id="errors" class="error" role="alert" style="white-space:pre-line"></div>
</form></section>
<section class="card"><div class="top"><div><h2>Список послуг</h2><span class="muted" id="count">Завантаження...</span></div><button id="reload" type="button">Оновити список</button></div>
<div class="table"><table><thead><tr><th>ID</th><th>Послуга</th><th>Ціна</th><th>Час</th><th>Дії</th></tr></thead><tbody id="rows"></tbody></table></div>
<p class="hint">Зміни зберігаються в SQLite. Кнопка «Деталі» показує окремий запис у відповіді API.</p></section>
</div>
<section class="card result"><h2>Результат запиту</h2><p class="request"><span id="request">GET /api/services</span><span id="status" class="status"></span></p><pre id="result" aria-live="polite">Завантаження...</pre></section>
</main>
<footer>Варіант 5 | ВТ-23-1 | Тема: Автомобільний сервіс</footer>
</body></html>