<?php
header ( 'content-type: text/html; charset=utf-8' );
/* Bearbeiten der Lieferanten - Stammdaten pro Lieferant */
session_start ();
$_SESSION ['aktiv'] = 0;
$PUser = $_SESSION ['MUser'];
$aktiv = 0;

if (isset ( $_POST ['Pnr'] )) {
	$Pnr = $_POST ['Pnr'];
}

require_once ('meine_daten.php');
require_once ('funktionen.php');
require_once ('cl_lieferanten.php');
require_once ('datum.php');
require_once ('cl_user.php');

$user = new cl_user ();
$dat = new datum ();
$lief = new cl_lieferanten ();
$user = new cl_user ();

require_once ('java.php');

$tabelle = 'lieferanten';
$Ptext = '';
$Pbem = '';
$dis = 'disabled';

if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$mRecht = 0;
$mRecht = substr ( $user->BStammdaten, 6, 1 );

if (isset ( $_POST ['senden'] )) {
	if ($_POST ['senden'] == 'Fenster schließen') {
	} else {
		if ($_POST ['senden'] == KTaktual) {
		}
		if (($_POST ['senden'] == KTspeichern)) {
			$Pname = $_POST ['Pname'];
			$Pap = $_POST ['Pap'];
			$Pplz = $_POST ['Pplz'];
			$Port = $_POST ['Port'];
			$Pstrasse = $_POST ['Pstrasse'];
			$Pemail = $_POST ['Pemail'];
			$Ptel = $_POST ['Ptel'];
			$Pnotruf = $_POST ['Pnotruf'];
			$Pland = $_POST ['Pland'];
			$Pzeit = $_POST ['Pzeit'];
			// cho "OK";
			if ($lief->aendern25 ( $Pnr, $Pname, $Pap, $Pplz, $Port, $Pstrasse, $Pland, $Pemail, $Pnotruf, $Ptel, $PUser, $Pzeit )) {
				$Ptext = "Datensatz erfolgreich geändert";
			}
		}
	}
}

echo "<div class='zeile'>";
echo "<div class='ffeld400'>$Ptext</div>";
echo "</div>";

if ($lief->sucheid ( $Pnr )) {
	$feldtype = 'text';
	$row = $lief->rnrsuche->fetch_Assoc ();
	
	require_once ('htmlcode1.php');
	echo "<TITLE> ", $row ['name'], "</TITLE>";
	require_once ('htmlcode2.php');
	
	$flegende = 'ffeld200 fett';
	
	echo "<div class='zeile hellblau'>";
	FensterZu ();
	if ($mRecht > KBerLesen) {
		echo "<div class='ffeld400'>&nbsp;</div>";
		echo "<div class='dform'><form method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<input type='hidden' name='Pnr'     value='$row[nr]'></input>";
		echo "<input type='hidden' name='Pzeit'   value='$row[zeit]'></input>";
		$text = KTaktual;
		echo "<div class='ffeld100'><input type='submit'  name='senden' value='$text'></input></div>";
		$text = KTspeichern;
		echo "<div class='ffeld100'><input type='submit'  name='senden' value='$text'></input></div>";
	}
	echo "</div><br><br>";
	
	$z = 0;
	$dis = '';
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Name:</div>";
	echo "<div class='ffeld400'><input type='text'  $dis name='Pname' value='$row[name]' size=70></input></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Ansprechpartner:</div>";
	echo "<div class='ffeld200'><input type='text'  $dis name='Pap' value='$row[ap]' size=30></input></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;PLZ:</div>";
	echo "<div class='ffeld400'><input type='text'  $dis name='Pplz' value='$row[plz]' size=20></input></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Ort:</div>";
	echo "<div class='ffeld400'><input type='text' $dis name='Port' value='$row[ort]' size=70 maxlength=120></input></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Straße:</div>";
	echo "<div class='ffeld400'><input type='text'  $dis name='Pstrasse' value='$row[strasse]' size=70 maxlength=254></input></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Land:</div>";
	echo "<div class='ffeld400'><input type='text' $dis name='Pland' value='$row[land]' size=70 maxlength=120></input></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Email:</div>";
	echo "<div class='ffeld400'><input type='text' $dis name='Pemail' value='$row[email]' size=70 maxlength=120></input></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Notruf:</div>";
	echo "<div class='ffeld400'><input type='text' $dis name='Pnotruf' value='$row[notruf]' size=70 maxlength=120></input></div>";
	echo "</div>";
	
	$zeifarb = zeilenfarbe ( $z ++ );
	echo "<div class='zeile $zeifarb'>";
	echo "<div class='$flegende'>&nbsp;Telefon:</div>";
	echo "<div class='ffeld400'><input type='text' $dis name='Ptel' value='$row[tel]' size=70 maxlength=120></input></div>";
	echo "</div>";
	
	if ($mRecht > KBerLesen) {
		echo "</form>";
	}
	
	echo "<br><hr>";
	echo "<div class='zeile hellgrau'>";
	echo "<div class='ffeld200'>&nbsp;letzte Bearbeitung am: </div>";
	echo "<div class='ffeld200'><input type='text' disabled name='' value='$row[lbearb]' ></input></div>";
	echo "<div class='ffeld100'>&nbsp;durch:</div>";
	echo "<div class='ffeld100'><input type='text' disabled name='' value='$row[benutzer]'></input></div>";
	echo "</div><br><br>";
} else {
	echo "<div class='zeile'>";
	echo "keine Daten gefunden</b>";
	echo "&nbsp;";
	echo "</div>";
	echo "<div class='dform'><form method='POST' action='zu.php' target=''></div>";
	echo "<br>";
	$vknopf = 'Fenster schliessen';
	echo "<div class='zeibutt'><input type='submit' value='$vknopf'></form></div>";
	echo "<div class='cleaner'>&nbsp;</div>";
	echo "</div>";
}

?>

</body>
