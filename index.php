<?php
// No session start needed here since this is just a landing page
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Welcome to My Website</title>
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg,rgb(0, 0, 0) 0%,rgb(13, 60, 142) 100%);
      color: white;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 0 20px;
    }
    .container {
      background: rgba(255 255 255 / 0.1);
      padding: 40px 60px;
      border-radius: 16px;
      box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
      max-width: 400px;
      width: 100%;
    }
    h1 {
      font-size: 2.5rem;
      margin-bottom: 1.5rem;
      font-weight: 700;
      letter-spacing: 1.2px;
    }
    p {
      font-size: 1.1rem;
      margin-bottom: 2.5rem;
      font-weight: 500;
      color: #e0e0e0;
    }
    .btn-group {
      display: flex;
      justify-content: center;
      gap: 20px;
    }
    a.button {
      background-color:rgb(0, 0, 0);
      color: white;
      padding: 15px 30px;
      border-radius: 12px;
      font-weight: 600;
      font-size: 1.1rem;
      text-decoration: none;
      box-shadow: 0 4px 12px rgb(37 117 252 / 0.6);
      transition: background-color 0.3s ease, box-shadow 0.3s ease;
      user-select: none;
    }
    a.button:hover,
    a.button:focus {
      background-color:rgb(255, 255, 255);
      box-shadow: 0 6px 16px rgb(106 17 203 / 0.75);
      outline: none;
    }
    @media (max-width: 400px) {
      .container {
        padding: 30px 20px;
      }
      a.button {
        flex: 1;
        padding: 12px 20px;
        font-size: 1rem;
      }
      .btn-group {
        flex-direction: column;
        gap: 15px;
      }
    }
  </style>
</head>
<body>
  <div class="container" role="main">
    <h1>Si Kilat</h1>
    <p></p>
    <div class="btn-group">
      <a href="login.php" class="button" role="button">Login</a>
      <a href="register.php" class="button" role="button">Register</a>
    </div>
  </div>
</body>
</html>
