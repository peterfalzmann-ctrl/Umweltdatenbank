<?php
// STAMMDATEN - LIEFERANTEN 4
session_start ();
header ( 'Content-Type: text/html; charset=UTF-8' );

$_SESSION ['aktiv'] = 5;

require_once ('A_M_verw10.php');
require_once ('cl_sachverst.php');
require_once ('funktionen.php');
require_once ('meine_daten.php');
require_once ('cl_user.php');

$tabelle = 'tab_sachverst';
$delta = 100;
$farbe = 'hellblau';
$KTitel = 'Sachverständige';

$Pweg = 0;
$bed = ' where 1';
$startbed = ''; // bed;

$Pindex = 0;
$Ptext = '';
$Pname = '';
$Psname = '';

$bed1 = '';
$bed2 = '';

// hier stehen die Feldnamen f�r die Sortierung
$Pfeld = array (
		'name',
		'ap',
		'ort',
		'notruf',
		'tel' 
);
$Maxfeld = sizeof ( $Pfeld ); // Maximale Anzahl der Felder in der �berschrift
                              
// Hier stehen die Feldnamen f�r die Anzeige in der �berschrift
$Pueber = array (
		'Sachverständiger',
		'Ansprechpartner',
		'Ort',
		'Mobil',
		'Telefon' 
);

$Pdis = array (
		'',
		'',
		'',
		'',
		'' 
);

// Hier stehen die Formate f�r die einzelnen Felder
$Pformat = array (
		'ffeld500',
		'ffeld300',
		'ffeld200',
		'ffeld200',
		'ffeld200' 
);

// In diesem Feld wird die Anzeige f�r den Sortierungspfeil untergebracht
$Ppfeil = array (
		$Maxfeld 
);
for($i = 0; $i <= $Maxfeld; $i ++) {
	$Ppfeil [$i] = ' ';
}

$user = new cl_user ();
$sach = new cl_sachverst ();

$Pauf = ' asc';
$sorter = ' order by name asc';
$Ppfeil [$Pindex] = "<img src='pfeiloben.jpg'></img>";
$stil = '';

$PUser = $_SESSION ['MUser'];
$user = new cl_user ();

