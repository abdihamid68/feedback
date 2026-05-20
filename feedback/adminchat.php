<?php
session_start();
include 'db.php';

$message = "";

// Search ticket by ID
if(isset($_POST['search'])){
    $ticket_id = $_POST['ticket_id'];
    $result = $conn->query("SELECT * FROM tickets WHERE user_id='$ticket_id'");
    if($result->num_rows > 0){
        $ticket = $result->fetch_assoc();
    } else {
        $message = "<p class='error'>phone number not found!</p>";
    }
}

?>
<style>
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
    margin-left:225px;
    
}

.back-btn:hover {
    background-color: red; /* black background */
    color: #f1c40f; /* yellow text */
    box-shadow: 0 4px 8px rgba(255, 255, 0, 0.6);
}
  .container {
  max-width: 600px;
  margin: 50px auto;
  background: #000;
  color: #FFD700;
  padding: 30px;
  border-radius: 10px;
  box-shadow: 0 0 15px yellow;
  font-family: Arial, sans-serif;
  border: 1px solid yellow;
}
body{
  background-color: #111;
}
h2 {
  text-align: center;
  margin-bottom: 20px;
  color: #FFD700;
}

input[type="number"],
select {
  width: 100%;
  padding: 10px;
  margin: 10px 0;
  border: 0.5px solid #FFD700;
  border-radius: 5px;
  background: #111;
  color: #FFD700;
}

button {
  width: 50%;
  padding: 12px;
  background: #FFD700;
  color: #000;
  font-weight: bold;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  transition: transform 0.2s, background 0.3s;
  margin-left: 140px;
}
button:hover {
  background: greenyellow;
  transform: scale(1.05);
}

.success {
  color: #00ff00;
  text-align: center;
  margin-top: 10px;
}
.error {
  color: #ff4444;
  text-align: center;
  margin-top: 10px;
}

.ticket-details {
  background: #111;
  padding: 15px;
  border-radius: 5px;
  margin-top: 20px;
}
.ticket-details p {
  margin: 5px 0;
}


</style>

<div class="container">
  <h2>CHECK YOUR ISSUE</h2>

  <!-- Search form -->
  <form method="POST">
      <input type="number" name="ticket_id" placeholder="Enter your phone number" required>
      <button name="search">Search</button>

      
  </form>
  

  <!-- Show ticket details if found -->
  <?php if(!empty($ticket)){ ?>
    <div class="ticket-details">
      <p><strong>ID:</strong> <?php echo $ticket['id']; ?></p>
      <p><strong>name:</strong> <?php echo $ticket['name']; ?></p>
      <p><strong>issue:</strong> <?php echo $ticket['issue']; ?></p>
      <p><strong>Status:</strong> <?php echo $ticket['status']; ?></p>
    </div>
  <?php } ?>

  <!-- Message under forms -->
  <?php if(!empty($message)) echo $message; ?>
  <button onclick="window.location.href='customer_dash.php'" class="back-btn">⬅Back</button>
</div>


