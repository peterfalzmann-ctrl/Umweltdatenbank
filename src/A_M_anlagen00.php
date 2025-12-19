<?php
header ( 'content-type: text/html; charset=utf-8' );
/* PHP und MySQL */
session_start ();

if (isset ( $_POST ['Pid'] )) {
	$Pid = $_POST ['Pid'];
}

require_once ('A_M_anlagen00M.php');
require_once ('cl_anlagen.php');
require_once ('cl_abteilungen.php');
require_once ('cl_user.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');

$tabelle = 'anlagen';
$Ptext = '';

$user = new cl_user ();
$anl = new cl_anlagen ();
$abt = new cl_abteilungen ();

// Hier Benutzersteuerung einbauen
$user = new cl_user ();
$anlage = new cl_anlagen ();

$PUser = $_SESSION ['MUser'];
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}

$mRecht = 0;
$mRecht = substr ( $user->BAnlagen, 3, 1 );

// aus dem eigenen Modul aufgerufen
if (isset ( $_POST ['senden'] )) {
	if (($_POST ['senden'] == KTstatusok)) {
		$Pzeit = $_POST ['Pzeit'];
		if ($anl->statusok ( $Pid, 0, $PUser, $Pzeit )) {
			// Ptext = "Datensatz erfolgreich geändert";
		}
	}
	if (($_POST ['senden'] == KTfest)) {
		$Pueanlage = $_POST ['Pueanlage'];
		if ($anl->ueberanlage ( $Pid, $Pueanlage, $PUser )) {
			$Ptext = "Datensatz erfolgreich geändert";
		}
	}
	if (($_POST ['senden'] == KTneueAnlage)) {
		if ($anlage->neueanlage ( $PUser )) {
			// Anlage neu angelegt
			$Pid = $anlage->neueId;
		}
		$Ptext = $anlage->Meldung;
	}
	if (($_POST ['senden'] == KTaendern)) {
		$Pstatus = $_POST ['Pstatus']; // Status
		$Pbez = $_POST ['Pbez']; // Anlagenbezeichnung
		$Panlnr = $_POST ['Panlnr']; // Anlagennummer
		$Paart = $_POST ['Paart']; // Anlagenart
		$Phst = $_POST ['Phst']; // Hersteller
		$Pastat = $_POST ['Pastat']; // Anlagenstatus
		$Phstnr = $_POST ['Phstnr']; // Typ
		$Pwsg = $_POST ['Pwsg']; // WSG Wasserschutzgebiet
		$Pber = $_POST ['Pber']; // Bereich
		$Plzg = $_POST ['Plzg']; // Lager zum Gewässer
		                         // #$P = $_POST ['P']; // Bundesland
		$Pou = $_POST ['Pou']; // Einbau der Anlage
		$Pbetr = $_POST ['Pbetr']; // Verantwortlich
		$Paabgr = $_POST ['Paabgr']; // Anlagenabgrenzung
		                             // ide nächsten beiden noch entfernens
		$Pkst = $_POST ['Pkst']; // Kostenstelle
		$Paabgre = $_POST ['Paabgre']; // Begründung zur Abgrenzung
		
		$Pabt = $_POST ['Pabt']; // Abteilung
		$Pgeb = $_POST ['Pgeb']; // Gebäude
		$Pgeschoss = $_POST ['Pgeschoss']; // Geschoß
		$Pbj = $_POST ['Pbj']; // Baujahr
		$Pibn = $_POST ['Pibn']; // Inbetriebnahme
		$Plaenge = $_POST ['Plaenge']; // Länge
		$Pbreite = $_POST ['Pbreite']; // Breite
		$Phoehe = $_POST ['Phoehe']; // Höhe
		$Pdm = $_POST ['Pdm']; // Durchmesser
		$Pbemerk = $_POST ['Pbemerk']; // Bemerkungen
		$Pque = $_POST ['Pque']; // Quelle
		$Pgem = $_POST ['Pgem']; // Gemarkung
		
		$Pawsv = $_POST ['Pawsv']; // AwSV-Anlage 1=ja / nein=0
		$Pmvolumen = str_replace ( ',', '.', $_POST ['Pmvolumen'] );
		if ($Pmvolumen == '') {
			$Pmvolumen = 0;
		}
		
		$Pzeit = $_POST ['Pzeit'];
		if ($anl->aendern ( $Pid, $Panlnr, $Pstatus, $Pbez, $Paart, $Phst, $Pastat, $Phstnr, $Pwsg, $Pber, $Plzg, $Pou, $Pbetr, $Paabgr, 
				              $Pkst, $Paabgre, $Pabt, $Pgeb, $Pgeschoss, $Pbj, $Pibn, $Plaenge, $Pbreite, $Phoehe, $Pdm, $Pbemerk, $Pque, $Pgem, 
				              $Pawsv, $Pmvolumen, $PUser, $Pzeit )) {
			// $id, $bez, $bet, $ber, $aart, $wsg, $benutzer, $zeit
			// $Ptext = "Datensatz erfolgreich gelöscht";
		}
		//
	}
	if (isset ( $_POST ['aktion'] )) {
		if (($_POST ['aktion'] == 3)) {
			// if ($elt->bankaendern ( $Pnr, $Pbvname, $Pbname, $Piban, $Pbic, $Pblz, $Pkto, $Pbsucher )) {
		}
	}
}

