<?php 
    if(isset($_COOKIE['last_visit'])) { 
        $last = $_COOKIE['last_visit']; 
        echo "Last visited on: " . $last . "<br>"; 
    } else { 
        echo "This is your first visit!<br>"; 
    } 
    date_default_timezone_set("Asia/Kolkata"); 
    $current = date("d-m-Y H:i:s"); 
    setcookie("last_visit", $current, time() + 86400); 
?> 

<!DOCTYPE html> 
<html> 
    <head> 
        <title>Last Visit</title> 
    </head> 
    <body> 
        <h2>Refresh or reopen this page to see last visit time</h2> 
    </body> 
</html>