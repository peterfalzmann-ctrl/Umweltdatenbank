<?php
// Excel Liste der gefilterten Gefahrstoffe ausdrucken
session_start ();

require_once ('cl_prgeffilterexcel2.php');
require_once ('cl_user.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');

$Ptext = '';
$bed = ' where s.geloescht = 0 ';
$startbed = ''; // bed;

$select0 = "SELECT";
$select1 = "h.cas as 'cas', h.name as 'bezeichnung',";
$select2 = "             c.stoffid,  
		                   s.id as 'id',
				             s.name as 'name',
				             s.gefahrstoff as 'gefstoff',
				             s.erstehilfe as 'erstehilfe',
				             s.materialnr as 'matnr',
				             s.bez as 'bez',
				             s.wgk as 'wgk',
				             s.lagerklasse as 'lagerklasse',
				             s.lieferant as 'lieferant',
				             s.liefnr as 'liefnr',
				             s.unnr,
				             s.standsdb as 'sdb',
				             date_format(concat(substring(s.standsdb,7,4), substring(s.standsdb,4,2) , substring(s.standsdb,1,2)),'%Y.%m.%d') as 'standsdbsql',
				             if(s.aktiv=1,'ja','nein') as 'aktiv',
				             s.aktiv as 'numaktiv',
				             if(s.gefahrstoff=1,'ja','nein') as 'gefstoff2',
				             s.zeitstempel as zeit";

$welchetab = "FROM tab_gef_inhalt as h
					left join stoffdatencas as c on h.cas = c.cas
					left join stoffdaten as s on c.stoffid = s.id ";

$nor = ' and';

$user = new cl_user ();
$PUser = $_SESSION ['MUser'];

if (isset ( $_POST ['senden'] )) {
	if ($_POST ['senden'] == KTlistedrucken2) {
		// die gefilterte Liste wird jetzt als Excel-Datei gedruckt
		$pr = new cl_prgeffilterexcel2 ();
		$pr->sorter = '';
		$pr->bed1 = '';
		if (isset ( $_POST ['Pscas'] ) and ($_POST ['Pscas'] != '') ) {
			$Pscas  = $_POST ['Pscas'];
			$bed1 = " h.cas LIKE concat('%',$Pscas,'%')";
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
			$pr->spalte1 = TRUE;
		}
		if (isset ( $_POST ['Psinhalt'] ) and ($_POST ['Psinhalt'] != '') ) {
			$Psinhalt  = $_POST ['Psinhalt'];
			$bed1 = " h.name LIKE concat('%$Psinhalt%')";
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
			$pr->spalte1 = TRUE;
		}
		if (isset ( $_POST ['Pshsatz'] ) and ($_POST ['Pshsatz'] != '') ) {
			$Pshsatz = $_POST ['Pshsatz'];
			$select1= "h.nr as 'cas', h.satz as 'bezeichnung',";
			$bed1 = " h.satz LIKE concat('%',$Pshsatz,'%')";
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
			$welchetab  = "FROM tab_saetzeh as h
					left join stoffdatenhsaetze as c on h.nr = c.hsatz
					left join stoffdaten as s on c.stoffid = s.id ";
			$pr->spalte1 = FALSE;
		}

		if (isset ( $_POST ['Psghs'] ) and ($_POST ['Psghs'] != '') ) {
         $Psghs = $_POST['Psghs'];
			$select1 = "h.nr as 'cas', h.bezeichnung as 'bezeichnung',";
			$bed1 = " h.bezeichnung = '$Psghs'";
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
			$welchetab = "FROM tab_saetzegefkz as h
					left join stoffdatengefkz as c on h.nr = c.hsatz
					left join stoffdaten as s on c.stoffid = s.id ";
			$pr->spalte1 = FALSE;
		}
		$pr->bed = $bed;
		$pr->sql = $select0 . " " . $select1 . " " . $select2 . " " . $welchetab ;
		#echo "<br>", $welchetab , "<br>";
		#echo $pr->sql , " ", $pr->bed;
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
