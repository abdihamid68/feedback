<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $result->fetch_assoc();

    if($user && password_verify($password, $user['password'])){

        // Save session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        // Redirect based on role
        if($user['role'] == 'admin'){
            header("Location:dashboard.php");
        } else {
            header("Location:customer_dash.php");
        }

        exit();

    } else {
        $error = "Invalid Email or Password!";
    }
}
?>
<style>
    /* General Reset */
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #111; /* Black background */
    color: #fff;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.back-btn {
    background-color: #f1c40f; /* yellow */
    color: #111; /* black text */
    border: none;
    padding: 10px 20px;
    font-size: 16px;
    font-weight: bold;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s;
    
}

.back-btn:hover {
    background-color: red; /* black background */
    color: #f1c40f; /* yellow text */
    box-shadow: 0 4px 8px rgba(255, 255, 0, 0.6);
}

/* Container */
.container {
    background-color: #000;
    border: 1px solid #FFD700;
    border-radius: 35px;
    padding: 40px;
    width: 350px;
    text-align: center;
    box-shadow: 0 0 20px #FFD700;
    height: 300px;
}

/* Heading */
.container h2 {
    color: #FFD700;
    margin-bottom: 20px;
}

/* Form Inputs */
form input {
    width: 100%;
    padding: 12px;
    margin: 10px;
    border: 0.5px solid #FFD700;
    border-radius: 5px;
    background-color: #222;
    color: #FFD700;
    font-size: 14px;
}

form input::placeholder {
    color: #FFD700;
    opacity: 0.7;
}

/* Button */
form button {
    width: 200px;
    padding: 12px;
    margin-top: 30px;
    background-color: #FFD700;
    color: #000;
    font-weight: bold;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: 0.3s;
    margin-left: 8px;
}

form button:hover {
    background-color: greenyellow;
    color: #020202;
    border: 2px solid #FFD700;
}

/* Success & Error Messages */
.container p {
    margin-top: 15px;
    font-weight: bold;
}

.success {
    color: #00FF00;
}

.error {
    color: #FF0000;
}
</style>


<div class="container">
<h2>Login</h2>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button name="login">Login</button>
</form>
</div>