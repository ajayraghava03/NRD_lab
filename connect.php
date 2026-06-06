<?php
    $username=$_POST['Username'];
    $password=$_POST['password'];

    // connection
    $conn = new mysqli('localhost','root','','login');
    if ($conn->connect_error){
        die('Connection failed' : '.$conn->connect_error');
    }
    else{
        $stmt = $conn->prepare("insert into login(Username,password)values(?,?)");
        $stmt->bind_param("si",$Username,$password);
        $stmt->execute();
        echo "login successfully";
        $stmt->close();
        $conn->close();
    }
?>