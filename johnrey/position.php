<?php
// ✅ Connect to MySQL
$conn = new mysqli("localhost", "root", "", "employee_salary_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Insert new position
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $position_name = trim($_POST['position_name']);

    if (!empty($position_name)) {
        $sql = "INSERT INTO positions (position_name) VALUES ('$position_name')";
        if ($conn->query($sql) === TRUE) {
            $message = "Position added successfully!";
        } else {
            $message = "Error: " . $conn->error;
        }
    } else {
        $message = "Position name cannot be empty.";
    }
}

// ✅ Fetch all positions
$positions = $conn->query("SELECT * FROM positions ORDER BY position_id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Positions</title>
    <style>
        body {
            background-color: #0d1b3d;
            color: white;
            font-family: Arial, sans-serif;
            padding: 40px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        form {
            background-color: #1c2b4a;
            padding: 20px;
            border-radius: 10px;
            max-width: 500px;
            margin: 0 auto 40px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            margin-bottom: 15px;
            border: none;
            border-radius: 5px;
        }

        button {
            background-color: #005580;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0077b6;
        }

        .message {
            text-align: center;
            margin-bottom: 20px;
            color: lightgreen;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            color: black;
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ccc;
            text-align: center;
        }

        th {
            background-color: #005580;
            color: white;
        }

        tr:hover {
            background-color: #f4f4f4;
        }

        /* ✅ Back Button Style */
        .back-button {
            display: inline-block;
            margin-top: 30px;
            background-color: #777;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }

        .back-button:hover {
            background-color: #888;
        }
    </style>
</head>
<body>

    <h1>Manage Job Positions</h1>

    <?php if (isset($message)): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <!-- ✅ Add Position Form -->
    <form method="POST" action="position.php">
        <input type="text" name="position_name" placeholder="Enter position name" required>
        <button type="submit">Add Position</button>
    </form>

    <!-- ✅ Position List -->
    <h2 style="text-align: center;">All Positions</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Position Name</th>
        </tr>
        <?php if ($positions->num_rows > 0): ?>
            <?php while ($row = $positions->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['position_id']; ?></td>
                    <td><?= htmlspecialchars($row['position_name']); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="2">No positions found.</td></tr>
        <?php endif; ?>
    </table>

    <!-- ✅ Back Button -->
    <div style="text-align: center;">
        <button class="back-button" onclick="window.location.href='dashboard.php'">⬅ Back</button>
    </div>

</body>
</html>
