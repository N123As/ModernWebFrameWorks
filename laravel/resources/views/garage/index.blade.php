<!doctype html>
<html lang="uk"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Автомобільний сервіс | Laravel 11</title><link rel="stylesheet" href="/garage.css"><script src="/garage.js" defer></script></head>
<body><header><h1>Автомобільний сервіс</h1><p>Клієнти, автомобілі, ремонти та запчастини | Laravel 11 | MySQL</p></header>
<nav aria-label="Таблиці автосервісу"></nav>
<main><div id="notice" class="notice" role="status"></div><div class="grid">
<section class="card"><h2 id="formtitle">Новий запис</h2><form id="form"></form><p class="hint">Спочатку додайте клієнта та автомобіль, потім ремонт і його запчастини. Пов’язані записи обираються зі списку.</p></section>
<section class="card"><div class="top"><div><h2 id="title">Клієнти</h2><span class="muted" id="count">Завантаження...</span></div><button type="button" id="reload">Оновити</button></div><div class="table"><table><thead><tr id="head"></tr></thead><tbody id="rows"></tbody></table></div></section>
</div><details class="card" id="details"><summary>Дані відповіді API</summary><p id="request"></p><pre id="result"></pre></details></main>
<footer>ВТ-23-1 | Варіант 5 | Лабораторна робота №3</footer></body></html>