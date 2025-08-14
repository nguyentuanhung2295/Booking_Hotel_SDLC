<?php
session_start();
require_once 'includes/db.php';

// ---- FETCH USERS ----
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");

// ---- FETCH BOOKINGS ----
$bookings = $conn->query("
    SELECT b.id, u.username, u.email, r.room_name, b.check_in, b.check_out, b.status 
    FROM booking b
    JOIN users u ON b.user_id = u.id
    JOIN rooms r ON b.room_id = r.id
    ORDER BY b.id DESC
");

// ---- FETCH ROOMS ----
$rooms = $conn->query("SELECT * FROM rooms ORDER BY id DESC");

// ---- ADD ROOM (now with image URL) ----
if (isset($_POST['add_room'])) {
    $name   = trim($_POST['room_name'] ?? '');
    $desc   = trim($_POST['description'] ?? '');
    $price  = $_POST['price'] ?? 0;
    $number = trim($_POST['room_number'] ?? '');
    $status = $_POST['status'] ?? 'available';
    $image  = trim($_POST['image'] ?? ''); // NEW: image URL

    $stmt = $conn->prepare("
        INSERT INTO rooms (room_name, description, price, room_number, status, image)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("ssdsss", $name, $desc, $price, $number, $status, $image);
    $stmt->execute();
    header("Location: admin.php");
    exit;
}

// ---- DELETE ROOM ----
if (isset($_GET['delete_room'])) {
    $id = intval($_GET['delete_room']);
    $conn->query("DELETE FROM rooms WHERE id = $id");
    header("Location: admin.php");
    exit;
}
?>
<?php include 'includes/header.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin Panel</title>
    <style>
        :root{
            --bg:#f4f6f8; --card:#ffffff; --text:#333; --muted:#6b7280;
            --primary:#2563eb; --primary-600:#1d4ed8;
            --success:#22c55e; --success-600:#16a34a;
            --danger:#ef4444; --danger-600:#dc2626;
            --border:#e5e7eb;
        }
        * { box-sizing: border-box; }
        body {
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            margin: 0; padding: 0;
            background: var(--bg); color: var(--text);
        }
        .container { max-width: 1200px; margin: 0 auto; margin-top: 20px; }

        h1 {
            margin: 0 0 24px; text-align: center;
            font-size: 28px; letter-spacing: .3px;
        }
        .section-title{
            margin: 32px 0 12px;
            background: var(--primary); color:#fff;
            padding: 10px 14px; border-radius: 10px;
            font-size: 16px; font-weight: 600;
        }

        .card{
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,.06);
            overflow: hidden;
        }

        table{
            width:100%; border-collapse: collapse; background: var(--card);
        }
        thead th{
            background:#f8fafc; color:#111827;
            font-weight: 700; font-size: 14px;
            padding: 12px 14px; border-bottom:1px solid var(--border);
            text-align: left;
        }
        tbody td{
            padding: 12px 14px; border-bottom:1px solid var(--border);
            vertical-align: middle;
        }
        tbody tr:hover { background:#f1f5f9; }

        .form-inline{
            display: grid; gap: 12px;
            grid-template-columns: repeat(6, 1fr) 120px;
            padding: 16px; background: var(--card);
            border:1px solid var(--border); border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,.06);
        }
        .form-inline input, .form-inline select{
            width: 100%; padding: 10px 12px; font-size: 14px;
            border:1px solid var(--border); border-radius: 8px;
            outline: none; background: #fff;
        }
        .form-inline input:focus, .form-inline select:focus{
            border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,.15);
        }
        .btn{
            display:inline-flex; align-items:center; justify-content:center;
            padding: 10px 14px; border-radius: 10px; border:none; cursor:pointer;
            font-weight: 600;
        }
        .btn-success{ background: var(--success); color:#fff; }
        .btn-success:hover{ background: var(--success-600); }
        .btn-danger{ color: var(--danger); text-decoration:none; font-weight:600; }
        .btn-danger:hover{ color: var(--danger-600); text-decoration: underline; }

        .thumb {
            width: 80px; height: 54px; object-fit: cover; border-radius: 8px;
            border:1px solid var(--border); box-shadow: 0 2px 8px rgba(0,0,0,.06);
        }
        .muted { color: var(--muted); font-size: 12px; }
        @media (max-width: 980px){
            .form-inline{ grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Admin Panel</h1>

    <!-- USERS -->
    <div class="section-title">Registered Users</div>
    <div class="card">
        <table>
            <thead>
                <tr><th>ID</th><th>Username</th><th>Email</th><th>Phone</th><th>Created At</th></tr>
            </thead>
            <tbody>
                <?php while($u = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($u['id']) ?></td>
                        <td><?= htmlspecialchars($u['username']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><?= htmlspecialchars($u['phone']) ?></td>
                        <td class="muted"><?= htmlspecialchars($u['created_at']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- BOOKINGS -->
    <div class="section-title">Bookings</div>
    <div class="card">
        <table>
            <thead>
                <tr><th>ID</th><th>User</th><th>Email</th><th>Room</th><th>Check In</th><th>Check Out</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php while($b = $bookings->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($b['id']) ?></td>
                        <td><?= htmlspecialchars($b['username']) ?></td>
                        <td><?= htmlspecialchars($b['email']) ?></td>
                        <td><?= htmlspecialchars($b['room_name']) ?></td>
                        <td><?= htmlspecialchars($b['check_in']) ?></td>
                        <td><?= htmlspecialchars($b['check_out']) ?></td>
                        <td><?= htmlspecialchars($b['status']) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- ROOMS -->
    <div class="section-title">Manage Rooms</div>

    <form class="form-inline" method="POST">
        <input type="text" name="room_name" placeholder="Room Name *" required>
        <input type="text" name="description" placeholder="Description">
        <input type="number" step="0.01" name="price" placeholder="Price *" required>
        <input type="text" name="room_number" placeholder="Room Number *" required>
        <select name="status">
            <option value="available">Available</option>
            <option value="booked">Booked</option>
        </select>
        <!-- NEW: Image URL field -->
        <input type="url" name="image" placeholder="Image URL (https://...)">
        <button type="submit" name="add_room" class="btn btn-success">Add Room</button>
    </form>

    <div class="card" style="margin-top:16px;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th> <!-- NEW column -->
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Number</th>
                    <th>Status</th>
                    <th style="width:120px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($r = $rooms->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['id']) ?></td>
                        <td>
                            <?php
                                $img = $r['image'] ?: 'https://via.placeholder.com/160x108?text=No+Image';
                            ?>
                            <a href="<?= htmlspecialchars($img) ?>" target="_blank" title="Open image">
                                <img src="<?= htmlspecialchars($img) ?>" class="thumb" alt="<?= htmlspecialchars($r['room_name']) ?>">
                            </a>
                        </td>
                        <td><?= htmlspecialchars($r['room_name']) ?></td>
                        <td><?= nl2br(htmlspecialchars($r['description'])) ?></td>
                        <td>$<?= number_format((float)$r['price'], 2) ?></td>
                        <td><?= htmlspecialchars($r['room_number']) ?></td>
                        <td><?= htmlspecialchars($r['status']) ?></td>
                        <td>
                            <a class="btn-danger" href="admin.php?delete_room=<?= (int)$r['id'] ?>"
                               onclick="return confirm('Delete this room?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
