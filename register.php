<?php
session_start();

$errors = [
    'register' => $_SESSION['register_error'] ?? ''
];
$activeForm = $_SESSION['active_form'] ?? 'register';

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
    <title>Boston r </title>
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
        <li><a href="#projects" class="active">Register</a></li>
        <li><a href="admin.php" id="admin">Admin</a></li>
        </ul>
    </nav>
    <div class="menu-toggle" id="menu-toggle">
        <i class="fas fa-bars"></i>
    </div>
</header>

   <!-- Projects Section -->
  <section id="projects" class="section project-section">
    <h1>Register</h1>
    <p>Register for the Hackerthon</p>
    <div class="projects-container">
       <div class="blur "> 
      <div class="Register">
        <img src="img/949645226946855.68383fe14088d.gif" alt="" srcset="">
      </div>

      <div class="Register <?= isActiveForm('register', $activeForm); ?>">
        <form  action="login_register.php" method="post">
          <?= showError($errors['register']); ?>
            <input type="text" name="name" placeholder="Name" required>
            <input type="text" name="surname"  placeholder="Surname" required>
            <input type="email" name="email"  placeholder="Email" required>
            <input type="text" name="number"  placeholder=" Phone Number" required>
             <button id="register"  type="submit" name="register">Submit</button>
             
        </form>

        
      </div>
    </div>
    </div>
  </section>
<script src="main.js"></script> 
</body>
</html>