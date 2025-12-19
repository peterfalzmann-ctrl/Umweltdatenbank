<?php
header ( 'content-type: text/html; charset=utf-8' );
/*
 * Betriebsanweisungen fü¼r die einzelne Anlage
 */
session_start ();
$_SESSION ['aktiv'] = 0; // aktiv immer wieder auf Startwert zurÃ¼cksetzen

require_once ('cl_prbaawsv.php');
require_once ('cl_user.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');

$Ptext = '';
$Pbtyp = '';

$user = new cl_user ();
$prba = new cl_prbaawsv();

$PUser = $_SESSION ['MUser'];
$mRecht = 3;

$Pid = $_POST ['Pid'];

// aus dem eigenen Modul aufgerufen
if (isset ( $_POST ['senden'] )) {
	if ($_POST ['senden'] == KTprint) {
		if ($prba->drucken($Pid )) {
			$Ptext = 'Betriebsanweisung wurde gedruckt';
		}
	}
}


require_once ('java.php');
require_once ('htmlcode1.php');
echo "<TITLE>", $Pid, "</TITLE>";
require_once ('htmlcode2.php');
echo "<div class='zeile'>&nbsp;</div>";


?>

</body>
