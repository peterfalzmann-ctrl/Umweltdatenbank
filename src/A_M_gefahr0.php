<?php
/* PHP und MySQL */
echo "hier ist gerade ein Fehler aufgetaucht";
session_start ();
$_SESSION ['aktiv'] = 0;

require_once ('A_M_gefahr.php');
require_once ('cl_stoffdaten.php');
require_once ('cl_mailempfang.php');
require_once ('cl_abteilungen.php');
require_once ('cl_prgeffilter.php');
require_once ('cl_user.php');

$PUser = $_SESSION ['MUser'];
$user = new cl_user ();
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$mRecht = 0;
$mRecht = substr ( $user->BGefahrstoffe, 1, 1 ); // auf User-Tabelle zugreifen und Berechtigung lesen

$Artikelbezlaenge = 40; ## Länge der Artikelbezeichnung per Substring

$tabelle = 'stoffdaten';
$delta = 100; // Anzahl der Datensätze pro Seite
$farbe = 'hellblau';
$KTitel = 'Stoffdaten';

$Pweg = 0;
$bed = ' where s.geloescht = 0 ';
$startbed = ''; // bed;
$Abteilungssuche = false; // Suche nach Abteilungen
$Materialsuche = false; // Suche nach MAterialnummern
$abtsuche = '0';

$test = FALSE;
$Pindex = 1;
$Ptext = '';
$Pname = '';
$Psname = '';
$Psstatus = '0';
$Psmatnr = '';
$Pswgk = '99';
$Psabt = '';
$Pslief = '99';
$Psaktiv = '5';
$Psgefstoff = '5';
$Psarbmed = '5';
$Pslagerkl = '';

$bed1 = '';

// hier stehen die Feldnamen f�r die Sortierung
$Pfeld = array (
		'status',
		'name',
		'matnr',
		'wgk',
		'lagerklasse',
		'',
		'',
		'aktiv',
		'gefstoff2',
		'arbmed' 
);
$Maxfeld = sizeof ( $Pfeld ); // Maximale Anzahl der Felder in der �berschrift
                              
// Hier stehen die Feldnamen f�r die Anzeige in der �berschrift
$Pueber = array (
		'SDB',
		'Artikel',
		'Mat.-Nr.',
		'WGK',
		'Lagerklasse',
		'GHS-Symbole',
		'Abteilungen',
		'Aktiv',
		'Gef.-stoff',
		'Arb.-Med.V.' 
);

$Pdis = array (
		'disabled',
		'',
		'',
		'',
		'',
		'disabled',
		'disabled',
		'disabled',
		'disabled', 
		'disabled' 
);

// Hier stehen die Formate f�r die einzelnen Felder
$Pformat = array (
		'ffeld100',
		'ffeld440',
		'ffeld100',
		'ffeld100',
		'ffeld150',
		'ffeld300',
		'ffeld100',
		'ffeld100',
		'ffeld100',
		'ffeld100' 
);

// In diesem Feld wird die Anzeige f�r den Sortierungspfeil untergebracht
$Ppfeil = array (
		$Maxfeld 
);
for($i = 0; $i <= $Maxfeld; $i ++) {
	$Ppfeil [$i] = ' ';
}

$stoff = new cl_stoffdaten ();
$stoff->sql2 = '';
$abt = new cl_abteilungen ();

$Pauf = ' asc';
$sorter = ' order by s.name asc';
$Ppfeil [$Pindex] = "<img src='pfeiloben.jpg'></img>";
$stil = '';

