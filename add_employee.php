<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include 'db_connect.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee | Employee Information System</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background-color: #0b1b2b;
            margin: 0;
            padding: 0;
            color: #fff;
        }

        header {
            background-color: #102a43;
            color: #00aaff;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            margin: 0;
            font-size: 20px;
        }

        nav a {
            color: #ffffffcc;
            text-decoration: none;
            margin-left: 20px;
            transition: color 0.3s ease;
        }

        nav a:hover {
            color: #00aaff;
        }

        .form-container {
            width: 420px;
            margin: 80px auto;
            background-color: #12263a;
            padding: 40px 50px;
            border-radius: 15px;
            box-shadow: 0 0 30px rgba(0, 170, 255, 0.2);
            text-align: left;
        }

        .form-container h2 {
            text-align: center;
            color: #00aaff;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 18px;
            border: 1px solid #0d3b66;
            border-radius: 6px;
            background-color: #0b1b2b;
            color: #fff;
            outline: none;
            transition: border-color 0.3s;
        }

        input:focus, select:focus {
            border-color: #00aaff;
            box-shadow: 0 0 8px #00aaff66;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #00aaff;
            color: #0b1b2b;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s, box-shadow 0.3s;
        }

        button:hover {
            background-color: #0090dd;
            box-shadow: 0 0 15px #00aaff88;
        }

        .back-link {
            text-align: center;
            margin-top: 15px;
        }

        .back-link a {
            color: #00aaff;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<header>
    <h2>Employee Information System</h2>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="employee_list.php">Employee</a>
    </nav>
</header>

<div class="form-container">
    <h2>Add Employee</h2>
    <form action="save_employee.php" method="POST">
        <label for="first_name">First Name:</label>
        <input type="text" id="first_name" name="first_name" required>

        <label for="last_name">Last Name:</label>
        <input type="text" id="last_name" name="last_name" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="position">Position:</label>
        <input type="text" id="position" name="position" required>

        <label for="department">Department:</label>
        <select id="department" name="department" required>
            <option value="">Select Department</option>
            <option value="IT">IT</option>
            <option value="HR">HR</option>
            <option value="Finance">Finance</option>
            <option value="Marketing">Marketing</option>
        </select>

        <label for="date_hired">Date Hired:</label>
        <input type="date" id="date_hired" name="date_hired" required>

        <button type="submit">Save Employee</button>
    </form>

    <div class="back-link">
        <a href="employee_list.php">← Back to Employee List</a>
    </div>
</div>

</body>
</html>
