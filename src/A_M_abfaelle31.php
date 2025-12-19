<?php
header ( 'content-type: text/html; charset=utf-8' );
/* PHP und MySQL */
session_start ();
?>
<script type="text/javascript" src="calendarDateInputX.js">
</script>
<?php

require_once ('cl_vorgaenge.php');
require_once ('cl_abfaelle.php');
require_once ('cl_enachweise.php');
require_once ('cl_adressen.php');
require_once ('cl_user.php');
require_once ('datum.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');

$tabelle = 'vorgaenge';
$Ptext = '';

$user = new cl_user ();
$dat = new datum ();
$vorg = new cl_vorgaenge ();
$abf = new cl_abfaelle ();
$adr = new cl_adressen ();
$enw = new cl_enachweise ();

$PUser = $_SESSION ['MUser'];
$mRecht = 2;

$Pnr = 0;
$Pabfall = 0;
$Pnwnr = 0;

// aus dem eigenen Modul aufgerufen
if (isset ( $_POST ['neuerSatz'] )) {
	// Programm wurde augerufen mit der Maßgabe einen neuen Satz zu erzeugen
	if ($vorg->neu ( $PUser )) {
		// neuer Satz angelegt ?
		$Pid = $vorg->neuenr;
	} else {
		die ();
	}
}
if (isset ( $_POST ['senden'] )) {
	$Pid = $_POST ['Pid'];
	#echo $Pid;
	if (($_POST ['senden'] == KTuebernehmen) and ($_POST ['Ptyp'] == 'enw')) {
		// Entsorgungsnachweis wurde ausgewählt
		if ($_POST ['Pnr1'] > 0) {
			// Pnwnr = $_POST ['Pnr'];
			$Pnr1 = $_POST ['Pnr1'];
			if ($vorg->uebernehmeNW ( $Pid, $Pnr1, $PUser )) {
				// Daten übernommen
			}
		}
	}
	if (($_POST ['senden'] == KTuebernehmen) and ($_POST ['Ptyp'] == 'abfall')) {
		// ein Abfall wurde ausgewählt
		if ($_POST ['Pabfall'] > 0) {
			$Pabfall = $_POST ['Pabfall'];
			$status = 1;
			if ($vorg->uebernehmeabf ( $Pid, $Pabfall, $status, $PUser )) {
				// Daten übernommen
			}
		}
	}
	
	if (($_POST ['senden'] == KTaendern)) {
		$Pdatum = $_POST ['Pdatum'];
		$Pdatum2 = $dat->sqldatum2 ( $Pdatum );
		$Pmenge = $_POST ['Pmenge']; // Menge
		$Pnr = $_POST['Pnr']; // Entsorgungsnachweisnummer
		$Pnwart = $_POST ['Pnwart']; // Entsorgungsart
		$Pbsnr = $_POST ['Pbsnr']; // Begleitscheinnr
		$Pabfall = $_POST ['Pabfall'];
		$Pbem = $_POST ['Pbem']; // Bemerkungen
		$Paort = $_POST ['Paort']; // Anfallort
		$Perzeuger = $_POST ['Perzeuger'];
		$Pent = $_POST ['Pentsorger'];
		$Pbef = $_POST ['Pbef']; // Beförderer
		$Pkent = $_POST ['Pkent']; // Kosten Entsorgung
		$Pktransp = $_POST ['Pktransp']; // Kosten Transport
		$Pksonst = $_POST ['Pksonst']; // Kosten sonstige
		$Pkerst = $_POST ['Pkerst']; // Kosten Erstattung
		$Pvwb = $_POST['Pvwb'];      // VErwertung oder Beseitigung 
		$Pstatus = $_POST ['Pstatus'];
		$Pzeit = $_POST ['Pzeit'];
		if ($vorg->aendern ( $Pid, $Pdatum2, $Pmenge, $Perzeuger, $Pabfall, $Pnr, $Pnwart, $Pbsnr, $Pbem, $Paort, $Pent, $Pbef, $Pkent, $Pktransp, $Pksonst, $Pkerst, $Pstatus, $PUser, $Pzeit, $Pvwb)) {
		}
	}
}

require_once ('java.php');
require_once ('htmlcode1.php');
echo "<TITLE>Vorgang: ", $Pid, "</TITLE>";
require_once ('htmlcode2.php');

echo "<div class='zeile'>";
$farbe = '';
if ($Ptext != '') {
	$farbe = 'hellgruen';
}
echo "<div class='ffeld400 $farbe'>$Ptext</div>";
echo "</div>";

