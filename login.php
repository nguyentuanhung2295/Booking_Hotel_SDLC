<?php
session_start();
require_once 'includes/db.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';

    if (empty($email) || empty($password)) {
        $errors[] = "Please enter both email and password.";
    } else {
        $stmt = $conn->prepare("SELECT id, username, email, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION["user"] = [
                    "id" => $user["id"],
                    "username" => $user["username"],
                    "email" => $user["email"]
                ];
                header("Location: index.php");
                exit();
            } else {
                $errors[] = "Incorrect password.";
            }
        } else {
            $errors[] = "Email not found.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: "Segoe UI", sans-serif;
      background: linear-gradient(to right, #c9d6ff, #e2e2e2);
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      margin: 0;
    }

    .login-container {
      background: #fff;
      padding: 40px 30px;
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
      max-width: 420px;
      width: 100%;
      text-align: center;
    }

    .logo {
      display: block;
      width: 100px;
      height: 100px;
      margin: 0 auto 10px;
      object-fit: contain;
    }

    h2 {
      margin-bottom: 25px;
      font-size: 26px;
      color: #333;
    }

    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 12px 14px;
      margin-bottom: 16px;
      border: 1px solid #ccc;
      border-radius: 10px;
      font-size: 1rem;
      transition: 0.3s;
    }

    input[type="email"]:focus,
    input[type="password"]:focus {
      border-color: #007bff;
      outline: none;
    }

    input[type="submit"] {
      width: 100%;
      padding: 12px;
      background: #007bff;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: 0.3s ease;
    }

    input[type="submit"]:hover {
      background: #0056b3;
    }

    p {
      margin-top: 15px;
      font-size: 0.95rem;
    }

    a {
      color: #007bff;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }

    .error {
      color: red;
      font-size: 0.9rem;
      margin-top: 10px;
      text-align: left;
    }

    .error div {
      margin-bottom: 5px;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <img class="logo" src="images/logo.png" alt="Logo">
    <h2>Login</h2>

    <form name="loginForm" method="POST" onsubmit="return validateLoginForm();">
      <input type="email" name="email" placeholder="Email">
      <input type="password" name="password" placeholder="Password">
      <input type="submit" value="Login">
    </form>

    <div id="error" class="error">
      <?php foreach ($errors as $error): ?>
        <div><?php echo htmlspecialchars($error); ?></div>
      <?php endforeach; ?>
    </div>

    <p><a href="register.php">Don't have an account?</a></p>
  </div>

  <script>
    function validateLoginForm() {
      const form = document.forms["loginForm"];
      const email = form["email"].value.trim();
      const password = form["password"].value;
      const errorDiv = document.getElementById("error");
      errorDiv.innerHTML = "";

      if (!email || !password) {
        errorDiv.innerHTML = "<div>Please enter both email and password.</div>";
        return false;
      }

      return true;
    }
  </script>
</body>
</html>
