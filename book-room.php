<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];

// Handle booking
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_room_id'])) {
    $room_id = $_POST['book_room_id'];
    $room_name = $_POST['room_name'];
    $room_number = $_POST['room_number'];
    $price = $_POST['price'];
    $check_in = trim($_POST['check_in']);
    $check_out = trim($_POST['check_out']);

    if (empty($check_in) || empty($check_out)) {
        echo "<script>alert('Please select both check-in and check-out dates.'); history.back();</script>";
        exit();
    }
    if (strtotime($check_out) < strtotime($check_in)) {
        echo "<script>alert('Check-out date must be the same as or after the check-in date.'); history.back();</script>";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO booking (user_id, room_id, check_in, check_out, status, created_at) 
    VALUES (?, ?, ?, ?, 'confirmed', NOW())");
    $stmt->bind_param("iiss", $user_id, $room_id, $check_in, $check_out);
    $stmt->execute();
    $stmt->close();

    $_SESSION['payment_data'] = [
        'room_id' => $room_id,
        'room_name' => $room_name,
        'room_number' => $room_number,
        'price' => $price,
        'check_in' => $check_in,
        'check_out' => $check_out
    ];
    header("Location: payment.php");
    exit();
}

$rooms = $conn->query("SELECT * FROM rooms ORDER BY room_number ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <?php include 'includes/header.php'; ?>
    <title>Book a Room</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #eef2f3;
            margin: 0;
        }
        .booking-form {
            background: #fff;
            padding: 25px;
            margin: 30px auto;
            max-width: 450px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        .booking-form h2 {
            margin-bottom: 20px;
            color: #333;
        }
        .date-input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }
        .btn-confirm {
            background: linear-gradient(45deg, #28a745, #218838);
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        .btn-confirm:hover {
            background: linear-gradient(45deg, #218838, #1e7e34);
        }
        .room-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin: 30px;
        }
        .room-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
        }
        .room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 18px rgba(0,0,0,0.15);
        }
        .room-card img {
            width: 100%;
            height: 170px;
            object-fit: cover;
        }
        .room-info {
            padding: 15px;
            flex: 1;
        }
        .room-info h3 {
            margin: 0 0 8px;
            color: #333;
        }
        .room-info p {
            font-size: 14px;
            color: #555;
            margin: 4px 0;
        }
        .btn-book {
            padding: 10px;
            margin: 15px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            text-align: center;
        }
        .btn-available {
            background: #007bff;
            color: white;
        }
        .btn-available:hover {
            background: #0056b3;
        }
        .btn-booked {
            background: #ccc;
            color: #666;
            cursor: not-allowed;
        }
        .date-warning {
            margin: 5px 15px;
            color: red;
            display: none;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="booking-form">
    <h2>Choose Your Stay Dates</h2>
    <label>Check-in Date:</label>
    <input type="date" id="check_in" class="date-input" required>
    <label>Check-out Date:</label>
    <input type="date" id="check_out" class="date-input" required>
    <button class="btn-confirm" onclick="confirmDates()">Confirm Dates</button>
    <p id="date-result" style="margin-top:10px; color:blue;"></p>
</div>

<div class="room-grid">
    <?php while($room = $rooms->fetch_assoc()): ?>
        <div class="room-card">
           <?php 
            $image = !empty($room['image']) ? htmlspecialchars($room['image']) : 'default.jpg'; 
           ?>
            <img src="<?= htmlspecialchars($room['image']) ?>" 
            alt="<?= htmlspecialchars($room['room_name']) ?>" >
            <div class="room-info">
                <h3>Room <?= htmlspecialchars($room['room_number']) ?> - <?= htmlspecialchars($room['room_name']) ?></h3>
                <p><?= htmlspecialchars($room['description']) ?></p>
                <p><strong><?= number_format($room['price']) ?> VND</strong> / night</p>
            </div>
            <form method="POST" style="margin:0;" onsubmit="return validateBeforeBooking(this)">
                <input type="hidden" name="book_room_id" value="<?= $room['id'] ?>">
                <input type="hidden" name="room_name" value="<?= htmlspecialchars($room['room_name']) ?>">
                <input type="hidden" name="room_number" value="<?= htmlspecialchars($room['room_number']) ?>">
                <input type="hidden" name="price" value="<?= $room['price'] ?>">
                <input type="hidden" name="check_in" id="check_in_hidden_<?= $room['id'] ?>">
                <input type="hidden" name="check_out" id="check_out_hidden_<?= $room['id'] ?>">
                <p class="date-warning">Please confirm your dates before booking.</p>

                <?php if ($room['status'] === 'available'): ?>
                    <button type="submit" class="btn-book btn-available" disabled>Book Now</button>
                <?php else: ?>
                    <button type="button" class="btn-book btn-booked" disabled>Booked</button>
                <?php endif; ?>
            </form>
        </div>
    <?php endwhile; ?>
</div>

<script>
let dateConfirmed = false;
let checkInDate = "";
let checkOutDate = "";

function confirmDates() {
    checkInDate = document.getElementById('check_in').value;
    checkOutDate = document.getElementById('check_out').value;

    if (!checkInDate || !checkOutDate) {
        alert("Please select both check-in and check-out dates.");
        return;
    }
    if (new Date(checkOutDate) < new Date(checkInDate)) {
        alert("Check-out date must be the same as or after the check-in date.");
        return;
    }

    document.getElementById('date-result').innerText = `Check-in: ${checkInDate} | Check-out: ${checkOutDate}`;
    document.querySelectorAll("input[id^='check_in_hidden_']").forEach(el => el.value = checkInDate);
    document.querySelectorAll("input[id^='check_out_hidden_']").forEach(el => el.value = checkOutDate);
    document.querySelectorAll(".btn-available").forEach(btn => btn.disabled = false);
    document.querySelectorAll(".date-warning").forEach(w => w.style.display = 'none');
    dateConfirmed = true;
}

function validateBeforeBooking(formElement) {
    if (!dateConfirmed) {
        const warning = formElement.querySelector(".date-warning");
        if (warning) warning.style.display = 'block';
        return false;
    }
    return true;
}
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>
