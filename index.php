<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Service Center</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=3.0">
</head>
<body class="login-page">
    <div class="login-card">
        <div style="font-size: 3rem; color: #2563eb; margin-bottom: 10px;">
            <i class="fa-solid fa-car-side"></i>
        </div>
        <h1>Welcome Back</h1>
        <p class="text-muted" style="margin-bottom: 20px;">Vehicle Service Management System</p>
        
        <?php
        if (isset($_POST['action'])) {
            $user = $_POST['username'];
            $pass = $_POST['password'];
            
            if ($_POST['action'] == 'Register') {
                $sql = "INSERT INTO users (username, password) VALUES ('$user', '$pass')";
                if ($conn->query($sql) === TRUE) echo "<p style='color:#10b981; font-weight:bold; margin-bottom:10px;'>Registration successful! Please Login.</p>";
                else echo "<p style='color:#ef4444; margin-bottom:10px;'>Error: " . $conn->error . "</p>";
            } elseif ($_POST['action'] == 'Login') {
                $sql = "SELECT * FROM users WHERE username='$user' AND password='$pass'";
                $result = $conn->query($sql);
                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['role'] = $row['role'];
                    $_SESSION['username'] = $row['username'];
                    
                    if ($row['role'] == 'admin') header("Location: admin.php");
                    else header("Location: dashboard.php");
                } else {
                    echo "<p style='color:#ef4444; font-weight:bold; margin-bottom:10px;'>Invalid Credentials</p>";
                }
            }
        }
        ?>

        <form method="post">
            <div class="form-group">
                <label><i class="fa-solid fa-user"></i> Username</label>
                <input type="text" name="username" required placeholder="Enter your username">
            </div>
            <div class="form-group">
                <label><i class="fa-solid fa-lock"></i> Password</label>
                <input type="password" name="password" required placeholder="Enter your password">
            </div>
            <input type="submit" name="action" value="Login" class="btn-primary">
            <input type="submit" name="action" value="Register" class="btn-primary" style="background-color: #64748b; margin-top: 10px;">
        </form>
    </div>
</body>
</html>