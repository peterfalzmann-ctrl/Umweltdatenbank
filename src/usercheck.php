<?php
session_start();
require_once("cl_user.php");

$_SESSION['Mok'] = false;
if (!isset($_POST['PUser'])) {
  die();
}
else {
  $user = new cl_user();
  if ($user->OkUser($_POST['PUser'], $_POST['Ppw'])) {
  	 $user->setlogin($_POST['PUser']);
    $_SESSION['Mok'] = true;
    $_SESSION['MUser'] = $_POST['PUser'];
    Header ("Location: index2.php");
  }
  else {
    Header ("Location: index2.php?Ptext=Kein Zugang möglich");
  }
}

?>