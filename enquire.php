<?php
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $first = $_POST['firstName'];
        $last = $_POST['lastName'];
        $email = $_POST['email'];
        $message = $_POST['message'];
        $submit = $_POST['submit'];


        $host = 'localhost';
        $user = 'root';
        $pass = '';
        $dbname = 'portfolio';

        $conn = mysqli_connect($host,$user,$pass,$dbname);
        $sql = "INSERT into contact(`first name`, `last name`, email, message) values('$first','$last','$email','$message')";

        mysqli_query($conn,$sql);
        header("Location: index.php");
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