<?php
/* PHP und MySQL */
session_start ();
$_SESSION ['aktiv'] = 1;
require_once ('A_M_gefahr.php');
require_once ('cl_stoffdaten.php');
require_once ('cl_prgeffilter.php');
require_once ('cl_user.php');

$PUser = $_SESSION ['MUser'];
$user = new cl_user ();
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$mRecht = 0;
$mRecht = substr ( $user->BGefahrstoffe, 1, 1 ); // Berchtigung aus den Gefahrstoffen ableiten

$aktiv = 1;
if (isset ( $_SESSION ['aktiv'] )) {
	$aktiv = $_SESSION ['aktiv'];
}

$delta = 100;
$farbe = 'hellblau';
$KTitel = 'Analyse';

$Pweg = 0;
$bed = ' where 1 and d.geloescht = 0 ';
$startbed = ''; // bed;

$Pindex = 0;
$Ptext = '';
$Psucher = 0;  //  
$Psghs = '';   // GHS-Symbol suchen
$Pscas = '';   // CAS-Nr. suchen
$Psinhalt = '';  // Inhaltsstoff suchen

$Pshsatz = '';  // H-Satz suchen
$Pexecute = false;

$bed1 = '';

// hier stehen die Feldnamen f�r die Sortierung
$Pfeld = array (
		'name',
		'materialnr',
		'wgk',
		'lagerklasse' 
);
$Maxfeld = sizeof ( $Pfeld ); // Maximale Anzahl der Felder in der �berschrift
                              
// Hier stehen die Feldnamen f�r die Anzeige in der �berschrift
$Pueber = array (
		'Artikel',
		'Mat.-Nr.',
		'WGK',
		'Lagerklasse' 
);

$Pdis = array (
		'',
		'',
		'',
		'' 
);

// Hier stehen die Formate f�r die einzelnen Felder
$Pformat = array (
		'ffeld600',
		'ffeld100',
		'ffeld100',
		'ffeld150' 
);

// In diesem Feld wird die Anzeige f�r den Sortierungspfeil untergebracht
$Ppfeil = array (
		$Maxfeld 
);
for($i = 0; $i <= $Maxfeld; $i ++) {
	$Ppfeil [$i] = ' ';
}

$stoff = new cl_stoffdaten ();

$Pauf = ' asc';
$sorter = ' order by d.name asc';
$Ppfeil [$Pindex] = "<img src='pfeiloben.jpg'></img>";
$Menuename = 'A_M_gefahr10.php';

