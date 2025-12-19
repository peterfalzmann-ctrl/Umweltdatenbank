<?php
// Entsorger
session_start ();
$_SESSION ['aktiv'] = 1;
require_once ("A_M_abfaelle.php");

/* PHP und MySQL */
require_once ('cl_entsorger.php'); // Klasse laden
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
$mRecht = substr ( $user->BAbfallstammdaten, 2, 1 ); // auf User-Tabelle zugreifen und Berechtigung lesen

$tabelle = 'entsorger';
$tabkuerzel = "e";
$sorter = ' order by a.name '; // Sortierung einpflegen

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
		'nr',
		'name',
		'esa',
		'gueltig' 
);
$Maxfeld = sizeof ( $Pfeld ); // Maximale Anzahl der Felder in der Überschrift

$Psortfeld = array (
		'e.nummer',
		'a.name',
		'e.esa',
		'e.gueltig' 
);
// Hier stehen die Feldnamen für die Anzeige in der Überschrift
$Pueber = array (
		'Nr.',
		'Name',
		'Entsorgungsanlage',
		'Zert. gültig bis' 
);

$Pdis = array (
		'',
		'',
		'',
		'' 
);
$Pfsucher = array (
		'Psnr',
		'Psname',
		'Psesa',
		'Pguelt' 
);
$Pfswert = array (
		'',
		'',
		'',
		'' 
);

// Hier stehen die Formate für die einzelnen Felder
$Pformat = array (
		'ffeld250',
		'ffeld400',
		'ffeld500',
		'ffeld250' 
);

// In diesem Feld wird die Anzeige für den Sortierungspfeil untergebracht
$Ppfeil = array (
		$Maxfeld 
);
for($i = 0; $i < $Maxfeld; $i ++) {
	$Ppfeil [$i] = ' ';
}

$user = new cl_user ();
$entsorger = new cl_entsorger ();

$Ppfeil [0] = "<img src='./gifs/pfeiloben.jpg'></img>";
$stil = '';

$nor = ' and';
$bed1 = '';
$bed2 = '';
$bed3 = '';
$bed4 = '';
$bed5 = '';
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
	$sorter = ' order by ' . ' ' . $Psortfeld [$Pindex] . '' . $Pauf;
	
	if (($_POST ['senden'] == KTsuchen) or ($_POST ['senden'] == KTsort) or ($_POST ['senden'] == KTaktual)) {
		if (isset ( $_POST ['Psnr'] ) and ($_POST ['Psnr'] != '')) {
			$bed1 = " e.nummer like '%$_POST[Psnr]%' ";
			$Pfswert [0] = $_POST ['Psnr'];
		}
		if (isset ( $_POST ['Psname'] ) and ($_POST ['Psname'] != '')) {
			$bed2 = " a.name like '%$_POST[Psname]%' ";
			$Pfswert [1] = $_POST ['Psname'];
		}
		if (isset ( $_POST ['Psesa'] ) and ($_POST ['Psesa'] != '')) {
			$bed3 = " e.esa like '%$_POST[Psesa]%' ";
			$Pfswert [2] = $_POST ['Psesa'];
		}
		$bed = bedingung ( $bed, $bed1, $nor, $startbed );
		$bed = bedingung ( $bed, $bed2, $nor, $startbed );
		$bed = bedingung ( $bed, $bed3, $nor, $startbed );
	}
	
	if (($_POST ['senden'] == KTaktual)) {
		// Daten nur aktualisieren aktuelle Seite neu aufrufen
		#$sorter = $_POST ['Psorter'];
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
		if ($entsorger->loeschen ( $Pid, $Pzeit )) {
			// Entsorger gelöscht
		}
	}
	if (($_POST ['senden'] == KTneu)) {
		// neuen Datensatz anlegen (Nr. automatisch hochzählen, Benutzer und Zeitstempel dann editieren
		if ($entsorger->neu ( $PUser )) {
			$Pindex = 0;
			$Pfeilindex = 0;
			$Pauf = ' desc';
			$Ppfeil [$Ppfeilindex] = "<img src='./gifs/pfeilunten.jpg'></img>";
			$sorter = ' order by ' . $Psortfeld [$Pindex] . '' . $Pauf;
			#$bed1 = " e.id = '$entsorger->neuenr' ";
			#$bed = bedingung ( $bed, $bed1, $nor, $startbed );
		}
	}
}
if ($bed == $startbed) {
	$bed = $bed . ' 1';
}
$Pu = 0;

