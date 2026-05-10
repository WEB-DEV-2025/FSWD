<?php 
    $conn = mysqli_connect("localhost", "root", "", "userdb"); 
    if (!$conn) { 
        die("Connection failed: " . mysqli_connect_error()); 
    } 
    
    if($_SERVER["REQUEST_METHOD"] == "POST") { 
        $dno = $_POST['dno']; 
        $sql = "SELECT * FROM PERS WHERE dno='$dno'"; 
        $result = mysqli_query($conn, $sql); 
        echo "<h2>Records for Department $dno</h2>"; 
        if(mysqli_num_rows($result) > 0) { 
            echo "<table border='1'> 
                <tr> 
                    <th>ID</th> 
                    <th>Name</th> 
                    <th>Department No</th> 
                </tr>"; 
            while($row = mysqli_fetch_assoc($result)) { 
                echo "
                    <tr> 
                        <td>".$row['id']."</td> 
                        <td>".$row['name']."</td> 
                        <td>".$row['dno']."</td> 
                    </tr>"; 
            } 
            echo "</table>"; 
        } 
        else { 
            echo "No records found!"; 
        } 
    } 
?>