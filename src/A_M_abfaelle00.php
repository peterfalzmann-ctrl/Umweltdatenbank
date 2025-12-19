<?php
header ( 'content-type: text/html; charset=utf-8' );
/* PHP und MySQL */
session_start ();

$Pid = $_POST ['Pid'];

require_once ('cl_abfaelle.php');
require_once ('cl_anfallorte.php');
require_once ('cl_user.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');

$tabelle = 'abfaelle';
$Ptext = '';

$user = new cl_user ();
$abf = new cl_abfaelle ();
$anfall = new cl_anfallorte ();

$PUser = $_SESSION ['MUser'];
$user = new cl_user ();
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$mRecht = 0;
$mRecht = substr ( $user->BAbfallstammdaten, 1, 1 ); // 

// aus dem eigenen Modul aufgerufen
if (isset ( $_POST ['senden'] )) {
	if (($_POST ['senden'] == KTaendern)) {
		$Pbez = $_POST ['Pbez'];
		$Pavv = $_POST ['Pavv'];
		$Pvwb = $_POST ['Pvwb'];
		$Pstatus = $_POST ['Pstatus'];
		$Pzeit = $_POST ['Pzeit'];
		if ($abf->aendern ( $Pid, $Pavv, $Pbez, $Pvwb, $PUser, $Pzeit, $Pstatus )) {
			// $id, $bez, $bet, $ber, $aart, $wsg, $benutzer, $zeit
			$Ptext = "Datensatz erfolgreich geändert";
		}
	}
	if (($_POST ['senden'] == KTstatusok)) {
		$Pstatus = $_POST ['Pstatus'];
		$Pzeit = $_POST ['Pzeit'];
		if ($abf->statusok ( $Pid, $Pstatus, $PUser, $Pzeit )) {
			// $id, $bez, $bet, $ber, $aart, $wsg, $benutzer, $zeit
			// Ptext = "Datensatz erfolgreich geändert";
		}
	}
}

require_once ('java.php');
require_once ('htmlcode1.php');
echo "<TITLE>Abfall: ", $Pid, "</TITLE>";
require_once ('htmlcode2.php');

echo "<div class='zeile'>";
$farbe = '';
if ($Ptext != '') {
	$farbe = 'hellgruen';
}
echo "<div class='ffeld400 $farbe'>$Ptext</div>";
echo "</div>";

if ($abf->sucheid ( $Pid )) {
	$feldtype = 'text';
	
	$row = $abf->idsuche->fetch_assoc ();
	
	$flegende = 'ffeld300 fett';
	$ftrenner = 'ffeld100';
	
	echo "<div class='zeile hellblau'>";
	if ($mRecht >= KBerLesen) {
		echo "<div class='$flegende'>&nbsp;Suche nach Abfall:</div>";
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		if ($abf->holealle ()) {
			echo "<div class='ffeld500'>";
			echo "<select name='Pid' size = 1>";
			while ( $rowabfall = $abf->ares->fetch_assoc () ) {
				if ($rowabfall ['id'] == $Pid) {
					echo "<option value='$rowabfall[id]' selected>", $rowabfall ['intbez'], "</option>";
				} else {
					echo "<option value='$rowabfall[id]'>", $rowabfall ['intbez'], "</option>";
				}
			}
			echo "</select></div>";
		}
		$text = KTsuchen;
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
		FensterZu ();
	}
	echo "</div>";
	
	echo "<div class='zeile'>&nbsp;";
	echo "</div>";
	
	if ($mRecht > KBerLesen) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pid'   value='$Pid'></input>";
		echo "<input type='hidden' name='Pzeit' value='$row[zeit]'></input>";
		echo "<input type='hidden' name='Pstatus' value='$row[status]'></input>";
		echo "<input type='hidden' name='Pvwb' value='0'></input>";
	}
	$z = 0;
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;interne Abfall-Bezeichnung:</div>";
	echo "<div class='ffeld400'><input type='text' name='Pbez' value='$row[intbez]' size=50 maxlength=50></input></div>";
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
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;AVV-Schlüssel:</div>";
	$abf->holealleavv ();
	echo "<div class='ffeld100'>";
	echo "<select name='Pavv' size = 1>";
	while ( $xrow = $abf->avv->fetch_assoc () ) {
		if ($row ['avv'] == $xrow ['avv']) {
			echo "<option value='$xrow[avv]' selected>", $xrow ['avv'], "</option>";
		} else {
			echo "<option value='$xrow[avv]'>", $xrow ['avv'], "</option>";
		}
	}
	echo "</select></div>";
	if ($abf->holeavv ( $row ['avv'] )) {
		$vrow = $abf->avvsuche->fetch_assoc ();
		echo "<div class='ffeld400'><input type='text' name='' disabled value='$vrow[bez]' size=100></input></div>";
	}
	echo "</div>";
	
	$check1 = '';
	$check2 = '';
	if ($row ['vwb'] == 1) {
		$check1 = 'checked';
	} else {
		if ($row ['vwb'] == 2) {
			$check2 = 'checked';
		}
	}
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	
	echo "<div class='ffeld150'>&nbsp;Verwertung:</div>";
	echo "<div class='ffeld50'><input type='radio' name='Pvwb' $check1 value=1></input></div>";
	echo "<div class='ffeld150'>&nbsp;Beseitigung:</div>";
	echo "<div class='ffeld50'><input type='radio' name='Pvwb' $check2 value=2></input></div>";
	echo "</div>";
	
	/*
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Anfallorte:</div>";
	echo "</div>";
	if ($anfall->sucheabfall ( $row ['id'] )) {
		while ( $anfrow = $anfall->abfres->fetch_assoc () ) {
			$zeifarb = zeilenfarbe ( $z ++ );
			echo "<div class='zeile $zeifarb'>";
			echo "<div class='$flegende'>&nbsp;", $anfrow ['anfallort'], "</div>";
			echo "<div class='ffeld100'>&nbsp;", $anfrow ['sparte'], "</div>";
			echo "<div class='ffeld100'>&nbsp;", $anfrow ['kst'], "</div>";
			
			echo "</div>";
		}
	}
	*/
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