require_once ('java.php');
require_once ('htmlcode1.php');
echo "<TITLE>", $Pid, "</TITLE>";
require_once ('htmlcode2.php');

echo "<div class='zeile'>";
$farbe = '';
if ($Ptext != '') {
	$farbe = 'gruen';
}
echo "<div class='ffeld400 $farbe'>$Ptext</div>";
echo "</div>";

if ($anl->sucheid ( $Pid )) {
	$feldtype = 'text';
	$z = 0;
	$row = $anl->ridsuche->fetch_assoc ();
	
	$flegende = 'ffeld300 fett';
	$ftrenner = 'ffeld50';
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='ffeld100'>&nbsp;Anlage:</div>";
	echo "<div class='ffeld100'>", $Pid, "</div>";
	echo "<div class='ffeld600'>&nbsp;", $row ['bez'], "</div>";
	// cho "<div class='ffeld400'><input type='text' name='Pbez' value='$row[bez]' size=70 maxlength=80></input></div>";
	echo "</div>";
	
	if ($anl->alleanlagenohneid($Pid)) {
		$zeifarb = zeilenfarbe ( $z ++ );
		echo "<div class='zeile $zeifarb'>";
		if ($mRecht > KBerLesen) {
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
			echo "<input type='hidden' name='Pid' value='$Pid'></input>";
			echo "<input type='hidden' name='Pzeit' value='$row[zeit]'></input>";
			echo "<input type='hidden' name='Pstatus' value='$row[status]'></input>";
		}
		echo "<div class='$flegende'>&nbsp;Übergeordnete Anlage:</div>";
		
		echo "<div class='ffeld600'>";
		echo "<select name='Pueanlage' size = 1>";
		echo "<option value=''>", 'keine Auswahl', "</option>";
		while ( $rowaa = $anl->aares->fetch_assoc () ) {
			if ($row ['ueanl'] == $rowaa ['id']) {
				echo "<option value='$rowaa[id]' selected>", $rowaa ['id'] . ' # ' . $rowaa ['bez'], "</option>";
			} else {
				echo "<option value='$rowaa[id]'>", $rowaa ['id'] . ' # ' . $rowaa ['bez'], "</option>";
			}
		}
		echo "</select></div>";
		if ($mRecht > KBerLesen) {
			$text = KTfest;
			echo "<div class='ffeld150'><input type='submit' name='senden' value='$text'></input></div>";
			echo "</form>";
		}
	}
	
	// Knopf Aktualisierung
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pid' value='$Pid'></input>";
	echo "<input type='hidden' name='Pzeit' value='$row[zeit]'></input>";
	echo "<input type='hidden' name='Pstatus' value='$row[status]'></input>";
	$text = KTaktual;
	echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
	// Ende Knopf
	echo "</div><hr>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Untergeordnete Anlagen:</div>";
	if ($anl->unteranlage ( $Pid )) {
		$i = 0;
		while ( $rowua = $anl->unterres->fetch_assoc () ) {
			echo "<div class='dform'><form method='POST' action='A_M_anlagen00.php' target='_blank'></div>";
			$Anlage = $rowua ['anr'];
			echo "<input type='hidden' name='Pid' value='$Anlage'></input>";
			$text = substr ( $rowua ['aname'], 0, 45 );
			echo "<div class='ffeld300'><input type='submit' name='senden' value='$text'></input></div>";
			echo "</form>";
			$i ++;
			if (($i > 3) or ($i > 7) or ($i > 11)) {
				$i = 0;
				echo "</div><div class='zeile $zeifarb'><div class='$flegende'>&nbsp;</div>";
			}
		}
	}
	echo "</div><hr>";
	
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pid' value='$Pid'></input>";
	echo "<input type='hidden' name='Pzeit' value='$row[zeit]'></input>";
	echo "<input type='hidden' name='Pstatus' value='$row[status]'></input>";
	
	// handelt es sich um eine AWSV Anlage
	$awsvanlage = FALSE;
	if ($row ['awsv'] == 1) {
		$awsvanlage = TRUE;
	}
	$farbe = '';
	if ($awsvanlage and $row ['bez'] == '') {
		$farbe = 'rot';
	}
	echo "<div class='$flegende $farbe'>&nbsp;Anlagenbezeichnung:</div>";
	echo "<div class='ffeld400'><input type='text' name='Pbez' value='$row[bez]' size=55 maxlength=80></input></div>";
	echo "<div class='$ftrenner'>&nbsp;</div>";
	$farbe = '';
	if ($awsvanlage and $row ['anlnr'] == '') {
		$farbe = 'rot';
	}
	echo "<div class='$flegende $farbe'>&nbsp;Anlagen-Nr:</div>";
	echo "<div class='ffeld100'><input type='text' name='Panlnr' value='$row[anlnr]' size=22 maxlength=22></input></div>";
	echo "<div class='ffeld200'>&nbsp;</div>";
	if ($mRecht > KBerLesen) {
		$text = KTaendern;
		$bgfarbe = 'background-color: #33cc00';
		$stil = "style='$bgfarbe'";
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text' $stil></input></div>";
		$bgfarbe = statusfarbe ( $row ['status'] );
		$stil = "style='width:1.2em; height: 20px; font-size:10pt; $bgfarbe'";
		echo "<div class='ffeld50'><input type='text' name='' value='' $stil></input></div>";
		$text = KTstatusok;
		echo "<div class='ffeld50'><input type='submit' name='senden' value='$text'></input></div>";
	}
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	$farbe = '';
	if ($awsvanlage and $row ['aart'] == 'keine AWSV-Anlage') {
		$farbe = 'rot';
	}
	echo "<div class='$flegende $farbe'>&nbsp;Anlagenart gem. AwSV:</div>";
	if ($anl->alleaa ()) {
		echo "<div class='ffeld400'>";
		echo "<select name='Paart' size = 1>";
		while ( $rowaa = $anl->aares->fetch_assoc () ) {
			if ($row ['aart'] == $rowaa ['art']) {
				echo "<option value='$rowaa[art]' selected>", $rowaa ['art'], "</option>";
			} else {
				echo "<option value='$rowaa[art]'>", $rowaa ['art'], "</option>";
			}
		}
		echo "</select></div>";
	}
	echo "<div class='$ftrenner'>&nbsp;</div>";
	echo "<div class='$flegende'>&nbsp;AwSV-/EKVO-Anlage:</div>";
	echo "<div class='ffeld100'>"; // AWSV-Anlage ja/nein
	echo "<select name='Pawsv' size = 1>"; // AwSV
	foreach ( $Fawsvekvo2 as $feld ) {
		if ($row ['awsv'] == $feld) {
			echo "<option value='$feld' selected>", $feld, "</option>";
		} else {
			echo "<option value='$feld'>", $feld, "</option>";
		}
	}
	echo "</select></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Hersteller:</div>";
	echo "<div class='ffeld400'><input type='text' name='Phst' value='$row[hst]' size=50 maxlength=50></input></div>";
	echo "<div class='$ftrenner'>&nbsp;</div>";
	// Änderung am 2.3.22 ehemals Gemarkung wird lfd. Nr. gem. Zeichnung (das alte Feld in der Tab. wird benutzt)
	echo "<div class='$flegende'>&nbsp;lfd. Nr. gem. Zeichnung:</div>";
	echo "<div class='ffeld400'><input type='text' name='Pgem' value='$row[gemark]' size=5 maxlength=5></input></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Typ:</div>";
	echo "<div class='ffeld400'><input type='text' name='Phstnr' value='$row[hstnr]' size=55 maxlength=60></input></div>";
	echo "<div class='$ftrenner'>&nbsp;</div>";
	echo "<div class='$flegende'>&nbsp;Anlagenstatus:</div>";
	echo "<div class='ffeld100'>";
	echo "<select name='Pastat' size = 1>";
	foreach ( $Fanlagenstatus as $wert ) {
		if ($row ['astat'] == $wert) {
			echo "<option value='$wert' selected>", $wert, "</option>";
		} else {
			echo "<option value='$wert'>", $wert, "</option>";
		}
	}
	echo "</select></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Bereich:</div>";
	echo "<div class='ffeld400'>";
	echo "<select name='Pber' size = 1>";
	foreach ( $FPBereich as $wert ) {
		if ($row ['pber'] == $wert) {
			echo "<option value='$wert' selected>", $wert, "</option>";
		} else {
			echo "<option value='$wert'>", $wert, "</option>";
		}
	}
	echo "</select></div>";
	
	echo "<div class='$ftrenner'>&nbsp;</div>";
	echo "<div class='$flegende'>&nbsp;Art WSG:</div>";
	echo "<div class='ffeld400'>";
	echo "<select name='Pwsg' size = 1>";
	foreach ( $Fwsg as $wert ) {
		if ($row ['wsg'] == $wert) {
			echo "<option value='$wert' selected>", $wert, "</option>";
		} else {
			echo "<option value='$wert'>", $wert, "</option>";
		}
	}
	echo "</select></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Bundesland:</div>";
	echo "<div class='ffeld400'><input type='text' name='' value='Hessen' size=50 maxlength=50></input></div>";
	echo "<div class='$ftrenner'>&nbsp;</div>";
	echo "<div class='$flegende'>&nbsp;Lage zum Gewässer:</div>";
	echo "<div class='ffeld400'>";
	echo "<select name='Plzg' size = 1>";
	foreach ( $Flzg as $feld => $wert ) {
		if ($row ['gewb'] == $feld) {
			echo "<option value='$feld' selected>", $wert, "</option>";
		} else {
			echo "<option value='$feld'>", $wert, "</option>";
		}
	}
	echo "</select></div>";
	echo "</div>";
	
	echo "<input type='hidden' name='Pbetr' value='$row[betr]'></input>";
	echo "<input type='hidden' name='Paabgr' value='$row[aabgr]'></input>";
	echo "<input type='hidden' name='Pkst' value='$row[kst]'></input>";
	echo "<input type='hidden' name='Paabgre' value='$row[aabgr_e]' </input>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	$farbe = '';
	if ($awsvanlage and ($row ['abt'] == '13' or $row ['abt'] == '0')) {
		$farbe = 'rot';
	}
	echo "<div class='$flegende $farbe'>&nbsp;Abteilung:</div>";
	if ($abt->alleabt ()) { // Abteilungen
		echo "<div class='ffeld400'>";
		echo "<select name='Pabt' size = 1>";
		echo "<option value='0'>keine Auswahl</option>";
		while ( $rowabt = $abt->aabtres->fetch_assoc () ) {
			if ($rowabt ['nr'] == 13) {
				// nicht anzeigen
			} else {
				if ($row ['abt'] == $rowabt ['nr']) {
					echo "<option selected value='$rowabt[nr]'>", $rowabt ['abt'], "</option>";
				} else {
					echo "<option value='$rowabt[nr]'>", $rowabt ['abt'], "</option>";
				}
			}
		}
		echo "</select></div>";
	}
	echo "<div class='$ftrenner'>&nbsp;</div>";
	echo "<div class='$flegende'>&nbsp;Einbau der Anlage:</div>";
	echo "<div class='ffeld400'>";
	echo "<select name='Pou' size = 1>";
	foreach ( $Fou as $feld => $wert ) {
		if ($row ['ou'] == $feld) {
			echo "<option value='$feld' selected>", $wert, "</option>";
		} else {
			echo "<option value='$feld'>", $wert, "</option>";
		}
	}
	echo "</select></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Gebäude:</div>";
	echo "<div class='ffeld400'><input type='text' name='Pgeb' value='$row[geb]' size=50 maxlength=50></input></div>";
	echo "<div class='$ftrenner'>&nbsp;</div>";
	echo "<div class='$flegende'>&nbsp;Geschoß:</div>";
	echo "<div class='ffeld400'><input type='text' name='Pgeschoss' value='$row[geschoss]' size=50 maxlength=50></input></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Quelle:</div>";
	echo "<div class='ffeld400'><input type='text' name='Pque' value='$row[que]' size=50 maxlength=50></input></div>";
	echo "<div class='$ftrenner'>&nbsp;</div>";
	echo "</div>";
	
#	$zeifarb = zeilenfarbe ( $z ++ );
#	echo "<div class='zeile $zeifarb'>";
#	echo "<div class='$flegende'>&nbsp;Datum letzte interne Prüfung:</div>";
#	echo "<div class='ffeld400'><input type='text' name='Pflur' value='$row[flur]' size=10></input></div>";
#	echo "<div class='$ftrenner'>&nbsp;</div>";
#	echo "<div class='$flegende'>&nbsp;Datum nächste interne Prüfung:</div>";
#	echo "<div class='ffeld400'><input type='text' name='Pfst' value='$row[fst]' size=10></input></div>";
#	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Baujahr:</div>";
	echo "<div class='ffeld400'><input type='text' name='Pbj' value='$row[bj]' size=4></input></div>";
	echo "<div class='$ftrenner'>&nbsp;</div>";
	echo "<div class='$flegende'>&nbsp;Inbetriebnahme:</div>";
	echo "<div class='ffeld400'><input type='text' name='Pibn' value='$row[ibn]' size=4></input></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Länge:</div>";
	echo "<div class='ffeld100'><input type='text' name='Plaenge' value='$row[laenge]' size=4></input></div>";
	echo "<div class='$ftrenner'>&nbsp;</div>";
	echo "<div class='ffeld150'>&nbsp;Breite:</div>";
	echo "<div class='ffeld100'><input type='text' name='Pbreite' value='$row[breite]' size=4></input></div>";
	echo "<div class='ffeld50'>&nbsp;</div>";
	echo "<div class='$flegende'>&nbsp;maßgebendes Volumen [m³]:</div>";
	echo "<div class='ffeld100'><input type='text' name='Pmvolumen' value='$row[mvolumen]'></input></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Höhe:</div>";
	echo "<div class='ffeld100'><input type='text' name='Phoehe' value='$row[hoehe]' size=4></input></div>";
	echo "<div class='$ftrenner'>&nbsp;</div>";
	echo "<div class='ffeld150'>&nbsp;Durchmesser:</div>";
	echo "<div class='ffeld100'><input type='text' name='Pdm' value='$row[dm]' size=4></input></div>";
	echo "</div>";
	
	$flegende = 'ffeld300 fett';
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Allg. Bemerkung:</div>";
	$Pbemerkungen = $row ['bem'];
	echo "<div class='ffeld500'><textarea cols='130' rows='6' name='Pbemerk'>", $Pbemerkungen, "</textarea></div>";
	echo "</div>";
	if ($mRecht >= KBerLesen) {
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
