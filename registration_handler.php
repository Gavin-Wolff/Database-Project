<?php
    require_once 'db.php';
    session_start();
    if(!isset($_POST['fname']) || !isset($_POST['lname']) || !isset($_POST['email']) || !isset($_POST['password'])) {
        echo "<h2>There was a problem with your input. Try again.</h2>";
        header("Location: register.php");
        exit;
    }

    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm'];

    // check password is the same as confirm password, and that the pass is at least 8 characters long
    if(!($password == $confirm)) {
        $_SESSION['error'] = "Password and Confirm Password do not match. Please try again.";
        header("Location: register.php");
        exit;
    }

    if((strlen($password) < 8)) {
        $_SESSION['error'] = "Password be at least 8 characters long. Please try again.";
        header("Location: register.php");
        exit;
    }

    // we use argon2id salted hash rather than plain text passwords
    $p_hash = password_hash($password, PASSWORD_ARGON2ID);

    try {
        $sql = "INSERT INTO users (FName, LName, Email, Password) VALUES (?, ?, ?, ?);";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $fname, $lname, $email, $p_hash);
        $stmt->execute();
        $result = $stmt->get_result();
        $_SESSION['success'] = "Account creation successful.";
        header("Location: login.php");
        exit;
    } catch (Exception $e) {
        $error = $e->getCode();
        if($error == 1062) {
            $_SESSION['error'] = "Email already in use. Please use a different email.";
        } else {
            $_SESSION['error'] = "There was an issue with your request. Please try again.";
        }
        header("Location: register.php");
        exit;
    }
?>
