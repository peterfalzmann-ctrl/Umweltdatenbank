<?php
// STAMMDATEN - INHALTSSTOFFE 5
session_start ();
header ( 'Content-Type: text/html; charset=UTF-8' );

$_SESSION ['aktiv'] = 6;
require_once ('A_M_verw10.php');
require_once ('cl_user.php');
require_once ('cl_stoffdaten.php');
require_once ('meine_daten.php');
require_once ('funktionen.php');

$user = new cl_user ();
$stamm = new cl_stoffdaten ();
$PUser = $_SESSION ['MUser'];
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$mRecht = 0;
$mRecht = substr ( $user->BStammdaten, 7, 1 );

$neutext = "Wollen Sie wirklich einen neuen Inhaltsstoff erfassen?";
$loetext1 = "Wollen Sie diesen Inhaltsstoff: ";
$loetext2 = " wirklich löschen ?";

$LTitel = 'Duktus-Verw.-Stammdaten';
$tabelle = 'tab_gef_inhalt';

$sql = "Select t.cas, t.name, t.ag1, t.ag2, t.benutzer, t.zeitstempel as 'zeit'
		    from tab_gef_inhalt as t";

$delta = 100;

$Pweg = 0;
$Pu = 0;
$bed = ' where 1';
$startbed = ''; // bed;


$Pindex = 0;
$Pauf = ' asc';
$Startsuche = ' where ';

$Pname = '';
$Pcas = '';
$Pscas = '';
$Psname = '';
$Paltcas = '';

$Pzeit = '';

$Pfeld = array (
		't.cas',
		't.name',
		't.ag1',
		't.ag2' 
);
$Palias = array (
		'cas',
		'name',
		'ag1',
		'ag2' 
);
$Maxfeld = sizeof ( $Palias );

$Pueber = array (
		'CAS-Nr.',
		'Inhaltsstoff',
		'AGW ppm',
		'AGW mg/m3' 
);
$Pname = array (
		"cas",
		'name',
		'ag1',
		'ag2' 
);

$Pdis = array (
		'',
		'',
		'disabled',
		'disabled' 
);

$Pformat = array (
		'ffeld300',
		'ffeld700',
		'ffeld200',
		'ffeld200' 
);
$Psize = array (
		'size=20',
		'size=90',
		'size=15',
		'size=15' 
);

$Ppfeil = array (
		$Maxfeld 
);
for($i = 0; $i <= $Maxfeld; $i ++) {
	$Ppfeil [$i] = ' ';
}

$Pfeiloben = KPfeilo;
$Pfeilunten = KPfeilu;

