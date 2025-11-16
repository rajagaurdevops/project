<?php
include 'config.php';
include __DIR__ . '/phpqrcode/qrlib.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $roll_no = $_POST['roll_no'];
    $name = $_POST['name'];
    $father_name = $_POST['father_name'];
    $branch = $_POST['branch'];
    $contact_number = $_POST['contact_number'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];

    // Generate Student ID automatically
    $student_id = "S" . rand(10000, 99999);

    // QR code data
    $qrData = "StudentID:$student_id|Name:$name";

    // Folder for QR codes
    if (!file_exists("qrcodes")) {
        mkdir("qrcodes", 0777, true);
    }

    $qrFile = "qrcodes/$student_id.png";

    // Generate QR code
    QRcode::png($qrData, $qrFile, QR_ECLEVEL_L, 5);

    // Insert into DB
    $stmt = $db->prepare("
        INSERT INTO students 
        (student_id, name, qr_code, roll_no, father_name, branch, contact_number, email, gender)
        VALUES 
        (:student_id, :name, :qr_code, :roll_no, :father_name, :branch, :contact_number, :email, :gender)
    ");
    
    $stmt->bindValue(':student_id', $student_id);
    $stmt->bindValue(':name', $name);
    $stmt->bindValue(':qr_code', $qrData);
    $stmt->bindValue(':roll_no', $roll_no);
    $stmt->bindValue(':father_name', $father_name);
    $stmt->bindValue(':branch', $branch);
    $stmt->bindValue(':contact_number', $contact_number);
    $stmt->bindValue(':email', $email);
    $stmt->bindValue(':gender', $gender);
    $stmt->execute();

    echo "<h3>Student Added Successfully!</h3>";
    echo "<b>Name:</b> $name <br>";
    echo "<b>Student ID:</b> $student_id <br>";
    echo "<img src='$qrFile' width='200'><br><br>";
    echo "<a href='admin_dashboard.php'>Back to Dashboard</a>";
}
?>
