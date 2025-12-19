<?php
session_start ();
header ( 'content-type: text/html; charset=utf-8' );

require_once ('meine_daten.php');
require_once ('funktionen.php');
require_once ('cl_user.php');

// Berechtigungen setzen
// der Benutzer stammt aus der Session
$PUser = $_SESSION ['MUser'];
$user = new cl_user ();
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}

$Mrecht = array ();
$laenge = strlen ( $user->BAnlagen );
for($i = 1; $i < $laenge; $i ++) {
	$Mrecht [] = substr ( $user->BAnlagen, $i, 1 );
}

// Start
require_once ('htmlcode1.php');
echo "<TITLE>", KTITEL, "-Anlagen</TITLE>";
require_once ('htmlcode2.php');

// Schleife zum anzeigen der Listen
$aktiv = 0;
if (isset ( $_SESSION ['aktiv'] )) {
	$aktiv = $_SESSION ['aktiv'];
}

$Laenge = 27;
$sz = '&nbsp;';

// Menüüberschriften
$namensfeld = array ();
$namensfeld [] = str_pad ( 'Anlagen', $Laenge, ' ' );
$namensfeld [] = str_pad ( 'Dokumente', $Laenge, ' ' );
$namensfeld [] = str_pad ( 'Auswertungen', $Laenge, ' ' );

// Anzahl der Menüeinträge
$anzahl = sizeof ( $namensfeld );

$stilfeld = array ();
for($i = 0; $i < $anzahl; $i ++) {
	$stilfeld [] = '';
}

$disfeld = array ();
$disfeld [] = '';
$disfeld [] = '';
$disfeld [] = '';

// Anzahl der Menüeinträge
$anzahl = sizeof ( $namensfeld );

$stilfeld = array ();
for($i = 0; $i < $anzahl; $i ++) {
	$stilfeld [] = '';
}
// das FEld mit den Programmaufrufen definieren
$aufruffeld = array ();
$aufruffeld [] = 'A_M_anlagen0.php';
$aufruffeld [] = 'A_M_doku01.php';
$aufruffeld [] = 'A_M_anlagen10.php';

// das aktive FEld definieren und farbig kennzeichnen
if ($aktiv >= 0) {
	$stilfeld [$aktiv] = 'background-color:#33CC00;';
}

echo "<div id='menuebox'>";

echo "<div class='zeile'>";
for($i = 0; $i < $anzahl; $i ++) {
	if ($Mrecht [$i] >= KBerLesen) {
		$aktiv = '';
		if ($disfeld [$i] != 'disabled') {
			$stil = "style='width:10em; height: 35px; font-size:14pt; $stilfeld[$i]'";
			echo "<div class='ffeld'>";
			echo "<form method='POST' action='$aufruffeld[$i]' target=''>";
			echo "<input type='submit' $aktiv name='aufruf' $disfeld[$i] value='$namensfeld[$i]' $stil></input></form>";
			echo "</div>"; // Ende Formular 1
		}
	}
}
FensterZu2 ();
echo "</div>"; // Ende der Zeile
echo "</div>"; // Ende der MenüBox
echo "<br><br><br>";

?>