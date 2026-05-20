<?php
include 'db.php';

$message = "";

if(isset($_POST['submit'])){
    $user_id = $_POST['user_id'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

    // Qaado date iyo time ka form
    $date = $_POST['date'];
    $time = $_POST['time'];

    // Isku dar date iyo time si uu u noqdo format sax ah
    $created_at = $date . " " . $time . ":00";

    // Insert into feedback table
    $stmt = $conn->prepare("INSERT INTO feedback (user_id, rating, comment, created_at) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $user_id, $rating, $comment, $created_at);

    if($stmt->execute()){
        $message = "<p class='success'>Feedback submitted successfully!</p>";
    } else {
        $message = "<p class='error'>Error submitting feedback!</p>";
    }
}

?>

<style>
  /* feedbac.css */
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
  border-radius: 50px;
  box-shadow: 0 0 25px rgba(255, 215, 0, 0.6);
  font-family: Arial, sans-serif;
  border-color: #FFD700;
  border: 1px, solid, yellow;
}

/* Heading */
.container h2 {
  text-align: center;
  margin-bottom: 20px;
  color: #FFD700;
}

/* Input fields */
input[type="number"],
input[type="text"],
input[type="email"],
textarea {
  width: 100%;
  padding: 10px;
  margin: 10px 0;
  border: 2px solid #FFD700;
  border-radius: 5px;
  background: #111;
  color: #FFD700;
  font-size: 14px;
}

input:focus,
textarea:focus {
  outline: none;
  border-color: #fff;
}

/* Stars */
.stars {
  display: flex;
  justify-content: center;
  margin: 15px 0;
}
.stars span {
  font-size: 30px;
  cursor: pointer;
  color: #444;
  transition: color 0.3s;
}
.stars span.active {
  color: #FFD700;
}

/* Character counter */
#charCount {
  text-align: right;
  font-size: 12px;
  color: yellow;
}

/* Button */
button {
  width: 100%;
  padding: 12px;
  background: #FFD700;
  color: #000;
  font-weight: bold;
  border: none;
  border-radius: 5px;
  cursor: pointer;
  transition: transform 0.2s, background 0.3s;
}
button:hover {
  background: greenyellow;
  transform: scale(1.05);
}

/* Success & Error messages */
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
input[type="date"],
input[type="time"] {
  width: 100%;
  padding: 10px;
  margin: 10px 0;
  border: 2px solid #FFD700;
  border-radius: 5px;
  background: #111;
  color: #FFD700;
  font-size: 14px;
}
input[type="date"]:focus,
input[type="time"]:focus {
  outline: none;
  border-color: #fff;
  background: #444;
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
    margin-top:15px;
    
}

.back-btn:hover {
    background-color: red; /* black background */
    color: #f1c40f; /* yellow text */
    box-shadow: 0 4px 8px rgba(255, 255, 0, 0.6);
}
</style>

<div class="container">
  <h2>Feedback</h2>

  <form id="feedbackForm" method="POST">
      <!-- User ID -->
      <input type="number" name="user_id" placeholder="Your User ID" required>
      <!-- Date input -->
<input type="date" name="date" required>

<!-- Time input -->
<input type="time" name="time" required>

      

      <!-- Star Rating -->
      <div class="stars">
          <span data-value="1">&#9733;</span>
          <span data-value="2">&#9733;</span>
          <span data-value="3">&#9733;</span>
          <span data-value="4">&#9733;</span>
          <span data-value="5">&#9733;</span>
      </div>
      <input type="hidden" name="rating" id="rating" required>

      <!-- Comment with character counter -->
      <textarea name="comment" id="comment" placeholder="Your feedback" maxlength="200" required></textarea>
      <div id="charCount">0 / 200</div>

      <!-- Animated Button -->
      <button type="submit" name="submit">Submit</button>
<button onclick="window.location.href='customer_dash.php'" class="back-btn">⬅Back</button>
      <!-- Message under button -->
      <?php if(!empty($message)) echo $message; ?>
  </form>
</div>

<script>
// Star rating (keep previous stars active)
const stars = document.querySelectorAll(".stars span");
const ratingInput = document.getElementById("rating");
stars.forEach(star => {
  star.addEventListener("click", () => {
    const value = star.dataset.value;
    ratingInput.value = value;
    stars.forEach(s => {
      if(s.dataset.value <= value){
        s.classList.add("active");
      } else {
        s.classList.remove("active");
      }
    });
  });
});

// Character counter
const comment = document.getElementById("comment");
const charCount = document.getElementById("charCount");
comment.addEventListener("input", () => {
  charCount.textContent = `${comment.value.length} / 200`;
});
</script>
