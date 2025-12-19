<?php
// STAMMDATEN - INHALTSSTOFFE 5
session_start ();
header ( 'Content-Type: text/html; charset=UTF-8' );

$_SESSION ['aktiv'] = 7;
require_once ('A_M_verw10.php');
require_once ('cl_user.php');
require_once ('cl_gebinde.php');
require_once ('meine_daten.php');
require_once ('funktionen.php');

$user = new cl_user ();
$stamm = new cl_gebinde ();
$PUser = $_SESSION ['MUser'];
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
#$mRecht = 0;
$mRecht = substr ( $user->BStammdaten, 7, 1 );

$LTitel = 'Duktus-Verw.-Stammdaten';
$tabelle = 'tab_gebinde';

$sql = "Select t.id, t.gebinde, t.menge, t.einheit, t.benutzer, t.zeitstempel as 'zeit'
		    from tab_gebinde as t";

$delta = 150;

$Pweg = 0;
$Pu = 0;
$nor = ' and';
$bed = ' where t.id > 0';
$startbed = ''; // bed;

$Pindex = 0;
$Ptext = '';
$Pauf = ' asc';
$Startsuche = ' where ';

$Psgebinde = '';

$Pzeit = '';

$Pfeld = array (
		't.gebinde',
		't.menge',
		't.einheit' 
);
$Palias = array (
		'gebinde',
		'menge',
		'einheit' 
);
$Maxfeld = sizeof ( $Palias );

$Pueber = array (
		'Gebinde',
		'Menge',
		'Einheit' 
);
$Pname = array (
		'Pgebinde',
		'Pmenge',
		'Peinheit' 
);
$Pneuname = array (
		'Pngebinde',
		'Pnmenge',
		'Pneinheit' 
);

$Pdis = array (
		'',
		'disabled',
		'disabled' 
);

$Pformat = array (
		'ffeld300',
		'ffeld150 rechts',
		'ffeld100 rechts' 
);
$Psize = array (
		'size=40',
		'size=6',
		'size=2' 
);

$Ppfeil = array (
		$Maxfeld 
);
for($i = 0; $i <= $Maxfeld; $i ++) {
	$Ppfeil [$i] = ' ';
}
// cho "<br><br><br><br>", $sql, "<br>";

$Pngebinde = '';
$Pnmenge = '';
$Pneinheit = '';

$Pfeiloben = KPfeilo;
$Pfeilunten = KPfeilu;

// sorter = ' order by ' . $Pfeld [$Pindex] . '' . $Pauf;
$sorter = ' order by t.gebinde, t.einheit, t.menge ' . $Pauf;
$Ppfeil [$Pindex] = "<img src='$Pfeiloben'></img>";

$stil = '';

