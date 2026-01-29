<?php
include 'auth.php';
include 'database.php';

// Get all issued books with details
$issued_books_query = mysqli_query($conn, "
    SELECT ib.*, b.title, b.author, b.isbn, m.name as member_name, m.email, m.phone 
    FROM issued_books ib 
    JOIN books b ON ib.book_id = b.id 
    JOIN members m ON ib.member_id = m.id 
    ORDER BY ib.issue_date DESC
");
?>

<?php include 'header.php'; ?>

<div class="card">
    <h1>Issued Books History</h1>
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Book</th>
                    <th>Author</th>
                    <th>ISBN</th>
                    <th>Member</th>
                    <th>Contact</th>
                    <th>Issue Date</th>
                    <th>Due Date</th>
                    <th>Return Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php while($issue = mysqli_fetch_assoc($issued_books_query)): 
                    $is_returned = !empty($issue['return_date']);
                    $is_overdue = !$is_returned && strtotime($issue['due_date']) < time();
                ?>
                <tr>
                    <td><?php echo $issue['id']; ?></td>
                    <td><?php echo $issue['title']; ?></td>
                    <td><?php echo $issue['author']; ?></td>
                    <td><?php echo $issue['isbn']; ?></td>
                    <td><?php echo $issue['member_name']; ?></td>
                    <td>
                        <?php echo $issue['email']; ?><br>
                        <small><?php echo $issue['phone']; ?></small>
                    </td>
                    <td><?php echo $issue['issue_date']; ?></td>
                    <td style="color: <?php echo $is_overdue ? 'red' : 'inherit'; ?>">
                        <?php echo $issue['due_date']; ?>
                    </td>
                    <td>
                        <?php if($is_returned): ?>
                            <span style="color: green;"><?php echo $issue['return_date']; ?></span>
                        <?php else: ?>
                            <span style="color: orange;">Not Returned</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($is_returned): ?>
                            <span style="color: green;">Returned</span>
                        <?php elseif($is_overdue): ?>
                            <span style="color: red;">Overdue</span>
                        <?php else: ?>
                            <span style="color: orange;">Issued</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>