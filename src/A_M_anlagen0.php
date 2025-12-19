<?php
header ( 'content-type: text/html; charset=utf-8' );
/* PHP und MySQL */
session_start ();
$_SESSION ['aktiv'] = 0;

require_once ('A_M_anlagen.php');
require_once ('cl_anlagen.php');
require_once ('cl_abteilungen.php');
require_once ('cl_user.php');
require_once ('meine_daten.php');

$tabelle = 'anlagen';
$delta = 150; // delta;
$farbe = 'hellblau';
$KTitel = 'Anlagenverwaltung';

$user = new cl_user ();
$anlage = new cl_anlagen ();
$abt = new cl_abteilungen ();

$PUser = $_SESSION ['MUser'];
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}

$mRecht = 0;
$mRecht = substr ( $user->BAnlagen, 1, 1 );

$Pweg = 0;
$bed = ' where ';
$Pauf = ' desc';
$startbed = $bed;
$sorter = " order by (gemarkung is NULL) asc, LPAD(gemarkung,5,'0') desc";
// sorter = ' order by bez asc';

$Pindex = 1;
$Pindex = 0;
$Ptext = '';
$Pname = '';
$Pbez = '';
$Pgefstufe = '';
$Pneuid = '';

$bed1 = '';
$bed2 = '';
$bed3 = '';
$bed4 = '';
$bed5 = '';
$bed6 = '';
$bed7 = '';
$bed8 = '';

// hier stehen die Feldnamen f�r die Sortierung
$Pfeld = array (
		'gem',
		'bez',
		'awsv',
		'abteilung',
		'astatus',
		'geb1',
		'gefstufe',
		'aart',
		'anr' 
);
$Maxfeld = sizeof ( $Pfeld ); // Maximale Anzahl der Felder in der �berschrift

$Pfsucher = array (
		'Psid',
		'Psbez',
		'Psawsv',
		'Psabt',
		'Psstatus',
		'Psgeb',
		'Psgef',
		'Psatyp',
		'Psanr' 
);
$Pfswert = array (
		'',
		'',
		'alle',
		'13',
		'',
		'',
		'99',
		'99',
		'' 
);

// Hier stehen die Feldnamen f�r die Anzeige in der �berschrift
$Pueber = array (
		'lfd. Nr.',
		'Bezeichnung',
		'AwSV/EKVO',
		'Abteilung',
		'Anl.-status',
		'Gebäude',
		'Gef-Stufe',
		'Anlagenart',
		'Anlagen-Nr.' 
);

$Pdis = array (
		'',
		'',
		'',
		'',
		'',
		'',
		'',
		'',
		'' 
);

// Hier stehen die Formate f�r die einzelnen Felder
$Pformat = array (
		'ffeld100',
		'ffeld400',
		'ffeld100',
		'ffeld100',
		'ffeld150',
		'ffeld150',
		'ffeld80',
		'ffeld200',
		'ffeld250' 
);

// In diesem Feld wird die Anzeige f�r den Sortierungspfeil untergebracht
$Ppfeil = array (
		$Maxfeld 
);
for($i = 0; $i <= $Maxfeld; $i ++) {
	$Ppfeil [$i] = ' ';
}

$Ppfeil [0] = "<img src='pfeilunten.jpg'></img>";
$stil = '';