if (isset ( $_POST ['senden'] )) {
	$Pindex = $_POST ['Pindex'];
	
	// Sortierung setzen
	$Ppfeilindex = $Pindex;
	$Pauf = $_POST ['Pauf'];
	$Ppfeil = array (
			$Maxfeld 
	);
	for($i = 0; $i <= $Maxfeld; $i ++) {
		$Ppfeil [$i] = ' ';
	}
	if ($Pauf == ' asc') {
		$Ppfeil [$Ppfeilindex] = "<img src='$Pfeiloben'></img>";
	} else {
		$Ppfeil [$Ppfeilindex] = "<img src='$Pfeilunten'></img>";
	}
	// sorter = ' order by ' . $Pfeld [$Pindex] . '' . $Pauf;
	
	if (($_POST ['senden'] == KTsuchen) or ($_POST ['senden'] == KTsort) or ($_POST ['senden'] == KTaktual) or ($_POST ['senden'] == KTaendern) or ($_POST ['senden'] == KNSeite) or ($_POST ['senden'] == KVSeite) or ($_POST ['senden'] == KESeite) or ($_POST ['senden'] == KLSeite)) {
		
		$bed1 = '';
		$sorter = $_POST ['Psorter'];
		if (isset ( $_POST ['Psgebinde'] ) and ($_POST ['Psgebinde'] != '')) {
			$bed1 = " t.gebinde like '%$_POST[Psgebinde]%' ";
			$Psgebinde = $_POST ['Psgebinde'];
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
		}
	}
	if (($_POST ['senden'] == KTsuchen)) {
		$Seite = 1;
	}
	
	if (($_POST ['senden'] == KTaktual)) {
		$sorter = $_POST ['Psorter'];
	}
	
	if (($_POST ['senden'] == KTneu)) {
		$Pngebinde = $_POST ['Pngebinde'];
		$Pnmenge = $_POST ['Pnmenge'];
		$Pneinheit = $_POST ['Pneinheit'];
		if (! $stamm->gebindevorhanden ( $Pnmenge, $Pneinheit, $Pngebinde )) {
			// Gebinde schon vorhanden
			$Ptext = 'Gebinde ist schon vorhanden';
		} else {
			if ($stamm->neuerSatz ( $PUser, $Pngebinde, $Pnmenge, $Pneinheit )) {
				// Ok der Input war erfolgreich
				$Ptext = 'Gebinde wurde erfolgreich angelegt';
			}
		}
	}
	
	if (($_POST ['senden'] == KTaendern)) {
		$Pid = $_POST ['Pid'];
		$Pzeit = $_POST ['Pzeit'];
		$Pgebinde = $_POST ['Pgebinde'];
		$Peinheit = $_POST ['Peinheit'];
		$Pmenge = $_POST ['Pmenge'];
		if (! $stamm->gebindevorhanden ( $Pmenge, $Peinheit, $Pgebinde )) {
			// Gebinde schon vorhanden
			$Ptext = 'Gebinde ist schon vorhanden';
		} else {
			if ($stamm->updgebinde ( $Pid, $Pgebinde, $Peinheit, $Pmenge, $PUser, $Pzeit )) {
				$Ptext = $stamm->Meldung; // Daten wurden erfolgreich gespeichert'; }
			}
		}
	}
	
	if (($_POST ['senden'] == 'sortieren')) {
		if ($Pauf == ' asc') {
			$Pauf = ' desc';
			$Ppfeil [$Ppfeilindex] = "<img src='$Pfeilunten'></img>";
		} else {
			$Pauf = ' asc';
			$Ppfeil [$Ppfeilindex] = "<img src='$Pfeiloben'></img>";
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

$eSaktiv = '';
$vSaktiv = '';
$nSaktiv = '';
$lSaktiv = '';
$sql = $sql . $bed . $sorter;
$stamm->sql2 = "Select count(*) as 'Anzahl' from " . $tabelle . " as t " . $bed;
$Anzahl = $stamm->Anzahl ();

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

// Limite für die Blätterfunktion einfügen
$limit = " Limit " . $Pu . ", " . $delta;
$sql = $sql . $limit;
require_once ('java.php');

echo "<div class='zeile0fix hellgrau'>";
$farbe = '';
$neutext = "Wollen Sie wirklich ein neues Gebinde erfassen?";

echo "<div class='ffeld100'>&nbsp;</div>";
echo "<div class='ffeld400'>Anzahl der Gebinde: ", $Anzahl, "</div>";
if ($Ptext != '') {
	echo "<div class='ffeld400 rot'>", $Ptext, "</div>";
}
$Seiten = ceil ( $Anzahl / $delta ) + 1;
if ($Seiten > 2) {
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pu'        value='$Pu'></input>";
	echo "<input type='hidden' name='Psgebinde' value='$Psgebinde'></input>";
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
	echo "<div class='ffeld200'>Seite: ", sprintf ( '%01.0d', ceil ( $Pu / $delta ) + 1 ), " von ", sprintf ( '%01.0d', ($Anzahl / $delta) + 1 ), "</div>";
}
echo "</div>";
if ($stamm->sqlausf ( $sql )) {
	$feldtype = 'text';
	// cho "<div class='zeile1fixelb hellgrau'>";
	echo "<div class='zeile1fix'>";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Psorter'   value='$sorter'></input>";
	$groesse = $Psize [0]; // Größe
	echo "<div class='$Pformat[0]'><input name='Psgebinde'  value= '$Psgebinde' $groesse> </input></div>";
	
	$text = KTsuchen;
	echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
	echo "</div>";
	echo "</div>";
	
	echo "<div class='zeile2fix hellgrau'>";
	for($i = 0; $i < $Maxfeld; $i ++) {
		$text = $Pformat [$i] . ' fett';
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
		echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
		echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
		echo "<input type='hidden' name='Psgebinde' value='$Psgebinde'></input>";
		echo "<input type='hidden' name='Pindex'   value='$i'></input>";
		echo "<input type='hidden' name='senden'   value='sortieren'></input>";
		echo "<div class='$text'><input type='submit' $Pdis[$i] name='PSorter' value='$Pueber[$i]'></input>", $Ppfeil [$i], "</form></div>";
	}
	echo "</div>";
	
	$z = 0;
	for($i = 0; $i < $Maxfeld; $i ++) {
		$vname [0] = 'Pgrundlage'; // Variablenname
	}
	
	echo "<div id='listenbox'>";
	if ($mRecht >= KBerAendern) {
		$zeifarb = 'hellgruen';
		echo "<div class='zeile $zeifarb'>";
		$abfrage = "onSubmit='return okabfrage(\"$neutext\")'";
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' $abfrage target=''></div>";
		echo "<input type='hidden' name='Pu'        value='$Pu'></input>";
		echo "<input type='hidden' name='Psgebinde' value='$Psgebinde'></input>";
		echo "<input type='hidden' name='Pindex'    value='$Pindex'></input>";
		echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
		echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
		echo "<input type='hidden' name='Pbed'     value='$bed'></input>";
		$i = 0;
		echo "<div class='$Pformat[$i]'>&nbsp;";
		echo "<select name='$Pneuname[$i]' size = 1>";
		foreach ( $FGebinde as $feld ) {
			echo "<option value='$feld'>", $feld, "</option>";
		}
		echo "</select>";
		echo "</div>";
		$i = 1;
		$feld = $$Pneuname [$i]; // Feldinhalt
		$groesse = $Psize [$i]; // Größe
		$dis1 = '';
		echo "<div class='$Pformat[$i]'>&nbsp;<input type='text' name='$Pneuname[$i]' value='$feld' $groesse' $dis1></input></div>";
		
		echo "<div class='$Pformat[2]'>&nbsp;";
		echo "<select name='$Pneuname[2]' size = 1>";
		foreach ( $FGebindeEinheiten as $feld ) {
			echo "<option value='$feld'>", $feld, "</option>";
		}
		echo "</select>";
		echo "</div>";
		$text = KTneu;
		echo "<div class='ffeld50'>&nbsp;</div>";
		echo "<div class='ffeld200'><input type='submit' name='senden' value='$text'></input></form></div>";
		
		echo "</div>";
	}
	$z ++;
	while ( $row = $stamm->ressql->fetch_assoc () ) {
		if ($mRecht >= KBerAendern) {
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
			echo "<input type='hidden' name='Pu'        value='$Pu'></input>";
			echo "<input type='hidden' name='Psgebinde' value='$Psgebinde'></input>";
			echo "<input type='hidden' name='Pindex'    value='$Pindex'></input>";
			echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
			echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
			echo "<input type='hidden' name='Pid'      value='$row[id]'></input>";
			echo "<input type='hidden' name='Pzeit'    value='$row[zeit]'></input>";
			
			echo "<input type='hidden' name='Pbed'     value='$bed'></input>";
		}
		$zeifarb = zeilenfarbe ( $z );
		echo "<div class='zeile $zeifarb'>";
		// Erfassung des Gebindes
		$i = 0;
		$feld = $row [$Palias [$i]]; // Feldinhalt
		echo "<div class='$Pformat[$i]'>&nbsp;";
		echo "<select name='$Pname[$i]' size = 1>";
		foreach ( $FGebinde as $gebindefeld ) {
			if ($gebindefeld == $feld) {
				echo "<option value='$gebindefeld' selected>", $gebindefeld, "</option>";
			} else {
				echo "<option value='$gebindefeld'>", $gebindefeld, "</option>";
			}
		}
		echo "</select>";
		echo "</div>";
		
		// Erfassung der Menge
		$i = 1;
		$feld = $row [$Palias [$i]]; // Feldinhalt
		$groesse = $Psize [$i]; // Größe
		$dis1 = '';
		echo "<div class='$Pformat[$i]'>&nbsp;<input type='text' name='$Pname[$i]' value='$feld' $groesse' $dis1></input></div>";
		
		// Erfassung der Mengeneinheit
		$i = 2;
		$feld = $row [$Palias [$i]]; // Feldinhalt
		echo "<div class='$Pformat[$i]'>&nbsp;";
		echo "<select name='$Pname[$i]' size = 1>";
		foreach ( $FGebindeEinheiten as $gebindefeld ) {
			if ($gebindefeld == $feld) {
				echo "<option value='$gebindefeld' selected>", $gebindefeld, "</option>";
			} else {
				echo "<option value='$gebindefeld'>", $gebindefeld, "</option>";
			}
		}
		echo "</select>";
		echo "</div>";
		if ($mRecht >= KBerAendern) {
			$text = KTaendern;
			echo "<div class='ffeld50'>&nbsp;</div>";
			echo "<div class='ffeld200'><input type='submit' name='senden' value='$text'></input></form></div>";
		}
		
		echo "</div>";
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

</body>
