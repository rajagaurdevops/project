<?php
include 'config.php';
include 'phpqrcode/qrlib.php'; // Make sure phpqrcode library is available

// Create folder if not exists
$dir = "qrcodes/";
if (!file_exists($dir)) mkdir($dir, 0777, true);

$result = $db->query("SELECT * FROM students");
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $qrData = "StudentID:" . $row['student_id'] . "|Name:" . $row['name'];
    $fileName = $dir . $row['student_id'] . ".png";

    // Generate the actual QR image
    QRcode::png($qrData, $fileName, QR_ECLEVEL_L, 5);

    // Optional: store QR text in DB (you already do this)
    $db->exec("UPDATE students SET qr_code='$qrData' WHERE id=" . $row['id']);
}

echo "QR codes generated successfully. <a href='admin_dashboard.php'>Back to Dashboard</a>";
?>
