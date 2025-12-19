<?php
// STAMMDATEN _ RECHT 0

session_start ();
header ( 'Content-Type: text/html; charset=UTF-8' );

$_SESSION ['aktiv'] = 0;

require_once ('A_M_verw10.php');
require_once ('cl_recht.php');
require_once ('meine_daten.php');

$tabelle = 'recht';
$delta = 200;
$farbe = 'hellblau';
$KTitel = 'Recht';

$Pweg = 0;
$bed = '';
$Pindex = 0;
$Pauf = ' asc';
$Startsuche = ' where ';

$Ptext = '';
$Pkat = '';
$Ptyp = '';
$Precht = '';

$Pskat = '';
$Pstyp = '';
$Psrecht = '';

$bed1 = '';
$bed2 = '';
$bed3 = '';

$Pnr = '';
$Pzeit = '';

$loetext1 = "Wollen Sie dieses Recht: ";
$loetext2 = "wirklich löschen";

$Pfeld = array (
		'r.kategorie',
		'r.recht',
		'r.typ',
		'r.bemerkung' 
);
$Palias = array (
		'kategorie',
		'recht',
		'typ',
		'bem' 
);
$Maxfeld = sizeof ( $Pfeld );

$Pueber = array (
		'Kategorie',
		'Rechtsgrundlagen',
		'Typ',
		'Bemerkung' 
);

$Pdis = array (
		'',
		'',
		'',
		'' 
);

$Pformat = array (
		'ffeld300',
		'ffeld200',
		'ffeld400',
		'ffeld600' 
);

$Ppfeil = array (
		$Maxfeld 
);
for($i = 0; $i <= $Maxfeld; $i ++) {
	$Ppfeil [$i] = ' ';
}

$user = new cl_user ();
$recht = new cl_recht ();

$Pfeiloben = 'pfeiloben.jpg'; // Pfeilo;
$Pfeilunten = 'pfeilunten.jpg'; // Pfeilu;

$sorter = ' order by ' . $Pfeld [$Pindex] . '' . $Pauf;
$Ppfeil [$Pindex] = "<img src='$Pfeiloben'></img>";

// SQL-Statements
$katsql = "Select nr, kategorie, kuerzel from rkategorie where 1 order by kategorie asc";
$typsql = "Select nr, typ from rtyp where 1 order by typ asc";
$glsql = "Select nr, grundlage from rgrundlage where 1 order by grundlage asc";
$katres = $recht->db->senden ( $katsql );
$typres = $recht->db->senden ( $typsql );
$glres = $recht->db->senden ( $glsql );

if (! isset ( $_POST ['Pu'] )) {
	$Pu = 0;
} else {
	$Pu = $_POST ['Pu'];
}
if (isset ( $_POST ['senden'] )) {
	$Pweg = blaettern ( $_POST ['senden'] );
}
$eSaktiv = '';
$vSaktiv = '';
$nSaktiv = '';
$lSaktiv = '';

$stil = '';

