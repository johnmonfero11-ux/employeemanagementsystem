<?php
// ✅ Connect to database
$conn = new mysqli("localhost", "root", "", "employee_salary_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Handle Delete Request
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $conn->query("DELETE FROM salaries WHERE salary_id = $delete_id");
    echo "<script>alert('Salary record deleted successfully!'); window.location='salary.php';</script>";
    exit;
}

// ✅ Handle Update Request
if (isset($_POST['update_salary'])) {
    $salary_id = $_POST['salary_id'];
    $amount = $_POST['amount'];
    $date_issued = $_POST['date_issued'];

    $conn->query("UPDATE salaries SET amount = $amount, date_issued = '$date_issued' WHERE salary_id = $salary_id");
    echo "<script>alert('Salary record updated successfully!'); window.location='salary.php';</script>";
    exit;
}

// ✅ Fetch employees for dropdown
$employees = $conn->query("SELECT employee_id, first_name, last_name FROM employees");

// ✅ Insert salary record
if (isset($_POST['add_salary'])) {
    $employee_id = $_POST['employee_id'];
    $amount = $_POST['amount'];
    $date_issued = $_POST['date_issued'];

    $sql = "INSERT INTO salaries (employee_id, amount, date_issued) 
            VALUES ($employee_id, $amount, '$date_issued')";

    if ($conn->query($sql) === TRUE) {
        $message = "Salary recorded successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}

// ✅ Fetch salary records sorted by amount (highest to lowest)
$salary_records = $conn->query("
    SELECT s.salary_id, s.amount, s.date_issued, 
           e.first_name, e.last_name 
    FROM salaries s
    JOIN employees e ON s.employee_id = e.employee_id
    ORDER BY s.amount DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Salary Management</title>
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
            background-color: #fdca00ff;
        }
        .delete-btn {
            background-color: #cc0000;
        }
        .delete-btn:hover {
            background-color: #ff0000;
        }
        .update-btn {
            background-color: #0044cc;
        }
        .update-btn:hover {
            background-color: #0066ff;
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
        .message {
            text-align: center;
            margin-bottom: 20px;
            color: lightgreen;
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

    <h1>Salary Management</h1>

    <?php if (isset($message)): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <!-- ✅ Add Salary Form -->
    <form method="POST" action="salary.php">
        <select name="employee_id" required>
            <option value="">-- Select Employee --</option>
            <?php while ($emp = $employees->fetch_assoc()): ?>
                <option value="<?= $emp['employee_id']; ?>">
                    <?= $emp['first_name'] . ' ' . $emp['last_name']; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <input type="number" name="amount" step="0.01" placeholder="Salary Amount" required>
        <input type="date" name="date_issued" required>

        <button type="submit" name="add_salary">Add Salary</button>
    </form>

    <!-- ✅ Salary Records Table -->
    <h2 style="text-align: center;">Salary Records (Highest to Lowest)</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Employee</th>
            <th>Amount</th>
            <th>Date Issued</th>
            <th>Actions</th>
        </tr>
        <?php if ($salary_records->num_rows > 0): ?>
            <?php while ($row = $salary_records->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['salary_id']; ?></td>
                    <td><?= $row['first_name'] . ' ' . $row['last_name']; ?></td>
                    <td>₱<?= number_format($row['amount'], 2); ?></td>
                    <td><?= $row['date_issued']; ?></td>
                    <td>
                        <!-- Update Button -->
                        <button class="update-btn" 
                            onclick="openUpdateForm(<?= $row['salary_id']; ?>, <?= $row['amount']; ?>, '<?= $row['date_issued']; ?>')">
                            Update
                        </button>

                        <!-- Delete Button -->
                        <a href="salary.php?delete=<?= $row['salary_id']; ?>" 
                           onclick="return confirm('Are you sure you want to delete this salary record?');">
                            <button class="delete-btn">Delete</button>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5">No salary records found.</td></tr>
        <?php endif; ?>
    </table>

    <!-- ✅ Back Button -->
    <div style="text-align: center;">
        <button class="back-button" onclick="window.location.href='dashboard.php'">⬅ Back</button>
    </div>

    <!-- ✅ Hidden Update Form -->
    <div id="updateForm" style="display:none; position:fixed; top:0; left:0; 
        width:100%; height:100%; background:rgba(0,0,0,0.7); 
        justify-content:center; align-items:center;">
        <form method="POST" action="salary.php" 
              style="background:#1c2b4a; padding:30px; border-radius:10px; width:400px;">
            <h3 style="text-align:center;">Update Salary</h3>
            <input type="hidden" name="salary_id" id="update_salary_id">
            <input type="number" name="amount" id="update_amount" step="0.01" required>
            <input type="date" name="date_issued" id="update_date" required>
            <div style="text-align:center;">
                <button type="submit" name="update_salary">Save Changes</button>
                <button type="button" onclick="closeUpdateForm()" 
                        style="background-color:#cc0000;">Cancel</button>
            </div>
        </form>
    </div>

    <script>
        function openUpdateForm(id, amount, date) {
            document.getElementById('update_salary_id').value = id;
            document.getElementById('update_amount').value = amount;
            document.getElementById('update_date').value = date;
            document.getElementById('updateForm').style.display = 'flex';
        }

        function closeUpdateForm() {
            document.getElementById('updateForm').style.display = 'none';
        }
    </script>

</body>
</html>
