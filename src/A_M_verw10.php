<?php
session_start ();
header ( 'content-type: text/html; charset=utf-8' );

require_once ('meine_daten.php');
require_once ('cl_user.php');
require_once ('funktionen.php');

// Berechtigungen setzen
// der Benutzer stammt aus der Session
$PUser = $_SESSION ['MUser'];
$user = new cl_user ();
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}

$Mrecht = array ();
$laenge = strlen ( $user->BStammdaten );
echo $laenge;
for($i = 1; $i <= $laenge; $i ++) {
	$Mrecht [] = substr ( $user->BStammdaten, $i, 1 );
}
$Mrecht [7] = 1;

// Start
require_once ('htmlcode1.php');
echo "<TITLE>", KTITEL, "-Stammdaten</TITLE>";
require_once ('htmlcode2.php');

// Schleife zum anzeigen der Listen
$aktiv = 0;
if (isset ( $_SESSION ['aktiv'] )) {
	$aktiv = $_SESSION ['aktiv'];
}

$Laenge = 21;
$sz = '&nbsp;';

// Menüüberschriften
$namensfeld = array ();
$namensfeld [] = str_pad ( 'Recht', $Laenge, ' ' ); 
$namensfeld [] = str_pad ( 'Rechtsgrundlagen', $Laenge, ' ' ); 
$namensfeld [] = str_pad ( 'Typ', $Laenge, ' ' );
$namensfeld [] = str_pad ( 'Abteilungen', $Laenge, ' ' );
$namensfeld [] = str_pad ( 'Lieferanten', $Laenge, ' ' );
$namensfeld [] = str_pad ( 'Sachverst.', $Laenge, ' ' );
$namensfeld [] = str_pad ( 'Inhaltsstoffe', $Laenge, ' ' );
$namensfeld [] = str_pad ( 'Gebinde', $Laenge, ' ' );

// Anzahl der Menüeinträge
$anzahl = sizeof ( $namensfeld );

$stilfeld = array ();
for($i = 0; $i < $anzahl; $i ++) {
	$stilfeld [] = '';
}

$aufruffeld = array ();
$aufruffeld [] = 'A_M_verw_R.php';
$aufruffeld [] = 'A_M_verw13.php';
$aufruffeld [] = 'A_M_verw12.php';
$aufruffeld [] = 'A_M_verw14.php';
$aufruffeld [] = 'A_M_verw25.php';
$aufruffeld [] = 'A_M_verw30.php';
$aufruffeld [] = 'A_M_verw16.php';
$aufruffeld [] = 'A_M_verw40.php';

// das aktive FEld definieren und farbig kennzeichnen
if ($aktiv >= 0) {
	$stilfeld [$aktiv] = 'background-color:#33CC00;';
}

echo "<div id='menuebox'>";

echo "<div class='zeile'>";
for($i = 0; $i < $anzahl; $i ++) {
	#if ($Mrecht [$i] >= KBerLesen) {
		$aktiv = '';
		$stil = "style='width:9em; height: 35px; font-size:14pt; $stilfeld[$i]'";
		echo "<div class='ffeld'>";   ###, $Mrecht[$i];
		echo "<form method='POST' action='$aufruffeld[$i]' target=''>";
		echo "<input type='submit' $aktiv name='aufruf' value='$namensfeld[$i]' $stil></input></form>";
		echo "</div>"; // Ende Formular 1
	#}
}
#echo "<div class='ffeld50'>&nbsp;</div>";

FensterZu2();
echo "</div>"; // Ende der Zeile
echo "</div>"; // Ende der MenüBox
echo "<div id='abstandsbox'>&nbsp;</div>";
?>
