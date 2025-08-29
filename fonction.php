<?php 
 
 $con = mysqli_connect("localhost","root","","projectcc4") or die("Couldn't connect");
    if($con == false){
        die("connection Error:". mysqli_connect_error());
    }
?>