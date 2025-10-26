<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    echo "<p>Access denied.</p>";
    require_once __DIR__ . '/includes/footer.php';
    exit();
}

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request'])) {
    $student_id = $_SESSION['user_id'];
    $apparatus_id = intval($_POST['apparatus_id']);
    $quantity = intval($_POST['quantity']);
    $date_needed = $_POST['date_needed'];
    $time_from = $_POST['time_from'];
    $time_to = $_POST['time_to'];
    $room = trim($_POST['room']);
    $purpose = trim($_POST['purpose']);
    $faculty_id = intval($_POST['faculty_id']);

    $stmt = mysqli_prepare($conn, "INSERT INTO borrow_requests (student_id, faculty_id, apparatus_id, quantity, date_needed, time_from, time_to, room, purpose) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'iiissssss', $student_id, $faculty_id, $apparatus_id, $quantity, $date_needed, $time_from, $time_to, $room, $purpose);
    if (mysqli_stmt_execute($stmt)) {
        $msg = " Request sent successfully. Please wait for instructor approval.";
    } else {
        $msg = " Error sending request. Please try again.";
    }
}

$apparatus = mysqli_query($conn, "SELECT apparatus_id, name, quantity FROM apparatus WHERE quantity > 0 ORDER BY name");
$faculties = mysqli_query($conn, "SELECT user_id, full_name FROM users WHERE role = 'faculty' ORDER BY full_name");
?>

<style>
*{
    margin:0;
    padding:0;
    box-sizing: border-box;
}
.container-form {
    background: #fff;
    max-width: 650px;
    margin: 40px auto;
    padding: 25px 35px;
    border-radius: 12px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    
}

.container-form h2 {
    text-align: center;
    color: #2c3e50;
    margin-bottom: 25px;
}

form label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    color: #333;
}

form select, 
form input[type="text"], 
form input[type="number"], 
form input[type="date"], 
form input[type="time"], 
form textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 18px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 15px;
    background-color: #fafafa;
}

form textarea {
    min-height: 80px;
    resize: vertical;
}

form button {
    display: block;
    width: 100%;
    background: #007bff;
    color: white;
    border: none;
    padding: 12px;
    font-size: 16px;
    font-weight: 600;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s;
}

form button:hover {
    background: #0056b3;
}

.info {
    background: #eafaf1;
    border-left: 5px solid #27ae60;
    padding: 10px 15px;
    margin-bottom: 20px;
    color: #2c662d;
    border-radius: 4px;
}
</style>

<div class="container-form">
    <h2>Borrow Request Form</h2>

    <?php if ($msg): ?>
        <div class="info"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Instructor for Approval</label>
        <select name="faculty_id" required>
            <option value="">-- Select Instructor --</option>
            <?php while ($f = mysqli_fetch_assoc($faculties)) {
                echo "<option value='{$f['user_id']}'>" . htmlspecialchars($f['full_name']) . "</option>";
            } ?>
        </select>

        <label>Apparatus</label>
        <select name="apparatus_id" required>
            <option value="">-- Select Apparatus --</option>
            <?php while ($a = mysqli_fetch_assoc($apparatus)) {
                echo "<option value='{$a['apparatus_id']}'>" . htmlspecialchars($a['name']) . " (Available: {$a['quantity']})</option>";
            } ?>
        </select>

        <label>Quantity</label>
        <input type="number" name="quantity" min="1" required>

        <label>Date Needed</label>
        <input type="date" name="date_needed" required>

        <label>Time From - To</label>
        <div style="display: flex; gap: 10px;">
            <input type="time" name="time_from" required>
            <input type="time" name="time_to" required>
        </div>

        <label>Room / Lab</label>
        <input type="text" name="room" required>

        <label>Purpose / Activity</label>
        <textarea name="purpose" required></textarea>

        <button name="request" type="submit">Submit Request</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