if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$mRecht = 0;
$mRecht = substr ( $user->BStammdaten, 6, 1 ); // auf User-Tabelle zugreifen und Berechtigung lesen
             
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
		$Ppfeil [$Ppfeilindex] = "<img src='pfeiloben.jpg'></img>";
	} else {
		$Ppfeil [$Ppfeilindex] = "<img src='pfeilunten.jpg'></img>";
	}
	// sorter = ' order by ' . $Pfeld [$Pindex] . '' . $Pauf;
	
	if (($_POST ['senden'] == KTsuchen) or ($_POST ['senden'] == KTsort) or ($_POST ['senden'] == KTaktual) or ($_POST ['senden'] == KTloeschen) or ($_POST ['senden'] == KNSeite) or ($_POST ['senden'] == KVSeite) or ($_POST ['senden'] == KESeite) or ($_POST ['senden'] == KLSeite)) {
		$nor = ' and';
		$bed1 = '';
		$bed4 = '';
		if (isset ( $_POST ['Psname'] ) and ($_POST ['Psname'] != '')) {
			$bed1 = " name like '%$_POST[Psname]%' ";
			$Psname = $_POST ['Psname'];
		}
		$bed = bedingung ( $bed, $bed1, $nor, $startbed );
	}
	if (($_POST ['senden'] == KTsuchen)) {
		$Seite = 1;
	}
	
	if (($_POST ['senden'] == KTaktual)) {
		// Daten nur aktualisieren aktuelle Seite neu aufrufen
		$sorter = $_POST ['Psorter'];
	}
	if (($_POST ['senden'] == KTloeschen)) {
		// Datensatz löschen
		$Pid = $_POST ['Pid'];
		$Pzeit = $_POST ['Pzeit'];
		if ($sach->loeschen ( $Pid, $PUser, $Pzeit )) {
			// Gefahrstoff gelöscht !!
		}
		$sorter = $_POST ['Psorter'];
	}
	if (($_POST ['senden'] == KTneu)) {
		// Datensatz löschen
		if ($sach->neuerSatz ( $PUser )) {
			// neuer Lieferant wurde angelegt
			// Sortierung richtig setzen damit der neue Datensatz auch als erstes angezeigt wird
			for($i = 0; $i <= $Maxfeld; $i ++) {
				$Ppfeil [$i] = ' ';
			}
			$Pauf = ' desc';
			$Ppfeil [0] = "<img src='pfeilunten.jpg'></img>";
			$sorter = ' order by ' . $Pfeld [0] . '' . $Pauf;
		} else {
			$sorter = $_POST ['Psorter'];
		}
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

// f ($bed == $startbed) {
// $bed = $bed;
//

if (! isset ( $_POST ['Pu'] )) {
	$Pu = 0;
} else {
	$Pu = $_POST ['Pu'];
}
if (isset ( $_POST ['senden'] )) {
	$Pweg = blaettern ( $_POST ['senden'] );
}

// # Anpassungen hier nötig
$sach->sql2 = "Select count(*) as 'Anzahl' from " . $tabelle . "  " . $bed;
$sach->sql2 = $sach->sql2 . " ";
// cho $sach->sql2;

$eSaktiv = '';
$vSaktiv = '';
$nSaktiv = '';
$lSaktiv = '';

$Anzahl = $sach->Anzahl ();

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

if ($sach->suche ( $Pu, $delta, $bed, $sorter )) {
	$feldtype = 'text';
	// Knopf für die Erzeugung eines neuen Datensatzes
	echo "<div class='zeile0fix hellgrau'>";
	if ($mRecht > KBerLesen) {
		$text = "Wollen Sie wirklich einen neuen Sachverständigen anlegen?";
		$abfrage = "onSubmit='return okabfrage(\"$text\")'";
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target='' $abfrage></div>";
		echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
		echo "<input type='hidden' name='Pindex'    value='$Pindex'></input>";
		echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
		$text = KTneu;
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
	}
	
	echo "<div class='ffeld200'>&nbsp;</div>";
	echo "<div class='ffeld100'>Datensätze: </div>";
	echo "<div class='ffeld100'>", $Anzahl, "</div>";
	echo "<div class='ffeld200'>&nbsp;</div>";
	
	$Seiten = ceil ( $Anzahl / $delta ) + 1;
	if ($Seiten > 1) {
		echo "<div class='dform'>";
		echo "<form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pu'        value='$Pu'></input>";
		echo "<input type='hidden' name='Psname'    value='$Psname'></input>";
		echo "<input type='hidden' name='Pindex'    value='$Pindex'></input>";
		echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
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
	echo "<div class='$Pformat[0]'><input name='Psname'  value= '$Psname' size='60' > </input></div>";
	// cho "<div class='$Pformat[1]'>&nbsp;</div>";
	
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
		echo "<input type='hidden' name='senden'   value='$sorttext'></input>";
		echo "<div class='$text'><input type='submit' $Pdis[$i] name='PSorter' value='$Pueber[$i]'></input>", $Ppfeil [$i], "</form></div>";
	}
	echo "</div>"; // Ende der Zeile
	echo "<div id='tabellenliste3'>";
	$z = 1;
	while ( $row = $sach->vsuche->fetch_assoc () ) {
		$zeifarb = zeilenfarbe ( $z );
		echo "<div class='zeile $zeifarb'>";
		echo "<div class='dform'><form method='POST' action='A_M_verw30a.php' target='_blank'></div>";
		echo "<input type='hidden' name='Pnr'   value='$row[nr]'></input>";
		
		for($i = 0; $i < $Maxfeld; $i ++) {
			echo "<div class='$Pformat[$i]'>&nbsp;", substr ( $row [$Pfeld [$i]], 0, 30 ), "</div>";
		}
		$text = KTbearb;
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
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

?>

<script langauge="JavaScript">parent.frames["menue"].location.href="menue.php?senden=1";</script>
</body>
