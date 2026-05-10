<?php 
    setcookie("user", "Shalini", time() + 3600); // 1 hour 
    echo "Cookie has been set!"; 
    echo "<br><a href='getcookie.php'>Go to next page</a>"; 
?>