if ($vorg->sucheid ( $Pid )) {
	$feldtype = 'text';
	
	$row = $vorg->idsuche->fetch_assoc ();
	$gefaendern = '';
	$ungefaendern = 'disabled';
	if ($row['gef'] == 1) {
		$gefaendern = 'disabled';
		$ungefaendern = '';
	}
	
	$flegende = 'ffeld300 fett';
	$ftrenner = 'ffeld100';
	
	echo "<div class='zeile'>";
	echo "</div>";
	$z = 0;
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	if ($mRecht >= KBerLesen) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pid'     value='$Pid'></input>";
		echo "<input type='hidden' name='Pstatus' value='$row[status]'></input>";
		echo "<input type='hidden' name='Pzeit'   value='$row[zeit]'></input>";
		echo "<input type='hidden' name='Ptyp'   value='enw'></input>";
	}
	echo "<div class='$flegende'>&nbsp;Entsorgungsnachweis auswählen:</div>";
	echo "<div class='ffeld800'>";
	echo "<select name='Pnr1' size = 1>";
	if ($enw->holeallenr ( 'b.nachweisnr' )) {
		echo "<option value='0' >keine Auswahl </option>";
		while ( $rowenw = $enw->ares->fetch_assoc () ) {
			if ($rowenw ['id'] == $Pnr1) {
				echo "<option value='$rowenw[id]' selected>", $rowenw ['nachweisnr'] . ' ## [' . $rowenw ['entsorger'] . '] ' . ' [' . $rowenw ['abfall'] . ']', "</option>";
			} else {
				echo "<option value='$rowenw[id]' >", $rowenw ['nachweisnr'] . ' ## [' . $rowenw ['entsorger'] . ']' . ' [' . $rowenw ['abfall'] . ']', "</option>";
			}
		}
	}
	echo "</select></div>";
	if ($mRecht >= KBerLesen) {
		$text = KTuebernehmen;
		$bgfarbe = 'background-color: #33cc00';
		$stil = "style='$bgfarbe'";
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text' $stil></input></form></div>";
	}
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	if ($mRecht >= KBerLesen) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pid'     value='$Pid'></input>";
		echo "<input type='hidden' name='Pstatus' value='$row[status]'></input>";
		echo "<input type='hidden' name='Pzeit'   value='$row[zeit]'></input>";
		echo "<input type='hidden' name='Ptyp'   value='abfall'></input>";
	}
	echo "<div class='$flegende'>&nbsp;Abfall auswählen:</div>";
	echo "<div class='ffeld800'>";
	echo "<select name='Pabfall' size = 1>";
	if ($abf->holealleungef ()) {
		echo "<option value='0' >keine Auswahl </option>";
		while ( $rowenw = $abf->ungavv->fetch_assoc () ) {
			if ($rowenw ['id'] == $Pabfall) {
				echo "<option value='$rowenw[id]' selected>", $rowenw ['avv'] . ' ' . substr ( $rowenw ['bez'], 0, 80 ), "</option>";
			} else {
				echo "<option value='$rowenw[id]' >", $rowenw ['avv'] . ' ' . substr ( $rowenw ['bez'], 0, 80 ), "</option>";
			}
		}
	}
	echo "</select></div>";
	if ($mRecht >= KBerLesen) {
		$text = KTuebernehmen;
		$bgfarbe = 'background-color: #33cc00';
		$stil = "style='$bgfarbe'";
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text' $stil></input></form></div>";
	}
	echo "</div>";
	echo "<hr>";
	
	echo "<div class='zeile'>";
	echo "</div>";
	
	if ($mRecht >= KBerLesen) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pid'     value='$Pid'></input>";
		echo "<input type='hidden' name='Pstatus' value='$row[status]'></input>";
		echo "<input type='hidden' name='Pzeit'   value='$row[zeit]'></input>";
		echo "<input type='hidden' name='Pnr'     value='$row[enw]'></input>";
		echo "<input type='hidden' name='Pvwb'    value='0'></input>";
	}
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile2 $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Vorgang-Datum:</div>";
	#echo "<div class='ffeld200'><input type='text'  name='Pdatum' value='$row[datum]'></input></div>";
	echo "<div class='ffeld200'><script>DateInput('Pdatum', true, 'DD.MM.YYYY','$row[datum]')</script></div>";
	if ($mRecht >= KBerLesen) {
		echo "<div class='ffeld200'>&nbsp;</div>";
		$text = KTaktual;
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></div>";
		$text = KTaendern;
		$bgfarbe = 'background-color: #33cc00';
		$stil = "style='$bgfarbe'";
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text' $stil></input></div>";
	}
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Menge:</div>";
	echo "<div class='ffeld400'><input type='text' name='Pmenge' value='$row[menge]' size=10 maxlength=10></input></div>";
	echo "<div class='$ftrenner'>&nbsp;</div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Entsorgungsnachweis-Nummer:</div>";
	echo "<div class='ffeld200'>";
	echo "<select name='Pnr' size = 1 disabled>";
	echo "<option value='0'>keine Auswahl</option>";
	if ($enw->holealle ()) {
		while ( $rowenw = $enw->ares->fetch_assoc () ) {
			if ($rowenw ['id'] == $row ['enw']) {
				echo "<option value='$rowenw[id]' selected>", $rowenw ['nachweisnr'], "</option>";
			} else {
				echo "<option value='$rowenw[id]'>", $rowenw ['nachweisnr'], "</option>";
			}
		}
	}
	echo "</select></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Entsorgungsart:</div>";
	echo "<div class='ffeld100'>";
	echo "<select name='Pnwart' size = 1>";
	foreach ( $Fentnwart as $indx => $wert ) {
		if ($row ['se'] == $indx) {
			echo "<option value='$indx' selected>", $wert, "</option>";
		} else {
			echo "<option value='$indx'>", $wert, "</option>";
		}
	}
	echo "</select></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Begleitschein-Nr.:</div>";
	echo "<div class='ffeld600'><input type='text' name='Pbsnr' value='$row[nwnr]' size=20 maxlength=20></input></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Abfall:</div>";
	echo "<div class='ffeld500'>";
	echo "<select name='Pabfall' size = 1 $gefaendern>";
	echo "<option value='0'>keine Auswahl</option>";
	if ($abf->holealle ()) {
		while ( $rowabf = $abf->ares->fetch_assoc () ) {
			if ($rowabf ['id'] == $row ['anr']) {
				echo "<option value='$rowabf[id]' selected>", $rowabf ['intbez'], "</option>";
			} else {
				echo "<option value='$rowabf[id]'>", $rowabf ['intbez'], "</option>";
			}
		}
	}
	echo "</select></div>";
	
	$check1 = '';
	$check2 = '';
	if ($row ['vwb'] == 1) {
		$check1 = 'checked';
	} else {
		if ($row ['vwb'] == 2) {
			$check2 = 'checked';
		}
	}
	
	echo "<div class='ffeld150'>&nbsp;Verwertung:</div>";
	echo "<div class='ffeld50'><input type='radio' name='Pvwb' $check1 value=1></input></div>";
	echo "<div class='ffeld150'>&nbsp;Beseitigung:</div>";
	echo "<div class='ffeld50'><input type='radio' name='Pvwb' $check2 value=2></input></div>";
	echo "</div>";
	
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
			#$zeiger = sprintf ( "[%-40s]\n", $roworte ['ort'] ) . ' ' . sprintf ( "[%-10s]\n", $roworte ['sparte'] ) . ' ' . sprintf ( "[%-10s]\n", $roworte ['kst'] );
			$zeiger = $roworte['ort'];
			if ($roworte ['id'] == $row ['aortnr']) {
				echo "<option value='$roworte[id]' selected>", $zeiger, "</option>";
			} else {
				echo "<option value='$roworte[id]'>", $zeiger, "</option>";
			}
		}
	}
	echo "</select></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Erzeuger:</div>";
	echo "<div class='ffeld200'>";
	echo "<select name='Perzeuger' size = 1 >";
	echo "<option value='0'>keine Auswahl</option>";
	if ($adr->alleerzeuger ()) {
		while ( $rowadr = $adr->aeres->fetch_assoc () ) {
			if ($rowadr ['eid'] == $row ['erznr']) {
				echo "<option value='$rowadr[eid]' selected>", $rowadr ['name'], "</option>";
			} else {
				echo "<option value='$rowadr[eid]'>", $rowadr ['name'], "</option>";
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
	echo "<select name='Pentsorger' size = 1 $gefaendern>";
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
	echo "<div class='$flegende'>&nbsp;Kosten Entsorgung:</div>";
	echo "<div class='ffeld600'><input type='text' name='Pkent' value='$row[kent]' size=10 maxlength=10></input></div>";
	echo "</div>";
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Kosten Transport:</div>";
	echo "<div class='$flegende'><input type='text' name='Pktransp' value='$row[ktrans]' size=10 maxlength=10></input></div>";
	echo "</div>";
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Kosten sonstige:</div>";
	echo "<div class='$flegende'><input type='text' name='Pksonst' value='$row[ksonst]' size=10 maxlength=10></input></div>";
	echo "</div>";
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Kostenerstattung:</div>";
	// kerst = sprintf('%0.2f',$row['kerst']);
	echo "<div class='$flegende'><input type='text' name='Pkerst' value='$row[kerst]' size=10 maxlength=10></input></div>";
	echo "</div>";
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Bemerkungen:</div>";
	echo "<div class='$flegende'><input type='text' name='Pbem' value='$row[bem]' size=70 maxlength=70></input></div>";
	echo "</div>";
	
	echo "</form>";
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
