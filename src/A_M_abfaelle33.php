<?php
header ( 'content-type: text/html; charset=utf-8' );
/* PHP und MySQL */
session_start ();
?>
<script type="text/javascript" src="calendarDateInputX.js">
</script>
<?php
$_SESSION ['aktiv'] = 2;
require_once ('cl_vorgaenge.php');
require_once ('cl_abfaelle.php');
require_once ('cl_adressen.php');
require_once ('cl_user.php');
require_once ('datum.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');
require_once ('A_M_abfaelleV.php');

$tabelle = 'vorgaenge';
$Ptext = '';

$user = new cl_user ();
$dat = new datum ();
$vorg = new cl_vorgaenge ();
$abf = new cl_abfaelle ();
$adr  = new cl_adressen ();

// der Benutzer stammt aus der Session
$PUser = $_SESSION ['MUser'];
$user = new cl_user ();
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$mRecht = 0;
$mRecht = substr ( $user->BAbfallvorgaenge, 2, 1 ); // auf User-Tabelle zugreifen und Berechtigung lesen
                                                    
// Datum vorbesetzen
$heute = date ( 'd.m.Y' );
$gestern = $dat->heuteminus ( $heute, - 1 );
$erfassungsdatum = $gestern;

// dies sind die Standardwerte für die Neuerfassung von Schlacke, ggfs. hier anpassen #############
$Pabfall = 184; // Vorbelegung mit Schlacke granuliert
$Pentsorgung = 0; // Entsorgungsnachweis
$Psammel = 2; // Sammelentsorgung
$Pvwb = 2; // Verwertung=1 (default) oder Beseitigung=2

$Paort = 184; // Anfallort Halde
$Pnachweisnur = $_POST['Pkennz'];   ##LDK-X 289'; // TRansport
$Perzeuger = 133;  ##119; // Erzeuger vR produtciton (Duktus)
$Pentsorger = 187;  // 201 Buderus Edelstahl 
$Pbefoerderer = 26; // Beförderer Knettenbrach + Gurdulic
$Pktransp = 0; // Kosten Transport

if (isset ( $_POST ['senden'] )) {
	if ($_POST ['senden'] == KTaktual) {
		$Pdatum = $_POST ['Pdatum'];
		$Pabfall = $_POST ['Pabfall'];
		$erfassungsdatum = $Pdatum;
	}
	if ($_POST ['senden'] == KTaendern) {
		$Pid = $_POST ['Pid'];
		$Pzeit = $_POST ['Pzeit'];
		$Pmengeup = $_POST ['Pmengeup'];
		$Pabfallup = $_POST ['Pabfallup'];
		if ($vorg->upschlacke ( $Pid, $Pmengeup, $Pabfallup, $PUser, $Pzeit )) {
		}
	}
	if (($_POST ['senden'] == KTneu)) {
		$Pdatum = $_POST ['Pdatum'];
		$Pdatum2 = $dat->sqldatum2 ( $Pdatum );
		$Pentsorger = $_POST['Pentsorger']; 
		$erfassungsdatum = $Pdatum;
		$Pmenge = $_POST ['Pmenge']; // Menge
		$Pabfall = $_POST ['Pabfall']; // Abfall
		if ($vorg->neueschlacke ( $Pdatum2, $Pmenge, $Pabfall, $Pentsorgung, $Psammel, $Paort, $Pnachweisnur, $Perzeuger, $Pentsorger, $Pbefoerderer, $Pvwb, $PUser )) {
		}
	}
	
}

require_once ('java.php');
require_once ('htmlcode1.php');
echo "<TITLE>Schlacke erfassen:</TITLE>";
require_once ('htmlcode2.php');

// Überschrift
echo "<br><br><br><br><br>";
echo "<div class='zeile2'>";
echo "<div class='ffeld600'><H2>Schlacke zur Deponie: </H2></div>";
echo "</div><br>";
echo "<div class='zeile'>&nbsp;";
$farbe = '';
if ($Ptext != '') {
	$farbe = 'hellgruen';
}
echo "<div class='ffeld400 $farbe'>$Ptext</div>";
echo "</div>";

$feldtype = 'text';
$flegende = 'ffeld200 fett';
$ftrenner = 'ffeld100';

$z = 0;

if ($mRecht >= KBerAendern) {
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
}

$zeifarb = zeilenfarbe ( $z ++ );
echo "<div class='zeile2 $zeifarb'>";
echo "<div class='$flegende'>&nbsp;Vorgang-Datum:</div>";
$bgfarbe = 'background-color: #33cc00';
$stil = "style='$bgfarbe'";

// cho "<div class='ffeld200'><input type='text' name='' value='$gestern'></input></div>";
echo "<div class='ffeld200'><script>DateInput('Pdatum', true, 'DD.MM.YYYY','$erfassungsdatum')</script></div>";
if ($mRecht >= KBerAendern) {
	echo "<div class='ffeld200'>&nbsp;</div>";
	$text = KTaktual;
	echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></div>";
	$text = KTneu;
	echo "<div class='ffeld100'><input type='submit' name='senden' value='$text' $stil></input></div>";
}
echo "</div>";

