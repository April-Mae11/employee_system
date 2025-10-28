<?php
session_start();
include 'db_connect.php';

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = md5(trim($_POST['password']));

    $query = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['admin'] = $row['username']; 
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login | Employee System</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: #e2e8f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-box {
            background: rgba(30, 41, 59, 0.9);
            padding: 40px 35px;
            border-radius: 16px;
            box-shadow: 0 0 20px rgba(56, 189, 248, 0.2);
            width: 350px;
            text-align: center;
            border: 1px solid #334155;
        }

        .login-box h2 {
            margin-bottom: 25px;
            color: #38bdf8;
            font-size: 26px;
            letter-spacing: 1px;
        }

        .login-box input {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
            background: #334155;
            color: #e2e8f0;
            font-size: 15px;
            transition: 0.3s;
        }

        .login-box input:focus {
            outline: none;
            box-shadow: 0 0 8px #38bdf8;
        }

        .login-box button {
            width: 95%;
            background: #38bdf8;
            color: #0f172a;
            padding: 12px;
            border: none;
            border-radius: 8px;
            margin-top: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-box button:hover {
            background: #0ea5e9;
            box-shadow: 0 0 10px #38bdf8;
        }

        .footer {
            margin-top: 15px;
            font-size: 13px;
            color: #94a3b8;
        }

        .error {
            color: #ff6b6b;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Admin Login</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
            <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>
        </form>
        <div class="footer">© <?php echo date('Y'); ?> Employee System by April</div>
    </div>
</body>
</html>
