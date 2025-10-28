<?php
session_start();
include 'db_connect.php';
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM employees WHERE id = $id");
$employee = $result ? $result->fetch_assoc() : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $fname = $conn->real_escape_string($_POST['fname'] ?? '');
  $lname = $conn->real_escape_string($_POST['lname'] ?? '');
  $email = $conn->real_escape_string($_POST['email'] ?? '');
  $position = $conn->real_escape_string($_POST['position'] ?? '');
  $department = $conn->real_escape_string($_POST['department'] ?? '');
  $date_hired = $conn->real_escape_string($_POST['date_hired'] ?? '');

  $sql = "UPDATE employees 
          SET first_name = '$fname',
              last_name = '$lname',
              email = '$email',
              position = '$position',
              department = '$department',
              date_hired = '$date_hired'
          WHERE id = $id";

  if ($conn->query($sql) === TRUE) {
    header("Location: employee_list.php");
    exit;
  } else {
    $dbErr = $conn->error;
    echo "<script>alert('Error updating employee: " . addslashes($dbErr) . "');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Employee</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #0a1a2f;
      color: #e0f7fa;
      margin: 0;
    }

    header {
      background-color: #132b46;
      padding: 18px 50px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 2px 10px rgba(0, 188, 212, 0.15);
    }

    header h1 {
      color: #00bcd4;
      font-size: 20px;
      margin: 0;
    }

    .nav a {
      color: #e0f7fa;
      text-decoration: none;
      margin-left: 20px;
      transition: 0.3s;
    }

    .nav a:hover {
      color: #00bcd4;
    }

    .form-container {
      max-width: 480px;
      margin: 70px auto;
      background-color: #132b46;
      padding: 35px 45px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0, 188, 212, 0.15);
    }

    h2 {
      text-align: center;
      color: #00bcd4;
      margin-bottom: 25px;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 18px;
    }

    label {
      font-size: 14px;
      color: #b9e6f2;
    }

    input, select {
      padding: 10px;
      border-radius: 6px;
      border: 1px solid #1f3b56;
      background-color: #0e253d;
      color: #e0f7fa;
      transition: 0.3s;
    }

    input:focus, select:focus {
      border-color: #00bcd4;
      box-shadow: 0 0 8px rgba(0, 188, 212, 0.4);
      outline: none;
    }

    button {
      background-color: #00bcd4;
      border: none;
      padding: 12px;
      border-radius: 8px;
      color: #0a1a2f;
      font-weight: 600;
      cursor: pointer;
      transition: 0.3s;
    }

    button:hover {
      background-color: #26c6da;
    }

    .back {
      text-align: center;
      margin-top: 15px;
    }

    .back a {
      color: #00bcd4;
      text-decoration: none;
      transition: 0.3s;
    }

    .back a:hover {
      color: #26c6da;
    }
  </style>
</head>
<body>

<header>
  <h1>Employee Information System</h1>
  <div class="nav">
    <a href="index.php">Dashboard</a>
    <a href="employee_list.php">Employee List</a>
    <a href="logout.php">Logout</a>
  </div>
</header>

<div class="form-container">
  <h2>Edit Employee</h2>
  <form method="POST">
    <?php
    $fname = $employee['first_name'] ?? '';
    $lname = $employee['last_name'] ?? '';
    ?>
    <div>
      <label>First Name:</label>
      <input type="text" name="fname" value="<?= $fname ?>" required>
    </div>
    <div>
      <label>Last Name:</label>
      <input type="text" name="lname" value="<?= $lname ?>" required>
    </div>
    <div>
      <label>Email:</label>
      <input type="email" name="email" value="<?= $employee['email'] ?>" required>
    </div>
    <div>
      <label>Position:</label>
      <input type="text" name="position" value="<?= $employee['position'] ?>" required>
    </div>
    <div>
      <label>Department:</label>
      <select name="department" required>
        <option value="">Select Department</option>
        <option value="IT" <?= $employee['department'] == 'IT' ? 'selected' : '' ?>>IT</option>
        <option value="HR" <?= $employee['department'] == 'HR' ? 'selected' : '' ?>>HR</option>
        <option value="Finance" <?= $employee['department'] == 'Finance' ? 'selected' : '' ?>>Finance</option>
        <option value="Marketing" <?= $employee['department'] == 'Marketing' ? 'selected' : '' ?>>Marketing</option>
      </select>
    </div>
    <div>
      <label>Date Hired:</label>
      <input type="date" name="date_hired" value="<?= $employee['date_hired'] ?>" required>
    </div>
    <button type="submit">Update Employee</button>
  </form>
  <div class="back">
    <a href="employee_list.php">← Back to Employee List</a>
  </div>
</div>

</body>
</html>
