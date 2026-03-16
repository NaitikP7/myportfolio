<?php
// Security: Prevent direct access
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Input validation and sanitization
    $firstName = isset($_POST['firstName']) ? htmlspecialchars(trim($_POST['firstName']), ENT_QUOTES, 'UTF-8') : '';
    $lastName = isset($_POST['lastName']) ? htmlspecialchars(trim($_POST['lastName']), ENT_QUOTES, 'UTF-8') : '';
    $email = isset($_POST['email']) ? htmlspecialchars(trim($_POST['email']), ENT_QUOTES, 'UTF-8') : '';
    $message = isset($_POST['message']) ? htmlspecialchars(trim($_POST['message']), ENT_QUOTES, 'UTF-8') : '';

    // Validate inputs
    if (empty($firstName) || empty($lastName) || empty($email) || empty($message)) {
        die('All fields are required.');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die('Invalid email address.');
    }

    // Database configuration
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $dbname = 'portfolio';

    // Create connection
    $conn = mysqli_connect($host, $user, $pass, $dbname);

    // Check connection
    if (!$conn) {
        die('Connection failed: ' . mysqli_connect_error());
    }

    // Set charset to utf8mb4 for better security
    mysqli_set_charset($conn, 'utf8mb4');

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare('INSERT INTO contact(`first name`, `last name`, email, message) VALUES(?, ?, ?, ?)');

    if (!$stmt) {
        die('Prepare failed: ' . $conn->error);
    }

    // Bind parameters
    $stmt->bind_param('ssss', $firstName, $lastName, $email, $message);

    // Execute statement
    if ($stmt->execute()) {
        $stmt->close();
        mysqli_close($conn);
        // Redirect on success
        header('Location: index.php');
        exit();
    } else {
        die('Execute failed: ' . $stmt->error);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>