// aus dem eigenen Modul aufgerufen
if (isset ( $_POST ['senden'] )) {
	$Pindex = $_POST ['Pindex'];
	$Psucher = $_POST['Psucher'];
	$Ppfeilindex = $Pindex;
	$Pauf = $_POST ['Pauf'];
	$Ppfeil = array (
			$Maxfeld 
	);
	for($i = 0; $i <= $Maxfeld; $i ++) {
		$Ppfeil [$i] = ' ';
	}
	if ($Pauf == ' asc') {
		$Ppfeil [$Ppfeilindex] = "<img src='pfeiloben.jpg'></img>";
	} else {
		$Ppfeil [$Ppfeilindex] = "<img src='pfeilunten.jpg'></img>";
	}
	$sorter = ' order by ' . $Pfeld [$Pindex] . '' . $Pauf;
	
	if (($_POST ['senden'] == KTsuchen) or ($_POST ['senden'] == KTsort) or ($_POST ['senden'] == KTaktual) or 
	     ($_POST ['senden'] == KNSeite) or ($_POST ['senden'] == KVSeite) or ($_POST ['senden'] == KESeite) or 
	     ($_POST ['senden'] == KLSeite) or ($_POST ['senden'] == KTlistedrucken)) {
		$nor = ' and';
		$bed1 = '';
		if (isset ( $_POST ['Pshsatz'] ) and ($_POST ['Pshsatz'] != '') and ($_POST ['Psucher'] == 1)) {
			$Pshsatz = $_POST ['Pshsatz'];
			$Psghs = '';
			$Pscas = '';
			$bed1 = " h.satz LIKE concat('%',$Pshsatz,'%')";
			$Pexecute = true;
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
		}
		
		if (isset ( $_POST ['Psghs'] ) and ($_POST ['Psghs'] != '') and ($_POST ['Psucher'] == 2)) {
			$Psghs = $_POST ['Psghs'];
			$Pshsatz = '';
			$Pscas   = '';
			$bed1 = " h.bezeichnung = '$Psghs'";
			$Pexecute = true;
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
		}
		if (isset ( $_POST ['Pscas'] ) and ($_POST ['Pscas'] != '') and ($_POST ['Psucher'] == 3)) {
			$Pscas  = $_POST ['Pscas'];
			$Psinhalt  = '';
			$Pshsatz = '';
			$Psghs   = '';
			if ($Pscas <> '' ) {
		   	$bed1 = " h.cas LIKE concat('%',$Pscas,'%')";
			} 
			$Pexecute = true;
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
		}
		if (isset ( $_POST ['Psinhalt'] ) and ($_POST ['Psinhalt'] != '') and ($_POST ['Psucher'] == 3)) {
			$Pscas  = '';
			$Psinhalt  = $_POST ['Psinhalt'];
			$Pshsatz = '';
			$Psghs   = '';
			if ($Psinhalt <> '' ) {
				$bed1 = " h.name LIKE concat('%$Psinhalt%')";
			}
			$Pexecute = true;
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
		}
	}
	
	if (($_POST ['Psucher'] == 1)) { // Suche nach den H-Sätzen
		$Menuename = 'A_M_gefahr20.php';
		$sqlcountsaetze = "Select count(*) as 'Anzahl'
		              FROM tab_saetzeh as h
					     left join stoffdatenhsaetze as s on h.nr = s.hsatz
					     left join stoffdaten as d on s.stoffid = d.id ";
		
		$sqlsaetze = "SELECT h.nr, h.satz, s.stoffid, d.name, d.wgk, d.lagerklasse, d.materialnr
					FROM tab_saetzeh as h
					left join stoffdatenhsaetze as s on h.nr = s.hsatz
					left join stoffdaten as d on s.stoffid = d.id ";
	}
	if (($_POST ['Psucher'] == 2)) { // Suche nach den GHS-Symbole
		$Menuename = 'A_M_gefahr20.php';
		$sqlcountsaetze = "Select count(*) as 'Anzahl'
		              FROM tab_saetzegefkz as h
					     left join stoffdatengefkz as s on h.nr = s.hsatz
					     left join stoffdaten as d on s.stoffid = d.id ";
		
		$sqlsaetze = "SELECT h.nr, h.bezeichnung, s.stoffid, d.name, d.wgk, d.lagerklasse, d.materialnr
					FROM tab_saetzegefkz as h
					left join stoffdatengefkz as s on h.nr = s.hsatz
					left join stoffdaten as d on s.stoffid = d.id ";
	}
	if (($_POST ['Psucher'] == 3)) { // Suche nach den Inhaltsstoffen / CAS
		$Menuename = 'A_M_gefahr30.php';
		
		$sqlcountsaetze = "Select count(*) as 'Anzahl'
		              FROM tab_gef_inhalt as h
					     left join stoffdatencas as s on h.cas = s.cas
					     left join stoffdaten as d on s.stoffid = d.id ";
	
		$sqlsaetze = "SELECT h.cas as 'nr', h.name as 'bezeichnung', s.stoffid, d.name, d.wgk, d.lagerklasse, d.materialnr
					FROM tab_gef_inhalt as h
					left join stoffdatencas as s on h.cas = s.cas
					left join stoffdaten as d on s.stoffid = d.id ";
	}
	if (($_POST ['senden'] == KTaktual)) {
		// Daten nur aktualisieren aktuelle Seite neu aufrufen
		$sorter = $_POST ['Psorter'];
	}
	
	if (($_POST ['senden'] == KTsort)) {
		if ($Pauf == ' asc') {
			$Pauf = ' desc';
			$Ppfeil [$Ppfeilindex] = "<img src='pfeilunten.jpg'></img>";
		} else {
			$Pauf = ' asc';
			$Ppfeil [$Ppfeilindex] = "<img src='pfeiloben.jpg'></img>";
		}
		$sorter = ' order by ' . $Pfeld [$Pindex] . '' . $Pauf;
	}
}

if (! isset ( $_POST ['Pu'] )) {
	$Pu = 0;
} else {
	$Pu = $_POST ['Pu'];
}
if (isset ( $_POST ['senden'] )) {
	$Pweg = blaettern ( $_POST ['senden'] );
}

require_once ('java.php');

$Anzahl = 0;

