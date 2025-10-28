<?php
session_start();
include('db_connect.php');

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT * FROM employees ORDER BY id ASC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee List | Employee Information System</title>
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

        .container {
            width: 90%;
            margin: 50px auto;
        }

        h2 {
            color: #00aaff;
            margin-bottom: 20px;
        }

        .add-btn {
            display: inline-block;
            background-color: #00aaff;
            color: #0b1b2b;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 20px;
            transition: background-color 0.3s;
        }

        .add-btn:hover {
            background-color: #0090dd;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #12263a;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
        }

        th {
            background-color: #0d1f33;
            color: #00aaff;
        }

        tr:nth-child(even) {
            background-color: #0f2236;
        }

        tr:hover {
            background-color: #15304a;
        }

        .edit-btn, .delete-btn {
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
        }

        .edit-btn {
            background-color: #00aaff;
            color: #0b1b2b;
        }

        .edit-btn:hover {
            background-color: #0090dd;
        }

        .delete-btn {
            background-color: #e63946;
            color: white;
        }

        .delete-btn:hover {
            background-color: #c92a3d;
        }
    </style>
</head>
<body>

<header>
    <h2>Employee Information System</h2>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="employee_list.php">Manage Employees</a>
        <a href="add_employee.php">Add Employee</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">
    <h2>Employee List</h2>
    <a href="add_employee.php" class="add-btn">+ Add Employee</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Position</th>
                <th>Department</th>
                <th>Date Hired</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>{$row['id']}</td>";
                    echo "<td>" . htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['position']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['department']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['date_hired']) . "</td>";
                    echo "<td>
                        <a href='edit_employee.php?id={$row['id']}' class='edit-btn'>Edit</a>
                        <a href='delete_employee.php?id={$row['id']}' class='delete-btn' onclick=\"return confirm('Are you sure you want to delete this employee?');\">Delete</a>
                    </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7' style='text-align:center;'>No employees found</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
