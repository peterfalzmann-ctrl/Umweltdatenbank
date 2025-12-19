<?php
header ( 'content-type: text/html; charset=utf-8' );
// Dokumente hochladen
session_start ();
$_SESSION ['aktiv'] = 4;
require_once ('A_M_anlagen00M.php');
$_SESSION ['aktiv'] = 0;

require_once ('cl_dokumente.php');
require_once ('cl_anlagen.php');
require_once ('cl_recht.php');
require_once ('cl_user.php');
require_once ('datum.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');

$Pid = $_POST ['Pid']; // Nummer der Anlage
// Hier Benutzersteuerung einbauen
$user = new cl_user ();
$anlage = new cl_anlagen ();

$PUser = $_SESSION ['MUser'];
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}

$mRecht = 0;
$mRecht = substr ( $user->BAnlagen, 7, 1 );

$delta = 120;
$Pu = 0;
$Pweg = 0;
$bed = "";
$nor = ' and ';
$Pauf = ' desc';
$Pindex = 0;
$Startsuche = ' where ';
$sorter = ' order by datum desc';

// hier stehen die Feldnamen für die Sortierung
$Pfeld = array (
		'datum',
		'beschreibung',
		'kategorie',
		'grundlage',
		'typ',
		'' 
);
$Psortfeld = array (
		'datumsql',
		'beschreibung',
		'kategorie',
		'grundlage',
		'typ',
		'' 
);
// Hier stehen die Feldnamen für die Anzeige in der überschrift
$Pueber = array (
		'Datum',
		'Beschreibung',
		'Kategorie',
		'Recht',
		'Typ',
		'ausgewählt' 
);

$Pdis = array (
		'',
		'',
		'disabled',
		'disabled',
		'disabled',
		'disabled',
		'' 
);

// Hier stehen die Formate für die einzelnen Felder
$laengemodnr = 30; // bis zu diesem Zeichen wir der Substring angezeigt
$laengezeinr = 30; // bis zu diesem Zeichen wir der Substring angezeigt
$Pformat = array (
		'ffeld150',
		'ffeld400',
		'ffeld300',
		'ffeld200',
		'ffeld400',
		'ffeld100' 
);
$Maxfeld = sizeof ( $Pfeld ); // Maximale Anzahl der Felder in der überschrift
                              
// In diesem Feld wird die Anzeige für den Sortierungspfeil untergebracht
$Ppfeil = array (
		$Maxfeld 
);
for($i = 0; $i <= $Maxfeld; $i ++) {
	$Ppfeil [$i] = ' ';
}
$Ppfeil [0] = "<img src='pfeilunten.jpg'></img>";

// Suchbegriffe zunächst leer
$PSdatumv = '';
$PSdatumb = '';
$PSbeschreibung = '';
$PSkat = '';
$PSzug = '';
$PSgrundlagen = '';
$PStyp = '';

$bed1 = '';

$tabelle = 'dokumente';
$Ptext = '';

$bildext = '.jpg'; // nur
                   // jpg-Bilder
                   // zulässig
$dokordner = 'doku/';

$user = new cl_user ();
$anlage = new cl_anlagen ();
$recht = new cl_recht ();
$doku = new cl_dokumente ();
$dat = new datum ();

