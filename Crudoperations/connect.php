<!-- connect db -->


<?php

$con = new mysqli('localhost:3307','root', '','crudoperate');


if(!$con){
   die(mysli_error($con));
}


?>