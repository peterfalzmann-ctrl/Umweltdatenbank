<?php
session_start ();
$_SESSION ['aktiv'] = 0; // aktiv immer wieder auf Startwert zurücksetzen

require_once ('cl_prabtanlagenexcel.php');
require_once ('cl_user.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');

$Ptext = '';
$bed = ' where 1';
$startbed = ''; // bed;

$nor = ' and';
$bed1 = '';

$user = new cl_user ();
$pr = new cl_prabtanlagenexcel ();

$PUser = $_SESSION ['MUser'];
if (isset ( $_POST ['senden'] )) {
	if ($_POST ['senden'] == KTAnlagenStruktur) {
		// die gefilterte Liste wird jetzt als Excel gedruckt
		$pr->abt = $_POST ['Psabt'];
		$pr->drucken ();
		$pr->dateizu();
	}
}

?>
