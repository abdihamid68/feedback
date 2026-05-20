<?php
include 'db.php';

// Update status
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE tickets SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();
}

// Fetch all tickets (dib u soo qaad xogta si ay u cusboonaato)
$result = $conn->query("SELECT * FROM tickets ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Tickets</title>
    <link rel="stylesheet" href="report.css">
</head>
<body>
<div class="container">
    <h2>ALL ISSUES</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Issue</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Action</th>
        </tr>

        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <form method="POST">
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['issue']); ?></td>
                <td>
                    <select name="status">
                        <option value="Pending" <?php echo ($row['status']=='Pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="In Progress" <?php echo ($row['status']=='In Progress') ? 'selected' : ''; ?>>In Progress</option>
                        <option value="Resolved" <?php echo ($row['status']=='Resolved') ? 'selected' : ''; ?>>Resolved</option>
                    </select>
                </td>
                <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                <td>
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <button type="submit" name="update">Update</button>
                </td>
            </form>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
