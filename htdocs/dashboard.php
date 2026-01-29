<?php
include 'auth.php';
include 'database.php';

// Get counts for dashboard
$books_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM books")->fetch_assoc()['total'];
$members_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM members")->fetch_assoc()['total'];
$issued_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM issued_books WHERE return_date IS NULL")->fetch_assoc()['total'];
$overdue_count = mysqli_query($conn, "SELECT COUNT(*) as total FROM issued_books WHERE return_date IS NULL AND due_date < CURDATE()")->fetch_assoc()['total'];
?>

<?php include 'header.php'; ?>

<div class="card">
    <h1>Dashboard</h1>
    <p>Welcome to Library Management System</p>
    
    <div class="dashboard-cards">
        <div class="dashboard-card">
            <h3>Total Books</h3>
            <div class="count"><?php echo $books_count; ?></div>
        </div>
        
        <div class="dashboard-card">
            <h3>Total Members</h3>
            <div class="count"><?php echo $members_count; ?></div>
        </div>
        
        <div class="dashboard-card">
            <h3>Issued Books</h3>
            <div class="count"><?php echo $issued_count; ?></div>
        </div>
        
        <div class="dashboard-card">
            <h3>Overdue Books</h3>
            <div class="count"><?php echo $overdue_count; ?></div>
        </div>
    </div>
</div>

<div class="card">
    <h2>Quick Actions</h2>
    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
        <a href="books.php" class="btn btn-primary">Manage Books</a>
        <a href="members.php" class="btn btn-success">Manage Members</a>
        <a href="issue_book.php" class="btn btn-warning">Issue Book</a>
        <a href="issued_books.php" class="btn btn-primary">View Issued Books</a>
        <a href="return_book.php" class="btn btn-danger">Return Book</a>
    </div>
</div>

<?php include 'footer.php'; ?>