<?php
// STAMMDATEN - TYP 2
session_start ();
header ( 'Content-Type: text/html; charset=UTF-8' );

$_SESSION ['aktiv'] = 2;
require_once ('A_M_verw10.php');
require_once ('cl_user.php');
require_once ('cl_recht.php');
require_once ('meine_daten.php');
require_once ('funktionen.php');
require_once ('datum.php');

$neutext = "Wollen Sie wirklich einen neuen Typ erfassen?";
$loetext1 = "Wollen Sie diesen Typ";
$loetext2 = "wirklich löschen";

$LTitel = 'Duktus-Verw.-Stammdaten';
$tabelle = 'rtyp';

$sql = "Select r.typ, r.benutzer, r.zeitstempel as 'zeit', r.nr
		    from rtyp as r";

$delta = 500;

$bed = '';
$Pindex = 0;
$Pauf = ' asc';
$Startsuche = ' where ';

$Ptext = '';
$Ptyp = '';
$Pstyp = ''; // Suchbegriff

$bed1 = '';

$Pnr = '';
$Pzeit = '';

$Pfeld = array (
		'r.typ' 
);
$Palias = array (
		'typ' 
);
$Maxfeld = sizeof($Palias);
                              
$Pueber = array (
		'Typ' 
);
$Pname = array (
		"Ptyp" 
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
	$mRecht = substr ( $user->BStammdaten, 3, 1 );
	echo $mRecht;
	
	if (isset ( $_POST ['senden'] )) {
		$Pindex      = $_POST ['Pindex'];
		$Pstyp = $_POST ['Pstyp'];
		
		$bed = $Startsuche;
		$nor = ' and';
		if ($Pstyp != '') {
			$bed1 = " " . $Pfeld [0] . " like '%$Pstyp%'";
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
		if (($_POST ['senden'] == KTtneu)) {
			$neusql = "Insert into rtyp (typ, benutzer) values('___Neuer Datensatz ____','$PUser')";
			#echo $neusql;
			if ($re->db->repl ( $neusql )) {
				$Ptext = "Datensatz erfolgreich erzeugt";
			}
			$sorter = $_POST ['Psorter'];
		}
		
		if (($_POST ['senden'] == 'loeschen')) {
			$Pnr = $_POST ['Pnr'];
			$Pzeit = $_POST ['Pzeit'];
			$delsql = "Delete from rtyp where nr = '$Pnr' and ((zeitstempel is NULL) or (zeitstempel = '$Pzeit') )";
			if ($re->db->repl ( $delsql )) {
				$Ptext = "Datensatz erfolgreich gelöscht";
			}
		}
		if (($_POST ['senden'] == KTspeichern)) {
			$Pnr = $_POST ['Pnr'];
			$Pzeit = $_POST ['Pzeit'];
			$Ptyp = $_POST ['Pgrundlage'];
			$upsql = "Update rtyp
			          set typ      = '$Ptyp',
			              benutzer = '$PUser'
			          where nr = '$Pnr' and 
			            ((zeitstempel is NULL) or (zeitstempel = '$Pzeit'))";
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
		echo "<input type='hidden' name='Pstyp'   value='$Pstyp'></input>";
		echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
		$text = KTtneu;
		echo "<div class='ffeld200'><input type='submit' name='senden' value='$text'></input></form></div>";
	}
	
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pstyp'   value='$Pstyp'></input>";
	echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
	echo "<input type='hidden' name='Pbed'     value='$bed'></input>";
	$text = KTaktual;
	echo "<div class='ffeld200'><input type='submit' name='senden' value='$text'></input></form></div>";
	FensterZu ();
	$farbe = '';
	if ($Ptext != '') {
		$farbe = 'gruen';
	}
	
	echo "<div class='ffeld400'>Anzahl der Typen: ", $Anzahl, "</div>";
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
			echo "<input type='hidden' name='Pstyp'    value='$Pstyp'></input>";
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
		echo "<div class='$Pformat[0]'><input type='text' name='Pstyp' value='$Pstyp' size=30 maxlenght=15></input></div>";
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
			
			if ($mRecht > KBerLesen) {
				echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
				echo "<input type='hidden' name='PUser'   value='$PUser'></input>";
				echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
				echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
				echo "<input type='hidden' name='Pstyp'   value='$Pstyp'></input>";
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
			
			if ($re->rtloeschenok ( $row ['nr'] ) > 0) {
				// Datensatz
				// löschen
				if ($mRecht > KBerAendern) {
					$text = $loetext1 . " \\n" . $row ['typ'] . " \\n" . $loetext2;
					$abfrage = "onSubmit='return okabfrage(\"$text\")'";
					echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' $abfrage target=''>";
					echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
					echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
					echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
					echo "<input type='hidden' name='Pnr'      value='$row[nr]'></input>";
					echo "<input type='hidden' name='Pzeit'    value='$row[zeit]'></input>";
					echo "<input type='hidden' name='Pstyp' value='$Pstyp'></input>";
					echo "<input type='hidden' name='senden'   value='loeschen'></input>";
					echo "<input type='image'  name='' src='gifs/6.ico' width='20' alt='l�schen'></input></form></div>";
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
