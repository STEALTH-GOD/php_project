<?php
session_start();
include('server/connection.php');

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    // Check if passwords match
    if ($password !== $confirmPassword) {
        header('location: registration.php?error=Passwords do not match');
        exit();
    }

    // Check if password is at least 8 characters long
    if (strlen($password) < 8) {
        header('location: registration.php?error=Password must be at least 8 characters long');
        exit();
    }

    // Check if a user with the same email already exists
    $stmt = $conn->prepare("SELECT count(*) FROM users WHERE user_email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->bind_result($num_rows);
    $stmt->store_result();
    $stmt->fetch();

    if ($num_rows != 0) {
        header('location: registration.php?error=Email with this user already exists');
        exit();
    } else {
        // Hash the password using password_hash()
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert new user into the database
        $stmt1 = $conn->prepare("INSERT INTO users (user_name, user_email, user_password) VALUES (?, ?, ?)");
        $stmt1->bind_param('sss', $name, $email, $hashed_password);


        //If acc created successfully
        if ($stmt1->execute()) {
            // Set session variables
            $user_id=$stmt1->insert_id;
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_name'] = $name;
            $_SESSION['logged_in'] = true;

            // Redirect to account page
            header('location: account.php?message=You are registered successfully.');
            exit();
        } else {
            header('location: registration.php?error=Failed to register user.');
            exit();
        }
    }
}

// If user is already logged in, redirect to account page
if (isset($_SESSION['logged_in'])) {
    header('location: account.php');
    exit();
}
?>




<?php include 'includes/navbar.php'; ?>


<!-- register -->
<section class="my-5 py-5">
    <div class="container text-center mt-3 pt-5">
        <h2 class="form-weight-bold">Register</h2>
        <hr class="mx-auto">
    </div>
    <div class="mx-auto container">
        <form id="register-form" method="POST" action="registration.php">
            <p style="color: red" ><?php if(isset($_GET['error'])){echo $_GET['error']; }?>
            <p class="text-center" style="color:green"><?php if(isset($_GET['message'])){
            echo $_GET['message'];
            }?></p>
            <div class="form-group">
                <label>Name</label>
                <input type="name" class="form-control"  id="register-name" name="name" placeholder="Enter your name" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" class="form-control"  id="register-email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" class="form-control"  id="register-password" name="password" placeholder="Enter your password" required>
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" class="form-control"  id="register-confirm-password" placeholder="Confirm Password" name="confirmPassword" required>
            </div>

            <div class="form-group">
                <input type="submit" class="btn" id="register-btn" name="register" value="Register">
            </div>

            <div class="form-group">
                <a id="login-url" href="login.php" class="btn" style="color: #ff8e3c;" >Have an account? Login</a>
            </div>
        </form>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
