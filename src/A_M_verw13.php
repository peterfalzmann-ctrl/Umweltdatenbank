<?php
// STAMMDATEN _ RECHTSGRUNDLAGEN 1
session_start ();
header ( 'Content-Type: text/html; charset=UTF-8' );

$_SESSION ['aktiv'] = 1;
require_once ('A_M_verw10.php');
require_once ('cl_user.php');
require_once ('cl_recht.php');
require_once ('meine_daten.php');
require_once ('funktionen.php');
require_once ('datum.php');

$neutext = "Wollen Sie wirklich eine neue R.-grundlage erfassen?";
$loetext1 = "Wollen Sie diese R.-grundlage";
$loetext2 = "wirklich löschen";

$LTitel = 'Duktus-Verw.-Stammdaten';
$tabelle = 'rgrundlage';

$sql = "Select r.nr, r.grundlage, r.benutzer, r.zeitstempel as 'zeit'
		    from rgrundlage as r";

$delta = 500;

$bed = '';
$Pindex = 0;
$Pauf = ' asc';
$Startsuche = ' where ';

$Ptext = '';
$Pgrundlage = '';
$Psgrundlage = ''; // Suchbegriff

$bed1 = '';

$Pnr = '';
$Pzeit = '';

$Pfeld = array (
		'r.nr' 
);
$Palias = array (
		'grundlage' 
);
$Maxfeld = sizeof($Palias);
                              
$Pueber = array (
		'Rechtsgrundlage' 
);
$Pname = array (
		"Pgrundlage" 
);

$Pdis = array (
		'' 
);

$Pformat = array (
		'ffeld400' 
);
$Psize = array (
		'size=60' 
);

$Ppfeil = array (
		$Maxfeld 
);
for($i = 0; $i <= $Maxfeld; $i ++) {
	$Ppfeil [$i] = ' ';
}

$user = new cl_user ();
$re = new cl_recht ();

$Pfeiloben = KPfeilo;
$Pfeilunten = KPfeilu;

$sorter = ' order by ' . $Pfeld [$Pindex] . '' . $Pauf;
$Ppfeil [$Pindex] = "<img src='$Pfeiloben'></img>";

$stil = '';

