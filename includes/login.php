<?php
session_start();
include '../includes/db.php';

$error = "";

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);

        // mfano wa kawaida
        if($password == $row['password']){

            $_SESSION['username'] = $row['username'];
            header("Location: ../includes/dashboard.php");
            exit();

        }else{
            $error = "Incorrect Password!";
        }

    }else{
        $error = "User Not Found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Student Management System</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../css/login.css">

    <!-- Font Awesome -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="container">

    <div class="left-side">
        <div class="overlay"></div>

        <div class="content">
            <h1>Student Management System</h1>
            <p>
                Modern Dashboard For Managing Students,
                Courses, Profiles and Reports Efficiently.
            </p>
        </div>
    </div>

    <div class="right-side">

        <form method="POST" class="login-form">

            <h2>Welcome Back 👋</h2>
            <p class="subtitle">Login to continue</p>

            <?php if($error != ""){ ?>
                <div class="error">
                    <?php echo $error; ?>
                </div>
            <?php } ?>

            <div class="input-box">
                <i class="fa-solid fa-user"></i>
                <input type="text" name="username"
                placeholder="Enter Username" required>
            </div>

            <div class="input-box">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password"
                placeholder="Enter Password" required>
            </div>

            <div class="options">
                <label>
                    <input type="checkbox">
                    Remember Me
                </label>

                <a href="#">Forgot Password?</a>
            </div>

            <button type="submit" name="login" class="login-btn">
                <i class="fa-solid fa-right-to-bracket"></i>
                Login
            </button>

        </form>

    </div>

</div>

</body>
</html>