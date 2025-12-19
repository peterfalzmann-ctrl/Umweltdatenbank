
<?php
session_start ();
$_SESSION ['aktiv'] = 0; // aktiv immer wieder auf Startwert zurücksetzen

require_once ('cl_prentsorgerexcel.php');
require_once ('cl_user.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');

$Ptext = '';
$bed = ' where 1';
$startbed = ''; // bed;

$nor = ' and';
$bed1 = '';

$user = new cl_user ();
$pr = new cl_prentsorgerexcel ();

$PUser = $_SESSION ['MUser'];
if (isset ( $_POST ['senden'] )) {
	if ($_POST ['senden'] == KTlistedrucken2) {
		// die gefilterte Liste wird jetzt als Excel gedruckt
		#$Pindex = $_POST ['Pindex'];
		#$Pauf   = $_POST ['Pauf'];
		#$sorter = ' order by ' . ' ' . $Psortfeld [$Pindex] . '' . $Pauf;
		#$pr->sorter = $_POST ['Psorter'];
		
		$Pindex = $_POST['Pindex'];
		$Pauf   = $_POST['Pauf'];
		$pr->sorter = $_POST ['Psorter'];
		
		$pr->drucken ();
		$pr->dateizu();
	}
}

?>

