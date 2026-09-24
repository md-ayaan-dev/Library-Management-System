<?php
require_once '../config.php';

if (!isLoggedIn() || getUserRole() != 'librarian') {
    redirect('../index.php');
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $request_id = intval($_POST['request_id']);
    $action = $_POST['action'];
    $book_id = intval($_POST['book_id']);
    $user_id = intval($_POST['user_id']);

    if ($action == 'approve') {
        $book = $conn->query("SELECT available_quantity FROM books WHERE id = $book_id")->fetch_assoc();
        if ($book['available_quantity'] > 0) {
            $due_date = date('Y-m-d', strtotime('+7 days'));
            $issue_stmt = $conn->prepare("INSERT INTO issue_records (book_id, user_id, issue_date, due_date, status) VALUES (?, ?, CURDATE(), ?, 'issued')");
            $issue_stmt->bind_param("iis", $book_id, $user_id, $due_date);
            $issue_stmt->execute();

            $conn->query("UPDATE books SET available_quantity = available_quantity - 1 WHERE id = $book_id");
            $conn->query("UPDATE book_requests SET status = 'approved' WHERE id = $request_id");

            $message = 'Book issued successfully! Due date: ' . date('M d, Y', strtotime($due_date));
            $messageType = 'success';
        } else {
            $message = 'Book not available!';
            $messageType = 'danger';
        }
    } elseif ($action == 'reject') {
        $conn->query("UPDATE book_requests SET status = 'rejected' WHERE id = $request_id");
        $message = 'Request rejected.';
        $messageType = 'warning';
    }
}

$requests = $conn->query("SELECT br.*, b.title, b.author, b.available_quantity, u.full_name, u.student_id 
    FROM book_requests br 
    JOIN books b ON br.book_id = b.id 
    JOIN users u ON br.user_id = u.id 
    WHERE br.status = 'pending' 
    ORDER BY br.request_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Requests - Library Management</title>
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
                <p>Librarian Portal</p>
            </div>
            <ul class="nav-menu">
                <li><a href="dashboard.php">
                    <svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
                    Dashboard
                </a></li>
                <li><a href="manage_requests.php" class="active">
                    <svg viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                    Manage Requests
                </a></li>
                <li><a href="issue_return.php">
                    <svg viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                    Issue / Return
                </a></li>
                <li><a href="manage_books.php">
                    <svg viewBox="0 0 24 24"><path d="M12 11.55C9.64 9.35 6.48 8 3 8v11c3.48 0 6.64 1.35 9 3.55 2.36-2.19 5.52-3.55 9-3.55V8c-3.48 0-6.64 1.35-9 3.55zM12 8c1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3 1.34 3 3 3z"/></svg>
                    Manage Books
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
                <h1>Manage Requests</h1>
                <div class="user-info">
                    <div class="avatar"><?php echo strtoupper($_SESSION['full_name'][0]); ?></div>
                    <div class="details">
                        <h4><?php echo $_SESSION['full_name']; ?></h4>
                        <p>Librarian</p>
                    </div>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <div class="content-card">
                <div class="card-header">
                    <h2>Pending Book Requests</h2>
                </div>
                <div class="card-body">
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Student Name</th>
                                    <th>Student ID</th>
                                    <th>Book Title</th>
                                    <th>Author</th>
                                    <th>Available</th>
                                    <th>Request Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($requests->num_rows > 0): ?>
                                    <?php while ($row = $requests->fetch_assoc()): ?>
                                        <tr>
                                            <td><strong><?php echo $row['full_name']; ?></strong></td>
                                            <td><?php echo $row['student_id']; ?></td>
                                            <td><?php echo $row['title']; ?></td>
                                            <td><?php echo $row['author']; ?></td>
                                            <td>
                                                <?php if ($row['available_quantity'] > 0): ?>
                                                    <span class="badge badge-approved"><?php echo $row['available_quantity']; ?> available</span>
                                                <?php else: ?>
                                                    <span class="badge badge-overdue">Out of stock</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($row['request_date'])); ?></td>
                                            <td>
                                                <div style="display: flex; gap: 8px;">
                                                    <?php if ($row['available_quantity'] > 0): ?>
                                                        <form method="POST" style="margin: 0;">
                                                            <input type="hidden" name="request_id" value="<?php echo $row['id']; ?>">
                                                            <input type="hidden" name="book_id" value="<?php echo $row['book_id']; ?>">
                                                            <input type="hidden" name="user_id" value="<?php echo $row['user_id']; ?>">
                                                            <button type="submit" name="action" value="approve" class="btn btn-success btn-sm">Approve</button>
                                                        </form>
                                                    <?php endif; ?>
                                                    <form method="POST" style="margin: 0;">
                                                        <input type="hidden" name="request_id" value="<?php echo $row['id']; ?>">
                                                        <button type="submit" name="action" value="reject" class="btn btn-danger btn-sm">Reject</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="7" style="text-align: center; padding: 40px; color: #718096;">No pending requests</td></tr>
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
