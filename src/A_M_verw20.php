<?php
header ( 'content-type: text/html; charset=utf-8' );
/* PHP und MySQL */
session_start ();
$_SESSION ['aktiv'] = 1;

require_once ('A_M_verw.php');
require_once ('cl_user.php');
require_once ('cl_abteilungen.php');
require_once ('meine_daten.php');
require_once ('funktionen.php');

$tabelle = 'user';
$delta = 150; // delta;
$farbe = 'hellblau';
$KTitel = 'Benutzerverwaltung';

$user = new cl_user ();
$abt = new cl_abteilungen ();

$PUser = $_SESSION ['MUser'];
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}

$mRecht = 0;
$mRecht = substr ( $user->BVerwaltung, 2, 1 ); // auf User-Tabelle zugreifen und Berechtigung lesen

$Pweg = 0;
$bed = ' where ';
$Pauf = ' asc';
$startbed = $bed;
$sorter = ' order by U.name asc';
// sorter = ' order by bez asc';

$Pindex = 0;
$Ptext = '';
$Pname = '';
$Pneuid = '';

$bed1 = '';

// hier stehen die Feldnamen für die Sortierung
$Pfeld = array (
		'bname',
		'vname',
		'nname',
		'gruppe',
		'abt',
		'matyp',
		'email',
		'festnetz',
		'mobil',
		'verteiler' 
);
$Maxfeld = sizeof ( $Pfeld ); // Maximale Anzahl der Felder in der �berschrift

$Pname = array (
		'name',
		'vorname',
		'nachname',
		'gruppe',
		'abt',
		'matyp',
		'email',
		'festnetz',
		'mobil',
		'verteiler' 
);
$Pfsucher = array (
		'Psbname',
		'Psvname',
		'Psnname',
		'Psgruppe',
		'Psabt',
		'Psma',
		'Psemail',
		'Psfestnetz',
		'Psmobil',
		'Psverteiler' 
);
$Pfswert = array (
		'',
		'',
		'',
		'',
		'',
		'',
		'',
		'',
		'',
		'',
		'' 
);

// Hier stehen die Feldnamen f�r die Anzeige in der �berschrift
$Pueber = array (
		'Benutzername',
		'Vorname',
		'Nachname',
		'Gruppe',
		'Abteilung',
		'MA-Typ',
		'Email',
		'Festnetz',
		'Mobil',
		'Verteiler' 
);

$Pdis = array (
		'',
		'',
		'',
		'',
		'',
		'',
		'disabled',
		'disabled',
		'disabled',
		'disabled' 
);

// Hier stehen die Formate f�r die einzelnen Felder
$Pformat = array (
		'ffeld150',
		'ffeld150',
		'ffeld150',
		'ffeld200',
		'ffeld150',
		'ffeld150',
		'ffeld300',
		'ffeld150',
		'ffeld150',
		'ffeld50' 
);

$Plaenge = array (
		'20',
		'20',
		'20',
		'20',
		'20',
		'20',
		'35',
		'20',
		'20',
		'2' 
);
// In diesem Feld wird die Anzeige f�r den Sortierungspfeil untergebracht
$Ppfeil = array (
		$Maxfeld 
);
for($i = 0; $i <= $Maxfeld; $i ++) {
	$Ppfeil [$i] = ' ';
}

$Ppfeil [0] = "<img src='pfeiloben.jpg'></img>";
$stil = '';

