<?php
session_start ();
header ( 'content-type: text/html; charset=utf-8' );
/* Komponenten und Stoffe für die einzelne Anlage */

$_SESSION ['aktiv'] = 1;
require_once ('A_M_anlagen00M.php');
$_SESSION ['aktiv'] = 0; // aktiv immer wieder auf Startwert zurücksetzen

require_once ('cl_anlagen.php');
require_once ('cl_gebinde.php');
require_once ('cl_stoffdaten.php');
require_once ('cl_user.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');

$tabelle = 'anlagen';
$Ptext = '';
$gefstufenfeld = $FGefStufenFeld;
$wgkfeld = array (
		'',
		'1',
		'2',
		'3' 
);

$user = new cl_user ();
$anl = new cl_anlagen ();
$geb = new cl_gebinde ();
$stoff = new cl_stoffdaten ();

// Hier Benutzersteuerung einbauen
$user = new cl_user ();
$anlage = new cl_anlagen ();

$PUser = $_SESSION ['MUser'];
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}

$mRecht = 0;
$mRecht = substr ( $user->BAnlagen, 4, 1 );

$Pid = $_POST ['Pid'];
$Pmenge = 0; // Index der Kombination aus Gebinde und Menge
$Psap = '';
$PMenue1 = false; // Schalter für Stoffe zuordnen einblenden oder ausblenden
$Psapmatnr = ''; // Suchbegriff für die SAP-Materialnr
$Psname = ''; // Suchbegriff für die SAP-Bezeichnung
$Psapsucher = ''; // die where Bedingung für die Suche
$sortierung = 2;  // 2 = SAP-Material-Nr, 3 = Stoffname
                  
// aus dem eigenen Modul aufgerufen
if (isset ( $_POST ['senden'] )) {
	if ($_POST ['senden'] == 'Stoffe suchen') {
		$PMenue1 = TRUE;
	}
	if ($_POST ['senden'] == 'Stoffsuche ausblenden') {
		$PMenue1 = FALSE;
	}
	
	if ($_POST ['senden'] == 'SAP-Material-Nr.') {
		$sortierung = '2';  // Sortierung auf Material-Nr.
	}
	if ($_POST ['senden'] == 'Stoff:') {
		$sortierung = '3';  // Stoffbezeichnung
	}
		
	if ($_POST ['senden'] == KTsuchen) {
		$Psapmatnr = $_POST ['Psapmatnr'];
		$PMenue1 = TRUE;
		$Psname = $_POST ['Psname'];
		if ($Psapmatnr != '') {
			$Psapsucher = "s.matnr like '%$Psapmatnr%'";
			$Psname = '';
		}
		If ($Psname != '') {
			$Psapsucher = "s.bezeichnung like '%$Psname%'";
		}
	}
	if ($_POST ['senden'] == KTaendern) {
		$Ppos = $_POST ['Ppos'];
		$Pzeit = $_POST ['Pzeit'];
		$Plmenge = str_replace(',', '.', $_POST ['Plmenge']);
		$Psapmatnr = $_POST ['Psapmatnr'];
		$PMenue1 = TRUE;
		$Psname = $_POST ['Psname'];
		if ($anl->aenderestoffgebinde ( $Pid, $Ppos, $Plmenge, $Pzeit, $PUser )) {
			$Ptext = "";
		}
	}
	if ($_POST ['senden'] == KTstoffzuordnen) {
		$Pstoff = $_POST ['Pstoffid'];
		$Plfdnr = $_POST ['Plfdnr'];
		$PMenue1 = $_POST ['PMenue1'];
		$Psapmatnr = $_POST ['Psapmatnr'];
		$PMenue1 = TRUE;
		$Psname = $_POST ['Psname'];
		$Ptext = 'Stoff wurde aufgenommen';
		if ($anl->neuerstoff ( $Pid, $Pstoff, $Plfdnr, $PUser )) {
			$Ptext = 'Stoff wurde aufgenommen';
		}
	}
	if ($_POST ['senden'] == KTloeschen) {
		$Pstoff = $_POST ['Pstoff'];
		$Ppos = $_POST ['Ppos'];
		$Pzeit = $_POST ['Pzeit'];
		$Psapmatnr = $_POST ['Psapmatnr'];
		$PMenue1 = TRUE;
		$Psname = $_POST ['Psname'];
		if ($anl->loeschestoff ( $Pid, $Pstoff, $Ppos, $Pzeit, $PUser )) {
			$Ptext = 'Stoff wurde entfernt';
		}
	}
	if ($_POST ['senden'] == KTspeichern) {
		$Pid = $_POST ['Pid'];
		$Pgefstufe = $_POST ['Pgefstufe'];
		// Pzeit = $_POST ['Pzeit'];
		if ($anl->gefstufe ( $Pid, $Pgefstufe, $PUser )) {
			$Ptext = 'Gefahrenstufe wurde gespeichert';
		}
	}
}
require_once ('java.php');
require_once ('htmlcode1.php');
echo "<TITLE>", $Pid, "</TITLE>";
require_once ('htmlcode2.php');
echo "<div class='zeile'>&nbsp;</div>";

