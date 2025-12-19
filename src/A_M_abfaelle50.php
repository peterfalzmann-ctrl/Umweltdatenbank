<?php
header ( 'content-type: text/html; charset=utf-8' );
/* PHP und MySQL */
session_start ();

$Pid = $_POST ['Pid'];

require_once ('cl_adressen.php');
require_once ('cl_user.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');

$tabelle = 'adressen';
$Ptext = '';

$user = new cl_user ();
$adr = new cl_adressen ();

// der Benutzer stammt aus der Session
$PUser = $_SESSION ['MUser'];
$user = new cl_user ();
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$mRecht = 0;
$mRecht = substr ( $user->BVerwaltung, 3, 1 ); // auf User-Tabelle zugreifen und Berechtigung lesen
                                       
// aus dem eigenen Modul aufgerufen
if (isset ( $_POST ['senden'] )) {
	if (($_POST ['senden'] == KTadraendern)) {
		$Padrname = $_POST ['Padrname'];
		$Padrap = $_POST ['Padrap'];
		$Padrtyp = $_POST ['Padrtyp'];
		$Padrtel1 = $_POST ['Padrtel1'];
		$Padrtel2 = $_POST ['Padrtel2'];
		$Padrfax = $_POST ['Padrfax'];
		$Padremail = $_POST ['Padremail'];
		$Padrplz = $_POST ['Padrplz'];
		$Padrort = $_POST ['Padrort'];
		$Padrstr = $_POST ['Padrstr'];
		$Pstatus = $_POST ['Pstatus'];
		if ($adr->aendern ( $Pid, $Padrname, $Padrap, $Padrtel1, $Padrtel2, $Padrfax, $Padremail, $Padrplz, $Padrort, $Padrstr, $Padrtyp, $PUser, $Pstatus )) {
			// Ptext = "Datensatz erfolgreich geändert";
		}
	}
	if (($_POST ['senden'] == KTstatusok)) {
		$Pstatus = $_POST ['Pstatus'];
		$Pzeit = $_POST ['Pzeit'];
		if ($adr->statusok ( $Pid, $Pstatus, $PUser, $Pzeit )) {
			// $id, $bez, $bet, $ber, $aart, $wsg, $benutzer, $zeit
			// Ptext = "Datensatz erfolgreich geändert";
		}
	}
}

require_once ('java.php');
require_once ('htmlcode1.php');
echo "<TITLE>Adresse: ", $Pid, "</TITLE>";
require_once ('htmlcode2.php');

if ($adr->sucheid ( $Pid )) {
	$feldtype = 'text';
	$rowadr = $adr->idres->fetch_assoc ();
	
	$flegende = 'ffeld300 fett';
	$ftrenner = 'ffeld100';
	
	echo "<div class='zeile hellblau'>";
	
	if ($mRecht >= KBerLesen) {
		echo "<div class='$flegende'>&nbsp;Adresse suchen:</div>";
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		if ($adr->holealle ()) {
			echo "<div class='ffeld600'>";
			echo "<select name='Pid' size = 1>";
			while ( $rowent = $adr->ares->fetch_assoc () ) {
				if ($rowent ['id'] == $Pid) {
					echo "<option value='$rowent[id]' selected>", $rowent ['name'], "</option>";
				} else {
					echo "<option value='$rowent[id]'>", $rowent ['name'], "</option>";
				}
			}
			echo "</select></div>";
		}
		$text = KTsuchen;
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
		FensterZu ();
	}
	echo "</div>";
	
	$z = 0;
	
	echo "<div class='zeile'>&nbsp;</div><hr>";
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile hellblau'>";
	if ($mRecht > KBerLesen) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pid'     value='$rowadr[id]'></input>";
		echo "<input type='hidden' name='Pstatus' value='$rowadr[status]'></input>";
		echo "<input type='hidden' name='Pzeit'   value='$rowadr[zeit]'></input>";
		$text = KTaendern;
	}
	echo "<div class='$flegende'>&nbsp;Name:</div>";
	echo "<div class='ffeld600'>&nbsp;<input type='text' name='Padrname' value='$rowadr[name]' size=70 maxlength=70></input></div>";
	if ($mRecht > KBerLesen) {
		$text = KTaktual;
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></div>";
		$text = KTadraendern;
		$bgfarbe = 'background-color: #33cc00';
		$stil = "style='$bgfarbe'";
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text' $stil></input></div>";
		$bgfarbe = statusfarbe ( $rowadr ['status'] );
		$stil = "style='width:1.2em; height: 20px; font-size:10pt; $bgfarbe'";
		echo "<div class='ffeld50'>&nbsp;</div>";
		echo "<div class='ffeld50'><input type='text' name='' value='' $stil></input></div>";
		$text = KTstatusok;
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></div>";
	}
	echo "</div><br>";
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Adresstyp:</div>";
	echo "<div class='ffeld600'>&nbsp;";
	$dis = 'disabled';
	if ($rowadr['typ'] == 0) {
		$dis = '';
	} else {
		echo "<input type='hidden' name='Padrtyp' value='$rowadr[typ]'></input>";
	}
	echo "<select name='Padrtyp' size = 1 $dis>";
	echo "<option value='0'>keine Auswahl</option>";
	foreach ($Fadrtyp as $indx => $wert ) {
		if ($indx == $rowadr['typ'] ) {
			echo "<option value='$indx' selected>", $wert, "</option>";
		} else {
		echo "<option value='$indx'>", $wert, "</option>";
				}
		}
		echo "</select></div>";	
	echo "</div>";
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Ansprechpartner:</div>";
	echo "<div class='ffeld600'>&nbsp;<input type='text' name='Padrap' value='$rowadr[ap]' size=70 maxlength=70></input></div>";
	echo "</div>";
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Telefon1:</div>";
	echo "<div class='$flegende'>&nbsp;<input type='text' name='Padrtel1' value='$rowadr[tel1]' size=30 maxlength=30></input></div>";
	echo "</div>";
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Telefon2:</div>";
	echo "<div class='$flegende'>&nbsp;<input type='text' name='Padrtel2' value='$rowadr[tel2]' size=30 maxlength=30></input></div>";
	echo "</div>";
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Fax:</div>";
	echo "<div class='$flegende'>&nbsp;<input type='text' name='Padrfax' value='$rowadr[fax]' size=30 maxlength=30></input></div>";
	echo "</div>";
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;EMail:</div>";
	echo "<div class='ffeld600'>&nbsp;<input type='text' name='Padremail' value='$rowadr[email]' size=70 maxlength=70></input></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Plz / Ort:</div>";
	echo "<div class='ffeld100'>&nbsp;<input type='text' name='Padrplz' value='$rowadr[plz]' size=10 maxlength=10></input></div>";
	echo "<div class='ffeld50'>&nbsp;</div>";
	echo "<div class='ffeld400'>&nbsp;<input type='text' name='Padrort' value='$rowadr[ort]' size=45 maxlength=40></input></div>";
	echo "</div>";
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Straße:</div>";
	echo "<div class='ffeld600'>&nbsp;<input type='text' name='Padrstr' value='$rowadr[strasse]' size=70 maxlength=70></input></div>";
	echo "</div>";
	if ($mRecht > KBerLesen) {
		echo "</form>";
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
