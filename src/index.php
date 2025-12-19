<?php 
/* PHP und MySQL */
session_start ();

// Usernamen und Passwort eingeben und in der Datenbank prüfen

require_once ("meine_daten.php");
require_once ("cl_user.php");
require_once ("funktionen.php");

require_once ('htmlcode1.php');
require_once ('htmlcode2.php');

$us = new cl_user ();

// ## Browser abfragen und Variable setzen

if (strstr ( $_SERVER ['HTTP_USER_AGENT'], 'Opera' )) {
	
	$brows = ereg_replace ( ".+\(.+\) (Opera |v){0,1}([0-9,\.]+)[^0-9]*", "Opera \\2", $_SERVER ['HTTP_USER_AGENT'] );
	
	if (ereg ( '^Opera/.*', $_SERVER ['HTTP_USER_AGENT'] )) {
		$brows = ereg_replace ( "Opera/([0-9,\.]+).*", "Opera \\1", $_SERVER ['HTTP_USER_AGENT'] );
	}
} elseif (strstr ( $_SERVER ['HTTP_USER_AGENT'], 'MSIE' ))
	$brows = ereg_replace ( ".+\(.+MSIE ([0-9,\.]+).+", "Internet Explorer \\1", $_SERVER ['HTTP_USER_AGENT'] );
elseif (strstr ( $_SERVER ['HTTP_USER_AGENT'], 'Firefox' ))
	$brows = ereg_replace ( ".+\(.+rv:.+\).+Firefox/(.*)", "Firefox \\1", $_SERVER ['HTTP_USER_AGENT'] );
elseif (strstr ( $_SERVER ['HTTP_USER_AGENT'], 'Mozilla' ))
	$brows = ereg_replace ( ".+\(.+rv:([0-9,\.]+).+", "Mozilla \\1", $_SERVER ['HTTP_USER_AGENT'] );
else
	$brows = $_SERVER ['HTTP_USER_AGENT'];
	
	// echo "gefundener Browser :", $brows;
	
// ###
echo "<div class='zeile'>";
echo "<div class='dform'><form method='POST' name='FBenutzer' action='usercheck.php' target=''></div>";
$stil = "style='width:12em; height: 22px; font-size:10pt;'";
echo "<div class='ffeld200'>Benutzername:</div>";
echo "<div class='ffeld200'><input type='text' name='PUser' value='' size='30' maxlength='30' $stil></input></div>";
echo "</div>";

echo "<div class='zeile'>";
echo "<div class='ffeld200'>Passwort:</div>";
echo "<div class='ffeld200'><input type='password' name='Ppw' value='' size='30' maxlength='10' $stil></input></div></div>";

echo "<br>";

$vknopf = 'ok';
cursor ( "FBenutzer", "PUser" );
echo "<div class='zeibutt'><input type='submit' value='$vknopf'></form></div>";
echo "</div>";

?>

</body>