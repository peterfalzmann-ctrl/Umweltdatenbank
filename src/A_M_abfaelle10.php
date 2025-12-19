<?php
header ( 'content-type: text/html; charset=utf-8' );
/* PHP und MySQL */
session_start ();

$Pid = $_POST ['Pid'];

require_once ('cl_entsorger.php');
require_once ('cl_adressen.php');
require_once ('cl_user.php');
require_once ('datum.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');

$tabelle = 'entsorger';
$Ptext = '';

$bildext = '.jpg'; // nur jpg-Bilder zulässig
$bildordner = './zert/';

$user = new cl_user ();
$dat = new datum ();
$ent = new cl_entsorger ();
$adr = new cl_adressen ();

// der Benutzer stammt aus der Session
$PUser = $_SESSION ['MUser'];
$user = new cl_user ();
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$mRecht = 0;
$mRecht = substr ( $user->BAbfallstammdaten, 2, 1 ); // auf User-Tabelle zugreifen und Berechtigung lesen
                                       
// aus dem eigenen Modul aufgerufen
if (isset ( $_POST ['senden'] )) {
	if (($_POST ['senden'] == KTzert)) {
		$t = count ( $_FILES ['Datei'] ['name'] );
		if (! empty ( $_FILES ['Datei'] ['name'] )) {
			for($i = 0; $i < $t; $i ++) {
				$datei = $_FILES ['Datei'] ['name'] [$i];
				if ($datei != '') {
					$datum = date ( 'Y.m.d' );
					$pos = strrpos ( $datei, '.' );
					$ext = substr ( $_FILES ['Datei'] ['name'] [$i], $pos + 1 );
					// cho "<br>Datei: ", $datei, " Ext: ", $ext, " Datum: ", $datum;
					if ($ent->neueszert ( $Pid, $datum, $datei, $PUser, $ext )) {
						// $Pfarbe = 'gruen';
						// cho $bildordner. $ent->intname;
						if (copy ( $_FILES ['Datei'] ['tmp_name'] [$i], $bildordner . $ent->intname )) {
							$Ptext = 'Zertifikat erfolgreich hochgeladen';
						}
					}
				}
			}
		}
	}
	if ($_POST ['senden'] == KTzertloeschen) {
		$Ppos = $_POST ['Ppos'];
		$Pzeit = $_POST ['Pzeit'];
		if ($ent->loeschezert ( $Pid, $Ppos, $Pzeit, $PUser )) {
			// $Ptext = 'Betriebsanweisungen wurde entfernt';
		}
	}
	if (($_POST ['senden'] == KTzertaendern)) {
		$Ppos = $_POST ['Ppos'];
		$Pbez = $_POST ['Pbez'];
		$Pzeit = $_POST ['Pzeit'];
		if ($ent->aenderezert ( $Pid, $Ppos, $Pbez, $Pzeit, $PUser )) {
			// $Ptext = 'Betriebsanweisungen wurde geändert';
		}
	}
	if (($_POST ['senden'] == KTaendern)) {
		$Pnr = $_POST ['Pnr'];
		$Pzert = $_POST ['Pzert'];
		$Pstatus = $_POST ['Pstatus'];
		$Pguelt = $_POST ['Pguelt'];
		if ($Pguelt == '') {
			$Pguelt2 = '2020-01-01';
		} else {
			$Pguelt2 = $dat->sqldatum2 ( $_POST ['Pguelt'] );
		}
		$Pesa = $_POST ['Pesa'];
		$Pzeit = $_POST ['Pzeit'];
		if ($ent->aendern ( $Pid, $Pnr, $Pzert, $Pguelt2, $Pesa, $Pstatus, $PUser, $Pzeit )) {
			// $id, $bez, $bet, $ber, $aart, $wsg, $benutzer, $zeit
			// Ptext = "Datensatz erfolgreich geändert";
		}
	}
	if (($_POST ['senden'] == KTstatusok)) {
		$Pstatus = $_POST ['Pstatus'];
		$Pzeit = $_POST ['Pzeit'];
		if ($ent->statusok ( $Pid, $Pstatus, $PUser, $Pzeit )) {
			// $id, $bez, $bet, $ber, $aart, $wsg, $benutzer, $zeit
			// Ptext = "Datensatz erfolgreich geändert";
		}
	}
	if (($_POST ['senden'] == KTadraendern)) {
		$Padrid = $_POST ['Padrid'];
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
		$Padrstatus = 1;
		if ($adr->aendern ( $Padrid, $Padrname, $Padrap, $Padrtel1, $Padrtel2, $Padrfax, $Padremail, $Padrplz, $Padrort, $Padrstr, $Padrtyp, $PUser, $Padrstatus )) {
			// Ptext = "Datensatz erfolgreich geändert";
		}
	}
}

