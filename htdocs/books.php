<?php
include 'auth.php';
include 'database.php';

// Add new book
if(isset($_POST['add_book'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $isbn = mysqli_real_escape_string($conn, $_POST['isbn']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
    
    $sql = "INSERT INTO books (title, author, isbn, quantity, available) VALUES ('$title', '$author', '$isbn', '$quantity', '$quantity')";
    if(mysqli_query($conn, $sql)) {
        $success = "Book added successfully!";
    } else {
        $error = "Error adding book: " . mysqli_error($conn);
    }
}

// Delete book - SIMPLE VERSION
if(isset($_GET['delete_id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    
    // Direct delete without checking issued books
    $delete_sql = "DELETE FROM books WHERE id='$id'";
    if(mysqli_query($conn, $delete_sql)) {
        $success = "Book deleted successfully!";
    } else {
        $error = "Error deleting book: " . mysqli_error($conn);
    }
    
    header("Location: books.php");
    exit();
}

// Search books
$search = "";
if(isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $books_query = mysqli_query($conn, "SELECT * FROM books WHERE title LIKE '%$search%' OR author LIKE '%$search%' OR isbn LIKE '%$search%'");
} else {
    $books_query = mysqli_query($conn, "SELECT * FROM books");
}
?>

<?php include 'header.php'; ?>

<div class="card">
    <h1>Books Management</h1>
    
    <?php if(isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <?php if(isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Add New Book</h2>
    </div>
    
    <form method="POST" style="max-width: 500px;">
        <div class="form-group">
            <label>Book Title:</label>
            <input type="text" name="title" required>
        </div>
        
        <div class="form-group">
            <label>Author:</label>
            <input type="text" name="author" required>
        </div>
        
        <div class="form-group">
            <label>ISBN:</label>
            <input type="text" name="isbn" required>
        </div>
        
        <div class="form-group">
            <label>Quantity:</label>
            <input type="number" name="quantity" min="1" required>
        </div>
        
        <button type="submit" name="add_book" class="btn btn-primary">Add Book</button>
    </form>
</div>

<div class="card">
    <h2>All Books</h2>
    
    <form method="GET" style="margin-bottom: 20px;">
        <div class="form-group">
            <input type="text" name="search" placeholder="Search by title, author or ISBN" value="<?php echo $search; ?>">
        </div>
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="books.php" class="btn">Clear</a>
    </form>
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>ISBN</th>
                    <th>Quantity</th>
                    <th>Available</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if($books_query) {
                    while($book = mysqli_fetch_assoc($books_query)): 
                ?>
                <tr>
                    <td><?php echo $book['id']; ?></td>
                    <td><?php echo $book['title']; ?></td>
                    <td><?php echo $book['author']; ?></td>
                    <td><?php echo $book['isbn']; ?></td>
                    <td><?php echo $book['quantity']; ?></td>
                    <td><?php echo $book['available']; ?></td>
                    <td>
                        <a href="?delete_id=<?php echo $book['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete <?php echo $book['title']; ?>?')">Delete</a>
                    </td>
                </tr>
                <?php 
                    endwhile;
                } else {
                    echo "<tr><td colspan='7'>No books found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>