// aus dem eigenen Modul aufgerufen
if (isset ( $_POST ['senden'] )) {
	$Pindex = $_POST ['Pindex'];
	$Ppfeilindex = $Pindex;
	$Pauf = $_POST ['Pauf'];
	$Ppfeil = array (
			$Maxfeld 
	);
	
	$Pname = $_POST ['Pname'];
	$Psbez = $_POST ['Psbez'];
	
	for($i = 0; $i <= $Maxfeld; $i ++) {
		$Ppfeil [$i] = ' ';
	}
	if ($Pauf == ' asc') {
		$Ppfeil [$Ppfeilindex] = "<img src='pfeiloben.jpg'></img>";
	} else {
		$Ppfeil [$Ppfeilindex] = "<img src='pfeilunten.jpg'></img>";
	}
	if ($Pindex == 0) {
		$sorter = " order by (gemarkung is NULL) asc,  LPAD(gemarkung,5,'0') " . '' . $Pauf;
	} else {
		$sorter = ' order by ' . $Pfeld [$Pindex] . '' . $Pauf;
	}
	// sorter = ' order by ' . $Pfeld [$Pindex] . '' . $Pauf;
	
	if (($_POST ['senden'] == KTsuchen) or ($_POST ['senden'] == KTsort) or ($_POST ['senden'] == KTaktual)) {
		$nor = ' and';
		$bed1 = '';
		if (isset ( $_POST ['Psbez'] ) and ($_POST ['Psbez'] != '')) {
			$bed1 = " a.bezeichnung like '%$_POST[Psbez]%' ";
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
			$Pfswert [1] = $_POST ['Psbez'];
		}
		if (isset ( $_POST ['Psawsv'] ) and ($_POST ['Psawsv'] != 'alle')) {
			$bed1 = " a.awsv = '$_POST[Psawsv]' ";
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
			$Pfswert [2] = $_POST ['Psawsv'];
		}
		if (isset ( $_POST ['Psabt'] ) and ($_POST ['Psabt'] != '13')) {
			$bed1 = " a.abt = '$_POST[Psabt]' ";
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
			$Pfswert [3] = $_POST ['Psabt'];
		}
		if (isset ( $_POST ['Psstatus'] ) and ($_POST ['Psstatus'] != '')) {
			$bed1 = " a.anlagenstatus = '$_POST[Psstatus]' ";
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
			$Pfswert [4] = $_POST ['Psstatus'];
		}
		if (isset ( $_POST ['Psgeb'] ) and ($_POST ['Psgeb'] != '')) {
			$bed1 = " a.gebaeude like '%$_POST[Psgeb]%' ";
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
			$Pfswert [5] = $_POST ['Psgeb'];
		}
		if (isset ( $_POST ['Psgef'] ) and ($_POST ['Psgef'] != '99')) {
			if ($_POST ['Psgef'] == '') {
				$bed1 = " a.gefstufe = '$_POST[Psgef]' or a.gefstufe is NULL";
			} else {
				$bed1 = " a.gefstufe = '$_POST[Psgef]' ";
			}
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
			$Pfswert [6] = $_POST ['Psgef'];
		}
		if (isset ( $_POST ['Psatyp'] ) and ($_POST ['Psatyp'] != '99')) {
			$bed1 = " a.anlagenart = '$_POST[Psatyp]' ";
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
			$Pfswert [7] = $_POST ['Psatyp'];
		}
		if (isset ( $_POST ['Psanr'] ) and ($_POST ['Psanr'] != '')) {
			$bed1 = " a.anlnr like '%$_POST[Psanr]%' ";
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
			$Pfswert [8] = $_POST ['Psanr'];
		}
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
		if ($Pindex == 0) {
			$sorter = " order by (gemarkung is NULL) asc, LPAD(gemarkung,5,'0') " . '' . $Pauf;
		} else {
			$sorter = ' order by ' . $Pfeld [$Pindex] . '' . $Pauf;
		}
		// cho $sorter;
	}
	if (($_POST ['senden'] == KTloeschen)) {
		$Pid = $_POST ['Pid'];
		$Pzeit = $_POST ['Pzeit'];
		if ($anlage->loeschen ( $Pid, $Pzeit )) {
			// Vorgang gelöscht
		}
	}
	if (($_POST ['senden'] == KTneueAnlage)) {
		// Pneuid = $_POST ['Pneuid'];
		$Pid = 1;
		$_POST ['Pneuid'];
		if ($anlage->neueanlage ( $PUser )) {
			// Anlage neu angelegt
			$Pid = $anlage->neueId;
		}
		$Ptext = $anlage->Meldung;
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

// # Anpassungen hier nötig
$anlage->sql2 = "Select count(*) as 'Anzahl' from " . $tabelle . " as a " . $bed;
$anlage->sql2 = $anlage->sql2 . " ";

$eSaktiv = '';
$vSaktiv = '';
$nSaktiv = '';
$lSaktiv = '';

$Anzahl = $anlage->Anzahl ();
$Seiten = ceil ( $Anzahl / $delta );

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
// ####### Suchfunktionen
// cho "<br><br><br><br> ", $bed;

if ($anlage->suche ( $Pu, $delta, $bed, $sorter )) {
	$feldtype = 'text';
	// Knopf für die Erzeugung eines neuen Datensatzes
	echo "<div class='zeile0fix hellgrau'>";
	if ($mRecht > KBerLesen) {
		$text = "Wollen Sie wirklich eine neue Anlage anlegen?";
		$abfrage = "onSubmit='return okabfrage(\"$text\")'";
		// cho "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target='' $abfrage></div>";
		echo "<div class='dform'><form method='POST' action='A_M_anlagen00.php' target='_blank' $abfrage></div>";
		echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
		$text = KTneueAnlage;
		echo "<div class='ffeld150'><input type='submit' name='senden' value='$text'></input></form></div>";
	}
	echo "<div class='ffeld50'>&nbsp;</div>";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pname'   value='$Pname'></input>";
	echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
	echo "<input type='hidden' name='$Pfsucher[0]'   value='$Pfswert[0]'></input>";
	echo "<input type='hidden' name='$Pfsucher[1]'   value='$Pfswert[1]'></input>";
	echo "<input type='hidden' name='$Pfsucher[2]'   value='$Pfswert[2]'></input>";
	echo "<input type='hidden' name='$Pfsucher[3]'   value='$Pfswert[3]'></input>";
	echo "<input type='hidden' name='$Pfsucher[4]'   value='$Pfswert[4]'></input>";
	echo "<input type='hidden' name='$Pfsucher[5]'   value='$Pfswert[5]'></input>";
	echo "<input type='hidden' name='$Pfsucher[6]'   value='$Pfswert[6]'></input>";
	echo "<input type='hidden' name='$Pfsucher[7]'   value='$Pfswert[7]'></input>";
	echo "<input type='hidden' name='$Pfsucher[8]'   value='$Pfswert[8]'></input>";
	
	$text = KTaktual;
	echo "<div class='ffeld300'><input type='submit' name='senden' value='$text'></input></form></div>";
	echo "<div class='ffeld100'>Datensätze: </div>";
	echo "<div class='ffeld100'>", $Anzahl, "</div>";
	if ($Ptext != '') {
		echo "<div class='ffeld400 rot'>", $Ptext, "</div>";
	}
	
	if ($Seiten > 1) {
		echo "<div class='dform'>";
		echo "<form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pu'        value='$Pu'></input>";
		echo "<input type='hidden' name='Pname'     value='$Pname'></input>";
		echo "<input type='hidden' name='Pindex'    value='$Pindex'></input>";
		echo "<input type='hidden' name='Pauf'      value='$Pauf'></input>";
		echo "<input type='hidden' name='$Pfsucher[0]'   value='$Pfswert[0]'></input>";
		echo "<input type='hidden' name='$Pfsucher[1]'   value='$Pfswert[1]'></input>";
		echo "<input type='hidden' name='$Pfsucher[2]'   value='$Pfswert[2]'></input>";
		echo "<input type='hidden' name='$Pfsucher[3]'   value='$Pfswert[3]'></input>";
		echo "<input type='hidden' name='$Pfsucher[4]'   value='$Pfswert[4]'></input>";
		echo "<input type='hidden' name='$Pfsucher[5]'   value='$Pfswert[5]'></input>";
		echo "<input type='hidden' name='$Pfsucher[6]'   value='$Pfswert[6]'></input>";
		echo "<input type='hidden' name='$Pfsucher[7]'   value='$Pfswert[7]'></input>";
		echo "<input type='hidden' name='$Pfsucher[8]'   value='$Pfswert[8]'></input>";
		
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
	echo "</div>";
	
	// Suche und Filterbedingungen
	echo "<div class='zeile1fix hellgrau'>";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Pname'    value='$Pname'></input>";
	echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
	// cho "<div class='ffeld50'>&nbsp;</div>";
	// Suche nur für Bezeichnung, AWSV, Betreiber, Anlagentyp möglich
	// 1. Feld Anlagen-Id bleibt leer
	$zaehler = 0;
	echo "<div class='$Pformat[$zaehler]'>&nbsp;</div>";
	$zaehler ++;
	echo "<div class='$Pformat[$zaehler]'><input type='text' name='$Pfsucher[$zaehler]' value= '$Pfswert[$zaehler]' size='50' > </input></div>"; // Bezeichnung
	$zaehler ++;
	echo "<div class='$Pformat[$zaehler]'>"; // AWSV-Anlage ja/nein
	echo "<select name='$Pfsucher[$zaehler]' size = 1>"; // AwSV
	foreach ( $Fawsvekvo1 as $feld ) {
		if ($Pfswert [$zaehler] == $feld) {
			echo "<option value='$feld' selected>", $feld, "</option>";
		} else {
			echo "<option value='$feld'>", $feld, "</option>";
		}
	}
	echo "</select></div>";
	
	$zaehler ++;
	if ($abt->alleabt ()) { // Abteilungen
		echo "<div class='$Pformat[$zaehler]'>";
		echo "<select name='$Pfsucher[$zaehler]' size = 1>";
		while ( $rowabt = $abt->aabtres->fetch_assoc () ) {
			if ($Pfswert [$zaehler] == $rowabt ['nr']) {
				echo "<option selected value='$rowabt[nr]'>", $rowabt ['abt'], "</option>";
			} else {
				echo "<option value='$rowabt[nr]'>", $rowabt ['abt'], "</option>";
			}
		}
		echo "</select></div>";
	}
	$zaehler ++;
	echo "<div class='$Pformat[$zaehler]'>"; // Anlagenstatus
	echo "<select name='$Pfsucher[$zaehler]' size = 1>";
	echo "<option value=''>alle</option>";
	foreach ( $Fanlagenstatus as $feld ) {
		if ($Pfswert [$zaehler] == $feld) {
			echo "<option value='$feld' selected>", $feld, "</option>";
		} else {
			echo "<option value='$feld'>", $feld, "</option>";
		}
	}
	echo "</select></div>";
	
	$zaehler ++;
	echo "<div class='$Pformat[$zaehler]'><input type='text' name='$Pfsucher[$zaehler]' value= '$Pfswert[$zaehler]' size='' > </input></div>"; // Gebäude
	$zaehler ++;
	echo "<div class='$Pformat[$zaehler]'>"; // Gefahrenstufe
	echo "<select name='$Pfsucher[$zaehler]' size = 1>";
	echo "<option value='99'>alle</option>";
	foreach ( $FGefStufenFeld as $feld ) {
		if ($Pfswert [$zaehler] == $feld) {
			echo "<option value='$feld' selected>", $feld, "</option>";
		} else {
			echo "<option value='$feld'>", $feld, "</option>";
		}
	}
	echo "</select></div>";
	
	$zaehler ++;
	echo "<div class='$Pformat[$zaehler]'>";
	if ($anlage->alleaa ()) {
		echo "<select name='$Pfsucher[$zaehler]' size = 1>";
		echo "<option value='99'>", "alle Anlagenarten", "</option>";
		while ( $rowaa = $anlage->aares->fetch_assoc () ) {
			if ($Pfswert [$zaehler] == $rowaa ['art']) {
				echo "<option value='$rowaa[art]' selected>", $rowaa ['art'], "</option>";
			} else {
				echo "<option value='$rowaa[art]'>", $rowaa ['art'], "</option>";
			}
		}
		echo "</select>";
	}
	echo "</div>";
	$zaehler ++;
	echo "<div class='$Pformat[$zaehler]'><input type='text' name='$Pfsucher[$zaehler]' value= '$Pfswert[$zaehler]' size='25' > </input></div>"; // Anlagen-Nr.
	$text = KTsuchen;
	echo "<div class='ffeld80'><input type='submit' name='senden' value='$text'></input></form></div>";
	// #######################
	// gefilterte Daten drucken ==> Liste drucken
	// PDF-Ausgabe
	echo "<div class='dform'><form method='POST' action='pranlagenfilter.php' target='_blank'></div>";
	echo "<input type='hidden' name='Pname'    value='$Pname'></input>";
	echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
	echo "<input type='hidden' name='Pindex'  value='$Pindex'></input>";
	echo "<input type='hidden' name='Pauf'  value='$Pauf'></input>";
	echo "<input type='hidden' name='Psbez'   value='$Pfswert[1]'></input>";
	echo "<input type='hidden' name='Psawsv'   value='$Pfswert[2]'></input>";
	echo "<input type='hidden' name='Psabt'   value='$Pfswert[3]'></input>";
	echo "<input type='hidden' name='Psstatus'   value='$Pfswert[4]'></input>";
	echo "<input type='hidden' name='Psgeb'   value='$Pfswert[5]'></input>";
	echo "<input type='hidden' name='Psgef'   value='$Pfswert[6]'></input>";
	echo "<input type='hidden' name='Psatyp'   value='$Pfswert[7]'></input>";
	echo "<input type='hidden' name='Psanr'   value='$Pfswert[8]'></input>";
	$knopf = KTlistedrucken1;
	echo "<div class='ffeld80'><input type='submit' name='senden' value='$knopf'></input></form></div>";
	
	// Excel-Ausgabe
	echo "<div class='dform'><form method='POST' action='pranlagenfilterexcel.php' target='_blank'></div>";
	echo "<input type='hidden' name='Pname'    value='$Pname'></input>";
	echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
	echo "<input type='hidden' name='Pindex'  value='$Pindex'></input>";
	echo "<input type='hidden' name='Pauf'  value='$Pauf'></input>";
	echo "<input type='hidden' name='Psbez'   value='$Pfswert[1]'></input>";
	echo "<input type='hidden' name='Psawsv'   value='$Pfswert[2]'></input>";
	echo "<input type='hidden' name='Psabt'   value='$Pfswert[3]'></input>";
	echo "<input type='hidden' name='Psstatus'   value='$Pfswert[4]'></input>";
	echo "<input type='hidden' name='Psgeb'   value='$Pfswert[5]'></input>";
	echo "<input type='hidden' name='Psgef'   value='$Pfswert[6]'></input>";
	echo "<input type='hidden' name='Psatyp'   value='$Pfswert[7]'></input>";
	echo "<input type='hidden' name='Psanr'   value='$Pfswert[8]'></input>";
	$knopf = KTlistedrucken2;
	echo "<div class='ffeld80'><input type='submit' name='senden' value='$knopf'></input></form></div>";
	
	echo "</div>";
	
	// Sortierkriterien
	echo "<div class='zeile2fix hellgrau'>";
	// cho "<div class='ffeld50'>&nbsp;</div>";
	$sorttext = KTsort;
	for($i = 0; $i < $Maxfeld; $i ++) {
		$text = $Pformat [$i] . ' fett';
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
		echo "<input type='hidden' name='Pname'     value='$Pname'></input>";
		echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
		echo "<input type='hidden' name='Pindex'   value='$i'></input>";
		echo "<input type='hidden' name='$Pfsucher[0]'   value='$Pfswert[0]'></input>";
		echo "<input type='hidden' name='$Pfsucher[1]'   value='$Pfswert[1]'></input>";
		echo "<input type='hidden' name='$Pfsucher[2]'   value='$Pfswert[2]'></input>";
		echo "<input type='hidden' name='$Pfsucher[3]'   value='$Pfswert[3]'></input>";
		echo "<input type='hidden' name='$Pfsucher[4]'   value='$Pfswert[4]'></input>";
		echo "<input type='hidden' name='$Pfsucher[5]'   value='$Pfswert[5]'></input>";
		echo "<input type='hidden' name='$Pfsucher[6]'   value='$Pfswert[6]'></input>";
		echo "<input type='hidden' name='$Pfsucher[7]'   value='$Pfswert[7]'></input>";
		echo "<input type='hidden' name='$Pfsucher[8]'   value='$Pfswert[8]'></input>";
		
		echo "<input type='hidden' name='senden'   value='$sorttext'></input>";
		echo "<div class='$text'><input type='submit' $Pdis[$i] name='PSorter' value='$Pueber[$i]'></input>", $Ppfeil [$i], "</form></div>";
	}
	// Ausgabe der Anlagenstruktur für die ausgewählte Abteilung
	// Nur ermöglichen wenn eine Abteilung ausgewählt wurde
	if ($Pfswert [3] != '' and $Pfswert [3] != '13') {
		echo "<div class='dform'><form method='POST' action='prabtanlagenexcel.php' target='_blank'></div>";
		echo "<input type='hidden' name='Psabt'   value='$Pfswert[3]'></input>";
		$knopf = KTAnlagenStruktur; 
		#$knopf = 'ok';
		echo "<div class='ffeld80'><input type='submit' name='senden' value='$knopf'></input></form></div>";
	}
	//
	echo "</div>"; // Ende der Zeile
	echo "<div id='tabellenliste3'>";
	$z = 1;
	// cho "sql: ", $anlage->sql2;
	while ( $row = $anlage->vsuche->fetch_assoc () ) {
		$zeifarb = zeilenfarbe ( $z );
		echo "<div class='zeile $zeifarb'>";
		
		// stil = "style='width:1.2em; height: 20px; font-size:10pt; $bgfarbe'";
		// cho "<div class='ffeld50'><input type='text' name='' value='' $stil></input></div>";
		
		if ($mRecht >= KBerLesen) {
			echo "<div class='dform'><form method='POST' action='A_M_anlagen00.php' target='_blank'></div>";
			echo "<input type='hidden' name='Pid'  value='$row[id]'></input>";
		}
		$i = 0;
		echo "<div class='$Pformat[$i]'>&nbsp;", $row [$Pfeld [$i]], "</div>";
		$i = 1;
		$beschreibung = iconv ( 'UTF-8', 'windows-1252', $row [$Pfeld [$i]] );
		;
		echo "<div class='$Pformat[$i]'>&nbsp;", substr ( $row [$Pfeld [$i]], 0, 39 ), "</div>";
		// cho "<div class='$Pformat[$i]'>&nbsp;", $beschreibung, "</div>";
		for($i = 2; $i < $Maxfeld; $i ++) {
			echo "<div class='$Pformat[$i]'>&nbsp;", $row [$Pfeld [$i]], "</div>";
		}
		if ($mRecht >= KBerLesen) {
			$text = KTbearb;
			echo "<div class='ffeld100'><input type='submit' name='senden' value='$text' ></input></form></div>";
			echo "</form>";
		}
		// hier wird geprüft ob die notwendigen Daten für die Erstellung der BA erfasst wurden
		if ($anlage->awsvbaok ( $row ['id'] )) {
			// $farbe = 'hellblau';
			echo "<div class='dform'><form method='POST' action='prbaawsv.php' target='_blank'></div>";
			echo "<input type='hidden' name='Pid'  value='$row[id]'></input>";
			$text = KTprint;
			echo "<div class='ffeld80'><input type='submit' name='senden' value='$text'></input></form></div>";
			echo "</form>";
		}
		
		// Datensatz löschen
		if ($mRecht > KBerAendern) {
			$text = "Wollen Sie die Anlage \\n" . $row ['id'] . " \\nwirklich löschen?";
			$abfrage = "onSubmit='return okabfrage(\"$text\")'";
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target='' $abfrage></div>";
			echo "<input type='hidden' name='Pid'    value='$row[id]'></input>";
			echo "<input type='hidden' name='Pzeit'  value='$row[zeit]'></input>";
			echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
			echo "<input type='hidden' name='Pname'    value='$Pname'></input>";
			echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
			echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
			echo "<input type='hidden' name='Pweg'     value='5'></input>";
			echo "<input type='hidden' name='$Pfsucher[1]'   value='$Pfswert[1]'></input>";
			echo "<input type='hidden' name='$Pfsucher[2]'   value='$Pfswert[2]'></input>";
			echo "<input type='hidden' name='$Pfsucher[3]'   value='$Pfswert[3]'></input>";
			echo "<input type='hidden' name='$Pfsucher[4]'   value='$Pfswert[4]'></input>";
			echo "<input type='hidden' name='$Pfsucher[5]'   value='$Pfswert[5]'></input>";
			echo "<input type='hidden' name='$Pfsucher[6]'   value='$Pfswert[6]'></input>";
			echo "<input type='hidden' name='$Pfsucher[7]'   value='$Pfswert[7]'></input>";
			echo "<input type='hidden' name='$Pfsucher[8]'   value='$Pfswert[8]'></input>";
			
			$text = KTloeschen;
			echo "<div class='ffeld80'><input type='submit'  name='senden' value='$text'></input></form></div>";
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
	$vknopf = 'Fenster schliessen';
	echo "<div class='zeibutt'><input type='submit' value='$vknopf'></form></div>";
	echo "<div class='cleaner'>&nbsp;</div>";
	echo "</div>";
}
// <script langauge="JavaScript">parent.frames["menue"].location.href="A_M_anlagen.php?senden=1";</script>
?>


</body>
