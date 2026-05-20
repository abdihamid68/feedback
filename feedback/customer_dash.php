<!DOCTYPE html><html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>
<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #0d0d0d;
        color: #fff;
    background-image: url("images/pw.JPEG"); /* path-ka sawirka */
    background-size: cover;       /* buuxiya screen-ka */
    background-position: center;  /* dhex dhig */
    background-repeat: no-repeat; /* ha ku celin */
    backg

    }
    header {
    background: #ffd700;
    padding: 40px;
    text-align: center;
    font-size: 35px;
    color: BLACK;
    font-weight: bold;
    border-bottom: 2px solid #ffd700;
}

.container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    padding: 20px;
}

/* Container for cards */
.card-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 25px;
    padding: 40px;
}

/* Card style */
.card {
    background: #111;
    border: 2px solid #ffd700;
    border-radius: 15px;
    height: 180px; /* isku dherer */
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    cursor: pointer;
    transition: 0.3s ease;
    box-shadow: 0 0 10px #ffd70044;
    font-size: 18px;
    font-weight: bold;
}

/* Hover effect */
.card:hover {
    background: #ffd700;
    color: #000;
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0 0 25px #ffd700;
}

/* Link reset */
a {
    text-decoration: none;
    color: inherit;
}

/* Title */
h1 {
    text-align: center;
    color: #000;
    background: linear-gradient(to right, #ffd700, #ffcc00);
    padding: 20px;
    margin-bottom: 20px;
    letter-spacing: 2px;
}


</style>
</head>
<body><header>CUSTOMER DASHBOARD</header><div class="container">
    <a href="register.php">
        <div class="card">REGISTRATION</div>
    </a><a href="login.php">
    <div class="card">LOGIN</div>
</a>

<a href="ticket.php">
    <div class="card">SUBMIT ISSUE</div>
</a>

<a href="adminchat.php">
    <div class="card">CHECK ISSUE</div>
</a>

<a href="feedback.php">
    <div class="card">FEEDBACK</div>
</a>

</div></body>
</html>