<?php
header ( 'content-type: text/html; charset=utf-8' );
// Abschnitt 3:
session_start ();
$aktiv = 3;
$PMenue1 = FALSE;
$KTMenue = 'Gef. Inhaltsstoffe zuordnen';
// Suchbegriffe
$Pcassucher = FALSE;
$Pscas = '';
$Psname = '';

if (isset ( $_POST ['Pid'] )) {
	$Pid = $_POST ['Pid'];
}
require_once ('cl_stoffdaten.php');
require_once ('cl_user.php');
require_once ('datum.php');
require_once ('meine_daten.php');
require_once ('funktionen.php');

$tabelle = 'stoffdaten';
$Ptext = '';
$Brandschutz = 0;

$user = new cl_user ();
$dat = new datum ();
$stoff = new cl_stoffdaten ();
$user = new cl_user ();

// der Benutzer stammt aus der Session
$PUser = $_SESSION ['MUser'];

if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$mRecht = 0;
$mRecht = substr ( $user->BGefahrstoffe, 4, 1 ); // auf User-Tabelle zugreifen und Berechtigung lesen
                                                 
// ################ MENÜBOX ###############################
$anzahl = sizeof ( $Gefstoffnamensfeld );

$stilfeld = array ();
for($i = 1; $i <= $anzahl; $i ++) {
	$stilfeld [] = '';
}

// das aktive FEld definieren und farbig kennzeichnen
if ($aktiv >= 0) {
	$stilfeld [$aktiv] = 'background-color:#33CC00;';
}

echo "<div id='menuebox'>";

echo "<div class='zeile'>";
for($i = 0; $i < $anzahl; $i ++) {
	$aktiv = '';
	$stil = "style='width:9em; height: 35px; font-size:14pt; $stilfeld[$i]'";
	echo "<div class='ffeld'>";
	echo "<form method='POST' action='$Gefstoffaufruffeld[$i]' target=''>";
	echo "<input type='hidden' name='Pid' value='$Pid'></input>";
	echo "<input type='submit' $aktiv name='aufruf' value='$Gefstoffnamensfeld[$i]' $stil></input></form>";
	echo "</div>"; // Ende Formular 1
		               // cho "<div><a class='knopf' href='$Gefstoffaufruffeld[$i]?Pid=$Pid' target=''>",$Gefstoffnamensfeld[$i],"</a></div>";
}
FensterZu2 ();
echo "<div class='ffeld200'>&nbsp</div>";
Hilfe();

echo "</div>"; // Ende der Zeile
echo "</div>"; // Ende der MenüBox
echo "<br><br><br><br>";
// ################ MENÜBOX ###############################
function ueberschrift($text) {
	echo "<br>";
	echo "<div class='zeile hellgruen'>";
	echo "<div class='ffeld600 fett'>" . $text . "</div>";
	// cho "</div>";
}