if (! isset ( $_SESSION ['MUser'] )) {
	echo "Bitte melden Sie sich neu an!!";
	FensterZu ();
} else {
	// Berechtigungen setzen
	// der Benutzer stammt aus der Session
	$PUser = $_SESSION ['MUser'];
	$user = new cl_user ();
	if (! $user->stelleberechtigung ( $PUser )) {
		die ();
	}
	$mRecht = substr ( $user->BStammdaten, 1, 1 );
	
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
			$Ppfeil [$Ppfeilindex] = "<img src='$Pfeiloben'></img>";
		} else {
			$Ppfeil [$Ppfeilindex] = "<img src='$Pfeilunten'></img>";
		}
		$sorter = ' order by ' . $Pfeld [$Pindex] . '' . $Pauf;
		$Pskat = $_POST ['Pskat'];
		$Pstyp = $_POST ['Pstyp'];
		$Psrecht = $_POST ['Psrecht'];
		$bed = $Startsuche;
		$nor = ' and';
		if ($Pskat != '') {
			$bed1 = " r.kategorie like '%$Pskat%' ";
		}
		if ($Pstyp != '') {
			$bed2 = " r.typ like '%$Pstyp%'";
		}
		if ($Psrecht != '') {
			$bed3 = " r.recht like '%$Psrecht%'";
		}
		
		$bed = bedingung ( $bed, $bed1, $nor, $Startsuche );
		$bed = bedingung ( $bed, $bed2, $nor, $Startsuche );
		$bed = bedingung ( $bed, $bed3, $nor, $Startsuche );
		
		if ($bed == $Startsuche) {
			$bed = $bed . '1';
		}
		//
		if (($_POST ['senden'] == KTspeichern)) {
			$Pnr = $_POST ['Pnr'];
			$Pkat = $_POST ['Pkat'];
			$Precht = $_POST ['Precht'];
			if (! $Precht > 0) {
				$Precht = 0;
			}
			$Ptyp = $_POST ['Ptyp'];
			if (! $Ptyp > 0) {
				$Ptyp = 0;
			}
			$Pbem = $_POST ['Pbem'];
			$Pzeit = $_POST ['Pzeit'];
			if ($recht->aendern ( $Pnr, $Pkat, $Precht, $Ptyp, $Pbem, $PUser, $Pzeit )) {
				// ok
				$bed = $bed . '1';
			}
		}
		if (($_POST ['senden'] == 'neues Recht')) {
			if ($recht->neuesRecht ( $PUser )) {
				// ok
			}
		}
		if (($_POST ['senden'] == KTaktual)) {
			$sorter = $_POST ['Psorter'];
		}
		if (($_POST ['senden'] == 'loeschen')) {
			$Pnr = $_POST ['Pnr'];
			$Pzeit = $_POST ['Pzeit'];
			$delsql = "Delete from recht where nr = '$Pnr' and ((zeitstempel is NULL) or (zeitstempel = '$Pzeit') )";
			if ($recht->db->repl ( $delsql )) {
				$Ptext = "Datensatz erfolgreich gelöscht";
			}
		}
		
		if (($_POST ['senden'] == KTsort)) {
			if ($Pauf == ' asc') {
				$Pauf = ' desc';
				$Ppfeil [$Ppfeilindex] = "<img src='$Pfeilunten'></img>";
			} else {
				$Pauf = ' asc';
				$Ppfeil [$Ppfeilindex] = "<img src='$Pfeiloben'></img>";
			}
			$sorter = ' order by ' . $Pfeld [$Pindex] . '' . $Pauf;
		}
	}
	$recht->sql2 = "Select count(*) as 'Anzahl' from " . $tabelle . " as r  " . $bed;
	$recht->sql2 = $recht->sql2 . " ";
	
	$Anzahl = $recht->Anzahl ();
	
	$Pu = umschalter ( $Pweg, $Pu, $delta, $Anzahl );
	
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
	
	require_once ('htmlcode1.php');
	echo "<TITLE>", KFirmenkuerzel . ' - ' . KProg, "</TITLE>";
	require_once ('htmlcode2.php');
	
	echo "<div class='zeile0fix hellgruen'>";
	
	if ($mRecht > KBerLesen) {
		$text = "Wollen Sie wirklich eine neues Recht erfassen?";
		$abfrage = "onSubmit='return okabfrage(\"$text\")'";
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' $abfrage target=''></div>";
		echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
		echo "<input type='hidden' name='Pnr'   value='0'></input>";
		echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
		echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
		echo "<input type='hidden' name='Pskat'  value='$Pskat'></input>";
		echo "<input type='hidden' name='Pstyp'   value='$Pstyp'></input>";
		echo "<input type='hidden' name='Psrecht'   value='$Psrecht'></input>";
		
		$text = 'neues Recht';
		echo "<div class='ffeld200'><input type='submit' name='senden' value='$text'></input></form></div>";
	}
	
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pskat'  value='$Pskat'></input>";
	echo "<input type='hidden' name='Pstyp'   value='$Pstyp'></input>";
	echo "<input type='hidden' name='Psrecht'   value='$Psrecht'></input>";
	echo "<input type='hidden' name='Pbed'     value='$bed'></input>";
	echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
	$text = KTaktual;
	echo "<div class='ffeld200'><input type='submit' name='senden' value='$text'></input></div>";
	echo "</form>";
	$farbe = '';
	if ($Ptext != '') {
		$farbe = 'gruen';
	}
	
	echo "<div class='ffeld400'>Anzahl Datensätze: ", $Anzahl, "</div>";
	$Seiten = (((($Anzahl - 1) / $delta) + 1));
	if ($Seiten > 1) {
		echo "<div class='dform'>";
		echo "<form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
		echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
		echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
		echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
		echo "<input type='hidden' name='Pskat'    value='$Pskat'></input>";
		echo "<input type='hidden' name='Pstyp'    value='$Pstyp'></input>";
		echo "<input type='hidden' name='Psrecht'  value='$Psrecht'></input>";
		echo "<input type='hidden' name='Pbed'     value='$bed'></input>";
		
		$text = KESeite;
		echo "<div class='ffeld100'><input type='submit' name='senden' $eSaktiv value='$text'></input></div>";
		$text = KVSeite;
		echo "<div class='ffeld150'><input type='submit' name='senden' $vSaktiv value='$text'></input></div>";
		$text = KNSeite;
		echo "<div class='ffeld150'><input type='submit' name='senden' $nSaktiv value='$text'></input></div>";
		$text = KLSeite;
		echo "<div class='ffeld150'><input type='submit' name='senden' $lSaktiv value='$text'></input></form></div>";
		
		echo "<div class='ffeld150'>Seite: ", sprintf ( '%01.0d', ceil ( $Pu / $delta ) + 1 ), " von ", sprintf ( '%01.0d', ($Anzahl / $delta) + 1 ), "</div>";
	}
	
	echo "<div class='ffeld400 $farbe'>$Ptext</div>";
	echo "</div>"; // Ende
	               // der
	               // Zeile
	               
	// #######
	               // Suchfunktionen
	if ($recht->Suche ( $Pu, $delta, $bed, $sorter )) {
		$feldtype = 'text';
		
		echo "<div class='zeile1fix hellgrau'>";
		for($i = 0; $i < $Maxfeld; $i ++) {
			$text = $Pformat [$i] . ' fett';
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
			echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
			echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
			echo "<input type='hidden' name='Pindex'   value='$i'></input>";
			echo "<input type='hidden' name='Pskat'    value='$Pskat'></input>";
			echo "<input type='hidden' name='Pstyp'    value='$Pstyp'></input>";
			echo "<input type='hidden' name='Psrecht'  value='$Psrecht'></input>";
			
			echo "<input type='hidden' name='Pbed'     value='$bed'></input>";
			$uebergeben = KTsort;
			echo "<input type='hidden' name='senden'   value='$uebergeben'></input>";
			echo "<div class='$text'><input type='submit' $Pdis[$i] name='PSorter' value='$Pueber[$i]'></input>", $Ppfeil [$i], "</form></div>";
		}
		echo "</div>";
		
		// Such- und Filter
		echo "<div class='zeile2fix hellgrau'>";
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
		echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
		echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
		echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
		
		// Kategorien
		echo "<div class='$Pformat[0]'>";
		echo "<select name='Pskat' size=1>";
		echo "<option value=''>alle Kategorien</option>";
		while ( $rowkat = $katres->fetch_assoc () ) {
			if ($Pskat == $rowkat ['nr']) {
				echo "<option value='$rowkat[nr]' selected>", $rowkat ['kuerzel'] . ' - ' . $rowkat ['kategorie'], "</option>";
			} else {
				echo "<option value='$rowkat[nr]'>", $rowkat ['kuerzel'] . ' - ' . $rowkat ['kategorie'], "</option>";
			}
		}
		echo "</select></div>";
		
		// Grundlage
		echo "<div class='$Pformat[1]'>";
		echo "<select name='Psrecht' size=1>";
		echo "<option value=''>alle Grundlagen</option>";
		while ( $rowgl = $glres->fetch_assoc () ) {
			if ($Psrecht == $rowgl ['nr']) {
				echo "<option value='$rowgl[nr]' selected>", $rowgl ['grundlage'], "</option>";
			} else {
				echo "<option value='$rowgl[nr]'>", $rowgl ['grundlage'], "</option>";
			}
		}
		echo "</select></div>";
		
		// Typ
		echo "<div class='$Pformat[2]'>";
		echo "<select name='Pstyp' size=1>";
		echo "<option value=''>alle Typen</option>";
		while ( $rowtyp = $typres->fetch_assoc () ) {
			if ($Pstyp == $rowtyp ['nr']) {
				echo "<option value='$rowtyp[nr]' selected>", $rowtyp ['typ'], "</option>";
			} else {
				echo "<option value='$rowtyp[nr]'>", $rowtyp ['typ'], "</option>";
			}
		}
		echo "</select></div>";
		
		$text = KTsuchen;
		// cho "<div class='ffeld100'>&nbsp;</div>";
		echo "<div class='ffeld200'><input type='submit' name='senden' value='$text'></input></form></div>";
		echo "</div>";
		echo "<div id='listenbox'>";
		$z = 1;
		
		while ( $row = $recht->vsuche->fetch_assoc () ) {
			$zeifarb = zeilenfarbe ( $z );
			$rkat = '';
			echo "<div class='zeileadr $zeifarb'>";
			if ($mRecht > KBerLesen) {
				echo "<div class='dform'><form method='POST' action='' target=''></div>";
				echo "<input type='hidden' name='PUser'  value='$PUser'></input>";
				echo "<input type='hidden' name='Pnr'    value='$row[nr]'></input>";
				echo "<input type='hidden' name='Pzeit'  value='$row[zeit]'></input>";
				echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
				echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
				echo "<input type='hidden' name='Pskat'    value='$Pskat'></input>";
				echo "<input type='hidden' name='Pstyp'    value='$Pstyp'></input>";
				echo "<input type='hidden' name='Psrecht'  value='$Psrecht'></input>";
			}
			// Kategorien
			$katres2 = $recht->db->senden ( $katsql );
			echo "<div class='$Pformat[0]'>";
			echo "<select name='Pkat' size=1>";
			echo "<option value=''></option>";
			while ( $rowk2 = $katres2->fetch_assoc () ) {
				if ($row ['kategorie'] == $rowk2 ['nr']) {
					echo "<option value='$rowk2[nr]' selected>", $rowk2 ['kuerzel'] . ' - ' . $rowk2 ['kategorie'], "</option>";
					$rkat = $rowk2 ['kategorie'];
				} else {
					echo "<option value='$rowk2[nr]'>", $rowk2 ['kuerzel'] . ' - ' . $rowk2 ['kategorie'], "</option>";
				}
			}
			echo "</select></div>";
			
			// Grundlage
			$glres2 = $recht->db->senden ( $glsql );
			echo "<div class='$Pformat[1]'>";
			echo "<select name='Precht' size=1>";
			echo "<option value=''></option>";
			while ( $rowgl = $glres2->fetch_assoc () ) {
				if ($row ['recht'] == $rowgl ['nr']) {
					echo "<option value='$rowgl[nr]' selected>", $rowgl ['grundlage'], "</option>";
				} else {
					echo "<option value='$rowgl[nr]'>", $rowgl ['grundlage'], "</option>";
				}
			}
			echo "</select></div>";
			
			// Typ
			$typres2 = $recht->db->senden ( $typsql );
			echo "<div class='$Pformat[2]'>";
			echo "<select name='Ptyp' size=1>";
			echo "<option value=''></option>";
			while ( $rowtyp = $typres2->fetch_assoc () ) {
				if ($row ['typ'] == $rowtyp ['nr']) {
					echo "<option value='$rowtyp[nr]' selected>", $rowtyp ['typ'], "</option>";
				} else {
					echo "<option value='$rowtyp[nr]'>", $rowtyp ['typ'], "</option>";
				}
			}
			echo "</select></div>";
			echo "<div class='$Pformat[3]'><input type='text' name='Pbem' value='$row[bem]' size=100></input></div>";
			$text = KTspeichern;
			echo "<div class='ffeld100'>&nbsp;</div>";
			if ($mRecht > KBerLesen) {
			echo "<div class='ffeld200'><input type='submit' name='senden' value='$text'></input></form></div>";
			}
			
			if ($recht->rrloeschenok ( $row ['nr'] )) {
				// Datensatz
				// löschen
				if ($mRecht > KBerAendern) {
					$text = $loetext1 . " \\n" . $rkat . " \\n" . $loetext2;
					$abfrage = "onSubmit='return okabfrage(\"$text\")'";
					echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' $abfrage target=''>";
					echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
					echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
					echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
					echo "<input type='hidden' name='Pnr'      value='$row[nr]'></input>";
					echo "<input type='hidden' name='Pzeit'    value='$row[zeit]'></input>";
					echo "<input type='hidden' name='Pskat'    value='$Pskat'></input>";
					echo "<input type='hidden' name='Pstyp'    value='$Pstyp'></input>";
					echo "<input type='hidden' name='Psrecht'  value='$Psrecht'></input>";
					echo "<input type='hidden' name='senden'   value='loeschen'></input>";
					echo "<input type='image'  name='' src='gifs/6.ico' width='20' alt='löschen'></input></form></div>";
				}
			}
			echo "</div>";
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
}
?>

</body>
