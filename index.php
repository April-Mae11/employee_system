<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

$totalEmployeesQuery = "SELECT COUNT(*) AS total FROM employees";
$totalEmployeesResult = mysqli_query($conn, $totalEmployeesQuery);
$totalEmployees = ($totalEmployeesResult && mysqli_num_rows($totalEmployeesResult) > 0)
    ? mysqli_fetch_assoc($totalEmployeesResult)['total']
    : 0;

$totalDepartmentsQuery = "SELECT COUNT(DISTINCT department) AS total FROM employees";
$totalDepartmentsResult = mysqli_query($conn, $totalDepartmentsQuery);
$totalDepartments = ($totalDepartmentsResult && mysqli_num_rows($totalDepartmentsResult) > 0)
    ? mysqli_fetch_assoc($totalDepartmentsResult)['total']
    : 0;

$recentQuery = "SELECT id, first_name, last_name, position, date_hired FROM employees ORDER BY date_hired DESC LIMIT 5";
$recentResult = mysqli_query($conn, $recentQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Information System</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-color: #081828;
            color: #fff;
            font-family: Arial, sans-serif;
        }

        header {
            background-color: #0d2035;
            padding: 20px;
        }

        header h2 {
            color: #00c8ff;
            margin: 0;
        }

        nav {
            float: right;
        }

        nav a {
            color: #00c8ff;
            margin-left: 20px;
            text-decoration: none;
        }

        .dashboard-container {
            width: 80%;
            margin: 50px auto;
        }

        .cards {
            display: flex;
            justify-content: space-around;
            margin-bottom: 40px;
        }

        .card {
            background-color: #0d2035;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            width: 40%;
        }

        .card h3 {
            margin-bottom: 10px;
        }

        .card h1 {
            color: #00e0ff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #0d2035;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 15px;
            text-align: left;
        }

        th {
            background-color: #00bcd4;
        }

        tr:nth-child(even) {
            background-color: #102840;
        }

        tr:hover {
            background-color: #153655;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            color: #aaa;
        }
    </style>
</head>
<body>

<header>
    <h2>Employee Information System</h2>
    <nav>
        <a href="employees.php">Manage Employees</a>
        <a href="add_employee.php">Add Employee</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="dashboard-container">
    <h2>Welcome, <strong><?php echo $_SESSION['admin']; ?></strong></h2>
    <p>This is your admin dashboard. Use the navigation above to manage employees or add new ones.</p>

    <div class="cards">
        <div class="card">
            <h3>Total Employees</h3>
            <h1><?php echo $totalEmployees; ?></h1>
        </div>
        <div class="card">
            <h3>Departments</h3>
            <h1><?php echo $totalDepartments; ?></h1>
        </div>
    </div>

    <h3>Recently Hired Employees</h3>
    <table>
        <tr>
            <th>Name</th>
            <th>Position</th>
            <th>Date Hired</th>
        </tr>

        <?php if ($recentResult && mysqli_num_rows($recentResult) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($recentResult)): ?>
                <?php $fullName = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')); ?>
                <tr>
                    <td><?php echo htmlspecialchars($fullName !== '' ? $fullName : 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($row['position']); ?></td>
                    <td><?php echo htmlspecialchars($row['date_hired']); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="3" class="no-data">No employees found.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
