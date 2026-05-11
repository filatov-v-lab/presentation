<?php
$requestUri = $_SERVER['REQUEST_URI'];
$userName = "";
$showHello = false;

if (preg_match('~hello/([^/?\s]+)~', $requestUri, $matches)) {
    $title = "Страница приветствия";
    $userName = htmlspecialchars($matches[1]);
    $showHello = true;
} else {
    $title = "Мой блог";
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= $title ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Geologica:wght@300;400;500;600&family=Unbounded:wght@400;600;700&display=swap" rel="stylesheet" />
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --black:   #0d0d0d;
      --dark:    #1c1c1c;
      --mid:     #555;
      --light:   #e8e8e8;
      --white:   #f9f9f9;
      --radius:  10px;
    }

    html, body {
      min-height: 100vh;
      background: var(--white);
      color: var(--black);
      font-family: 'Geologica', sans-serif;
      display: flex;
      flex-direction: column;
    }

    header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 20px 48px;
      border-bottom: 1.5px solid var(--light);
      background: #fff;
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .logo-wrap {
      display: flex;
      align-items: center;
      gap: 14px;
      text-decoration: none;
    }

    .logo-img { width: 54px; height: 54px; object-fit: contain; flex-shrink: 0; }

    .logo-text {
      display: flex;
      flex-direction: column;
      line-height: 1.15;
    }
    .logo-text span:first-child {
      font-family: 'Unbounded', sans-serif;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: .06em;
      text-transform: uppercase;
      color: var(--black);
    }
    .logo-text span:last-child {
      font-size: 10px;
      color: var(--mid);
      letter-spacing: .04em;
    }

    .header-title {
      font-family: 'Unbounded', sans-serif;
      font-size: 13px;
      font-weight: 600;
      letter-spacing: .05em;
      text-transform: uppercase;
      color: var(--dark);
      text-align: center;
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
    }

    header .spacer { width: 168px; }

    main {
      flex: 1;
      display: flex;
      align-items: flex-start;
      justify-content: center;
      padding: 60px 24px;
    }

    .card {
      background: #fff;
      border: 1.5px solid var(--light);
      border-radius: 18px;
      padding: 52px 56px;
      width: 100%;
      max-width: 580px;
      box-shadow: 0 8px 40px rgba(0,0,0,.06);
      animation: slideUp .5s ease both;
      text-align: center;
    }

    @keyframes slideUp {
      from { opacity: 0; transform: translateY(24px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .card-heading {
      font-family: 'Unbounded', sans-serif;
      font-size: 22px;
      font-weight: 700;
      color: var(--black);
      margin-bottom: 6px;
    }
    .card-sub {
      font-size: 13px;
      color: var(--mid);
      margin-bottom: 36px;
    }

    .btn-submit {
      width: 100%;
      padding: 15px;
      background: var(--black);
      color: #fff;
      border: none;
      border-radius: var(--radius);
      font-family: 'Unbounded', sans-serif;
      font-size: 13px;
      font-weight: 600;
      letter-spacing: .06em;
      text-transform: uppercase;
      cursor: pointer;
      text-decoration: none;
      display: block;
      margin-top: 20px;
    }

    footer {
      border-top: 1.5px solid var(--light);
      padding: 18px 48px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #fff;
      margin-top: auto;
    }
    footer p {
      font-size: 11px;
      color: var(--mid);
      letter-spacing: .04em;
      text-transform: uppercase;
    }
  </style>
</head>
<body>

<header>
  <a class="logo-wrap" href="/index.php">
    <img class="logo-img" src="/logo.png" alt="Московский Политех">
    <div class="logo-text">
      <span>Московский</span>
      <span>Политех</span>
    </div>
  </a>

  <span class="header-title">Feedback form</span>
  <div class="spacer"></div>
</header>

<main>
  <div class="card">
    <?php if ($showHello): ?>
        <h1 class="card-heading">Привет, <?= $userName ?>!</h1>
        <p class="card-sub">Страница приветствия</p>
        <a href="/index.php" class="btn-submit">Назад к форме</a>
    <?php else: ?>
        <h1 class="card-heading">Обратная связь</h1>
        <p class="card-sub">Напишите нам — мы ответим как можно скорее</p>

        <form action="https://httpbin.org/post" method="POST">
          <div style="margin-bottom: 22px; text-align: left;">
            <label style="display: block; font-size: 12px; color: var(--mid); text-transform: uppercase; margin-bottom: 8px;">Имя пользователя</label>
            <input type="text" name="username" placeholder="Введите ваше имя" required 
                   style="width: 100%; padding: 13px 16px; border: 1.5px solid var(--light); border-radius: var(--radius); background: var(--white); outline: none;">
          </div>
          <button type="submit" class="btn-submit">Отправить форму</button>
        </form>
    <?php endif; ?>
  </div>
</main>

<footer>
  <p>Домашняя работа с представлением</p>
</footer>

</body>
</html>