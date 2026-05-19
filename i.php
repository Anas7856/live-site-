<?php require_once __DIR__ . '/config.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Verify Document</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: url('img/bg.jpg') no-repeat center center fixed;
      background-size: cover;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Header */
    header {
      background-color: #002D9C;
      padding: 20px 30px;
      display: flex;
      align-items: center;
      height: 80px;
    }

    header .brand {
      display: flex;
      align-items: center;
      color: #fff;
      font-size: 1.8rem;
      font-weight: 600;
    }

    header .brand img {
      height: 50px;
      margin-right: 15px;
    }

    /* Speech Bubble Search Box */
    .search-bubble {
      position: relative;
      background: #f9f9f9;
      border-radius: 15px;
      padding: 30px;
      max-width: 750px;
      margin: 100px auto;
      text-align: left;
      box-shadow: 0 6px 20px rgba(0,0,0,0.2);
    }

    .search-bubble::after {
      content: "";
      position: absolute;
      bottom: -40px;
      right: 60px;
      border-width: 20px;
      border-style: solid;
      border-color: #f9f9f9 transparent transparent transparent;
      filter: drop-shadow(0 -2px 2px rgba(0,0,0,0.15));
    }

    .search-bubble h2 {
      font-size: 1.25rem;
      font-weight: bold;
      margin-bottom: 20px;
    }

    .search-form {
      display: flex;
    }

    .search-form input {
      flex: 1;
      border: 1px solid #ccc;
      border-radius: 6px 0 0 6px;
      padding: 10px 15px;
      font-size: 1rem;
    }

    .search-form button {
      background: #002D9C;
      border: none;
      color: #fff;
      font-size: 1.2rem;
      padding: 0 20px;
      border-radius: 0 6px 6px 0;
      transition: background 0.3s;
    }

    .search-form button:hover {
      background: #001F6A;
    }

    /* Footer */
    footer {
      background: #f9f9f9;
      color: #000;
      text-align: left;
      padding: 10px 30px;
      margin-top: auto;
      font-size: 0.9rem;
    }

    footer a {
      font-weight: bold;
      color: #000;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header>
    <div class="brand">
      <img src="img/fp.png" alt="Fingerprint Logo">
      Authenticate your document
    </div>
  </header>

  <!-- Search Section -->
  <main class="container">
    <div class="search-bubble">
      <h2>Please search your e-document by filling the document number.</h2>
      <form class="search-form" action="verify.php" method="get">
        <input type="text" name="id" inputmode="numeric" maxlength="15" minlength="15"
               placeholder="Document number" required>
        <button type="submit">🔍</button>
      </form>
    </div>
  </main>

  <!-- Footer -->
  <footer>
    Visit <a href="https://www.bureauveritas.com/" target="_blank">Bureau Veritas Website</a>
  </footer>
</body>
</html>
