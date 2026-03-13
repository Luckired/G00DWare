<?php
session_start(); // Start the session

$servername = "sql300.infinityfree.com";
$username = "if0_38150756";
$password = "Z5Z4ipy5JT8";
$dbname = "if0_38150756_users";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if user is logged in
$is_logged_in = false;
$user_email = '';
$profile_pic = '';

if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $user_query = $conn->prepare("SELECT email, profile_pic FROM users WHERE id = ?");
    $user_query->bind_param("i", $user_id);
    $user_query->execute();
    $user_result = $user_query->get_result();
    
    if ($user_result->num_rows > 0) {
        $user = $user_result->fetch_assoc();
        $user_email = $user['email'];
        $profile_pic = $user['profile_pic'];
        $is_logged_in = true;
    }
}

// Now you can use $is_logged_in, $user_email, and $profile_pic in your HTML
?>
