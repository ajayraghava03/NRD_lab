<?php

    if($_SERVER['REQUEST_METHOD']=='POST')
    {
        $nam=$_POST['person'];
        $pas=$_POST['pass'];

        $conn=mysqli_connect("localhost","root","","crud");
        $sql="INSERT INTO crud_test VALUES ('$nam', '$pas');";

        $x=mysqli_query($conn,$sql);
    }

?>