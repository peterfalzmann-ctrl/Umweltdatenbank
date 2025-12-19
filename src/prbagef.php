<?php
session_start ();
$_SESSION ['aktiv'] = 0; // aktiv immer wieder auf Startwert zurücksetzen

require_once ('cl_prbagef.php');
require_once ('cl_user.php');

require_once ('meine_daten.php');
require_once ('funktionen.php');

$Ptext = '';

$user = new cl_user ();
$prba = new cl_prbagef();

$PUser = $_SESSION ['MUser'];
$mRecht = 3;
if ($user->SucheUser($PUser)) {
	$prba->abteilung = $user->abt;
	$prba->benutzer = $PUser;
}
$Pid = $_POST ['Pid'];

// aus dem eigenen Modul aufgerufen
if (isset ( $_POST ['senden'] )) {
	if ($_POST ['senden'] == KTbaprint) {
		$prba->benutzer = $PUser;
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