require_once ('java.php');
require_once ('htmlcode1.php');
echo "<TITLE>Entsorger: ", $Pid, "</TITLE>";
require_once ('htmlcode2.php');

echo "<div class='zeile'>";
$farbe = '';
if ($Ptext != '') {
	$farbe = 'hellgruen';
}
echo "<div class='ffeld400 $farbe'>$Ptext</div>";
echo "</div>";

if ($ent->sucheid ( $Pid )) {
	$feldtype = 'text';
	
	$row = $ent->idsuche->fetch_assoc ();
	
	$flegende = 'ffeld300 fett';
	$ftrenner = 'ffeld100';
	
	echo "<div class='zeile hellblau'>";
	if ($mRecht >= KBerLesen) {
		echo "<div class='$flegende'>&nbsp;Entsorger suchen:</div>";
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		if ($ent->holealle ()) {
			echo "<div class='ffeld600'>";
			echo "<select name='Pid' size = 1>";
			while ( $rowent = $ent->ares->fetch_assoc () ) {
				if ($rowent ['id'] == $Pid) {
					echo "<option value='$rowent[id]' selected>", $rowent ['id'] . ' ' . $rowent ['name'], "</option>";
				} else {
					echo "<option value='$rowent[id]'>", $rowent ['id'] . ' ' . $rowent ['name'], "</option>";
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
	
	echo "<div class='zeile'>";
	
	if ($mRecht >= KBerLesen) {
	  echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	  echo "<input type='hidden' name='Pid'   value='$Pid'></input>";
	  echo "<input type='hidden' name='Pstatus'   value='$row[status]'></input>";
	  echo "<input type='hidden' name='Pzeit' value='$row[zeit]'></input>";
	}
	
	echo "<div class='$flegende'>&nbsp;Entsorger-Name:</div>";
	echo "<div class='ffeld400'><input type='text' disabled name='Pname' value='$row[name]' size=70></input></div>";
	echo "<div class='ffeld300'>&nbsp;</div>";
	// Knopf Aktualisierung
	#echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	#echo "<input type='hidden' name='Pid' value='$Pid'></input>";
	if ($mRecht >= KBerLesen) {
	$text = KTaktual;
	echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
	}
	// Ende Knopf
	
	if ($mRecht > KBerLesen) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pid'   value='$Pid'></input>";
		echo "<input type='hidden' name='Pstatus'   value='$row[status]'></input>";
		echo "<input type='hidden' name='Pzeit' value='$row[zeit]'></input>";
		$text = KTaendern;
		$bgfarbe = 'background-color: #33cc00';
		$stil = "style='$bgfarbe'";
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text' $stil></input></div>";
		$bgfarbe = statusfarbe ( $row ['status'] );
		$stil = "style='width:1.2em; height: 20px; font-size:10pt; $bgfarbe'";
		echo "<div class='ffeld100'><input type='text' name='' value='' $stil></input></div>";
		$text = KTstatusok;
		echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></div>";
	}
	
	echo "</div>";
	$z = 0;
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Entsorger-Nr:</div>";
	echo "<div class='ffeld400'><input type='text' name='Pnr' value='$row[nr]' size=15 maxlength=15></input></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Zertifikat:</div>";
	echo "<div class='ffeld400'><input type='text' name='Pzert' value='$row[zertifikat]' size=50 maxlength=50></input></div>";
	// cho "<div class='$ftrenner'>&nbsp;</div>";
	echo "<div class='ffeld100'>&nbsp;Gültig bis:</div>";
	echo "<div class='ffeld100'><input type='text' name='Pguelt' value='$row[gueltig]' size=10 maxlength=10></input></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Entsorgungsanlage:</div>";
	echo "<div class='ffeld400'><input type='text' name='Pesa' value='$row[esa]' size=50 maxlength=50></input></div>";
	echo "<div class='$ftrenner'>&nbsp;</div>";
	echo "</div>";
	echo "</form>";
	
	// # Zertifikat hochladen
	
	// Ende Knopf
	echo "<br><hr>";
	// Neuaufnahme hier abfackeln
	$z = 0;
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='dform'><form enctype='multipart/form-data' action='$_SERVER[PHP_SELF]' method='post'></div>";
	echo "<input type='hidden' name='PUser'  value='$PUser'  ></input>";
	echo "<input type='hidden' name='Pid' value='$Pid'></input>";
	echo "<div class='ffeld600'><input name='Datei[]' multiple='multiple' type='file' size='120'></input></div>";
	$text = KTzert;
	echo "<div class='ffeld300'><input name='senden'  type='submit' value='$text'></input></form></div>";
	echo "<br><hr>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='ffeld100'>&nbsp;Nr:</div>";
	echo "<div class='ffeld100'>&nbsp;Datum:</div>";
	echo "<div class='ffeld400'>&nbsp;Name:</div>";
	echo "<div class='ffeld400'>&nbsp;Bezeichnung:</div>";
	echo "</div>";
	
	if ($ent->holezertifikate ( $Pid )) {
		while ( $row1 = $ent->rdoku->fetch_assoc () ) {
			$zeifarb = zeilenfarbe ( $z ++ );
			echo "<div class='zeile $zeifarb'>";
			if ($mRecht > KBerLesen) {
				echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
				echo "<input type='hidden' name='Pid' value='$Pid'></input>";
				echo "<input type='hidden' name='Ppos' value='$row1[pos]'></input>";
				echo "<input type='hidden' name='Pzeit' value='$row1[zeit]'></input>";
			}
			echo "<div class='ffeld100'><input type='text' disabled name='Ppos' value='$row1[pos]' size=3 ></input></div>";
			echo "<div class='ffeld100'><input type='text' disabled name='Pdatum' value='$row1[datum]' size=10 ></input></div>";
			echo "<div class='ffeld400'><input type='text' disabled name='Pname' value='$row1[name]' size=40 ></input></div>";
			echo "<div class='ffeld400'><input type='text'  name='Pbez' value='$row1[bez]' size=60 ></input></div>";
			$ent->bildvorschau ( $row1 ['intname'] );
			// Anzeige des Bildes mit Link, wenn möglich Thumbnail anzeigen
			echo "<div class='ffeld100'>";
			echo "<a href='$ent->bildlink' target='_blank'><img src='$ent->vsbild' width='$ent->breite'></a></div>";
			
			echo "<div class='$ftrenner'>&nbsp;</div>";
			if ($mRecht > KBerLesen) {
				$text = KTzertaendern;
				echo "<div class='ffeld150'><input type='submit' name='senden' value='$text'></input></form></div>";
			}
			if ($mRecht >= KBerAendern) {
				$text = "Wollen Sie das Zertifikat\\n" . $row1 ['name'] . "\\nwirklich entfernen?";
				$abfrage = "onSubmit='return okabfrage(\"$text\")'";
				echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' $abfrage target=''></div>";
				echo "<input type='hidden' name='Pid' value='$row1[id]'></input>";
				echo "<input type='hidden' name='Ppos' value='$row1[pos]'></input>";
				echo "<input type='hidden' name='Pzeit' value='$row1[zeit]'></input>";
				$text = KTzertloeschen;
				echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
			}
			echo "</div>";
		}
	}
	
	// #
	echo "<hr>";
	echo "<div class='zeile'>&nbsp;";
	echo "</div>";
	
	if ($adr->holeadr ( $row ['entsorger'] )) {
		$rowadr = $adr->adrres->fetch_assoc ();
		echo "<div class='zeile'>&nbsp;</div>";
		$zeifarb = zeilenfarbe ( $z ++ );
		echo "<div class='zeile hellblau'>";
		echo "<div class='$flegende'>&nbsp;Adresse:</div>";
		if ($mRecht >  KBerLesen) {
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
			echo "<input type='hidden' name='Pid'          value='$Pid'></input>";
			#echo "<input type='hidden' name='Padrid'       value='$rowadr[id]'></input>";
			echo "<input type='hidden' name='Padrid'       value='$row[entsorger]'></input>";
			echo "<input type='hidden' name='Padrstatus'   value='$rowadr[status]'></input>";
			echo "<input type='hidden' name='Padrtyp'      value='$rowadr[typ]'></input>";
			echo "<input type='hidden' name='Padrzeit'     value='$rowadr[zeit]'></input>";
			
			echo "<div class='ffeld400'>&nbsp;</div>";
			$text = KTadraendern;
			$bgfarbe = 'background-color: #33cc00';
			$stil = "style='$bgfarbe'";
			echo "<div class='ffeld100'><input type='submit' name='senden' value='$text' $stil></input></div>";
		}
		echo "</div>";
		$zeifarb = zeilenfarbe ( $z ++ );
		echo "<div class='zeile $zeifarb'>";
		echo "<div class='$flegende'>&nbsp;Name:</div>";
		echo "<div class='ffeld400'>&nbsp;<input type='text' name='Padrname' value='$rowadr[name]' size=50 maxlength=50></input></div>";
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
