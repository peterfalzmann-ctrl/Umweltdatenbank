<?php
// Abfälle
session_start ();
$_SESSION ['aktiv'] = 0;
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
$mRecht = substr ( $user->BAbfallstammdaten, 1, 1 ); // 

$tabelle = 'abfaelle';
$tabkuerzel = "";
$sorter = ' order by intbez '; // Sortierung
                               // einpflegen

$delta = 100;

$bed = ' where ';
$startbed = $bed;
$Pweg = 0;
$Pauf = ' asc';
// PSorter
// =
// 0;
$Pindex = 0;
$Ptext = '';

// hier
// stehen
// die
// Feldnamen
// für
// die
// Sortierung
$Pfeld = array (
		'intbez',
		'avv' 
);
$Maxfeld = sizeof ( $Pfeld ); 
$Pueber = array (
		'Bezeichnung',
		'AVV' 
);
$Pfsucher = array (
		'Psintbez',
		'Psavv' 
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
		'ffeld500',
		'ffeld100' 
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
	
	if (($_POST ['senden'] == KTneu)) {
		if ($abfall->neu ( $PUser )) {
			$Pindex = 0;
			$Pfeilindex = 0;
			$sorter = " order by intbez desc ";
		}
	}
	
	if (($_POST ['senden'] == KTsuchen) or ($_POST ['senden'] == KTsort)) {
		$nor = ' and';
		$bed1 = '';
		$bed2 = '';
		$bed3 = '';
		if (isset ( $_POST ['Psintbez'] ) and ($_POST ['Psintbez'] != '')) {
			$bed1 = " intbez like '%$_POST[Psintbez]%' ";
			$Pfswert [0] = $_POST ['Psintbez'];
		}
		if (isset ( $_POST ['Psavv'] ) and ($_POST ['Psavv'] != '')) {
			$bed2 = " avv like '%$_POST[Psavv]%' ";
			$Pfswert [1] = $_POST ['Psavv'];
		}
		$bed = bedingung ( $bed, $bed1, $nor, $startbed );
		$bed = bedingung ( $bed, $bed2, $nor, $startbed );
	}
	if (($_POST ['senden'] == KTloeschen)) {
		$Pzeit = $_POST ['Pzeit'];
		$Pid = $_POST ['Pid'];
		if ($abfall->loescheSatz ( $Pid, $Pzeit )) {
			$Ptext = "Datensatz erfolgreich gelöscht";
		}
		$sorter = $_POST ['Psorter'];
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
if ($mRecht > KBerLesen) {
	$text = "Wollen Sie wirklich einen neuen Abfall anlegen?";
	$abfrage = "onSubmit='return okabfrage(\"$text\")'";
	echo "<div class='dform'><form method='POST' action='' target='' $abfrage></div>";
	echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
	$text = KTneu;
	echo "<div class='ffeld150'><input type='submit' name='senden' value='$text'></input></form></div>";
}
echo "<div class='ffeld150'>&nbsp;</div>";
echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
$text = KTaktual;
echo "<div class='ffeld300'><input type='submit' name='senden' value='$text'></input></form></div>";
echo "<div class='ffeld100'>&nbsp;</div>";
echo "<div class='ffeld200'>Datensätze: ", $Anzahl, "</div>";

// ensterZu
// ();
$farbe = '';
if ($Ptext != '') {
	$farbe = 'gruen';
}
echo "<div class='ffeld400 $farbe'>$Ptext</div>";
echo "</div>"; // Ende
               // der
               // Zeile

if ($abfall->Suche ( $Pu, $delta, $bed, $sorter )) {
	$feldtype = 'text';
	echo "<div class='zeile1fix hellgrau'>";
	echo "<div class='ffeld100'>&nbsp;</div>";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Psorter'   value='$sorter'></input>";
	echo "<input type='hidden' name='senden'   value='sortieren'></input>";
	for($i = 0; $i < $Maxfeld; $i ++) {
		echo "<div class='$Pformat[$i]'><input name='$Pfsucher[$i]' value= '$Pfswert[$i]' size='' > </input></div>";
	}
	echo "<div class='ffeld50'>&nbsp;</div>";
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
	echo "</div>";
	echo "<div id='tabellenliste3'>";
	$z = 1;
	
	while ( $row = $abfall->vsuche->fetch_assoc () ) {
		$farbe = zeilenfarbe ( $z );
		echo "<div class='zeile $farbe'>";
		$bgfarbe = statusfarbe ( $row ['status'] );
		$stil = "style='width:1.2em; height: 20px; font-size:10pt; $bgfarbe'";
		echo "<div class='ffeld100'><input type='text' name='' value='' $stil></input></div>";
		if ($mRecht > KBerLesen) {
			echo "<div class='dform'><form method='POST' action='A_M_abfaelle00.php' target='_blank'></div>";
			echo "<input type='hidden' name='Pu'    value='$Pu'></input>";
			echo "<input type='hidden' name='Pauf'  value='$Pauf'></input>";
			echo "<input type='hidden' name='Pid'   value='$row[id]'></input>";
		}
		for($i = 0; $i < $Maxfeld; $i ++) {
			echo "<div class='$Pformat[$i]'>&nbsp;", substr ( $row [$Pfeld [$i]], 0, 40 ), "</div>";
		}
		if ($mRecht > KBerLesen) {
			$text = KTbearb;
			echo "<div class='ffeld150'><input type='submit' name='senden' value='$text'></input></form></div>";
		}
		
		if ($mRecht >= KBerLoeschen) {
			if ($abfall->loeschenok ( $row ['id'] )) {
				// Löschknopf
				$text = "Wollen Sie diesen Abfall wirklich löschen?\\n" . $row['intbez'];
				$abfrage = "onSubmit='return okabfrage(\"$text\")'";
				echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target='' $abfrage></div>";
				echo "<input type='hidden' name='Pu'        value='$Pu'></input>";
				echo "<input type='hidden' name='Pauf'      value='$Pauf'></input>";
				echo "<input type='hidden' name='Pindex'    value='$Pindex'></input>";
				echo "<input type='hidden' name='Psorter'   value='$sorter'></input>";
				echo "<input type='hidden' name='Pid'       value='$row[id]'></input>";
				echo "<input type='hidden' name='Pzeit'     value='$row[zeit]'></input>";
				$text = KTloeschen;
				echo "<div class='ffeld150'><input type='submit' name='senden' value='$text'></input></form></div>";
			}
		}
		
		echo "</div>"; // Ende
		               // der
		               // Zeile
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


