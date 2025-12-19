<?php
// Adressen
session_start ();
$_SESSION ['aktiv'] = 2;
require_once ("A_M_verw.php");

/* PHP und MySQL */
require_once ('cl_adressen.php'); // Klasse laden
require_once ('cl_user.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');

$user = new cl_user ();
// der Benutzer stammt aus der Session
$PUser = $_SESSION ['MUser'];
$user = new cl_user ();
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$mRecht = 0;
$mRecht = substr ( $user->BVerwaltung, 3, 1 ); // auf User-Tabelle zugreifen und Berechtigung lesen

$tabelle = 'adressen';
$tabkuerzel = "";
$sorter = ' order by name '; // Sortierung einpflegen

$delta = 1500;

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
		'strasse',
		'plz',
		'ort' 
);
$Maxfeld = sizeof ( $Pfeld ); // Maximale Anzahl der Felder in der Überschrift
                              // Hier stehen die Feldnamen für die Anzeige in der Überschrift
$Pueber = array (
		'Name',
		'Strasse',
		'Plz',
		'Ort' 
);

$Pdis = array (
		'',
		'',
		'',
		'' 
);
$Pfsucher = array (
		'Psname',
		'Psstrasse',
		'Psplz',
		'Psort' 
);
$Pfswert = array (
		'',
		'',
		'',
		'' 
);

// Hier stehen die Formate für die einzelnen Felder
$Pformat = array (
		'ffeld500',
		'ffeld300',
		'ffeld200',
		'ffeld400' 
);

// In diesem Feld wird die Anzeige für den Sortierungspfeil untergebracht
$Ppfeil = array (
		$Maxfeld 
);
for($i = 0; $i < $Maxfeld; $i ++) {
	$Ppfeil [$i] = ' ';
}

$adr = new cl_adressen ();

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
	$sorter = ' order by ' . $tabkuerzel . '' . $Pfeld [$Pindex] . '' . $Pauf;
	if (($_POST ['senden'] == KTsuchen) or ($_POST ['senden'] == KTsort)) {
		$nor = ' and';
		$bed1 = '';
		$bed2 = '';
		$bed3 = '';
		$bed4 = '';
		if (isset ( $_POST ['Psname'] ) and ($_POST ['Psname'] != '')) {
			$bed1 = " name like '%$_POST[Psname]%' ";
			$Pfswert [0] = $_POST ['Psname'];
		}
		if (isset ( $_POST ['Psstrasse'] ) and ($_POST ['Psstrasse'] != '')) {
			$bed2 = " strasse like '%$_POST[Psstrasse]%' ";
			$Pfswert [1] = $_POST ['Psstrasse'];
		}
		if (isset ( $_POST ['Psplz'] ) and ($_POST ['Psplz'] != '')) {
			$bed3 = " plz like '%$_POST[Psplz]%' ";
			$Pfswert [2] = $_POST ['Psplz'];
		}
		if (isset ( $_POST ['Psort'] ) and ($_POST ['Psort'] != '')) {
			$bed4 = " ort like '%$_POST[Psort]%' ";
			$Pfswert [3] = $_POST ['Psort'];
		}
		$bed = bedingung ( $bed, $bed1, $nor, $startbed );
		$bed = bedingung ( $bed, $bed2, $nor, $startbed );
		$bed = bedingung ( $bed, $bed3, $nor, $startbed );
		$bed = bedingung ( $bed, $bed4, $nor, $startbed );
	}
	
	if (($_POST ['senden'] == KTloeschen)) {
		$Pzeit = $_POST ['Pzeit'];
		$Pid = $_POST ['Pid'];
		if ($adr->loeschen ( $Pid, $Pzeit )) {
			$Ptext = "Datensatz erfolgreich gelöscht";
		}
	}
	if (($_POST ['senden'] == KTaktual)) {
		// Daten nur aktualisieren aktuelle Seite neu aufrufen
	}
	if (($_POST ['senden'] == KTneu)) {
		// neuen Datensatz anlegen (Nr. automatisch hochzählen, Benutzer und Zeitstempel dann editieren
		if ($adr->neu2 ( $PUser )) {
			$Pindex = 0;
			$Pfeilindex = 0;
			$Pauf = ' desc';
			$Ppfeil [$Ppfeilindex] = "<img src='./gifs/pfeilunten.jpg'></img>";
			$sorter = ' order by ' . $Pfeld [$Pindex] . '' . $Pauf;
		}
	}
	if (($_POST ['senden'] == KTsort)) {
		if ($Pauf == ' asc') {
			$Pauf = ' desc';
			$Ppfeil [$Ppfeilindex] = "<img src='./gifs/pfeilunten.jpg'></img>";
		} else {
			$Pauf = ' asc';
			$Ppfeil [$Ppfeilindex] = "<img src='./gifs/pfeiloben.jpg'></img>";
		}
		$sorter = ' order by ' . $Pfeld [$Pindex] . '' . $Pauf;
	}
}
if ($bed == $startbed) {
	$bed = $bed . ' 1';
}
$Pu = 0;

