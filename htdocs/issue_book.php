<?php
include 'auth.php';
include 'database.php';

// Get books and members for dropdowns
$books_query = mysqli_query($conn, "SELECT * FROM books WHERE available > 0");
$members_query = mysqli_query($conn, "SELECT * FROM members");

// Issue book
if(isset($_POST['issue_book'])) {
    $book_id = mysqli_real_escape_string($conn, $_POST['book_id']);
    $member_id = mysqli_real_escape_string($conn, $_POST['member_id']);
    $due_date = mysqli_real_escape_string($conn, $_POST['due_date']);
    
    // Check if book is available
    $book_check = mysqli_query($conn, "SELECT available FROM books WHERE id='$book_id'");
    $book_data = mysqli_fetch_assoc($book_check);
    
    if($book_data['available'] > 0) {
        // Insert into issued_books
        $issue_sql = "INSERT INTO issued_books (book_id, member_id, issue_date, due_date) 
                     VALUES ('$book_id', '$member_id', CURDATE(), '$due_date')";
        
        // Update book availability
        $update_sql = "UPDATE books SET available = available - 1 WHERE id='$book_id'";
        
        if(mysqli_query($conn, $issue_sql) && mysqli_query($conn, $update_sql)) {
            $success = "Book issued successfully!";
        } else {
            $error = "Error issuing book: " . mysqli_error($conn);
        }
    } else {
        $error = "Book is not available!";
    }
}
?>

<?php include 'header.php'; ?>

<div class="card">
    <h1>Issue Book</h1>
    
    <?php if(isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <?php if(isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" style="max-width: 500px;">
        <div class="form-group">
            <label>Select Book:</label>
            <select name="book_id" required>
                <option value="">-- Select Book --</option>
                <?php while($book = mysqli_fetch_assoc($books_query)): ?>
                    <option value="<?php echo $book['id']; ?>">
                        <?php echo $book['title']; ?> by <?php echo $book['author']; ?> (Available: <?php echo $book['available']; ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Select Member:</label>
            <select name="member_id" required>
                <option value="">-- Select Member --</option>
                <?php 
                mysqli_data_seek($members_query, 0); // Reset pointer
                while($member = mysqli_fetch_assoc($members_query)): ?>
                    <option value="<?php echo $member['id']; ?>">
                        <?php echo $member['name']; ?> (<?php echo $member['email']; ?>)
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label>Due Date:</label>
            <input type="date" name="due_date" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
        </div>
        
        <button type="submit" name="issue_book" class="btn btn-primary">Issue Book</button>
    </form>
</div>

<?php include 'footer.php'; ?>