$sorter = ' order by ' . $Pfeld [$Pindex] . '' . $Pauf;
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
	$sorter = ' order by ' . $Pfeld [$Pindex] . '' . $Pauf;
	
	if (($_POST ['senden'] == KTsuchen) or ($_POST ['senden'] == KTsort) or ($_POST ['senden'] == KTaktual) or ($_POST ['senden'] == KTspeichern) or 
	    ($_POST ['senden'] == KNSeite) or ($_POST ['senden'] == KVSeite) or ($_POST ['senden'] == KESeite) or ($_POST ['senden'] == KLSeite)) {
		$nor = ' and';
		$bed1 = '';
		if (isset ( $_POST ['Psname'] ) and ($_POST ['Psname'] != '')) {
			$bed1 = " t.name like '%$_POST[Psname]%' ";
			$Psname = $_POST ['Psname'];
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
		}
		if (isset ( $_POST ['Pscas'] ) and ($_POST ['Pscas'] != '')) {
			$bed1 = " t.cas like '%$_POST[Pscas]%' ";
			$Pscas = $_POST ['Pscas'];
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
		}
		
	}
	if (($_POST ['senden'] == KTsuchen)) {
		$Seite = 1;
	}
	
	if (($_POST ['senden'] == KTaktual)) {
		$sorter = $_POST ['Psorter'];
	}
	
	if (($_POST ['senden'] == KTloeschen)) {
		$Pcas  = $_POST ['Pcas'];
		$Pzeit = $_POST ['Pzeit'];
		$delsql = "Delete from tab_gef_inhalt where cas = '$Pcas' and ((zeitstempel is NULL) or (zeitstempel = '$Pzeit') )";
		#echo "<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>", $delsql;
		if ($stamm->db->repl ( $delsql )) {
		// $Ptext = "Datensatz erfolgreich gelöscht";
		}
	}
	if (($_POST ['senden'] == KTneu)) {
      $zeit = 'XX' . date('H:i:s');
		$neusql = "Insert into tab_gef_inhalt (cas, name, ag1, ag2, benutzer, status)
				       values ('$zeit','___neuer Datensatz','', '', '$PUser', 0 )";
		#echo "<br><br><br><br><br><br><br><br><br><br><br><br><br>", $neusql;
		for($i = 0; $i <= $Maxfeld; $i ++) {
			$Ppfeil [$i] = ' ';
		}
		if ($stamm->db->repl ( $neusql )) {
		   $Pauf = ' desc';
		   $Ppfeil [0] = "<img src='$Pfeilunten'></img>";
		   $sorter = ' order by ' . $Pfeld [0] . '' . $Pauf;
		}
	}
	if (($_POST ['senden'] == KTspeichern)) {
		$Pnr     = $_POST ['Pnr'];
		$Pzeit   = $_POST ['Pzeit'];
		$cas     = $_POST ['cas'];
		$altcas  = $_POST ['Paltcas'];
		$name    = $_POST ['name'];
		$ag1     = $_POST ['ag1'];
		$ag2     = $_POST ['ag2'];
		if ($stamm->updateinhalt ($altcas, $cas, $name, $ag1, $ag2, $PUser, $Pzeit) ) {
		  $Ptext = $stamm->sql;   #'Daten wurden erfolgreich gespeichert';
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
$limit = " Limit " . $Pu . ", " .  $delta;
$sql = $sql . $limit;
require_once ('java.php');

// Knopf neuer Datensatz
echo "<div class='zeile0fix hellgrau'>";

if ($mRecht >= KBerAendern) {
	$abfrage = "onSubmit='return okabfrage(\"$neutext\")'";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' $abfrage target=''></div>";
	echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
	echo "<input type='hidden' name='Pnr'      value='0'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
	$text = KTneu;
	echo "<div class='ffeld200'><input type='submit' name='senden' value='$text'></input></form></div>";
}

$farbe = '';

echo "<div class='ffeld100'>&nbsp;</div>";
echo "<div class='ffeld400'>Anzahl der Inhaltsstoffe: ", $Anzahl, "</div>";
$Seiten = ceil ( $Anzahl / $delta ) + 1;
if ($Seiten > 1) {
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pu'        value='$Pu'></input>";
	echo "<input type='hidden' name='Psname'    value='$Psname'></input>";
	echo "<input type='hidden' name='Pscas'    value='$Pscas'></input>";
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
	echo "<div class='ffeld200'>Seite: ", sprintf ( '%01.0d', ceil ( $Pu / $delta ) + 1 ), " von ", sprintf ( '%01.0d', ($Anzahl / $delta) + 1 ),"</div>";
}
echo "</div>";

if ($stamm->sqlausf ( $sql )) {
	$feldtype = 'text';
	#echo "<div class='zeile1fixelb hellgrau'>";
	echo "<div class='zeile1fix'>";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Psorter'   value='$sorter'></input>";
	$groesse = $Psize [0]; // Größe
	echo "<div class='$Pformat[0]'><input name='Pscas'  value= '$Pscas' $groesse> </input></div>";
	$groesse = $Psize [1]; // Größe
	echo "<div class='$Pformat[1]'><input name='Psname'  value= '$Psname' $groesse> </input></div>";
	
	$text = KTsuchen;
	echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
	echo "</div>";
	#echo "</div>";
	
	echo "<div class='zeile2fix hellgrau'>";
	for($i = 0; $i < $Maxfeld; $i ++) {
		$text = $Pformat [$i] . ' fett';
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
		echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
		echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
		echo "<input type='hidden' name='Psname'    value='$Psname'></input>";
		echo "<input type='hidden' name='Pscas'    value='$Pscas'></input>";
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
	while ( $row = $stamm->ressql->fetch_assoc () ) {
		$zeifarb = zeilenfarbe ( $z );
		echo "<div class='zeile $zeifarb'>";
		$i = 0;
		$feld = $row [$Palias [$i]]; // Feldinhalt
		$groesse = $Psize [$i];      // Größe
		
		if ($mRecht >= KBerLesen) {
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
			echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
			echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
			echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
			echo "<input type='hidden' name='Psname'   value='$Psname'></input>";
			echo "<input type='hidden' name='Pscas'    value='$Pscas'></input>";
			
			echo "<input type='hidden' name='Paltcas'  value='$row[cas]'></input>";
			echo "<input type='hidden' name='cas'     value='$row[cas]'></input>";
			
			echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
			echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
			echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
			echo "<input type='hidden' name='Pzeit'    value='$row[zeit]'></input>";
		}
		$anzahl = $stamm->casvorhanden($row['cas']);
		$dis = '';
		if ($anzahl > 0) {
			$dis = 'disabled';
		}
		for($i = 0; $i < $Maxfeld; $i ++) {
			$feld = $row [$Palias [$i]]; // Feldinhalt
			$groesse = $Psize [$i]; // Größe
			$dis1 = '';
			if ($i == 0) {
				$dis1 = $dis;
			}
			echo "<div class='$Pformat[$i]'>&nbsp;<input type='text' name='$Pname[$i]' value='$feld' $groesse' $dis1></input></div>";
		}
		// ermitteln ob dieser Stoff schon benutzt wird
		
		if ($mRecht > KBerLesen) {
			$knopf = KTspeichern;
			echo "<div class='ffeld100'><input type='submit' name='senden' value='$knopf'></input></div>";
			echo "</form>";
		}
		
		if ( ( $mRecht >= KBerLesen) and ($dis == '')) {
			$loetext = $loetext1 . $row['cas'] . $loetext2;
			$abfrage = "onSubmit='return okabfrage(\"$loetext\")'";
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target='' $abfrage></div>";
			echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
			echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
			echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
			echo "<input type='hidden' name='Psname'   value='$Psname'></input>";
			echo "<input type='hidden' name='Pscas'    value='$Pscas'></input>";
			echo "<input type='hidden' name='Pcas'     value='$row[cas]'></input>";
			echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
			echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
			echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
			echo "<input type='hidden' name='Pzeit'    value='$row[zeit]'></input>";
			$knopf = KTloeschen;
			echo "<div class='ffeld100'><input type='submit' name='senden' value='$knopf'></input></div>";
			echo "</form>";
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
