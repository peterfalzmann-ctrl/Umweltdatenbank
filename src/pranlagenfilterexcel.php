<?php
session_start ();
$_SESSION ['aktiv'] = 0; // aktiv immer wieder auf Startwert zurücksetzen

require_once ('cl_pranlfilterexcel.php');
require_once ('cl_user.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');

$Ptext = '';
$bed = ' where 1';
$startbed = ''; // bed;

$nor = ' and';
$bed1 = '';

$user = new cl_user ();
$pr = new cl_pranlfilterexcel ();

$PUser = $_SESSION ['MUser'];
if (isset ( $_POST ['senden'] )) {
	if ($_POST ['senden'] == KTlistedrucken2) {
		// die gefilterte Liste wird jetzt als Excel gedruckt
		$pr->sorter = $_POST ['Psorter'];
		$Pindex = $_POST['Pindex'];
		$Pauf = $_POST['Pauf'];
		$pr->sorter = $_POST ['Psorter'];
		if ($Pindex == 0) {
			$pr->sorter = " order by (gemarkung is NULL) asc, LPAD(gemarkung,5,'0') " . '' . $Pauf;
		}
		$pr->bez = $_POST ['Psbez'];
		$pr->awsv = $_POST ['Psawsv'];
		$pr->abt = $_POST ['Psabt'];
		$pr->geb = $_POST ['Psgeb'];
		$pr->gef = $_POST ['Psgef'];
		$pr->anr = $_POST ['Psanr'];
		$pr->atyp = $_POST ['Psatyp'];
		$pr->astatus = $_POST ['Psstatus'];
		$pr->bed1 = '';
		if (isset ( $_POST ['Psbez'] ) and ($_POST ['Psbez'] != '')) {
			$pr->bed1 = " a.bezeichnung like '%$_POST[Psbez]%' ";
			$bed = bedingung ( $bed, $pr->bed1, $nor, $startbed );
		}
		if (isset ( $_POST ['Psawsv'] ) and ($_POST ['Psawsv'] != 'alle')) {
			$pr->bed1 = " a.awsv = '$_POST[Psawsv]' ";
			$bed = bedingung ( $bed, $pr->bed1, $nor, $startbed );
		}
		if (isset ( $_POST ['Psabt'] ) and ($_POST ['Psabt'] != '13')) {
			$pr->bed1 = " a.abt = '$_POST[Psabt]' ";
			$bed = bedingung ( $bed, $pr->bed1, $nor, $startbed );
		}
		if (isset ( $_POST ['Psstatus'] ) and ($_POST ['Psstatus'] != '')) {
			$pr->bed1 = " a.anlagenstatus = '$_POST[Psstatus]' ";
			$bed = bedingung ( $bed, $pr->bed1, $nor, $startbed );
		}
		if (isset ( $_POST ['Psgeb'] ) and ($_POST ['Psgeb'] != '')) {
			$pr->bed1 = " a.gebaeude like '%$_POST[Psgeb]%' ";
			$bed = bedingung ( $bed, $pr->bed1, $nor, $startbed );
		}
		if (isset ( $_POST ['Psgef'] ) and ($_POST ['Psgef'] != '99')) {
			if ($_POST['Psgef'] == '') {
				$pr->bed1 = " a.gefstufe = '$_POST[Psgef]' or a.gefstufe is NULL";
			} else {
				$pr->bed1 = " a.gefstufe = '$_POST[Psgef]' ";
			}
			$bed = bedingung ( $bed, $pr->bed1, $nor, $startbed );
		}
		if (isset ( $_POST ['Psanr'] ) and ($_POST ['Psanr'] != '')) {
			$pr->bed1 = " a.anlnr like '%$_POST[Psanr]%' ";
			$bed = bedingung ( $bed, $pr->bed1, $nor, $startbed );
		}
		if (isset ( $_POST ['Psatyp'] ) and ($_POST ['Psatyp'] != '99')) {
			$pr->bed1 = " a.anlagenart = '$_POST[Psatyp]' ";
			$bed = bedingung ( $bed, $pr->bed1, $nor, $startbed );
		}
		$pr->bed = $bed;
		#echo $bed;
		#die();
		$pr->drucken ();
		$pr->dateizu();
	}
}

?>

