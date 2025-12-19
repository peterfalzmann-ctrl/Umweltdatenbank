<?php
// Entsorgungsnachweise
session_start ();
$_SESSION ['aktiv'] = 2;
require_once ("A_M_abfaelle.php");

/* PHP und MySQL */
require_once ('cl_enachweise.php'); // Klasse laden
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
$mRecht = substr ( $user->BAbfallstammdaten, 3, 1 ); // auf User-Tabelle zugreifen und Berechtigung lesen

$tabelle = 'entsorgungsnachweise';
$tabkuerzel = "b";
$sorter = ' order by ' . $tabkuerzel . '.' . 'nachweisnr'; // Sortierung einpflegen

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
		'nachweisnr',
		'nachweisart',
		'abfall',
		'erklaerung',
		'gueltig',
		'aktiv',
		'anfallort' 
);
$Maxfeld = sizeof ( $Pfeld ); // Maximale Anzahl der Felder in der Überschrift
                              // Hier stehen die Feldnamen für die Anzeige in der Überschrift
$Pueber = array (
		'Nachweis-Nr.',
		'Nachweisart',
		'Abfall',
		'Erklaerung',
		'Gültigkeit',
		'Aktiv',
		'Anfallort' 
);

$Pdis = array (
		'',
		'',
		'',
		'',
		'',
		'',
		'' 
);

// Hier stehen die Formate für die einzelnen Felder
$Pformat = array (
		'ffeld200',
		'ffeld200',
		'ffeld200',
		'ffeld200',
		'ffeld200',
		'ffeld100',
		'ffeld200' 
);

$Pfsucher = array (
		'Psnwnr',
		'Psnwart',
		'Psabfall',
		'Pserklaerung',
		'Psgueltig',
		'Psaktiv',
		'Psanfallort' 
);
$Pfswert = array (
		'',
		'',
		'',
		'',
		'',
		'2',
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
$enw = new cl_enachweise ();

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
	$sorter = ' order by ' . $tabkuerzel . '.' . $Pfeld [$Pindex] . '' . $Pauf;
	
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
		$bed2 = '';
		$bed3 = '';
		$bed4 = '';
		$bed5 = '';
		$bed6 = '';
		$bed7 = '';
		if (isset ( $_POST ['Psnwnr'] ) and ($_POST ['Psnwnr'] != '')) {
			$bed1 = " b.nachweisnr like '%$_POST[Psnwnr]%' ";
			$Pfswert [0] = $_POST ['Psnwnr'];
		}
		if (isset ( $_POST ['Psnwart'] ) and ($_POST ['Psnwart'] != '')) {
			$bed2 = " b.nachweisart like '%$_POST[Psnwart]%' ";
			$Pfswert [1] = $_POST ['Psnwart'];
		}
		if (isset ( $_POST ['Psabfall'] ) and ($_POST ['Psabfall'] != '')) {
			$bed3 = " a1.intbez like '%$_POST[Psabfall]%' ";
			$Pfswert [2] = $_POST ['Psabfall'];
		}
		if (isset ( $_POST ['Pserklaerung'] ) and ($_POST ['Pserklaerung'] != '')) {
			$bed4 = " b.erklaerung like '%$_POST[Pserklaerung]%' ";
			$Pfswert [3] = $_POST ['Pserklaerung'];
		}
		if (isset ( $_POST ['Psgueltig'] ) and ($_POST ['Psgueltig'] != '')) {
			$bed5 = " b.gueltigkeit like '%$_POST[Psgueltig]%' ";
			$Pfswert [4] = $_POST ['Psgueltig'];
		}
		if (isset ( $_POST ['Psaktiv'] ) ) {
			if ($_POST ['Psaktiv'] < 2) {
			  $bed7 = " b.aktiv = '$_POST[Psaktiv]' ";
			}
			$Pfswert [5] = $_POST ['Psaktiv'];
		} 
		if (isset ( $_POST ['Psanfallort'] ) and ($_POST ['Psanfallort'] != '')) {
			$bed6 = " a2.anfallort like '%$_POST[Psanfallort]%' ";
			$Pfswert [6] = $_POST ['Psanfallort'];
		}
		$bed = bedingung ( $bed, $bed1, $nor, $startbed );
		$bed = bedingung ( $bed, $bed2, $nor, $startbed );
		$bed = bedingung ( $bed, $bed3, $nor, $startbed );
		$bed = bedingung ( $bed, $bed4, $nor, $startbed );
		$bed = bedingung ( $bed, $bed5, $nor, $startbed );
		$bed = bedingung ( $bed, $bed6, $nor, $startbed );
		$bed = bedingung ( $bed, $bed7, $nor, $startbed );
	}
	if (($_POST ['senden'] == KTloeschen)) {
		$Pid = $_POST ['Pid'];
		$Pzeit = $_POST ['Pzeit'];
		if ($enw->loeschen ( $Pid, $PUser, $Pzeit )) {
			// Nachweis gelöscht gelöscht
		}
	}
}
if ($bed == $startbed) {
	$bed = $bed . ' 1';
}

