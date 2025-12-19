<?php
header ( 'content-type: text/html; charset=utf-8' );
/* PHP und MySQL */
session_start ();
?>
<script type="text/javascript" src="calendarDateInputX.js">
</script>
<?php
$_SESSION ['aktiv'] = 2;
require_once ('A_M_anlagen.php');
$_SESSION ['aktiv'] = 0;

require_once ('cl_user.php');
require_once ('datum.php');
require_once ('meine_daten.php');
require_once ('funktionen.php');

$Ptext = '';

$user = new cl_user ();
$dat = new datum ();

// der Benutzer stammt aus der Session
$PUser = $_SESSION ['MUser'];
$user = new cl_user ();
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$mRecht = 0;
$mRecht = substr ( $user->BAnlagen, 8, 1 ); // auf User-Tabelle zugreifen und Berechtigung lesen

$stilfeld = 'background-color:#33CC00;';
$stilfeld = 'background-color:#FE2E2E;';
$stil = "style='width:12em; height: 30px; font-size:12pt; $stilfeld'";

// Datum vorbesetzen
$heute = date ( 'd.m.Y' );
$gestern = $dat->heuteminus ( $heute, - 1 );
$erfassungsdatum = $gestern;

if (isset ( $_POST ['senden'] )) {
	if ($_POST ['senden'] == KTaktual) {
	}
}

require_once ('java.php');
require_once ('htmlcode1.php');
echo "<TITLE>Anlagen</TITLE>";
require_once ('htmlcode2.php');

// Überschrift
echo "<br><br><br><br>";
echo "<div class='zeile2'>";
echo "<div class='ffeld600'><H2>Anlagenauswertung: </H2></div>";
echo "</div><br><br><br>";

echo "<div class='zeile2'>";
echo "<div class='ffeld400'>EXCEL-Auswertungen</div>";
echo "</div>";

if ($mRecht >= KBerLesen) {
	// Zeile Eingabe eines Datumsbereiches
	
	$bisdatum = '31.12.' . date ( 'Y' );
	$heute = date ( 'd.m.Y' );
	echo "<div class='zeile2'>";
	
	$stilfeld = 'background-color:#33CC00;';
	$stil = "style='width:12em; height: 30px; font-size:12pt; $stilfeld'";
	echo "<div class='ffeld'><form method='POST' action='A_M_anlagen15.php' target='_blank'></div>";
	echo "<input type='hidden'  name='awdatum'  value='1'></input>";
	echo "<div class='ffeld'><script>DateInput('vondat', true, 'DD.MM.YYYY','$heute')</script></div>";
	echo "<div class='ffeld'><script>DateInput('bisdat', true, 'DD.MM.YYYY','$bisdatum')</script></div>";
	echo "<div class='ffeld'><input type='submit' name='aufruf' value='anstehende Prüfungen' $stil></input></form></div>";
	
	echo "</div>"; // Ende der Zeile
}

?>

</body>
