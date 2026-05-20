<?php include 'db.php'; ?>
<link rel="stylesheet" href="dashboardd.css">

<div class="dashboard">

<h1>Admin Dashboard</h1>

<div class="sidebar">
    <h2>Menu</h2>
    <ul>
        <li><a href="manage_tickets.php">Manage Tickets</a></li>
        <li><a href="create_ticket.php">Create Ticket</a></li>
        <li><a href="users.php">Users</a></li>
        <li><a href="reports.php">Reports</a></li>
        <li><a href="settings.php">Settings</a></li>
    </ul>
</div>

<div class="main-content">
    <!-- Halkaan ku geli content‑kaaga (table, forms, iwm) -->
</div>

<style>
    /* General dashboard style */
body {
    font-family: Arial, sans-serif;
    background-color: #111; /* black background */
    color: #f1c40f; /* yellow text */
    margin: 0;
    padding: 0;
}

.dashboard {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

/* Header */
.dashboard h1 {
    text-align: center;
    background-color: #f1c40f;
    color: #111;
    padding: 20px;
    margin: 0;
}

/* Sidebar */
.sidebar {
    background-color: #222;
    padding: 20px;
    width: 200px;
    float: left;
    min-height: 100vh;
}

.sidebar h2 {
    color: #f1c40f;
    margin-bottom: 10px;
}

.sidebar ul {
    list-style: none;
    padding: 0;
}

.sidebar ul li {
    margin: 10px 0;
}

.sidebar ul li a {
    text-decoration: none;
    color: #f1c40f;
    font-weight: bold;
    transition: 0.3s;
}

.sidebar ul li a:hover {
    color: #fff;
}

/* Main content */
.main-content {
    margin-left: 220px;
    padding: 20px;
    color: #fff;
}

/* Cards section */
.cards {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin: 20px;
    flex-wrap: wrap;
    margin-left: 220px; /* si ay uga baxaan sidebar-ka */
}


.card {
    background-color: #f1c40f;
    color: #111;
    padding: 20px;
    border-radius: 10px;
    width: 200px;
    text-align: center;
    box-shadow: 0 4px 8px rgba(255, 255, 0, 0.5);
    transition: transform 0.3s, box-shadow 0.3s;
}

.card h3 {
    margin-bottom: 10px;
}

.card p {
    font-size: 24px;
    font-weight: bold;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(255, 255, 0, 0.7);
}
</style>
<div class="cards">

<div class="card">
<h3>Total Customers</h3>
<?php
$res = $conn->query("SELECT COUNT(*) as total FROM users");
$row = $res->fetch_assoc();
echo "<p>".$row['total']."</p>";
?>
</div>

<div class="card">
<h3>Total Tickets</h3>
<?php
$res = $conn->query("SELECT COUNT(*) as total FROM tickets");
$row = $res->fetch_assoc();
echo "<p>".$row['total']."</p>";
?>
</div>

<div class="card">
<h3>Resolved</h3>
<?php
$res = $conn->query("SELECT COUNT(*) as total FROM tickets WHERE status='Resolved'");
$row = $res->fetch_assoc();
echo "<p>".$row['total']."</p>";
?>
</div>


</div>

</div>