<?php

session_start();
include('../server/connection.php');

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
  header('location: index.php');
  exit();
}

// Initialize error message
$error_message = '';

// Check if the login form is submitted
if (isset($_POST['login_btn'])) {
    // Sanitize and validate input
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password']; // Raw password from the form

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Invalid email format.";
    } else {
        // Prepare SQL statement to fetch admin data
        $stmt = $conn->prepare("SELECT admin_id, admin_name, admin_email, admin_password FROM admins WHERE admin_email = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $stmt->store_result();

            // Check if a admin with the given email exists
            if ($stmt->num_rows == 1) {
                $stmt->bind_result($admin_id, $admin_name, $admin_email, $hashed_password);
                $stmt->fetch();

                // Verify the password
                if (password_verify($password, $hashed_password)) {
                    // Password is correct, set session variables
                    $_SESSION['admin_id'] = $admin_id;
                    $_SESSION['admin_name'] = $admin_name;
                    $_SESSION['admin_email'] = $admin_email;
                    $_SESSION['admin_logged_in'] = true;

                    // Redirect to index page
                    header('Location: index.php?message=Logged in successfully.');
                    exit();
                } else {
                    $error_message = "Incorrect password.";
                }
            } else {
                $error_message = "No account found with this email.";
            }
            $stmt->close();
        } else {
            $error_message = "Database error. Please try again later.";
        }
    }
}


?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>

    <div class="mx-auto container mt-5" >
        <form id="login-form" method="POST" action="login.php">
            <?php if (!empty($error_message)): ?>
                <p style="color:red" class="text-center"><?php echo $error_message; ?></p>
            <?php endif; ?>
            <p class="text-center" style="color:green"><?php if(isset($_GET['message'])){
                echo $_GET['message'];
              }?></p>
            <h2 class="font-weight-bold">Admin Login</h2>
            <div class="form-group">
                <label>Email</label>
                <input type="email" class="form-control" id="login-email" name="email" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" class="form-control" id="login-password" name="password" placeholder="Enter your password" required>
            </div>
            <div class="form-group">
                <input type="submit" class="btn" id="login-btn" name="login_btn" value="Login">
            </div>
         
    </div>
</body>
</html>