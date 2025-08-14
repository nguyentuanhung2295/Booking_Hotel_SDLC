<?php
session_start();
require_once 'includes/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user']['id'];
$message = '';

// Fetch current user info
$stmt_user = $conn->prepare("SELECT username, email, created_at FROM users WHERE id = ?");
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
$user = $result_user->fetch_assoc();
$stmt_user->close();

// Handle booking deletion
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['delete_single']) && isset($_POST['booking_id']) && is_numeric($_POST['booking_id'])) {
        $booking_id = intval($_POST['booking_id']);
        $stmt_del = $conn->prepare("DELETE FROM booking WHERE id = ? AND user_id = ?");
        $stmt_del->bind_param("ii", $booking_id, $user_id);
        $message = $stmt_del->execute()
            ? '<div class="alert success">Booking deleted successfully.</div>'
            : '<div class="alert error">Failed to delete booking. Please try again.</div>';
        $stmt_del->close();
    } elseif (isset($_POST['delete_all'])) {
        $stmt_del_all = $conn->prepare("DELETE FROM booking WHERE user_id = ?");
        $stmt_del_all->bind_param("i", $user_id);
        $message = $stmt_del_all->execute()
            ? '<div class="alert success">All booking history deleted successfully.</div>'
            : '<div class="alert error">Failed to delete all bookings. Please try again.</div>';
        $stmt_del_all->close();
    }
}
?>

<?php include 'includes/header.php'; ?>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: #f9fafb;
        color: #333;
        margin: 0; padding: 0;
    }
    .container {
        max-width: 960px;
        margin: 40px auto;
        padding: 0 20px;
    }
    h1, h2 {
        color: #2c3e50;
        text-align: center;
        margin-bottom: 24px;
    }
    .alert {
        padding: 12px 18px;
        border-radius: 6px;
        margin-bottom: 20px;
        font-weight: 600;
    }
    .alert.success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    .alert.error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    .profile-card {
        background: white;
        padding: 30px 35px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        margin-bottom: 50px;
    }
    .profile-card p {
        font-size: 18px;
        margin: 10px 0;
    }
    .profile-card strong {
        color: #34495e;
    }
    .history-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    .btn-delete-all {
        background: #e74c3c;
        color: white;
        border: none;
        padding: 10px 18px;
        border-radius: 25px;
        cursor: pointer;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }
    .btn-delete-all:hover {
        background: #c0392b;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    thead {
        background-color: #218838;
        color: white;
    }
    thead th {
        padding: 12px 15px;
        text-align: left;
        font-weight: 600;
    }
    tbody tr:hover {
        background-color: #ecf0f1;
    }
    tbody td {
        padding: 15px;
        vertical-align: middle;
        border-bottom: 1px solid #ddd;
    }
    .room-img {
        width: 100px;
        height: 65px;
        object-fit: cover;
        border-radius: 8px;
        box-shadow: 0 3px 7px rgba(0,0,0,0.15);
    }
    .btn-delete-single {
        background: #e74c3c;
        border: none;
        color: white;
        padding: 6px 14px;
        border-radius: 20px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        transition: background-color 0.3s ease;
    }
    .btn-delete-single:hover {
        background: #c0392b;
    }
    .update-form {
    display: flex;
    flex-direction: column;
    gap: 12px;
    background: white;
    padding: 25px 30px;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    max-width: 500px;
    margin: 0 auto 40px auto;
    }

    .update-form input {
        padding: 10px 14px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 15px;
        transition: border-color 0.3s ease;
    }

    .update-form input:focus {
        border-color: #218838;
        outline: none;
    }

    .btn-update {
        background-color: #218838;
        color: white;
        border: none;
        padding: 12px;
        font-size: 16px;
        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.3s ease;
        font-weight: 600;
    }

    .btn-update:hover {
        background-color: #19692c;
    }
    .text-update {
        margin-bottom: 30px;
        text-align: center;
        font-size: 22px;
    }

    @media (max-width: 700px) {
        .room-img {
            width: 70px;
            height: 45px;
        }
        tbody td {
            font-size: 14px;
            padding: 10px;
        }
        .btn-delete-all {
            padding: 8px 14px;
            font-size: 14px;
        }
    }
</style>

<div class="container">
    <h1>Your Profile</h1>

    <?= $message ?>

    <div class="profile-card">
        <p><strong>Name:</strong> <?= htmlspecialchars($user['username']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
        <p><strong>Member Since:</strong> <?= date("F j, Y", strtotime($user['created_at'])) ?></p>
    </div>

    <div class="form-section">
        <h3 class="text-update">Update Your Information</h3>

        <?php if (!empty($_SESSION["update_error"])): ?>
            <div class="alert error">
                <?= $_SESSION["update_error"]; unset($_SESSION["update_error"]); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($_SESSION["update_success"])): ?>
            <div class="alert success">
                <?= $_SESSION["update_success"]; unset($_SESSION["update_success"]); ?>
            </div>
        <?php endif; ?>

        <form action="update_user.php" method="POST" onsubmit="return validateUpdateForm();" class="update-form">
            <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" placeholder="Full Name">
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" placeholder="Email">
            <input type="password" name="password" placeholder="New Password (leave blank to keep current)">
            <button type="submit" class="btn-update">Update Info</button>
        </form>
    </div>
    <script>
        function validateUpdateForm() {
            const name = document.forms[0]["username"].value.trim();
            const email = document.forms[0]["email"].value.trim();
            const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,}$/;

            if (!name || !email) {
                alert("Full Name and Email are required.");
                return false;
            }
            if (!email.match(emailPattern)) {
                alert("Invalid email format.");
                return false;
            }
            return true;
        }
    </script>

    <div class="history-header">
        <h2>Booking History</h2>
        <form method="POST" onsubmit="return confirm('Are you sure you want to delete all booking history?');">
            <button type="submit" name="delete_all" class="btn-delete-all">Delete All</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Room Image</th>
                <th>Room Name</th>
                <th>Check-in</th>
                <th>Check-out</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $stmt = $conn->prepare("SELECT b.id, r.room_name, r.image, b.check_in, b.check_out, b.status 
                                    FROM booking b 
                                    JOIN rooms r ON b.room_id = r.id 
                                    WHERE b.user_id = ? 
                                    ORDER BY b.check_in DESC");
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0):
                while ($row = $result->fetch_assoc()):
            ?>
            <tr>
                <td><img src="<?= htmlspecialchars($row['image'] ?: 'https://via.placeholder.com/100x65?text=No+Image') ?>" alt="<?= htmlspecialchars($row['room_name']) ?>" class="room-img"></td>
                <td><?= htmlspecialchars($row['room_name']) ?></td>
                <td><?= date("M d, Y", strtotime($row['check_in'])) ?></td>
                <td><?= date("M d, Y", strtotime($row['check_out'])) ?></td>
                <td><?= ucfirst(htmlspecialchars($row['status'])) ?></td>
                <td>
                    <form method="POST" onsubmit="return confirm('Are you sure you want to delete this booking?');" style="margin:0;">
                        <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                        <button type="submit" name="delete_single" class="btn-delete-single">Delete</button>
                    </form>
                </td>
            </tr>
            <?php
                endwhile;
            else:
            ?>
            <tr>
                <td colspan="6" style="text-align:center; padding: 20px; color:#777;">No booking history found.</td>
            </tr>
            <?php
            endif;
            $stmt->close();
            ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
