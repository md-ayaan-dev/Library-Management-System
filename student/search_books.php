<?php
require_once '../config.php';

if (!isLoggedIn() || getUserRole() != 'student') {
    redirect('../index.php');
}

$user_id = $_SESSION['user_id'];
$message = '';
$messageType = '';

// Handle book request
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['request_book'])) {
    $book_id = intval($_POST['book_id']);
    
    $check = $conn->query("SELECT * FROM book_requests WHERE book_id = $book_id AND user_id = $user_id AND status = 'pending'");
    if ($check->num_rows > 0) {
        $message = 'You already have a pending request for this book!';
        $messageType = 'warning';
    } else {
        $stmt = $conn->prepare("INSERT INTO book_requests (book_id, user_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $book_id, $user_id);
        if ($stmt->execute()) {
            $message = 'Book request sent successfully!';
            $messageType = 'success';
        } else {
            $message = 'Failed to send request!';
            $messageType = 'danger';
        }
    }
}

$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
if ($search) {
    $books = $conn->query("SELECT * FROM books WHERE title LIKE '%$search%' OR author LIKE '%$search%' OR category LIKE '%$search%'");
} else {
    $books = $conn->query("SELECT * FROM books");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Books - Library Management</title>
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
                <li><a href="dashboard.php">
                    <svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
                    Dashboard
                </a></li>
                <li><a href="search_books.php" class="active">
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
                <h1>Search Books</h1>
                <div class="user-info">
                    <div class="avatar"><?php echo strtoupper($_SESSION['full_name'][0]); ?></div>
                    <div class="details">
                        <h4><?php echo $_SESSION['full_name']; ?></h4>
                        <p>Student</p>
                    </div>
                </div>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?php echo $messageType; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <form method="GET" class="search-box">
                <input type="text" name="search" placeholder="Search by title, author, or category..." value="<?php echo $search; ?>">
                <button type="submit" class="btn btn-primary" style="width: auto;">Search</button>
            </form>

            <div class="books-grid">
                <?php if ($books->num_rows > 0): ?>
                    <?php while ($book = $books->fetch_assoc()): ?>
                        <div class="book-card">
                            <div class="book-icon">
                                <svg viewBox="0 0 24 24"><path d="M12 11.55C9.64 9.35 6.48 8 3 8v11c3.48 0 6.64 1.35 9 3.55 2.36-2.19 5.52-3.55 9-3.55V8c-3.48 0-6.64 1.35-9 3.55zM12 8c1.66 0 3-1.34 3-3s-1.34-3-3-3-3 1.34-3 3 1.34 3 3 3z"/></svg>
                            </div>
                            <h3><?php echo $book['title']; ?></h3>
                            <p class="author">by <?php echo $book['author']; ?></p>
                            <span class="category"><?php echo $book['category']; ?></span>
                            <div class="availability">
                                <span>Available: <strong><?php echo $book['available_quantity']; ?>/<?php echo $book['quantity']; ?></strong></span>
                                <?php if ($book['available_quantity'] > 0): ?>
                                    <form method="POST" style="margin: 0;">
                                        <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
                                        <button type="submit" name="request_book" class="btn btn-success btn-sm">Request</button>
                                    </form>
                                <?php else: ?>
                                    <span class="badge badge-overdue">Not Available</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div style="grid-column: 1/-1; text-align: center; padding: 60px; color: white;">
                        <svg width="60" height="60" viewBox="0 0 24 24" fill="rgba(255,255,255,0.5)"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
                        <h3 style="margin-top: 15px;">No books found</h3>
                        <p>Try a different search term</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
