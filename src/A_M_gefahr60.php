<?php
header ( 'content-type: text/html; charset=utf-8' );
// Abschnitt 3:
session_start ();
$aktiv = 1;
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
require_once ('cl_gebinde.php');
require_once ('cl_user.php');
require_once ('datum.php');
require_once ('meine_daten.php');
require_once ('funktionen.php');

$tabelle = 'stoffdaten';
$Ptext = '';
$Brandschutz = 0;
$zeigeVerwendung = true;

$user = new cl_user ();
$dat = new datum ();
$stoff = new cl_stoffdaten ();
$geb = new cl_gebinde ();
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

require_once ('java.php');
require_once ('htmlcode1.php');
require_once ('htmlcode2.php');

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
		               
}
FensterZu2 ();
echo "<div class='ffeld200'>&nbsp</div>";
Hilfe ();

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
	
	if ($_POST ['senden'] == 'neue Materialnr') {
		if ($stoff->neuesapnr ( $Pid, $PUser )) {
			$Ptext = "neue Materialnr wurde angelegt";
			$stoff->aendernbenutzer($Pid, $PUser);
		}
	}
	if ($_POST ['senden'] == 'entfernen') {
		$Plfdnr = $_POST ['Plfdnr']; // Lfaufende Nummer
		$Pzeit = $_POST ['Pzeit']; // Zeitstempel
		if ($stoff->loeschesapnr ( $Pid, $Plfdnr, $Pzeit )) {
			$Ptext = "SAP-Materialnr wurde entfernt";
			$stoff->aendernbenutzer($Pid, $PUser);
		}
	}
	if ($_POST ['senden'] == KTaendern) {
		$Plfdnr = $_POST ['Plfdnr']; // Lfaufende Nummer
		$Pmatnr = $_POST ['Pmatnr']; // SAP-Materialnr
		$Pbez = $_POST ['Pbez']; // SAP-Bezeichnung
		$Pgebinde = $_POST ['Pgebinde'] - 1; // Gebindegröße
		$Pmenge = $_POST ['Pmenge'] - 1; // Gebindemenge
		$Peinheit = $_POST ['Peinheit']; // Einheit des Stoffes L oder KG
		
		$geb->suchegebindemenge ( $Pgebinde, $Pmenge );
		$Pzeit = $_POST ['Pzeit']; // Zeitstempel
		if ($stoff->aenderesap ( $Pid, $Plfdnr, $Pmatnr, $Pbez, $geb->gebinde, $PUser, $Pzeit )) {
			$Ptext = "SAP-Materialnr wurde geändert";
			$stoff->aendernbenutzer($Pid, $PUser);
		}
	}
	// f ($_POST ['senden'] == 'Verwendung in Anlagen') {
	// $zeigeVerwendung = true;
	//
}
// Menütext zuordnen
If ($PMenue1 == FALSE) {
	$KTMenue = 'Gef. Inhaltsstoffe zuordnen';
} else {
	$KTMenue = 'Gef. Inhaltsstoffe ausblenden';
}


echo "<div class='zeile'>";
$farbe = '';
if ($Ptext != '') {
	$farbe = '';
}
echo "<div class='ffeld400 $farbe'>$Ptext</div>";
echo "</div>";

