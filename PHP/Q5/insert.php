<?php 
    $conn = new mysqli("localhost", "root", "", "library"); 
    if ($conn->connect_error) { 
        die("Connection failed: " . $conn->connect_error); 
    }
    $acc = $_POST['acc']; 
    $title = $_POST['title']; 
    $authors = $_POST['authors']; 
    $edition = $_POST['edition']; 
    $publisher = $_POST['publisher']; 
    
    $sql = "INSERT INTO books VALUES ('$acc', '$title', '$authors', '$edition', '$publisher')"; 
    if ($conn->query($sql) === TRUE) { 
        echo "Book added successfully! <a href='index.html'>Go Back</a>"; 
    } else { 
        echo "Error: " . $conn->error; 
    }
    $conn->close(); 
?>