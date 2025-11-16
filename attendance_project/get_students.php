<?php
include 'config.php';
$result = $db->query("SELECT * FROM students");
$students = [];
while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
    $students[] = $row;
}
echo json_encode($students);
?>