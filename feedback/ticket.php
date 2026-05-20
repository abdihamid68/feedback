<?php
session_start();
include 'db.php';

$message = ""; // variable for feedback message

if(isset($_POST['send'])){
    $user_id = $_POST['user_id'];
    $name = $_POST['name'];
    $issue = $_POST['issue'];

    if($conn->query("INSERT INTO tickets (user_id, name, issue)
                     VALUES ('$user_id','$name','$issue')")){
        $message = "<p class='success'>issue Sent!</p>";
    } else {
        $message = "<p class='error'>Error sending issue!</p>";
    }
}
?>


<style>
    /* ticket.css */
body{
  background-color: #111;
}
/* General container */
.container {
  max-width: 500px;
  margin: 50px auto;
  background: #000;
  color: #FFD700; /* Yellow */
  padding: 30px;
  border-radius: 10px;
  box-shadow: 0 0 25px yellow;
  font-family: Arial, sans-serif;
  border: 0.5px solid yellow;
}

/* Heading */
.container h2 {
  text-align: center;
  margin-bottom: 20px;
  color: #FFD700;
  font-size: 24px;
}

/* Input fields */
input[type="text"],
textarea {
  width: 100%;
  padding: 12px;
  margin: 10px 0;
  border: 0.5px solid #FFD700;
  border-radius: 5px;
  background: #111;
  color: #FFD700;
  font-size: 14px;
}
input[type="number"],
textarea {
  width: 100%;
  padding: 12px;
  margin: 10px 0;
  border: 0.5px solid #FFD700;
  border-radius: 5px;
  background: #111;
  color: #FFD700;
  font-size: 14px;
}
/* Success message */
.success {
  color: #00ff00; /* Green */
  text-align: center;
  margin-top: 10px;
  font-weight: bold;
}

/* Error message */
.error {
  color: #ff4444; /* Red */
  text-align: center;
  margin-top: 10px;
  font-weight: bold;
}


input:focus,
textarea:focus {
  outline: none;
  border-color: #fff;
}

/* Textarea */
textarea {
  min-height: 120px;
  resize: vertical;
}

/* Button */
button {
  width: 50%;
  padding: 12px;
  background: #FFD700;
  color: #000;
  font-weight: bold;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  margin-left: 125px;
  transition: transform 0.2s, background 0.3s;
}
button:hover {
  background: greenyellow;
  transform: scale(1.05);
}

/* Success message style */
.success {
  color: #00ff00;
  text-align: center;
  margin-top: 10px;
}

/* Error message style */
.error {
  color: #ff4444;
  text-align: center;
  margin-top: 10px;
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
    margin-left:180px;
   
    
}

.back-btn:hover {
    background-color: red; /* black background */
    color: #f1c40f; /* yellow text */
    box-shadow: 0 4px 8px rgba(255, 255, 0, 0.6);
}
</style>

<div class="container">
  <h2>SUBMIT ISSUE</h2>
  
  <form method="POST">
      <input type="number" name="user_id" placeholder="Your Phone number" required>
      <input type="text" name="name" placeholder="Your Name" required>
      <textarea name="issue" placeholder="Describe your issue" required></textarea>
      <button name="send">Send  Issue</button>
    

      <!-- Message under button -->
      <?php if(!empty($message)) echo $message; ?>
  </form>
  <button onclick="window.location.href='customer_dash.php'" class="back-btn">⬅Back</button>
</div>
