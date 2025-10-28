<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }

include 'db_connect.php';

$id = $_GET['id'];

if ($conn->query("DELETE FROM employees WHERE id=$id")) {
  echo "<script>alert('Employee deleted'); window.location='employees.php';</script>";
} else {
  echo "Error deleting record: " . $conn->error;
}
?>
