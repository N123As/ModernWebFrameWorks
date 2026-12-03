<!doctype html>
<html lang="uk"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Автомобільний сервіс | Laravel 11</title><link rel="stylesheet" href="/garage.css"><script src="/garage.js" defer></script></head>
<body data-auth="/api/auth"><header><h1>Автомобільний сервіс</h1></header>
<section id="loginbox" class="card"><h2>Вхід до автосервісу</h2><form id="login">
<label for="email">Email</label><input id="email" name="email" type="email" maxlength="180" autocomplete="username" required>
<label for="password">Пароль</label><input id="password" name="password" type="password" maxlength="200" autocomplete="current-password" required>
<div class="buttons"><button type="submit" class="primary">Увійти</button></div></form><p id="autherror" role="alert"></p></section>
<div id="session" hidden><span id="username"></span><button id="logout" type="button">Вийти</button></div>
<div id="workspace" hidden><nav aria-label="Таблиці автосервісу"></nav>
<main><div id="notice" class="notice" role="status"></div><div class="grid">
<section class="card" id="editcard"><h2 id="formtitle">Новий запис</h2><form id="form"></form><p class="hint">Клієнт > авто > ремонт > запчастини</p></section>
<section class="card"><div class="top"><div><h2 id="title">Клієнти</h2><span class="muted" id="count">Завантаження...</span></div><button type="button" id="reload">Оновити</button></div><details id="filterbox" open><summary>Фільтри</summary><form id="filters"></form></details><div class="table"><table><thead><tr id="head"></tr></thead><tbody id="rows"></tbody></table></div><form id="pager">
<button type="button" id="prev" aria-label="Попередня сторінка">Назад</button><span id="pageinfo"></span><button type="button" id="next" aria-label="Наступна сторінка">Далі</button>
<label for="page">Сторінка</label><input id="page" type="number" min="1" value="1" required>
<label for="perpage">На сторінці </label><input id="perpage" type="number" min="1" max="100" value="10" required><button type="submit">Перейти</button>
</form></section>
</div><details class="card" id="details"><summary> Дані відповіді API </summary><p id="request"></p><pre id="result"></pre></details></main></div>
</body></html>