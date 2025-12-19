<?php
header ( 'content-type: text/html; charset=utf-8' );
/* Abschnitt 1: Bezeichnung des Stoffes */
session_start ();
$_SESSION ['aktiv'] = 0;
$PUser = $_SESSION ['MUser'];
$aktiv = 4;

if (isset ( $_POST ['Pid'] )) {
	$Pid = $_POST ['Pid'];
}
$Hilfe = 1;
require_once ('meine_daten.php');
require_once ('funktionen.php');
require_once ('cl_stoffdaten.php');
require_once ('cl_abteilungen.php');
require_once ('cl_lieferanten.php');
require_once ('datum.php');
require_once ('cl_user.php');
$user = new cl_user ();
$dat = new datum ();
$stoff = new cl_stoffdaten ();
$lief = new cl_lieferanten ();
$abt = new cl_abteilungen ();
$user = new cl_user ();

if (isset ( $_POST ['senden'] )) {
}
// ################ MENÜBOX ###############################
// Anzahl der Menüeinträge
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
// cho "<div class='flex'>";
for($i = 0; $i < $anzahl; $i ++) {
	$aktiv = '';
	$stil = "style='width:9em; height: 35px; font-size:14pt; $stilfeld[$i]'";
	echo "<div class='ffeld'>";
	echo "<form method='POST' action='$Gefstoffaufruffeld[$i]' target=''>";
	echo "<input type='hidden' name='Pid' value='$Pid'></input>";
	echo "<input type='submit' $aktiv name='aufruf' value='$Gefstoffnamensfeld[$i]' $stil></input></form>";
	echo "</div>"; // Ende Formular 1
		               // cho "<div><a class='knopf' href='$Gefstoffaufruffeld[$i]?Pid=$Pid' target=''>", $Gefstoffnamensfeld [$i], "</a></div>";
}
FensterZu2 ();
echo "<div class='ffeld200'>&nbsp</div>";
Hilfe();

echo "</div>"; // Ende der Zeile
echo "</div>"; // Ende der MenüBox
echo "<br><br><br><br>";
// ################ MENÜBOX ###############################
require_once ('java.php');

$tabelle = 'stoffdaten';
$Ptext = '';
$Pbem = '';
$dis = 'disabled';
$warnung = 0;

if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$mRecht = 0;
$mRecht = substr ( $user->BGefahrstoffe, 2, 1 );
function ueberschrift($text) {
	echo "<br>";
	echo "<div class='zeile hellgruen'>";
	echo "<div class='ffeld600 fett'>" . $text . "</div>";
}

// Pidneu = ''; // Variable für Wechsel des Stoffes (z.B Neuanlage oder Kopieren);
if (isset ( $_POST ['senden'] )) {
	if ($_POST ['senden'] == 'Fenster schließen') {
	} else {
		
		if (($_POST ['senden'] == KTspeichern)) {
			if (isset ( $_POST ['EHilfe'] )) {
				$Hilfe = $_POST ['EHilfe'];
			}
			$Pbem = $_POST ['Pbem'];
			$Pbemgefahr = $_POST ['Pbemgefahr'];
			$Pbemschutz = $_POST ['Pbemschutz'];
			$Pbemerstehilfe = $_POST ['Pbemerstehilfe'];
			$Pbemmensch = $_POST ['Pbemmensch'];
			$Pbemarbmed = $_POST ['Pbemarbmed'];
			$Parbmed = $_POST ['Parbmed'];
			$PEHilfe = $_POST ['EHilfe'];
			$Pzeit = $_POST ['Pzeit'];
			// cho "OK";
			if ($stoff->aendernbem ( $Pid, $Pbem, $Pbemgefahr, $Pbemschutz, $Pbemerstehilfe, $Pbemmensch, $Pbemarbmed, $Parbmed, $PEHilfe, $PUser, $Pzeit )) {
				$Ptext = "Datensatz erfolgreich geändert";
			}
		}
	}
}

echo "<div class='zeile'>";
$farbe = '';
if ($Ptext != '') {
	if ($warnung > 0) {
		$farbe = 'rot';
	} else {
		$farbe = 'hellgruen';
	}
}
echo "<div class='ffeld400 $farbe'>$Ptext</div>";
echo "</div>";

