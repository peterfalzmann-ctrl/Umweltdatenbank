<?php
header ( 'content-type: text/html; charset=utf-8' );
session_start ();
$_SESSION ['aktiv'] = 3;
require_once ('A_M_anlagen00M.php');
$_SESSION ['aktiv'] = 0; // aktiv
                         // immer
                         // wieder
                         // auf
                         // Startwert
                         // zurücksetzen

require_once ('cl_anlagen.php');
require_once ('cl_dokumente.php');
require_once ('cl_user.php');
require_once ('datum.php');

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
$mRecht = substr ( $user->BAnlagen, 6, 1 );

$tabelle = 'anlagen';
$Ptext = '';

$delta = 120;
$Pu = 0;
$Pweg = 0;
$bed = "";
$nor = ' and ';
$Pauf = ' desc';
$Pindex = 0;
$Startsuche = ' where ';
$sorter = ' order by a.dok desc';

$bildext = '.jpg'; // nur
                   // jpg-Bilder
                   // zulässig
$dokordner = 'doku/';
$knopf = 'editieren';

$user = new cl_user ();
$anl = new cl_anlagen ();
$doku = new cl_dokumente ();
$dat = new datum ();

// hier stehen die Feldnamen für die Sortierung
$Pfeld = array (
		'dok',
		'ddatum',
		'datwvl',
		'bes'
);
$Psortfeld = array (
		'dok',
		'd.datum',
		'a.datwvl',
		'd.beschreibung'
);
// Hier stehen die Feldnamen für die Anzeige in der überschrift
$Pueber = array (
		'Nr.',
		'Datum',
		'Wiedervorl.',
		'Beschreibung'
);

$Pdis = array (
		'',
		'',
		'',
		'' 
);

$Pformat = array (
		'ffeld100',
		'ffeld100',
		'ffeld120',
		'ffeld800'
);
$Maxfeld = sizeof ( $Pfeld ); // Maximale Anzahl der Felder in der überschrift
                              
// In diesem Feld wird die Anzeige für den Sortierungspfeil untergebracht
$Ppfeil = array (
		$Maxfeld 
);
for($i = 0; $i <= $Maxfeld; $i ++) {
	$Ppfeil [$i] = ' ';
}
$Ppfeil [1] = "<img src='pfeilunten.jpg'></img>";

$Pid = $_POST ['Pid'];