if (! isset ( $_SESSION ['MUser'] )) {
	echo "Bitte melden Sie sich neu an!!";
	FensterZu ();
} else {
	$PUser = $_SESSION ['MUser'];
	$user = new cl_user ();
	if (! $user->stelleberechtigung ( $PUser )) {
		die ();
	}
	$mRecht = substr ( $user->BStammdaten, 2, 1 );
	
	if (isset ( $_POST ['senden'] )) {
		$Pindex      = $_POST ['Pindex'];
		$Psgrundlage = $_POST ['Psgrundlage'];
		
		$bed = $Startsuche;
		$nor = ' and';
		if ($Pstyp != '') {
			$bed1 = " " . $Pfeld [0] . " like '%$Psgrundlage%'";
		}
		$bed = bedingung ( $bed, $bed1, $nor, $Startsuche );
		
		if ($bed == $Startsuche) {
			$bed = $bed . '1';
		}
		// Sortierung
		// setzen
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
		
		if (($_POST ['senden'] == KTaktual)) {
			$sorter = $_POST ['Psorter'];
		}
		if (($_POST ['senden'] == KTneurg)) {
			$neusql = "Insert into rgrundlage (grundlage, benutzer) values('___Neuer Datensatz ____','$PUser')";
			#echo $neusql;
			if ($re->db->repl ( $neusql )) {
				$Ptext = "Datensatz erfolgreich erzeugt";
			}
			$sorter = $_POST ['Psorter'];
		}
		
		if (($_POST ['senden'] == 'loeschen')) {
			$Pnr = $_POST ['Pnr'];
			$Pzeit = $_POST ['Pzeit'];
			$delsql = "Delete from rgrundlage where nr = '$Pnr' and ((zeitstempel is NULL) or (zeitstempel = '$Pzeit') )";
			if ($re->db->repl ( $delsql )) {
				$Ptext = "Datensatz erfolgreich gelöscht";
			}
		}
		if (($_POST ['senden'] == KTspeichern)) {
			$Pnr = $_POST ['Pnr'];
			$Pzeit = $_POST ['Pzeit'];
			$Pgrundlage = $_POST ['Pgrundlage'];
			$upsql = "Update rgrundlage
			          set grundlage= '$Pgrundlage',
			              benutzer = '$PUser'
			          where nr = '$Pnr' and 
			            ((zeitstempel is NULL) or (zeitstempel = '$Pzeit'))";
			#echo $upsql;
			if ($re->db->repl ( $upsql )) {
				$Ptext = 'Daten wurden erfolgreich gespeichert';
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
	$sql = $sql . $bed . $sorter;
	// cho
	// $sql;
	$re->sql2 = "Select count(*) as 'Anzahl' from " . $tabelle . " as r " . $bed;
	$Anzahl = $re->Anzahl ();
	
	require_once ('java.php');
	
	// Knopf neuer Datensatz
	echo "<div class='zeile0fixelb hellgruen'>";
	#echo "<div class='zeile'>";
	
	if ($mRecht > KBerLesen) {
		$abfrage = "onSubmit='return okabfrage(\"$neutext\")'";
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' $abfrage target=''></div>";
		echo "<input type='hidden' name='PUser' value='$PUser'></input>";
		echo "<input type='hidden' name='Pnr'   value='0'></input>";
		echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
		echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
		echo "<input type='hidden' name='Psgrundlage'   value='$Psgrundlage'></input>";
		echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
		$text = KTneurg;
		echo "<div class='ffeld200'><input type='submit' name='senden' value='$text'></input></form></div>";
	}
	
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Psgrundlage'   value='$Psgrundlage'></input>";
	echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
	echo "<input type='hidden' name='Pbed'     value='$bed'></input>";
	$text = KTaktual;
	echo "<div class='ffeld200'><input type='submit' name='senden' value='$text'></input></form></div>";
	FensterZu ();
	$farbe = '';
	if ($Ptext != '') {
		$farbe = 'gruen';
	}
	
	echo "<div class='ffeld400'>Anzahl der Rechtsgrundlagen: ", $Anzahl, "</div>";
	echo "<div class='ffeld400 $farbe'>$Ptext</div>";
	echo "</div>"; 
	if ($re->sqlausf ( $sql )) {
		$feldtype = 'text';
		echo "<div class='zeile1fixelb hellgrau'>";
		for($i = 0; $i < $Maxfeld; $i ++) {
			$text = $Pformat [$i] . ' fett';
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
			echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
			echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
			echo "<input type='hidden' name='Pindex'   value='$i'></input>";
			echo "<input type='hidden' name='Psgrundlage'    value='$Psgrundlage'></input>";
			echo "<input type='hidden' name='senden'   value='sortieren'></input>";
			echo "<div class='$text'><input type='submit' $Pdis[$i] name='PSorter' value='$Pueber[$i]'></input>", $Ppfeil [$i], "</form></div>";
		}
		echo "</div>";
		echo "<div class='zeile2fixelb hellgrau'>";		
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
		echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
		echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
		echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
		echo "<div class='$Pformat[0]'><input type='text' name='Psgrundlage' value='$Psgrundlage' size=30 maxlenght=15></input></div>";
		$text = KTsuchen;
		echo "<div class='ffeld200'><input type='submit' name='senden' value='$text'></input></form></div>";
		echo "</div>"; 
		
		$z = 0;
		for($i = 0; $i < $Maxfeld; $i ++) {
			$vname [0] = 'Pgrundlage'; // Variablenname
		}
		
		echo "<div id='listenbox'>";
		while ( $row = $re->ressql->fetch_assoc () ) {
			$zeifarb = zeilenfarbe ( $z );
			echo "<div class='zeile $zeifarb'>";
			$i = 0;
			$feld = $row [$Palias [$i]]; // Feldinhalt
			$groesse = $Psize [$i]; // Gr��e
			
			if ($mRecht >= KBerLesen) {
				echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
				echo "<input type='hidden' name='PUser'   value='$PUser'></input>";
				echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
				echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
				echo "<input type='hidden' name='Psgrundlage'   value='$Psgrundlage'></input>";
				echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
				echo "<input type='hidden' name='Pnr'     value='$row[nr]'></input>";
				echo "<input type='hidden' name='Pzeit'   value='$row[zeit]'></input>";
			}
			for($i = 0; $i < $Maxfeld; $i ++) {
				$feld = $row [$Palias [$i]]; // Feldinhalt
				$groesse = $Psize [$i]; // Größe
				echo "<div class='$Pformat[$i]'>&nbsp;<input type='text' name='$vname[$i]' value='$feld' $groesse></input></div>";
			}
			if ($mRecht > KBerLesen) {
				$knopf = KTspeichern;
				echo "<div class='ffeld100'><input type='submit' name='senden' value='$knopf'></input></div>";
				echo "</form>";
			}
			
			if ($re->rgloeschenok ( $row ['nr'] ) > 0) {
				// Datensatz
				// löschen
				if ($mRecht > KBerAendern) {
					$text = $loetext1 . " \\n" . $row ['grundlage'] . " \\n" . $loetext2;
					$abfrage = "onSubmit='return okabfrage(\"$text\")'";
					echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' $abfrage target=''>";
					echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
					echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
					echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
					echo "<input type='hidden' name='Pnr'      value='$row[nr]'></input>";
					echo "<input type='hidden' name='Pzeit'    value='$row[zeit]'></input>";
					echo "<input type='hidden' name='Psgrundlage' value='$Psgrundlage'></input>";
					echo "<input type='hidden' name='senden'   value='loeschen'></input>";
					echo "<input type='image'  name='' src='gifs/6.ico' width='20' alt='löschen'></input></form></div>";
				}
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
}
?>

</body>
