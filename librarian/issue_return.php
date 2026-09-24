<?php
require_once '../config.php';

if (!isLoggedIn() || getUserRole() != 'librarian') {
    redirect('../index.php');
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    $issue_id = intval($_POST['issue_id']);

    if ($action == 'return') {
        $issue = $conn->query("SELECT * FROM issue_records WHERE id = $issue_id")->fetch_assoc();
        $fine = calculateFine($issue['due_date']);
        
        $return_stmt = $conn->prepare("UPDATE issue_records SET return_date = CURDATE(), status = 'returned', fine_amount = ? WHERE id = ?");
        $return_stmt->bind_param("di", $fine, $issue_id);
        $return_stmt->execute();

        $conn->query("UPDATE books SET available_quantity = available_quantity + 1 WHERE id = " . $issue['book_id']);

        if ($fine > 0) {
            $message = "Book returned! Fine of Rs. $fine applied (late by " . round((strtotime('now') - strtotime($issue['due_date'])) / 86400) . " days)";
            $messageType = 'warning';
        } else {
            $message = 'Book returned successfully! No fine.';
            $messageType = 'success';
        }
    }
}

$issued_books = $conn->query("SELECT ir.*, b.title, b.author, b.isbn, u.full_name, u.student_id 
    FROM issue_records ir 
    JOIN books b ON ir.book_id = b.id 
    JOIN users u ON ir.user_id = u.id 
    WHERE ir.status = 'issued' 
    ORDER BY ir.due_date ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Issue / Return - Library Management</title>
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
                <li><a href="manage_requests.php">
                    <svg viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                    Manage Requests
                </a></li>
                <li><a href="issue_return.php" class="active">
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
                <h1>Issue / Return Books</h1>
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
                    <h2>Currently Issued Books</h2>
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
                                    <th>Issue Date</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                    <th>Fine</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($issued_books->num_rows > 0): ?>
                                    <?php while ($row = $issued_books->fetch_assoc()): ?>
                                        <?php
                                        $fine = calculateFine($row['due_date']);
                                        $is_overdue = (new DateTime($row['due_date'])) < new DateTime();
                                        ?>
                                        <tr>
                                            <td><strong><?php echo $row['full_name']; ?></strong></td>
                                            <td><?php echo $row['student_id']; ?></td>
                                            <td><?php echo $row['title']; ?></td>
                                            <td><?php echo $row['author']; ?></td>
                                            <td><?php echo date('M d, Y', strtotime($row['issue_date'])); ?></td>
                                            <td><?php echo date('M d, Y', strtotime($row['due_date'])); ?></td>
                                            <td>
                                                <?php if ($is_overdue): ?>
                                                    <span class="badge badge-overdue">Overdue</span>
                                                <?php else: ?>
                                                    <span class="badge badge-issued">On Time</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($fine > 0): ?>
                                                    <strong style="color: #e53e3e;">Rs. <?php echo $fine; ?></strong>
                                                <?php else: ?>
                                                    <span style="color: #48bb78;">Rs. 0</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <form method="POST" style="margin: 0;">
                                                    <input type="hidden" name="issue_id" value="<?php echo $row['id']; ?>">
                                                    <button type="submit" name="action" value="return" class="btn btn-success btn-sm">Return</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="9" style="text-align: center; padding: 40px; color: #718096;">No books currently issued</td></tr>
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
