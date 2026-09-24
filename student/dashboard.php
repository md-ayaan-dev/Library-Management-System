<?php
require_once '../config.php';

if (!isLoggedIn() || getUserRole() != 'student') {
    redirect('../index.php');
}

$user_id = $_SESSION['user_id'];

$total_issued = $conn->query("SELECT COUNT(*) as cnt FROM issue_records WHERE user_id = $user_id AND status = 'issued'")->fetch_assoc()['cnt'];
$pending_requests = $conn->query("SELECT COUNT(*) as cnt FROM book_requests WHERE user_id = $user_id AND status = 'pending'")->fetch_assoc()['cnt'];
$total_returned = $conn->query("SELECT COUNT(*) as cnt FROM issue_records WHERE user_id = $user_id AND status = 'returned'")->fetch_assoc()['cnt'];

$fine_result = $conn->query("SELECT COALESCE(SUM(fine_amount), 0) as total_fine FROM issue_records WHERE user_id = $user_id AND fine_paid = 0");
$total_fine = $fine_result->fetch_assoc()['total_fine'];

$recent_issues = $conn->query("SELECT ir.*, b.title, b.author FROM issue_records ir JOIN books b ON ir.book_id = b.id WHERE ir.user_id = $user_id ORDER BY ir.created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Library Management</title>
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
                <p>Student Portal</p>
            </div>
            <ul class="nav-menu">
                <li><a href="dashboard.php" class="active">
                    <svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
                    Dashboard
                </a></li>
                <li><a href="search_books.php">
                    <svg viewBox="0 0 24 24"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
                    Search Books
                </a></li>
                <li><a href="my_issues.php">
                    <svg viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                    My Issues
                </a></li>
                <li><a href="my_requests.php">
                    <svg viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                    My Requests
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
                <h1>Welcome, <?php echo $_SESSION['full_name']; ?>!</h1>
                <div class="user-info">
                    <div class="avatar"><?php echo strtoupper($_SESSION['full_name'][0]); ?></div>
                    <div class="details">
                        <h4><?php echo $_SESSION['full_name']; ?></h4>
                        <p>Student</p>
                    </div>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="icon">
                        <svg viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                    </div>
                    <h3><?php echo $total_issued; ?></h3>
                    <p>Currently Issued</p>
                </div>
                <div class="stat-card">
                    <div class="icon">
                        <svg viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                    </div>
                    <h3><?php echo $pending_requests; ?></h3>
                    <p>Pending Requests</p>
                </div>
                <div class="stat-card">
                    <div class="icon">
                        <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                    </div>
                    <h3><?php echo $total_returned; ?></h3>
                    <p>Books Returned</p>
                </div>
                <div class="stat-card">
                    <div class="icon" style="background: linear-gradient(135deg, #fc8181 0%, #e53e3e 100%);">
                        <svg viewBox="0 0 24 24"><path d="M11.8 10.9c-2.27-.59-3-1.2-3-2.15 0-1.09 1.01-1.85 2.7-1.85 1.78 0 2.44.85 2.5 2.1h2.21c-.07-1.72-1.12-3.3-3.21-3.81V3h-3v2.16c-1.94.42-3.5 1.68-3.5 3.61 0 2.31 1.91 3.46 4.7 4.13 2.5.6 3 1.48 3 2.41 0 .69-.49 1.79-2.7 1.79-2.06 0-2.87-.92-2.98-2.1h-2.2c.12 2.19 1.76 3.42 3.68 3.83V21h3v-2.15c1.95-.37 3.5-1.5 3.5-3.55 0-2.84-2.43-3.81-4.7-4.4z"/></svg>
                    </div>
                    <h3>Rs. <?php echo $total_fine; ?></h3>
                    <p>Pending Fine</p>
                </div>
            </div>

            <div class="content-card">
                <div class="card-header">
                    <h2>Recent Issues</h2>
                    <a href="my_issues.php" class="btn btn-primary btn-sm">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Book Title</th>
                                    <th>Author</th>
                                    <th>Issue Date</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($recent_issues->num_rows > 0): ?>
                                    <?php while ($row = $recent_issues->fetch_assoc()): ?>
                                        <tr>
                                            <td><strong><?php echo $row['title']; ?></strong></td>
                                            <td><?php echo $row['author']; ?></td>
                                            <td><?php echo date('M d, Y', strtotime($row['issue_date'])); ?></td>
                                            <td><?php echo date('M d, Y', strtotime($row['due_date'])); ?></td>
                                            <td><span class="badge badge-<?php echo $row['status']; ?>"><?php echo ucfirst($row['status']); ?></span></td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" style="text-align: center; padding: 30px; color: #718096;">No issues yet. Search and request books!</td></tr>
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
