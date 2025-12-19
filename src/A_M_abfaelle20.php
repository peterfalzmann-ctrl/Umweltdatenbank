<?php
header ( 'content-type: text/html; charset=utf-8' );
/* PHP und MySQL */
session_start ();

require_once ('cl_adressen.php');
require_once ('cl_abfaelle.php');
require_once ('cl_enachweise.php');
require_once ('cl_user.php');
require_once ('datum.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');

$tabelle = 'entsorgungsnachweise';
$Ptext = '';

$user = new cl_user ();
$enw = new cl_enachweise ();
$adr = new cl_adressen ();
$abf = new cl_abfaelle ();
$dat = new datum ();

// der Benutzer stammt aus der Session
$PUser = $_SESSION ['MUser'];
$user = new cl_user ();
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$mRecht = 0;
$mRecht = substr ( $user->BAbfallstammdaten, 3, 1 ); // auf User-Tabelle zugreifen und Berechtigung lesen

// aus dem eigenen Modul aufgerufen
if (isset ( $_POST ['neuerSatz'] )) {
	if ($enw->neuerSatz ($PUser)) {
		$Pid = $enw->neueId;
	}
}
if (isset ( $_POST ['senden'] )) {
	$Pid = $_POST ['Pid'];
	if (($_POST ['senden'] == KTaendern)) {
		$Pnwart = $_POST ['Pnwart'];
		$Pnwnr = $_POST ['Pnwnr'];
		$Pabfall = $_POST ['Pabfall'];
		$Perzeuger = $_POST ['Perzeuger'];
		$Pentsorger = $_POST ['Pentsorger'];
		$Pbef = $_POST ['Pbef'];
		$Paort = $_POST ['Paort'];
		$Perkl = $_POST ['Perkl'];
		$Pguelt = $_POST ['Pguelt'];
		if ($Pguelt == '') {
			$Pguelt = '01.01.2020';
		}
		$Paktiv = $_POST['Paktiv'];
		$Pguelt2 = $dat->sqldatum2($Pguelt);
		$Pjmm = $_POST ['Pjmm'];
		$Pstatus = $_POST ['Pstatus'];
		$Pzeit = $_POST ['Pzeit'];
		if ($enw->aendern ( $Pid, $Pnwnr, $Pnwart, $Pabfall, $Perzeuger, $Pentsorger, $Pbef, $Paort, $Perkl, $Pguelt2, $Pjmm, $Pstatus, $Paktiv, $PUser, $Pzeit )) {
			// $id, $bez, $bet, $ber, $aart, $wsg, $benutzer, $zeit
			// Ptext = "Datensatz erfolgreich geändert";
		}
	}
	if (($_POST ['senden'] == KTstatusok)) {
		$Pstatus = $_POST ['Pstatus'];
		$Pzeit = $_POST ['Pzeit'];
		if ($enw->statusok ( $Pid, $Pstatus, $PUser, $Pzeit )) {
		}
	}
}

require_once ('java.php');
require_once ('htmlcode1.php');
echo "<TITLE>Ents-Nachweise: ", $Pid, "</TITLE>";
require_once ('htmlcode2.php');

echo "<div class='zeile'>";
$farbe = '';
if ($Ptext != '') {
	$farbe = 'hellgruen';
}
echo "<div class='ffeld400 $farbe'>$Ptext</div>";
echo "</div>";

