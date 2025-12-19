<?php
header ( 'content-type: text/html; charset=utf-8' );
/* Abschnitt 2: Mögliche Gefahren */
session_start ();
$aktiv = 2;
// Pid = $_POST['Pid'];
if (isset ( $_POST ['Pid'] )) {
	$Pid = $_POST ['Pid'];
}

$PUser = $_SESSION ['MUser'];

require_once ('cl_stoffdaten.php');
require_once ('cl_user.php');
require_once ('datum.php');
require_once ('meine_daten.php');
require_once ('funktionen.php');
$user = new cl_user ();
$dat = new datum ();
$stoff = new cl_stoffdaten ();
$tabelle = 'stoffdaten';
$Ptext = '';
$hsaetze = 0;
$Brandschutz = '';
$Trennzeichen = " | ";

if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$mRecht = 0;
$mRecht = substr ( $user->BGefahrstoffe, 3, 1 );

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
Hilfe ();

echo "</div>"; // Ende der Zeile
echo "</div>"; // Ende der MenüBox
echo "<br><br><br><br>";

// ################ MENÜBOX ###############################
function ueberschrift($text) {
	echo "<br>";
	echo "<div class='zeile hellgruen'>";
	echo "<div class='ffeld600 fett'>" . $text . "</div>";
	// echo
	// "</div>";
}

$AnzahlHSaetze = 0;
$sql = "Select count(*) as 'Anzahl' from tab_saetzeh where 1";
$res = $stoff->db->senden ( $sql );
$row1 = $res->fetch_assoc ();
$AnzahlHSaetze = $row1 ['Anzahl'];
$AnzahlPSaetze = 0;
$sql = "Select count(*) as 'Anzahl' from tab_saetzep where 1";
$res = $stoff->db->senden ( $sql );
$row1 = $res->fetch_assoc ();
$AnzahlPSaetze = $row1 ['Anzahl'];
$AnzahlEuHSaetze = 0;
$sql = "Select count(*) as 'Anzahl' from tab_saetzeeuh where 1";
$res = $stoff->db->senden ( $sql );
$row1 = $res->fetch_assoc ();
$AnzahlEuHSaetze = $row1 ['Anzahl'];
$AnzahlGefKz = 0;
$sql = "Select count(*) as 'Anzahl' from tab_saetzegefkz where 1";
$res = $stoff->db->senden ( $sql );
$row1 = $res->fetch_assoc ();
$AnzahlGefKz = $row1 ['Anzahl'];
$AnzahlBrand = 0;
$sql = "Select count(*) as 'Anzahl' from tab_gef_brand where 1";
$res = $stoff->db->senden ( $sql );
$row1 = $res->fetch_assoc ();
$AnzahlBrand = $row1 ['Anzahl'];
$AnzahlSchutz = 0;
$sql = "Select count(*) as 'Anzahl' from tab_gef_schutz where 1";
$res = $stoff->db->senden ( $sql );
$row1 = $res->fetch_assoc ();
$AnzahlSchutz = $row1 ['Anzahl'];
$AnzahlGebot = 0;
$sql = "Select count(*) as 'Anzahl' from tab_saetzegebot where 1";
$res = $stoff->db->senden ( $sql );
$row1 = $res->fetch_assoc ();
$AnzahlGebot = $row1 ['Anzahl'];
// ###########

