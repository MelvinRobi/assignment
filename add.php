<?php
include('templates/header.php');
include('config.php');

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    // Check if fields are not empty
    if (!empty($name) && !empty($email)) {
        // Use a prepared statement to prevent SQL injection
        $stmt = $mysqli->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
        
        // Bind parameters: "s" for string, "s" for string
        $stmt->bind_param("ss", $name, $email);
        
        // Execute the statement
        if ($stmt->execute()) {
            echo "<div class='alert alert-success mt-3'>User added successfully!</div>";
        } else {
            echo "<div class='alert alert-danger mt-3'>Error: " . $stmt->error . "</div>";
        }
        
        // Close the statement
        $stmt->close();
    } else {
        echo "<div class='alert alert-warning mt-3'>Please fill in all fields.</div>";
    }
}
?>

<div class="container mt-5">
    <h2>Add New User</h2>
    <form action="add.php" method="POST">
        <div class="form-group">
            <label for="name">Name:</label>
            <input type="text" class="form-control" id="name" name="name" required>
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <button type="submit" class="btn btn-primary mt-3">Add User</button>
        <a href="index.php" class="btn btn-secondary mt-3">Cancel</a>
    </form>
</div>

<?php
include('templates/footer.php');
?>