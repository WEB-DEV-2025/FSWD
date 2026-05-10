<?php 
    $conn = mysqli_connect("localhost", "root", "", "userdb"); 
    if (!$conn) { 
        die("Connection failed: " . mysqli_connect_error()); 
    } 
    
    if($_SERVER["REQUEST_METHOD"] == "POST") { 
        $userid = $_POST['userid']; 
        $password = $_POST['password']; 
        $sql = "SELECT * FROM users WHERE userid='$userid' AND password='$password'"; 
        $result = mysqli_query($conn, $sql); 
    
        if(mysqli_num_rows($result) > 0) { 
            header("Location: welcome.php"); 
            exit(); 
        } else { 
            echo "Invalid User ID or Password!"; 
        } 
    } 
?> 