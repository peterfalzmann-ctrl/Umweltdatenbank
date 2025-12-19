<?php
// Beförderer
session_start ();
$_SESSION ['aktiv'] = 3;
require_once ("A_M_abfaelle.php");

/* PHP und MySQL */
require_once ('cl_befoerderer.php'); // Klasse laden
require_once ('cl_user.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');

// der Benutzer stammt aus der Session
$PUser = $_SESSION ['MUser'];
$user = new cl_user ();
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$mRecht = 0;
$mRecht = substr ( $user->BAbfallstammdaten, 4, 1 ); // auf User-Tabelle zugreifen und Berechtigung lesen

$tabelle = 'befoerderer';
$tabkuerzel = "b";
$sorter = ' order by ' . $tabkuerzel . '.' . 'nummer'; // Sortierung einpflegen

$delta = 200;

$bed = ' where ';
$startbed = $bed;
$Pweg = 0;
$Pauf = ' asc';
// PSorter = 0;
$Pindex = 0;
$Ptext = '';

// hier stehen die Feldnamen für die Sortierung
$Pfeld = array (
		'name',
		'plz',
		'ort',
		'nummer',
		'zertifikat',
		'gueltig' 
);
$Maxfeld = sizeof ( $Pfeld ); // Maximale Anzahl der Felder in der Überschrift
                              // Hier stehen die Feldnamen für die Anzeige in der Überschrift
$Psortfeld = array (
		'a.name',
		'a.plz',
		'a.ort',
		'b.nummer',
		'b.zertifikat',
		'b.gueltig'
);

$Pueber = array (
		'Name',
		'Plz',
		'Ort',
		'Nr',
		'Zertifikat',
		'gültig' 
);

$Pdis = array (
		'',
		'',
		'',
		'',
		'',
		'' 
);

// Hier stehen die Formate für die einzelnen Felder
$Pformat = array (
		'ffeld300',
		'ffeld100',
		'ffeld300',
		'ffeld200',
		'ffeld300', 
		'ffeld200' 
);

$Pfsucher = array (
		'Psname',
		'Psplz',
		'Psort',
		'Psnr',
		'Pszertifikat',
		'Pgueltig' 
);
$Pfswert = array (
		'',
		'',
		'',
		'',
		'',
		'' 
);

// In diesem Feld wird die Anzeige für den Sortierungspfeil untergebracht
$Ppfeil = array (
		$Maxfeld 
);
for($i = 0; $i < $Maxfeld; $i ++) {
	$Ppfeil [$i] = ' ';
}

$user = new cl_user ();
$bef = new cl_befoerderer ();

$Ppfeil [0] = "<img src='./gifs/pfeiloben.jpg'></img>";
$stil = '';

