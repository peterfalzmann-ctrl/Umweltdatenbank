<?php
require_once ('meine_daten.php');
require_once ('funktionen.php');
require_once ('cl_user.php');
require_once ('cl_anlagen.php');


// ########### Hier die Berechtigung setzen #############
$PUser = $_SESSION ['MUser'];
$user = new cl_user ();
$anl = new cl_anlagen();

if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}

$Mrecht = array ();
$laenge = strlen ( $user->BVerwaltung );

for($i = 3; $i < 8; $i ++) {
	$Mrecht [] = substr ( $user->BAnlagen, $i, 1 );
}

$Pid = $_POST ['Pid'];

// Start
require_once ('htmlcode1.php');
echo "<TITLE> Anlage: ", $Pid, "-Daten</TITLE>";
require_once ('htmlcode2.php');
echo "Benutzer: ", $PUser, $laenge;
// Schleife zum anzeigen der Listen
$aktiv = 0;
if (isset ( $_SESSION ['aktiv'] )) {
	$aktiv = $_SESSION ['aktiv'];
}

$Laenge = 25;
$sz = '&nbsp;';

// Menüüberschriften
$namensfeld = array ();
$namensfeld [] = str_pad ( 'Anlagendaten', $Laenge, ' ' );
$namensfeld [] = str_pad ( 'Komponenten / Stoffe', $Laenge, ' ' );
$namensfeld [] = str_pad ( 'Betriebsanweisungen', $Laenge, ' ' );
$namensfeld [] = str_pad ( 'Dokumente anzeigen', $Laenge, ' ' );
$namensfeld [] = str_pad ( 'Dokumente zuordnen', $Laenge, ' ' );

// Anzahl der Menüeinträge
$anzahl = sizeof ( $namensfeld );

// Anzahl der Menüeinträge
$anzahl = sizeof ( $namensfeld );

$stilfeld = array ();
$eingeschaltet = array();
$disfeld = array ();

for($i = 0; $i < $anzahl; $i ++) {
	$stilfeld [] = '';
	$eingeschaltet [] = '';
	$disfeld [] = '';
}

// das Feld mit den Programmaufrufen definieren
$aufruffeld = array ();
$aufruffeld [] = 'A_M_anlagen00.php';
$aufruffeld [] = 'A_M_anlagen01.php';
$aufruffeld [] = 'A_M_anlagen05.php';
$aufruffeld [] = 'A_M_anlagen06.php';
$aufruffeld [] = 'A_M_doku02.php';

// das aktive FEld definieren und farbig kennzeichnen
if ($aktiv >= 0) {
	$stilfeld [$aktiv] = 'background-color:#33CC00;';
}

// die Daten dieser Anlage einmal lesen um zu entscheiden ob es einen Menüpunkt BA gibt oder nicht
if ($anl->sucheid ( $Pid )) {
	$row = $anl->ridsuche->fetch_assoc ();
	// handelt es sich um eine AWSV Anlage
	$awsvanlage = FALSE;
	if ($row ['awsv'] <> 'AwSV') {
		$awsvanlage = TRUE;
		$eingeschaltet[2] = 'disabled';
	}
}	

echo "<div id='menuebox'>";

echo "<div class='zeile'>";
for($i = 0; $i < $anzahl; $i ++) {
	if ($Mrecht [$i] >= KBerLesen) {
		$aktiv = '';
		if ($disfeld [$i] != 'disabled') {
			$stil = "style='width:11em; height: 35px; font-size:14pt; $stilfeld[$i]'";
			echo "<div class='ffeld'>";
			echo "<form method='POST' action='$aufruffeld[$i]' target=''>";
			echo "<input type='hidden' name='Pid'  value='$Pid'></input>";
			echo "<input type='submit' $eingeschaltet[$i] name='aufruf' value='$namensfeld[$i]' $stil></input></form>";
			echo "</div>"; // Ende Formular 1
		}
	}
}
FensterZu2 ();
echo "</div>"; // Ende der Zeile
echo "</div>"; // Ende der MenüBox
echo "<br><br><br>";

?>