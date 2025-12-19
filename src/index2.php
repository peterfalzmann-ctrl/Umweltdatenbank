<?php
session_start ();
require_once 'meine_daten.php';
require_once 'cl_user.php';

if (! $_SESSION ['Mok']) {
	Header ( "Location: zu.php" );
}
$PUser = $_SESSION ['MUser'];
$user = new cl_user ();
$user->stelleberechtigung ( $PUser );

$mRverwaltung = substr ( $user->BVerwaltung, 0, 1 );   // Verwaltung
$mRStammdaten = substr ( $user->BStammdaten, 0, 1 );   // Stammdaten
$mRAnlagen = substr ( $user->BAnlagen, 0, 1 );   // Anlagen
$mRGefahrstoffe = substr ( $user->BGefahrstoffe, 0, 1 );     // Gefahrstoffe
$mRAbfallvorgaenge  = substr ( $user->BAbfallvorgaenge, 0, 1 );     // Abfallvorgänge
$mRAbfallstammdaten  = substr ( $user->BAbfallstammdaten, 0, 1 );     // Abfallvorgänge

unset ($_SESSION['Pid']);
$_SESSION['aktiv'] = 0;
$farbe = 'background-color: green;';

require_once ('htmlcode1.php');
echo "<TITLE>", KTITEL, "</TITLE>";
require_once ('htmlcode2.php');

echo "<Body class=HGrund>";
echo "<div class=dkopf>", KPROGRAMMTITEL, "</div>";
$menueeinblenden = false;

if (isset ( $_POST ['abfall'] ) and ($_POST ['abfall'] == 1)) {
	$menueeinblenden = true;
	$abfall = 0;
}
#echo "Abfall:", $abfall, "Menü:",  $menueeinblenden;
if (isset ( $_POST ['senden'] )) {
	$farbe = 'background-color: green;';
}

echo "<div class='dform'><form name='amm' action='$_SERVER[PHP_SELF]' method='POST'>";
echo "<input type='hidden' name='abfall' value='0'></input>";
$stil = "style='$farbe margin-top: 5px;
		width: 220px;
    height: 220px;
    text-align: center;
    color: #000;
    border-radius: 110px;font-size:12pt;'";
$titel = KPROGRAMMTITEL;
echo "<div class='ammkreis'><input type='submit' name='senden'  value='$titel' $stil></input></form></div>";

$stil = "style='background-color: yellow;
		margin-top: 2px;
    width: 196px;
    height: 36px;
    border: 1px solid black;
    text-align: center;
		font-weight: bold;
    border-radius: 48px;
		font-size:12pt;'";

$unerlaubt = 10000;
// Gefahrstoffe
if ($mRGefahrstoffe >= KBerLesen) {
	echo "<div class='dform'><form name='gef' action='A_M_gefahr0.php' target='_blank' method='POST'></div>";
	#echo "<div class='gefkreis'><input type='submit' value='Gefahrstoffe' $stil></input></form></div>";
	echo "<div class='genkreis'><input type='submit' value='Gefahrstoffe' $stil></input></form></div>";
}

// Dokumentation
#echo "<div class='dform'><form name='ab' action='A_M_Kurzanleitung.php' target='_blank' method='POST'></div>";
#echo "<div class='gefkreis2'><input type='submit' value='Kurzanleitung' $stil></input></form></div>";

// Anlagen
if ($mRAnlagen >= KBerLesen) {
	echo "<div class='dform'><form name='anl' action='A_M_anlagen0.php' target='_blank' method='POST'></div>";
	#echo "<div class='anlkreis'><input type='submit' value='Anlagen' $stil></input></form></div>";
	echo "<div class='anlkreis'><input type='submit' value='Anlagen' $stil></input></form></div>";
}
/*
// Betriebsanweisungen   ==> KBerLesen
if ($mRba >= $unerlaubt) {
	echo "<div class='dform'><form name='ba' action='A_M_betriebsanw.php' target='_blank' method='POST'></div>";
	echo "<div class='bakreis'><input type='submit' value='Betriebsanweisungen' $stil></input></form></div>";
}
// Genehmigungen   KBerLesen
if ($mRgen >= $unerlaubt) {
	echo "<div class='dform'><form name='gen' action='A_M_genehm.php' target='_blank' method='POST'></div>";
	echo "<div class='genkreis'><input type='submit' disabled value='Genehmigungen' $stil></input></form></div>";
}
*/
// Abfälle
if ($mRAbfallvorgaenge >= KBerLesen) {
	echo "<div class='dform'><form name='ab' action='$_SERVER[PHP_SELF]' target='' method='POST'></div>";
	echo "<input type='hidden' name='abfall' value='1'></input>";
	echo "<div class='abfkreis'><input type='submit' value='Abfälle' $stil></input></form></div>";
}

if ($menueeinblenden == true) {
	if ($mRAbfallvorgaenge >= KBerLesen) {
		echo "<div class='dform'><form name='ab' action='A_M_abfaelle0.php' target='_blank' method='POST'></div>";
		echo "<div class='abfstkreis'><input type='submit' value='Stammdaten' $stil></input></form></div>";
	}
	if ($mRAbfallstammdaten >= KBerLesen) {
		echo "<div class='dform'><form name='ab' action='A_M_abfaelle3.php' target='_blank' method='POST'></div>";
		echo "<div class='abfvgkreis'><input type='submit' value='Vorgänge' $stil></input></form></div>";
	}
}
/*
// Informationen
if ($mRin >= $unerlaubt) {
	echo "<div class='dform'><form name='inf' action='A_M_inf.php' target='_blank' method='POST'></div>";
	echo "<div class='infkreis'><input type='submit' value='Informationen' $stil></input></form></div>";
}
*/
// Verwaltung
if ($mRverwaltung >= KBerLesen) {
	echo "<div class='dform'><form name='verw' action='A_M_verw0.php' target='_blank' method='POST'></div>";
	#echo "<div class='verwkreis'><input type='submit' value='Verwaltung' $stil></input></form></div>";
	echo "<div class='infkreis'><input type='submit' value='Verwaltung' $stil></input></form></div>";
}
if ($mRStammdaten >= KBerLesen) {
	echo "<div class='dform'><form name='verwst' action='A_M_verw_R.php' target='_blank' method='POST'></div>";
	echo "<div class='verwkreisst'><input type='submit' value='Stammdaten' $stil></input></form></div>";
}

?>

</body>

