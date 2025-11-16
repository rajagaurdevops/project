<?php
include 'config.php';
session_start();

// Receive QR text
if (!isset($_POST['qr'])) {
    echo "QR not received!";
    exit;
}

$qr = trim($_POST['qr']);   // Example: "S76414"
$student_id = $qr;

// Fetch student from DB
$student = $db->query("
    SELECT name, branch FROM students WHERE student_id='$student_id'
")->fetchArray(SQLITE3_ASSOC);

if (!$student) {
    echo "❌ Student not found!";
    exit;
}

$name   = $student['name'];
$branch = $student['branch'];

$date = date("Y-m-d");
$time = date("H:i:s");

// Check duplicate attendance
$check = $db->querySingle("
    SELECT COUNT(*) FROM attendance
    WHERE student_id='$student_id' AND session_date='$date'
");

if ($check > 0) {
    echo "⚠️ Attendance already marked today!";
    exit;
}

// Insert attendance
$db->exec("
    INSERT INTO attendance (student_id, name, branch, session_date, session_time, status)
    VALUES ('$student_id', '$name', '$branch', '$date', '$time', 'present')
");

echo "✅ Attendance Marked<br>
<b>$name</b><br>
Student ID: $student_id<br>
Time: $time";
?>