// aus dem eigenen Modul aufgerufen
if (isset ( $_POST ['senden'] )) {
	$Pindex = $_POST ['Pindex'];
	$Abteilungssuche = $_POST ['Abteilungssuche'];
	$Ppfeilindex = $Pindex;
	$Pauf = $_POST ['Pauf'];
	$Psaktiv = $_POST ['Psaktiv'];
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
	
	if (($_POST ['senden'] == KTsuchen) or ($_POST ['senden'] == KTsort) or ($_POST ['senden'] == KTaktual) or ($_POST ['senden'] == KTloeschen) or 
	    ($_POST ['senden'] == KNSeite) or ($_POST ['senden'] == KVSeite) or ($_POST ['senden'] == KESeite) or ($_POST ['senden'] == KLSeite) or ($_POST ['senden'] == KTlistedrucken)) {
		$nor = ' and';
		$bed1 = '';
		if (isset ( $_POST ['Psstatus'] ) and ($_POST ['Psstatus'] != '0')  ) {
			// Zustände, SDB älter als 3 Jahre == GELB, jünger als 3 Jahre grün, kein Datum ROT
			$Psstatus = $_POST ['Psstatus'];
			$warnalter = KDSDBAlter;
			$heute = date ( 'Y.m.d' );
			if ($Psstatus == 3) {
				// ROT (kein SDB vorhanden oder Datum = ''
				$bed1 = " s.standsdb = ''";
			}
			if ($Psstatus == 2) {
				// GELB d.h. SDB-Datum älter als heute - KDSDBALTER
				$bed1 = " date_format(concat(substring(s.standsdb,7,4), substring(s.standsdb,4,2) , substring(s.standsdb,1,2)),'%Y.%m.%d') < DATE_FORMAT(DATE_SUB('$heute', INTERVAL $warnalter YEAR),'%Y.%m.%d') ";
			}
			if ($Psstatus == 1) {
				// GRÜN d,.h. SDB-Datum ist nicht älter als heute - KDSDBALTER
				$bed1 = " DATE_FORMAT(DATE_SUB('$heute', INTERVAL $warnalter YEAR),'%Y.%m.%d') <= date_format(concat(substring(s.standsdb,7,4), substring(s.standsdb,4,2) , substring(s.standsdb,1,2)),'%Y.%m.%d')  ";
				;
			}
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
			// cho $bed;
		}
		if (isset ( $_POST ['Psname'] ) and ($_POST ['Psname'] != '')) {
			$bed1 = " s.name like '%$_POST[Psname]%' ";
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
			$Psname = $_POST ['Psname'];
		}
		if (isset ( $_POST ['Pslagerkl'] ) and ($_POST ['Pslagerkl'] != '')) {
			$bed1 = " s.lagerklasse like '%$_POST[Pslagerkl]%' ";
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
			$Pslagerkl = $_POST ['Pslagerkl'];
		}
		if (isset ( $_POST ['Pswgk'] ) and ($_POST ['Pswgk'] != '99')) {
			$bed1 = " wgk = '$_POST[Pswgk]' ";
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
			$Pswgk = $_POST ['Pswgk'];
		}
		
		if (isset ( $_POST ['Psaktiv'] ) and ($_POST ['Psaktiv'] != '5')) {
			$bed1 = " s.aktiv = '$_POST[Psaktiv]' ";
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
			$Psaktiv = $_POST ['Psaktiv'];
		}
		if (isset ( $_POST ['Psgefstoff'] ) and ($_POST ['Psgefstoff'] != '5')) {
			$bed1 = " s.gefahrstoff = '$_POST[Psgefstoff]' ";
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
			$Psgefstoff = $_POST ['Psgefstoff'];
		}
		if (isset ( $_POST ['Psarbmed'] ) and ($_POST ['Psarbmed'] != '5')) {
			$bed1 = " s.arbmed = '$_POST[Psarbmed]' ";
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
			$Psarbmed = $_POST ['Psarbmed'];
		}
		if ((isset ( $_POST ['Psabt'] ) and ($_POST ['Psabt'] != '') ) ) {
			$Psabt = $_POST ['Psabt'];
			$bed1 = " ab.nr = '$Psabt'";
			$abtsuche = $bed1;
			$Abteilungssuche = TRUE;
			if ($Psabt == 13) {
				// keine Auswahl
				$Abteilungssuche = FALSE;
				$bed1 = "";
				$bed = bedingung ( $bed, $bed1, $nor, $startbed );
			}
			if ($Psabt == 'x') {
				// keiner Abteilung zugeordnet
				$Abteilungssuche = true;
				$bed1 = " ag.gefstoff is NULL";
				$bed = bedingung ( $bed, $bed1, $nor, $startbed );
				$abtsuche = '0';
			}
			if ($Psabt == 'y') {
				// irgendeiner Abteilung zugeordnet
				$Abteilungssuche = true;
				$bed1 = " ag.gefstoff is not NULL";
				$abtsuche = $bed1;
			}
			if ($Abteilungssuche == TRUE) {
				$Psmatnr = '';
				$Psstatus = '';
			}
		}
		if (isset ( $_POST ['Psmatnr'] ) and ($_POST ['Psmatnr'] != '') and ($Abteilungssuche == FALSE) ) {
			$Materialsuche = true;
			$bed1 = " a.matnr like '%$_POST[Psmatnr]%' ";
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
			$Psmatnr = $_POST ['Psmatnr'];
			$Psstatus = '';
			$Psabt = 13;
		}
	}
	if (($_POST ['senden'] == KTaktual)) {
		// Daten nur aktualisieren aktuelle Seite neu aufrufen
		$sorter = $_POST ['Psorter'];
		$post = new cl_mailempfang ();
		$post->setparam ( '', '', false );
		$post->sendeemail ();
	}
	if (($_POST ['senden'] == KTloeschen)) {
		// Datensatz löschen
		$Pid = $_POST ['Pid'];
		$Pzeit = $_POST ['Pzeit'];
		if ($stoff->loeschen ( $Pid, $PUser, $Pzeit )) {
			// Gefahrstoff gelöscht !!
		}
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

// # Anpassungen hier nötig
if ($Abteilungssuche == TRUE) {
	if ($abtsuche != '0') {
		$stoff->sql2 = "Select count(*) as 'Anzahl'
                   from stoffdaten as s
                    " . $bed . " and
                   ( Select DISTINCT count(*) from  stoffdatenabteilungen as ag,  tab_abteilungen as ab
  							where s.id = ag.gefstoff and
							ag.abt = ab.nr and " . $abtsuche . ")";
		$bed = bedingung ( $bed, $abtsuche, $nor, $startbed );
	} else {
		$stoff->sql2 = "Select count(*) as 'Anzahl' from " . $tabelle . " as s 
	              left join stoffdatenabteilungen as ag on s.id = ag.gefstoff
		           left join tab_abteilungen as ab on ab.nr = ag.abt  " . $bed;
	}
} else {
	if ($Materialsuche == true) {
		$stoff->sql2 = "Select count(*) as 'Anzahl' from stoffdatensap as a 
	              left join stoffdaten as s on a.stoffid = s.id " . $bed;
	} else {
		$stoff->sql2 = "Select count(*) as 'Anzahl' from " . $tabelle . " as s " . $bed;
	}
}
$stoff->sql2 = $stoff->sql2 . " ";
$test = false;
$Anzeigesql = $stoff->sql2;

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

require_once ('java.php');

if ($stoff->suche ( $Pu, $delta, $bed, $sorter, $Abteilungssuche, $Materialsuche )) {
	$feldtype = 'text';
	// Knopf für die Erzeugung eines neuen Datensatzes
	echo "<div class='zeile0fix hellgrau'>";
	if ($mRecht > KBerLesen) {
		$text = "Wollen Sie wirklich einen neuen Gefahrstoff anlegen?";
		$abfrage = "onSubmit='return okabfrage(\"$text\")'";
		echo "<div class='dform'><form method='POST' action='A_M_gefahr10.php' target='_blank' $abfrage></div>";
		echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
		$text = KTneu;
		echo "<div class='ffeld150'><input type='submit' name='senden' value='$text'></input></form></div>";
	}
	echo "<div class='$Pformat[0]'>&nbsp;</div>";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pu'        value='$Pu'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Pname'     value='$Pname'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
	echo "<input type='hidden' name='Abteilungssuche'   value='$Abteilungssuche'></input>";
	echo "<input type='hidden' name='Psabt'    value='$Psabt'></input>";
	// cho "<input type='hidden' name='Pbed' value='$bed'></input>";
	echo "<input type='hidden' name='Psname'   value='$Psname'></input>";
	echo "<input type='hidden' name='Psmatnr'  value='$Psmatnr'></input>";
	echo "<input type='hidden' name='Pslagerkl'  value='$Pslagerkl'></input>";
	echo "<input type='hidden' name='Pswgk'    value='$Pswgk'></input>";
	echo "<input type='hidden' name='Pslief'    value='$Pslief'></input>";
	echo "<input type='hidden' name='Psaktiv'    value='$Psaktiv'></input>";
	echo "<input type='hidden' name='Psgefstoff'     value='$Psgefstoff'></input>";
	echo "<input type='hidden' name='Psstatus' value='$Psstatus'></input>";
	echo "<input type='hidden' name='Pbed'     value='$bed'></input>";
	$text = KTaktual;
	echo "<div class='ffeld300'><input type='submit' name='senden' value='$text'></input></form></div>";
	echo "<div class='ffeld100'>Datenätze: </div>";
	echo "<div class='ffeld100'>", $Anzahl, "</div>";
	echo "<div class='ffeld200'>&nbsp;</div>";
	
	$Seiten = ceil ( $Anzahl / $delta ) + 1;
	if ($Seiten > 1) {
		echo "<div class='dform'>";
		echo "<form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pu'        value='$Pu'></input>";
		echo "<input type='hidden' name='Pname'     value='$Pname'></input>";
		echo "<input type='hidden' name='Pindex'    value='$Pindex'></input>";
		echo "<input type='hidden' name='Abteilungssuche'   value='$Abteilungssuche'></input>";
		echo "<input type='hidden' name='Psabt'    value='$Psabt'></input>";
		echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
		echo "<input type='hidden' name='Pswgk'    value='$Pswgk'></input>";
		echo "<input type='hidden' name='Pslief'    value='$Pslief'></input>";
		echo "<input type='hidden' name='Psname'   value='$Psname'></input>";
		echo "<input type='hidden' name='Psmatnr'  value='$Psmatnr'></input>";
		echo "<input type='hidden' name='Pslagerkl'  value='$Pslagerkl'></input>";
		echo "<input type='hidden' name='Psaktiv'    value='$Psaktiv'></input>";
		echo "<input type='hidden' name='Psgefstoff' value='$Psgefstoff'></input>";
		echo "<input type='hidden' name='Psstatus' value='$Psstatus'></input>";
		echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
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
	
	$farbe = '';
	if ($Ptext != '') {
		$farbe = 'gruen';
	}
	
	echo "</div>"; // Ende der Zeile
	               // Such- und Filterkriterien
	echo "<div class='zeile1fix hellgrau'>";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Psorter'   value='$sorter'></input>";
	echo "<input type='hidden' name='Abteilungssuche'   value='$Abteilungssuche'></input>";
	echo "<input type='hidden' name='Psabt'    value='$Psabt'></input>";
	$i = 0;
	echo "<div class='$Pformat[$i]'>";
	echo "<select name='Psstatus' size = 1>";
	foreach ( $Fstatus as $fstatindex => $fstatus ) {
		if ($Psstatus == $fstatindex) {
			echo "<option selected value='$fstatindex'>", $fstatus, "</option>";
		} else {
			echo "<option value='$fstatindex'>", $fstatus, "</option>";
		}
	}
	echo "</select></div>";
	$i ++;
	$pc = "placeholder='Artikelbezeichnung'";
	echo "<div class='$Pformat[$i]'><input name='Psname'  $pc value='$Psname' size='50' > </input></div>"; // Stoffname
	$i ++;
	echo "<div class='$Pformat[$i]'><input name='Psmatnr'  placeholder='Material-Nr' value= '$Psmatnr' size='10' > </input></div>"; // Materialnr
	$i ++;
	echo "<div class='$Pformat[$i]'>"; // WGK
	echo "<select name='Pswgk' size = 1>";
	echo "<option value='99'>", "Alle", "</option>";
	foreach ( $Fwgk as $fwgk => $wgkindex ) {
		if ($Pswgk == $fwgk) {
			echo "<option selected value='$fwgk'>", $fwgk, "</option>";
		} else {
			echo "<option value='$fwgk'>", $fwgk, "</option>";
		}
	}
	echo "</select></div>";
	$i ++;
	
	echo "<div class='$Pformat[$i]'><input name='Pslagerkl'  placeholder='Lagerklasse' value= '$Pslagerkl' size='10' > </input></div>";
	$i ++;
	echo "<div class='$Pformat[$i]'>&nbsp;</div>"; // GHS-Symbole
	$i ++;
	
	if ($abt->alleabt ()) { // Abteilungen
		echo "<div class='$Pformat[$i]'>";
		echo "<select name='Psabt' size = 1>";
		while ( $rowabt = $abt->aabtres->fetch_assoc () ) {
			if ($Psabt == $rowabt ['nr']) {
				echo "<option selected value='$rowabt[nr]'>", $rowabt ['abt'], "</option>";
			} else {
				echo "<option value='$rowabt[nr]'>", $rowabt ['abt'], "</option>";
			}
		}
		if ($Psabt == 'y') {
			echo "<option value='y' selected>nicht leer</option>";
		} else {
			echo "<option value='y'>nicht leer</option>";
		}
		if ($Psabt == 'x') {
			echo "<option value='x' selected>keine Abt.</option>";
		} else {
			echo "<option value='x'>keine Abt.</option>";
		}
		echo "</select></div>";
	}
	// i ++;
	// cho "<div class='$Pformat[$i]'>&nbsp;</div>"; // UN-Nummer
	$i ++;
	echo "<div class='$Pformat[$i]'>"; // Aktiv Ja=1 oder nein=0
	echo "<select name='Psaktiv' size = 1>";
	foreach ( $Fjanein as $faktivfeld => $aktivindex ) {
		if ($Psaktiv == $faktivfeld) {
			echo "<option selected value='$faktivfeld'>", $aktivindex, "</option>";
		} else {
			echo "<option value='$faktivfeld'>", $aktivindex, "</option>";
		}
	}
	echo "</select></div>";
	$i ++;
	echo "<div class='$Pformat[$i]'>"; // Gefahrstoff Ja=1 oder nein=0
	echo "<select name='Psgefstoff' size = 1>";
	foreach ( $Fjanein as $faktivfeld => $aktivindex ) {
		if ($Psgefstoff == $faktivfeld) {
			echo "<option selected value='$faktivfeld'>", $aktivindex, "</option>";
		} else {
			echo "<option value='$faktivfeld'>", $aktivindex, "</option>";
		}
	}
	echo "</select></div>";
	$i ++;
	echo "<div class='$Pformat[$i]'>"; // Arbeitsmedizinische Vorsorge Ja=1 oder nein=0
	echo "<select name='Psarbmed' size = 1>";
	foreach ( $Fjanein as $faktivfeld => $aktivindex ) {
	if ($Psarbmed == $faktivfeld) {
	echo "<option selected value='$faktivfeld'>", $aktivindex, "</option>";
		} else {
	echo "<option value='$faktivfeld'>", $aktivindex, "</option>";
		}
	}
	echo "</select></div>";
	
	$text = KTsuchen;
	echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
	
	echo "</div>";
	
	// Sortierkriterien
	echo "<div class='zeile2fix hellgrau'>";
	// cho "<div class='ffeld50'>&nbsp;</div>";
	$sorttext = KTsort;
	for($i = 0; $i < $Maxfeld; $i ++) {
		$text = $Pformat [$i] . ' fett';
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
		echo "<input type='hidden' name='Pname'    value='$Pname'></input>";
		echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
		echo "<input type='hidden' name='Pindex'   value='$i'></input>";
		echo "<input type='hidden' name='Pbed'     value='$bed'></input>";
		echo "<input type='hidden' name='Psname'   value='$Psname'></input>";
		echo "<input type='hidden' name='Abteilungssuche'   value='$Abteilungssuche'></input>";
		echo "<input type='hidden' name='Pswgk'    value='$Pswgk'></input>";
		echo "<input type='hidden' name='Psabt'    value='$Psabt'></input>";
		echo "<input type='hidden' name='Pslief'    value='$Pslief'></input>";
		echo "<input type='hidden' name='Pslagerkl'  value='$Pslagerkl'></input>";
		echo "<input type='hidden' name='Psmatnr'  value='$Psmatnr'></input>";
		echo "<input type='hidden' name='Psaktiv'  value='$Psaktiv'></input>";
		echo "<input type='hidden' name='Psgefstoff'  value='$Psgefstoff'></input>";
		echo "<input type='hidden' name='Psstatus' value='$Psstatus'></input>";
		echo "<input type='hidden' name='senden'   value='$sorttext'></input>";
		echo "<div class='$text'><input type='submit' $Pdis[$i] name='PSorter' value='$Pueber[$i]'></input>", $Ppfeil [$i], "</form></div>";
	}
	// gefilterte Daten drucken ==> PDF - Liste drucken
	/*
	echo "<div class='dform'><form method='POST' action='prgeffilter.php' target='_blank'></div>";
	echo "<input type='hidden' name='Pname'    value='$Pname'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
	echo "<input type='hidden' name='Pbed'     value='$bed'></input>";
	echo "<input type='hidden' name='Psname'   value='$Psname'></input>";
	echo "<input type='hidden' name='Abteilungssuche'   value='$Abteilungssuche'></input>";
	echo "<input type='hidden' name='Pswgk'    value='$Pswgk'></input>";
	echo "<input type='hidden' name='Psabt'    value='$Psabt'></input>";
	echo "<input type='hidden' name='Pslagerkl'  value='$Pslagerkl'></input>";
	echo "<input type='hidden' name='Pswgk'    value='$Pswgk'></input>";
	echo "<input type='hidden' name='Psmatnr'  value='$Psmatnr'></input>";
	echo "<input type='hidden' name='Psaktiv'  value='$Psaktiv'></input>";
	echo "<input type='hidden' name='Psgefstoff'  value='$Psgefstoff'></input>";
	echo "<input type='hidden' name='Psstatus' value='$Psstatus'></input>";
	echo "<input type='hidden' name='Plistentyp' value='PDF'></input>";
	$knopf = KTlistedrucken1;
	echo "<div class='ffeld100'><input type='submit' name='senden' value='$knopf'></input></div>";
	echo "</form>";
	*/
	// gefilterte Daten drucken ==> EXCEL - Liste drucken
	echo "<div class='dform'><form method='POST' action='prgeffilter1.php' target='_blank'></div>";
	echo "<input type='hidden' name='Pname'    value='$Pname'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
	echo "<input type='hidden' name='Pbed'     value='$bed'></input>";
	echo "<input type='hidden' name='Psname'   value='$Psname'></input>";
	echo "<input type='hidden' name='Abteilungssuche'   value='$Abteilungssuche'></input>";
	echo "<input type='hidden' name='Pswgk'    value='$Pswgk'></input>";
	echo "<input type='hidden' name='Psabt'    value='$Psabt'></input>";
	echo "<input type='hidden' name='Pslagerkl'  value='$Pslagerkl'></input>";
	echo "<input type='hidden' name='Pswgk'    value='$Pswgk'></input>";
	echo "<input type='hidden' name='Psmatnr'  value='$Psmatnr'></input>";
	echo "<input type='hidden' name='Psaktiv'  value='$Psaktiv'></input>";
	echo "<input type='hidden' name='Psgefstoff'  value='$Psgefstoff'></input>";
	echo "<input type='hidden' name='Psarbmed'  value='$Psarbmed'></input>";
	echo "<input type='hidden' name='Psstatus' value='$Psstatus'></input>";
	echo "<input type='hidden' name='Plistentyp' value='EXCEL'></input>";
	$knopf = KTlistedrucken2;
	echo "<div class='ffeld100'><input type='submit' name='senden' value='$knopf'></input></div>";
	echo "</form>";
	
	echo "</div>"; // Ende der Zeile
	echo "<a name='oben'></a>";
	echo "<div id='ListeGefahrstoffe'>";
	if ($test == TRUE) {
		echo "<div class='zeile'>", $Anzeigesql, "</div>";
	}
	$z = 1;
	while ( $row = $stoff->vsuche->fetch_assoc () ) {
		
		$zeifarb = zeilenfarbe ( $z );
		echo "<div class='zeile $zeifarb'>";
		$anzahlsdb = $stoff->sdbdokuzaehlen ( $row ['id'] );
		$bgfarbe = statussdb ( $anzahlsdb, $row ['sdb'], KDSDBAlter );
		$stil = "style='width:1.2em; height: 20px; font-size:10pt; $bgfarbe'";
		echo "<div class='$Pformat[0]'><input type='text' name='' value='' $stil></input></div>";
		if ($mRecht >= KBerLesen) {
			if ($Materialsuche == false) {
				echo "<div class='dform'><form method='POST' action='A_M_gefahr10.php' target='_blank'></div>";
			} else {
				echo "<div class='dform'><form method='POST' action='A_M_gefahr60.php' target='_blank'></div>";
			}
			echo "<input type='hidden' name='Pid' value='$row[id]'></input>";
		}
		$i = 1;
		echo "<div class='$Pformat[$i]'>&nbsp;", substr ( $row [$Pfeld [$i]], 0, $Artikelbezlaenge ), "</div>"; // Artikelbezeichnung
		$i ++;
		echo "<div class='$Pformat[$i]'>&nbsp;</div>"; // Materialnummer
		for($i = 3; $i < ($Maxfeld - 5); $i ++) {
			echo "<div class='$Pformat[$i]'>&nbsp;", substr ( $row [$Pfeld [$i]], 0, 30 ), "</div>";
		}
		// cho "<div class='$Pformat[4]'>&nbsp;", substr ( $row [$Pfeld [4]], 0, 30 ), "</div>";
		// die GHS-Symbole ermitteln und anzeigen
		$text = '';
		if ($stoff->holeghs ( $row ['id'] )) {
			while ( $rowghs = $stoff->ghssuche->fetch_assoc () ) {
				$text = $text . "<img src='$rowghs[datei]' alt='$rowghs[bez]' align='left' width='28'>";
			}
			echo "<div class='$Pformat[$i]'>&nbsp;", $text, "</div>";
		} else {
			echo "<div class='$Pformat[$i]'>&nbsp;", "</div>";
		}
		$i ++;
		if ($stoff->holeabt ( $row ['id'] )) {
			$abttext = '';
			echo "<div class='$Pformat[$i]'>";
			echo "<select name='' size = 1>";
			while ( $rowabt = $stoff->abtsuche->fetch_assoc () ) {
				$abttext = $abttext . $rowabt ['abt'] . " // ";
				echo "<option value='$rowabt[abt]'>", $rowabt ['abt'], "</option>";
			}
			echo "</select></div>";
		}
		$i ++;
		echo "<div class='$Pformat[$i]'>&nbsp;", $row [$Pfeld [$i]], "</div>";
		$i ++;
		echo "<div class='$Pformat[$i]'>&nbsp;", $row [$Pfeld [$i]], "</div>";
		$i ++;
		echo "<div class='$Pformat[$i]'>&nbsp;", $row [$Pfeld [$i]], "</div>";
		$text = 'bearbeiten';
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
		
		// Datensatz löschen
		if ($mRecht >= 99) {
			$text = "Wollen Sie diesen Gefahrstoff \\n" . $row ['name'] . " \\nwirklich löschen?";
			$abfrage = "onSubmit='return okabfrage(\"$text\")'";
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target='' $abfrage></div>";
			echo "<input type='hidden' name='Pid'     value='$row[id]'></input>";
			echo "<input type='hidden' name='Pzeit'   value='$row[zeit]'></input>";
			echo "<input type='hidden' name='Pu'      value='$Pu'></input>";
			echo "<input type='hidden' name='Pname'   value='$Pname'></input>";
			echo "<input type='hidden' name='Psname'   value='$Psname'></input>";
			echo "<input type='hidden' name='Pswgk'    value='$Pswgk'></input>";
			echo "<input type='hidden' name='Psaktiv'  value='$Psaktiv'></input>";
			echo "<input type='hidden' name='Psgefstoff'  value='$Psgefstoff'></input>";
			echo "<input type='hidden' name='Psabt'    value='$Psabt'></input>";
			echo "<input type='hidden' name='Psmatnr'  value='$Psmatnr'></input>";
			echo "<input type='hidden' name='Pslagerkl'  value='$Pslagerkl'></input>";
			echo "<input type='hidden' name='Psstatus' value='$Psstatus'></input>";
			echo "<input type='hidden' name='Pindex'  value='$Pindex'></input>";
			echo "<input type='hidden' name='Pauf'    value='$Pauf'></input>";
			echo "<input type='hidden' name='Pbed'     value='$bed'></input>";
			echo "<input type='hidden' name='Psorter' value='$sorter'></input>";
			echo "<input type='hidden' name='Pweg'    value='5'></input>";
			$text = KTloeschen;
			echo "<div class='ffeld100'><input type='submit'  name='senden' value='$text'></input></form></div>";
		}
		// BA-Drucken
		if ($row ['numaktiv'] == 1) {
			if ($anzahlsdb > 0) {
				if ($stoff->BAdruckenOK ( $row ['id'] ) or ($row ['gefstoff'] == 0)) {
					$stil = "style='background-color:#110000'";
					$stil = '';
					if ($row ['gefstoff'] == 0) {
						// Knopffarbe für nicht Gefahrstoffe wird auf leich gelb gesetzt
						$stil = "style='width:9em; height: 35px; font-size:14pt; background-color:#FFFF00'";
						$stil = "style='background-color:#FFFF00'";
					}
					echo "<div class='dform'><form method='POST' action='prbagef.php' target='_blank'></div>";
					echo "<input type='hidden' name='Pid' value='$row[id]'></input>";
					$text = KTbaprint;
					echo "<div class='ffeld100'><input type='submit' name='senden' value='$text' $stil></input></div></form>";
				}
			}
		}
		echo "</div>"; // Ende der Zeile
		$z ++;
	}
	if ($z > KTSeitenlaenge) {
		$zeifarb = zeilenfarbe ( $z );
		echo "<div class='zeile $zeifarb'>";
		echo "<div class='ffeld100'><a class='knopf' href='#oben'>Oben</a><a name='unten'></a></div>";
		echo "</div>"; // Zeile
	}
	echo "</div>"; // Liste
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

?>

<script langauge="JavaScript">parent.frames["menue"].location.href="menue.php?senden=1";</script>
</body>