if ($Pexecute) {
	$stoff->sql2 = $sqlcountsaetze . $bed;
	$stoff->sql2 = $stoff->sql2 . " ";
	#echo "<br><br><br><br><br><br><br><br><br>",$stoff->sql2;
	
	$sql = $sqlsaetze . $bed . $sorter . " Limit " . $Pu . ", " . $delta;
	#echo "<br><br><br><br><br><br><br><br><br><br><br><br><br><br>", $stoff->sql2;
	#echo "<br><br>", $sql;
	if (($stoff->sqlausf ( $sql ))) {
		$eSaktiv = '';
		$vSaktiv = '';
		$nSaktiv = '';
		$lSaktiv = '';
		
		$Anzahl = $stoff->Anzahl ();
		$Pu = umschalter ( $Pweg, $Pu, $delta, $Anzahl );
		
		// Knöpfe aktivieren oder nicht aktiv setzen
		if (($Pu + $delta) >= $Anzahl) {
			$nSaktiv = 'disabled';
			$lSaktiv = 'disabled';
		}
		if (($Pu - $delta) < 0) {
			$vSaktiv = 'disabled';
		}
		if ($Anzahl <= $delta) {
			$eSaktiv = 'disabled';
			$lSaktiv = 'disabled';
		}
		if ($Pu == 0) {
			$eSaktiv = 'disabled';
		}
	} else {
		echo "<div class='zeile'>";
		echo "keine Daten gefunden</b>";
		echo "&nbsp;";
		echo "</div>";
		echo "<div class='dform'><form method='POST' action='zu.php' target=''></div>";
		echo "<br>";
		$vknopf = 'Fenster schliessen';
		echo "<div class='zeibutt'><input type='submit' value='$vknopf'></form></div>";
		echo "<div class='cleaner'>&nbsp;</div>";
		echo "</div>";
	}
}

$feldtype = 'text';
echo "<div class='zeile0fix hellgrau'>";
echo "<div class='ffeld50'>&nbsp;</div>";
echo "<div class='ffeld200'>Datensätze: ", $Anzahl, "</div>";
echo "<div class='ffeld50'>&nbsp;</div>";

$Seiten = ceil ( $Anzahl / $delta ) + 1;
if ($Seiten > 1) {
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pu'        value='$Pu'></input>";
	echo "<input type='hidden' name='Pindex'    value='$Pindex'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pshsatz'  value='$Pshsatz'></input>";
   echo "<input type='hidden' name='Psghs'    value='$Psghs'></input>";
   echo "<input type='hidden' name='Pscas'    value='$Pscas'></input>";
   echo "<input type='hidden' name='Psinhalt' value='$Psinhalt'></input>";
	echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
	echo "<input type='hidden' name='Psucher'   value='$Psucher'></input>";
	echo "<input type='hidden' name='Pbed'     value='$bed'></input>";
	$text = KESeite;
	echo "<div class='ffeld120'><input type='submit' name='senden' $eSaktiv value='$text'></input></div>";
	$text = KVSeite;
	echo "<div class='ffeld120'><input type='submit' name='senden' $vSaktiv value='$text'></input></div>";
	$text = KNSeite;
	echo "<div class='ffeld120'><input type='submit' name='senden' $nSaktiv value='$text'></input></div>";
	$text = KLSeite;
	echo "<div class='ffeld120'><input type='submit' name='senden' $lSaktiv value='$text'></input></form></div>";
	
	echo "<div class='ffeld200'>Seite: ", sprintf ( '%01.0d', ceil ( $Pu / $delta ) + 1 ), " von ", sprintf ( '%01.0d', ($Anzahl / $delta) + 1 );
	echo "</div>";
}
echo "</div>"; // Ende der Zeile
               
// Such- und Filterkriterien
echo "<div class='zeile1fix hellgrau'>";

echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
echo "<input type='hidden' name='Pu'        value='$Pu'></input>";
echo "<input type='hidden' name='Pauf'      value='$Pauf'></input>";
echo "<input type='hidden' name='Pindex'    value='$Pindex'></input>";
echo "<input type='hidden' name='Psghs'     value=''></input>";
echo "<input type='hidden' name='Pshsatz'   value=''></input>";
echo "<input type='hidden' name='Psucher'   value='3'></input>";
echo "<input type='hidden' name='Psorter'   value='$sorter'></input>";
echo "<div class='ffeld100'>CAS-Nr:</div>"; // Stoffname
echo "<div class='ffeld100'><input name='Pscas' value='$Pscas' size='10'></input></div>"; // String im CAS-Nr
echo "<div class='ffeld150'><input name='Psinhalt' value='$Psinhalt' size='20'></input></div>"; // String im CAS-Nr
$text = KTsuchen;
echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
#echo "</form>";

echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
echo "<input type='hidden' name='Pu'        value='$Pu'></input>";
echo "<input type='hidden' name='Pauf'      value='$Pauf'></input>";
echo "<input type='hidden' name='Pindex'    value='$Pindex'></input>";
echo "<input type='hidden' name='Psucher'   value='1'></input>";
echo "<input type='hidden' name='Psghs'     value=''></input>";
echo "<input type='hidden' name='Pscas'     value=''></input>";
echo "<input type='hidden' name='Psinhalt'  value='$Psinhalt'></input>";
echo "<input type='hidden' name='Psorter'   value='$sorter'></input>";
echo "<div class='ffeld100'>H-Sätze:</div>"; // Stoffname
echo "<div class='ffeld100'><input name='Pshsatz' value='$Pshsatz' size='10'></input></div>"; // String im HSatz
$text = KTsuchen;
echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";