// aus dem eigenen Modul aufgerufen
if (isset ( $_POST ['senden'] )) {
	if ($_POST ['senden'] == 'Fenster schließen') {
	}
	if ($_POST ['senden'] == 'Gef. Inhaltsstoffe zuordnen') {
		$PMenue1 = TRUE;
	}
	if ($_POST ['senden'] == 'Gef. Inhaltsstoffe ausblenden') {
		$PMenue1 = FALSE;
	}
	if ($_POST ['senden'] == KTsuchen) {
		$Pscas = $_POST ['Pscas'];
		$PMenue1 = TRUE;
		$Psname = $_POST ['Psname'];
		if ($Pscas != '') {
			$Pcassucher = "t.cas like '%$Pscas%'";
			$Psname = '';
		}
		If ($Psname != '') {
			$Pcassucher = "t.name like '%$Psname%' ";
		}
	}
	if ($_POST ['senden'] == 'zuordnen') {
		$Pscas = $_POST ['Pscas'];
		// Psname = $_POST ['Psname'];
		$Pcas = $_POST ['Pcas']; // die Cas-Nr die neu zugeordnet werden soll
		$PMenue1 = TRUE;
		if ($Pscas != '') {
			$Pcassucher = " t.cas like '%$Pscas%'";
		}
		If ($Psname != '') {
			$Pcassucher = "t.name like '%$Psname%' ";
		}
		if ($stoff->neuecas ( $Pcas, $Pid, $PUser )) {
			$Ptext = "Inhaltsstoff wurde zugeordnet";
			$stoff->aendernbenutzer($Pid, $PUser);
		}
	}
	if ($_POST ['senden'] == 'entfernen') {
		$Pscas = $_POST ['Pscas'];
		// Psname = $_POST ['Psname'];
		$Pcas = $_POST ['Pcas']; // die Cas-Nr die entfernt werden soll
		$Plfdnr = $_POST ['Plfdnr']; // Lfaufende Nummer
		$Pzeit = $_POST ['Pzeit']; // Zeitstempel
		$PMenue1 = $_POST ['PMenue1'];
		if ($Pscas != '') {
			$Pcassucher = "t.cas like '%$Pscas%'";
		}
		If ($Psname != '') {
			$Pcassucher = "t.name like '%$Psname%' ";
		}
		if ($stoff->loeschecas ( $Pid, $Plfdnr, $Pzeit )) {
			$Ptext = "Inhaltsstoff wurde entfernt";
			$stoff->aendernbenutzer($Pid, $PUser);
		}
	}
}
// Menütext zuordnen
If ($PMenue1 == FALSE) {
	$KTMenue = 'Gef. Inhaltsstoffe zuordnen';
} else {
	$KTMenue = 'Gef. Inhaltsstoffe ausblenden';
}
require_once ('java.php');

echo "<div class='zeile'>";
$farbe = '';
if ($Ptext != '') {
	$farbe = 'hellgruen';
}
echo "<div class='ffeld400 $farbe'>$Ptext</div>";
echo "</div>";

