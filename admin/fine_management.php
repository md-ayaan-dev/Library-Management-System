<?php
require_once '../config.php';

if (!isLoggedIn() || getUserRole() != 'admin') {
    redirect('../index.php');
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['mark_paid'])) {
        $issue_id = intval($_POST['issue_id']);
        $conn->query("UPDATE issue_records SET fine_paid = 1 WHERE id = $issue_id");
        $message = 'Fine marked as paid!';
        $messageType = 'success';
    }
}

$fines = $conn->query("SELECT ir.*, b.title, b.author, u.full_name, u.student_id 
    FROM issue_records ir 
    JOIN books b ON ir.book_id = b.id 
    JOIN users u ON ir.user_id = u.id 
    WHERE ir.fine_amount > 0 
    ORDER BY ir.fine_paid ASC, ir.fine_amount DESC");

$total_unpaid = $conn->query("SELECT COALESCE(SUM(fine_amount), 0) as total FROM issue_records WHERE fine_paid = 0 AND fine_amount > 0")->fetch_assoc()['total'];
$total_paid = $conn->query("SELECT COALESCE(SUM(fine_amount), 0) as total FROM issue_records WHERE fine_paid = 1")->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fine Management - Library Management</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <div class="dashboard">
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo">
                    <svg viewBox="0 0 24 24"><path d="M12 11.55C9.64 9.35 6.48 8 3 8v11c3.48 0 6.64 1.35 9 3.55 2.36-2.19 5.52-3.55 9-3.55V8c-3.48 0-6.64 1.35-9 3.55zM12 8c1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3 1.34 3 3 3z"/></svg>
                </div>
                <h2>Library System</h2>
                <p>Admin Portal</p>
            </div>
            <ul class="nav-menu">
                <li><a href="dashboard.php">
                    <svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
                    Dashboard
                </a></li>
                <li><a href="fine_management.php" class="active">
                    <svg viewBox="0 0 24 24"><path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/></svg>
                    Fine Management
                </a></li>
                <li><a href="manage_users.php">
                    <svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                    Manage Users
                </a></li>
                <li><a href="reports.php">
                    <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
                    Reports
                </a></li>
            </ul>
            <div class="sidebar-footer">
                <a href="../logout.php" class="logout-btn">
                    <svg viewBox="0 0 24 24"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
                    Logout
                </a>
            </div>
        </aside>

        <main class="main-content">
            <div class="page-header">
                <h1>Fine Management</h1>
                <div class="user-info">
                    <div class="avatar"><?php echo strtoupper($_SESSION['full_name'][0]); ?></div>
                    <div class="details">
                        <h4><?php echo $_SESSION['full_name']; ?></h4>
                        <p>Administrator</p>
                    </div>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="icon" style="background: linear-gradient(135deg, #fc8181 0%, #e53e3e 100%);">
                        <svg viewBox="0 0 24 24"><path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/></svg>
                    </div>
                    <h3>Rs. <?php echo $total_unpaid; ?></h3>
                    <p>Unpaid Fines</p>
                </div>
                <div class="stat-card">
                    <div class="icon">
                        <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                    </div>
                    <h3>Rs. <?php echo $total_paid; ?></h3>
                    <p>Collected Fines</p>
                </div>
            </div>

            <div class="content-card">
                <div class="card-header">
                    <h2>All Fines (Rs. 5 per day late)</h2>
                </div>
                <div class="card-body">
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th>Student ID</th>
                                    <th>Book Title</th>
                                    <th>Issue Date</th>
                                    <th>Due Date</th>
                                    <th>Return Date</th>
                                    <th>Late Days</th>
                                    <th>Fine Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($fines->num_rows > 0): ?>
                                    <?php while ($row = $fines->fetch_assoc()): ?>
                                        <?php
                                        $due = new DateTime($row['due_date']);
                                        $return = $row['return_date'] ? new DateTime($row['return_date']) : new DateTime();
                                        $diff = $due->diff($return);
                                        $late_days = $diff->days;
                                        ?>
                                        <tr>
                                            <td><strong><?php echo $row['full_name']; ?></strong></td>
                                            <td><?php echo $row['student_id']; ?></td>
                                            <td><?php echo $row['title']; ?></td>
                                            <td><?php echo date('M d, Y', strtotime($row['issue_date'])); ?></td>
                                            <td><?php echo date('M d, Y', strtotime($row['due_date'])); ?></td>
                                            <td><?php echo $row['return_date'] ? date('M d, Y', strtotime($row['return_date'])) : '-'; ?></td>
                                            <td><strong style="color: #e53e3e;"><?php echo $late_days; ?> days</strong></td>
                                            <td><strong style="color: #e53e3e;">Rs. <?php echo $row['fine_amount']; ?></strong></td>
                                            <td>
                                                <?php if ($row['fine_paid']): ?>
                                                    <span class="badge badge-approved">Paid</span>
                                                <?php else: ?>
                                                    <span class="badge badge-overdue">Unpaid</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if (!$row['fine_paid']): ?>
                                                    <form method="POST" style="margin: 0;">
                                                        <input type="hidden" name="issue_id" value="<?php echo $row['id']; ?>">
                                                        <button type="submit" name="mark_paid" class="btn btn-success btn-sm">Mark Paid</button>
                                                    </form>
                                                <?php else: ?>
                                                    <span style="color: #48bb78;">-</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="10" style="text-align: center; padding: 40px; color: #718096;">No fines recorded</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
