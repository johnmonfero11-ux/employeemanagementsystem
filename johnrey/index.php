<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Salary Management System</title>
    <style>
        body {
            background-color: #0d1b3d;
            color: white;
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #1c2b4a;
            padding: 20px;
            text-align: center;
        }

        header h1 {
            margin: 0;
            font-size: 2.2em;
        }

        nav {
            background-color: #111;
            display: flex;
            justify-content: center;
            padding: 10px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 0 20px;
            font-size: 1.1em;
            transition: 0.3s;
        }

        nav a:hover {
            color: #ffcc00;
        }

        main {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
            min-height: 60vh;
        }

        .card {
            background-color: #1c2b4a;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            text-align: center;
            max-width: 600px;
            width: 100%;
        }

        .card h2 {
            color: #ffcc00;
            margin-bottom: 20px;
        }

        .card p {
            color: #ddd;
            font-size: 1.1em;
            line-height: 1.6;
        }

        footer {
            background-color: #1c2b4a;
            color: #ccc;
            text-align: center;
            padding: 15px;
            font-size: 14px;
        }

        @media (max-width: 600px) {
            nav {
                flex-direction: column;
            }

            nav a {
                margin: 10px 0;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <header>
        <h1>Employee Salary Management System</h1>
    </header>

    <nav>
        <a href="employees.php">Employees</a>
        <a href="department.php">Departments</a>
        <a href="position.php">Positions</a>
        <a href="salary.php">Salaries</a>
    </nav>

    <main>
        <div class="card">
            <h2>Welcome!</h2>
            <p>
                This system helps you manage employee records, assign departments and positions, and track salary history. 
                Use the navigation links above to begin managing your data.
            </p>
        </div>
    </main>

    <footer>
        &copy; 2025 Employee Salary Management System | Powered by PHP & MySQL
    </footer>

</body>
</html>
