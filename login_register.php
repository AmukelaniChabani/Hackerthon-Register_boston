<?php 
//Student register
session_start();
require_once 'config.php';

if (isset($_POST['register'])) {
    # code...
$name = htmlspecialchars(trim($_POST['name']));
$surname = htmlspecialchars(trim($_POST['surname']));
$email = htmlspecialchars(trim($_POST['email']));
$number = htmlspecialchars(trim($_POST['number']));

    // Check if email is already registered
        $stmt = $conn->prepare("SELECT email FROM register WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $_SESSION['register_error'] = "<p style='color: red;'>Email already registered!</p>";
            $_SESSION['active_form'] = 'register';
        } else {
            // Insert new user
            $stmt = $conn->prepare("INSERT INTO register (name, surname, email, number) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $surname, $email, $number);
            if ($stmt->execute()) {
                $_SESSION['register_error'] = "<p style='color: green;'>Registered successfully!</p>";
                $_SESSION['active_form'] = 'register';
                $stmt->close();
                header("Location: success.php");
                exit();
            } else {
                $_SESSION['register_error'] = "Error during registration.";
                $_SESSION['active_form'] = 'register';
            }
        }

        $stmt->close();
        header("Location: register.php");
        exit();
    }
    
 //Admin register

if (isset($_POST['adminregister'])) {
    # code...
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $admincode =htmlspecialchars(trim($_POST['code']));

    if ( $admincode !== "6853" ) {
        # code...
        $_SESSION['adminregister_error'] =  "<p style='color: red;'>Incorrect Code!</p>";
        $_SESSION['active_form'] = 'adminregister';
    }else {
        # code...
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        // Check if email is already registered
        $stmt = $conn->prepare("SELECT email FROM admin WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            # code...
        $_SESSION['adminregister_error'] = 'Email already registered!';
        $_SESSION['active_form'] = 'adminregister';
        }else {
            # code...
             // Insert new user
        $stmt = $conn->prepare("INSERT INTO admin (name, email,password, code) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email,$password, $admincode);
        if ($stmt->execute()) {
            # code...
        $_SESSION['adminregister_error'] = "<p style='color: green;'>Registered successfully!</p>";
        $_SESSION['active_form'] = 'adminregister';
                $stmt->close();
                header("Location: success.php");
                exit();
        }else {
            # code...
        $_SESSION['adminregister_error'] = 'Error during registration.';
        $_SESSION['active_form'] = 'adminregister';
        }
        }
        $stmt->close();
    }
        header("Location: admin_register.php");
        exit();
}

//login page
if (isset($_POST['login'])) {
    # code...
        $email = $_POST['email'];
        $password = $_POST['password'];

         // Use prepared statement to fetch user
        $stmt = $conn->prepare("SELECT * FROM admin WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            # code...
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                # code...
                $_SESSION['id'] = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['email'] = $user['email'];
                header("Location: dashboard.php");
                exit();
            }
        }

    $_SESSION['login_error'] = "<p style='color: red;'>Incorrect email or password!</p>";
    $_SESSION['active_form'] = 'login';
    header("Location: admin.php");
    exit();
}
?>