if ($enw->sucheid ( $Pid )) {
	$feldtype = 'text';
	
	$row = $enw->idsuche->fetch_assoc ();
	
	$flegende = 'ffeld300 fett';
	$ftrenner = 'ffeld100';
	/*
	 * echo "<div class='zeile hellblau'>"; if ($mRecht >= KBerLesen) { echo "<div class='$flegende'>&nbsp;Entsorger suchen:</div>"; echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>"; if ($ent->holealle ()) { echo "<div class='ffeld600'>"; echo "<select name='Pid' size = 1>"; while ( $rowent = $ent->ares->fetch_assoc () ) { if ($rowent ['id'] == $Pid) { echo "<option value='$rowent[id]' selected>", $rowent ['name'], "</option>"; } else { echo "<option value='$rowent[id]'>", $rowent ['name'], "</option>"; } } echo "</select></div>"; } $text = KTsuchen; echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>"; FensterZu (); } echo "</div>";
	 */
	echo "<div class='zeile'>";
	echo "<div class='ffeld800'>&nbsp;</div>";
	FensterZu();
	echo "</div>";
	
	echo "<div class='zeile'>";
	
	if ($mRecht > KBerLesen) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pid'   value='$Pid'></input>";
		echo "<input type='hidden' name='Pstatus' value='$row[status]'></input>";
		echo "<input type='hidden' name='Pzeit' value='$row[zeit]'></input>";
	}
	echo "<div class='$flegende'>&nbsp;Entsorgungsnachweis-Nr:</div>";
	echo "<div class='ffeld100'><input type='text' name='Pnwnr' value='$row[nwnr]'></input></div>";
	echo "<div class='ffeld100'>&nbsp;</div>";
	echo "<div class='ffeld200'>";
	echo "<select name='Pnwart' size = 1>";
	foreach ( $Fentnwart as $wert ) {
		if ($row ['nwart'] == $wert) {
			echo "<option value='$wert' selected>", $wert, "</option>";
		} else {
			echo "<option value='$wert'>", $wert, "</option>";
		}
	}
	echo "</select></div>";
	// cho "ID:", $row ['id'];
	
	if ($mRecht > KBerLesen) {
		$text = KTaktual;
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></div>";
		
		$text = KTaendern;
		$bgfarbe = 'background-color: #33cc00';
		$stil = "style='$bgfarbe'";
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text' $stil></input></div>";
		$bgfarbe = statusfarbe ( $row ['status'] );
		$stil = "style='width:1.2em; height: 20px; font-size:10pt; $bgfarbe'";
		echo "<div class='ffeld50'><input type='text' name='' value='' $stil></input></div>";
		$text = KTstatusok;
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></div>";
	}
	
	echo "</div>";
	$z = 0;
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Abfall:</div>";
	echo "<div class='ffeld200'>";
	echo "<select name='Pabfall' size = 1>";
	echo "<option value='0'>keine Auswahl</option>";
	if ($abf->holealle ()) {
		while ( $rowabf = $abf->ares->fetch_assoc () ) {
			if ($rowabf ['id'] == $row ['abfnr']) {
				echo "<option value='$rowabf[id]' selected>", $rowabf ['intbez'], "</option>";
			} else {
				echo "<option value='$rowabf[id]'>", $rowabf ['intbez'], "</option>";
			}
		}
	}
	echo "</select></div>";
	
	// cho "<div class='ffeld400'><input type='text' name='Pabfall' value='$row[abfall]' size=50 maxlength=50></input></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Erzeuger:</div>";
	echo "<div class='ffeld200'>";
	echo "<select name='Perzeuger' size = 1>";
	echo "<option value='0'>keine Auswahl</option>";
	if ($adr->alleerzeuger ()) {
		while ( $rowadr = $adr->aeres->fetch_assoc () ) {
			if ($rowadr ['id'] == $row ['enr']) {
				echo "<option value='$rowadr[id]' selected>", $rowadr ['name'], "</option>";
			} else {
				echo "<option value='$rowadr[id]'>", $rowadr ['name'], "</option>";
			}
		}
	}
	echo "</select></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Entsorger:</div>";
	// cho "<div class='ffeld400'><input type='text' name='Pesa' value='$row[entsorger]' size=50 maxlength=50></input></div>";
	echo "<div class='ffeld200'>";
	echo "<select name='Pentsorger' size = 1>";
	echo "<option value='0'>keine Auswahl</option>";
	if ($adr->alleentsorger ()) {
		while ( $rowadr = $adr->aentres->fetch_assoc () ) {
			if ($rowadr ['id'] == $row ['entsnr']) {
				echo "<option value='$rowadr[id]' selected>", $rowadr ['name'] . ' ' . $rowadr ['str'] . ' ' . $rowadr ['nr'], "</option>";
			} else {
				echo "<option value='$rowadr[id]'>", $rowadr ['name'] . ' ' . $rowadr ['str'] . ' ' . $rowadr ['nr'], "</option>";
			}
		}
	}
	echo "</select></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Beförderer:</div>";
	// cho "<div class='ffeld400'><input type='text' name='Pesa' value='$row[befnr]' size=50 maxlength=50></input></div>";
	echo "<div class='ffeld200'>";
	echo "<select name='Pbef' size = 1>";
	echo "<option value='0'>keine Auswahl</option>";
	if ($adr->allebef ()) {
		while ( $rowbef = $adr->befres->fetch_assoc () ) {
			if ($rowbef ['id'] == $row ['befnr']) {
				echo "<option value='$rowbef[id]' selected>", $rowbef ['name'] . ' ' . $rowbef ['str'] . ' ' . $rowbef ['nr'], "</option>";
			} else {
				echo "<option value='$rowbef[id]'>", $rowbef ['name'] . ' ' . $rowbef ['str'] . ' ' . $rowbef ['nr'], "</option>";
			}
		}
	}
	echo "</select></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Anfallort:</div>";
	echo "<div class='ffeld300'>";
	$stil = "style='width:22em; height: 20px; font-size:10pt; font-family:Courier;'";
	echo "<select name='Paort' size = 1 $stil>";
	echo "<option value='0'>keine Auswahl</option>";
	if ($enw->alleorte ()) {
		while ( $roworte = $enw->aores->fetch_assoc () ) {
			$zeiger = sprintf ( "[%-40s]\n", $roworte ['ort'] ) . ' ' . sprintf ( "[%-10s]\n", $roworte ['sparte'] ) . ' ' . sprintf ( "[%-10s]\n", $roworte ['kst'] );
			
			if ($roworte ['id'] == $row ['aortnr']) {
				echo "<option value='$roworte[id]' selected>", $zeiger, "</option>";
				// cho "<option class='Auswahl' value='" . $row ['ID'] . "'>" . str_pad ( $roworte ['ort'], 35, " ", STR_PAD_RIGHT ) . " | " . $roworte ['sparte'] . "</option>";
			} else {
				// echo "<option class='Auswahl' value='" . $row ['ID'] . "'>" . str_pad ( $roworte ['ort'], 10, " ", STR_PAD_RIGHT ) . " | " . $roworte ['sparte'] . "</option>";
				echo "<option value='$roworte[id]'>", $zeiger, "</option>";
			}
		}
	}
	echo "</select></div>";
	
	echo "<div class='$ftrenner'>&nbsp;</div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Erklärung:</div>";
	echo "<div class='ffeld400'><input type='text' name='Perkl' value='$row[erklaerung]' size=50 maxlength=50></input></div>";
	echo "<div class='$ftrenner'>&nbsp;</div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Gültig bis:</div>";
	echo "<div class='ffeld400'><input type='text' name='Pguelt' value='$row[gueltig]' size=10 maxlength=10></input></div>";
	echo "<div class='$ftrenner'>&nbsp;</div>";
	echo "</div>";

	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;aktiv:</div>";
	echo "<div class='ffeld400'>";
	echo "<select name='Paktiv' size = 1>";
	foreach ( $Faktiv as $feld => $wert ) {
		if ($row ['aktiv'] == $feld) {
			echo "<option value='$feld' selected>", $wert, "</option>";
		} else {
		echo "<option value='$feld'>", $wert, "</option>";
		}
		}
		echo "</select></div>";
	echo "<div class='$ftrenner'>&nbsp;</div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;max. Jahresmenge (t):</div>";
	echo "<div class='ffeld400'><input type='text' name='Pjmm' value='$row[jmm]' size=50 maxlength=50></input></div>";
	echo "<div class='$ftrenner'>&nbsp;</div>";
	echo "</div>";
	if ($mRecht > KBerLesen) {
		echo "</form>";
	}
	
	echo "<div class='zeile'>&nbsp;</div>";
} else {
	echo "<div class='zeile'>keine Daten gefunden</b>&nbsp;</div>";
	echo "<div class='dform'><form method='POST' action='zu.php' target=''></div>";
	echo "<br>";
	$vknopf = 'Fenster schliessen';
	echo "<div class='zeibutt'><input type='submit' value='$vknopf'></form></div>";
	echo "<div class='cleaner'>&nbsp;</div>";
	echo "</div>";
}

?>

</body>