// aus dem eigenen Modul aufgerufen
if (isset ( $_POST ['senden'] )) {
	$Pindex = $_POST ['Pindex'];
	$Ppfeilindex = $Pindex;
	
	$Pauf = $_POST ['Pauf'];
	$Ppfeil = array (
			$Maxfeld 
	);
	for($i = 0; $i <= $Maxfeld; $i ++) {
		$Ppfeil [$i] = ' ';
	}
	if ($Pauf == ' asc') {
		$Ppfeil [$Ppfeilindex] = "<img src='./gifs/pfeiloben.jpg'></img>";
	} else {
		$Ppfeil [$Ppfeilindex] = "<img src='./gifs/pfeilunten.jpg'></img>";
	}
	$sorter = ' order by ' . $Psortfeld [$Pindex] . '' . $Pauf;
	
	if (($_POST ['senden'] == 'loeschen')) {
		// cho "ich lösche: ", $Plfdnr;
		$Pzeit = $_POST ['Pzeit'];
		$Plfdnr = $_POST ['Plfdnr'];
		if ($bef->loescheSatz ( $Plfdnr, $Pzeit )) {
			$Ptext = "Datensatz erfolgreich gel&ouml;scht";
		}
	}
	if (($_POST ['senden'] == KTaktual)) {
		// Daten nur aktualisieren aktuelle Seite neu aufrufen
	}
	if (($_POST ['senden'] == KTneu)) {
		// neuen Datensatz anlegen (Nr. automatisch hochzählen, Benutzer und Zeitstempel dann editieren
		if ($bef->neu ( $PUser )) {
			$Pindex = 0;
			$Pfeilindex = 0;
			$Pauf = ' asc';
			$Ppfeil [$Ppfeilindex] = "<img src='./gifs/pfeiloben.jpg'></img>";
			$sorter = ' order by ' . $Psortfeld [$Pindex] . '' . $Pauf;
		}
	}
	if (($_POST ['senden'] == KTsuchen) or ($_POST ['senden'] == KTsort)) {
		$nor = ' and';
		$bed1 = '';
		$bed2 = '';
		$bed3 = '';
		$bed4 = '';
		$bed5 = '';
		if (isset ( $_POST ['Psname'] ) and ($_POST ['Psname'] != '')) {
			$bed1 = " a.name like '%$_POST[Psname]%' ";
			$Pfswert [0] = $_POST ['Psname'];
		}
		if (isset ( $_POST ['Psplz'] ) and ($_POST ['Psplz'] != '')) {
			$bed2 = " a.plz like '$_POST[Psplz]%' ";
			$Pfswert [1] = $_POST ['Psplz'];
		}
		if (isset ( $_POST ['Psort'] ) and ($_POST ['Psort'] != '')) {
			$bed3 = " a.ort like '%$_POST[Psort]%' ";
			$Pfswert [2] = $_POST ['Psort'];
		}
		if (isset ( $_POST ['Psnr'] ) and ($_POST ['Psnr'] != '')) {
			$bed4 = " b.nummer like '%$_POST[Psnr]%' ";
			$Pfswert [3] = $_POST ['Psnr'];
		}
		if (isset ( $_POST ['Pszertifikat'] ) and ($_POST ['Pszertifikat'] != '')) {
			$bed5 = " b.zertifikat like '%$_POST[Pszertifikat]%' ";
			$Pfswert [4] = $_POST ['Pszertifikat'];
		}
		$bed = bedingung ( $bed, $bed1, $nor, $startbed );
		$bed = bedingung ( $bed, $bed2, $nor, $startbed );
		$bed = bedingung ( $bed, $bed3, $nor, $startbed );
		$bed = bedingung ( $bed, $bed4, $nor, $startbed );
		$bed = bedingung ( $bed, $bed5, $nor, $startbed );
	}
	
	if (($_POST ['senden'] == KTsort)) {
		if ($Pauf == ' asc') {
			$Pauf = ' desc';
			$Ppfeil [$Ppfeilindex] = "<img src='./gifs/pfeilunten.jpg'></img>";
		} else {
			$Pauf = ' asc';
			$Ppfeil [$Ppfeilindex] = "<img src='./gifs/pfeiloben.jpg'></img>";
		}
		$sorter = ' order by ' . $Psortfeld [$Pindex] . '' . $Pauf;
	}
	if (($_POST ['senden'] == KTloeschen)) {
		$Pid = $_POST ['Pid'];
		$Pzeit = $_POST ['Pzeit'];
		if ($bef->loeschen ( $Pid, $Pzeit )) {
			// Beförderer gelöscht
		}
	}
}
if ($bed == $startbed) {
	$bed = $bed . ' 1';
}
$Pu = 0;

// # Anpassungen hier nötig
$bef->sql2 = "Select count(*) as 'Anzahl' from " . $tabelle . " " . $tabkuerzel . " 
		          Left join adressen as a on (b.befoerderer = a.id ) " . $bed;
$bef->sql2 = $bef->sql2 . " ";
$Anzahl = $bef->Anzahl ();

require_once ('java.php');

// Knopf für die Erzeugung eines neuen Datensatzes
echo "<div class='zeile0fix hellgrau'>";

if ($mRecht > KBerLesen) {
	echo "<div class='dform'><form method='POST' action='' target='_blank'></div>";
	echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	$text = KTneu;
	echo "<div class='ffeld150'><input type='submit' name='senden' value='$text'></input></form></div>";
}

// cho "<div class='ffeld150'>&nbsp;</div>";
echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
$text = KTaktual;
echo "<div class='ffeld300'><input type='submit' name='senden' value='$text'></input></form></div>";
echo "<div class='ffeld100'>Datensätze: </div>";
echo "<div class='ffeld100'>", $Anzahl, "</div>";

$farbe = '';
if ($Ptext != '') {
	$farbe = 'gruen';
}
echo "<div class='ffeld400 $farbe'>$Ptext</div>";
echo "</div>"; // Ende der Zeile

