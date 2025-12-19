<?php
header ( 'content-type: text/html; charset=utf-8' );
/* Abschnitt 1: Bezeichnung des Stoffes */
session_start ();
$_SESSION ['aktiv'] = 0;
$PUser = $_SESSION ['MUser'];
$aktiv = 0;

if (isset ( $_POST ['Pid'] )) {
	$Pid = $_POST ['Pid'];
}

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
	if (($_POST ['senden'] == KTstoffkopieren)) {
		// Diesen Gefahrstoff kopieren
		$Pkopievon = $_POST ['Pid'];
		if ($stoff->kopierestoff ( $Pkopievon, $PUser )) {
			$Pid = $stoff->letztenr;
		} else {
			ECHO "FEHLER ....";
		}
	}
	if (($_POST ['senden'] == KTneu)) {
		// neuen Datensatz erzeugen
		if ($stoff->neuerSatz ()) {
			$Pid = $stoff->letztenr;
		}
	}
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

#echo "<div class='ffeld400'><a class='BAFehler' href='dokumentation/Kurzanleitung Datenbank.pdf'>Hilfe</a></div>";

echo "</div>"; // Ende der Zeile
echo "</div>"; // Ende der MenüBox
echo "<br><br><br><br>";
// ################ MENÜBOX ###############################
require_once ('java.php');

$tabelle = 'stoffdaten';
$Ptext = '';
$Pbem = '';
$Abteilungen = 0;
$dis = 'disabled';
$warnung = 0;

if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$mRecht = 0;
$mRecht = substr ( $user->BGefahrstoffe, 2, 1 );

$AnzahlAbteilungen = 0;
$sql = "Select count(*) as 'Anzahl' from tab_abteilungen where 1";
$res = $abt->db->senden ( $sql );
$row1 = $res->fetch_assoc ();
$AnzahlAbteilungen = $row1 ['Anzahl'];
function ueberschrift($text) {
	echo "<br>";
	echo "<div class='zeile hellgruen'>";
	echo "<div class='ffeld600 fett'>" . $text . "</div>";
}

