<?php
require_once '../config.php';

if (!isLoggedIn() || getUserRole() != 'librarian') {
    redirect('../index.php');
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_book'])) {
        $title = sanitize($_POST['title']);
        $author = sanitize($_POST['author']);
        $isbn = sanitize($_POST['isbn']);
        $category = sanitize($_POST['category']);
        $quantity = intval($_POST['quantity']);

        $stmt = $conn->prepare("INSERT INTO books (title, author, isbn, category, quantity, available_quantity) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssii", $title, $author, $isbn, $category, $quantity, $quantity);
        if ($stmt->execute()) {
            $message = 'Book added successfully!';
            $messageType = 'success';
        } else {
            $message = 'Failed to add book!';
            $messageType = 'danger';
        }
    }

    if (isset($_POST['delete_book'])) {
        $book_id = intval($_POST['book_id']);
        $conn->query("DELETE FROM books WHERE id = $book_id");
        $message = 'Book deleted successfully!';
        $messageType = 'success';
    }
}

$books = $conn->query("SELECT * FROM books ORDER BY title ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Books - Library Management</title>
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
                <li><a href="issue_return.php">
                    <svg viewBox="0 0 24 24"><path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg>
                    Issue / Return
                </a></li>
                <li><a href="manage_books.php" class="active">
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
                <h1>Manage Books</h1>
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
                    <h2>Add New Book</h2>
                </div>
                <div class="card-body">
                    <form method="POST" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                        <div class="form-group">
                            <label>Book Title</label>
                            <input type="text" name="title" placeholder="Enter book title" required>
                        </div>
                        <div class="form-group">
                            <label>Author</label>
                            <input type="text" name="author" placeholder="Enter author name" required>
                        </div>
                        <div class="form-group">
                            <label>ISBN</label>
                            <input type="text" name="isbn" placeholder="Enter ISBN" required>
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <input type="text" name="category" placeholder="e.g., Programming" required>
                        </div>
                        <div class="form-group">
                            <label>Quantity</label>
                            <input type="number" name="quantity" min="1" value="1" required>
                        </div>
                        <div class="form-group" style="display: flex; align-items: flex-end;">
                            <button type="submit" name="add_book" class="btn btn-success" style="width: 100%;">Add Book</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="content-card">
                <div class="card-header">
                    <h2>Book Inventory</h2>
                </div>
                <div class="card-body">
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Author</th>
                                    <th>ISBN</th>
                                    <th>Category</th>
                                    <th>Total Qty</th>
                                    <th>Available</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($books->num_rows > 0): ?>
                                    <?php while ($row = $books->fetch_assoc()): ?>
                                        <tr>
                                            <td><strong><?php echo $row['title']; ?></strong></td>
                                            <td><?php echo $row['author']; ?></td>
                                            <td><?php echo $row['isbn']; ?></td>
                                            <td><span class="badge badge-issued"><?php echo $row['category']; ?></span></td>
                                            <td><?php echo $row['quantity']; ?></td>
                                            <td>
                                                <?php if ($row['available_quantity'] > 0): ?>
                                                    <strong style="color: #48bb78;"><?php echo $row['available_quantity']; ?></strong>
                                                <?php else: ?>
                                                    <strong style="color: #e53e3e;">0</strong>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <form method="POST" style="margin: 0;" onsubmit="return confirm('Are you sure you want to delete this book?');">
                                                    <input type="hidden" name="book_id" value="<?php echo $row['id']; ?>">
                                                    <button type="submit" name="delete_book" class="btn btn-danger btn-sm">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="7" style="text-align: center; padding: 40px; color: #718096;">No books in inventory</td></tr>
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
