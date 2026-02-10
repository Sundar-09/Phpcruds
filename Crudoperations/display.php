<?php

include 'connect.php'?>



<!-- pop alert show is used -->
 <?php
if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') {
    echo "<script>alert('Deleted successfully');</script>";
}


?>


<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Crud Operations</title>
  </head>
  <body>

  <div class="container">

  <button class="btn btn-primary my-5"><a href="user.php" class="text-light">Add User</a></button>


  <table class="table">
  <thead>
    <tr>
      <th scope="col">SI no</th>
      <th scope="col">Name</th>
      <th scope="col">Email</th>
      <th scope="col">Mobile</th>
      <th scope="col">Password</th>
      <th scope="col">Operations</th>


    </tr>
  </thead>
  <tbody>


  <?php
  $sql="Select * from `cruds`";
  $result= mysqli_query($con,$sql);
  if($result){
    while($row=mysqli_fetch_assoc($result)){
        $id =$row['id'];
        $name =$row['name'];
        $email =$row['email'];
        $mobile =$row['mobile'];
        $password=$row['password'];

        echo '<tr>
          <th scope="row">'.$id.'</th>
          <td>'.$name.'</td>
          <td>'.$email.'</td>
          <td>'.$mobile.'.</td>
          <td>'.$password.'.</td>
          <td>
          <a href="update.php?updateid='.$id.'" class="btn btn-primary text-light">Update</a>
          <a href="delete.php?deleteid='.$id.'" class="btn btn-danger text-light">Delete</a>
          </td>
          </tr>';
      }

}

?>
</div>
</body>
</html>


