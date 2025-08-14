<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Hotel Booking</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@500&display=swap');

    body {
      margin: 0;
      font-family: 'Montserrat', Arial, sans-serif;
      background: #f6f8fa;
    }

    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #fff;
      padding: 12px 24px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .logo img {
      width: 64px;
      height: 64px;
      object-fit: contain;
      border-radius: 10px;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 16px;
      margin: 0;
      padding: 0;
    }

    nav ul li a {
      text-decoration: none;
      color: #2d3a4a;
      font-weight: 600;
      font-size: 15px;
      padding: 8px 16px;
      border-radius: 6px;
      transition: all 0.25s ease;
    }

    nav ul li a:hover {
      background-color: #e6f0ff;
      color: #1a1a1a;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.08);
    }

    @media (max-width: 768px) {
      header {
        flex-direction: column;
        padding: 16px;
      }

      nav ul {
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px;
        margin-top: 10px;
      }

      .logo img {
        width: 52px;
        height: 52px;
      }
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">
    <img src="images/logo.png" alt="Hotel Booking logo">
    </div>
    <nav>
      <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="profile.php">Profile</a></li>
        <?php if (isset($_SESSION['user'])): ?>
          <li><a href="book-room.php">Booking</a></li>
          <li><a href="logout.php">Logout</a></li>
        <?php else: ?>
          <li><a href="login.php" onclick="return confirm('Please log in to book a room');">Booking</a></li>
          <li><a href="login.php">Login</a></li>
          <li><a href="register.php">Register</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </header>
</body>
</html>