if (isset ( $_POST ['senden'] )) {
	// f (($_POST['senden'] == KTsuchen) or ($_POST['senden'] == KESeite) or ($_POST['senden'] == KVSeite) or ($_POST['senden'] == KNSeite) or ($_POST['senden'] == KLSeite)) {
	// f (($_POST['senden'] == KTsuchen)) {
	// Sortierungen setzen
	if (isset ( $_POST ['sorter'] )) {
		$sorter = $_POST ['sorter'];
	}
	$Ppfeilindex = $_POST ['Pindex'];
	$Pindex = $_POST ['Pindex'];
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
	
	// Suchbegriffe setzen
	$PSdatumv = $_POST ['PSdatumv'];
	$PSdatumb = $_POST ['PSdatumb'];
	$PSbeschreibung = $_POST ['PSbeschreibung'];
	$PSkat = $_POST ['PSkat'];
	$PSzug = $_POST ['PSzug'];
	$PSgrundlagen = $_POST ['PSgrundlagen'];
	$PStyp = $_POST ['PStyp'];
	//
	$bed = $Startsuche;
	
	if (($PSdatumv != '')) {
		$Psudatumv = $dat->sqldatum2 ( $PSdatumv );
		$bed1 = " (datum = '$Psudatumv' ) ";
		if ($PSdatumb != '') {
			$Psudatumb = $dat->sqldatum2 ( $PSdatumb );
			$bed1 = " (d.datum >= '$Psudatumv' ) and (d.datum <= '$Psudatumb')";
		}
		$bed = bedingung ( $bed, $bed1, $nor, $Startsuche );
	}
	if ($PSbeschreibung != '') {
		$bed1 = " d.beschreibung like '%$PSbeschreibung%'";
		$bed = bedingung ( $bed, $bed1, $nor, $Startsuche );
	}
	if ($PSkat != '') {
		$bed1 = "r.kategorie = '$PSkat' ";
		$bed = bedingung ( $bed, $bed1, $nor, $Startsuche );
	}
	if ($PSgrundlagen != '') {
		$bed1 = "r.recht = '$PSgrundlagen' ";
		$bed = bedingung ( $bed, $bed1, $nor, $Startsuche );
	}
	if ($PStyp != '') {
		$bed1 = "r.typ = '$PStyp'";
		$bed = bedingung ( $bed, $bed1, $nor, $Startsuche );
	}
	if ($PSzug == 1) {
		$bed1 = "a.anlage IS NOT NULL and a.anlage = '$Pid'";
		$bed = bedingung ( $bed, $bed1, $nor, $Startsuche );
	}
	// bed = bedingung($bed, $werksbedingung, $nor, $Startsuche);
	// $bed = bedingung ( $bed, $bed4, $nor, $Startsuche );
	if ($bed == $Startsuche) {
		$bed = $bed . ' 1 ';
	}
	
	if ($_POST ['senden'] == KTzuordnen) {
		$Pdok = $_POST ['Pdok'];
		$Pzug = $_POST ['Pzug'];
		$Pzeit = $_POST ['Pzeit'];
		if ($Pzug == 1) {
			if ($anlage->neuedoku ( $Pid, $Pdok, $PUser )) {
				$Ptext = 'Dokument erfolgreich zugeordnet!';
			}
		}
	}

	if ($_POST ['senden'] == KTwegnehmen) {
		$Pdok = $_POST ['Pdok'];
		$Pzug = $_POST ['Pzug'];
		$Pzeit = $_POST ['Pzeit'];
		if ($Pzug == 0) {
			if ($anlage->loeschedoku ( $Pid, $Pdok, $Pzeit, $PUser )) {
				$Ptext = 'Dokument erfolgreich entfernt!';
			}
		}
	}
	if (($_POST ['senden'] == 'sortieren')) {
		$Pindex = $_POST ['Pindex'];
		if ($Pauf == ' asc') {
			$Pauf = ' desc';
			$Ppfeil [$Ppfeilindex] = "<img src='pfeilunten.jpg'></img>";
		} else {
			$Pauf = ' asc';
			$Ppfeil [$Ppfeilindex] = "<img src='pfeiloben.jpg'></img>";
		}
		$sorter = ' order by ' . $Psortfeld [$Pindex] . '' . $Pauf;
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

// Die Blätterfunktion setzen
$eSaktiv = '';
$vSaktiv = '';
$nSaktiv = '';
$lSaktiv = '';

if ($doku->anzahldokurechte ( $bed, $Pid )) {
	$rowanzahl = $doku->resanzahl->fetch_assoc ();
	$Anzahl = $rowanzahl ['Anzahl'];
}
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
require_once ('htmlcode1.php');
echo "<TITLE>Dokumente</TITLE>";
require_once ('htmlcode2.php');
echo "<div class='zeile'>&nbsp;</div>";

$feldtype = 'text';
$flegende = 'ffeld100 fett';
$ftrenner = 'ffeld100';
$farbe = '';

// Neuaufnahme
$z = 0;
$zeifarb = zeilenfarbe ( $z ++ );
echo "<div class='zeile0fix hellgrau'>";

if ($anlage->sucheid ( $Pid )) {
	if ($rowanlage = $anlage->ridsuche->fetch_assoc ()) {
		echo "<div class='ffeld300'>Anlage: ", $Pid, " ", $rowanlage ['bez'], "</div>";
		echo "<div class='ffeld100'>&nbsp;</div>";
	}
}

$Seiten = Seitenanzahl ( $Anzahl, $delta );
if ($Seiten > KSeiten) {
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='PUser'     value='$PUser'></input>";
	echo "<input type='hidden' name='Pid'       value='$Pid'></input>";
	echo "<input type='hidden' name='Pu'        value='$Pu'></input>";
	echo "<input type='hidden' name='Pindex'    value='$Pindex'></input>";
	echo "<input type='hidden' name='Pauf'      value='$Pauf'></input>";
	echo "<input type='hidden' name='PSdatumv'  value='$PSdatumv'></input>";
	echo "<input type='hidden' name='PSdatumb'  value='$PSdatumb'></input>";
	echo "<input type='hidden' name='PSkat'     value='$PSkat'></input>";
	echo "<input type='hidden' name='PSzug'     value='$PSzug'></input>";
	echo "<input type='hidden' name='PSgrundlagen'     value='$PSgrundlagen'></input>";
	echo "<input type='hidden' name='PStyp'     value='$PStyp'></input>";
	echo "<input type='hidden' name='PSbeschreibung'     value='$PSbeschreibung'></input>";
	echo "<input type='hidden' name='Psorter'     value='$sorter'></input>";
	
	$text = KESeite;
	echo "<div class='ffeld100'><input type='submit' name='senden' $eSaktiv value='$text'></input></div>";
	$text = KVSeite;
	echo "<div class='ffeld120'><input type='submit' name='senden' $vSaktiv value='$text'></input></div>";
	$text = KNSeite;
	echo "<div class='ffeld120'><input type='submit' name='senden' $nSaktiv value='$text'></input></div>";
	$text = KLSeite;
	echo "<div class='ffeld120'><input type='submit' name='senden' $lSaktiv value='$text'></input></form></div>";
	
	echo "<div class='ffeld200'>Seite: ", sprintf ( '%01.0d', ceil ( $Pu / $delta ) + 1 ), " von ", sprintf ( '%01.0d', $Seiten );
	echo "</div>";
}
// cho "<div class='ffeld200'>Datensätze von:</div>";
// obereGrenze = min ( $Pu + $delta, $Anzahl );
// cho "<div class='ffeld200'>", $Pu+1, " bis: ", $obereGrenze, "</div>";
echo "<div class='ffeld200'>Datensätze: ", $Anzahl, "</div>";

echo "</form>";
if ($Ptext != '') {
	$farbe = 'gruen';
}
echo "<div class='ffeld400 $farbe'>$Ptext</div>";
echo "</div>";

echo "</div>";

$zeifarb = zeilenfarbe ( $z ++ );

echo "<div class='zeile1fix'>";
echo "<div class='$Pformat[0]'>&nbsp;</div>";
for($i = 0; $i < $Maxfeld; $i ++) {
	$text = $Pformat [$i];
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
	echo "<input type='hidden' name='Pid'      value='$Pid'></input>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'   value='$i'></input>";
	echo "<input type='hidden' name='PSdatumv'  value='$PSdatumv'></input>";
	echo "<input type='hidden' name='PSdatumb'  value='$PSdatumb'></input>";
	echo "<input type='hidden' name='PSbeschreibung'     value='$PSbeschreibung'></input>";
	echo "<input type='hidden' name='PSkat'     value='$PSkat'></input>";
	echo "<input type='hidden' name='PSzug'     value='$PSzug'></input>";
	echo "<input type='hidden' name='PSgrundlagen'     value='$PSgrundlagen'></input>";
	echo "<input type='hidden' name='PStyp'     value='$PStyp'></input>";
	
	echo "<input type='hidden' name='senden'   value='sortieren'></input>";
	echo "<div class='$text'><input type='submit' $Pdis[$i] name='PSorter' value='$Pueber[$i]'></input>", $Ppfeil [$i], "</form></div>";
}
echo "</div>";

// f ($doku->suchedokumente ( $Pu, $delta, $bed, $sorter )) {
if ($doku->findedokurechte ( $Pu, $delta, $bed, $sorter, $Pid )) {
	// Such- und Filterkriterien
	echo "<div class='zeile2fix'>";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
	echo "<input type='hidden' name='Pid'      value='$Pid'></input>";
	echo "<input type='hidden' name='PSzug'    value='0'></input>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
	
	// cho "<div class='ffeld20'>&nbsp;</div>";
	echo "<div class='$Pformat[0]'><input type='text' name='PSdatumv' value='$PSdatumv' size=10 maxlenght=10></input></div>";
	echo "<div class='$Pformat[0]'><input type='text' name='PSdatumb' value='$PSdatumb' size=10 maxlenght=10></input></div>";
	echo "<div class='$Pformat[1]'><input type='text' name='PSbeschreibung' value='$PSbeschreibung' size=100></input></div>";
	
	// Kategorien
	$katsql = "Select nr, kategorie, kuerzel from rkategorie where 1 order by kategorie asc";
	$katres = $recht->db->senden ( $katsql );
	echo "<div class='$Pformat[2]'>";
	echo "<select name='PSkat' size=1>";
	echo "<option value=''>alle Kategorien</option>";
	while ( $rowkat = $katres->fetch_assoc () ) {
		if ($PSkat == $rowkat ['nr']) {
			echo "<option value='$rowkat[nr]' selected>", $rowkat ['kuerzel'] . ' - ' . $rowkat ['kategorie'], "</option>";
		} else {
			echo "<option value='$rowkat[nr]'>", $rowkat ['kuerzel'] . ' - ' . $rowkat ['kategorie'], "</option>";
		}
	}
	echo "</select></div>";
	
	// Grundlage
	$glsql = "Select nr, grundlage from rgrundlage where 1 order by grundlage asc";
	$glres = $recht->db->senden ( $glsql );
	echo "<div class='$Pformat[3]'>";
	echo "<select name='PSgrundlagen' size=1>";
	echo "<option value=''>alle Grundlagen</option>";
	while ( $rowgl = $glres->fetch_assoc () ) {
		if ($PSgrundlagen == $rowgl ['nr']) {
			echo "<option value='$rowgl[nr]' selected>", $rowgl ['grundlage'], "</option>";
		} else {
			echo "<option value='$rowgl[nr]'>", $rowgl ['grundlage'], "</option>";
		}
	}
	echo "</select></div>";
	// Typen
	
	$typsql = "Select nr, typ from rtyp where 1 order by typ asc";
	$typres = $recht->db->senden ( $typsql );
	// Typ
	echo "<div class='$Pformat[4]'>";
	echo "<select name='PStyp' size=1>";
	echo "<option value=''>alle Typen</option>";
	while ( $rowtyp = $typres->fetch_assoc () ) {
		if ($PStyp == $rowtyp ['nr']) {
			echo "<option value='$rowtyp[nr]' selected>", $rowtyp ['typ'], "</option>";
		} else {
			echo "<option value='$rowtyp[nr]'>", $rowtyp ['typ'], "</option>";
		}
	}
	echo "</select></div>";
	
	echo "<div class='ffeld50'>";
	if ($PSzug == '1') {
		echo "<input type='checkbox' checked name='PSzug' value='0'></input>";
	} else {
		echo "<input type='checkbox' name='PSzug' value='1'></input>";
	}
	echo "</div>";
	
	$text = KTsuchen;
	echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
	echo "</div>"; // Ende der Zeile
	echo "<div id='tabellenliste3'>";
	// ####### Ende Such- und Filterfunktionen ############
	while ( $row = $doku->rdoku->fetch_assoc () ) {
		$zeifarb = zeilenfarbe ( $z ++ );
		echo "<div class='zeile $zeifarb'>";
		if ($mRecht > KBerLesen) {
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
			echo "<input type='hidden' name='Pid'  value='$Pid'></input>";
			echo "<input type='hidden' name='Pdok'  value='$row[id]'></input>";
			echo "<input type='hidden' name='Pzeit' value='$row[zeit]'></input>";
			echo "<input type='hidden' name='Pzug' value='0'></input>";
			
			echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
			echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
			echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
			echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
			
			// Suchbegriffe übergeben
			echo "<input type='hidden' name='PSdatumv'  value='$PSdatumv'></input>";
			echo "<input type='hidden' name='PSdatumb'  value='$PSdatumb'></input>";
			echo "<input type='hidden' name='PSbeschreibung'     value='$PSbeschreibung'></input>";
			echo "<input type='hidden' name='PSkat'     value='$PSkat'></input>";
			echo "<input type='hidden' name='PSgrundlagen'     value='$PSgrundlagen'></input>";
			echo "<input type='hidden' name='PStyp'     value='$PStyp'></input>";
			echo "<input type='hidden' name='PSzug'     value='$PSzug'></input>";
			
			echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
		}
		// cho "<div class='$Pformat[0]'><input type='text' name='Pdok' value='$row[id]' size=10 ></input></div>";
		echo "<div class='$Pformat[0]'><input type='text' name='Pdatum' value='$row[datum]' size=10 ></input></div>";
		echo "<div class='$Pformat[0]'>&nbsp;</div>";
		// cho "<div class='ffeld250'><input type='text' disabled name='' value='$row[name]' size=30 ></input></div>";
		// doku->bildvorschau ( $row ['intname'] );
		// cho "<div class='$Pformat[2]'>";
		// cho "<a href='$doku->bildlink' target='_blank'><img src='$doku->vsbild' width='$doku->breite'></a></div>";
		
		echo "<div class='$Pformat[1]'><input type='text' name='Pbes' value='$row[bes]' size=70 maxlength=120></input></div>";
		echo "<div class='$Pformat[2]'><input type='text' name='' value='$row[kategorie]' ></input></div>";
		echo "<div class='$Pformat[3]'><input type='text' name='' value='$row[grundlage]' ></input></div>";
		echo "<div class='$Pformat[4]'><input type='text' name='' value='$row[typ]' size=50></input></div>";
		
		if ($mRecht > KBerLesen) {
			echo "<div class='ffeld50'>";
			if ($row ['ok'] == '1') {
				$text = KTwegnehmen;
				echo "<input type='checkbox' checked name='Pzug' value='0'></input>";
			} else {
				$text = KTzuordnen;
				echo "<input type='checkbox' name='Pzug' value='1'></input>";
			}
			echo "</div>";
			echo "<div class='ffeld70'><input type='submit' name='senden' value='$text'></input></form></div>";
		}
		
		echo "</div>";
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

?>

</body>