// # Anpassungen hier nötig
$entsorger->sql2 = "Select count(*) as 'Anzahl' from " . $tabelle . " as " . $tabkuerzel . " left join adressen as a on (e.entsorger = a.id) " . $bed;
$entsorger->sql2 = $entsorger->sql2 . " ";
// cho $entsorger->sql2;
$Anzahl = $entsorger->Anzahl ();

require_once ('java.php');

// Knopf für die Erzeugung eines neuen Datensatzes
echo "<div class='zeile0fix hellgrau'>";

if ($mRecht > KBerLesen) {
	$text = "Wollen Sie wirklich einen neuen Entsorger anlegen?";
	$abfrage = "onSubmit='return okabfrage(\"$text\")'";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target='' $abfrage></div>";
	echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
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
echo "<input type='hidden' name='$Pfsucher[0]'   value='$Pfswert[0]'></input>";
echo "<input type='hidden' name='$Pfsucher[1]'   value='$Pfswert[1]'></input>";
echo "<input type='hidden' name='$Pfsucher[2]'   value='$Pfswert[2]'></input>";
$text = KTaktual;
echo "<div class='ffeld300'><input type='submit' name='senden' value='$text'></input></form></div>";
echo "<div class='ffeld100'>Datensätze: </div>";
echo "<div class='ffeld100'>", $Anzahl, "</div>";
// ensterZu ();
$farbe = '';
if ($Ptext != '') {
	$farbe = 'gruen';
}
echo "<div class='ffeld400 $farbe'>$Ptext</div>";
echo "</div>"; // Ende der Zeile

if ($entsorger->Suche ( $Pu, $delta, $bed, $sorter )) {
	$feldtype = 'text';
	echo "<div class='zeile1fix hellgrau'>";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<div class='ffeld100'>&nbsp;</div>";
	for($i = 0; $i < ($Maxfeld-1); $i ++) {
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
		echo "<input type='hidden' name='senden'   value='$sorttext'></input>";
		echo "<div class='$text'><input type='submit' $Pdis[$i] name='PSorter' value='$Pueber[$i]'></input>", $Ppfeil [$i], "</form></div>";
	}
	
	## Excelexport 
	// Excel-Ausgabe
	echo "<div class='dform'><form method='POST' action='prentsorgerexcel.php' target='_blank'></div>";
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
	while ( $row = $entsorger->vsuche->fetch_assoc () ) {
		$farbe = zeilenfarbe ( $z );
		echo "<div class='zeile $farbe'>";
		if ($mRecht > KBerLesen) {
			echo "<div class='dform'><form method='POST' action='A_M_abfaelle10.php' target='_blank'></div>";
			echo "<input type='hidden' name='Pid'   value='$row[id]'></input>";
		}
		$bgfarbe = statusfarbe ( $row ['status'] );
		$stil = "style='width:1.2em; height: 20px; font-size:10pt; $bgfarbe'";
		echo "<div class='ffeld100'><input type='text' name='' value='' $stil></input></div>";
		for($i = 0; $i < $Maxfeld; $i ++) {
			echo "<div class='$Pformat[$i]'>&nbsp;", substr ( $row [$Pfeld [$i]], 0, 25 ), "</div>";
		}
		if ($mRecht > KBerLesen) {
			$text = KTbearb;
			echo "<div class='ffeld150'><input type='submit' name='senden' value='$text'></input></form></div>";
		}
		if ($mRecht > KBerAendern) {
			// Löschknopf
			$text = "Wollen Sie diesen Entsorger wirklich löschen?\\n" . $row ['name'];
			$abfrage = "onSubmit='return okabfrage(\"$text\")'";
			
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target='' $abfrage></div>";
			echo "<input type='hidden' name='Pid'   value='$row[id]'></input>";
			echo "<input type='hidden' name='Pzeit'   value='$row[zeit]'></input>";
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


