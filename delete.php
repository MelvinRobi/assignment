<?php
include "config.php";

// Check if the 'id' parameter is set and is a valid number
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // Use a prepared statement to safely delete the user
    $stmt = $mysqli->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Redirect back to the user list after successful deletion
        header("Location: index.php");
        exit(); // It's important to exit after a header redirect
    } else {
        // Display an error if the deletion fails
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
} else {
    // Redirect back if no valid ID was provided
    header("Location: index.php");
    exit();
}
?>