// aus dem eigenen Modul aufgerufen
if (isset ( $_POST ['senden'] )) {
	$Pindex = $_POST ['Pindex'];
	$Ppfeilindex = $Pindex;
	$Pauf = $_POST ['Pauf'];
	$Ppfeil = array (
			$Maxfeld 
	);
	
	for($i = 0; $i <= $Maxfeld; $i ++) {
		$Ppfeil [$i] = ' ';
	}
	if ($Pauf == ' asc') {
		$Ppfeil [$Ppfeilindex] = "<img src='pfeiloben.jpg'></img>";
	} else {
		$Ppfeil [$Ppfeilindex] = "<img src='pfeilunten.jpg'></img>";
	}
	$sorter = ' order by ' . $Pfeld [$Pindex] . '' . $Pauf;
	
	if (($_POST ['senden'] == KTsuchen) or ($_POST ['senden'] == KTsort) or ($_POST ['senden'] == KTaktual) or ($_POST ['senden'] == KTspeichern)
	     or ($_POST ['senden'] == KTPwreset ) or ($_POST ['senden'] == KTPwaendern) or ($_POST ['senden'] == KTneu)  ) {
		$nor = ' and';
		$bed1 = '';
		
		if (isset ( $_POST ['Psnname'] ) and ($_POST ['Psnname'] != '')) {
			$bed1 = " nachname like '%$_POST[Psnname]%' ";
			$Pfswert [2] = $_POST ['Psnname'];
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
		}
		if (isset ( $_POST ['Psabt'] ) and ($_POST ['Psabt'] != '')) {
			if ($_POST['Psabt'] == 0) {
			   $bed1 = '';
			} else {
				$bed1 = " abteilung = '$_POST[Psabt]' ";
			}
			$Pfswert [4] =  $_POST ['Psabt'];
			$bed = bedingung ( $bed, $bed1, $nor, $startbed );
		}
	}
	
	if (($_POST ['senden'] == KTaktual)) {
		// Daten nur aktualisieren aktuelle Seite neu aufrufen
		$sorter = $_POST ['Psorter'];
	}
	if (($_POST ['senden'] == KTsort)) {
		if ($Pauf == ' asc') {
			$Pauf = ' desc';
			$Ppfeil [$Ppfeilindex] = "<img src='pfeilunten.jpg'></img>";
		} else {
			$Pauf = ' asc';
			$Ppfeil [$Ppfeilindex] = "<img src='pfeiloben.jpg'></img>";
		}
		$sorter = ' order by ' . $Pfeld [$Pindex] . '' . $Pauf;
	}
	if (($_POST ['senden'] == KTloeschen)) {
		$Pid = $_POST ['Pid'];
		$Pzeit = $_POST ['Pzeit'];
		if ($user->loescheuser ( $Pid, $Pzeit )) {
			$Ptext = "Benutzer wurde gelöscht";
		}
	}
	if (($_POST ['senden'] == KTPwreset)) {
		$Pid = $_POST ['Pid'];
		$Pzeit = $_POST ['Pzeit'];
		if ($user->resetpw ( $Pid, $PUser, $Pzeit )) {
			$Ptext = "Passwort wurde zurückgesetzt!";
		}
	}
	if (($_POST ['senden'] == KTPwaendern)) {
		$Pid = $_POST ['Pid'];
		$Pzeit = $_POST ['Pzeit'];
		$Ppw = $_POST ['Ppw'];
		if ($user->setpw ( $Pid, $Ppw, $PUser, $Pzeit )) {
			$Ptext = "Passwort wurde geändert!";
		}
	}
	if (($_POST ['senden'] == KTneu)) {
		$Pneuben = $_POST ['Pneuben'];
		if ($user->neueruser ( $Pneuben, $PUser )) {
			$Ppfeil [$Ppfeilindex] = "";
			$sorter = ' order by uid desc ';
			$Ptext = "Benutzer wurde neu angelegt";
		}
	}
	if (($_POST ['senden'] == KTspeichern)) {
		$Puid = $_POST ['Puid'];
		$Pzeit = $_POST ['Pzeit'];
		$Pnname = $_POST ['nachname'];
		$Pvname = $_POST ['vorname'];
		$Pbname = $_POST ['name'];
		$Pemail = $_POST ['email'];
		$Pgruppe = $_POST ['gruppe'];
		$Pabt = $_POST ['abt'];
		$Pmatyp = $_POST ['matyp'];
		$Pfestnetz = $_POST ['festnetz'];
		$Pmobil = $_POST ['mobil'];
		if ($user->aendereuser ( $Puid, $Pbname, $Pvname, $Pnname, $Pemail, $Pgruppe, $Pabt, $Pmatyp, $Pfestnetz, $Pmobil, $PUser, $Pzeit )) {
			$Ptext = "Benutzerdaten wurden geändert";
		}
	}
}

if (! isset ( $_POST ['Pu'] )) {
	$Pu = 0;
} else {
	$Pu = $_POST ['Pu'];
}
if (isset ( $_POST ['senden'] )) {
	$Pweg = blaettern ( $_POST ['senden'] );
}

if ($bed == $startbed) {
	$bed = $bed . '1';
}

// # Anpassungen hier nötig
$user->sql2 = "Select count(*) as 'Anzahl' from " . $tabelle . " " . $bed;
$user->sql2 = $user->sql2 . " ";

$eSaktiv = '';
$vSaktiv = '';
$nSaktiv = '';
$lSaktiv = '';