// # Anpassungen hier nötig
$adr->sql2 = "Select count(*) as 'Anzahl' from " . $tabelle . " " . $tabkuerzel . " " . $bed;
$adr->sql2 = $adr->sql2 . " ";
$Anzahl = $adr->Anzahl ();

require_once ('java.php');

// Knopf für die Erzeugung eines neuen Datensatzes
echo "<div class='zeile0fix hellgruen'>";
if ($mRecht > KBerLesen) {
	echo "<div class='dform'><form method='POST' action='' target=''></div>";
	echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	$text = KTneu;
	echo "<div class='ffeld150'><input type='submit' name='senden' value='$text'></input></form></div>";
}

echo "<div class='ffeld150'>&nbsp;</div>";
echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
$text = KTaktual;
echo "<div class='ffeld300'><input type='submit' name='senden' value='$text'></input></form></div>";
// ensterZu ();
$farbe = '';
if ($Ptext != '') {
	$farbe = 'gruen';
}
echo "<div class='ffeld400 $farbe'>$Ptext</div>";
echo "</div>"; // Ende der Zeile

if ($adr->Suche ( $Pu, $delta, $bed, $sorter )) {
	$feldtype = 'text';
	echo "<div class='zeile1fix hellgrau'>";
	echo "<div class='ffeld100'>&nbsp;</div>";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	for($i = 0; $i < $Maxfeld; $i ++) {
		echo "<div class='$Pformat[$i]'><input name='$Pfsucher[$i]' value= '$Pfswert[$i]' size='' > </input></div>";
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
		echo "<input type='hidden' name='senden'   value='$sorttext'></input>";
		echo "<div class='$text'><input type='submit' $Pdis[$i] name='PSorter' value='$Pueber[$i]'></input>", $Ppfeil [$i], "</form></div>";
	}
	echo "</div>";
	
	echo "<div id='tabellenliste3'>";
	$z = 1;
	while ( $row = $adr->vsuche->fetch_assoc () ) {
		$farbe = zeilenfarbe ( $z );
		echo "<div class='zeileadr $farbe'>";
		if ($mRecht > KBerLesen) {
			echo "<div class='dform'><form method='POST' action='A_M_abfaelle50.php' target='_blank'></div>";
			echo "<input type='hidden' name='Pid'   value='$row[id]'></input>";
		}
		$bgfarbe = statusfarbe ( $row ['status'] );
		$stil = "style='width:1.2em; height: 20px; font-size:10pt; $bgfarbe'";
		echo "<div class='ffeld100'><input type='text' name='' value='' $stil></input></div>";
		for($i = 0; $i < $Maxfeld; $i ++) {
			echo "<div class='$Pformat[$i]'>&nbsp;", substr ( $row [$Pfeld [$i]], 0, 40 ), "</div>";
		}
		if ($mRecht > KBerLesen) {
			$text = KTbearb;
			echo "<div class='ffeld150'><input type='submit' name='senden' value='$text'></input></form></div>";
		}
		if ($mRecht >= KBerLoeschen) {
			// Löschknopf
			$text = "Wollen Sie diese Adresse\\n" . $row ['name'] . "\\nwirklich löschen?";
			$abfrage = "onSubmit='return okabfrage(\"$text\")'";
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target='' $abfrage></div>";
			echo "<input type='hidden' name='Pid'      value='$row[id]'></input>";
			echo "<input type='hidden' name='Pzeit'    value='$row[zeit]'></input>";
			echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
			echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
			echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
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


