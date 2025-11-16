<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Scan Student QR Codes</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- QR Scanner Library -->
<script src="https://unpkg.com/html5-qrcode/minified/html5-qrcode.min.js"></script>

<style>
body {
    font-family: Arial, sans-serif;
    text-align: center;
    padding: 20px;
}

#reader {
    width: 300px;
    margin: auto;
    border: 2px solid #000;
    border-radius: 10px;
}

#status {
    margin-top: 15px;
    font-size: 18px;
    font-weight: bold;
    color: green;
}
</style>
</head>

<body>

<h2>📷 Scan Student QR Codes</h2>
<p>Align the QR code inside the box to scan.</p>

<div id="reader"></div>

<div id="status">Waiting for scan...</div>

<br>
<a href="admin_dashboard.php">⬅️ Back to Dashboard</a>

<script>
let scanner = new Html5Qrcode("reader");

function onScanSuccess(qrMessage) {
    document.getElementById("status").innerHTML = "Processing...";

    // Send scanned QR to PHP
    fetch("mark_attendance.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "qr=" + encodeURIComponent(qrMessage)
    })
    .then(response => response.text())
    .then(result => {
        document.getElementById("status").innerHTML = result;

        // Prevent continuous multiple scans
        scanner.stop().then(() => {
            console.log("Scanner stopped after success.");
        });
    })
    .catch(err => {
        document.getElementById("status").innerHTML = "❌ Error marking attendance!";
    });
}

// Start Scanner
scanner.start(
    { facingMode: "environment" },     // Rear camera
    { fps: 10, qrbox: 250 },           // Smooth scanning
    onScanSuccess,
    (error) => {
        console.warn("QR scan error:", error);
    }
);
</script>

</body>
</html>
