<?php
session_start ();
$_SESSION ['aktiv'] = 0;

require_once ('A_M_verw.php');
require_once ('cl_betreiber.php');
require_once ('cl_user.php');

$tabelle = 'betreiber';
$delta = 200;
$farbe = 'hellblau';
$KTitel = 'Betreiber';

$user = new cl_user ();
$betr = new cl_betreiber ();

$Pnr   = '';
$Pzeit = '';
$Pname = '';
$Ppfach = '';
$Pplz = '';
$Port = '';
$Pbland = '';

// der
// Benutzer
// stammt
// aus
// der
// Session
$PUser = $_SESSION ['MUser'];
$user = new cl_user ();
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$mRecht = 0;
$mRecht = substr ( $user->BVerwaltung, 1, 1 ); 
if (isset ( $_POST ['senden'] )) {
	
	if (($_POST ['senden'] == KTspeichern)) {
		// Unternehmensangaben speichern
		$Pnr = $_POST ['Pnr'];
		$Pzeit = $_POST ['Pzeit'];
		$Pname = $_POST ['Pname'];
		$Ppfach = $_POST ['Ppfach'];
		$Pplz = $_POST ['Pplz'];
		$Port = $_POST ['Port'];
		$Pbland = $_POST ['Pbland'];
		if ($betr->aendern ($Pnr, $Pname, $Ppfach, $Pplz, $Port, $Pbland, $PUser, $Pzeit)) {
			// alles ok
		}
	}
}

require_once ('java.php');
echo "<div class='zeile'>";
echo "<div class='ffeld300 fett'>", $KTitel, "</div>";
echo "</div><hr>"; 

if ($betr->suche ( ' where nr = 1 ' )) {
	$z = 0;
	$flegende = 'ffeld200';
	$feld = 'ffeld600';
	$row = $betr->vsuche->fetch_assoc ();
	$zeifarb = zeilenfarbe ( $z ++ );
	if ($mRecht >= KBerAendern) {
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='PUser'    value='$PUser'></input>";
		echo "<input type='hidden' name='Pnr'    value='$row[nr]'></input>";
		echo "<input type='hidden' name='Pzeit'    value='$row[zeit]'></input>";
	}
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>Name: </div>";
	echo "<div class='$feld'><input type='text' name='Pname' value='$row[name]' size=70 maxlength=120></input></div>";
	echo "</div>";
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>Postfach: </div>";
	echo "<div class='ffeld100'><input type='text' name='Ppfach' value='$row[postfach]' size=20 maxlength=20></input></div>";
	echo "</div>";
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>Plz - Ort: </div>";
	echo "<div class='ffeld100'><input type='text' name='Pplz' value='$row[plz]' size=5></input></div>";
	echo "<div class='ffeld200'><input type='text' name='Port' value='$row[ort]' size=50 maxlength=50></input></div>";
	echo "</div>";
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>Bundesland: </div>";
	echo "<div class='ffeld300'><input type='text' name='Pbland' value='$row[bland]' size=30></input></div>";
	echo "<div class='ffeld200'>&nbsp;</div>";
	if ($mRecht >= KBerAendern) {
		echo "<div class='ffeld100'><input type='submit' name='senden' value='speichern'></input></form></div>";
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
