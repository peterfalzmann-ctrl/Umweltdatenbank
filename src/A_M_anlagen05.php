<?php
header ( 'content-type: text/html; charset=utf-8' );
/*
 * Betriebsanweisungen für die einzelne Anlage
 */
session_start ();
$_SESSION ['aktiv'] = 2;
require_once ('A_M_anlagen00M.php');
$_SESSION ['aktiv'] = 0; // aktiv immer wieder auf Startwert zurücksetzen

require_once ('cl_anlagen.php');
require_once ('cl_abteilungen.php');
require_once ('cl_sachverst.php');
require_once ('cl_user.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');

$tabelle = 'anlagen';
$Ptext = '';
$Pbtyp = '';

$gefstufenfeld = array (
		'',
		'A',
		'B',
		'C' 
);
$wgkfeld = array (
		'',
		'1',
		'2',
		'3' 
);
$user = new cl_user ();
$abteilung = new cl_abteilungen ();
$sach = new cl_sachverst ();
$anlage = new cl_anlagen ();

// Hier Benutzersteuerung einbauen
$user = new cl_user ();
$anlage = new cl_anlagen ();

$PUser = $_SESSION ['MUser'];
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}

$mRecht = 0;
$mRecht = substr ( $user->BAnlagen, 5, 1 );

$Pid = $_POST ['Pid'];
$Puebatnr = array (
		1,
		1,
		1,
		1,
		1,
		1,
		1,
		1,
		1,
		1,
		1,
		1,
		1 
);

// aus dem eigenen Modul aufgerufen
if (isset ( $_POST ['senden'] )) {
	if (($_POST ['senden'] == KTaendern)) {
		$Pzeit = $_POST ['Pzeit']; // Zeitstempel
		$Psachverst = $_POST ['Psachverst']; // Sachverständiger wird zugeordnet
		$Pprfreiw = $_POST ['Pprfreiw']; // Prüfung freiwillig ja oder nein
		$Pwgk = $_POST ['Pwgk']; // WGK
		$Pdruck = 0; // $_POST['Pdruck']; // Betriebsdruck
		             
		$Pfbp = $_POST ['Pfbp']; // Fachbetriebspflicht
		$Pppf = $_POST ['Pppf']; // Prüfpflicht
		$Plpruef = $_POST ['Plpruef']; // Datum letzte Prüfung
		$Pnpruef = $_POST ['Pnpruef']; // Datum nächste Prüfung
		
		$Plip = $_POST ['Plip']; // ehemals Flur (flur), enthält seit dem 25.10.2022 den Inhalt: Datum der letzten internen Prüfung
		$Pnip = $_POST ['Pnip']; // ehemals Flurstück (fst), enthält seit dem 25.10.2022 den Inhalt: Datum der nächsten internen Prüfung
		                               
		// Ergänzung am 28.08.2024
		$Pbemlep = $_POST ['Pbemlep']; // Bemerkung zu letzter Prüfung
		$Pbemnep = $_POST ['Pbemnep']; // Bemerkung zu nächster Prüfung
		
		$Pbemlip = $_POST ['Pbemlip']; // Bemerkung zu letzter interner Prüfung
		$Pbemnip = $_POST ['Pbemnip']; // Bemerkung zu nächster interner Prüfung
		
		$Pihabt = $_POST ['Pihabt']; // Instandhalter Abteilung
		                             
		// Ergänzung am 24.2.2025
		$Pfreitext = $_POST['Pfreitext']; // freier Text für den Bereich oberhalb von Schutzmassnahmen 
		
		if ($anlage->updateBA ( $Pid, $Pwgk, $Pdruck, $Pfbp, $Pppf, $Pprfreiw, $Psachverst, $Pihabt, $Plpruef, $Pnpruef, $Pbemlep, $Pbemnep, $Plip, $Pnip, $Pbemlip, $Pbemnip, $Pfreitext, $PUser, $Pzeit )) {
			$Ptext = 'Daten wurden gespeichert';
		}
	}
	if (($_POST ['senden'] == KTspeichern)) {
		for($i = 1; $i <= 25; $i ++) {
			$variable = 'Pbatnr' . $i;
			if (isset ( $_POST [$variable] )) {
				$Puebatnr [$i] = $_POST [$variable];
				$zeit = date ( 'Y-m-d H:i:s' );
				if ($_POST [$variable] == 1) {
					$sql = "Delete from anlagenbatexte where anlage = '$Pid' and textid = '$i'";
					$res = $anlage->db->repl ( $sql );
					// echo $sql, ";<br>";
				} else {
					$sql = "Replace into anlagenbatexte values ('$Pid', '$i', '$PUser', '$zeit')";
					$row = $anlage->db->repl ( $sql );
					// cho $sql, ";<br>";
				}
			}
		}
		// fest verdrahtet, der Eintrag 25, diese ist eine Synonym für einen Freitext der direkt in die Anlagentabelle geschrieben wird
		$variable = 'Pbatnr25';
		if ((isset ( $_POST [$variable] )) and ($_POST [$variable] != '')) {
			$textvar = 'Ptext25';
			$sql = "Update anlagen set BAsofreitext = '$_POST[$textvar]' where id = '$Pid'";
			$row1 = $anlage->db->repl ( $sql );
		}
	}
}

