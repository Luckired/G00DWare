<?php
include 'config.php';

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = htmlspecialchars($_POST['username']);
    $email = htmlspecialchars($_POST['email']);
    $password = htmlspecialchars($_POST['password']);

    // Check if the user exists in the database
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ? AND email = ?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // Verify the password
        if (password_verify($password, $user['password'])) {
            // Password is correct, start a session and store user information
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            echo "<h2>Welcome, " . $user['username'] . "!</h2>";
            echo "<p>Login successful. You are now logged in.</p>";
            header("Location: products.html?address=$full_address&total=$total_price");
        } else {
            // Incorrect password
            echo "<h2>Invalid password</h2>";
        }
    } else {
        // User not found
        echo "<h2>User not found</h2>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<h2>Invalid request</h2>";
}
?>
