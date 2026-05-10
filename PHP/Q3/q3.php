<?php session_start(); 
    if(isset($_SESSION['count'])) { 
        $_SESSION['count'] = $_SESSION['count'] + 1; 
    } else { 
        $_SESSION['count'] = 1; 
    } 
?> 

<!DOCTYPE html> 
<html> 
    <head> 
        <title>Page View Counter</title> 
    </head> 
    
    <body> 
        <h2>Page Views</h2> 
        <p> <?php 
                echo "You have visited this page " . $_SESSION['count'] . " times."; 
            ?>
        </p> 
    </body> 
</html>