require_once ('java.php');
require_once ('htmlcode1.php');
echo "<TITLE>", $Pid, "</TITLE>";
require_once ('htmlcode2.php');
echo "<div class='zeile'>&nbsp;</div>";

$feldtype = 'text';
$flegende = 'ffeld100 fett';
$ftrenner = 'ffeld100';

if ($anlage->sucheid ( $Pid )) {
	// rowanl = $anlage->ridsuche->fetch_assoc ();
	$row = $anlage->ridsuche->fetch_assoc ();
	// Ende Knopf
	$z = 0;
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='ffeld100'>&nbsp;Anlage:</div>";
	echo "<div class='ffeld100'>", $Pid, "</div>";
	echo "<div class='ffeld900'>&nbsp;", $row ['bez'], "</div>";
	echo "<div class='ffeld100'>&nbsp;</div>";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pid' value='$Pid'></input>";
	echo "<div class='ffeld50'>&nbsp;</div>";
	// Knopf Aktualisierung
	$text = KTaktual;
	echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
	echo "<div class='dform'><form method='POST' action='prbaawsv.php' target='_blank'></div>";
	echo "<input type='hidden' name='Pid' value='$Pid'></input>";
	// Knopf BA-drucken
	$text = KTprint;
	echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
	$farbe = '';
	if ($Ptext != '') {
		$farbe = 'gruen';
	}
	// cho "<div class='ffeld400 $farbe'>$Ptext</div>";
	echo "</div>";
	echo "<hr>";
	
	if ($mRecht >= KBerLesen) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='hidden' name='Pzeit' value='$row[zeit]'></input>";
	}
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='ffeld400'>&nbsp;WGK:</div>";
	echo "<div class='ffeld100'>";
	echo "<select name='Pwgk' size = 1>";
	foreach ( $wgkfeld as $feld ) {
		if ($feld == $row ['wgk']) {
			echo "<option value='$feld' selected>", $feld, "</option>";
		} else {
			echo "<option value='$feld'>", $feld, "</option>";
		}
	}
	echo "</select></div>";
	echo "<div class='ffeld100'>&nbsp;</div>";
	echo "<div class='ffeld500'>&nbsp;Instandhalter:</div>";
	
	if ($abteilung->alleinstandhalter ()) {
		echo "<div class='ffeld200'>";
		echo "<select name='Pihabt' size = 1>";
		echo "<option value='0'>keine Auswahl</option>";
		while ( $rowabt = $abteilung->aabtres->fetch_assoc () ) {
			if ($rowabt ['abt'] == $row ['ihabt']) {
				echo "<option value='$rowabt[abt]' selected>", $rowabt ['abt'] . ' - ' . $rowabt ['abtleiter'], "</option>";
			} else {
				echo "<option value='$rowabt[abt]'>", $rowabt ['abt'] . ' - ' . $rowabt ['abtleiter'], "</option>";
			}
		}
		echo "</select></div>";
	}
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	// handelt es sich um eine AWSV Anlage
	$awsvanlage = FALSE;
	if ($row ['awsv'] == 1) {
		$awsvanlage = TRUE;
	}
	$farbe = '';
	if ($awsvanlage and (! in_Array ( $row ['fbp'], $Fjaneintext ))) {
		$farbe = 'rot';
	}
	echo "<div class='ffeld400 $farbe'>&nbsp;Fachbetriebspflicht(§45 AwSV):</div>";
	echo "<div class='ffeld100'>";
	echo "<select name='Pfbp' size = 1>";
	foreach ( $Fjaneintext as $feld ) {
		if ($feld == $row ['fbp']) {
			echo "<option value='$feld' selected>", $feld, "</option>";
		} else {
			echo "<option value='$feld'>", $feld, "</option>";
		}
	}
	echo "</select></div>";
	echo "<div class='ffeld100'>&nbsp;</div>";
	echo "<div class='ffeld500'>&nbsp;Sachverständigen-Prüfpflicht (§46 Abs 2 AwSV):</div>";
	echo "<div class='ffeld150'>";
	echo "<select name='Pppf' size = 1>";
	foreach ( $Fjaneintext as $feld ) {
		if ($feld == $row ['ppf']) {
			echo "<option value='$feld' selected>", $feld, "</option>";
		} else {
			echo "<option value='$feld'>", $feld, "</option>";
		}
	}
	echo "</select></div>";
	// Ergänzung am 28.08.2024
	echo "<div class='ffeld200'>&nbsp;Bemerkungen</div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='ffeld400'>&nbsp;Prüfung freiwillig:</div>";
	echo "<div class='ffeld200'>";
	echo "<select name='Pprfreiw' size = 1>";
	foreach ( $Fjaneintext as $feld ) {
		if ($feld == $row ['prfreiw']) {
			echo "<option value='$feld' selected>", $feld, "</option>";
		} else {
			echo "<option value='$feld'>", $feld, "</option>";
		}
	}
	echo "</select></div>";
	echo "<div class='ffeld500'>&nbsp;Datum der letzten Sachverständigen-Prüfung:</div>";
	echo "<div class='ffeld150'><input type='text' name='Plpruef' value='$row[lpruefung]' size=10></input></div>";
	// Ergänzung am 28.08.2024
	echo "<div class='ffeld200'><input type='text' name='Pbemlep' value='$row[bemlep]' size=50 maxlength='50'></input></div>";
	
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='ffeld400'>&nbsp;Sachverständiger:</div>";
	echo "<div class='ffeld200'>";
	if ($sach->allesachverst ()) {
		echo "<select name='Psachverst' size = 1>";
		echo "<option value='0'>keine Auswahl</option>";
		while ( $sachrow = $sach->sachsuche->fetch_assoc () ) {
			if ($sachrow ['nr'] == $row ['sachverst']) {
				echo "<option value='$sachrow[nr]' selected>", $sachrow ['name'], "</option>";
			} else {
				echo "<option value='$sachrow[nr]'>", $sachrow ['name'], "</option>";
			}
		}
		echo "</select></div>";
	}
	
	echo "<div class='ffeld500'>&nbsp;Datum der nächsten Sachverständigen-Prüfung:</div>";
	echo "<div class='ffeld150'><input type='text' name='Pnpruef' value='$row[npruefung]' size=10></input></div>";
	// Ergänzung am 28.08.2024
	echo "<div class='ffeld200'><input type='text' name='Pbemnep' value='$row[bemnep]' size=50 maxlength='50'></input></div>";
	echo "</div>";
	
	// Änderung am 29.08.2024
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='ffeld400'>&nbsp;</div>";
	echo "<div class='ffeld200'>&nbsp;</div>";
	
	echo "<div class='ffeld500'>&nbsp;Datum der letzten weiteren Prüfung:</div>";
	echo "<div class='ffeld150'><input type='text' name='Plip' value='$row[flur]' size=10></input></div>";
	##<input type='text' name='Pflur' value='$row[flur]' size=10></input>
	echo "<div class='ffeld200'><input type='text' name='Pbemlip' value='$row[bemlip]' size=50 maxlength='50'></input></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='ffeld400'>&nbsp;</div>";
	echo "<div class='ffeld200'>&nbsp;</div>";
	
	echo "<div class='ffeld500'>&nbsp;Datum der nächsten weiteren Prüfung:</div>";
	## <input type='text' name='Pfst' value='$row[fst]' size=10></input>
	echo "<div class='ffeld150'><input type='text' name='Pnip' value='$row[fst]' size=10></input></div>";
	echo "<div class='ffeld200'><input type='text' name='Pbemnip' value='$row[bemnip]' size=50 maxlength='50'></input></div>";
	echo "</div>";
	
	
	## 24.02.2025 Änderungswunsch: 3 Zeilen zur Erfassung von Freitext
	$flegende = 'ffeld1500 fett';
	echo "<div class='zeile'>";
	echo "<div class='$flegende'>&nbsp;freier Text zur Ausgabe oberhalb der Schutzmaßnahmen und Verhaltensrelgeln in der BA:</div></div>";
	echo "<div class='zeile'>";
	$Pfreitext = $row ['freitext'];  ##"freier Text zur Eingabe bis zu maximal 3 Zeilen";   ##
	echo "<div class='ffeld1300'><textarea cols='140' rows='5' maxlength='750' name='Pfreitext'>", $Pfreitext, "</textarea></div>";
	if ($mRecht > KBerLesen) {
		$text = KTaendern;
		echo "<div class='ffeld100'>&nbsp;</div>";
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
	}
	echo "</div>";
	echo "<br><br><br><br><hr>";
	#####
	
	// Text für die BA auswählen: Schutzmaßnahmen und Verhaltensregeln (grundsätzlich werden alle gedruckt, es können Texte ausgeschlossen werden
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb fett hellgruen'>";
	echo "<div class='ffeld500'>BA-Texte: Schutzmaßnahmen und Verhaltensregelen </div>";
	echo "</div>";
	
	$sql = "Select t.id, t.sorter, t.text, a.textid as 'textok', a.zeitstempel as 'batzeit' from tab_ba_texte as t left join anlagenbatexte as a on anlage = '$Pid' and textid = t.id where t.id <> 20  order by t.id, sorter";
	// cho $sql;
	if ($anlage->sqlausf ( $sql )) {
		// jetz werden die BA-Texte angezeigt und können ausgewählt werden
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		while ( $barow = $anlage->ressql->fetch_assoc () ) {
			if ($barow ['id'] == 21) {
				$zeifarb = zeilenfarbe ( $z ++ );
				echo "<div class='zeile $zeifarb fett hellgruen'>";
				echo "<div class='ffeld500'>BA-Texte: Sonstige Bestimmungen</div>";
				echo "</div>";
			}
			$zeifarb = zeilenfarbe ( $z ++ );
			echo "<div class='zeile $zeifarb'>";
			$batnr = 'Pbatnr' . $barow ['id'];
			$batext = 'Ptext' . $barow ['id'];
			$check = 'checked';
			
			if (! is_NULL ( $barow ['textok'] )) {
				$check = '';
			}
			if ($barow ['id'] == 25) {
				// erneut die Ausnahme für den Freitext
				$anzeigetext = $row ['basofrei'];
			} else {
				$anzeigetext = $barow ['text'];
			}
			echo "<input type='hidden' name='$batnr' value='0'></input>";
			echo "<div class='ffeld50'><input type='checkbox' name='$batnr' value='1' $check></input></div>";
			echo "<div class='ffeld900'><input type='text' name='$batext' value='$anzeigetext' size=218 maxlength=254></input></div>";
			echo "</div>";
		}
		$zeifarb = zeilenfarbe ( $z ++ );
		echo "<div class='zeile $zeifarb fett hellgruen'>";
		$text = KTspeichern;
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
		echo "</div>";
	}
	
	echo "<div class='$ftrenner'>&nbsp;</div>";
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
