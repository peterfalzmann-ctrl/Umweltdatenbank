<?php
// Abfälle
#session_start();
$_SESSION['aktiv'] = 1;
// equire_once ("A_M_abfaelleV.php");

require_once ("datum.php");
require_once ('cl_pdf_abfall1.php'); // Klasse laden
require_once ('cl_excel.php'); // Klasse laden

if (isset($_POST['awdatum'])) {
  $dat = new datum();
  if ($_POST['awdatum'] == '1') {
    // Auswertung aktuelle Jahr
    $d1 = date('Y') . '.01.01';
    $d2 = date('Y') . '.12.31';
  }
  if ($_POST['awdatum'] == '2') {
    $d1 = date('Y.m') . '.01';
    // Auswertung aktueller Monat
    $d2 = date('Y.m') . '.' . substr($dat->letzterTagMonat(date('Y'), date('m')), 0, 2);
  }
  if ($_POST['awdatum'] == '3') {
    // Auswertung Vormonat
    $vormo = substr($dat->Tagplus(date('Ym') . '01', - 1), 3, 2);
    $jahr = date ('Y');
    if ($vormo == 12 ) {
    	$jahr = date('Y') - 1;
    }
    $lttag = substr($dat->letzterTagMonat($jahr, $vormo), 0, 2);
    $d1 = $jahr . '.' . $vormo . '.01';
    $d2 = $jahr . '.' . $vormo . '.' . $lttag;
  }
  if ($_POST['awdatum'] == '4') {
    // Auswertung Vorjahr
    $d1 = (date('Y') - 1) . '.01.01';
    $d2 = (date('Y') - 1) . '.12.31';
  }
  if ($_POST['awdatum'] == '5') {
    // Auswertung Datumsbereich
    $d1 = $dat->sqldatum2($_POST['vondat']);
    $d2 = $dat->sqldatum2($_POST['bisdat']);
  }
  if ($_POST['awdatum'] == '6') {
    // Auswertung Datumsbereich
    $d1 = $dat->sqldatum2($_POST['vondat2']);
    $d2 = $dat->sqldatum2($_POST['bisdat2']);
    $druckexcel = new cl_excel('');
    $druckexcel->Einzelwerte = $_POST['Peinzelwerte'];
    $druckexcel->drucken($d1,$d2);
    $druckexcel->dateizu();
  }
  if ($_POST['awdatum'] == '20') {
  	// Auswertung Vorjahr
  	$d1 = (date('Y') - 1) . '.01.01';
  	$d2 = (date('Y') - 1) . '.12.31';
  	$druckexcel = new cl_excel('');
  	$druckexcel->drucken($d1,$d2);
  	$druckexcel->dateizu();
  }
  if ($_POST['awdatum'] == '21') {
  	// Auswertung aktuelles Jahr 
  	$d1 = date('Y') .  '.01.01';
  	$d2 = date('Y') .  '.12.31';
  	$druckexcel = new cl_excel('');
  	$druckexcel->drucken($d1,$d2);
  	$druckexcel->dateizu();
  }
  if ($_POST['awdatum'] == '22') {
  	$d1 = date('Y.m') . '.01';
  	// Auswertung aktueller Monat
  	$d2 = date('Y.m') . '.' . substr($dat->letzterTagMonat(date('Y'), date('m')), 0, 2);
  	$druckexcel = new cl_excel('');
  	$druckexcel->drucken($d1,$d2);
  	$druckexcel->dateizu();
  }
  if ($_POST['awdatum'] == '23') {
  	// Auswertung Vormonat
  	$vormo = substr($dat->Tagplus(date('Ym') . '01', - 1), 3, 2);
  	$jahr = date ('Y');
  	if ($vormo == 12 ) {
  		$jahr = date('Y') - 1;
  	}
  	$lttag = substr($dat->letzterTagMonat($jahr, $vormo), 0, 2);
  	$d1 = $jahr . '.' . $vormo . '.01';
  	$d2 = $jahr . '.' . $vormo . '.' . $lttag;
  	$druckexcel = new cl_excel('');
  	$druckexcel->drucken($d1,$d2);
  	$druckexcel->dateizu();
  }
  
}

if ($_POST['awdatum'] == '6') {
    
} else {
  $dok = new cl_pdf_abfall1($d1, $d2);
  $dok->drucken();
}
// cho "<br><br><br><br><br><br>ok";

?>

</body>


