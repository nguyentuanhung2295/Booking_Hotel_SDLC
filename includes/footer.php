<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Hotel Footer</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
    }

    .footer {
      background: #f5f5f5;
      padding: 40px 20px 0;
      color: #333;
    }

    .footer-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      max-width: 1200px;
      margin: 0 auto;
    }

    .footer-column {
      flex: 1;
      min-width: 280px;
      margin: 10px 20px;
    }

    .footer-column h3 {
      font-weight: bold;
      margin-bottom: 15px;
    }

    .footer-column p {
      margin: 8px 0;
      font-size: 16px;
    }

    .footer-column .quote {
      font-style: italic;
      font-size: 18px;
      color: #666;
    }

    .footer-column hr {
      border: none;
      border-top: 1px solid #ccc;
      margin: 10px 0;
    }

    .social-icons a {
      margin-right: 10px;
      font-size: 18px;
      color: #333;
      text-decoration: none;
    }

    .social-icons a:hover {
      color: #0d6efd;
    }

    .footer-bottom {
      text-align: center;
      padding: 20px 0;
      border-top: 1px solid #00aa77;
      margin-top: 20px;
      font-size: 14px;
    }

    .footer-links {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 18px;
      flex-wrap: wrap;
      margin-bottom: 8px;
    }
    .footer-link-btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background: #e0f7ef;
      color: #1b6b50;
      border: none;
      border-radius: 22px;
      padding: 7px 20px;
      font-size: 15px;
      font-weight: 500;
      text-decoration: none;
      box-shadow: 0 2px 8px rgba(44, 180, 120, 0.07);
      transition: background 0.2s, color 0.2s, box-shadow 0.2s, transform 0.2s;
      cursor: pointer;
      outline: none;
      position: relative;
    }
    .footer-link-btn:hover {
      background: #30c151ff;
      color: #fff;
      transform: translateY(-2px) scale(1.04);
      box-shadow: 0 4px 16px rgba(44, 180, 120, 0.13);
      text-decoration: none;
    }

    iframe {
      width: 100%;
      height: 200px;
      border: 0;
    }
  </style>
</head>
<body>

  <footer class="footer">
    <div class="footer-container">
      <!-- Column 1: Contact -->
      <div class="footer-column">
        <h3>BOOK NOW!</h3>
        <p><i class="fas fa-phone-alt"></i> 097 123 00 11</p>
        <p><i class="fas fa-envelope"></i> sales@oceanhotel.vn</p>
        <div class="social-icons">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-linkedin-in"></i></a>
          <a href="#"><i class="fab fa-google-plus-g"></i></a>
          <a href="#"><i class="fab fa-pinterest-p"></i></a>
          <a href="#" id="dragon-icon"><i class="fas fa-dragon"></i></a>
        </div>
      </div>

      <!-- Column 2: Follow Us -->
      <div class="footer-column">
        <h3>FOLLOW US</h3>
        <hr />
        <p class="quote">❝ <em>Ocean Boutique Hotel</em></p>
        <hr />
      </div>

      <!-- Column 3: Google Map -->
      <div class="footer-column">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3918.234334964536!2d108.42651197480403!3d12.87925501803308!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31721f136bd066e7%3A0xaee5030c95fd0c1e!2sLasol%20Boutique%20Hotel!5e0!3m2!1sen!2s!4v1688554662845!5m2!1sen!2s"
          allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
      <div class="footer-links">
        <a class="footer-link-btn" href="index.php"><i class="fas fa-home"></i> Home</a>
        <?php if (isset($_SESSION['user'])): ?>
            <a class="footer-link-btn" href="book-room.php"><i class="fas fa-calendar-check"></i> Booking</a>
        <?php else: ?>
            <a class="footer-link-btn" href="login.php" onclick="alert('Please log in to book a room');"><i class="fas fa-calendar-check"></i> Booking</a>
        <?php endif; ?>
        <a class="footer-link-btn" href="profile.php"><i class="fas fa-users"></i> Profile</a>
      </div>
      <p>Copyright © 2025 Nguyen Tuan Hung. All rights reserved.</p>
    </div>
  </footer>
    <script>
        document.getElementById("dragon-icon").addEventListener("click", function(e) {
            e.preventDefault();
            let code = prompt("Enter secret code:");
            if (code === "123") {
                window.location.href = "admin.php";
            }
        });
    </script>
</body>
</html>

