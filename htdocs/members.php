<?php
include 'auth.php';
include 'database.php';

// Add new member
if(isset($_POST['add_member'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    $sql = "INSERT INTO members (name, email, phone, address) VALUES ('$name', '$email', '$phone', '$address')";
    if(mysqli_query($conn, $sql)) {
        $success = "Member added successfully!";
    } else {
        $error = "Error adding member: " . mysqli_error($conn);
    }
}

// Delete member
if(isset($_GET['delete_id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM members WHERE id='$id'");
    header("Location: members.php");
    exit();
}

// Get all members
$members_query = mysqli_query($conn, "SELECT * FROM members");
?>

<?php include 'header.php'; ?>

<div class="card">
    <h1>Members Management</h1>
    
    <?php if(isset($success)): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>
    
    <?php if(isset($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <h2>Add New Member</h2>
    
    <form method="POST" style="max-width: 500px;">
        <div class="form-group">
            <label>Full Name:</label>
            <input type="text" name="name" required>
        </div>
        
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label>Phone:</label>
            <input type="text" name="phone" required>
        </div>
        
        <div class="form-group">
            <label>Address:</label>
            <textarea name="address" rows="3" required></textarea>
        </div>
        
        <button type="submit" name="add_member" class="btn btn-primary">Add Member</button>
    </form>
</div>

<div class="card">
    <h2>All Members</h2>
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($member = mysqli_fetch_assoc($members_query)): ?>
                <tr>
                    <td><?php echo $member['id']; ?></td>
                    <td><?php echo $member['name']; ?></td>
                    <td><?php echo $member['email']; ?></td>
                    <td><?php echo $member['phone']; ?></td>
                    <td><?php echo $member['address']; ?></td>
                    <td>
                        <a href="?delete_id=<?php echo $member['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer.php'; ?>