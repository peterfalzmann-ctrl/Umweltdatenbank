<?php
// STAMMDATEN - ABTEILUNGEN 3
session_start ();
header ( 'Content-Type: text/html; charset=UTF-8' );

$_SESSION ['aktiv'] = 3;
require_once ('A_M_verw10.php');
require_once ('cl_user.php');
require_once ('cl_abteilungen.php');
require_once ('meine_daten.php');
require_once ('funktionen.php');
require_once ('datum.php');

$neutext = "Wollen Sie wirklich einen neue Abteilung erfassen?";
$loetext1 = "Wollen Sie die Abteilung: ";
$loetext2 = "wirklich löschen ?";

$LTitel = 'Duktus-Verw.-Stammdaten';
$tabelle = 'tab_abteilungen';

$sql = "Select r.nr, r.abt, r.bezeichnung, r.abtleiter, r.vorname, r.nachname, r.festnetz, r.mobil, r.email, r.benutzer, r.zeitstempel as 'zeit', r.nr
		    from tab_abteilungen as r where r.nr <> 13";

$delta = 40;

$bed = '';
$Pindex = 0;
$Pauf = ' asc';
$Startsuche = ' where r.nr <> 13';

$Ptext = '';
$Pabt = '';

$Pnr = '';
$Pzeit = '';

$Pfeld = array (
		'r.abt', 
		'r.abtleiter', 
		'r.festnetz', 
		'r.mobil', 
		'r.email' 
);
$Palias = array (
		'abt',
		'abtleiter',
		'festnetz',
		'mobil',
		'email'
		 
);
$Maxfeld = sizeof($Palias);
                              
$Pueber = array (
		'Abteilung',
		'Abt.-leiter',
		'Telefon-Festnetz',
		'Telefon-Mobil',
		'Email'
);
$Pname = array (
		"abteilung",
		'abtleiter',
		'festnetz',
		'mobil',
		'email'
);

$Pdis = array (
		'', 
		'', 
		'', 
		'', 
		''
);

$Pformat = array (
		'ffeld100', 
		'ffeld200', 
		'ffeld200', 
		'ffeld200', 
		'ffeld300' 
);
$Psize = array (
		'size=6', 
		'size=20', 
		'size=20', 
		'size=20', 
		'size=30' 
);

$Ppfeil = array (
		$Maxfeld 
);
for($i = 0; $i <= $Maxfeld; $i ++) {
	$Ppfeil [$i] = ' ';
}

$user = new cl_user ();
$abt  = new cl_abteilungen ();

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
	if (! $user->stelleberechtigung ( $PUser )) {
		die ();
	}
	$mRecht = 0;
	$mRecht = substr ( $user->BStammdaten, 4, 1 );
	if (isset ( $_POST ['senden'] )) {
		$Pindex  = $_POST ['Pindex'];
		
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
		
		if (($_POST ['senden'] == KTaktual)) {
			$sorter = $_POST ['Psorter'];
		}
		if (($_POST ['senden'] == KTneuabt)) {
			$neusql = "Insert into tab_abteilungen (abt, benutzer) values('','$PUser')";
			if ($abt->db->repl ( $neusql )) {
				$Ptext = "Datensatz erfolgreich erzeugt";
			}
			$sorter = $_POST ['Psorter'];
		}
		
		if (($_POST ['senden'] == 'loeschen')) {
			$Pnr = $_POST ['Pnr'];
			$Pzeit = $_POST ['Pzeit'];
			$delsql = "Delete from tab_abteilungen where nr = '$Pnr' and ((zeitstempel is NULL) or (zeitstempel = '$Pzeit') )";
			#echo "<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>", $delsql;
			if ($abt->db->repl ( $delsql )) {
				$Ptext = "Datensatz erfolgreich gelöscht";
			}
		}
		if (($_POST ['senden'] == KTspeichern)) {
			$Pnr = $_POST ['Pnr'];
			$Pzeit = $_POST ['Pzeit'];
			$abteilung = $_POST ['abteilung'];
			$abtleiter = $_POST ['abtleiter'];
			$festnetz = $_POST ['festnetz'];
			$mobil = $_POST ['mobil'];
			$email = $_POST ['email'];
			if ($abt->update($Pnr, $abteilung, $abtleiter, $festnetz, $mobil, $email, $PUser, $Pzeit) ) {
				$Ptext = 'Daten wurden erfolgreich gespeichert';
			}
			#echo "<br><br><br><br><br><br><br><br>", $email;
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
	$abt->sql2 = "Select count(*) as 'Anzahl' from " . $tabelle . " as r " . $bed;
	$Anzahl = $abt->Anzahl ();
	
	require_once ('java.php');
	
	// Knopf neuer Datensatz
	echo "<div class='zeile0fixelb hellgruen'>";
	
	if ($mRecht > KBerLesen) {
		$abfrage = "onSubmit='return okabfrage(\"$neutext\")'";
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' $abfrage target=''></div>";
		echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
		echo "<input type='hidden' name='Pnr'      value='0'></input>";
		echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
		echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
		echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
		$text = KTneuabt;
		echo "<div class='ffeld200'><input type='submit' name='senden' value='$text'></input></form></div>";
	}
	
	FensterZu ();
	$farbe = '';
	if ($Ptext != '') {
		$farbe = 'gruen';
	}
	
	echo "<div class='ffeld400'>Anzahl der Abteilungen: ", $Anzahl, "</div>";
	echo "<div class='ffeld400 $farbe'>$Ptext</div>";
	echo "</div>"; 
	if ($abt->sqlausf ( $sql )) {
		$feldtype = 'text';
		echo "<div class='zeile1fixelb hellgrau'>&nbsp;</div>";
		echo "<div class='zeile2fixelb hellgrau'>";
		for($i = 0; $i < $Maxfeld; $i ++) {
			$text = $Pformat [$i] . ' fett';
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
			echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
			echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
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
		while ( $row = $abt->ressql->fetch_assoc () ) {
			$zeifarb = zeilenfarbe ( $z );
			echo "<div class='zeile $zeifarb'>";
			$i = 0;
			$feld = $row [$Palias [$i]]; // Feldinhalt
			$groesse = $Psize [$i]; // Gr��e
			
			if ($mRecht >= KBerLesen) {
				echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
				echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
				echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
				echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
				echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
				echo "<input type='hidden' name='Pnr'      value='$row[nr]'></input>";
				echo "<input type='hidden' name='Pzeit'    value='$row[zeit]'></input>";
			}
			for($i = 0; $i < $Maxfeld; $i ++) {
				$feld = $row [$Palias [$i]]; // Feldinhalt
				$groesse = $Psize[$i]; // Größe
				echo "<div class='$Pformat[$i]'>&nbsp;<input type='text' name='$Pname[$i]' value='$feld' $groesse></input></div>";
			}
			if ($mRecht > KBerLesen) {
				$knopf = KTspeichern;
				echo "<div class='ffeld100'><input type='submit' name='senden' value='$knopf'></input></div>";
				echo "</form>";
			}
			
			if ($abt->loeschenok ( $row ['nr'] ) == TRUE) {
				// Datensatz löschen
				if ($mRecht > KBerAendern) {
					$text = $loetext1 . " \\n" . $row ['abt'] . " \\n" . $loetext2;
					$abfrage = "onSubmit='return okabfrage(\"$text\")'";
					echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' $abfrage target=''>";
					echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
					echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
					echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
					echo "<input type='hidden' name='Pnr'      value='$row[nr]'></input>";
					echo "<input type='hidden' name='Pzeit'    value='$row[zeit]'></input>";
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
