<?php
// Abfälle
session_start ();
$_SESSION ['aktiv'] = 0;

/* PHP und MySQL */
require_once ('cl_vorgaenge.php'); // Klasse laden
require_once ('cl_pdf_abfall2.php'); // Klasse laden
require_once ('cl_user.php');
require_once ('datum.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');

// der Benutzer stammt aus der Session
$PUser = $_SESSION ['MUser'];
$user = new cl_user ();
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$mRecht = 0;
$mRecht = substr ( $user->BAbfallvorgaenge, 1, 1 ); // auf User-Tabelle zugreifen und Berechtigung lesen

$tabelle = 'vorgaenge';
$tabkuerzel = "v";
$sorter = ' order by v.datum2 desc'; // Sortierung einpflegen

$delta = 100;

$bed = ' where ';
$startbed = $bed;
$Pweg = 0;
$Pauf = ' desc';
// PSorter = 0;
$Pindex = 0;
$Ptext = '';

// hier stehen die Feldnamen für die Sortierung
$Pfeld = array (
		'datum',
		'enwnr',
		'abfall',
		'nwnr',
		'menge' 
);
$Psortfeld = array (
		'v.datum2',
		'e.nachweisnr',
		'a.intbez',
		'v.nachweisnur',
		'v.menge' 
);
$Maxfeld = sizeof ( $Pfeld ); // Maximale Anzahl der Felder in der Überschrift
                              // Hier stehen die Feldnamen für die Anzeige in der Überschrift
$Pueber = array (
		'Datum',
		'Ents.nw.nr',
		'Abfall',
		'Begleitschein-Nr',
		'Menge' 
);

$Pfsucher = array (
		'Psdatum',
		'Psenr',
		'Psabfall',
		'Psbegl',
		'Psmenge',
		'Psdatumvon'
);

$Pfssize = array (
	'10',
	'40', 
	'30', 
	'20',
	'8',
	'10'
		
);
$Pfswert = array (
		'',
		'',
		'',
		'',
		'',
		'' 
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
		'ffeld100',
		'ffeld400',
		'ffeld500',
		'ffeld200',
		'ffeld100', 
		'ffeld100'
);

// In diesem Feld wird die Anzeige für den Sortierungspfeil untergebracht
$Ppfeil = array (
		$Maxfeld 
);
for($i = 0; $i < $Maxfeld; $i ++) {
	$Ppfeil [$i] = ' ';
}

$user = new cl_user ();
$abfall = new cl_vorgaenge ();
$dat = new datum ();

