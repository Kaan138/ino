<!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <title>Bakım Çalışması</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <style>
    :root {
      --bg: #070b17;
      --blue1: #1f3fff;
      --blue2: #29b6ff;
      --text: #eaf0ff;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      height: 100vh;
      font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial;
      background:
        linear-gradient(120deg, rgba(31,63,255,0.12), transparent 60%),
        linear-gradient(300deg, rgba(41,182,255,0.12), transparent 60%),
        var(--bg);
      color: var(--text);
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }

    .container {
      position: relative;
      padding: 48px 32px;
      border-radius: 16px;
    }

    /* Mavi kurumsal çizgiler */
    .container::before,
    .container::after {
      content: "";
      position: absolute;
      left: 0;
      right: 0;
      height: 2px;
      background: linear-gradient(90deg, var(--blue1), var(--blue2));
    }

    .container::before {
      top: 0;
    }

    .container::after {
      bottom: 0;
    }

    h1 {
      margin: 0;
      font-size: 28px;
      font-weight: 600;
      letter-spacing: 0.3px;
    }

    @media (max-width: 600px) {
      h1 {
        font-size: 22px;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <h1>Bakım çalışmasındayız. En kısa sürede sizlerle olacağız.</h1>
  </div>

</body>
</html>
