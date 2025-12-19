<?php
header ( 'content-type: text/html; charset=utf-8' );
// Dokumente hochladen
session_start ();
$_SESSION ['aktiv'] = 1;
require_once ('A_M_anlagen.php');
$_SESSION ['aktiv'] = 0;

require_once ('cl_dokumente.php');
require_once ('cl_user.php');
require_once ('datum.php');
require_once ('cl_anlagen.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');

// Hier Benutzersteuerung einbauen
$user = new cl_user ();
$anlage = new cl_anlagen ();

$PUser = $_SESSION ['MUser'];
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}

$mRecht = 0;
$mRecht = substr ( $user->BAnlagen, 2, 1 );

$delta = 100;
$Pu = 0;
$Pweg = 0;
$bed = "";
$nor = ' and ';
$Pauf = ' desc';
$Pindex = 0;
$Startsuche = ' where ';
$sorter = ' order by id desc';

// hier stehen die Feldnamen für die Sortierung
$Pfeld = array (
		'id',
		'datum',
		'',
		'beschreibung',
		'recht',
		'',
		'lae' 
);
$Psortfeld = array (
		'id',
		'datumsql',
		'',
		'beschreibung',
		'recht',
		'',
		'zeit' 
);
// Hier stehen die Feldnamen für die Anzeige in der überschrift
$Pueber = array (
		'Nr.',
		'Datum',
		'Link',
		'Beschreibung',
		'Recht',
		'Verw.',
		'l. Änd.' 
);

$Pdis = array (
		'',
		'',
		'disabled',
		'',
		'',
		'disabled',
		'' 
);

