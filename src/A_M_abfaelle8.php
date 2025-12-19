<?php
// Anfallorte
session_start ();
$_SESSION ['aktiv'] = 5;
require_once ("A_M_abfaelle.php");

/* PHP und MySQL */
require_once ('cl_anfallorte.php'); // Klasse laden
require_once ('cl_user.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');

$tabelle = 'anfallorte';
$tabkuerzel = "o";
$sorter = ' order by ' . $tabkuerzel . '.' . 'anfallort '; // Sortierung einpflegen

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
		'id',
		'anfallort'
);
$Maxfeld = sizeof ( $Pfeld ); // Maximale Anzahl der Felder in der Überschrift
                              // Hier stehen die Feldnamen für die Anzeige in der Überschrift
$Pueber = array (
		'Schlüssel',
		'Ort'
);

$Pdis = array (
		'disabled',
		'' 
);

// Hier stehen die Formate für die einzelnen Felder
$Pformat = array (
		'ffeld100',
		'ffeld500' 
);

$Pfsucher = array (
		'PSid',
		'Psaort',
);
$Pfswert = array (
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
$aorte = new cl_anfallorte ();

$Ppfeil [1] = "<img src='./gifs/pfeiloben.jpg'></img>";
$stil = '';

// der Benutzer stammt aus der Session
$PUser = $_SESSION ['MUser'];
$user = new cl_user ();
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$mRecht = 0;
$mRecht = substr ( $user->BAbfallstammdaten, 4, 1 ); //
                                       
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
	$sorter = ' order by ' . $tabkuerzel . '.' . $Pfeld [$Pindex] . '' . $Pauf;
	
	if (($_POST ['senden'] == KTsuchen) or ($_POST ['senden'] == KESeite) or ($_POST ['senden'] == KVSeite) or ($_POST ['senden'] == KNSeite) or ($_POST ['senden'] == KLSeite)) {
	}
	
	if (($_POST ['senden'] == 'loeschen')) {
		// cho "ich lösche: ", $Plfdnr;
		#$Pzeit = $_POST ['Pzeit'];
		#$Plfdnr = $_POST ['Plfdnr'];
		#if ($aorte->loescheSatz ( $Plfdnr, $Pzeit )) {
	#		$Ptext = "Datensatz erfolgreich gel&ouml;scht";
		#}
		#$sorter = $_POST ['Psorter'];
	}
	if (($_POST ['senden'] == KTneu)) {
		if ($aorte->neuerSatz($PUser)) {
			$Ptext = 'neuer Anfallort wurde angelegt';
		}
		
	}
	if (($_POST ['senden'] == KTaendern)) {
		// den Text des Anfallortes ändern
		$Pzeit = $_POST ['Pzeit'];
		$Pid   = $_POST ['Pid'];
		$Paort = $_POST['Paort'];
		if ($aorte->aendereSatz ( $Pid, $Paort, $PUser, $Pzeit )) {
			$Ptext = "Datensatz erfolgreich geländert";
		}
		$sorter = $_POST ['Psorter'];
	}
	if (($_POST ['senden'] == KTaktual)) {
		// Daten nur aktualisieren aktuelle Seite neu aufrufen
		$sorter = $_POST ['Psorter'];
	}
	if (($_POST ['senden'] == 'sortieren')) {
		if ($Pauf == ' asc') {
			$Pauf = ' desc';
			$Ppfeil [$Ppfeilindex] = "<img src='./gifs/pfeilunten.jpg'></img>";
		} else {
			$Pauf = ' asc';
			$Ppfeil [$Ppfeilindex] = "<img src='./gifs/pfeiloben.jpg'></img>";
		}
		$sorter = ' order by ' . $tabkuerzel . '.' . $Pfeld [$Pindex] . '' . $Pauf;
	}
	if (($_POST ['senden'] == KTsuchen)) {
		$nor = ' and';
		$bed1 = '';
		if (isset ( $_POST ['Psaort'] ) and ($_POST ['Psaort'] != '')) {
			$bed1 = " o.anfallort like '%$_POST[Psaort]%' ";
			$Pfswert [1] = $_POST ['Psaort'];
		}
		$bed = bedingung ( $bed, $bed1, $nor, $startbed );
	}
}

