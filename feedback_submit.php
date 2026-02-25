<?php
session_start();
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize inputs
    $name = test_input($_POST['name'] ?? '');
    $email = test_input($_POST['email'] ?? '');
	$rating = intval($_POST['rating'] ?? 0);
    $comment = test_input($_POST['comment'] ?? '');

    // Validation
    if (empty($name) || !preg_match("/^[A-Za-z\s]+$/", $name)) {
        jsAlertAndGoBack("Name must contain only letters and spaces.");
    }

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        jsAlertAndGoBack("Invalid email address.");
    }
	
	if ($rating < 1 || $rating > 5) {
    jsAlertAndGoBack("Please provide a valid rating between 1 and 5.");
	}

    if (empty($comment)) {
        jsAlertAndGoBack("Please provide a comment.");
    }

    // Insert into DB
    $mysqli = connectdb();
    $stmt = $mysqli->prepare("INSERT INTO feedback (name, email, comment, rating) VALUES (?, ?, ?, ?)");
    
    if (!$stmt) {
        log_error("Prepare failed: " . $mysqli->error);
        jsAlertAndRedirect("Something went wrong. Try again later.", "feedback.html");
    }

    $stmt->bind_param("sssi", $name, $email, $comment, $rating);
    
    if ($stmt->execute()) {
        echo '<script>alert("Feedback submitted successfully!"); window.location="customer_dashboard.php";</script>';
    } else {
        log_error("Execute failed: " . $stmt->error);
        jsAlertAndGoBack("Failed to submit feedback.");
    }

    $stmt->close();
    $mysqli->close();
}

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

function log_error($message) {
    error_log("[" . date('Y-m-d H:i:s') . "] " . $message . "\n", 3, __DIR__ . '/error_log.txt');
}

function jsAlertAndGoBack($message) {
    echo "<script>alert('" . addslashes($message) . "'); window.history.back();</script>";
    exit();
}

function jsAlertAndRedirect($message, $location) {
    echo "<script>alert('" . addslashes($message) . "'); window.location='$location';</script>";
    exit();
}
?>
