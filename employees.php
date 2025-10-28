<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include 'db_connect.php';

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $deleteQuery = "DELETE FROM employees WHERE id = $id";
    if (mysqli_query($conn, $deleteQuery)) {
        $message = "Employee deleted successfully.";
    } else {
        $message = "Error deleting employee: " . mysqli_error($conn);
    }
}

$query = "SELECT id, first_name, last_name, position, department, date_hired FROM employees ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Employees</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-color: #0b1727;
            color: #fff;
            font-family: "Segoe UI", Arial, sans-serif;
            margin: 0;
        }
        .navbar {
            background-color: #0f243a;
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h2 {
            margin: 0;
            color: #fff;
        }
        .navbar a {
            color: #00d1ff;
            margin-left: 20px;
            text-decoration: none;
        }
        .navbar a:hover {
            color: #00ffff;
        }
        .container {
            padding: 40px 60px;
        }
        .message {
            text-align: center;
            background-color: #00bcd4;
            color: #000;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #142d47;
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 15px;
            text-align: center;
        }
        th {
            background-color: #00bcd4;
            color: #000;
        }
        tr:nth-child(even) {
            background-color: #1a3555;
        }
        tr:hover {
            background-color: #224e75;
        }
        .actions a {
            padding: 5px 10px;
            border-radius: 5px;
            color: #fff;
            text-decoration: none;
        }
        .edit {
            background-color: #2196f3;
        }
        .delete {
            background-color: #f44336;
        }
        .add-btn {
            display: inline-block;
            margin-bottom: 20px;
            background-color: #00bcd4;
            color: #000;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
        }
        .add-btn:hover {
            background-color: #00ffff;
        }
        .no-data {
            text-align: center;
            padding: 20px;
            color: #ccc;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h2>Employee Information System</h2>
        <div>
            <a href="index.php">Dashboard</a>
            <a href="add_employee.php">Add Employee</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
    <h2 style="text-align: center;">Manage Employees</h2>

    <?php if (isset($message)) echo "<div class='message'>$message</div>"; ?>

    <a href="add_employee.php" class="add-btn" style="display:block; margin: 0 auto; width: max-content;">+ Add New Employee</a>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Position</th>
                <th>Department</th>
                <th>Date Hired</th>
                <th>Actions</th>
            </tr>

            <?php
            if (!$result) {
                echo "<tr><td colspan='6' class='no-data'>Database Error: " . mysqli_error($conn) . "</td></tr>";
            } elseif (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $id = isset($row['id']) ? $row['id'] : "N/A";
                    $first = isset($row['first_name']) ? $row['first_name'] : '';
                    $last = isset($row['last_name']) ? $row['last_name'] : '';
                    $fullName = trim($first . ' ' . $last);
                    $name = $fullName !== '' ? htmlspecialchars($fullName) : "N/A";
                    $position = isset($row['position']) ? htmlspecialchars($row['position']) : "N/A";
                    $department = isset($row['department']) ? htmlspecialchars($row['department']) : "N/A";
                    $dateHired = isset($row['date_hired']) ? htmlspecialchars($row['date_hired']) : "N/A";

                    echo "<tr>
                        <td>$id</td>
                        <td>$name</td>
                        <td>$position</td>
                        <td>$department</td>
                        <td>$dateHired</td>
                        <td class='actions'>
                            <a href='edit_employee.php?id=$id' class='edit'>Edit</a>
                            <a href='employees.php?delete=$id' class='delete' onclick='return confirm(\"Are you sure you want to delete this employee?\")'>Delete</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='6' class='no-data'>No employees found.</td></tr>";
            }
            ?>
        </table>
    </div>

</body>
</html>
