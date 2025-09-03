<?php
session_start();
include_once('../connection.php');
if(isset($_SESSION['Admin'])&& $_SESSION['Admin']=='true')
 {
$_SESSION['Admin']=false;

mysqli_close($connection);
session_destroy();
echo "<script>window.location.replace('../Login.php?user_type=Admin');</script>";
}
?>