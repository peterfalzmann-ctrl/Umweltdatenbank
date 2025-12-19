<?php
// Excel Liste der gefilterten Gefahrstoffe ausdrucken
session_start ();

require_once ('cl_prgeffilterexcel.php');
require_once ('cl_user.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');

$Ptext = '';
$bed = ' where s.geloescht = 0 ';
$startbed = ''; // bed;

$nor = ' and';

$user = new cl_user ();
$prgef = new cl_prgeffilterexcel ();

$PUser = $_SESSION ['MUser'];
if (isset ( $_POST ['senden'] )) {
	if ($_POST ['senden'] == KTlistedrucken2) {
		// die gefilterte Liste wird jetzt als Excel-Datei gedruckt
		$pr = new cl_prgeffilterexcel ();
		$pr->abtsuche = '';
		$pr->materialsuche = false;
		$pr->sorter = '';
		$pr->bed1 = '';
		
		if (isset ( $_POST ['Psstatus'] ) and ($_POST ['Psstatus'] != '0') ) {
			// Zustände, SDB älter als 3 Jahre == GELB, jünger als 3 Jahre grün, kein Datum ROT
			$Psstatus = $_POST ['Psstatus'];
			$warnalter = KDSDBAlter;
			$heute = date ( 'Y.m.d' );
			if ($Psstatus == 3) {
				// ROT (kein SDB vorhanden oder Datum = ''
				$bed1 = " s.standsdb = ''";
				$pr->status = 'Rot';
			}
			if ($Psstatus == 2) {
				// GELB d.h. SDB-Datum älter als heute - KDSDBALTER
				$bed1 = " date_format(concat(substring(s.standsdb,7,4), substring(s.standsdb,4,2) , substring(s.standsdb,1,2)),'%Y.%m.%d') < DATE_FORMAT(DATE_SUB('$heute', INTERVAL $warnalter YEAR),'%Y.%m.%d') ";
				$pr->status = 'Gelb';
			}
			if ($Psstatus == 1) {
				// GRÜN d,.h. SDB-Datum ist nicht älter als heute - KDSDBALTER
				$bed1 = " DATE_FORMAT(DATE_SUB('$heute', INTERVAL $warnalter YEAR),'%Y.%m.%d') <= date_format(concat(substring(s.standsdb,7,4), substring(s.standsdb,4,2) , substring(s.standsdb,1,2)),'%Y.%m.%d')  ";
				;
				$pr->status = 'Grün';
			}
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
		}
		
		if (isset ( $_POST ['Psname'] ) and ($_POST ['Psname'] != '')) {
			$pr->bed1 = " s.name like '%$_POST[Psname]%' ";
			$bed = bedingung ( $bed, $pr->bed1, $nor, $startbed );
		}
		
		if (isset ( $_POST ['Pswgk'] ) and ($_POST ['Pswgk'] != '99')) {
			$pr->bed1 = " wgk = '$_POST[Pswgk]' ";
			$bed = bedingung ( $bed, $pr->bed1, $nor, $startbed );
		}
		if (isset ( $_POST ['Pslagerkl'] ) and ($_POST ['Pslagerkl'] != '')) {
			$pr->bed1 = " s.lagerklasse like '%$_POST[Pslagerkl]%' ";
			$bed = bedingung ( $bed, $pr->bed1, $nor, $startbed );
		}
		if (isset ( $_POST ['Psaktiv'] ) and ($_POST ['Psaktiv'] != '5')) {
			$pr->bed1 = " s.aktiv = '$_POST[Psaktiv]' ";
			$bed = bedingung ( $bed, $pr->bed1, $nor, $startbed );
		}
		if (isset ( $_POST ['Psgefstoff'] ) and ($_POST ['Psgefstoff'] != '5')) {
			$pr->bed1 = " s.gefahrstoff = '$_POST[Psgefstoff]' ";
			$bed = bedingung ( $bed, $pr->bed1, $nor, $startbed );
		}
		if (isset ( $_POST ['Psarbmed'] ) and ($_POST ['Psarbmed'] != '5')) {
			$pr->bed1 = " s.arbmed = '$_POST[Psarbmed]' ";
			$bed = bedingung ( $bed, $pr->bed1, $nor, $startbed );
		}
		if (isset ( $_POST ['Psabt'] ) and ($_POST ['Psabt'] != '') ) {
			$pr->bed1 = " ab.nr = '$_POST[Psabt]' ";
			$Psabt = $_POST ['Psabt'];
			$Abteilungssuche = TRUE;
			if ($Psabt == 13) {
				// keine Auswahl
				$Abteilungssuche = FALSE;
				$pr->bed1 = "";
			}
			if ($Psabt == 'x') {
				// keiner Abteilung zugeordnet
				$Abteilungssuche = true;
				$pr->bed1 = " ag.gefstoff is NULL";
			}
			if ($Psabt == 'y') {
				// irgendeiner Abteilung zugeordnet
				$Abteilungssuche = true;
				$pr->bed1 = " ag.gefstoff is not NULL";
			}
			$pr->abtsuche = $Abteilungssuche;
			$bed = bedingung ( $bed, $pr->bed1, $nor, $startbed );
		}
		if (isset ( $_POST ['Psmatnr'] ) and ($_POST ['Psmatnr'] != '') and ($Abteilungssuche == FALSE)) {
			$Materialsuche = true;
			$pr->bed1 = " a.matnr like '%$_POST[Psmatnr]%' ";
			$bed = bedingung ( $bed, $pr->bed1, $nor, $startbed );
			$pr->materialsuche = $Materialsuche;
		}
		
		#echo $bed;
		$pr->bed = $bed;
		$pr->drucken ();
		$pr->dateizu();
		$Ptext = 'Liste wurde gedruckt';
	} else {
	}
}

require_once ('java.php');
require_once ('htmlcode1.php');
echo "<TITLE></TITLE>";
require_once ('htmlcode2.php');
echo "<div class='zeile'>&nbsp;</div>";

?>

</body>