if ($anl->sucheid ( $Pid )) {
	$rowanl = $anl->ridsuche->fetch_assoc ();
}
if (isset ( $_POST ['senden'] )) {
	$Ppfeilindex = $_POST ['Pindex'];
	$Pindex = $_POST ['Pindex'];
	$Pauf = $_POST ['Pauf'];
	for($i = 0; $i <= $Maxfeld; $i ++) {
		$Ppfeil [$i] = ' ';
	}
	
	
	if (($_POST ['senden'] == KTaendern)) {
		$Pdok = $_POST ['Pdok'];
		$Pdat = $dat->sqldatum2 ( $_POST ['Pdatum'] );
		$Pdwvl = $dat->sqldatum2 ( $_POST ['Pdatwvl'] );
		$Pzeit = $_POST ['Pzeit'];
		if ($anl->aenderedoku ( $Pid, $Pdok, $Pdat, $Pdwvl, $Pzeit, $PUser )) {
		}
	}
	
	if ($_POST ['senden'] == KTwegnehmen) {
		$Pdok = $_POST ['Pdok'];
		$Pzeit = $_POST ['Pzeit'];
		if ($anl->loeschedoku ( $Pid, $Pdok, $Pzeit, $PUser )) {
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

$anl->sql2 = "Select count(*) as 'Anzahl' from anlagendoku where anlage = '$Pid'";
$Anzahl = $anl->Anzahl();

require_once ('java.php');
require_once ('htmlcode1.php');
echo "<TITLE>", $Pid, "</TITLE>";
require_once ('htmlcode2.php');
echo "<div class='zeile'>&nbsp;</div>";

echo "<div class='zeile0fix hellgrau'>";
echo "<div class='ffeld100'>&nbsp;Anlage:</div>";
echo "<div class='ffeld100'>", $Pid, "</div>";
echo "<div class='ffeld600'>", $rowanl ['bez'], "</div>";
echo "<div class='ffeld50'>&nbsp;</div>";
echo "<div class='ffeld300'>zugeordnete Dokumente: ", $Anzahl,"</div>";

$farbe = '';
if ($Ptext != '') {
	$farbe = 'gruen';
}
echo "<div class='ffeld400 $farbe'>$Ptext</div>";
echo "</div>";

$z = 0;
$zeifarb = zeilenfarbe ( $z ++ );

echo "<div class='zeile1fix'>";
for($i = 0; $i < $Maxfeld; $i ++) {
	$text = $Pformat [$i];
	echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
	echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
	echo "<input type='hidden' name='Pid'      value='$Pid'></input>";
	echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
	echo "<input type='hidden' name='Pindex'   value='$i'></input>";
	echo "<input type='hidden' name='senden'   value='sortieren'></input>";
	echo "<div class='$text'><input type='submit' $Pdis[$i] name='PSorter' value='$Pueber[$i]'></input>", $Ppfeil [$i], "</form></div>";
}
echo "</div>";

if ($anl->holedokumente ( $Pid, $sorter )) {
	echo "<div id='tabellenliste3'>";
	while ( $row = $anl->rdoku->fetch_assoc () ) {
		$zeifarb = zeilenfarbe ( $z ++ );
		echo "<div class='zeile $zeifarb'>";
		if ($mRecht > KBerLesen) {
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
			echo "<input type='hidden' name='Pid'   value='$Pid'></input>";
			echo "<input type='hidden' name='Pdok'  value='$row[dok]'></input>";
			echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
			echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
			echo "<input type='hidden' name='Pzeit' value='$row[zeit]'></input>";
		}
		echo "<div class='$Pformat[0]'><input type='text' disabled name='Pdok' value='$row[dok]' size=5 ></input></div>";
		echo "<div class='$Pformat[1]'><input type='text' name='Pdatum' value='$row[ddatum]' disabled size=10 ></input></div>";
		echo "<div class='$Pformat[2]'><input type='text' name='Pdatwvl' value='$row[datwvl]' size=10 ></input></div>";
		echo "<div class='$Pformat[3]'><input type='text' name='Pbes' disabled value='$row[bes]' size=100></div>";
		####
		$bild = KTbildordner . $row['intname'];
		$vsbild = 'gifs/pdf.jpg';
		$breite = KTbildbreite;
		echo "<div class='$Pformat[2]'><a href='$bild' target='_blank'><img src='$vsbild' width='$breite'></a></div>";
		#$doku->bildvorschau($row['intname']);
		#echo "<div class='$Pformat[2]'><a href='$doku->bildlink' target='_blank'><img src='$doku->vsbild' width='$doku->breite'></a></div>";
		#echo "<div class='$Pformat[4]'><input type='text' name='' value='$row[kategorie]'></div>";
		#echo "<div class='$Pformat[5]'><input type='text' name='' value='$row[grundlage]'></div>";
		#echo "<div class='$Pformat[6]'><input type='text' name='' value='$row[typ]'></div>";
		// cho "<div class='$Pformat[5]'><input type='text' disabled name='' value='$row[name]' size=30 ></input></div>";
		if ($mRecht > KBerLesen) {
			$text = KTaendern;
			echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
		}
		if ($mRecht > KBerAendern) {
			$text = "Wollen Sie das Dokument\\n Nr. " . $row ['dok'] . " aus dieser . " . "\\nAnlage entfernen?";
			$abfrage = "onSubmit='return okabfrage(\"$text\")'";
			echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' $abfrage target=''></div>";
			echo "<input type='hidden' name='Pid' value='$row[id]'></input>";
			echo "<input type='hidden' name='Pdok' value='$row[dok]'></input>";
			echo "<input type='hidden' name='Pauf'     value='$Pauf'></input>";
			echo "<input type='hidden' name='Pindex'   value='$Pindex'></input>";
			echo "<input type='hidden' name='Pzeit' value='$row[zeit]'></input>";
			$text = KTwegnehmen;
			echo "<div class='ffeld100'><input type='submit' name='senden' value='$text'></input></form></div>";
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
