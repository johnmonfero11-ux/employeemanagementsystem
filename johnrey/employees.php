<?php
// ✅ Connect to DB
$conn = new mysqli("localhost", "root", "", "employee_salary_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Delete Employee
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $delete_sql = "DELETE FROM employees WHERE employee_id = $delete_id";

    if ($conn->query($delete_sql) === TRUE) {
        echo "<script>alert('Employee deleted successfully!'); window.location.href='employees.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error deleting employee: " . $conn->error . "');</script>";
    }
}

// ✅ Fetch departments & positions for dropdown
$departments = $conn->query("SELECT * FROM departments");
$positions = $conn->query("SELECT * FROM positions");

// ✅ Insert new employee
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $dept = $_POST['department_id'];
    $pos = $_POST['position_id'];
    $hire_date = $_POST['hire_date'];

    $sql = "INSERT INTO employees (first_name, last_name, department_id, position_id, hire_date)
            VALUES ('$first', '$last', $dept, $pos, '$hire_date')";

    if ($conn->query($sql) === TRUE) {
        $message = "Employee added successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}

// ✅ Fetch all employees
$employees = $conn->query("
    SELECT e.*, d.department_name, p.position_name 
    FROM employees e
    LEFT JOIN departments d ON e.department_id = d.department_id
    LEFT JOIN positions p ON e.position_id = p.position_id
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employees</title>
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
            max-width: 600px;
            margin: 0 auto 40px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            margin-bottom: 15px;
            border: none;
            border-radius: 5px;
        }

        button {
            background-color: #d3a900ff;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background-color: #ffcc00;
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
            background-color: #d3a900ff;
            color: white;
        }

        tr:hover {
            background-color: #f4f4f4;
        }

        .delete-btn {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }

        .delete-btn:hover {
            background-color: #c0392b;
        }

        /* ✅ Back Button Styling */
        .back-btn {
            display: inline-block;
            background-color: #555;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-bottom: 20px;
            text-decoration: none;
        }

        .back-btn:hover {
            background-color: #777;
        }
    </style>
</head>
<body>

    <!-- ✅ Back Button -->
    <button class="back-btn" onclick="goBack()">⬅ Back</button>

    <script>
        function goBack() {
            // Go to previous page in history
            window.history.back();
            // Or redirect to a specific page:
            // window.location.href = 'index.php';
        }
    </script>

    <h1>Employee Management</h1>

    <?php if (isset($message)): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <!-- ✅ Add Employee Form -->
    <form method="POST" action="employees.php">
        <input type="text" name="first_name" placeholder="First Name" required>
        <input type="text" name="last_name" placeholder="Last Name" required>

        <select name="department_id" required>
            <option value="">-- Select Department --</option>
            <?php
            $departments->data_seek(0);
            while ($row = $departments->fetch_assoc()):
            ?>
                <option value="<?= $row['department_id']; ?>"><?= $row['department_name']; ?></option>
            <?php endwhile; ?>
        </select>

        <select name="position_id" required>
            <option value="">-- Select Position --</option>
            <?php
            $positions->data_seek(0);
            while ($row = $positions->fetch_assoc()):
            ?>
                <option value="<?= $row['position_id']; ?>"><?= $row['position_name']; ?></option>
            <?php endwhile; ?>
        </select>

        <input type="date" name="hire_date" required>

        <button type="submit">Add Employee</button>
    </form>

    <!-- ✅ Employee Table -->
    <h2 style="text-align: center;">Employee List</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Department</th>
            <th>Position</th>
            <th>Hire Date</th>
            <th>Action</th>
        </tr>
        <?php if ($employees->num_rows > 0): ?>
            <?php while ($emp = $employees->fetch_assoc()): ?>
                <tr>
                    <td><?= $emp['employee_id']; ?></td>
                    <td><?= $emp['first_name'] . ' ' . $emp['last_name']; ?></td>
                    <td><?= $emp['department_name']; ?></td>
                    <td><?= $emp['position_name']; ?></td>
                    <td><?= $emp['hire_date']; ?></td>
                    <td>
                        <a href="employees.php?delete_id=<?= $emp['employee_id']; ?>" 
                           class="delete-btn"
                           onclick="return confirm('Are you sure you want to delete this employee?');">
                           Delete
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6">No employees found.</td></tr>
        <?php endif; ?>
    </table>

</body>
</html>