$zeifarb = zeilenfarbe ( $z ++ );
echo "<div class='zeile2 $zeifarb'>";
echo "<div class='$flegende'>&nbsp;Abfall:</div>";
echo "<div class='ffeld500'>";
echo "<select name='Pabfall' size =1>";
if ($abf->holeschlackegranuliert ()) {
	while ( $rowabf = $abf->ares->fetch_assoc () ) {
		if ($rowabf ['id'] == $Pabfall) {
			echo "<option value='$rowabf[id]' selected>", $rowabf ['intbez'], "</option>";
		} else {
			echo "<option value='$rowabf[id]'>", $rowabf ['intbez'], "</option>";
		}
	}
}
echo "</select></div>";
echo "</div>";

$zeifarb = zeilenfarbe ( $z ++ );
echo "<div class='zeile2 $zeifarb'>";
echo "<div class='$flegende'>&nbsp;Entsorger:</div>";
echo "<div class='ffeld500'>";
echo "<select name='Pentsorger' size = 1>";
echo "<option value='0'>keine Auswahl</option>";
if ($adr->alleentsorger ()) {
	while ( $rowadr = $adr->aentres->fetch_assoc () ) {
		if ($rowadr ['id'] == $Pentsorger) {
			echo "<option value='$rowadr[id]' selected>", $rowadr ['name'] . ' ' . $rowadr ['str'] . ' ' . $rowadr ['nr'], "</option>";
		} else {
			echo "<option value='$rowadr[id]'>", $rowadr ['name'] . ' ' . $rowadr ['str'] . ' ' . $rowadr ['nr'], "</option>";
		}
	}
}
echo "</select></div>";
echo "</div>";

$zeifarb = zeilenfarbe ( $z ++ );
echo "<div class='zeile2 $zeifarb'>";
echo "<div class='$flegende'>&nbsp;Menge:</div>";
echo "<div class='ffeld400'><input type='text' name='Pmenge' value='' size=10 maxlength=10></input></div>";
echo "<div class='$ftrenner'>&nbsp;</div>";
echo "</div>";

$zeifarb = zeilenfarbe ( $z ++ );
echo "<div class='zeile2 $zeifarb'>";
echo "<div class='$flegende'>&nbsp;Kennzeichen:</div>";
echo "<div class='ffeld400'><input type='text' name='Pkennz' value='' size=10 maxlength=10></input></div>";
echo "<div class='$ftrenner'>&nbsp;</div>";
echo "</div><hr></form>";

$datum = date ( 'Y.m.d' );
$bed = " where date_format(v.zeitstempel,'%Y.%m.%d') >= '$datum' and v.benutzer = '$PUser' ";
$sorter = "order by v.id desc";
if ($vorg->Suche ( 0, 100, $bed, $sorter )) {
	// Überschrift
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile2 $zeifarb'><H3>Heute erfasste Vorgänge:</H3></div><br><br>";
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='ffeld200'>Datum:</div>";
	echo "<div class='ffeld200'>Menge</div>";
	echo "<div class='ffeld200'>Abfall</div>";
	echo "<div class='ffeld100'>&nbsp;</div>";
	echo "<div class='ffeld200'>Kennzeichen</div>";
	echo "</div>";
	echo "<hr>";
	
	while ( $row = $vorg->vsuche->fetch_assoc () ) {
		$zeifarb = zeilenfarbe ( $z ++ );
		echo "<div class='zeile $zeifarb'>";
		if ($mRecht >= KBerAendern) {
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
			echo "<input type='hidden' name='Pid'    value='$row[id]'></input>";
			echo "<input type='hidden' name='Pzeit'    value='$row[zeit]'></input>";
		}
		echo "<div class='ffeld200'>", $row ['datum'], "</div>";
		echo "<div class='ffeld200'><input type='text' name='Pmengeup' value='$row[menge]' size=10 maxlength=10></input></div>";
		echo "<div class='ffeld200'>";
		echo "<select name='Pabfallup' size =1>";
		if ($abf->holeschlackegranuliert() ) {
			while ( $rowabf = $abf->ares->fetch_assoc () ) {
				if ($rowabf ['id'] == $row ['anr']) {
					echo "<option value='$rowabf[id]' selected>", $rowabf ['intbez'], "</option>";
				} else {
					echo "<option value='$rowabf[id]'>", $rowabf ['intbez'], "</option>";
				}
			}
		}
		echo "</select></div>";
		if ($mRecht >= KBerAendern) {
			$text = KTaendern;
			echo "<div class='ffeld100'><input type='submit' name='senden' value='$text' $stil></input></div></form>";
			echo "<div class='ffeld200'>&nbsp;", $row ['kennz'], "</div>";
		}
		if ($mRecht >= KBerAendern) {
			echo "<div class='dform'><form method='POST' action='A_M_abfaelle31.php' target='_blank'></div>";
			echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
			echo "<input type='hidden' name='Pid'    value='$row[id]'></input>";
			
			echo "<div class='ffeld100'><input type='submit' name='senden' value='bearbeiten' $stil></input></div></form>";
		}
		echo "</div>";
	}
}

?>

</body>