$Pu = 0;

// # Anpassungen hier nötig
$enw->sql2 = "Select count(*) as 'Anzahl' from " . $tabelle . " as " . $tabkuerzel . "  Left join abfaelle as a1 on (b.abfall = a1.id )
                 Left join anfallorte as a2 on (b.anfallort = a2.id ) " . $bed;
$enw->sql2 = $enw->sql2 . " ";
$Anzahl = $enw->Anzahl ();

require_once ('java.php');

// Knopf für die Erzeugung eines neuen Datensatzes
echo "<div class='zeile0fix hellgrau'>";
echo "<div class='dform'><form method='POST' action='A_M_abfaelle20.php' target='_blank'></div>";
echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
$text = KTneu;
echo "<div class='ffeld150'><input type='submit' name='neuerSatz' value='$text'></input></form></div>";

echo "<div class='ffeld150'>&nbsp;</div>";
echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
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

if ($enw->Suche ( $Pu, $delta, $bed, $sorter )) {
	$feldtype = 'text';
	echo "<div class='zeile1fix hellgrau'>";
	echo "<div class='ffeld100'>&nbsp;</div>";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Psorter'   value='$sorter'></input>";
	for($i = 0; $i < $Maxfeld; $i ++) {
		if ($i == 5) {
			echo "<div class='$Pformat[$i]'>";
			echo "<select name='$Pfsucher[$i]' size = 1>";
			
			foreach ( $Faktiv2 as $feld => $wert ) {
				if ($Pfswert[$i] == $feld) {
					echo "<option value='$feld' selected >", $wert, "</option>";
				} else {
				echo "<option value='$feld'>", $wert, "</option>";
				}
			}
			echo "</select></div>";
		} else {
			echo "<div class='$Pformat[$i]'><input name='$Pfsucher[$i]' value= '$Pfswert[$i]' size='' > </input></div>";
		}
	}
	$text = KTsuchen;
	echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
	echo "</div>";
	
	echo "<div class='zeile2fix hellgrau'>";
	echo "<div class='ffeld100'>&nbsp;</div>";
	for($i = 0; $i < $Maxfeld; $i ++) {
		$text = $Pformat [$i] . ' fett';
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
		echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
		echo "<input type='hidden' name='Pindex'   value='$i'></input>";
		echo "<input type='hidden' name='senden'   value='sortieren'></input>";
		echo "<div class='$text'><input type='submit' $Pdis[$i] name='PSorter' value='$Pueber[$i]'></input>", $Ppfeil [$i], "</form></div>";
	}
	echo "</div>";
	echo "<div id='tabellenliste3'>";
	
	$z = 1;
	while ( $row = $enw->vsuche->fetch_assoc () ) {
		$farbe = zeilenfarbe ( $z );
		
		echo "<div class='zeile $farbe'>";
		$bgfarbe = statusfarbe ( $row ['status'] );
		$stil = "style='width:1.2em; height: 20px; font-size:10pt; $bgfarbe'";
		echo "<div class='ffeld100'><input type='text' name='' value='' $stil></input></div>";
		if ($mRecht > KBerLesen) {
			echo "<div class='dform'><form method='POST' action='A_M_abfaelle20.php' target='_blank'></div>";
			echo "<input type='hidden' name='Pid'   value='$row[id]'></input>";
		}
		for($i = 0; $i < $Maxfeld; $i ++) {
			if ($i == 5) {
				foreach ( $Faktiv as $feld => $wert ) {
					if ($row ['aktiv'] == $feld) {
						$feldwert = $wert;
					}
				}
				echo "<div class='$Pformat[$i]'>&nbsp;", substr ( $feldwert, 0, 16 ), "</div>";
			} else {
				echo "<div class='$Pformat[$i]'>&nbsp;", substr ( $row [$Pfeld [$i]], 0, 16 ), "</div>";
			}
		}
		if ($mRecht > KBerLesen) {
			$text = KTbearb;
			echo "<div class='ffeld150'><input type='submit' name='senden' value='$text'></input></form></div>";
		}
		
		if ($mRecht > KBerAendern) {
			// Löschknopf
			$text = "Wollen Sie diesen Entsorgungsnachweis wirklich löschen?\\n" . $row ['nachweisnr'];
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


