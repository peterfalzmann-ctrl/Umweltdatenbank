<?php
// Auswertungen der Anlagen
require_once ("datum.php");
require_once ('cl_excelanlagen.php'); // Klasse laden

if (isset($_POST['awdatum'])) {
  $dat = new datum();
  if ($_POST['awdatum'] == '1') {
    // Auswertung Datumsbereich
    $d1 = $dat->sqldatum2($_POST['vondat']);
    $d2 = $dat->sqldatum2($_POST['bisdat']);
    $druckexcel = new cl_excelanlagen('');
    $druckexcel->drucken($d1,$d2);
    $druckexcel->dateizu();
  }
}
?>

