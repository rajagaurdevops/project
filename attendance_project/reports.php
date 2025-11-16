<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}
include 'config.php';
?>
<h2>Attendance Report</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Student ID</th>
    <th>Name</th>
    <th>Branch</th>
    <th>Date</th>
    <th>Time</th>
    <th>Status</th>
</tr>

<?php
$result = $db->query("SELECT * FROM attendance ORDER BY id DESC");

while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    echo "
    <tr>
        <td>{$row['student_id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['branch']}</td>
        <td>{$row['session_date']}</td>
        <td>{$row['session_time']}</td>
        <td>{$row['status']}</td>
    </tr>";
}
?>
</table>

<br>
<a href="admin_dashboard.php">Back</a>