$Anzahl = 10; // user->Anzahl();
$Seiten = ceil ( $Anzahl / $delta );

$Pu = umschalter ( $Pweg, $Pu, $delta, $Anzahl );

// Knöpfe aktivieren oder nicht aktiv setzen
if (($Pu + $delta) >= $Anzahl) {
	$nSaktiv = 'disabled';
	$lSaktiv = 'disabled';
}
if (($Pu - $delta) < 0) {
	$vSaktiv = 'disabled';
}
if ($Anzahl <= $delta) {
	$eSaktiv = 'disabled';
	$lSaktiv = 'disabled';
}
if ($Pu == 0) {
	$eSaktiv = 'disabled';
}

require_once ('java.php');
// ####### Suchfunktionen

if ($user->suche ( $Pu, $delta, $bed, $sorter )) {
	$feldtype = 'text';
	// Knopf für die Erzeugung eines neuen Datensatzes
	echo "<div class='zeile0fix hellgrau'>";
	if ($mRecht > KBerLesen) {
		$text = "Wollen Sie wirklich einen neuen Benutzer anlegen?";
		$abfrage = "onSubmit='return okabfrage(\"$text\")'";
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target='' $abfrage></div>";
		echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
		echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
		// cho "<input type='hidden' name='Pname' value='$Pname'></input>";
		echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
		echo "<input type='hidden' name='$Pfsucher[2]'   value='$Pfswert[2]'></input>";
		echo "<input type='hidden' name='$Pfsucher[4]'   value='$Pfswert[4]'></input>";
		$text = KTneu;
		$Pneuben = '';
		echo "<div class='ffeld200'>neuer Benutzername:</div>";
		echo "<div class='ffeld200'><input name='Pneuben' value= '$Pneuben' size='29' > </input></div>";
		echo "<div class='ffeld150'><input type='submit' name='senden' value='$text'></input></form></div>";
	}
	echo "<div class='ffeld50'>&nbsp;</div>";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	// cho "<input type='hidden' name='Pname' value='$Pname'></input>";
	echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
	echo "<input type='hidden' name='$Pfsucher[2]'   value='$Pfswert[2]'></input>";
	echo "<input type='hidden' name='$Pfsucher[4]'   value='$Pfswert[4]'></input>";
	$text = KTaktual;
	echo "<div class='ffeld300'><input type='submit' name='senden' value='$text'></input></form></div>";
	echo "<div class='ffeld100'>Datensätze: </div>";
	echo "<div class='ffeld100'>", $Anzahl, "</div>";
	if ($Ptext != '') {
		echo "<div class='ffeld400 rot'>", $Ptext, "</div>";
	}
	
	if ($Seiten > 1) {
		echo "<div class='dform'>";
		echo "<form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pu'        value='$Pu'></input>";
		echo "<input type='hidden' name='Pname'     value='$Pname'></input>";
		echo "<input type='hidden' name='Pindex'    value='$Pindex'></input>";
		echo "<input type='hidden' name='Pauf'      value='$Pauf'></input>";
		echo "<input type='hidden' name='$Pfsucher[2]'   value='$Pfswert[2]'></input>";
		echo "<input type='hidden' name='$Pfsucher[4]'   value='$Pfswert[4]'></input>";
		
		$text = KESeite;
		echo "<div class='ffeld150'><input type='submit' name='senden' $eSaktiv value='$text'></input></div>";
		$text = KVSeite;
		echo "<div class='ffeld150'><input type='submit' name='senden' $vSaktiv value='$text'></input></div>";
		$text = KNSeite;
		echo "<div class='ffeld150'><input type='submit' name='senden' $nSaktiv value='$text'></input></div>";
		$text = KLSeite;
		echo "<div class='ffeld150'><input type='submit' name='senden' $lSaktiv value='$text'></input></form></div>";
		
		echo "<div class='ffeld200'>Seite: ", sprintf ( '%01.0d', ceil ( $Pu / $delta ) + 1 ), " von ", sprintf ( '%01.0d', ($Seiten) ), "</div>";
	}
	echo "</div>";
	
	// Suche und Filterbedingungen
	echo "<div class='zeile1fix hellgrau'>";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	// cho "<input type='hidden' name='Pname' value='$Pname'></input>";
	echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
	// 1. Feld Anlagen-Id bleibt leer
	$i = 0;
	echo "<div class='$Pformat[$i]'>&nbsp;</div>"; // Benutzername
	$i ++;
	echo "<div class='$Pformat[$i]'>&nbsp;</div>"; // Vorname
	$i ++;
	echo "<div class='$Pformat[$i]'><input name='$Pfsucher[$i]' value= '$Pfswert[$i]' size='20' > </input></div>";
	$i ++;
	echo "<div class='$Pformat[$i]'>&nbsp;</div>"; // Gruppe
	                                               // Abteilung suchen
	                                               // spezielle Behandlung der Abteilungruppe
	$i ++;
	if ($abt->alleabteilungen ()) {
		echo "<div class='$Pformat[$i]'>";
		echo "<select name='$Pfsucher[$i]' size='1'>";
		// in Feldeinlesen
		echo "<option value=0>alle</option>";
		while ( $row3 = $abt->aabtres->fetch_assoc () ) {
			$sel = '';
			if ($row3 ['nr'] == $Pfswert[$i]) {
				$sel = 'selected';
			}
			echo "<option value='$row3[nr]' $sel>", $row3['abt'], "</option>";
		}
		echo "</select>";
		echo "</div>";
	}
	echo "<div class='ffeld20'>&nbsp;</div>";
	$text = KTsuchen;
	echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
	echo "</div>";
	
	// Sortierkriterien
	echo "<div class='zeile2fix hellgrau'>";
	// cho "<div class='ffeld50'>&nbsp;</div>";
	$sorttext = KTsort;
	for($i = 0; $i < $Maxfeld; $i ++) {
		$text = $Pformat [$i] . ' fett';
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
		// cho "<input type='hidden' name='Pname' value='$Pname'></input>";
		echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
		echo "<input type='hidden' name='Pindex'   value='$i'></input>";
		echo "<input type='hidden' name='$Pfsucher[2]'   value='$Pfswert[2]'></input>";
		echo "<input type='hidden' name='$Pfsucher[4]'   value='$Pfswert[4]'></input>";
		echo "<input type='hidden' name='senden'   value='$sorttext'></input>";
		echo "<div class='$text'><input type='submit' $Pdis[$i] name='PSorter' value='$Pueber[$i]'></input>", $Ppfeil [$i], "</form></div>";
	}
	
	echo "</div>"; // Ende der Zeile
	echo "<div id='tabellenliste3'>";
	$z = 1;
	while ( $row = $user->vsuche->fetch_assoc () ) {
		$zeifarb = zeilenfarbe ( $z );
		if ($PUser == $row ['bname']) {
			$zeifarb = 'hellgruen';
		}
		echo "<div class='zeilebenutzer $zeifarb'>";
		if ($mRecht > KBerLesen) {
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
			echo "<input type='hidden' name='Puid'  value='$row[uid]'></input>";
			echo "<input type='hidden' name='Pzeit'  value='$row[zeit]'></input>";
			echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
			echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
			echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
			// cho "<input type='hidden' name='Pname' value='$Pname'></input>";
			echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
			echo "<input type='hidden' name='$Pfsucher[2]'   value='$Pfswert[2]'></input>";
			echo "<input type='hidden' name='$Pfsucher[4]'   value='$Pfswert[4]'></input>";
		}
		for($i = 0; $i < $Maxfeld - 1; $i ++) {
			$wert = $row [$Pfeld [$i]];
			$laenge = $Plaenge [$i];
			$name = $Pname [$i];
			switch ($i) {
				case 3 :
					// spezielle Behandlung der Gruppe
					if ($user->alleGruppen ()) {
						echo "<div class='$Pformat[$i]'>";
						echo "<select name='gruppe' size='1'>";
						// in Feldeinlesen
						echo "<option value=0>keine Auswahl</option>";
						while ( $row2 = $user->usergruppe->fetch_assoc () ) {
							$sel = '';
							if ($row2 ['gruppe'] == $row ['gruppe']) {
								$sel = 'selected';
							}
							echo "<option value=$row2[gruppe] $sel>", $row2 ['name'], "</option>";
						}
						echo "</select>";
						echo "</div>";
					}
					break;
				case 4 :
					// spezielle Behandlung der Abteilungruppe
					if ($abt->alleabteilungen ()) {
						echo "<div class='$Pformat[$i]'>";
						echo "<select name='$Pname[$i]' size='1'>";
						// in Feldeinlesen
						echo "<option value=0>keine Auswahl</option>";
						while ( $row3 = $abt->aabtres->fetch_assoc () ) {
							$sel = '';
							if ($row3 ['nr'] == $row ['abt']) {
								$sel = 'selected';
							}
							echo "<option value='$row3[nr]' $sel>", $row3 ['abt'], "</option>";
						}
						echo "</select>";
						echo "</div>";
					}
					break;
				case 5 :
					// spezielle Behandlung der MA-Typen
					echo "<div class='$Pformat[$i]'>";
					echo "<select name='$Pname[$i]' size='1'>";
					// in Feldeinlesen
					echo "<option value=0>keine Auswahl</option>";
					foreach ( $FMaTyp as $key => $feld ) {
						$sel = '';
						if ($key == $row ['matyp']) {
							$sel = 'selected';
						}
						echo "<option value='$key' $sel>", $feld, "</option>";
					}
					echo "</select>";
					echo "</div>";
					break;
				default :
					echo "<div class='$Pformat[$i]'><input type='text' name='$name' value='$wert' size='$laenge'> </input></div>";
			}
		}
		echo "<div class='$Pformat[$i]'><input type='checkbox' name='$Pname[$i]' value=1></input></div>";
		
		if ($mRecht > KBerLesen) {
			$text = KTspeichern;
			echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
			echo "</form>";
		}
		
		if ($PUser == $row ['bname']) {
			$text = "Wollen Sie ihr Passwort wirklich ändern?";
			$abfrage = "onSubmit='return okabfrage(\"$text\")'";
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target='' $abfrage></div>";
			echo "<input type='hidden' name='Pid'    value='$row[uid]'></input>";
			echo "<input type='hidden' name='Pzeit'  value='$row[zeit]'></input>";
			echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
			echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
			echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
			echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
			echo "<input type='hidden' name='Pweg'     value='5'></input>";
			echo "<input type='hidden' name='$Pfsucher[2]'   value='$Pfswert[2]'></input>";
			echo "<input type='hidden' name='$Pfsucher[4]'   value='$Pfswert[4]'></input>";
			echo "<div class='ffeld150'><input type='text' name='Ppw' value=''></input></div>";
			$text = KTPwaendern;
			echo "<div class='ffeld100'><input type='submit'  name='senden' value='$text'></input></form></div>";
		} else {
			// Passwort zurücksetzen
			if ($mRecht > KBerAendern) {
				$text = "Wollen Sie das Passwort des Benutzers: \\n" . $row ['nname'] . " \\nwirklich zurücksetzen?";
				$abfrage = "onSubmit='return okabfrage(\"$text\")'";
				echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target='' $abfrage></div>";
				echo "<input type='hidden' name='Pid'    value='$row[uid]'></input>";
				echo "<input type='hidden' name='Pzeit'  value='$row[zeit]'></input>";
				echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
				echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
				echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
				echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
				echo "<input type='hidden' name='Pweg'     value='5'></input>";
				echo "<input type='hidden' name='$Pfsucher[2]'   value='$Pfswert[2]'></input>";
				echo "<input type='hidden' name='$Pfsucher[4]'   value='$Pfswert[4]'></input>";
				$text = KTPwreset;
				echo "<div class='ffeld200'><input type='submit'  name='senden' value='$text'></input></form></div>";
			}
			
			// Datensatz löschen
			if ($mRecht > 99) {
				$text = "Wollen Sie den Benutzer: \\n" . $row ['nname'] . " \\nwirklich löschen?";
				$abfrage = "onSubmit='return okabfrage(\"$text\")'";
				echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target='' $abfrage></div>";
				echo "<input type='hidden' name='Pid'    value='$row[uid]'></input>";
				echo "<input type='hidden' name='Pzeit'  value='$row[zeit]'></input>";
				echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
				echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
				echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
				echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
				echo "<input type='hidden' name='Pweg'     value='5'></input>";
				echo "<input type='hidden' name='$Pfsucher[2]'   value='$Pfswert[2]'></input>";
				echo "<input type='hidden' name='$Pfsucher[4]'   value='$Pfswert[4]'></input>";
				$text = KTloeschen;
				echo "<div class='ffeld100'><input type='submit'  name='senden' value='$text'></input></form></div>";
			}
		}
		echo "</div>"; // Ende der Zeile
		$z ++;
	}
	echo "</div>";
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
// <script langauge="JavaScript">parent.frames["menue"].location.href="A_M_anlagen.php?senden=1";</script>
?>


</body>
