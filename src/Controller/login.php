<?php
// login.php
session_start();

// Example hardcoded login (replace with DB query)
$valid_username = "streamuser";
$valid_password = "12345";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if ($username === $valid_username && $password === $valid_password) {
        $_SESSION["user"] = $username;
        header("Location: dashboard.php"); // Redirect to your app
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Stream Login</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #0e0e10; /* Dark streaming theme */
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }
    .login-container {
      background: #18181b;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 0 20px rgba(0,0,0,0.6);
      width: 350px;
      text-align: center;
    }
    .login-container h2 {
      margin-bottom: 25px;
      font-size: 24px;
      color: #9146FF; /* Twitch purple vibe */
    }
    .login-container input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: none;
      border-radius: 8px;
      background: #303032;
      color: #fff;
      font-size: 14px;
    }
    .login-container input:focus {
      outline: 2px solid #9146FF;
    }
    .login-container button {
      width: 100%;
      padding: 12px;
      margin-top: 15px;
      background: #9146FF;
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.2s ease-in-out;
    }
    .login-container button:hover {
      background: #772ce8;
    }
    .error {
      color: #ff4b4b;
      margin-top: 10px;
      font-size: 14px;
    }
    .signup-link {
      margin-top: 20px;
      font-size: 14px;
      color: #bbb;
    }
    .signup-link a {
      color: #9146FF;
      text-decoration: none;
    }
    .signup-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h2>Stream Login</h2>
    <form method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
    <?php if ($error): ?>
      <div class="error"><?= $error ?></div>
    <?php endif; ?>
    <div class="signup-link">
      Don’t have an account? <a href="#">Sign up</a>
    </div>
  </div>
</body>
</html>