// Pidneu = ''; // Variable für Wechsel des Stoffes (z.B Neuanlage oder Kopieren);
if (isset ( $_POST ['senden'] )) {
	if ($_POST ['senden'] == 'Fenster schließen') {
	} else {
		if (isset ( $_POST ['Pabteilungen'] )) {
			$Abteilungen = $_POST ['Pabteilungen'];
		}
		if (isset ( $_POST ['senden'] ) and ($_POST ['senden'] == 'Abteilungen speichern')) {
			$zeit = date ( 'Y-m-d H:i:s' );
			for($i = 1; $i <= $AnzahlAbteilungen; $i ++) {
				$P = 'P' . $i;
				$L = 'L' . $i;
				if (isset ( $_POST [$P] )) {
					$sql = "Replace into stoffdatenabteilungen values ('$Pid', '$_POST[$P]', '$PUser', '$zeit')";
					#echo $sql;
					$res = $abt->db->repl ( $sql );
					#$stoff->aendernbenutzer($Pid, $PUser);
				} else {
					if (isset ( $_POST [$L] )) {
						$sql = "Delete from stoffdatenabteilungen where gefstoff  = '$Pid' and abt = $_POST[$L]";
						$res = $abt->db->repl ( $sql );
						#$stoff->aendernbenutzer($Pid, $PUser);
					}
				}
			}
		}
		if (($_POST ['senden'] == KTspeichern)) {
			$Pname = $_POST ['Pname'];
			$Pvsdb = $_POST ['Pvsdb'];
			$Pdsdb = $_POST ['Pdsdb'];
			$Pvbetr = $_POST ['Pvbetr'];
			$Pfeststoff = $_POST ['Pfeststoff'];
			$Pwgk = $_POST ['Pwgk'];
			$Punnr = $_POST ['Punnr'];
			$Pabem = $_POST['Pabem'];
			#$Pmatnr = $_POST ['Pmatnr'];
			#$Psapbez = $_POST ['Psapbez'];
			$Plagerkl = $_POST ['Plagerkl'];
			$Pliefnr = $_POST ['Pliefnr'];
			$Pnotruf = $_POST ['Pnotruf'];
			$Pdichte = $_POST['Pdichte'];
			$Pzeit = $_POST ['Pzeit'];
			// cho "OK";
			if ($stoff->aendern10 ( $Pid, $Pname, $Pvsdb, $Pdsdb, $Pvbetr, $Pliefnr, $Pnotruf, $Plagerkl, $Pwgk, $Punnr, $Pfeststoff, $Pdichte, $Pabem, 
					                  $PUser, $Pzeit )) {
				$Ptext = "Datensatz erfolgreich geändert";
			}
		}
		if (($_POST ['senden'] == KTstoffinaktiv)) {
			$Pzeit = $_POST ['Pzeit'];
			if ($stoff->aendern11 ( $Pid, 0, $PUser, $Pzeit )) {
				$Ptext = "Datensatz erfolgreich geändert";
			}
		}
		if (($_POST ['senden'] == KTstoffaktiv)) {
			$Pzeit = $_POST ['Pzeit'];
			// cho "OK";
			if ($stoff->aendern11 ( $Pid, 1, $PUser, $Pzeit )) {
				$Ptext = "Datensatz erfolgreich aktiviert";
			}
		}
		// Sicherheitsdatenblatt hochladen
		if (($_POST ['senden'] == 'Datei absenden')) {
			$datei = $_FILES ['Datei'] ['name'];
			$uploaddir = 'sdb/';
			if (copy ( $_FILES ['Datei'] ['tmp_name'], $uploaddir . $_FILES ['Datei'] ['name'] )) {
				if ($stoff->sdbdoku ( $Pid, $datei, $PUser )) {
					$warnung = 0;
					$Ptext = 'Datei erfolgreich geladen';
				}
			} else {
				$warnung = 1;
				$Ptext = "Datei-Upload fehlgeschlagen!";
			}
		}
		if (($_POST ['senden'] == KTsdbneu)) {
			if ($stoff->neuesdbkomponente ( $Pid, $PUser )) {
			}
		}
		if (($_POST ['senden'] == KTsdbaendern)) {
			$Psdblfdnr = $_POST ['Psdblfdnr'];
			$Psdbbem = $_POST ['Psdbbem'];
			$Psdbanteil = $_POST ['Psdbanteil'];
			$Psdbname = $_POST ['Psdbname'];
			$Psdbzeit = $_POST ['Psdbzeit'];
			if ($stoff->sdbaendern ( $Pid, $Psdblfdnr, $Psdbname, $Psdbanteil, $Psdbbem, $PUser, $Psdbzeit )) {
				$Ptext = "Datensatz erfolgreich geändert";
			}
		}
		if (($_POST ['senden'] == KTsidablattloeschen)) {
			$Ppos = $_POST ['Ppos'];
			if ($stoff->sidablattloeschen ( $Pid, $Ppos, $PUser )) {
				// datei = 'sdb/610(1).pdf';
				// nlink ($datei);
				$Ptext = "Sicherheitsdatenblatt wurde entfernt";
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
	
	$Anzahl = $stoff->sdbdokuzaehlen ( $Pid );
	$standsdb = $row ['dsdb'];
	if ($mRecht >= KBerLesen) {
		if ($Anzahl == 1) {
			echo "<br>";
			echo "<div class='zeile hellgruen'>";
			echo "<div class='ffeld600 fett'>";
			$link = 'sdb/' . $stoff->sdbname;
			echo "<div class='sdblatt'><a href='$link' target='_self'>Sicherheitsdatenblatt vom: ", $standsdb, " anzeigen</a></div></div>";
			// cho "<object width='400' height='1200' type='application/pdf' data='uploads/test.pdf' </object>";
			// Hier das Löschen des SDB ermöglichen
			if ($mRecht > KBerLesen) {
				echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
				echo "<input type='hidden' name='Pid'  value='$Pid'></input>";
				echo "<input type='hidden' name='Ppos' value='$stoff->sdbpos'></input>";
				$text = KTsidablattloeschen;
				echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></div>";
				echo "</form>";
			}
			echo "</div>";
		} else {
			if (($mRecht > KBerLesen) and ($row ['aktiv'] == 1)) {
				ueberschrift ( 'Sicherheitsdatenblatt hochladen ' );
				$name = $_SERVER ['PHP_SELF'];
				echo "<form enctype='multipart/form-data' action='$name' method='post'>";
				echo "<div class='ffeld200'>Datei auswählen:</div>";
				echo "<input type='hidden' name='Pid' value='$Pid'></input>";
				echo "<div class='ffeld300'><input name='Datei' type='file' size='70'></div>&nbsp;";
				echo "<div class='ffeld100'><input type='submit' name='senden'  value='Datei absenden'></div>";
				echo "</form>";
				echo "</div>";
			}
		}
	}
	
	ueberschrift ( 'Abschnitt 1: Stammdaten' );
	
	// Gefahrstoff inaktiv setzen
	if (($mRecht > KBerLesen) and ($row ['aktiv'] == 1)) {
		$text = "Wollen Sie den Stoff: \\n" . $row ['name'] . "\\n wirklich inaktiv setzen?\\n\\nEs ist anschließend keine Bearbeitung mehr möglich!";
		$abfrage = "onSubmit='return okabfrage(\"$text\")'";
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target='' $abfrage></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='hidden' name='Pzeit' value='$row[zeit]'></input>";
		$dis = '';
		$text = KTstoffinaktiv;
		$bgfarbe = 'background-color: #33cc00';
		$stil = ""; // tyle='$bgfarbe'";
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text' $stil></input></form></div>";
		echo "<div class='ffeld100'>&nbsp;</div>";
	}
	// Gefahrstoff aktiv setzen (noch besprocehn ob das gemacht werden soll)
	if (($mRecht >= KBerLoeschen) and ($row ['aktiv'] == 0)) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='hidden' name='Pzeit' value='$row[zeit]'></input>";
		$dis = '';
		$text = KTstoffaktiv;
		$bgfarbe = 'background-color: #33cc00';
		$stil = ""; // tyle='$bgfarbe'";
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text' $stil></input></form></div>";
		echo "<div class='ffeld100'>&nbsp;</div>";
	}
	if (($mRecht > KBerLesen) and ($row ['aktiv'] == 1)) {
		// aktive Datensätze können kopiert werden
		$text = "Wollen Sie wirklich eine Kopie \\nvon: " . $row ['name'] . " erstellen?";
		$abfrage = "onSubmit='return okabfrage(\"$text\")'";
		echo "<div class='dform'><form method='POST' action='A_M_gefahr10.php' target='_blank' $abfrage></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		// _SESSION['Pid'] = $Pid;
		$dis = '';
		$text = KTstoffkopieren;
		$bgfarbe = 'background-color: #33cc00';
		$stil = ""; // tyle='$bgfarbe'";
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text' $stil></input></form></div>";
		echo "<div class='ffeld100'>&nbsp;</div>";
	}
	if ($row ['aktiv'] == 0) {
		// Artikel ist inaktiv Datum und Benutzer anzeigen
		echo "<div id='inaktivbox'>";
		echo "<div class='zeile'><div class='ffeld500'>Inaktiv gesetzt:</div></div>";
		echo "<div class='zeile'><div class='ffeld500'>am: ", $row ['dinaktiv'], "</div></div>";
		echo "<div class='zeile'><div class='ffeld500'>durch Benutzer: ", $row ['benutzerinaktiv'], "</div></div>";
		// cho "<div class='zeile'>&nbsp;TEST</div>";
		echo "</div>";
	}
	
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
	/*
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Stoff-Name gem. SAP.:</div>";
	echo "<div class='ffeld400'><input type='text'  $dis name='Psapbez' value='$row[sapbez]' size=70></input></div>";
	echo "<div class='ffeld100'>&nbsp;</div>";
	echo "<div class='ffeld250'>&nbsp;SAP-Material-Nr.:</div>";
	echo "<div class='ffeld200'><input type='text'  $dis name='Pmatnr' value='$row[matnr]' size=30></input></div>";
	echo "</div>";
	*/
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Stoff-Name gem. SdB.:</div>";
	echo "<div class='ffeld400'><input type='text'  $dis name='Pname' value='$row[name]' size=60></input></div>";
	echo "<div class='ffeld100'>&nbsp;</div>";
	echo "<div class='ffeld250'>&nbsp;Verwendung im SDB:</div>";
	echo "<div class='ffeld400'><input type='text' $dis name='Pvsdb' value='$row[vsdb]' size=70 maxlength=70></input></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	$farbe = '';
	if ($row ['dsdb'] == '') {
		$farbe = 'rot';
	}
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende $farbe'>&nbsp;Stand SDB:</div>";
	echo "<div class='ffeld400'><input type='text' $dis name='Pdsdb' value='$row[dsdb]' size=10 maxlength=70></input></div>";
	echo "<div class='ffeld100'>&nbsp;</div>";
	echo "<div class='ffeld250'>&nbsp;Verwendung im Betrieb:</div>";
	echo "<div class='ffeld400'><input type='text' $dis name='Pvbetr' value='$row[vbetr]' size=70 maxlength=70></input></div>";
	echo "</div>";
	
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Feststoff / Flüssigkeit:</div>";
	echo "<div class='ffeld400'>";
	echo "<select name='Pfeststoff' size = 1>";
	foreach ( $Ffeststoff as $ffest => $festindex ) {
		if ($row ['feststoff'] == $ffest) {
			echo "<option selected value='$ffest'>", $festindex, "</option>";
		} else {
		echo "<option value='$ffest'>", $festindex, "</option>";
		}
		}
		echo "</select></div>";
	echo "<div class='ffeld100'>&nbsp;</div>";
	echo "<div class='ffeld250'>";
	$helptext = 'Die Dicht wird in g/cm3 erfasst und kann dem SDB unter Kapitel 9 entnommen werden.';
	echo "<a class='hilfeanzeige' href='#'>Dichte:<span class='help'>", $helptext, "</span></a></div>";
   echo "<div class='ffeld200'><input type='text' name='Pdichte' value='$row[dichte]' size='10' maxlength='10'></input></div>";
	#echo "<div class='ffeld400'><input type='text' $dis name='Pdba' value='$row[dba]' size=10 maxlength=70></input></div>";
	echo "<div class='ffeld400'>&nbsp;</div>";
	
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	$farbe = '';
	if ($row ['lagerklasse'] == '') {
		$farbe = 'rot';
	}
	echo "<div class='zeile $zeifarb'>";
	#echo "<div class='$flegende $farbe'>&nbsp;Lagerklasse:</div>";
	echo "<div class='$flegende $farbe'>";
	$helptext = "Lagerklasse des Stoffs. Steht in Kapitel 7 oder 15 des SDB. Wenn die LGK nicht im SDB angegeben ist, so kann sie nach dem Fließschema in der TRGS 510 ermittelt werden.";
	echo "<a class='hilfeanzeige' href='#'>Lagerklasse:<span class='help'>", $helptext, "</span></a></div>";
	echo "<div class='ffeld400'><input type='text' $dis name='Plagerkl' value='$row[lagerklasse]' size=10 maxlength=70></input></div>";
	echo "<div class='ffeld100'>&nbsp;</div>";
	$farbe = '';
	if ($row ['unnr'] == '') {
		$farbe = 'rot';
	}
	#echo "<div class='ffeld250 $farbe'>&nbsp;UN-Nummer:</div>";
	echo "<div class='ffeld250 $farbe'>";
	$helptext = "zugeordnete Nummer nach Gefahrgutrecht. Steht in Kapitel 14 des SDB.";
	echo "<a class='hilfeanzeige' href='#'>UN-Nummer:<span class='help'>", $helptext, "</span></a></div>";
	echo "<div class='ffeld200'><input type='text'  name='Punnr' value='$row[unnr]' size=70></input></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	$farbe = '';
	if (!in_array($row['wgk'], $Fwgksuchen)) {
		$farbe = 'rot';
	}
	#echo "<div class='$flegende $farbe'>&nbsp;Wassergefährdungsklasse (WGK):</div>";
	echo "<div class='$flegende $farbe'>";
	$helptext = "Wassergefährdungsklasse des Stoffs. Steht im SDB unter Kapitel 15.";
	echo "<a class='hilfeanzeige' href='#'>Wassergefährdungsklasse (WGK):<span class='help'>", $helptext, "</span></a></div>";
	echo "<div class='ffeld400'>";
	echo "<select name='Pwgk' size = 1>";
	foreach ( $Fwgk as $fwgk => $wgkindex ) {
		if ($row ['wgk'] == $fwgk) {
			echo "<option selected value='$fwgk'>", $wgkindex, "</option>";
		} else {
			echo "<option value='$fwgk'>", $wgkindex, "</option>";
		}
	}
	echo "</select></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	$farbe = '';
	if ($row['liefnr'] == 0) {
		$farbe = 'rot';
	}
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende $farbe'>&nbsp;Lieferant:</div>";
	// in Zukunft wird nur noch hier der Lieferant aus der Tabelle ausgewählt
	echo "<div class='ffeld600'>";
	echo "<select name='Pliefnr' size=1 $dis >";
	echo "<option value='0'>kein Lieferant ausgewählt</option>";
	while ( $rowlief = $lief->lfsuche->fetch_assoc () ) {
		$lieferantenname = $rowlief ['name'] . " - " . $rowlief ['land'] . " - " . $rowlief ['ort'];
		if ($row ['liefnr'] == $rowlief ['nr']) {
			echo "<option value='$rowlief[nr]' selected>", $lieferantenname, "</option>";
		} else {
			echo "<option value='$rowlief[nr]'>", $lieferantenname, "</option>";
		}
	}
	echo "</select></div>";
	
	echo "<div class='ffeld400'><input type='text' $dis name='Plief' value='$row[lieferant]' disabled size=70 maxlength=70></input></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	$farbe = '';
	if ($row ['notruf'] == '') {
		$farbe = 'rot';
	}
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende $farbe'>&nbsp;Notrufnummer:</div>";
	echo "<div class='ffeld600'><input type='text' $dis name='Pnotruf' value='$row[notruf]' size=70 maxlength=70></input></div>";
	echo "</div>";
	
	$flegende = 'ffeld300 fett';
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Allg. Bemerkung:</div>";
	$Pbemerkungen = $row ['abem'];
	echo "<div class='ffeld500'><textarea cols='130' rows='6' name='Pabem'>", $Pbemerkungen, "</textarea>";
			echo "</div>";
			if ($mRecht >= KBerLesen) {
			echo "</form>";
			}
	
	echo "</form>";
	echo "<br><br><br><br><br><br><br>";
	// ############ Ende normaler Datenteil #####################
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	$farbe = '';
	$stoff->BAdruckenOK($Pid);
	if ($stoff->abteilung <> 1) {
		$farbe = 'rot';
	}
	echo "<div class='$flegende $farbe'>&nbsp;Abteilungen:</div>";
	$sql = "SELECT g.gefstoff, a.abt
				from stoffdatenabteilungen as g
				left join tab_abteilungen as a on g.abt = a.nr
				where g.gefstoff = '$Pid'
				order by a.abt";
	// cho $sql;
	$abttext = '';
	$r1 = $abt->db->senden ( $sql );
	echo "<div class='ffeld100'>";
	echo "<select name='' size = 1>";
	while ( $rowabt = $r1->fetch_assoc () ) {
		echo "<option value='$rowabt[abt]'>", $rowabt ['abt'], "</option>";
	}
	echo "</select></div>";
	
	/*
	 * $sql = "SELECT g.gefstoff, g.abt, a.abt from stoffdatenabteilungen as g left join abteilungen as a on g.abt = a.nr where gefstoff = '$Pid' order by a.abt"; #echo $sql; $abttext = ''; $r1 = $abt->db->senden ( $sql ); while ($rowabt = $r1->fetch_assoc()) { $abttext = $abttext . $rowabt['abt'] . " // "; } if ($abttext != " // ") { echo "<div class='ffeld300'>", $abttext, "</div>"; }
	 */
	if ($mRecht > KBerLesen) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]'  target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='hidden' name='Pabteilungen' value='1'></input>";
		$text = 'anzeigen';
		if ($mRecht > KBerLesen) {
			$text = 'erfassen';
		}
		echo "<div class='ffeld400'><input type='submit' name='senden' value='$text' size=70></input></div>";
		echo "</form>";
	}
	echo "</div>";
	
	echo "<br><hr>";
	echo "<div class='zeile hellgrau'>";
	echo "<div class='$flegende'>&nbsp;letzte Bearbeitung am: </div>";
	echo "<div class='ffeld200'><input type='text' disabled name='' value='$row[lbearb]' ></input></div>";
	echo "<div class='ffeld100'>&nbsp;durch:</div>";
	echo "<div class='ffeld100'><input type='text' disabled name='' value='$row[benutzer]'></input></div>";
	echo "</div><br><br>";
	
	if ($Abteilungen == 1) {
		// die Abteilungen festlegen in denen der Gefahrstoff verwendet wird
		
		$sql = "Select a.nr, a.abt, 
		               a.bezeichnung as 'bez',
		               a.abtleiter as 'abtleiter', 
		               if(h.abt is NULL,'','X') as 'h'
		from tab_abteilungen as a
		left join stoffdatenabteilungen as h on a.nr = h.abt and h.gefstoff = '$Pid'
		where 1
		order by a.abt asc";
		$res = $abt->db->senden ( $sql );
		echo "<div id='abtbox'>";
		echo "<div class='zeile'>";
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]'  target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='hidden' name='Pabteilungen' value='1'></input>";
		echo "<div class='ffeld200'>Abteilungen erfassen:</div>";
		echo "<div class='ffeld200'><input type='submit' name='senden'  value='Fenster schließen'> </input></div>";
		if ($mRecht > KBerLesen) {
			echo "<div class='ffeld200'><input type='submit' name='senden'  value='Abteilungen speichern'> </input></div>";
		}
		echo "</div>";
		$z = 0;
		$i = 0;
		$y = 1;
		$farbe = '';
		$kstil = "style='width:10px; height: 20px; margin-left: 0px; font-size:8pt; text-orientation: sideways-right; $farbe'";
		while ( $rowh = $res->fetch_assoc () ) {
			if ($i == 0) {
				$zeifarb = zeilenfarbe ( $z ++ );
				echo "<div class='abtzeile $zeifarb'>";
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
			echo "<a class='feldanzeige' href='#'>", $rowh ['abt'], "<span class='help'>", $rowh ['bez'] . ' ==> ' . $rowh ['abtleiter'], "</span></a></div>";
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
	/*
	 * // Stoffkomponenten if ($stoff->suchebestandteile ( $Pid )) { $zeifarb = zeilenfarbe ( $z ++ ); echo "<div class='zeile $zeifarb'>"; echo "<div class='$flegende'>&nbsp;Stoffdateneingabe: </div>"; if ($mRecht >= KBerLesen) { $text = "Wollen wirklich eine neue Komponente anlegen?"; $abfrage = "onSubmit='return okabfrage(\"$text\")'"; echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target='' $abfrage></div>"; echo "<input type='hidden' name='Pid' value='$Pid'></input>"; $text = KTskneu; $bgfarbe = 'background-color: #33cc00'; $stil = "style='$bgfarbe'"; echo "<div class='ffeld100'><input type='submit' name='senden' value='$text' $stil></input></form></div>"; } echo "</div>"; echo "<div class='zeile $zeifarb'>"; echo "<div class='ffeld50'>&nbsp;</div>"; echo "<div class='ffeld50'>Nr:</div>"; echo "<div class='ffeld200'>Stoffkomponente:</div>"; echo "<div class='ffeld200'>WgK:</div>"; echo "<div class='ffeld100'>Gew. %</div>"; echo "<div class='ffeld100'>Zustand:</div>"; echo "<div class='ffeld150'>Einstufung:</div>"; echo "<div class='ffeld150'>Krebs erzeugend</div>"; echo "</div>"; while ( $rows = $stoff->sbres->fetch_assoc () ) { echo "<div class='zeile $zeifarb'>"; if ($mRecht >= KBerLesen) { echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>"; echo "<input type='hidden' name='Pid' value='$Pid'></input>"; echo "<input type='hidden' name='Pskid' value='$rows[id]'></input>"; echo "<input type='hidden' name='Psksidid' value='$rows[sid]'></input>"; echo "<input type='hidden' name='Psklfdnr' value='$rows[lfdnr]'></input>"; echo "<input type='hidden' name='Pskkanz' value='$rows[kanz]'></input>"; echo "<input type='hidden' name='Pskstatus' value='$rows[status]'></input>"; echo "<input type='hidden' name='Pskzeit' value='$rows[zeit]'></input>"; } echo "<div class='ffeld50'>&nbsp; </div>"; echo "<div class='ffeld50'><input type='text' disabled name='' value='$rows[lfdnr]' size=2></input></div>"; echo "<div class='ffeld200'><input type='text' name='Pskbez' value='$rows[bez]'></input></div>"; echo "<div class='ffeld200'>"; echo "<select name='Pskwgk' size = 1>"; foreach ( $Fwgk as $indx => $wert ) { if ($indx == $rows ['wgk']) { echo "<option value='$indx' selected>", $wert, "</option>"; } else { echo "<option value='$indx'>", $wert, "</option>"; } } echo "</select></div>"; echo "<div class='ffeld100'><input type='text' name='Pskkonz' value='$rows[konz]' size=2></input></div>"; echo "<div class='ffeld100'>"; echo "<select name='Pskaggzs' size = 1>"; foreach ( $Faggzs as $wert ) { if ($wert == $rows ['aggzs']) { echo "<option value='$wert' selected>", $wert, "</option>"; } else { echo "<option value='$wert'>", $wert, "</option>"; } } echo "</select></div>"; echo "<div class='ffeld150'><input type='text' name='Pskeinst' value='$rows[einstufung]'></input></div>"; $check = ''; if ($rows ['kanz'] == 1) { // kanzerogen $check = 'checked'; } echo "<div class='ffeld50'><input type='checkbox' $check name='Pskkanz' value='1'></input></div>"; if ($mRecht >= KBerLesen) { $text = KTskaendern; $bgfarbe = 'background-color: #33cc00'; $stil = "style='$bgfarbe'"; echo "<div class='ffeld200'><input type='submit' name='senden' value='$text' $stil></input></form></div>"; if ($mRecht >= KBerAendern) { $text = "Wollen Sie diese Komponente\\n" . $rows ['bez'] . "\\nwirklich löschen?"; $abfrage = "onSubmit='return okabfrage(\"$text\")'"; echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target='' $abfrage></div>"; echo "<input type='hidden' name='Pid' value='$Pid'></input>"; echo "<input type='hidden' name='Pskid' value='$rows[id]'></input>"; echo "<input type='hidden' name='Pskzeit' value='$rows[zeit]'></input>"; $text = KTskloeschen; $bgfarbe = 'background-color: #33cc00'; $stil = "style='$bgfarbe'"; echo "<div class='ffeld200'><input type='submit' name='senden' value='$text' $stil></input></form></div>"; } } echo "</div>"; } }
	 */
	/*
	 *
	 * //
	 * Stoffkomponenten
	 * lt.
	 * Sicherheitsdatenblatt
	 * if
	 * ($stoff->suchekomponenten
	 * (
	 * $Pid
	 * ))
	 * {
	 * echo
	 * "<br><hr><div
	 * class='zeile
	 * $zeifarb'>";
	 * echo
	 * "<div
	 * class='ffeld400'>&nbsp;Stoffkomponenten
	 * lt.
	 * Sicherheitsdatenblatt:
	 * </div>";
	 * if
	 * ($mRecht
	 * >=
	 * KBerLesen)
	 * {
	 * $text
	 * =
	 * "Wollen
	 * wirklich
	 * eine
	 * neue
	 * Komponente
	 * anlegen?";
	 * $abfrage
	 * =
	 * "onSubmit='return
	 * okabfrage(\"$text\")'";
	 * echo
	 * "<div
	 * class='dform'><form
	 * method='POST'
	 * action='$_SERVER[PHP_SELF]'
	 * target=''
	 * $abfrage></div>";
	 * echo
	 * "<input
	 * type='hidden'
	 * name='Pid'
	 * value='$Pid'></input>";
	 * $text
	 * =
	 * KTsdbneu;
	 * $bgfarbe
	 * =
	 * 'background-color:
	 * #33cc00';
	 * $stil
	 * =
	 * "style='$bgfarbe'";
	 * echo
	 * "<div
	 * class='ffeld100'><input
	 * type='submit'
	 * name='senden'
	 * value='$text'
	 * $stil></input></form></div>";
	 * }
	 * echo
	 * "</div>";
	 * echo
	 * "<div
	 * class='zeile
	 * $zeifarb'>";
	 * echo
	 * "<div
	 * class='ffeld50'>&nbsp;</div>";
	 * echo
	 * "<div
	 * class='ffeld50'>Nr:</div>";
	 * echo
	 * "<div
	 * class='ffeld300'>Komponente:</div>";
	 * echo
	 * "<div
	 * class='ffeld100'>Anteil:</div>";
	 * echo
	 * "<div
	 * class='ffeld300'>CAS-Nr:</div>";
	 * echo
	 * "</div>";
	 * while
	 * (
	 * $rows
	 * =
	 * $stoff->sdbres->fetch_assoc
	 * ()
	 * )
	 * {
	 * echo
	 * "<div
	 * class='zeile
	 * $zeifarb'>";
	 * if
	 * ($mRecht
	 * >=
	 * KBerLesen)
	 * {
	 * echo
	 * "<div
	 * class='dform'><form
	 * method='POST'
	 * action='$_SERVER[PHP_SELF]'
	 * target=''></div>";
	 * echo
	 * "<input
	 * type='hidden'
	 * name='Pid'
	 * value='$Pid'></input>";
	 * echo
	 * "<input
	 * type='hidden'
	 * name='Psdblfdnr'
	 * value='$rows[lfdnr]'></input>";
	 * echo
	 * "<input
	 * type='hidden'
	 * name='Psdbzeit'
	 * value='$rows[zeit]'></input>";
	 * }
	 * echo
	 * "<div
	 * class='ffeld50'>&nbsp;
	 * </div>";
	 * echo
	 * "<div
	 * class='ffeld50'><input
	 * type='text'
	 * disabled
	 * name='Psdblfdnr'
	 * value='$rows[lfdnr]'
	 * size=2></input></div>";
	 * echo
	 * "<div
	 * class='ffeld300'><input
	 * type='text'
	 * name='Psdbname'
	 * value='$rows[name]'
	 * size=40></input></div>";
	 * echo
	 * "<div
	 * class='ffeld100'><input
	 * type='text'
	 * name='Psdbanteil'
	 * value='$rows[anteil]'
	 * size=10></input></div>";
	 * echo
	 * "<div
	 * class='ffeld300'><input
	 * type='text'
	 * name='Psdbbem'
	 * value='$rows[bem]'
	 * size=30></input></div>";
	 * if
	 * ($mRecht
	 * >=
	 * KBerLesen)
	 * {
	 * $text
	 * =
	 * KTsdbaendern;
	 * $bgfarbe
	 * =
	 * 'background-color:
	 * #33cc00';
	 * $stil
	 * =
	 * "style='$bgfarbe'";
	 * echo
	 * "<div
	 * class='ffeld100'><input
	 * type='submit'
	 * name='senden'
	 * value='$text'
	 * $stil></input></form></div>";
	 * if
	 * ($mRecht
	 * >=
	 * KBerAendern)
	 * {
	 * $text
	 * =
	 * "Wollen
	 * Sie
	 * diese
	 * Komponente\\n"
	 * .
	 * $rows
	 * ['name']
	 * .
	 * "\\nwirklich
	 * löschen?";
	 * $abfrage
	 * =
	 * "onSubmit='return
	 * okabfrage(\"$text\")'";
	 * echo
	 * "<div
	 * class='dform'><form
	 * method='POST'
	 * action='$_SERVER[PHP_SELF]'
	 * target=''
	 * $abfrage></div>";
	 * echo
	 * "<input
	 * type='hidden'
	 * name='Pid'
	 * value='$Pid'></input>";
	 * echo
	 * "<input
	 * type='hidden'
	 * name='Psdblfdnr'
	 * value='$rows[lfdnr]'></input>";
	 * echo
	 * "<input
	 * type='hidden'
	 * name='Psdbzeit'
	 * value='$rows[zeit]'></input>";
	 * $text
	 * =
	 * KTsdbloeschen;
	 * $bgfarbe
	 * =
	 * 'background-color:
	 * #33cc00';
	 * $stil
	 * =
	 * "style='$bgfarbe'";
	 * echo
	 * "<div
	 * class='ffeld100'><input
	 * type='submit'
	 * name='senden'
	 * value='$text'
	 * $stil></input></form></div>";
	 * }
	 * }
	 * echo
	 * "</div>";
	 * }
	 * }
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
