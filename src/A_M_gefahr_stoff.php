<?php
header ( 'content-type: text/html; charset=utf-8' );
#session_start();
require_once ('meine_daten.php');
require_once ('cl_user.php');
require_once ('funktionen.php');

// der Benutzer stammt aus der Session
$PUser = $_SESSION ['MUser'];
if (isset($_POST['Pid']) ) {
	// Programm wird aufgerufen mit der Pid (also von AM_Gefahr0
	$Pid = $_POST['Pid']; 
} else {
	// Programm wird ohne Parameter aufgerufen, also von AM_Gefahr10 oder 20 oder 30
}


$user = new cl_user ();
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$Mrecht = array();
$laenge = strlen($user->BGefahrstoffe);
for ($i = 1; $i <= $laenge; $i++) {
	$Mrecht[] = substr($user->BGefahrstoffe,$i,1);
}

// Start
#require_once ('htmlcode1.php');
#echo "<TITLE>", KTITEL, "-Gefahrstoffe</TITLE>";
#require_once ('htmlcode2.php');

// Schleife zum anzeigen der Listen
$aktiv = 0;
if (isset ( $_SESSION ['aktiv'] )) {
	$aktiv = $_SESSION ['aktiv'];
}

$Laenge = 35;
$sz = '&nbsp;';

// Menüüberschriften
$namensfeld = array ();
$namensfeld[] = str_pad ( 'Abschn. 1', $Laenge, ' ' );
$namensfeld[] = str_pad ( 'Abschn. 2', $Laenge, ' ' );
$namensfeld[] = str_pad ( 'Abschn. 3', $Laenge, ' ' );

$disfeld = array ();
$disfeld[] = '';
#if (isset($_SESSION['Pid'])) {
#	$Pid = $_SESSION['Pid'];
	$disfeld[] = '';
	$disfeld[] = '';
	$disfeld[] = '';
#}# else {
#	#$disfeld[] = 'disabled';
#	$disfeld[] = 'disabled';
#	$disfeld[] = 'disabled';
#}
	
// Anzahl der Menüeinträge
$anzahl = sizeof ( $namensfeld );

$stilfeld = array ();
for ($i = 1; $i <= $anzahl; $i++) {
	$stilfeld[] = '';
}
// das FEld mit den Programmaufrufen definieren
$aufruffeld = array ();
$aufruffeld [] = 'A_M_gefahr10.php';  // Abschnitt 1
$aufruffeld [] = 'A_M_gefahr20.php';  // Abschnitt 2
$aufruffeld [] = 'A_M_gefahr30.php';  // Abschnitt 3

$targetfeld = array ();
$targetfeld [] = '';  // Abschnitt 1
$targetfeld [] = '';  // Abschnitt 2
$targetfeld [] = '';  // Abschnitt 3


// das aktive FEld definieren und farbig kennzeichnen
if ($aktiv >= 0) {
	$stilfeld [$aktiv] = 'background-color:#33CC00;';
}

echo "<div id='menuebox'>";

echo "<div class='zeile'>";
for($i = 0; $i < $anzahl; $i ++) {
	if ($Mrecht [$i] >= KBerLesen) {
		$aktiv = '';
		$stil = "style='width:9em; height: 35px; font-size:14pt; $stilfeld[$i]'";
		echo "<div class='ffeld'>";
		echo "<form method='POST' action='$aufruffeld[$i]' target='$targetfeld[$i]'>";
		echo "<input type='hidden' name='Pid' value='$Pid'></input>";
		echo "<input type='submit' $aktiv name='aufruf' $disfeld[$i] value='$namensfeld[$i]' $stil></input></form>";
		echo "</div>"; // Ende Formular 1
	}
}
FensterZu2();
echo "</div>"; // Ende der Zeile
echo "</div>"; // Ende der MenüBox
echo "<br><br><br>";
#echo "<br><br><br><br><br>", $laenge;
?>