<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include 'db_connect.php';

$totalEmployees = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM employees"))['count'] ?? 0;

$deptRes = mysqli_query($conn, "SELECT department, COUNT(*) as cnt FROM employees GROUP BY department ORDER BY cnt DESC LIMIT 1");
$activeDeptRow = $deptRes && mysqli_num_rows($deptRes) ? mysqli_fetch_assoc($deptRes) : null;
$activeDepartment = $activeDeptRow ? $activeDeptRow['department'] : 'N/A';

$recentEmployees = mysqli_query($conn, "SELECT id, first_name, last_name, position, date_hired FROM employees ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Employee System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        body {
            background-color: #0b1221;
            color: white;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        header {
            background: #0f1a33;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 0 10px #0ff;
        }

        header h1 {
            color: #0ff;
            font-size: 22px;
        }

        header a {
            color: white;
            text-decoration: none;
            background: #0ff;
            padding: 8px 15px;
            border-radius: 8px;
            font-weight: 500;
            transition: 0.3s;
        }

        header a:hover {
            background: #07bebe;
            box-shadow: 0 0 8px #0ff;
        }

        main {
            flex: 1;
            padding: 40px;
        }

        .cards {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .card {
            background: #111b2e;
            padding: 20px;
            border-radius: 12px;
            flex: 1;
            min-width: 250px;
            box-shadow: 0 0 8px #0ff3;
            text-align: center;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0 15px #0ff;
        }

        .card h2 {
            color: #0ff;
            font-size: 40px;
            margin: 10px 0;
        }

        .recent {
            margin-top: 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #111b2e;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 8px #0ff3;
        }

        th, td {
            padding: 15px;
            text-align: left;
        }

        th {
            background: #0f1a33;
            color: #0ff;
        }

        tr:nth-child(even) {
            background: #0d1630;
        }

        tr:hover {
            background: #14204b;
        }

        footer {
            text-align: center;
            padding: 15px;
            background: #0f1a33;
            color: #ccc;
            font-size: 14px;
            border-top: 1px solid #0ff3;
        }

        .add-btn {
            display: inline-block;
            margin-top: 20px;
            background: #0ff;
            color: black;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.3s;
        }

        .add-btn:hover {
            background: #07bebe;
            box-shadow: 0 0 10px #0ff;
        }
    </style>
</head>
<body>

<header>
    <h1>Employee System Dashboard</h1>
    <a href="logout.php">Logout</a>
</header>

<main>
    <div class="cards">
        <div class="card">
            <h2><?php echo $totalEmployees; ?></h2>
            <p>Total Employees</p>
        </div>
        <div class="card">
            <h2><?php echo htmlspecialchars($activeDepartment); ?></h2>
            <p>Active Department</p>
        </div>
        <div class="card">
            <h2>✔</h2>
            <p>System Active</p>
        </div>
    </div>

    <div class="recent">
        <h2>Recent Employees</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Position</th>
                <th>Date Added</th>
            </tr>
            <?php while($row = mysqli_fetch_assoc($recentEmployees)): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                    <td><?php echo htmlspecialchars(trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')) ?: 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($row['position']); ?></td>
                    <td><?php echo htmlspecialchars($row['date_hired']); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
        <a class="add-btn" href="add_employee.php">+ Add Employee</a>
    </div>
</main>

<footer>
    &copy; <?php echo date("Y"); ?> Employee System | All Rights Reserved
</footer>

</body>
</html>
