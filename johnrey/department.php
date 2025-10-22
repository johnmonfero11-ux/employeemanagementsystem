<?php
$conn = new mysqli("localhost", "root", "", "employee_salary_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Delete department if delete_id is set
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    $conn->query("DELETE FROM departments WHERE department_id = $delete_id");
    header("Location: department.php"); // Refresh the page
    exit;
}

// ✅ Insert new department
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $department_name = trim($_POST['department_name']);
    if (!empty($department_name)) {
        $conn->query("INSERT INTO departments (department_name) VALUES ('$department_name')");
    }
}

// ✅ Fetch all departments
$departments = $conn->query("SELECT * FROM departments ORDER BY department_id ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Departments</title>
    <style>
        body {
            background-color: #0d1b3d;
            color: white;
            font-family: Arial, sans-serif;
            padding: 40px;
        }
        table { background: white; color: black; width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        th { background-color: #005580; color: white; }
        .delete-button {
            background-color: #cc0000;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .delete-button:hover {
            background-color: #ff0000;
        }
        .back-button {
            background-color: #777;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
        }
        .back-button:hover {
            background-color: #888;
        }
    </style>
</head>
<body>

<h2>List of Departments</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Department</th>
        <th>Action</th>
    </tr>
    <?php while ($row = $departments->fetch_assoc()): ?>
    <tr>
        <td><?= $row['department_id'] ?></td>
        <td><?= htmlspecialchars($row['department_name']) ?></td>
        <td>
            <a href="department.php?delete_id=<?= $row['department_id'] ?>" onclick="return confirm('Delete this department?')">
                <button class="delete-button">Delete</button>
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<!-- ✅ Back Button -->
<button class="back-button" onclick="window.location.href='index.php'">⬅ Back</button>

</body>
</html>
