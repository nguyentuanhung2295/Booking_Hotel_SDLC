<?php
session_start();
require_once 'includes/db.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $phone = trim($_POST["phone"] ?? '');
    $password = $_POST["password"] ?? '';
    $confirm_password = $_POST["confirm_password"] ?? '';

    // Validate input data
    if (empty($username) || empty($email) || empty($phone) || empty($password) || empty($confirm_password)) {
        $errors[] = "Please fill in all required fields.";
    } elseif (!preg_match('/^[0-9]{9,15}$/', $phone)) {
        $errors[] = "Invalid phone number.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    } else {
        // Check if email already exists
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $checkStmt->bind_param("s", $email);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $errors[] = "Email already exists. Please use a different email.";
        } else {
            // If not exists, insert new record
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password, phone) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $email, $hash, $phone);

            if ($stmt->execute()) {
                $_SESSION["success"] = "Registration successful! You can now log in.";
                header("Location: login.php");
                exit();
            } else {
                $errors[] = "An error occurred during registration. Please try again.";
            }
        }
        $checkStmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: "Segoe UI", sans-serif;
      background: linear-gradient(to right, #e0eafc, #cfdef3);
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      margin: 0;
    }

    .register-container {
      background: #fff;
      padding: 40px 30px;
      border-radius: 16px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
      max-width: 480px;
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

    input[type="text"],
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

    input:focus {
      border-color: #28a745;
      outline: none;
    }

    input[type="submit"] {
      width: 100%;
      padding: 12px;
      background: #28a745;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: 0.3s ease;
    }

    input[type="submit"]:hover {
      background: #218838;
    }

    p {
      margin-top: 15px;
      font-size: 0.95rem;
    }

    a {
      color: #28a745;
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
  <div class="register-container">
    <img class="logo" src="images/logo.png" alt="Logo">
    <h2>Register</h2>

    <form name="registerForm" method="POST" onsubmit="return validateRegisterForm();">
      <input type="text" name="username" placeholder="Full Name">
      <input type="email" name="email" placeholder="Email">
      <input type="text" name="phone" placeholder="Phone Number">
      <input type="password" name="password" placeholder="Password">
      <input type="password" name="confirm_password" placeholder="Confirm Password">
      <input type="submit" value="Register">
    </form>

    <div id="error" class="error">
      <?php foreach ($errors as $error): ?>
        <div><?php echo htmlspecialchars($error); ?></div>
      <?php endforeach; ?>
    </div>

    <p><a href="login.php">Already have an account?</a></p>
  </div>

  <script>
    function validateRegisterForm() {
      const form = document.forms["registerForm"];
      const username = form["username"].value.trim();
      const email = form["email"].value.trim();
      const phone = form["phone"].value.trim();
      const password = form["password"].value;
      const confirm = form["confirm_password"].value;
      const errorDiv = document.getElementById("error");
      errorDiv.innerHTML = "";

      if (!username || !email || !phone || !password || !confirm) {
        errorDiv.innerHTML = "<div>Please fill in all required fields.</div>";
        return false;
      }

      if (!/^[0-9]{9,15}$/.test(phone)) {
        errorDiv.innerHTML = "<div>Invalid phone number.</div>";
        return false;
      }

      if (password.length < 6) {
        errorDiv.innerHTML = "<div>Password must be at least 6 characters long.</div>";
        return false;
      }

      if (password !== confirm) {
        errorDiv.innerHTML = "<div>Passwords do not match.</div>";
        return false;
      }

      return true;
    }
  </script>
</body>
</html>
