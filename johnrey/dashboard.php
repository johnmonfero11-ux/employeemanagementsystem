<?php
// ✅ Database connection
$conn = new mysqli("localhost", "root", "", "employee_salary_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ✅ Count records
$employee_count = $conn->query("SELECT COUNT(*) AS total FROM employees")->fetch_assoc()['total'];
$department_count = $conn->query("SELECT COUNT(*) AS total FROM departments")->fetch_assoc()['total'];
$position_count = $conn->query("SELECT COUNT(*) AS total FROM positions")->fetch_assoc()['total'];
$salary_count = $conn->query("SELECT COUNT(*) AS total FROM salaries")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Employee Salary Management</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #0d1b3d;
            color: white;
        }

        header {
            background-color: #1c2b4a;
            padding: 20px;
            text-align: center;
        }

        header h1 {
            margin: 0;
        }

        nav {
            background-color: #111;
            padding: 15px;
            display: flex;
            justify-content: center;
        }

        nav a {
            color: white;
            margin: 0 15px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        nav a:hover {
            color: #ffcc00;
        }

        main {
            padding: 40px 20px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 30px;
        }

        .card {
            background-color: #1c2b4a;
            padding: 30px;
            border-radius: 10px;
            width: 220px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.4);
            transition: transform 0.2s ease;
        }

        .card:hover {
            transform: scale(1.05);
        }

        .card h2 {
            font-size: 40px;
            margin: 10px 0;
            color: #ffcc00;
        }

        .card p {
            margin: 0;
            font-size: 16px;
            color: #ccc;
        }

        footer {
            text-align: center;
            padding: 20px;
            background-color: #1c2b4a;
            font-size: 14px;
            color: #aaa;
        }

        @media screen and (max-width: 600px) {
            .card {
                width: 100%;
            }

            nav {
                flex-direction: column;
                align-items: center;
            }

            nav a {
                margin: 10px 0;
            }
        }
    </style>
</head>
<body>

<header>
    <h1>Dashboard</h1>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="employees.php">Employees</a>
    <a href="department.php">Departments</a>
    <a href="position.php">Positions</a>
    <a href="salary.php">Salaries</a>
</nav>

<main>
    <div class="card">
        <p>Total Employees</p>
        <h2><?= $employee_count ?></h2>
    </div>

    <div class="card">
        <p>Total Departments</p>
        <h2><?= $department_count ?></h2>
    </div>

    <div class="card">
        <p>Total Positions</p>
        <h2><?= $position_count ?></h2>
    </div>

    <div class="card">
        <p>Salary Records</p>
        <h2><?= $salary_count ?></h2>
    </div>
</main>

<footer>
    &copy; 2025 Employee Salary Management System
</footer>

</body>
</html>
