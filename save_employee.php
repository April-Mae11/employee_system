<?php
include 'db_connect.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $position = trim($_POST['position'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $date_hired = trim($_POST['date_hired'] ?? '');
    if (
        empty($first_name) || empty($last_name) ||
        empty($email) || empty($position) ||
        empty($department) || empty($date_hired)
    ) {
        echo "<script>alert('All fields are required.'); window.history.back();</script>";
        exit;
    }

    $sql = "INSERT INTO employees (first_name, last_name, email, position, department, date_hired)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("ssssss", $first_name, $last_name, $email, $position, $department, $date_hired);
        if ($stmt->execute()) {
            echo "<script>alert('Employee added successfully!'); window.location='employee_list.php';</script>";
        } else {
            echo "<script>alert('Error saving employee: " . $stmt->error . "'); window.history.back();</script>";
        }
        $stmt->close();
    } else {
        echo "<script>alert('Database error: Unable to prepare statement.'); window.history.back();</script>";
    }

    $conn->close();
} else {
    echo "<script>alert('Invalid request.'); window.history.back();</script>";
}
?>