if ($stoff->sucheid ( $Pid )) {
	$feldtype = 'text';
	$lief->allelieferanten ();
	$row = $stoff->idsuche->fetch_assoc ();
	$anzahlsdb = $stoff->sdbdokuzaehlen ( $row ['id'] );
	
	require_once ('htmlcode1.php');
	echo "<TITLE> ", $row ['name'], "</TITLE>";
	require_once ('htmlcode2.php');
	
	$flegende = 'ffeld400 fett';
	$ftrenner = 'ffeld100';
	
	echo "<div class='zeile hellblau'>";
	
	echo "<div class='$flegende'>&nbsp;Gefahrstoff suchen:</div>";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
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
	
	echo "</div>";
	
	ueberschrift ( 'Betriebsanweisung' );
	
	if (($mRecht > KBerLesen) and ($row ['aktiv'] == 1)) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='hidden' name='Pstatus'   value='$row[status]'></input>";
		echo "<input type='hidden' name='Parbmed'   value='0'></input>";
		echo "<input type='hidden' name='Pzeit' value='$row[zeit]'></input>";
		$dis = '';
		$text = KTspeichern;
		$bgfarbe = 'background-color: #33cc00';
		$stil = ""; // tyle='$bgfarbe'";
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text' $stil></input></div>";
	}
	echo "</div><br>";
	
	$z = 0;
	$dis = '';
	$zeifarb = zeilenfarbe ( $z ++ );
	
	$zeifarb = zeilenfarbe ( $z ++ );
	$groesse = 'size=100';
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Bemerkungen allg.:</div>";
	echo "<div class='ffeld600'><input type='text'  name='Pbem' value='$row[bem]' $groesse ></input></div>";
	echo "</div>";
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Bem. Verhalten im Gefahrenfall:</div>";
	echo "<div class='ffeld600'><input type='text'  name='Pbemgefahr' value='$row[bemgefahr]' $groesse ></input></div>";
	echo "</div>";
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Bem. Schutzmaßnahmen:</div>";
	echo "<div class='ffeld600'><input type='text'  name='Pbemschutz' value='$row[bemschutz]' $groesse ></input></div>";
	echo "</div>";
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Bem. Erste Hilfe:</div>";
	echo "<div class='ffeld600'><input type='text'  name='Pbemerstehilfe' value='$row[bemerstehilfe]' $groesse ></input></div>";
	echo "</div>";
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Bem. Gefahren für Mensch und Umwelt:</div>";
	echo "<div class='ffeld600'><input type='text'  name='Pbemmensch' value='$row[bemmensch]' $groesse ></input></div>";
	echo "</div>";
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Bem. ArbMedVV:</div>";
	echo "<div class='ffeld600'><input type='text'  name='Pbemarbmed' value='$row[bemarbmed]' $groesse ></input></div>";
	echo "<div class='ffeld250'>&nbsp;</div>";
	echo "<div class='ffeld250'>&nbsp;Arb. Med. Vorsorge:</div>";
	$check = '';
	if ($row ['arbmed'] == 1) {
		$check = 'checked';
	}
	echo "<div class='ffeld100'><input type='checkbox' $check value=1 name='Parbmed'></input></div>";
	echo "</div>";
	
	echo "<hr>";
	echo "<div class='zeile hellgrau'>";
	echo "<div class='$flegende'>&nbsp;Zuordnung der Erste-Hilfe Level</div>";
	echo "</div>";
	for($z = 1; $z <= 3; $z ++) {
		echo "<div class='zeile hellgrau'>";
		$feld = '';
		switch ($z) {
			case 1 :
				$feld = $ErsteHilfeLevel1;
				break;
			case 2 :
				$feld = $ErsteHilfeLevel2;
				break;
			case 3 :
				$feld = $ErsteHilfeLevel3;
				break;
		}
		;
		$check = '';
		if ($z == $row ['erstehilfe']) {
			$check = 'checked';
		}
		$level = 'Level ' . $z;
		$text = '';
		// Text einlesen
		for($i = 0; $i < sizeof ( $feld ); $i ++) {
			$text = $text . $ErsteHilfe [$i] . $feld [$i] . "<br>";
		}
		echo "<div class='ffeld200'>&nbsp;</div>";
		echo "<div class='$flegende'><input type='radio' name='EHilfe' value='$z' $check><a class='feldanzeige2' href='#'>", $level, "<span class='help2'>", $text, "</span></a></input></div>";
		echo "</div>";
	}
	echo "</form>";
	echo "<br><hr>";
	
	$dis = 'disabled';
	$BAdrucken = false;
	if ($row ['aktiv'] == 1) {
		if ($anzahlsdb > 0) {
			if ($row ['gefstoff'] == 1) {
				if (($stoff->BAdruckenOK ( $Pid ) == TRUE)) {
					$dis = '';
					$BAdrucken = True;
				}
			} else {
				// keine Prüfung BA einfach drucken
				$BAdrucken = true;
			}
		} else {
			// keine BA
		}
	} else {
		// keine BA
	}
	
	if ($anzahlsdb > 0) {
		if (($stoff->BAdruckenOK ( $Pid ) == TRUE) or ($row ['gefstoff'] == 0)) {
			$dis = '';
		}
	}
	
	if ($BAdrucken) {
		$zeifarb = zeilenfarbe ( $z ++ );
		echo "<div class='zeile $zeifarb'>";
		echo "<div class='$flegende'>&nbsp;BA-drucken OK:</div>";
		// BA-Drucken
		
		echo "<div class='dform'><form method='POST' action='prbagef.php' target='_blank'></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		$text = KTbaprint;
		echo "<div class='ffeld100'><input type='submit' $dis name='senden' value='$text'></input></div></form>";
		
		echo "</div>";
		if ($row ['gefstoff'] == 1) {
			// zeifarb = "textschwarz gelb"; #zeilenfarbe ( $z ++ );
			$zeifarb = zeilenfarbe ( $z ++ );
			echo "<div class='zeile $zeifarb'>";
			$feldfarbe = Feldok ( $stoff->notruf );
			echo "<div class='ffeld100 $feldfarbe'>&nbsp;Notruf:</div>";
			$feldfarbe = Feldok ( $stoff->wgk );
			echo "<div class='ffeld100 $feldfarbe'>&nbsp;WGK:</div>";
			$feldfarbe = Feldok ( $stoff->liefnr );
			echo "<div class='ffeld100 $feldfarbe'>&nbsp;Lieferant:</div>";
			$feldfarbe = Feldok ( $stoff->lagerklasse );
			echo "<div class='ffeld100 $feldfarbe'>&nbsp;Lagerkl.:</div>";
			$feldfarbe = Feldok ( $stoff->abteilung );
			echo "<div class='ffeld100 $feldfarbe'>&nbsp;Abteilung:</div>";
			$feldfarbe = Feldok ( $stoff->unnr );
			echo "<div class='ffeld100 $feldfarbe'>&nbsp;UN-Nr:</div>";
			$feldfarbe = Feldok ( $stoff->standsdb );
			echo "<div class='ffeld100 $feldfarbe'>&nbsp;St.-SDB:</div>";
			$feldfarbe = Feldok ( $stoff->hsaetze );
			echo "<div class='ffeld100 $feldfarbe'>&nbsp;H-Sätze:</div>";
			$feldfarbe = Feldok ( $stoff->psaetze );
			echo "<div class='ffeld100 $feldfarbe'>&nbsp;P-Sätze:</div>";
			$feldfarbe = Feldok ( $stoff->gefkz );
			echo "<div class='ffeld100 $feldfarbe'>&nbsp;GefKz:</div>";
			$feldfarbe = Feldok ( $stoff->cas );
			echo "<div class='ffeld100 $feldfarbe'>&nbsp;CAS:</div>";
			$feldfarbe = Feldok ( $stoff->brand );
			echo "<div class='ffeld100 $feldfarbe'>&nbsp;Brand:</div>";
			$feldfarbe = Feldok ( $stoff->schutz );
			echo "<div class='ffeld100 $feldfarbe'>&nbsp;Schutz:</div>";
			echo "</div>";
		}
	}
	echo "<br><hr>";
	echo "<div class='zeile hellgrau'>";
	echo "<div class='$flegende'>&nbsp;letzte Bearbeitung am: </div>";
	echo "<div class='ffeld200'><input type='text' disabled name='' value='$row[lbearb]' ></input></div>";
	echo "<div class='ffeld100'>&nbsp;durch:</div>";
	echo "<div class='ffeld100'><input type='text' disabled name='' value='$row[benutzer]'></input></div>";
	echo "</div><br><br>";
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
