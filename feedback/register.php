<?php
include 'db.php';

$message = ""; // Variable for message

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $role = $_POST['role'];

    // Hash password
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if role is admin
    if($role == 'admin'){
        $message = "<p class='error'>Admin cannot register!</p>";
    } else {
        // Check if email or phone already exists
        $check = $conn->query("SELECT * FROM users WHERE email='$email' OR phone='$phone'");
        if($check->num_rows > 0){
            $message = "<p class='error'>Email or Phone already registered!</p>";
        } else {
            // Insert into DB
            $conn->query("INSERT INTO users (name,email,phone,password,role)
                          VALUES ('$name','$email','$phone','$password','$role')");
            $message = "<p class='success'>Registered Successfully!</p>";
            header("Location:login.php");
            exit();
        }
    }

    // Clear form fields
    $_POST = array();
}
?>

<style>
    /* General Reset */
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #111; /* Black background */
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* Container */
.container {
    background-color: #000;
    border: 2px solid #FFD700;
    border-radius: 10px;
    padding: 40px;
    width: 400px;
    text-align: center;
    box-shadow: 0 0 20px #FFD700;
}

/* Heading */
.container h2 {
    color: #FFD700;
    margin-bottom: 25px;
}

/* Form Inputs */
form input, form select {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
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

form select option {
    background-color: #000;
    color: #FFD700;
}

/* Button */
form button {
    width: 100%;
    padding: 12px;
    background-color: #FFD700;
    color: #000;
    font-weight: bold;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s;
}

form button:hover {
    background-color: greenyellow;
    color: black;
    border: 1px solid black;
}

/* Messages under button */
.success, .error {
    margin-top: 12px;
    font-weight: bold;
    text-align: center;
}

.success {
    color: #00FF00; /* Green for success */
}

.error {
    color: #FF0000; /* Red for error */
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
    width:140px;
}

.back-btn:hover {
    background-color: red; /* black background */
    color: #f1c40f; /* yellow text */
    box-shadow: 0 4px 8px rgba(255, 255, 0, 0.6);
}
</style>

<div class="container">
<h2>Create Account</h2>

<form method="POST">

    <input type="text" name="name" placeholder="Full Name" required>

    <input type="email" name="email" placeholder="Email" required>

    <input type="text" name="phone" placeholder="Phone Number" required>

    <input type="password" name="password" placeholder="Password" required>

    <!-- ROLE SELECT -->
    <select name="role" required>
        <option value="">Select Role</option>
        <option value="customer">Customer</option>
        <option value="admin">Admin</option>
    </select>

    <button name="register">Register</button>

    <!-- Message under button -->
    <?php if(!empty($message)) echo $message; ?>

</form>
</div>
