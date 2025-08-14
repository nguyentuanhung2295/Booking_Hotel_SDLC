<?php
session_start();
require_once 'includes/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["user_comment"])) {
    $comment = trim($_POST["user_comment"]);
    if (!empty($comment)) {
        $_SESSION["guest_comments"][] = $comment;
    }
}
include 'includes/header.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Ocean Boutique Hotel</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
    }

    .hero-section {
      width: 100vw;
      height: 100vh;
      background-image: url('https://i.pinimg.com/1200x/f2/82/18/f28218e732114316c54907c48a62b664.jpg'); 
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      position: relative;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .hero-section::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background-color: rgba(0, 0, 0, 0.5); 
      z-index: 1;
    }

    .hero-content {
      position: relative;
      z-index: 2;
      text-align: center;
      color: white;
    }

    .hero-content h1 {
      font-size: 64px;
      font-weight: bold;
      margin: 10px 0;
    }

    .hero-content h2 {
      font-size: 32px;
      letter-spacing: 3px;
      margin: 10px 0;
    }

    .hero-content p {
      font-size: 20px;
      margin-top: 20px;
    }

    .room-section {
      padding: 50px 20px;
      text-align: center;
      background-color: #fff;
    }

    .room-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      max-width: 1200px;
      margin: 0 auto 30px;
      padding: 0 20px;
    }

    .room-header h2 {
      font-size: 32px;
      font-weight: bold;
      color: #2a2a2a;
    }

    .room-header .view-book {
      color: #4CAF50;
      text-decoration: none;
      font-style: italic;
    }

    .room-list {
      display: flex;
      justify-content: center;
      gap: 30px;
      flex-wrap: wrap;
      max-width: 1200px;
      margin: 0 auto;
    }

    .room-item {
      width: 350px;
    }

    .room-item img {
      width: 100%;
      height: 230px;
      object-fit: cover;
      border-radius: 8px;
    }

    .room-item h3 {
      margin-top: 15px;
      font-size: 20px;
      color: #5a4335;
      font-weight: bold;
    }

    .room-item p {
      margin-top: 5px;
      font-style: italic;
      color: #888;
    }

    .room-item a {
      text-decoration: none;
      color: #4CAF50;
    }
    .hero2-section {
      width: 100vw;
      height: 90vh;
      background-image: url('https://i.pinimg.com/1200x/dd/8a/35/dd8a3510e07dffc487d730360d57711f.jpg'); 
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      position: relative;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .hero2-section::before {
      content: "";
      position: absolute;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background-color: rgba(0, 0, 0, 0.5); 
      z-index: 1;
    }

    .hero2-content {
      position: relative;
        z-index: 2;
        text-align: center;
        color: white;
        max-width: 900px;
        margin: 0 auto;
        padding: 30px;
        border-radius: 12px;
    }

    .hero2-content h2 {
      font-size: 64px;
      font-weight: bold;
      margin: 10px 0;
    }
    .hero2-content p {
        font-size: 18px;
        line-height: 1.8;
        margin-bottom: 15px;
        color: #f1f1f1;
    }
  </style>
</head>
<body>
  <div class="hero-section">
    <div class="hero-content">
      <h2>WELCOME TO</h2>
      <h1>OCEAN BOUTIQUE</h1>
      <p>123 Quang Trung, Go Vap, Ho Chi Minh, Viet Nam</p>
    </div>
  </div>

  <section class="room-section">
    <div class="room-header">
      <h2>ROOM LIST</h2>
      <a href="book-room.php" class="view-book">Booking Room →</a>
    </div>

    <div class="room-list">
      <div class="room-item">
        <img src="https://i.pinimg.com/1200x/31/32/f4/3132f48bab8edecb0eee6690232f80ee.jpg" alt="Single Room">
        <h3>SINGLE ROOM</h3>
        <a href="book-room.php" class="view-book">Booking →</a>
      </div>

      <div class="room-item">
        <img src="https://i.pinimg.com/736x/8b/1b/d4/8b1bd4307c2f584d8c3506668c3da852.jpg" alt="Double Room">
        <h3>DOUBLE ROOM</h3>
        <a href="book-room.php" class="view-book">Booking →</a>
      </div>

      <div class="room-item">
        <img src="https://i.pinimg.com/736x/66/5b/f2/665bf2a4c0e97a6564e7ac829b3820d9.jpg" alt="Family Room">
        <h3>FAMILY ROOM</h3>
        <a href="book-room.php" class="view-book">Booking →</a>
      </div>
    </div>
  </section>
  <div class="hero2-section">
    <div class="hero2-content">
      <h2>STAY WITH US</h2>
      <p>
        Nestled in the heart of nature, Ocean Boutique offers a peaceful retreat for travelers seeking comfort and calmness.
      </p>
    </div>
  </div>
    <?php include 'includes/footer.php'; ?>
</body>
</html>