$Ppfeil [0] = "<img src='./gifs/pfeilunten.jpg'></img>";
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
	$sorter = ' order by ' . '' . $Psortfeld [$Pindex] . '' . $Pauf;
	// cho "<br><br><br><br><br><br><br><br>", $sorter;
	
	if (($_POST ['senden'] == KTsuchen) or ($_POST ['senden'] == KTsort) or ($_POST ['senden'] == KTaktual) or ($_POST ['senden'] == KTloeschen)
	     or ($_POST ['senden'] == KESeite) or ($_POST ['senden'] == KNSeite) or ($_POST ['senden'] == KVSeite) or ($_POST ['senden'] == KLSeite)
	     or ($_POST ['senden'] == KTprint)) {
		$nor = ' and';
		$bed1 = '';
		$bed2 = '';
		$bed3 = '';
		$bed4 = '';
		$bed5 = '';
		$bed6 = '';
		if (isset ( $_POST ['Psdatumvon'] ) and ($_POST ['Psdatumvon'] != '')) {
			if (isset ( $_POST ['Psdatum'] ) and ($_POST ['Psdatum'] != '')) {
				$sdatum = $dat->sqldatum2 ( $_POST ['Psdatum'] );
				$Pfswert [0] = $_POST ['Psdatum'];
     			$sdatumvon = $dat->sqldatum2 ( $_POST ['Psdatumvon'] );
     			$bed1 = " v.datum2 >= '$sdatumvon' and v.datum2 <= '$sdatum' ";
    			$Pfswert [5] = $_POST ['Psdatumvon'];
			}
			else {
				$sdatumvon = $dat->sqldatum2 ( $_POST ['Psdatumvon'] );
				$bed1 = " v.datum2 = '$sdatumvon' ";
				$Pfswert [5] = $_POST ['Psdatum'];
			}
		}
		
		if (isset ( $_POST ['Psenr'] ) and ($_POST ['Psenr'] != '')) {
			$bed2 = " e.nachweisnr like '%$_POST[Psenr]%' ";
			$Pfswert [1] = $_POST ['Psenr'];
		}
		if (isset ( $_POST ['Psabfall'] ) and ($_POST ['Psabfall'] != '')) {
			$bed3 = " a.intbez like '%$_POST[Psabfall]%' ";
			$Pfswert [2] = $_POST ['Psabfall'];
		}
		if (isset ( $_POST ['Psbegl'] ) and ($_POST ['Psbegl'] != '')) {
			$bed4 = " v.nachweisnur like '%$_POST[Psbegl]%' ";
			$Pfswert [3] = $_POST ['Psbegl'];
		}
		if (isset ( $_POST ['Psmenge'] ) and ($_POST ['Psmenge'] != '')) {
			$bed5 = " v.menge >= '$_POST[Psmenge]' ";
			$Pfswert [4] = $_POST ['Psmenge'];
		}
		$bed = bedingung ( $bed, $bed1, $nor, $startbed );
		$bed = bedingung ( $bed, $bed2, $nor, $startbed );
		$bed = bedingung ( $bed, $bed3, $nor, $startbed );
		$bed = bedingung ( $bed, $bed4, $nor, $startbed );
		$bed = bedingung ( $bed, $bed5, $nor, $startbed );
	}
	
	if (($_POST ['senden'] == KTprint)) {
		##($bed, $vdat, $bdat, $ent, $abfall, $begl, $me)
		## Druckroutine für die Liste aufrufen
		$pr = new cl_pdf_abfall2($bed, $Pfswert[5], $Pfswert[0], $Pfswert[1], $Pfswert[2], $Pfswert[3], $Pfswert[4]);
		$pr->drucken();
		
	}
	if (($_POST ['senden'] == KTaktual)) {
		// Daten nur aktualisieren aktuelle Seite neu aufrufen
		// sorter = $_POST ['Psorter'];
	}
	if (($_POST ['senden'] == KTsort)) {
		if ($Pauf == ' asc') {
			$Pauf = ' desc';
			$Ppfeil [$Ppfeilindex] = "<img src='./gifs/pfeilunten.jpg'></img>";
		} else {
			$Pauf = ' asc';
			$Ppfeil [$Ppfeilindex] = "<img src='./gifs/pfeiloben.jpg'></img>";
		}
		$sorter = ' order by ' . '' . $Psortfeld [$Pindex] . '' . $Pauf;
	}
	if (($_POST ['senden'] == KTloeschen)) {
		$Pid = $_POST ['Pid'];
		$Pzeit = $_POST ['Pzeit'];
		if ($abfall->loeschen ( $Pid, $Pzeit )) {
			// Vorgang gelöscht
		}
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

if ($bed == $startbed) {
	$bed = $bed . '1';
}
// cho $bed;
// # Anpassungen hier nötig
$abfall->sql2 = "Select count(*) as 'Anzahl' from " . $tabelle . " as " . $tabkuerzel . " 
		             left join entsorgungsnachweise as e on (v.entsorgungsnachweis = e.id)
		             left join abfaelle as a on (v.abfall = a.id)	" . $bed;

$abfall->sql2 = $abfall->sql2 . " ";
$Anzahl = $abfall->Anzahl ();
$Seiten = ceil ( $Anzahl / $delta );

$eSaktiv = '';
$vSaktiv = '';
$nSaktiv = '';
$lSaktiv = '';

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
require_once ('java.php');
require_once ("A_M_abfaelleV.php");
#echo "<br><br><br><br><br><br>SQL-Anzahl: ", $abfall->sql2;

// Knopf für die Erzeugung eines neuen Datensatzes
echo "<div class='zeile0fix hellgrau'>";

if ($mRecht > KBerLesen) {
	$text = "Wollen Sie wirklich einen neuen Vorgang anlegen?";
	$abfrage = "onSubmit='return okabfrage(\"$text\")'";
	echo "<div class='dform'><form method='POST' action='A_M_abfaelle31.php' target='_blank' $abfrage></div>";
	$text = KTneu;
	echo "<div class='ffeld150'><input type='submit' name='neuerSatz' value='$text'></input></form></div>";
}
echo "<div class='ffeld50'>&nbsp;</div>";
echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
echo "<input type='hidden' name='$Pfsucher[0]'   value='$Pfswert[0]'></input>";
echo "<input type='hidden' name='$Pfsucher[1]'   value='$Pfswert[1]'></input>";
echo "<input type='hidden' name='$Pfsucher[2]'   value='$Pfswert[2]'></input>";
echo "<input type='hidden' name='$Pfsucher[3]'   value='$Pfswert[3]'></input>";
echo "<input type='hidden' name='$Pfsucher[4]'   value='$Pfswert[4]'></input>";
echo "<input type='hidden' name='$Pfsucher[5]'   value='$Pfswert[5]'></input>";
$text = KTaktual;
echo "<div class='ffeld200'><input type='submit' name='senden' value='$text'></input></form></div>";
echo "<div class='ffeld100'>Datensätze: </div>";
echo "<div class='ffeld100'>", $Anzahl, "</div>";

if ($Seiten > 1) {
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='$Pfsucher[0]'   value='$Pfswert[0]'></input>";
	echo "<input type='hidden' name='$Pfsucher[1]'   value='$Pfswert[1]'></input>";
	echo "<input type='hidden' name='$Pfsucher[2]'   value='$Pfswert[2]'></input>";
	echo "<input type='hidden' name='$Pfsucher[3]'   value='$Pfswert[3]'></input>";
	echo "<input type='hidden' name='$Pfsucher[4]'   value='$Pfswert[4]'></input>";
	echo "<input type='hidden' name='$Pfsucher[5]'   value='$Pfswert[5]'></input>";
	
	$text = KESeite;
	echo "<div class='ffeld150'><input type='submit' name='senden' $eSaktiv value='$text'></input></div>";
	$text = KVSeite;
	echo "<div class='ffeld150'><input type='submit' name='senden' $vSaktiv value='$text'></input></div>";
	$text = KNSeite;
	echo "<div class='ffeld150'><input type='submit' name='senden' $nSaktiv value='$text'></input></div>";
	$text = KLSeite;
	echo "<div class='ffeld150'><input type='submit' name='senden' $lSaktiv value='$text'></input></form></div>";
	
	echo "<div class='ffeld200'>Seite: ", sprintf ( '%01.0d', ceil ( $Pu / $delta ) + 1 ), " von ", sprintf ( '%01.0d', ($Seiten) ), "</div>";
}

$farbe = '';
if ($Ptext != '') {
	$farbe = 'gruen';
}
// cho "<div class='ffeld400 $farbe'>$Ptext</div>";
echo "</div>"; // Ende der Zeile

if ($abfall->Suche ( $Pu, $delta, $bed, $sorter )) {
	$heute = date('d.m.Y');
	
	$feldtype = 'text';
	echo "<div class='zeile1fix hellgrau'>";
	#echo "<div class='ffeld100'>&nbsp;</div>";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='senden'   value='sortieren'></input>";
	echo "<div class='ffeld100'><input name='$Pfsucher[5]' value= '$Pfswert[5]' size='$Pfssize[5]'></input></div>";
	for($i = 0; $i < $Maxfeld; $i ++) {
		echo "<div class='$Pformat[$i]'><input name='$Pfsucher[$i]' value= '$Pfswert[$i]' size='$Pfssize[$i]' > </input></div>";
	}
	#echo "<div class='ffeld50'>&nbsp;</div>";
	$text = KTsuchen;
	echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></div>";
	$text = KTprint;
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
		echo "<input type='hidden' name='$Pfsucher[5]'   value='$Pfswert[5]'></input>";
		
		echo "<input type='hidden' name='senden'   value='$sorttext'></input>";
		echo "<div class='$text'><input type='submit' $Pdis[$i] name='PSorter' value='$Pueber[$i]'></input>", $Ppfeil [$i], "</form></div>";
	}
	echo "</div>";
	
	echo "<div id='tabellenliste3'>";
	$z = 1;
	while ( $row = $abfall->vsuche->fetch_assoc () ) {
		$farbe = zeilenfarbe ( $z );
		$knopffarbe = "style='background-color:'";
		if (($row['adatum'] == $heute) and ($row['benutzer'] == $PUser) ) {
			$knopffarbe = "style='background-color:#FFFF00;'";
		}
		echo "<div class='zeile $farbe'>";
		$bgfarbe = statusfarbe ( $row ['status'] );
		$stil = "style='width:1.2em; height: 20px; font-size:10pt; $bgfarbe'";
		echo "<div class='ffeld100'><input type='text' name='' value='' $stil></input></div>";
		if ($mRecht > KBerLesen) {
			echo "<div class='dform'><form method='POST' action='A_M_abfaelle30.php' target='_blank'></div>";
			echo "<input type='hidden' name='Pid'   value='$row[id]'></input>";
		}
		for($i = 0; $i < $Maxfeld; $i ++) {
			echo "<div class='$Pformat[$i]'>&nbsp;", substr ( $row [$Pfeld [$i]], 0, 40 ), "</div>";
		}
		if ($mRecht > KBerLesen) {
			$text = KTbearb;
			echo "<div class='ffeld150'><input type='submit' name='senden' value='$text' $knopffarbe></input></form></div>";
		}	
		if ($mRecht > KBerAendern) {
			// Löschknopf
			$text = "Wollen Sie diesen Vorgang\\n" . $row ['datum'] . " # " . $row ['enwnr'] . "\\nwirklich löschen?";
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


