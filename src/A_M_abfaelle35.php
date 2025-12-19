<?php
header ( 'content-type: text/html; charset=utf-8' );
/* PHP und MySQL */
session_start ();
?>
<script type="text/javascript" src="calendarDateInputX.js">
</script>
<?php
$_SESSION ['aktiv'] = 3;
require_once ('cl_user.php');
require_once ('datum.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');
require_once ('A_M_abfaelleV.php');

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
$mRecht = substr ( $user->BAbfallvorgaenge, 3, 1 ); // auf User-Tabelle zugreifen und Berechtigung lesen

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
echo "<TITLE>Abfallberichte</TITLE>";
require_once ('htmlcode2.php');

// Überschrift
echo "<br><br><br><br>";
echo "<div class='zeile2'>";
echo "<div class='ffeld600'><H2>Auswertung für die Abfalldatenbank: </H2></div>";
// cho "<div class='ffeld600'>", FensterZu (), "</div></div>";
echo "</div><br><br><br>";

echo "<div class='zeile2'>";
echo "<div class='ffeld800'>PDF-Auswertungen</div>";
echo "<div class='ffeld400'>EXCEL-Auswertungen</div>";
echo "</div>";

if ($mRecht >= KBerLesen) {
	// 1. Zeile Auswertung des Vorjahres
	echo "<div class='zeile2'>";
	$stilfeld = 'background-color:#FE2E2E;';
	$stil = "style='width:12em; height: 30px; font-size:12pt; $stilfeld'";
	echo "<div class='ffeld800'><form method='POST' action='A_M_abfaelle7.php' target='_blank'>";
	echo "<input type='hidden' name='awdatum'   value='4'></input>";
	echo "<input type='submit' name='aufruf' value='Auswertung Vorjahr' $stil></input></form></div>"; // Ende Formular 1
	
	$stilfeld = 'background-color:#33CC00;';
	$stil = "style='width:12em; height: 30px; font-size:12pt; $stilfeld'";
	echo "<div class='ffeld400'><form method='POST' action='A_M_abfaelle7.php' target='_blank'>";
	echo "<input type='hidden' name='awdatum'   value='20'></input>";
	echo "<input type='submit' name='aufruf' value='Auswertung Vorjahr' $stil></input></form></div>"; // Ende Formular 1
	echo "</div><br>"; // Ende Zeile
	                   
	// 2. Zeile Auswertung des aktuellen Jahres
	$stilfeld = 'background-color:#FE2E2E;';
	$stil = "style='width:12em; height: 30px; font-size:12pt; $stilfeld'";
	echo "<div class='zeile2'>";
	echo "<div class='ffeld800'><form method='POST' action='A_M_abfaelle7.php' target='_blank'>";
	echo "<input type='hidden' name='awdatum'   value='1'></input>";
	echo "<input type='submit' name='aufruf' value='Auswertung akt. Jahr' $stil></input></form></div>"; // Ende Formular 1
	
	$stilfeld = 'background-color:#33CC00;';
	$stil = "style='width:12em; height: 30px; font-size:12pt; $stilfeld'";
	
	echo "<div class='ffeld'><form method='POST' action='A_M_abfaelle7.php' target='_blank'>";
	echo "<input type='hidden' name='awdatum'   value='21'></input>";
	echo "<input type='submit' name='aufruf' value='Auswertung akt. Jahr' $stil></input></form></div>"; // Ende Formular 1
	
	echo "</div><br>"; // Ende Zeile
	                   
	// 3. Zeile Auswertung des Vormonats
	$stilfeld = 'background-color:#FE2E2E;';
	$stil = "style='width:12em; height: 30px; font-size:12pt; $stilfeld'";
	echo "<div class='zeile2'>";
	echo "<div class='ffeld800'><form method='POST' action='A_M_abfaelle7.php' target='_blank'>";
	echo "<input type='hidden' name='awdatum'   value='3'></input>";
	echo "<input type='submit' name='aufruf' value='Auswertung Vormonat' $stil></input></form></div>"; // Ende Formular 1
	
	$stilfeld = 'background-color:#33CC00;';
	$stil = "style='width:12em; height: 30px; font-size:12pt; $stilfeld'";
	
	echo "<div class='ffeld'><form method='POST' action='A_M_abfaelle7.php' target='_blank'>";
	echo "<input type='hidden' name='awdatum'   value='23'></input>";
	echo "<input type='submit' name='aufruf' value='Auswertung Vormonat' $stil></input></form></div>"; // Ende Formular 1
	echo "</div><br>"; // Ende Zeile
	                   
	// 4. Zeile Auswertung des Vormonats
	$stilfeld = 'background-color:#FE2E2E;';
	$stil = "style='width:12em; height: 30px; font-size:12pt; $stilfeld'";
	echo "<div class='zeile2'>";
	echo "<div class='ffeld800'><form method='POST' action='A_M_abfaelle7.php' target='_blank'>";
	echo "<input type='hidden' name='awdatum'   value='2'></input>";
	echo "<input type='submit' name='aufruf' value='Auswertung akt. Monat' $stil></input></form></div>"; // Ende Formular 1
	
	$stilfeld = 'background-color:#33CC00;';
	$stil = "style='width:12em; height: 30px; font-size:12pt; $stilfeld'";
	echo "<div class='ffeld'><form method='POST' action='A_M_abfaelle7.php' target='_blank'>";
	echo "<input type='hidden' name='awdatum'   value='22'></input>";
	echo "<input type='submit' name='aufruf' value='Auswertung akt. Monat' $stil></input></form></div>"; // Ende Formular 1
	
	echo "</div><br>"; // Ende Zeile
	                   
	// 5. Zeile Eingabe eines Datumsbereiches
	$stilfeld = 'background-color:#FE2E2E;';
	$stil = "style='width:12em; height: 30px; font-size:12pt; $stilfeld'";
	$startdat = '01.' . date ( 'm.Y' );
	$heute = date ( 'd.m.Y' );
	echo "<div class='zeile2'>";
	echo "<div class='ffeld'><form method='POST' action='A_M_abfaelle7.php' target='_blank'></div>";
	echo "<input type='hidden'  name='awdatum'  value='5'></input>";
	echo "<div class='ffeld200'><script>DateInput('vondat', true, 'DD.MM.YYYY','$startdat')</script></div>";
	echo "<div class='ffeld200'><script>DateInput('bisdat', true, 'DD.MM.YYYY','$heute')</script></div>";
	echo "<div class='ffeld400'><input type='submit' name='aufruf' value='Ausw. Datumsbereich' $stil></input></form></div>";
	
	$stilfeld = 'background-color:#33CC00;';
	$stil = "style='width:12em; height: 30px; font-size:12pt; $stilfeld'";
	echo "<div class='ffeld'><form method='POST' action='A_M_abfaelle7.php' target='_blank'></div>";
	echo "<input type='hidden'  name='awdatum'  value='6'></input>";
	#echo "<input type='hidden'  name='Peinzelwerte'  value='0'></input>";
	echo "<div class='ffeld'><script>DateInput('vondat2', true, 'DD.MM.YYYY','$startdat')</script></div>";
	echo "<div class='ffeld'><script>DateInput('bisdat2', true, 'DD.MM.YYYY','$heute')</script></div>";
	echo "<div class='ffeld150'>&nbsp;Einzelwerte:</div>";
	echo "<div class='ffeld50'><input type='checkbox' name='Peinzelwerte' value=1></input></div>";
	#echo "<div class='ffeld><input type='checkbox' value=1>Einzelwerte</input></div>";
	echo "<div class='ffeld'><input type='submit' name='aufruf' value='Ausw. Datumsbereich' $stil></input></form></div>";
	
	echo "</div>"; // Ende der Zeile
}

?>

</body>