// Hier stehen die Formate für die einzelnen Felder
$laengemodnr = 30; // bis zu diesem Zeichen wir der Substring angezeigt
$laengezeinr = 30; // bis zu diesem Zeichen wir der Substring angezeigt
$Pformat = array (
		'ffeld100',
		'ffeld100',
		'ffeld50',
		'ffeld600',
		'ffeld600',
		'ffeld70',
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
$PSrechte = '';

$bed1 = '';
$bed2 = '';
$bed3 = '';

$tabelle = 'dokumente';
$Ptext = '';
$hinweise = false;
$rechtsql = "Select r.nr, r.kategorie as 'rkat', k.kategorie, r.recht, g.grundlage, r.typ as 'rtyp', t.typ, r.bemerkung as 'bem'  
             from recht as r
             left join rkategorie as k on r.kategorie = k.nr 
             left join rgrundlage as g on r.recht = g.nr
             left join rtyp as t on r.typ = t.nr
             where 1 
             order by k.kategorie";
// cho $rechtsql;
$bildext = '.jpg'; // nur
                   // jpg-Bilder
                   // zulässig
$dokordner = 'doku/';
$knopf = 'editieren';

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
	$PSrechte = $_POST ['PSrechte'];
	//
	$bed = $Startsuche;
	
	if (($PSdatumv != '')) {
		$Psudatumv = $dat->sqldatum2 ( $PSdatumv );
		$bed1 = " (datum = '$Psudatumv' ) ";
		if ($PSdatumb != '') {
			$Psudatumb = $dat->sqldatum2 ( $PSdatumb );
			$bed1 = " (datum >= '$Psudatumv' ) and (datum <= '$Psudatumb')";
		}
		$bed = bedingung ( $bed, $bed1, $nor, $Startsuche );
	}
	if ($PSbeschreibung != '') {
		$bed2 = " beschreibung like '%$PSbeschreibung%'";
		$bed = bedingung ( $bed, $bed2, $nor, $Startsuche );
	}
	if (($PSrechte != '') and ($PSrechte != 1)) {
		$bed3 = "recht = '$PSrechte' ";
		$bed = bedingung ( $bed, $bed3, $nor, $Startsuche );
	}
	// bed = bedingung($bed, $werksbedingung, $nor, $Startsuche);
	// $bed = bedingung ( $bed, $bed4, $nor, $Startsuche );
	if ($bed == $Startsuche) {
		$bed = $bed . ' 1 ';
	}
	
	if (($_POST ['senden'] == KTaktual)) {
	}
	if (($_POST ['senden'] == KTdatei)) {
		$t = count ( $_FILES ['Datei'] ['name'] );
		if (! empty ( $_FILES ['Datei'] ['name'] )) {
			for($i = 0; $i < $t; $i ++) {
				$datei = $_FILES ['Datei'] ['name'] [$i];
				if ($datei != '') {
					$datum = date ( 'Y.m.d' );
					$pos = strrpos ( $datei, '.' );
					$ext = substr ( $_FILES ['Datei'] ['name'] [$i], $pos + 1 );
					if ($doku->neuedoku ( $datum, $datei, $PUser, $ext )) {
						if (copy ( $_FILES ['Datei'] ['tmp_name'] [$i], $dokordner . $doku->intname )) {
							$Ptext = 'Erfassung neuer Datensatz';
						} else {
						}
					}
				}
			}
		}
	}
	if (($_POST ['senden'] == $knopf)) {
		// Ppos = $_POST ['Ppos'];
		$hinweise = true;
	}
	if (($_POST ['senden'] == 'Hinweise speichern')) {
		$Pbez = $_POST ['Pbez'];
		$Pzeit = $_POST ['Pzeit'];
		$hinweise = true;
		if ($doku->aenderedoku2 ( $Pid, $Pbez, $Pzeit, $PUser )) {
		}
	}
	
	if (($_POST ['senden'] == KTaendern)) {
		$Pid = $_POST ['Pid'];
		$Pbes = $_POST ['Pbes'];
		$Precht = $_POST ['Precht'];
		$Pdat = $dat->sqldatum2 ( $_POST ['Pdatum'] );
		$Pzeit = $_POST ['Pzeit'];
		if ($doku->aenderedoku ( $Pid, $Pbes, $Precht, $Pdat, $Pzeit, $PUser )) {
		}
	}
	
	if ($_POST ['senden'] == KTloeschen) {
		$Pid = $_POST ['Pid'];
		$Pzeit = $_POST ['Pzeit'];
		if ($doku->loeschedoku ( $Pid, $Pzeit, $PUser )) {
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

$Anzahl = $doku->Anzahl ( $bed );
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

echo "<div class='dform'><form enctype='multipart/form-data' action='$_SERVER[PHP_SELF]' method='post'></div>";
echo "<input type='hidden' name='PUser'  value='$PUser'  ></input>";
echo "<div class='ffeld600 hellblau'><input name='Datei[]' multiple='multiple' type='file' size='60'></input></div>";
$text = KTdatei;
echo "<div class='ffeld200 hellblau'><input name='senden'  type='submit' value='$text'></input></div>";

$Seiten = Seitenanzahl ( $Anzahl, $delta );
if ($Seiten > KSeiten) {
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='PSdatumv'  value='$PSdatumv'></input>";
	echo "<input type='hidden' name='PSdatumb'  value='$PSdatumb'></input>";
	echo "<input type='hidden' name='PSrechte' value='$PSrechte'></input>";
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
echo "<div class='ffeld200'>Datensätze: ", $Anzahl, "</div>";
echo "</form>";
#$obereGrenze = min ( $Pu + $delta, $Anzahl );
// cho "<div class='ffeld200'>", $Pu, " bis: ", $obereGrenze,"</div>";

if ($Ptext != '') {
	$farbe = 'gruen';
}
echo "<div class='ffeld400 $farbe'>$Ptext</div>";
echo "</div>";

echo "</div>";

// Schreibe die Überschriften über die Spalten
$zeifarb = zeilenfarbe ( $z ++ );
echo "<div class='zeile1fix'>";
for($i = 0; $i < $Maxfeld; $i ++) {
	$formattext = $Pformat [$i];
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'   value='$i'></input>";
	echo "<input type='hidden' name='PSdatumv'  value='$PSdatumv'></input>";
	echo "<input type='hidden' name='PSdatumb'  value='$PSdatumb'></input>";
	echo "<input type='hidden' name='PSrechte' value='$PSrechte'></input>";
	echo "<input type='hidden' name='PSbeschreibung'     value='$PSbeschreibung'></input>";
	echo "<input type='hidden' name='senden'   value='sortieren'></input>";
	echo "<div class='$formattext'><input type='submit' $Pdis[$i] name='PSorter' value='$Pueber[$i]'></input>", $Ppfeil [$i], "</form></div>";
}
echo "</div>";

// Suchfunktionen und Filtermöglichkeiten
if ($doku->suchedokumente ( $Pu, $delta, $bed, $sorter )) {
	echo "<div class='zeile2fix'>";
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
	echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
	echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
	
	echo "<div class='$Pformat[2]'>&nbsp;</div>";
	echo "<div class='$Pformat[0]'><input type='text' name='PSdatumv' value='$PSdatumv' size=10 maxlenght=10></input></div>";
	echo "<div class='$Pformat[1]'><input type='text' name='PSdatumb' value='$PSdatumb' size=10 maxlenght=10></input></div>";
	echo "<div class='$Pformat[3]'><input type='text' name='PSbeschreibung' value='$PSbeschreibung' size=40 maxlenght=10></input></div>";
	
	// Auswahlliste Rechte
	echo "<div class='$Pformat[4]'>";
	$rechtres2 = $doku->db->senden ( $rechtsql );
	echo "<select name='PSrechte' size=1>";
	echo "<option value='1'></option>";
	while ( $rowrecht2 = $rechtres2->fetch_assoc () ) {
		if ($PSrechte == $rowrecht2 [nr]) {
			echo "<option value='$rowrecht2[nr]' selected>", $rowrecht2 ['kategorie'], " - ", $rowrecht2 ['grundlage'], " - ", $rowrecht2 ['typ'], "</option>";
		} else {
			echo "<option value='$rowrecht2[nr]'>", $rowrecht2 ['kategorie'], " - ", $rowrecht2 ['grundlage'], " - ", $rowrecht2 ['typ'], "</option>";
		}
	}
	echo "</select></div>";
	
	$text = KTsuchen;
	echo "<div class='ffeld120'><input type='submit' name='senden' value='$text'></input></form></div>";
	
	echo "</div>"; // Ende der Zeile
	echo "<div id='tabellenliste3'>";
	// ####### Ende Such- und Filterfunktionen ############
	while ( $row = $doku->rdoku->fetch_assoc () ) {
		$zeifarb = zeilenfarbe ( $z ++ );
		echo "<div class='zeile $zeifarb'>";
		if ($mRecht > KBerLesen) {
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
			echo "<input type='hidden' name='Pid'  value='$row[id]'></input>";
			echo "<input type='hidden' name='Pbez'  value='$row[bez]'></input>";
			echo "<input type='hidden' name='Pzeit' value='$row[zeit]'></input>";
			echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
			echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
			echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
			echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
			
			// Suchbegriffe übergeben
			echo "<input type='hidden' name='PSdatumv'  value='$PSdatumv'></input>";
			echo "<input type='hidden' name='PSdatumb'  value='$PSdatumb'></input>";
			echo "<input type='hidden' name='PSrechte' value='$PSrechte'></input>";
			echo "<input type='hidden' name='PSbeschreibung'     value='$PSbeschreibung'></input>";
			echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
		}
		echo "<div class='$Pformat[0]'><input type='text' name='Pid' value='$row[id]' size=10 ></input></div>";
		echo "<div class='$Pformat[1]'><input type='text' name='Pdatum' value='$row[datum]' size=10 ></input></div>";
		// Hier könnte das Vorschaubild ermittelt und angezeigt werdne
		#$doku->bildvorschau ( $row ['intname'] );
		#echo "<div class='$Pformat[2]'><a href='$doku->bildlink' target='_blank'><img src='$doku->vsbild' width='$doku->breite'></a></div>";
		// Aus Performancegründen wird nur ein kleines GIF-Bild als Link-Bild gezeigt
		$bild = KTbildordner . $row['intname'];
		$vsbild = 'gifs/pdf.jpg';
		$breite = KTbildbreite;
		echo "<div class='$Pformat[2]'><a href='$bild' target='_blank'><img src='$vsbild' width='$breite'></a></div>";
		
		echo "<div class='$Pformat[3]'><input type='text' name='Pbes' value='$row[bes]' size=90 ></input></div>";
		
		echo "<div class='$Pformat[4]'>";
		// Recht zuordnen
		$rechtres = $doku->db->senden ( $rechtsql );
		echo "<select name='Precht' size=1>";
		echo "<option value=''></option>";
		while ( $rowrecht = $rechtres->fetch_assoc () ) {
			if ($row ['recht'] == $rowrecht ['nr']) {
				echo "<option value='$rowrecht[nr]' selected>", $rowrecht ['kategorie'], " - ", $rowrecht ['grundlage'], " - ", $rowrecht ['typ'], "</option>";
			} else {
				echo "<option value='$rowrecht[nr]'>", $rowrecht ['kategorie'], " - ", $rowrecht ['grundlage'], " - ", $rowrecht ['typ'], "</option>";
			}
		}
		echo "</select></div>";
		$doku->db->sql2 = "Select count(*) as 'Anzahl' from anlagendoku where dok = '$row[id]'";
		$anzahl = $doku->db->Anzahl ();
		echo "<div class='$Pformat[5]'><input type='text' name='' value='$anzahl' size=2 ></input></div>";
		echo "<div class='$Pformat[6]'><input type='text' name='' value='$row[lae]' size=10 ></input></div>";
		
		if ($mRecht > KBerLesen) {
			$text = KTaendern;
			echo "<div class='ffeld70'><input type='submit' name='senden' value='$text'></input></form></div>";
		}
		if ($mRecht > KBerAendern) {
			$text = "Wollen Sie das Dokument\\n" . $row ['name'] . "\\nwirklich entfernen?";
			$abfrage = "onSubmit='return okabfrage(\"$text\")'";
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' $abfrage target=''></div>";
			echo "<input type='hidden' name='Pid' value='$row[id]'></input>";
			echo "<input type='hidden' name='Pzeit' value='$row[zeit]'></input>";
			echo "<input type='hidden' name='Pu'       value='$Pu'></input>";
			echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
			echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
			echo "<input type='hidden' name='Psorter'  value='$sorter'></input>";
			
			// Suchbegriffe übergeben
			echo "<input type='hidden' name='PSdatumv'  value='$PSdatumv'></input>";
			echo "<input type='hidden' name='PSdatumb'  value='$PSdatumb'></input>";
			echo "<input type='hidden' name='PSrechte' value='$PSrechte'></input>";
			echo "<input type='hidden' name='PSbeschreibung'     value='$PSbeschreibung'></input>";
			
			$text = KTloeschen;
			echo "<div class='ffeld70'><input type='submit' name='senden' value='$text'></input></form></div>";
		}
		echo "</div>";
	}
	echo "</div>";
	if ($hinweise == true) {
		if ($doku->holedokument ( $Pid )) {
			$rowdk = $doku->edoku->fetch_assoc ();
			echo "<div id='hinweisebox'>";
			echo "<div class='hzeile'>";
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]'  target=''></div>";
			echo "<input type='hidden' name='Pid' value='$Pid'></input>";
			echo "<input type='hidden' name='Pzeit' value='$rowdk[zeit]'></input>";
			// Suchbegriffe übergeben
			echo "<input type='hidden' name='PSdatumv'  value='$PSdatumv'></input>";
			echo "<input type='hidden' name='PSdatumb'  value='$PSdatumb'></input>";
			echo "<input type='hidden' name='PSrechte' value='$PSrechte'></input>";
			echo "<input type='hidden' name='PSbeschreibung'     value='$PSbeschreibung'></input>";
			
			echo "<div class='ffeld200'>Hinweise erfassen:</div>";
			echo "<div class='ffeld200'><input type='submit' name='senden'  value='Fenster schließen'> </input></div>";
			echo "<div class='ffeld200'><input type='submit' name='senden'  value='Hinweise speichern'> </input></div>";
			echo "</div>";
			$farbe = '';
			$kstil = "style='width:10px; height: 20px; margin-left: 0px; font-size:8pt; text-orientation: sideways-right; $farbe'";
			$zeifarb = zeilenfarbe ( 0 );
			echo "<textarea id='text' name='Pbez'  cols='110' rows='8'>$rowdk[bez]</textarea>";
		}
		
		echo "</form></div>";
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
