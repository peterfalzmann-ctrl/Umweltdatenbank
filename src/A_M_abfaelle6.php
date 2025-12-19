<?php
// Abfälle
session_start ();
$_SESSION ['aktiv'] = 4;
require_once ("A_M_abfaelle.php");
require_once ('cl_abfaelle.php'); // Klasse
                                  // laden
require_once ('cl_user.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');

$PUser = $_SESSION ['MUser'];
$user = new cl_user ();
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$mRecht = 0;
$mRecht = substr ( $user->BAbfallstammdaten, 1, 1 ); // nur das Anzeigen der AVV -Schlüssel wird ermöglicht, die Abfrage erfolgt über die Berechtigung für Abfalldaten

$tabelle = 'avv';
$tabkuerzel = "";
$sorter = ' order by avv '; // Sortierung

$Stand = 'Abfallschlüssel und-bezeichnung basieren auf der Verordnung über das Europäische Abfallverzeichnis (Abfallverzeichnis-Verordnung - AVV) vom 10.12.2001, zuletzt geändert am 30.06.2020';

$delta = 1000;

$bed = ' where ';
$startbed = $bed;
$Pweg = 0;
$Pauf = ' asc';
$Pindex = 0;
$Ptext = '';

$Pfeld = array (
		'avv',
		'bez' 
);
$Maxfeld = sizeof ( $Pfeld );
$Pueber = array (
		'AVV',
		'Bezeichnung' 
);
$Pfsucher = array (
		'Psavv',
		'Psbez' 
);
$Pfswert = array (
		'',
		'' 
);

$Pdis = array (
		'',
		'' 
);

$Pformat = array (
		'ffeld150',
		'ffeld800' 
);

$Ppfeil = array (
		$Maxfeld 
);
for($i = 0; $i < $Maxfeld; $i ++) {
	$Ppfeil [$i] = ' ';
}

$abfall = new cl_abfaelle ();

$Ppfeil [0] = "<img src='./gifs/pfeiloben.jpg'></img>";
$stil = '';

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
		if (isset ( $_POST ['Psbez'] ) and ($_POST ['Psbez'] != '')) {
			$bed1 = " bezeichnung like '%$_POST[Psbez]%' ";
			$Pfswert [1] = $_POST ['Psbez'];
		}
		if (isset ( $_POST ['Psavv'] ) and ($_POST ['Psavv'] != '')) {
			$bed2 = " avv like '%$_POST[Psavv]%' ";
			$Pfswert [0] = $_POST ['Psavv'];
		}
		$bed = bedingung ( $bed, $bed1, $nor, $startbed );
		$bed = bedingung ( $bed, $bed2, $nor, $startbed );
	}
	
	if (($_POST ['senden'] == KTaktual)) {
		$sorter = $_POST ['Psorter'];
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

// #
// Anpassungen
// hier
// nötig
$abfall->sql2 = "Select count(*) as 'Anzahl' from " . $tabelle . "  " . $tabkuerzel . " " . $bed;
$abfall->sql2 = $abfall->sql2 . " ";
$Anzahl = $abfall->Anzahl ();

require_once ('java.php');

echo "<div class='zeile0fix hellgrau'>";
$farbe = '';
echo "<div>",$Stand,"</div>";

if ($Ptext != '') {
	$farbe = 'gruen';
}
echo "<div class='ffeld400 $farbe'>$Ptext</div>";
echo "</div>"; // Ende
               // der
               // Zeile

if ($abfall->Sucheavv ( $Pu, $delta, $bed, $sorter )) {
	$feldtype = 'text';
	echo "<div class='zeile1fix hellgrau'>";
	echo "<div class='ffeld100'>&nbsp;</div>";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Psorter'   value='$sorter'></input>";
	echo "<input type='hidden' name='senden'   value='sortieren'></input>";
	$i = 0;
		echo "<div class='$Pformat[$i]'><input name='$Pfsucher[$i]' value= '$Pfswert[$i]' size='12' > </input></div>";
		$i++;
		echo "<div class='$Pformat[$i]'><input name='$Pfsucher[$i]' value= '$Pfswert[$i]' size='60' > </input></div>";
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
		echo "<input type='hidden' name='senden'   value='$sorttext'></input>";
		echo "<div class='$text'><input type='submit' $Pdis[$i] name='PSorter' value='$Pueber[$i]'></input>", $Ppfeil [$i], "</form></div>";
	}
	echo "<div class='ffeld200 $farbe'>Datensätze: ", $Anzahl,"</div>";
	echo "</div>";
	echo "<div id='tabellenliste3'>";
	$z = 1;
	
	while ( $row = $abfall->avvsuche->fetch_assoc () ) {
		$farbe = zeilenfarbe ( $z );
		echo "<div class='zeile $farbe'>";
		echo "<div class='ffeld100'>&nbsp;</div>";
		$i = 0;
		$avvschluessel = $row[$Pfeld[$i]];
		echo "<div class='$Pformat[$i]'><input type='text' name='' value='$avvschluessel' size=12></input></div>";
		$i ++;
		echo "<div class='$Pformat[$i]'>&nbsp;", substr ( $row[$Pfeld[$i]], 0, 80 ), "</div>";
		
		echo "</div>"; // Ende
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