// dem
// eigenen
// Modul
// aufgerufen
if (isset ( $_POST ['senden'] )) {
	if ($_POST ['senden'] == 'Fenster schließen') {
	} else {
		if (isset ( $_POST ['senden'] ) and ($_POST ['senden'] == KTspeichern)) {
			$Pgefstoff = $_POST ['Pgefstoff'];
			$Pzeit = $_POST ['Pzeit'];
			if ($stoff->gefstoffspeichern ( $Pid, $Pgefstoff, $PUser, $Pzeit )) {
				$PText = 'Daten gespeichert';
				$stoff->aendernbenutzer($Pid, $PUser);
			}
		}
		if (isset ( $_POST ['Pbrand'] )) {
			$Brandschutz = $_POST ['Pbrand'];
		}
		if (isset ( $_POST ['senden'] ) and ($_POST ['senden'] == 'Brandschutz speichern')) {
			$zeit = date ( 'Y-m-d H:i:s' );
			for($i = 1; $i <= $AnzahlBrand; $i ++) {
				$P = 'P' . $i;
				$L = 'L' . $i;
				if (isset ( $_POST [$P] )) {
					$sql = "Replace into stoffdatenbrand values ('$Pid', '$_POST[$P]', '$PUser', '$zeit')";
					// cho $sql;
					$res = $stoff->db->repl ( $sql );
					$stoff->aendernbenutzer($Pid, $PUser);
				} else {
					if (isset ( $_POST [$L] )) {
						$sql = "Delete from stoffdatenbrand where stoffid = '$Pid' and brand = $_POST[$L]";
						$res = $stoff->db->repl ( $sql );
						$stoff->aendernbenutzer($Pid, $PUser);
					}
				}
			}
		}
		if (isset ( $_POST ['senden'] ) and ($_POST ['senden'] == 'Schutzausrüstung speichern')) {
			$zeit = date ( 'Y-m-d H:i:s' );
			for($i = 1; $i <= $AnzahlSchutz; $i ++) {
				$P = 'P' . $i;
				$L = 'L' . $i;
				if (isset ( $_POST [$P] )) {
					$sql = "Replace into stoffdatenschutz values ('$Pid', '$_POST[$P]', '$PUser', '$zeit')";
					// cho $sql;
					$res = $stoff->db->repl ( $sql );
					$stoff->aendernbenutzer($Pid, $PUser);
				} else {
					if (isset ( $_POST [$L] )) {
						$sql = "Delete from stoffdatenschutz where stoffid = '$Pid' and schutz = $_POST[$L]";
						$res = $stoff->db->repl ( $sql );
						$stoff->aendernbenutzer($Pid, $PUser);
					}
				}
			}
		}
		if (isset ( $_POST ['Phsaetze'] )) {
			$hsaetze = $_POST ['Phsaetze'];
		}
		if (isset ( $_POST ['senden'] ) and ($_POST ['senden'] == 'H-Sätze speichern')) {
			$zeit = date ( 'Y-m-d H:i:s' );
			for($i = 1; $i <= $AnzahlHSaetze; $i ++) {
				$P = 'P' . $i;
				$L = 'L' . $i;
				if (isset ( $_POST [$P] )) {
					$sql = "Replace into stoffdatenhsaetze values ('$Pid', '$_POST[$P]', '$PUser', '$zeit')";
					$res = $stoff->db->repl ( $sql );
					$stoff->aendernbenutzer($Pid, $PUser);
				} else {
					if (isset ( $_POST [$L] )) {
						$sql = "Delete from stoffdatenhsaetze where stoffid = '$Pid' and hsatz = $_POST[$L]";
						$res = $stoff->db->repl ( $sql );
						$stoff->aendernbenutzer($Pid, $PUser);
					}
				}
			}
		}
		if (isset ( $_POST ['senden'] ) and ($_POST ['senden'] == 'P-Sätze speichern')) {
			$zeit = date ( 'Y-m-d H:i:s' );
			for($i = 1; $i <= $AnzahlPSaetze; $i ++) {
				$P = 'P' . $i;
				$L = 'L' . $i;
				if (isset ( $_POST [$P] )) {
					$sql = "Replace into stoffdatenpsaetze values ('$Pid', '$_POST[$P]', '$PUser', '$zeit')";
					$res = $stoff->db->repl ( $sql );
					$stoff->aendernbenutzer($Pid, $PUser);
				} else {
					if (isset ( $_POST [$L] )) {
						$sql = "Delete from stoffdatenpsaetze where stoffid = '$Pid' and hsatz = $_POST[$L]";
						$res = $stoff->db->repl ( $sql );
						$stoff->aendernbenutzer($Pid, $PUser);
					}
				}
			}
		}
		if (isset ( $_POST ['senden'] ) and ($_POST ['senden'] == 'EuH-Sätze speichern')) {
			$zeit = date ( 'Y-m-d H:i:s' );
			for($i = 1; $i <= $AnzahlEuHSaetze; $i ++) {
				$P = 'P' . $i;
				$L = 'L' . $i;
				if (isset ( $_POST [$P] )) {
					$sql = "Replace into stoffdateneuhsaetze values ('$Pid', '$_POST[$P]', '$PUser', '$zeit')";
					$res = $stoff->db->repl ( $sql );
					$stoff->aendernbenutzer($Pid, $PUser);
				} else {
					if (isset ( $_POST [$L] )) {
						$sql = "Delete from stoffdateneuhsaetze where stoffid = '$Pid' and hsatz = $_POST[$L]";
						$res = $stoff->db->repl ( $sql );
						$stoff->aendernbenutzer($Pid, $PUser);
					}
				}
			}
		}
		if (isset ( $_POST ['senden'] ) and ($_POST ['senden'] == 'Kennzeichen speichern')) {
			$zeit = date ( 'Y-m-d H:i:s' );
			for($i = 1; $i <= $AnzahlGefKz; $i ++) {
				$P = 'P' . $i;
				$L = 'L' . $i;
				if (isset ( $_POST [$P] )) {
					$sql = "Replace into stoffdatengefkz values ('$Pid', '$_POST[$P]', '$PUser', '$zeit')";
					$res = $stoff->db->repl ( $sql );
					$stoff->aendernbenutzer($Pid, $PUser);
				} else {
					if (isset ( $_POST [$L] )) {
						$sql = "Delete from stoffdatengefkz where stoffid = '$Pid' and hsatz = $_POST[$L]";
						$res = $stoff->db->repl ( $sql );
						$stoff->aendernbenutzer($Pid, $PUser);
					}
				}
			}
		}
		if (isset ( $_POST ['senden'] ) and ($_POST ['senden'] == 'Gebotszeichen speichern')) {
			$zeit = date ( 'Y-m-d H:i:s' );
			for($i = 1; $i <= $AnzahlGebot; $i ++) {
				$P = 'P' . $i;
				$L = 'L' . $i;
				if (isset ( $_POST [$P] )) {
					$sql = "Replace into stoffdatengebot values ('$Pid', '$_POST[$P]', '$PUser', '$zeit')";
					$res = $stoff->db->repl ( $sql );
					$stoff->aendernbenutzer($Pid, $PUser);
				} else {
					if (isset ( $_POST [$L] )) {
						$sql = "Delete from stoffdatengebot where stoffid = '$Pid' and hsatz = $_POST[$L]";
						$res = $stoff->db->repl ( $sql );
						$stoff->aendernbenutzer($Pid, $PUser);
					}
				}
			}
		}
	}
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
	
	echo "<div class='zeile hellblau'>";
	if ($mRecht >= KBerLesen) {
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
	}
	echo "</div>";
	
	// eberschrift ( 'Abschnitt 2: Mögliche Gefahren' );
	ueberschrift ( 'Abschnitt 2:  Kennzeichen und Hinweise' );
	
	echo "</div><br>";
	
	$z = 0;
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Stoff-Name:</div>";
	echo "<div class='ffeld400'><input type='text'  name='Pname' value='$row[name]' disabled size=70></input></div>";
	echo "<div class='ffeld300'>&nbsp;</div>";
	
	echo "</div>";
	
	// Gefahrstoff
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Gefahrstoff:</div>";
	if ($mRecht > KBerLesen) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='hidden' name='Pzeit' value='$row[zeit]'></input>";
	}
	echo "<div class='ffeld100'>";
	echo "<select name='Pgefstoff' size = 1>";
	foreach ( $Fjaneinonly as $index => $feld ) {
		if ($row ['gefstoff'] == $index) {
			echo "<option value='$index' selected>", $feld, "</option>";
		} else {
			echo "<option value='$index'>", $feld, "</option>";
		}
	}
	echo "</select></div>";
	if ($mRecht > KBerLesen) {
		$text = KTspeichern;
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
	}
	echo "</div>";
	
	echo "<hr>";
	//Kennzeichnungselemente
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	$farbe = 'rot';
	$text = '';
	if ($stoff->holeghs ( $row ['id'] )) {
		while ( $rowghs = $stoff->ghssuche->fetch_assoc () ) {
			if ($rowghs ['datei'] != '') {
				$text = $text . "<img src='$rowghs[datei]' alt='$rowghs[bez]' align='left' width='25'>";
			} else {
				$text = $text . " " . $rowghs ['bez'] . " ";
			}
		}
		if ($text <> '') {
			$farbe = '';
		}
	}
	echo "<div class='$flegende'>&nbsp;Kennzeichnungselemente:</div>";
	
	if ($mRecht > KBerLesen) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]'  target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='hidden' name='Phsaetze' value='4'></input>";
		echo "<div class='ffeld200'><input type='submit' name='senden' value='erfassen' size=70></input></div></form>";
	}
	// die GHS-Symbole ermitteln und anzeigen
	echo "<div class='ffeld400'>&nbsp;", $text, "</div>";
	echo "</div>";
	
	// Gefahrenhinweise
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	$text = '';
	$farbe = 'rot';
	if ($stoff->holehsaetze ( $Pid )) {
		while ( $rowh = $stoff->hssuche->fetch_assoc () ) {
			$text = $text . "<a class='feldanzeige7' href='#'>" . $rowh ['satz'] .  "<span class='help7'>" . $rowh ['bezeichnung'] . "</span></a>" . $Trennzeichen . "";
		}
		if ($text <> '') {
			$farbe = '';
		}
	}
	echo "<div class='$flegende $farbe'>&nbsp;Gefahrenhinweise:</div>";
	if ($mRecht > KBerLesen) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]'  target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='hidden' name='Phsaetze' value='1'></input>";
		echo "<div class='ffeld200'><input type='submit' name='senden' value='erfassen' size=70></input></div></form>";
	}
	echo $text;
	#echo "<div='ffeld600'>", substr ( $text, 0, 100 ), "</div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	$farbe = 'rot';
	$text = '';
	if ($stoff->holeallepsaetze ( $Pid )) {
		while ( $rowh = $stoff->hssuche->fetch_assoc () ) {
			#$text = $text . $rowh ['satz'] . $Trennzeichen;
			$text = $text . "<a class='feldanzeige7' href='#'>" . $rowh ['satz'] .  "<span class='help7'>" . $rowh ['bezeichnung'] . "</span></a>" . $Trennzeichen . "";
		}
	}
	if ($text <> '') {
		$farbe = '';
	}
	echo "<div class='$flegende $farbe'>&nbsp;Sicherheitshinweise:</div>";
	
	if ($mRecht > KBerLesen) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]'  target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='hidden' name='Phsaetze' value='2'></input>";
		echo "<div class='ffeld200'><input type='submit' name='senden' value='erfassen' size=70></input></div></form>";
	}
	echo $text;
	echo "</div>";
	
	// Ergänzende Gefahrenmerkmale
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	$farbe = 'rot';
	$text = '';
	if ($stoff->holeeuhsaetze ( $Pid )) {
		while ( $rowh = $stoff->hssuche->fetch_assoc () ) {
			#$text = $text . $rowh ['satz'] . $Trennzeichen;
			$text = $text . "<a class='feldanzeige7' href='#'>" . $rowh ['satz'] .  "<span class='help7'>" . $rowh ['bezeichnung'] . "</span></a>" . $Trennzeichen . "";
		}
	}
	if ($text <> '') {
		$farbe = '';
	}
	
	echo "<div class='$flegende $farbe'>&nbsp;Ergänzende Gefahrenmerkmale (EU):</div>";
	if ($mRecht > KBerLesen) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]'  target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='hidden' name='Phsaetze' value='3'></input>";
		echo "<div class='ffeld200'><input type='submit' name='senden' value='erfassen' size=70></input></div></form>";
	}
	echo $text;
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Zusätzliche Gebotszeichen:</div>";
	if ($mRecht > KBerLesen) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]'  target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='hidden' name='Phsaetze' value='10'></input>";
		echo "<div class='ffeld200'><input type='submit' name='senden' value='erfassen' size=70></input></div></form>";
	}
	$text = '';
	// die GHS-Symbole ermitteln und anzeigen
	if ($stoff->holegebote ( $row ['id'] )) {
		while ( $rowghs = $stoff->gebotssuche->fetch_assoc () ) {
			if ($rowghs ['datei'] != '') {
				$text = $text . "<img src='$rowghs[datei]' alt='$rowghs[bez]' align='left' width='25'>";
			} else {
				$text = $text . " " . $rowghs ['bez'] . " ";
			}
		}
	}
	echo "<div='ffeld300'>", $text, "</div>";
	echo "</div>";
	echo "<hr>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Brandschutzbekämpfung:</div>";
	if ($mRecht > KBerLesen) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]'  target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='hidden' name='Pbrand' value='2'></input>";
		echo "<div class='ffeld200'><input type='submit' name='senden' value='erfassen' size=70></input></div></form>";
	}
	$sql = "SELECT t.id, t.bezeichnung
	from stoffdatenbrand as s
	left join tab_gef_brand as t on t.id = s.brand
	where s.stoffid = '$Pid'
	order by t.sorter";
	$r1 = $stoff->db->senden ( $sql );
	$text = '';
	while ( $rowb = $r1->fetch_assoc () ) {
		$text = $text . $rowb ['bezeichnung'] . $Trennzeichen;
		;
	}
	echo "<div class='ffeld900'>", $text, "</div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Schutzausrüstung:</div>";
	if ($mRecht > KBerLesen) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]'  target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='hidden' name='Pbrand' value='3'></input>";
		echo "<div class='ffeld200'><input type='submit' name='senden' value='erfassen' size=70></input></div></form>";
	}
	$text = '';
	if ($stoff->sucheschutz ( $Pid )) {
		while ( $rowsm = $stoff->ssres->fetch_assoc () ) {
			$text = $text . $rowsm ['bezeichnung'] . $Trennzeichen;
		}
		echo "<div class='ffeld800'>", $text, "</div>";
	}
	echo "</div>";
	
	echo "<br><hr>";
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;letzte Bearbeitung am: </div>";
	echo "<div class='ffeld200'><input type='text' disabled name='' value='$row[lbearb]' ></input></div>";
	echo "<div class='ffeld100'>&nbsp;durch:</div>";
	echo "<div class='ffeld100'><input type='text' disabled name='' value='$row[benutzer]'></input></div>";
	echo "</div>";
	
	if ($hsaetze == 1) {
		// die
		// H-Sätze
		// auswählen
		$sql = "Select s.nr, s.satz, s.bezeichnung as 'bez', if(h.hsatz is NULL,'','X') as 'h'
            from tab_saetzeh as s
            left join stoffdatenhsaetze as h on s.nr = h.hsatz and h.stoffid = '$Pid' 
            where 1 
            order by satz asc";
		$res = $stoff->db->senden ( $sql );
		echo "<div id='hsaetzebox'>";
		echo "<div class='zeile'>";
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]'  target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='hidden' name='Phsaetze' value='1'></input>";
		echo "<div class='ffeld200'>H-Saetze erfassen:</div>";
		echo "<div class='ffeld200'><input type='submit' name='senden'  value='Fenster schließen'> </input></div>";
		echo "<div class='ffeld200'><input type='submit' name='senden'  value='H-Sätze speichern'> </input></div>";
		echo "</div>";
		$z = 0;
		$i = 0;
		$y = 1;
		$farbe = '';
		$kstil = "style='width:10px; height: 20px; margin-left: 0px; font-size:8pt; text-orientation: sideways-right; $farbe'";
		while ( $rowh = $res->fetch_assoc () ) {
			if ($i == 0) {
				$zeifarb = zeilenfarbe ( $z ++ );
				echo "<div class='hzeile $zeifarb'>";
			}
			$farbe = '';
			$P = 'P' . $y;
			$L = 'L' . $y;
			$check = '';
			if ($rowh ['h'] == 'X') {
				$check = 'checked';
				$farbe = 'hellgruen';
				echo "<input type='hidden'  name='$L'  value='$rowh[nr]' $check></input>";
			}
			echo "<div class='ffeld150 $farbe'><input type='checkbox' name='$P'  value='$rowh[nr]' $check></input>";
			echo "<a class='feldanzeige' href='#'>", $rowh ['satz'], "<span class='help'>", $rowh ['bez'], "</span></a></div>";
			$i ++;
			if ($i == 6) {
				$i = 0;
			}
			if ($i == 0) {
				echo "</div>";
			}
			$y ++;
		}
		
		echo "</div>";
		// cho "</form></div>";
	}
	if ($hsaetze == 2) {
		// die
		// P-Sätze
		// auswählen
		$sql = "Select s.nr, s.satz, s.bezeichnung as 'bez', if(p.hsatz is NULL,'','X') as 'h'
            from tab_saetzep as s
            left join stoffdatenpsaetze as p on s.nr = p.hsatz and p.stoffid = '$Pid'
            where 1
            order by satz asc";
		$res = $stoff->db->senden ( $sql );
		echo "<div id='psaetzebox'>";
		echo "<div class='zeile'>";
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]'  target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='hidden' name='Phsaetze' value='2'></input>";
		echo "<div class='ffeld200'>P-Sätze erfassen:</div>";
		echo "<div class='ffeld200'><input type='submit' name='senden'  value='Fenster schließen'> </input></div>";
		echo "<div class='ffeld200'><input type='submit' name='senden'  value='P-Sätze speichern'> </input></div>";
		echo "</div>";
		$z = 0;
		$i = 0;
		$y = 1;
		$kstil = "style='width:10px; height: 20px; margin-left: 0px; font-size:8pt; text-orientation: sideways-right; $farbe'";
		while ( $rowh = $res->fetch_assoc () ) {
			if ($i == 0) {
				$zeifarb = zeilenfarbe ( $z ++ );
				echo "<div class='pzeile $zeifarb'>";
			}
			$P = 'P' . $y;
			$L = 'L' . $y;
			$check = '';
			$farbe = '';
			if ($rowh ['h'] == 'X') {
				$check = 'checked';
				$farbe = 'hellgruen';
				echo "<input type='hidden'  name='$L'  value='$rowh[nr]' $check></input>";
			}
			echo "<div class='ffeld200 $farbe'><input type='checkbox' name='$P'  value='$rowh[nr]' $check></input>";
			echo "<a class='feldanzeige' href='#'>", $rowh ['satz'], "<span class='help'>", $rowh ['bez'], "</span></a></div>";
			$i ++;
			if ($i == 7) {
				$i = 0;
			}
			if ($i == 0) {
				echo "</div>";
			}
			$y ++;
		}
		echo "</form></div>";
	}
	if ($hsaetze == 3) {
		// die
		// EuH-Sätze
		// auswählen
		$sql = "Select s.nr, s.satz, s.bezeichnung as 'bez', if(p.hsatz is NULL,'','X') as 'h'
    from tab_saetzeeuh as s
    left join stoffdateneuhsaetze as p on s.nr = p.hsatz and p.stoffid = '$Pid'
    where 1
    order by satz asc";
		$res = $stoff->db->senden ( $sql );
		echo "<div id='euhsaetzebox'>";
		echo "<div class='zeile'>";
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]'  target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='hidden' name='Phsaetze' value='3'></input>";
		echo "<div class='ffeld200'>EuH-Sätze erfassen:</div>";
		echo "<div class='ffeld200'><input type='submit' name='senden'  value='Fenster schließen'> </input></div>";
		echo "<div class='ffeld200'><input type='submit' name='senden'  value='EuH-Sätze speichern'> </input></div>";
		echo "</div>";
		$z = 0;
		$i = 0;
		$y = 1;
		$kstil = "style='width:10px; height: 20px; margin-left: 0px; font-size:8pt; text-orientation: sideways-right; $farbe'";
		while ( $rowh = $res->fetch_assoc () ) {
			if ($i == 0) {
				$zeifarb = zeilenfarbe ( $z ++ );
				echo "<div class='hzeile $zeifarb'>";
			}
			$P = 'P' . $y;
			$L = 'L' . $y;
			$farbe = '';
			$check = '';
			if ($rowh ['h'] == 'X') {
				$check = 'checked';
				$farbe = 'hellgruen';
				echo "<input type='hidden'  name='$L'  value='$rowh[nr]' $check></input>";
			}
			echo "<div class='ffeld150 $farbe'><input type='checkbox' name='$P'  value='$rowh[nr]' $check></input>";
			echo "<a class='feldanzeige' href='#'>", $rowh ['satz'], "<span class='help'>", $rowh ['bez'], "</span></a></div>";
			$i ++;
			if ($i == 6) {
				$i = 0;
			}
			if ($i == 0) {
				echo "</div>";
			}
			$y ++;
		}
		echo "</form></div>";
	}
	if ($hsaetze == 4) {
		// Kennzeichnungselemente
		$sql = "Select s.nr, s.datei, s.bezeichnung as 'bez', if(p.hsatz is NULL,'','X') as 'h'
	          	from tab_saetzegefkz as s
		          left join stoffdatengefkz as p on s.nr = p.hsatz and p.stoffid = '$Pid'
		       where 1
		       order by s.nr asc";
		// cho $sql;
		$res = $stoff->db->senden ( $sql );
		echo "<div id='gefkzbox'>";
		echo "<div class='gefkzzeile'>";
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]'  target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='hidden' name='Phsaetze' value='4'></input>";
		echo "<div class='ffeld400'>Gefährdungskennzeichen erfassen:</div>";
		echo "<div class='ffeld200'><input type='submit' name='senden'  value='Fenster schließen'> </input></div>";
		echo "<div class='ffeld200'><input type='submit' name='senden'  value='Kennzeichen speichern'> </input></div>";
		echo "</div>";
		$z = 0;
		$i = 0;
		$y = 1;
		$farbe = '';
		$kstil = "style='width:10px; height: 20px; margin-left: 0px; font-size:8pt; text-orientation: sideways-right; $farbe'";
		while ( $rowh = $res->fetch_assoc () ) {
			if ($i == 0) {
				$zeifarb = zeilenfarbe ( $z ++ );
				echo "<div class='gefkzzeile $zeifarb'>";
			}
			$farbe = '';
			$P = 'P' . $y;
			$L = 'L' . $y;
			$check = '';
			if ($rowh ['h'] == 'X') {
				$check = 'checked';
				$farbe = 'hellgruen';
				echo "<input type='hidden'  name='$L'  value='$rowh[nr]' $check></input>";
			}
			echo "<div class='ffeld50 $farbe'><input type='checkbox' name='$P'  value='$rowh[nr]' $check></input></div>";
			echo "<div class='ffeld150 '><img src='$rowh[datei]' alt='$rowh[bez]' align='left' width='45'></div>";
			$i ++;
			if ($i == 4) {
				$i = 0;
			}
			if ($i == 0) {
				echo "</div>";
			}
			$y ++;
		}
		
		echo "</form></div>";
	}
	if ($hsaetze == 10) {
		// zusätzliche Gebotsschilder
		$sql = "Select s.nr, s.datei, s.bezeichnung as 'bez', if(p.hsatz is NULL,'','X') as 'h'
		from tab_saetzegebot as s
		left join stoffdatengebot as p on s.nr = p.hsatz and p.stoffid = '$Pid'
		where 1
		order by s.nr asc";
		// cho $sql;
		$res = $stoff->db->senden ( $sql );
		echo "<div id='gefkzbox'>";
		echo "<div class='gefkzzeile'>";
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]'  target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='hidden' name='Phsaetze' value='10'></input>";
		echo "<div class='ffeld400'>Gebotskennzeichen erfassen:</div>";
		echo "<div class='ffeld200'><input type='submit' name='senden'  value='Fenster schließen'> </input></div>";
		echo "<div class='ffeld200'><input type='submit' name='senden'  value='Gebotszeichen speichern'> </input></div>";
		echo "</div>";
		$z = 0;
		$i = 0;
		$y = 1;
		$farbe = '';
		$kstil = "style='width:10px; height: 20px; margin-left: 0px; font-size:8pt; text-orientation: sideways-right; $farbe'";
		while ( $rowh = $res->fetch_assoc () ) {
			if ($i == 0) {
				$zeifarb = zeilenfarbe ( $z ++ );
				echo "<div class='gefkzzeile $zeifarb'>";
			}
			$farbe = '';
			$P = 'P' . $y;
			$L = 'L' . $y;
			$check = '';
			if ($rowh ['h'] == 'X') {
				$check = 'checked';
				$farbe = 'hellgruen';
				echo "<input type='hidden'  name='$L'  value='$rowh[nr]' $check></input>";
			}
			echo "<div class='ffeld50 $farbe'><input type='checkbox' name='$P'  value='$rowh[nr]' $check></input></div>";
			echo "<div class='ffeld150 '><img src='$rowh[datei]' alt='$rowh[bez]' align='left' width='45'></div>";
			$i ++;
			if ($i == 4) {
				$i = 0;
			}
			if ($i == 0) {
				echo "</div>";
			}
			$y ++;
		}
		
		echo "</form></div>";
	}
	// #################### ab hier die Brandschuztausrüstung zuordnen ######################
	if ($Brandschutz == 2) {
		// Kennzeichnungselemente
		$sql = "Select b.id, b.bezeichnung as 'bez', if(s.brand is NULL,'','X') as 'h'
		from tab_gef_brand as b
		left join stoffdatenbrand as s on s.brand = b.id and s.stoffid = '$Pid'
		where 1
		order by b.sorter asc";
		// cho $sql;
		$res = $stoff->db->senden ( $sql );
		echo "<div id='brandbox'>";
		echo "<div class='brandzeile'>";
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]'  target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='hidden' name='Pbrand' value='2'></input>";
		echo "<div class='ffeld300'>Brandschutzmassnahmen erfassen:</div></div>";
		echo "<div class='brandzeile'>";
		echo "<div class='ffeld200'><input type='submit' name='senden'  value='Fenster schließen'> </input></div>";
		echo "<div class='ffeld200'><input type='submit' name='senden'  value='Brandschutz speichern'> </input></div>";
		echo "</div>";
		$z = 0;
		$i = 0;
		$y = 1;
		$farbe = '';
		// kstil = "style='width:10px; height:10px; margin-left:0px; font-size:8pt; text-orientation: sideways-right; $farbe'";
		while ( $rowh = $res->fetch_assoc () ) {
			if ($i == 0) {
				$zeifarb = zeilenfarbe ( $z ++ );
				echo "<div class='brandzeile $zeifarb'>";
			}
			$farbe = '';
			$P = 'P' . $y;
			$L = 'L' . $y;
			$check = '';
			if ($rowh ['h'] == 'X') {
				$check = 'checked';
				$farbe = 'hellgruen';
				echo "<input type='hidden'  name='$L'  value='$rowh[id]' $check></input>";
			}
			echo "<div class='ffeld50 $farbe'><input type='checkbox' name='$P'  value='$rowh[id]' $check></input></div>";
			echo "<div class='ffeld400'>", substr ( $rowh ['bez'], 0, 40 ), "</div>";
			// cho "<a class='feldanzeige' href='#'>", $rowh ['bez'], "<span class='help'>", $rowh ['bez'], "</span></a></div>";
			$i ++;
			if ($i == 1) {
				$i = 0;
			}
			if ($i == 0) {
				echo "</div>";
			}
			$y ++;
		}
		
		echo "</form></div>";
	}
	
	// ##########################
	// #################### ab hier die Schutzausrüstung zuordnen ######################
	if ($Brandschutz == 3) {
		// Kennzeichnungselemente
		$sql = "Select b.id, b.bezeichnung as 'bez', if(s.schutz is NULL,'','X') as 'h'
			from tab_gef_schutz as b
			left join stoffdatenschutz as s on s.schutz = b.id and s.stoffid = '$Pid'
			where 1
			order by b.sorter asc";
		$res = $stoff->db->senden ( $sql );
		echo "<div id='schutzbox'>";
		echo "<div class='gefkzzeile'>";
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]'  target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='hidden' name='Pbrand' value='3'></input>";
		echo "<div class='ffeld300'>Handschuhe aus / gegen:</div>";
		echo "<div class='ffeld200'><input type='submit' name='senden'  value='Fenster schließen'> </input></div>";
		echo "<div class='ffeld200'><input type='submit' name='senden'  value='Schutzausrüstung speichern'> </input></div>";
		echo "</div>";
		$z = 0;
		$i = 0;
		$y = 1;
		$farbe = '';
		// kstil = "style='width:10px; height:10px; margin-left:0px; font-size:8pt; text-orientation: sideways-right; $farbe'";
		while ( $rowh = $res->fetch_assoc () ) {
			if ($i == 0) {
				$zeifarb = zeilenfarbe ( $z ++ );
				echo "<div class='szeile $zeifarb'>";
			}
			$farbe = '';
			$P = 'P' . $y;
			$L = 'L' . $y;
			$check = '';
			if ($rowh ['h'] == 'X') {
				$check = 'checked';
				$farbe = 'hellgruen';
				echo "<input type='hidden'  name='$L'  value='$rowh[id]' $check></input>";
			}
			// cho "<div class='ffeld50 $farbe'><input type='checkbox' name='$P' value='$rowh[id]' $check></input></div>";
			// cho "<div class='ffeld200'>", substr ( $rowh ['bez'], 0, 20 ), "";
			// cho "<a class='feldanzeige' href='#'>", $rowh ['bez'], "<span class='help'>", $rowh ['bez'], "</span></a></div>";
			echo "<div class='ffeld300 $farbe'><input type='checkbox' name='$P'  value='$rowh[id]' $check></input>";
			echo "<a class='feldanzeige' href='#'>", substr ( $rowh ['bez'], 0, 30 ), "<span class='help'>", $rowh ['bez'], "</span></a></div>";
			$i ++;
			if ($i == 4) {
				$i = 0;
			}
			if ($i == 0) {
				echo "</div>";
			}
			$y ++;
		}
		
		echo "</form></div>";
	}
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