// Menütext zuordnen
If ($PMenue1 == FALSE) {
	$KTMenue = 'Stoffe suchen';
} else {
	$KTMenue = 'Stoffsuche ausblenden';
}

if ($anl->suchestoffe ( $Pid, $sortierung)) {
	$feldtype = 'text';
	$flegende = 'ffeld100 fett';
	$ftrenner = 'ffeld70';
	if ($anl->sucheid ( $Pid )) {
		$rowanl = $anl->ridsuche->fetch_assoc ();
		$awsvanlage = FALSE;
		if ($rowanl ['awsv'] == 1) {
			$awsvanlage = TRUE;
		}
		$DBgefstufe = $rowanl ['gefstufe'];
		$PMeldung = '';
		$farbe = '';
		$Anzahl = $anl->anzahlstoffe ( $Pid );
		if ($awsvanlage and ($Anzahl <= 0)) {
			$farbe = 'rot';
			$PMeldung = 'AWSV-Anlagen müssen mindestens einen Stoff zugeodnet bekommen';
		}
	}
	
	$z = 0;
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='ffeld100'>&nbsp;Anlage:</div>";
	echo "<div class='ffeld100'>", $Pid, "</div>";
	echo "<div class='ffeld600'>", $rowanl ['bez'], "</div>";
	echo "<div class='ffeld600 $farbe'>", $PMeldung, "</div>";
	#echo "<div class='ffeld100'>&nbsp;", $Psap, "</div>";
	// Knopf Aktualisierung
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pid' value='$Pid'></input>";
	$text = KTaktual;
	echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
	$farbe = '';
	if ($Ptext != '') {
		$farbe = 'gruen';
	}
	echo "<div class='ffeld400 $farbe'>$Ptext</div>";
	echo "</div>";
	
	// Ende Knopf
	echo "<br><hr>";
	
	$z = 0;
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	
	// ### Gefahrenstufe
	if ($mRecht > KBerLesen) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
	}
	echo "<div class='$ftrenner'>&nbsp;</div>";
	echo "<div class='ffeld200'>&nbsp;Gef.Stufe §39 AWSV:</div>";
	echo "<div class='$ftrenner'>&nbsp;</div>";
	echo "<div class='ffeld100'>";
	echo "<select name='Pgefstufe' size = 1>";
	foreach ( $gefstufenfeld as $feld ) {
		if ($feld == $DBgefstufe) {
			echo "<option value='$feld' selected>", $feld, "</option>";
		} else {
			echo "<option value='$feld'>", $feld, "</option>";
		}
	}
	echo "</select></div>";
	if ($mRecht > KBerLesen) {
		$text = KTspeichern;
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
	}
	echo "</div>"; // Ende der Zeile
	echo "<hr>";
	
	// Hier kann man die Suchfunktion für die Stoffe ein- und ausschalten
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	if ($mRecht > KBerLesen) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='hidden' name='Psapmatnr' value='$Psapmatnr'></input>"; // Suchbegriff
		echo "<input type='hidden' name='Psname'    value='$Psname'></input>"; // Suchbegriff
		echo "<input type='hidden' name='PMenue1'   value='$PMenue1'></input>"; // Schalter für Suchfunktion
		$text = $KTMenue;
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
	}
	echo "</div>";
	
	// Stoffe und Komponenten suchen und zuordnen
	If ($PMenue1 == TRUE) {
		$z = 0;
		$zeifarb = zeilenfarbe ( $z ++ );
		echo "<div class='zeile $zeifarb'>";
		echo "<div class='ffeld200'>&nbsp;SAP-Material-Nr.:</div>";
		echo "<div class='ffeld1000'>&nbsp;Stoff-Bezeichnung:</div>";
		echo "</div>";
		
		$zeifarb = zeilenfarbe ( $z ++ );
		echo "<div class='zeile $zeifarb'>";
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<div class='ffeld200'><input name='Psapmatnr' value='$Psapmatnr' size='10'></input></div>"; // SAP-Materialnr
		echo "<div class='ffeld1000'><input name='Psname'   value='$Psname' size='120'></input></div>"; // SAP-Bezeichnung
		$text = KTsuchen;
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
		echo "</div>"; // Ende der Zeile
		
		if ($Psapsucher != '') {
			// suche die CAS oder den Namen und zeige alle Inhaltsstoffe an die du findest
			if ($stoff->stoffsuche ( $Psapsucher, $Pid )) {
				while ( $saprow = $stoff->sapres->fetch_assoc () ) {
					$zeifarb = zeilenfarbe ( $z ++ );
					echo "<div class='zeile $zeifarb'>";
					echo "<div class='ffeld200'>", $saprow ['matnr'], "</div>";
					echo "<div class='ffeld1000'>", substr ( $saprow ['bez'], 0, 60 ), "</div>";
					
					if ($saprow ['gebinde'] != NULL) {
						echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
						echo "<input type='hidden' name='Pid' value='$Pid'></input>";
						echo "<input type='hidden' name='Pstoffid'  value='$saprow[stoffid]'></input>";
						echo "<input type='hidden' name='Plfdnr'    value='$saprow[lfdnr]'></input>";
						echo "<input type='hidden' name='Psapmatnr' value='$Psapmatnr'></input>"; // Suchbegriff
						echo "<input type='hidden' name='Psname'    value='$Psname'></input>"; // Suchbegriff
						echo "<input type='hidden' name='PMenue1'    value='$PMenue1'></input>"; // Schalter für Suchfunktion
						$text = KTstoffzuordnen;
						echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
					} else {
						echo "<div class='dform'><form method='POST' action='A_M_gefahr60.php' target='_blank'></div>";
						echo "<input type='hidden' name='Pid' value='$saprow[stoffid]'></input>"; // Mit der Stofid in die richtige Maske springen
						$text = 'Gebinde fehlt';
						echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
					}
					echo "</div>";
				}
			}
		}
	}
	
	echo "<hr>";
	
	/*
	 * $zeifarb = zeilenfarbe ( $z ++ ); echo "<div class='zeile $zeifarb'>"; $formular = 'suchesap'; if ($mRecht > KBerLesen) { echo "<div class='dform'><form method='POST' name='$formular' action='$_SERVER[PHP_SELF]' target=''></div>"; echo "<input type='hidden' name='Pid' value='$Pid'></input>"; } echo "<input type='hidden' name='Pid' value='$Pid'></input>"; if ($stoff->allesapmatnr ()) { echo "<div class='ffeld500'>"; echo "<select name='Pstoff' size = 1>"; while ( $rowsap = $stoff->stoffsuche->fetch_assoc () ) { $text = $rowsap ['sapmatnr'] . " - " . $rowsap ['sapbez']; $wert = $rowsap ['id'] . '##' . $rowsap ['lfdnr']; echo "<option value='$wert'>", substr ( $text, 0, 80 ), "</option>"; } echo "</select></div>"; } echo "<div class='$ftrenner'>&nbsp;</div>"; if ($mRecht > KBerLesen) { $text = KTstoffzuordnen; echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>"; } echo "</div><hr>"; // Ende der Zeile
	 */
	$z = 0;
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='ffeld100'>&nbsp;Nr.:</div>";
	// Sortierung auf die SAP-Materialnr setzen (d.matnr)
	echo "<div class='dform'><form method='POST' name=''sortierung' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pid' value='$Pid'></input>";
	$text = 'SAP-Material-Nr.';
	echo "<div class='ffeld200'><input type='submit' name='senden' value='$text'></input></form></div>";
	###
	#echo "<div class='ffeld200'>&nbsp;SAP-Material-Nr.:</div>";
	echo "<div class='dform'><form method='POST' name=''sortierung' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pid' value='$Pid'></input>";
	$text = 'Stoff:';
	echo "<div class='ffeld500'><input type='submit' name='senden' value='$text'></input></form></div>";
	
	#echo "<div class='ffeld500'>&nbsp;Stoff:</div>";
	
	echo "<div class='ffeld100'>&nbsp;WGK:</div>";
	echo "<div class='ffeld150'>&nbsp;Gebinde:</div>";
	echo "<div class='ffeld100'>&nbsp;Menge:</div>";
	echo "<div class='ffeld100'>&nbsp;Einheit:</div>";
	echo "<div class='$ftrenner'>&nbsp;</div>";
	echo "<div class='ffeld150'>&nbsp;Lagermenge:</div>";
	echo "</div>";
	
	$i = 1;
	while ( $row = $anl->rstoffsuche->fetch_assoc () ) {
		$zeifarb = zeilenfarbe ( $z ++ );
		echo "<div class='zeile $zeifarb'>";
		$formular = 'gebinde' . $i;
		
		if ($mRecht > KBerLesen) {
			echo "<div class='dform'><form method='POST' name='$formular' action='$_SERVER[PHP_SELF]' target=''></div>";
			echo "<input type='hidden' name='Pid' value='$Pid'></input>";
			echo "<input type='hidden' name='Ppos' value='$row[pos]'></input>";
			echo "<input type='hidden' name='Pzeit' value='$row[zeit]'></input>";
			echo "<input type='hidden' name='Pstoff' value='$row[stoff]'></input>";
		}
		echo "<div class='ffeld100'><input type='text' disabled name='Ppos' value='$row[pos]' size=3 ></input></div>";
		echo "<div class='ffeld200'><input type='text' name='' disabled value='$row[matnr]'></input></div>";
		echo "<div class='ffeld500'><input type='text' name='' disabled value='$row[sapbez]' size=70></input></div>";
		echo "<div class='ffeld100'><input type='text' name='' disabled value='$row[wgk]' size=3></input></div>";
		echo "<div class='ffeld150'><input type='text' name='' disabled value='$row[gebindename]'></input></div>";
		echo "<div class='ffeld100'><input type='text' name='' disabled value='$row[gebindemenge]'></input></div>";
		echo "<div class='ffeld100'><input type='text' name='' disabled value='$row[gebindeeinheit]'></input></div>";
		echo "<input type='hidden' name='Psapmatnr' value='$Psapmatnr'></input>"; // Suchbegriff
		echo "<input type='hidden' name='Psname'    value='$Psname'></input>"; // Suchbegriff
		echo "<input type='hidden' name='PMenue1'    value='$PMenue1'></input>"; // Schalter für Suchfunktion
		echo "<div class='ffeld100'>&nbsp;</div>";
		$stoff2 = $row ['sapbez'];
		$stoffwgk = $row ['wgk'];
		
		echo "<div class='ffeld100'><input type='text' name='Plmenge' value='$row[menge]' size=10 maxlength=10></input></div>";
		$text = KTaendern;
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
		
		$stoffwgk = $row ['wgk'];
		// cho "<div class='ffeld100'>&nbsp;<input type='text' value='$stoffwgk' size=5 disabled></input></div>";
		if ($mRecht > KBerLesen) {
			// $text = KTaendern;
			// echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
		}
		if ($mRecht >= KBerAendern) {
			$text = "Wollen Sie den Stoff: \\n" . $stoff2 . " \\n" . "\\nwirklich entfernen?";
			// text = '';
			$abfrage = "onSubmit='return okabfrage(\"$text\")'";
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' $abfrage target=''></div>";
			echo "<input type='hidden' name='Pid' value='$row[anlage]'></input>";
			echo "<input type='hidden' name='Ppos' value='$row[pos]'></input>";
			echo "<input type='hidden' name='Pstoff' value='$row[stoff]'></input>";
			echo "<input type='hidden' name='Pzeit' value='$row[zeit]'></input>";
			echo "<input type='hidden' name='Psapmatnr' value='$Psapmatnr'></input>"; // Suchbegriff
			echo "<input type='hidden' name='Psname'    value='$Psname'></input>"; // Suchbegriff
			echo "<input type='hidden' name='PMenue1'    value='$PMenue1'></input>"; // Schalter für Suchfunktion
			$text = KTloeschen;
			echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
		}
		if ($mRecht >= KBerAendern) {
			echo "<div class='dform'><form method='POST' action='A_M_gefahr10.php' target='_blank'></div>";
			echo "<input type='hidden' name='Pid' value='$row[stoff]'></input>";
			$text = 'zum Stammsatz';
			echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
		}
		$i ++;
		echo "</div>";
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
