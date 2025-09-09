<?php
include('templates/header.php');
include('config.php');

// Initialize user variable
$user = null;

// Check if the 'id' parameter is set in the URL
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    // Handle form submission for updating the user
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Sanitize and validate input
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        
        // Use a prepared statement to safely update the user data
        $stmt_update = $mysqli->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
        $stmt_update->bind_param("ssi", $name, $email, $id);
        
        if ($stmt_update->execute()) {
            echo "<div class='container mt-5'><div class='alert alert-success'>User updated successfully!</div></div>";
        } else {
            echo "<div class='container mt-5'><div class='alert alert-danger'>Error: " . $stmt_update->error . "</div></div>";
        }
        $stmt_update->close();
    }

    // Use a prepared statement to safely select the user for display
    $stmt_select = $mysqli->prepare("SELECT * FROM users WHERE id = ?");
    $stmt_select->bind_param("i", $id);
    $stmt_select->execute();
    $result = $stmt_select->get_result();

    // Check if a user was found
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
    }
    $stmt_select->close();

} else {
    // No ID provided, display error and exit
    echo "<div class='container mt-5'><div class='alert alert-danger'>Invalid user ID.</div></div>";
    include('templates/footer.php');
    exit();
}

// Only display the form if a user was found
if ($user) {
?>

<div class="container mt-5">
    <h2>Edit User</h2>
    <form action="edit.php?id=<?= htmlspecialchars($id); ?>" method="POST">
        <div class="form-group">
            <label for="name">Name:</label>
            <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($user['name']); ?>" required>
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($user['email']); ?>" required>
        </div>
        <button type="submit" class="btn btn-primary mt-3">Update User</button>
        <a href="index.php" class="btn btn-secondary mt-3">Cancel</a>
    </form>
</div>

<?php
} else {
    echo "<div class='container mt-5'><div class='alert alert-warning'>User not found.</div></div>";
}

include('templates/footer.php');
?>