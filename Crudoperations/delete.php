<?php

include 'connect.php';

if(isset($_GET['deleteid'])){
    $id=$_GET['deleteid'];



    $sql = "delete from `cruds` where id=$id";
    
  $result=mysqli_query($con,$sql);
  if($result){
    // echo "delete succesuflly";

    header('location:display.php?msg=deleted');// pop meassage show...
    exit();

  }else{
    die(mysqli_error($con));
  }





}

?>