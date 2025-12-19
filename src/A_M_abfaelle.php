<?php
session_start();
require_once ('meine_daten.php');
require_once ('cl_user.php');
require_once ('funktionen.php');

// Berechtigungen setzen
// der Benutzer stammt aus der Session
$PUser = $_SESSION ['MUser'];
$user = new cl_user();
if (!$user->stelleberechtigung($PUser)) {
	die();
}

$Mrecht = array();
$laenge = strlen($user->BAbfallstammdaten);
for ($i = 1; $i < $laenge; $i++) {
	$Mrecht[] = substr($user->BAbfallstammdaten,$i,1);
}
$Mrecht[] = substr($user->BAbfallstammdaten,1,1);
$Mrecht[] = substr($user->BAbfallstammdaten,1,1);

// Start
require_once ('htmlcode1.php');
echo "<TITLE>", KTITEL, "-Abfälle</TITLE>";
require_once ('htmlcode2.php');

// Schleife zum anzeigen der Listen
$aktiv = 0;
if (isset ( $_SESSION ['aktiv'] )) {
	$aktiv = $_SESSION ['aktiv'];
}


$Laenge = 23;
$sz = '&nbsp;';

// Menüüberschriften
$namensfeld = array ();
$namensfeld[] = str_pad ( 'Abfälle', $Laenge, ' ' );
$namensfeld[] = str_pad ( 'Entsorger', $Laenge, ' ' );
$namensfeld[] = str_pad ( 'Nachweise', $Laenge, ' ' );
$namensfeld[] = str_pad ( 'Beförderer', $Laenge, ' ' );
$namensfeld[] = str_pad ( 'AVV', $Laenge, ' ' );
$namensfeld[] = str_pad ( 'Anfallorte', $Laenge, ' ' );

$disfeld = array ();
$disfeld[] = '';
$disfeld[] = '';
$disfeld[] = '';
$disfeld[] = '';
$disfeld[] = '';
$disfeld[] = '';

// Anzahl der Menüeinträge
$anzahl = sizeof ( $namensfeld );

$stilfeld = array ();
for ($i = 0; $i < $anzahl; $i++) {
	$stilfeld[] = '';
}

// das FEld mit den Programmaufrufen definieren
$aufruffeld = array ();
$aufruffeld [] = 'A_M_abfaelle0.php';
$aufruffeld [] = 'A_M_abfaelle1.php';
$aufruffeld [] = 'A_M_abfaelle2.php';
$aufruffeld [] = 'A_M_abfaelle4.php';
$aufruffeld [] = 'A_M_abfaelle6.php';
$aufruffeld [] = 'A_M_abfaelle8.php';


// das aktive FEld definieren und farbig kennzeichnen
if ($aktiv >= 0) {
	$stilfeld [$aktiv] = 'background-color:#33CC00;';
}

echo "<div id='menuebox'>";

echo "<div class='zeile'>";
for($i = 0; $i < $anzahl; $i ++) {
	if ($Mrecht [$i] >= KBerLesen) {
		$aktiv = '';
		$stil = "style='width:8em; height: 35px; font-size:14pt; $stilfeld[$i]'";
		echo "<div class='ffeld'>";
		echo "<form method='POST' action='$aufruffeld[$i]' target=''>";
		echo "<input type='submit' $aktiv name='aufruf' $disfeld[$i] value='$namensfeld[$i]' $stil></input></form>";
		echo "</div>"; // Ende Formular 1
	}
}
FensterZu2();
echo "</div>"; // Ende der Zeile
echo "</div>"; // Ende der MenüBox


?>