<?php
include 'auth.php';
include 'database.php';

// Get issued books for return
$issued_books_query = mysqli_query($conn, "
    SELECT ib.*, b.title, b.author, m.name as member_name 
    FROM issued_books ib 
    JOIN books b ON ib.book_id = b.id 
    JOIN members m ON ib.member_id = m.id 
    WHERE ib.return_date IS NULL
");

// Return book
if(isset($_POST['return_book'])) {
    $issue_id = mysqli_real_escape_string($conn, $_POST['issue_id']);
    
    // Update issued_books table
    $return_sql = "UPDATE issued_books SET return_date = CURDATE() WHERE id='$issue_id'";
    
    // Get book_id to update availability
    $book_query = mysqli_query($conn, "SELECT book_id FROM issued_books WHERE id='$issue_id'");
    $book_data = mysqli_fetch_assoc($book_query);
    $book_id = $book_data['book_id'];
    
    // Update book availability
    $update_sql = "UPDATE books SET available = available + 1 WHERE id='$book_id'";
    
    if(mysqli_query($conn, $return_sql) && mysqli_query($conn, $update_sql)) {
        $success = "Book returned successfully!";
        header("Location: return_book.php");
        exit();
    } else {
        $error = "Error returning book: " . mysqli_error($conn);
    }
}
?>

<?php include 'header.php'; ?>

<div class="card">
    <h1>Return Book</h1>
    
    <?php if(isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <?php if(isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Issue ID</th>
                    <th>Book</th>
                    <th>Member</th>
                    <th>Issue Date</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while($issue = mysqli_fetch_assoc($issued_books_query)): 
                    $is_overdue = strtotime($issue['due_date']) < time();
                ?>
                <tr>
                    <td><?php echo $issue['id']; ?></td>
                    <td><?php echo $issue['title']; ?></td>
                    <td><?php echo $issue['member_name']; ?></td>
                    <td><?php echo $issue['issue_date']; ?></td>
                    <td style="color: <?php echo $is_overdue ? 'red' : 'green'; ?>">
                        <?php echo $issue['due_date']; ?>
                        <?php if($is_overdue): ?>
                            <br><small>(Overdue)</small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span style="color: orange;">Issued</span>
                    </td>
                    <td>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="issue_id" value="<?php echo $issue['id']; ?>">
                            <button type="submit" name="return_book" class="btn btn-success">Return</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>