if ($stoff->holealleghs ()) {   // Alle GHS-Kennzeichen
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pu'        value='$Pu'></input>";
	echo "<input type='hidden' name='Pauf'      value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'    value='$Pindex'></input>";
	echo "<input type='hidden' name='Psucher'   value='2'></input>";
	echo "<input type='hidden' name='Pshsatz'   value=''></input>";
	echo "<input type='hidden' name='Pscas'     value=''></input>";
	echo "<input type='hidden' name='Psinhalt'  value='$Psinhalt'></input>";
	echo "<input type='hidden' name='Psorter'   value='$sorter'></input>";
	echo "<div class='ffeld200'>GHS-Symbole:</div>";
	#echo "<br><br><br><br><br><br><br><br><br>";
	echo "<div class='ffeld200'>";
	echo "<select name='Psghs' size = 1>";
	echo "<option value=''>keine Auswahl</option>";
	while ( $rowghs = $stoff->ghssuche->fetch_assoc () ) {
		if ($Psghs == $rowghs ['bez']) {
			echo "<option selected value='$rowghs[bez]'>", $rowghs ['bez'], "</option>";
		} else {
			echo "<option value='$rowghs[bez]'>", $rowghs ['bez'], "</option>";
		}
	}
	echo "</select></div>";
	$text = KTsuchen;#
	echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
}
#echo "<div class='ffeld100'><input name='Psghs'  value='$Psghs' size='10'></input></div>"; // String im HSatz

// gefilterte Daten drucken ==> Liste drucken
echo "<div class='dform'><form method='POST' action='prgeffilter2.php' target='_blank'></div>";
echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
echo "<input type='hidden' name='Pbed'     value='$bed'></input>";
echo "<input type='hidden' name='Pshsatz'  value='$Pshsatz'></input>";
echo "<input type='hidden' name='Psghs'    value='$Psghs'></input>";
echo "<input type='hidden' name='Pscas'    value='$Pscas'></input>";
echo "<input type='hidden' name='Psinhalt' value='$Psinhalt'></input>";
echo "<input type='hidden' name='Psucher'  value='$Psucher'></input>";
$knopf = KTlistedrucken2;
echo "<div class='ffeld200'><input type='submit' name='senden' value='$knopf'></input></form></div>";


echo "</div>";

// Sortierkriterien
echo "<div class='zeile2fix hellgrau'>";
$sorttext = KTsort;
for($i = 0; $i < $Maxfeld; $i ++) {
	$text = $Pformat [$i] . ' fett';
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'   value='$i'></input>";
	echo "<input type='hidden' name='Pbed'     value='$bed'></input>";
	echo "<input type='hidden' name='Psghs'    value='$Psghs'></input>";
	echo "<input type='hidden' name='Pshsatz'  value='$Pshsatz'></input>";
	echo "<input type='hidden' name='Psucher'   value='$Psucher'></input>";
	echo "<input type='hidden' name='Pscas'    value='$Pscas'></input>";
	echo "<input type='hidden' name='Psinhalt' value='$Psinhalt'></input>";
	echo "<input type='hidden' name='senden'   value='$sorttext'></input>";
	echo "<div class='$text'><input type='submit' $Pdis[$i] name='PSorter' value='$Pueber[$i]'></input>", $Ppfeil [$i], "</form></div>";
}
echo "</div>"; // Ende der Zeile
echo "<a name='oben'></a>";
echo "<div id='tabellenliste3'>";
$z = 1;
if ($Pexecute) {
	while ( $row = $stoff->ressql->fetch_assoc () ) {
		$zeifarb = zeilenfarbe ( $z );
		echo "<div class='zeile $zeifarb'>";
		if ($mRecht >= KBerLesen) {
			echo "<div class='dform'><form method='POST' action='$Menuename' target='_blank'></div>";
			$wert = $row ['stoffid'];
			echo "<input type='hidden' name='Pid' value='$wert'></input>";
		}
		for($i = 0; $i < ($Maxfeld); $i ++) {
			echo "<div class='$Pformat[$i]'>&nbsp;", substr ( $row [$Pfeld [$i]], 0, 50 ), "</div>";
		}
		$i ++;
		if ($mRecht >= KBerLesen) {
			$text = 'bearbeiten';
			echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
		}
		echo "</div>"; // Ende der Zeile
		$z ++;
	}
	if ($z > KTSeitenlaenge) {
		echo "<div class='zeile $zeifarb'>";
		echo "<div class='ffeld100'><a class='knopf' href='#oben'>Oben</a><a name='unten'></a></div>";
		echo "</div>";
	}
}
echo "</div>";

?>

<script langauge="JavaScript">parent.frames["menue"].location.href="menue.php?senden=1";</script>
</body>