if ($bef->Suche ( $Pu, $delta, $bed, $sorter )) {
	$feldtype = 'text';
	echo "<div class='zeile1fix hellgrau'>";
	echo "<div class='ffeld100'>&nbsp;</div>";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	for($i = 0; $i < $Maxfeld; $i ++) {
		echo "<div class='$Pformat[$i]'><input name='$Pfsucher[$i]' value= '$Pfswert[$i]' size=''></input></div>";
	}
	$text = KTsuchen;
	echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
	echo "</div>";
	
	echo "<div class='zeile2fix hellgrau'>";
	echo "<div class='ffeld100'>&nbsp;</div>";
	$sorttext = KTsort;
	for($i = 0; $i < $Maxfeld; $i ++) {
		$text = $Pformat [$i] . ' fett';
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
		echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
		echo "<input type='hidden' name='Pindex'   value='$i'></input>";
		echo "<input type='hidden' name='$Pfsucher[0]'   value='$Pfswert[0]'></input>";
		echo "<input type='hidden' name='$Pfsucher[1]'   value='$Pfswert[1]'></input>";
		echo "<input type='hidden' name='$Pfsucher[2]'   value='$Pfswert[2]'></input>";
		echo "<input type='hidden' name='$Pfsucher[3]'   value='$Pfswert[3]'></input>";
		echo "<input type='hidden' name='$Pfsucher[4]'   value='$Pfswert[4]'></input>";
		echo "<input type='hidden' name='senden'   value='$sorttext'></input>";
		echo "<div class='$text'><input type='submit' $Pdis[$i] name='PSorter' value='$Pueber[$i]'></input>", $Ppfeil [$i], "</div></form>";
	}
	
	## Excelexport
	// Excel-Ausgabe
	echo "<div class='dform'><form method='POST' action='prbefexcel.php' target='_blank'></div>";
	echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
	echo "<input type='hidden' name='Pindex'  value='$Pindex'></input>";
	echo "<input type='hidden' name='Pauf'  value='$Pauf'></input>";
	echo "<input type='hidden' name='Psbez'   value='$Pfswert[1]'></input>";
	echo "<input type='hidden' name='Psawsv'   value='$Pfswert[2]'></input>";
	echo "<input type='hidden' name='Psabt'   value='$Pfswert[3]'></input>";
	$knopf = KTlistedrucken2;
	echo "<div class='ffeld80'><input type='submit' name='senden' value='$knopf'></input></form></div>";
	
	echo "</div>";
	
	echo "<div id='tabellenliste3'>";
	$z = 1;
	while ( $row = $bef->vsuche->fetch_assoc () ) {
		$farbe = zeilenfarbe ( $z );
		echo "<div class='zeile $farbe'>";
		$bgfarbe = statusfarbe ( $row ['status'] );
		$stil = "style='width:1.2em; height: 20px; font-size:10pt; $bgfarbe'";
		echo "<div class='ffeld100'><input type='text' name='' value='' $stil></input></div>";
		if ($mRecht > KBerLesen) {
			echo "<div class='dform'><form method='POST' action='A_M_abfaelle40.php' target='_blank'></div>";
			echo "<input type='hidden' name='Pid'   value='$row[id]'></input>";
		}
		for($i = 0; $i < $Maxfeld; $i ++) {
			echo "<div class='$Pformat[$i]'>&nbsp;", substr ( $row [$Pfeld [$i]], 0, 20 ), "</div>";
			// echo "<div class='$Pformat[$i]'>&nbsp;", $row [$Pfeld[$i] ], "</div>";
		}
		if ($mRecht > KBerLesen) {
			$text = KTbearb;
			echo "<div class='ffeld150'><input type='submit' name='senden' value='$text'></input></form></div>";
		}
		if ($mRecht > KBerAendern) {
			// Löschknopf
			$text = "Wollen Sie diesen Beförderer wirklich löschen?\\n" . $row ['name'];
			$abfrage = "onSubmit='return okabfrage(\"$text\")'";
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target='' $abfrage></div>";
			echo "<input type='hidden' name='Pid'   value='$row[id]'></input>";
			echo "<input type='hidden' name='Pzeit' value='$row[zeit]'></input>";
			echo "<input type='hidden' name='Pu'    value='$Pu'></input>";
			echo "<input type='hidden' name='Pauf'  value='$Pauf'></input>";
			echo "<input type='hidden' name='Pindex' value='$Pindex'></input>";
			$text = KTloeschen;
			echo "<div class='ffeld150'><input type='submit' name='senden' value='$text'></input></form></div>";
		}
		echo "</div>"; // Ende der Zeile
		$z ++;
	}
	echo "</div>";
} else {
	echo "<div class='zeile'>";
	echo "keine Daten gefunden</b>";
	echo "&nbsp;";
	echo "</div>";
	echo "<div class='dform'><form method='POST' action='zu.php' target=''></div>";
	echo "<br>";
	$vknopf = 'Fenster schließen';
	echo "<div class='zeibutt'><input type='submit' value='$vknopf'></form></div>";
	echo "<div class='cleaner'>&nbsp;</div>";
	echo "</div>";
}

?>

</body>


