<?php
session_start();
//login
$lerrors=[
    'login' => $_SESSION['login_error'] ?? ''
];
$activeForm = $_SESSION['active_form'] ?? 'login';

function showError($error) {
    return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}

function isActiveForm($formName, $activeForm) {
    return $formName === $activeForm ? 'active' : '';
}
unset($_SESSION['register_error']);
unset($_SESSION['active_form']);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boston admin </title>
    <link rel="stylesheet" href="style.css">
    <!-- for my icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- Header -->
<header class="header">
    <div class="logo"><i class="fa fa-graduation-cap" aria-hidden="true"></i>Boston  Hackerthon</div>
    <nav class="navbar" id="navbar">
        <ul>
        <li><a href="#home" id="home" >Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#projects" id="register"  >Register</a></li>
        <li><a href="admin.php" class="active" id="admin">Admin</a></li>
        </ul>
    </nav>
    <div class="menu-toggle" id="menu-toggle">
        <i class="fas fa-bars"></i>
    </div>
</header>



    <!-- Login Section -->
    <section id="projects" class="section project-section">
    <h1>Login</h1>
    <p style='color: yellow;'>Page only for Admin</p>
    <div class="projects-container">
    <div class="blur "> 
    <div class="Register">
        <img src="img/949645226946855.68383fe14088d.gif" alt="" srcset="">
        </div>
        <div class="Register <?= isActiveForm('login', $activeForm); ?>">
        <form  action="login_register.php" method="post">

        <?= showError($lerrors['login']); //need to change ?>
        
        <input type="email" name="email"  placeholder="Email" required>
        <div class="password-wrapper">
        <input type="password" name="password" placeholder="Password" id="myInput" required>
        <img src="img/eye_closed.svg"   id="togglePassword">
        </div>
        <button id="register"  type="submit" name="login">Login</button>
        <p>Don't have an Account?<a   style='color: yellow; text-decoration: none; '  href="admin_register.php"> Register</a></p>
        </form>   
    </div>
    </div>
    </div>
    </section>

<script src="main.js"></script> 
</body>
</html>