if ($bed == $startbed) {
	$bed = $bed . ' 1';
}

$Pu = 0;

// # Anpassungen hier nötig
$aorte->sql2 = "Select count(*) as 'Anzahl' from " . $tabelle . " " . $tabkuerzel . " "  . $bed;
$aorte->sql2 = $aorte->sql2 . " ";
$Anzahl = $aorte->Anzahl ();
echo $aorte->sql2;

require_once ('java.php');

// Knopf für die Erzeugung eines neuen Datensatzes
echo "<div class='zeile0fix hellgrau'>";
if ($mRecht > KBerLesen) {
	echo "<div class='dform'><form method='POST' action='' target=''></div>";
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
$farbe = '';
if ($Ptext != '') {
	$farbe = 'gruen';
}
echo "<div class='ffeld400 $farbe'>$Ptext</div>";
echo "</div>"; // Ende der Zeile

if ($aorte->Suche ( $Pu, $delta, $bed, $sorter )) {
	$feldtype = 'text';
	echo "<div class='zeile1fix hellgrau'>";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Psorter'   value='$sorter'></input>";
		echo "<div class='$Pformat[0]'>&nbsp;</input></div>";
		echo "<div class='$Pformat[1]'><input name='$Pfsucher[1]' value= '$Pfswert[1]' size='' > </input></div>";
	$text = KTsuchen;
	echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
	echo "</div>";
	
	echo "<div class='zeile2fix hellgrau'>";
	
	for($i = 0; $i < $Maxfeld; $i ++) {
		$text = $Pformat [$i] . ' fett';
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
		echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
		echo "<input type='hidden' name='Pindex'   value='$i'></input>";
		echo "<input type='hidden' name='senden'   value='sortieren'></input>";
		echo "<div class='$text'><input type='submit' $Pdis[$i] name='PSorter' value='$Pueber[$i]'></input>", $Ppfeil [$i], "</form></div>";
	}
	echo "</div><br><br><br><br><br><br>";
	
	#echo "<div id='listenbox'>";
	$z = 1;
	while ( $row = $aorte->vsuche->fetch_assoc () ) {
		$farbe = zeilenfarbe ( $z );
		
		echo "<div class='zeile $farbe'>";
		if ($mRecht > KBerLesen) {
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
			echo "<input type='hidden' name='Pu'      value='$Pu'></input>";
			echo "<input type='hidden' name='Pauf'    value='$Pauf'></input>";
			echo "<input type='hidden' name='Pindex'  value='$Pindex'></input>";
			echo "<input type='hidden' name='Psorter' value='$sorter'></input>";
			echo "<input type='hidden' name='Pid'     value='$row[id]'></input>";
			echo "<input type='hidden' name='Pzeit'   value='$row[zeit]'></input>";
		}
      // ID-Nummer wird nicht bearbeitet, sondern automatisch vergeben 
		echo "<div class='$Pformat[0]'>&nbsp;", $row[$Pfeld [0]], "</div>";
		// Anfallortstext, jederzeit änderbar
		$anfallort = $row[$Pfeld[1]];
		echo "<div class='$Pformat[1]'>&nbsp;<input type='text' name='Paort' value='$anfallort' size=50></input></div>";

		if ($mRecht > KBerLesen) {
			$text = KTaendern;
			echo "<div class='ffeld150'><input type='submit' name='senden' value='$text'></input></form></div>";
		}
		echo "</div>"; // Ende der Zeile
		$z ++;
	}
	#echo $aorte->sql;
	#echo "</div>";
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