if ($stoff->sucheid ( $Pid )) {
	$feldtype = 'text';
	
	$row = $stoff->idsuche->fetch_assoc ();
	$Pdichte = $row ['dichte'];
	
	#require_once ('htmlcode1.php');
	#echo "<TITLE> ", $row ['name'], "</TITLE>";
	#require_once ('htmlcode2.php');
	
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
	
	ueberschrift ( 'SAP-Daten' );
	if ($mRecht > KBerLesen) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		$text = 'neue Materialnr';
		echo "<div class='ffeld200'><input type='submit' name='senden' value='$text'></input></form></div>";
	}
	// cho "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	// cho "<input type='hidden' name='Pid' value='$Pid'></input>";
	// text = 'Verwendung in Anlagen';
	// cho "<div class='ffeld300'><input type='submit' name='senden' value='$text'></input></form></div>";
	
	echo "</div><br>";
	
	echo "<hr>";
	$z = 0;
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	// cho "<div class='ffeld200 $farbe'>";
	// helptext = "TEST";
	// cho "<a class='hilfeanzeige' href='#'>SAP-Materialnr<span class='help'>", $helptext, "</span></a></div>";
	echo "<div class='ffeld200'>SAP-Materialnr</div>";
	echo "<div class='ffeld600'>SAP-Bezeichnung</div>";
	echo "<div class='ffeld250'>Gebinde</div>";
	echo "<div class='ffeld100'>Menge</div>";
	echo "<div class='ffeld200'>&nbsp;</div>";
	echo "<div class='ffeld150'>letzte Änderung:</div>";
	echo "<div class='ffeld100'>durch:</div>";
	echo "</div>";
	
	$stilgeb = "style='width:18em; height: 1.7em; font-size:10pt;'";
	$stilmenge = "style='width:7em; height: 1.7em; font-size:10pt;'";
	$stilsp = "style='width:7em; height: 1.7em; font-size:10pt;'";
	
	$Pgebinde = 0;
	$Pmenge = 0;
	
	// zugeordnete SAP-Daten anzeigen
	echo "<hr>";
	if ($stoff->suchesap ( $Pid )) {
		$i = 1;
		while ( $rowsm = $stoff->sapres->fetch_assoc () ) {
			$zeifarb = zeilenfarbe ( $z ++ );
			$formular = 'gebinde' . $i;
			echo "<div class='zeile $zeifarb'>";
			if ($mRecht >= KBerAendern) {
				echo "<div class='dform'><form method='POST' name='$formular' action='$_SERVER[PHP_SELF]' target=''></div>";
				echo "<input type='hidden' name='Pid'    value='$Pid'></input>";
				echo "<input type='hidden' name='Plfdnr' value='$rowsm[lfdnr]'></input>";
				echo "<input type='hidden' name='Pzeit'  value='$rowsm[zeit]'></input>";
			}
			echo "<div class='ffeld200'><input type='text' name='Pmatnr'   value='$rowsm[matnr]'></input></div>";
			echo "<div class='ffeld600'><input type='text' name='Pbez'     value='$rowsm[bez]' size='90' maxlength='256'></input></div>";
			
			// Zunächst wird der Wert der in der Datenbank für Gebinde steht in einen Index überführt:
			if ($geb->suchegebindeindex ( $rowsm ['gebinde'] )) {
				$Pgebinde = $geb->gebindeindex;
				$Pmenge = $geb->mengenindex;
				$Peinheit = $geb->gebindeeinheit;
				echo "<input type='hidden' name='Peinheit'  value='$Peinheit'></input>";
			}
			
			echo "<div class='ffeld350'>"; // , $Pgebinde, "--", $Pmenge;
			
			$feld1 = 'Pgebinde'; // . $i;
			$feld2 = 'Pmenge'; // . $i;
			$aufruf1 = 'document.forms.' . $formular . '.' . $feld1 . '.options[document.forms.' . $formular . '.' . $feld1 . '.options.selectedIndex].value';
			$aufruf2 = 'document.forms.' . $formular . '.' . $feld2 . '.options[document.forms.' . $formular . '.' . $feld2 . '.options.selectedIndex].value';
			
			$me = $i + 1;
			echo "<select name='$feld1'  id='$i'   onchange='updateSelect($aufruf1, 0, $i);' onclick='updateSelect($aufruf1, 0, $i);'$stilgeb></select>";
			echo "<select name='$feld2'  id='$me'  onchange='updateSelect($aufruf1, $aufruf2, $i);' $stilmenge></select>";
			echo "<script type='text/javascript'>updateSelect(0, 0, $i);
			if ('$Pgebinde' >= 0 ) {
			   document.getElementById($i).selectedIndex = '$Pgebinde';
				updateSelect($aufruf1, 0, $i);
				document.getElementById($me).selectedIndex = '$Pmenge';
			}
				</script>";
			// cho "<noscript>Um das Auswahlmenü verwenden zu können, muss JavaScript";
			// cho "aktiviert werden.</noscript>";
			echo "</div>";
			// cho "<div class='ffeld50'>&nbsp;</div>";
			
			// cho "<select name='Peinheit' size = 1>";
			// oreach ( $Feinheiten as $feld ) {
			// echo "<option value='$feld' selected>", $feld, "</option>";
			//
			// cho "</select></div>";
			
			if ($mRecht >= KBerAendern) {
				$text = KTaendern;
				echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
			}
			if ($mRecht >= KBerAendern) {
				$loetext = "Wollen Sie diese Materialnr: " . $rowsm ['matnr'] . " wirklich entfernen?";
				$abfrage = "onSubmit='return okabfrage(\"$loetext\")'";
				echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target='' $abfrage></div>";
				echo "<input type='hidden' name='Pid'    value='$Pid'></input>";
				echo "<input type='hidden' name='Plfdnr' value='$rowsm[lfdnr]'></input>";
				echo "<input type='hidden' name='Pzeit'  value='$rowsm[zeit]'></input>";
				$text = 'entfernen';
				echo "<div class='ffeld100'><input type='submit' name='senden' value='$text' $abfrage></input></form></div>";
			}
			
			echo "<div class='ffeld150'><input type='text' name='' disabled value='$rowsm[zeit]'></input></div>";
			echo "<div class='ffeld100'><input type='text' name='' disabled value='$rowsm[benutzer]'></input></div>";
			echo "</div>";
			$i = $i + 2;
		}
	}
	if ($stoff->sucheanlagen ( $Pid )) {
		if (($zeigeVerwendung) and ($stoff->db->NumRows >= 1)) {
			$azeilen = 0;
			while ( $rowga = $stoff->gefanlagenres->fetch_assoc () ) {
				if ($rowga ['aid'] != NULL) {
					if ($azeilen == 0) {
						echo "<br><br>";
						ueberschrift ( 'Verwendet in folgenden Anlagen' );
						echo "<br><br>";
					}
					$azeilen ++;
					$zeifarb = zeilenfarbe ( $z ++ );
					echo "<div class='zeile $zeifarb'>";
					echo "<div class='dform'><form method='POST' action='A_M_anlagen01.php' target='_blank'></div>";
					echo "<input type='hidden' name='Pid'  value='$rowga[aid]'></input>";
					echo "<div class='ffeld200'><input disabled type='text' name='Panlage'  value='$rowga[aid]'></input></div>";
					echo "<div class='ffeld600'><input disabled type='text' name=''  value='$rowga[bez]' size='70'></input></div>";
					$text = 'zur Anlage';
					echo "<div class='ffeld100'><input type='submit' name='senden' value='$text' ></input></form></div>";
					echo "</form>";
					echo "</div>";
				}
			}
		}
	}
	
	// cho "<br><hr>";
	// cho "<div class='zeile hellgrau'>";
	// cho "<div class='$flegende'>&nbsp;letzte Bearbeitung am: </div>";
	// cho "<div class='ffeld200'><input type='text' disabled name='' value='$row[lbearb]' ></input></div>";
	// cho "<div class='ffeld100'>&nbsp;durch:</div>";
	// cho "<div class='ffeld100'><input type='text' disabled name='' value='$row[benutzer]'></input></div>";
	// cho "</div>";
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
