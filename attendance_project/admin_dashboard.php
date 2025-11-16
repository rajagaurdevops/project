<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}
include 'config.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f9f9f9;
            color: #333;
            margin: 0;
            padding: 0;
        }

        header {
            background: #0078D7;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            margin: 0;
        }

        header nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-weight: bold;
        }

        header nav a:hover {
            text-decoration: underline;
        }

        main {
            padding: 30px;
        }

        section {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            padding: 25px;
            margin-bottom: 30px;
        }

        h3 {
            margin-top: 0;
            border-bottom: 2px solid #0078D7;
            display: inline-block;
            padding-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px 12px;
            text-align: left;
        }

        th {
            background: #0078D7;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        img {
            width: 100px;
            height: 100px;
        }

        form {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px 20px;
        }

        form label {
            font-weight: bold;
        }

        form input[type="text"],
        form input[type="email"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        form .gender-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        button {
            background: #0078D7;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #005fa3;
        }

        .center {
            text-align: center;
        }
    </style>
</head>
<body>
    <header>
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['admin']); ?>!</h2>
        <nav>
            <a href="generate_qr.php">Generate QR Codes</a>
            <a href="scanner.php">Start Scanning</a>
            <a href="reports.php">View Reports</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main>
        <!-- Student QR Table -->
        <section>
            <h3>Student QR Codes</h3>
            <table>
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>QR Code</th>
                </tr>
                <?php
                $result = $db->query("SELECT * FROM students ORDER BY id DESC");
                while ($row = $result->fetchArray(SQLITE3_ASSOC)) {
                    $student_id = htmlspecialchars($row['student_id']);
                    $name = htmlspecialchars($row['name']);
                    $qr_path = "qrcodes/{$student_id}.png";
                    if (!file_exists($qr_path)) $qr_path = "https://via.placeholder.com/100?text=No+QR";
                    echo "<tr>
                            <td>{$student_id}</td>
                            <td>{$name}</td>
                            <td><img src='{$qr_path}' alt='QR for {$name}'></td>
                          </tr>";
                }
                ?>
            </table>
        </section>

        <!-- Add Student Form -->
        <section>
            <h3>Add New Student</h3>
            <form action="add_student.php" method="POST">
                <div>
                    <label>Roll No:</label><br>
                    <input type="text" name="roll_no" required>
                </div>

                <div>
                    <label>Student Name:</label><br>
                    <input type="text" name="name" required>
                </div>

                <div>
                    <label>Father's Name:</label><br>
                    <input type="text" name="father_name" required>
                </div>

                <div>
                    <label>Branch:</label><br>
                    <input type="text" name="branch" required>
                </div>

                <div>
                    <label>Contact Number:</label><br>
                    <input type="text" name="contact_number" required>
                </div>

                <div>
                    <label>Email ID:</label><br>
                    <input type="email" name="email" required>
                </div>

                <div class="gender-group">
                    <label>Gender:</label>
                    <input type="radio" name="gender" value="Male" required> Male
                    <input type="radio" name="gender" value="Female"> Female
                    <input type="radio" name="gender" value="Other"> Other
                </div>

                <div class="center">
                    <button type="submit">Add Student</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
