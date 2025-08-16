<?php
session_start();
include('server/connection.php');

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
  header('location: account.php');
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
        // Prepare SQL statement to fetch user data
        $stmt = $conn->prepare("SELECT user_id, user_name, user_email, user_password FROM users WHERE user_email = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param('s', $email);
            $stmt->execute();
            $stmt->store_result();

            // Check if a user with the given email exists
            if ($stmt->num_rows == 1) {
                $stmt->bind_result($user_id, $user_name, $user_email, $hashed_password);
                $stmt->fetch();

                // Verify the password
                if (password_verify($password, $hashed_password)) {
                    // Password is correct, set session variables
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['user_name'] = $user_name;
                    $_SESSION['user_email'] = $user_email;
                    $_SESSION['logged_in'] = true;

                    // Redirect to account page
                    header('Location: account.php?message=Logged in successfully.');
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

<?php include 'includes/navbar.php'; ?>

<!-- Login Section -->
<section class="my-5 py-5">
    <div class="container text-center mt-3 pt-5">
        <h2 class="font-weight-bold">Login</h2>
        <hr class="mx-auto">
    </div>
    <div class="mx-auto container">
        <form id="login-form" method="POST" action="login.php">
            <?php if (!empty($error_message)): ?>
                <p style="color:red" class="text-center"><?php echo $error_message; ?></p>
            <?php endif; ?>
            <p class="text-center" style="color:green"><?php if(isset($_GET['message'])){
                echo $_GET['message'];
              }?></p>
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
            <div class="form-group">
                <a id="register-url" href="registration.php" class="btn">Don't Have an Account? Register</a>
            </div>
        </form>
    </div>
</section>

<!-- Footer -->
<?php include 'includes/footer.php'; ?>