if ($stoff->sucheid ( $Pid )) {
	$feldtype = 'text';
	
	$row = $stoff->idsuche->fetch_assoc ();
	require_once ('htmlcode1.php');
	echo "<TITLE> ", $row ['name'], "</TITLE>";
	require_once ('htmlcode2.php');
	
	$flegende = 'ffeld400 fett';
	$ftrenner = 'ffeld100';
	
	// Gefahrstoff suchen
	echo "<div class='zeile hellblau'>";
	if ($mRecht >= KBerLesen) {
		echo "<div class='$flegende'>&nbsp;Gefahrstoff suchen:</div>";
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pscas' value='$Pscas'></input>";
		echo "<input type='hidden' name='Psname' value='$Psname'></input>";
		if ($stoff->holealle ()) {
			echo "<div class='ffeld800'>";
			echo "<select name='Pid' size = 1>";
			while ( $rows = $stoff->ares->fetch_assoc () ) {
				if ($rows ['id'] == $Pid) {
					echo "<option value='$rows[id]' selected>", $rows ['bez'], "</option>";
				} else {
					echo "<option value='$rows[id]'>", $rows ['bez'], "</option>";
				}
			}
			echo "</select></div>";
		}
		$text = KTsuchen;
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
		FensterZu ();
	}
	echo "</div>";
	
	ueberschrift ( 'Abschnitt 3: Gef. Inhaltsstoffe' );
	if ($mRecht > KBerLesen) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		$text = $KTMenue;
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
	}
	echo "</div><br>";
	
	echo "<hr>";
	$z = 0;
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	// echo "<div class='ffeld200'>Cas-Nr.</div>";
	echo "<div class='ffeld200 $farbe'>";
	$helptext = "eindeutige Nummer zur Bezeichnung eines Reinstoffes. In Kapitel 3 des SDB sind tabellarisch alle Inhaltsstoffe des jeweiligen Gefahrstoffs aufgeführt (mit CAS-Nummer und Namen)";
	echo "<a class='hilfeanzeige' href='#'>Cas-Nr.<span class='help'>", $helptext, "</span></a></div>";
	echo "<div class='ffeld1000'>Name</div>";
	echo "<div class='ffeld200'>AGW (ppm)</div>";
	echo "<div class='ffeld200'>AGW (mg/m3)</div>";
	echo "</div>";
	
	// Inhaltsstoffe suchen und zuordnen
	If ($PMenue1 == TRUE) {
		$zeifarb = zeilenfarbe ( $z ++ );
		echo "<div class='zeile $zeifarb'>";
		
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<div class='ffeld200'><input name='Pscas' value='$Pscas' size='10'></input></div>"; // String im CAS-Nr
		echo "<div class='ffeld1000'><input name='Psname' value='$Psname' size='120'></input></div>"; // String im CAS-Nr
		$text = KTsuchen;
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
		echo "</div>";
		if ($Pcassucher != '') {
			// suche die CAS oder den Namen und zeige alle Inhaltsstoffe an die du findest
			if ($stoff->suchegi ( $Pcassucher, $Pid )) {
				while ( $casrow = $stoff->ssres->fetch_assoc () ) {
					$zeifarb = zeilenfarbe ( $z ++ );
					echo "<div class='zeile $zeifarb'>";
					echo "<div class='ffeld200'>", $casrow ['cas'], "</div>";
					echo "<div class='ffeld1000'>", substr ( $casrow ['name'], 0, 60 ), "</div>";
					echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
					echo "<input type='hidden' name='Pid' value='$Pid'></input>";
					echo "<input type='hidden' name='Pcas' value='$casrow[cas]'></input>";
					echo "<input type='hidden' name='Pscas' value='$Pscas'></input>"; // Suchbegriff
					echo "<input type='hidden' name='Psname' value='$Psname'></input>"; // Suchbegriff
					$text = 'zuordnen';
					echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
					echo "</div>";
				}
			}
		}
	}
	
	// zugeordnete Inhaltsstoffe anzeigen
	echo "<hr>";
	if ($stoff->suchecas ( $Pid )) {
		while ( $rowsm = $stoff->ssres->fetch_assoc () ) {
			$zeifarb = zeilenfarbe ( $z ++ );
			echo "<div class='zeile hellgruen'>";
			echo "<div class='ffeld200'>&nbsp;", $rowsm ['cas'], "</div>";
			echo "<div class='ffeld1000'>&nbsp;", $rowsm ['name'], "</div>";
			echo "<div class='ffeld200'>&nbsp;", $rowsm ['ag1'], "</div>";
			echo "<div class='ffeld200'>&nbsp;", $rowsm ['ag2'], "</div>";
			if ($mRecht > KBerLesen) {
				echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
				echo "<input type='hidden' name='Pid' value='$Pid'></input>";
				echo "<input type='hidden' name='PMenue1' value='$PMenue1'></input>";
				echo "<input type='hidden' name='Pcas' value='$rowsm[cas]'></input>";
				echo "<input type='hidden' name='Plfdnr' value='$rowsm[lfdnr]'></input>";
				echo "<input type='hidden' name='Pzeit' value='$rowsm[zeit]'></input>";
				echo "<input type='hidden' name='Pscas' value='$Pscas'></input>"; // Suchbegriff
				echo "<input type='hidden' name='Psname' value='$Psname'></input>"; // Suchbegriff
				$text = 'entfernen';
				echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
			}
			echo "</div>";
		}
	}
	
	echo "<br><hr>";
	echo "<div class='zeile hellgrau'>";
	echo "<div class='$flegende'>&nbsp;letzte Bearbeitung am: </div>";
	echo "<div class='ffeld200'><input type='text' disabled name='' value='$row[lbearb]' ></input></div>";
	echo "<div class='ffeld100'>&nbsp;durch:</div>";
	echo "<div class='ffeld100'><input type='text' disabled name='' value='$row[benutzer]'></input></div>";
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
