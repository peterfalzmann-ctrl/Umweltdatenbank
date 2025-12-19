<?php
session_start ();
// es werden die Benutzerdaten angezeigt, das Pw kann ge�ndert werden
/* PHP und MySQL */
$_SESSION ['aktiv'] = 1;

require_once ('A_M_verw.php');
require_once ('cl_user.php');
require_once ('meine_daten.php');
require_once ('java.php'); // Javascripte einbinden
require_once ('funktionen.php'); // Javascripte einbinden

$vknopf1 = 'Passwort aendern';
$vknopf2 = 'Benutzer waehlen';
$vknopf3 = 'aendern';
$vknopf4 = 'Passwort setzen';
$vknopf5 = 'neuer Benutzer';

$user1 = new cl_user ();
$user2 = new cl_user ();
$PUser1 = $_SESSION ['MUser'];
// der Benutzer stammt aus der Session
$PUser = $_SESSION ['MUser'];
$user = new cl_user ();
if (! $user->stelleberechtigung ( $PUser )) {
	die ();
}
$mRecht = 0;
$mRecht = substr ( $user->BVerwaltung, 2, 1 ); // auf User-Tabelle zugreifen und Berechtigung lesen


if (isset ( $_POST ['PUser2'] )) {
	$PUser2 = $_POST ['PUser2'];
} else {
	$PUser2 = $PUser1;
}

$Ptext = '';

if ($user1->SucheUser ( $PUser1 )) {
	
	#$mRecht = 3;   ##$user1->benrecht1;
	$mWerk = '01';
	
	if (isset ( $_POST ['senden'] )) {
		if ($_POST ['senden'] == $vknopf1) {
			// update in der Datenbank
			if ($_POST ['Pnpw1'] == $_POST ['Pnpw2']) {
				if ($user1->updatepw ( $PUser2, $_POST ['Papw'], $_POST ['Pnpw1'] )) {
					$Ptext = 'Passwort wurde ge�ndert';
				} else {
					$Ptext = 'Ihr altes Passwort ist nicht richtig';
				}
			} else {
				$Ptext = 'Sie müssen zweimal das gleiche Passwort eingeben';
			}
		}
		if ($_POST ['senden'] == $vknopf2) {
			// Benutzer wurde gew�hlt
		}
		if ($_POST ['senden'] == $vknopf3) {
			// Benutzerdaten �ndern
			if ($user1->updatedaten ( $_POST ['PUser2'], $_POST ['Pvname'], $_POST ['Pnname'], $_POST ['Pgruppe'], $_POST ['Pmail'], $_POST ['Pverteiler'], $PUser )) {
				$Ptext = 'Benutzerdaten wurden geändert';
				$PUser1 = $_POST ['PUser2'];
				$PUser2 = $_POST ['PUser2'];
			}
		}
		if ($_POST ['senden'] == $vknopf4) {
			// Benutzerdaten ändern
			if ($user1->setpw ( $_POST ['PUser2'], $_POST ['Pnpw1'] )) {
				$Ptext = 'Passwort wurde gesetzt';
			}
		}
		if ($_POST ['senden'] == $vknopf5) {
			if (($_POST ['PUser2'] != '') and ($_POST ['Pvname'] != '') and ($_POST ['Pnname'] != '') and ($_POST ['Pgruppe'] > 0)) {
				if ($user1->neuuser ( $_POST ['PUser2'], $_POST ['Pvname'], $_POST ['Pnname'], $_POST ['Pgruppe'], $PUser )) {
					$Ptext = 'neuer Benutzer wurde angelegt';
					
					$PUser1 = $_POST ['PUser2'];
					$PUser2 = $_POST ['PUser2'];
					// PUser2 = 'neuer Benutzer';
				}
			}
		}
	}
	
	if ($Ptext != '') {
		echo "<div class='zeile rot'>";
		echo "<div class='ffeld400'>$Ptext</div>";
		echo "</div>";
	}
	
	$nurlesen = 'readonly disabled';
	// Benutzerdaten anzeigen
	if ($mRecht >= KBerAendern) {
		echo "<div class='zeile hellgrau'>";
		echo "<div class='dform'><form name='pwup' method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
		echo "<div class='ffeld200'>Benutzername:</div>";
		
		if ($user1->alleUser ()) {
			echo "<div class='ffeld200'>";
			echo "<select name='PUser2' size='1'>";
			// in Feldeinlesen
			echo "<option value=0>keine Auswahl</option>";
			while ( $row = $user1->userliste->fetch_assoc()  ) {
				$sel = '';
				if ($row ['benutzer'] == $PUser2) {
					$sel = 'selected';
				}
				echo "<option value=$row[benutzer] $sel>", $row ['benutzer'],  "</option>";
			}
			echo "</select>";
			echo "</div>";
		}
		// Knopf Benutzer wählen
		echo "<div class='ffeld200'><input type='submit' name='senden' value='$vknopf2'></input></form></div>";
		echo "</div><hr>";
	}
	#echo $PUser1, "-", $PUser2;
	
	if ($PUser2 != '') {
		if ($user2->SucheUser ( $PUser2 )) {
			if ($mRecht >= KBerAendern) {
				echo "<div class='zeile hellgrau'>";
				echo "<div class='dform'><form name='pwup' method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
				echo "<input type='hidden' name='PUser1'   value='$PUser1' ></input>";
				echo "<input type='hidden' name='PUser2'   value='$PUser2' ></input>";
				echo "<input type='hidden' name='Pverteiler'   value='' ></input>";
				echo "<div class='ffeld200'>Name, Vorname:</div>";
				echo "<div class='ffeld200'><input type='text' name='Pnname' value='$user2->nname' ></input></div>";
				echo "<div class='ffeld200'><input type='text' name='Pvname' value='$user2->vname' ></input></div>";
				echo "</div>";
				
				echo "<div class='zeile hellgrau'>";
				echo "<div class='ffeld200'>Gruppe:</div>";
				if ($user2->alleGruppen ()) {
					echo "<div class='ffeld500'>";
					echo "<select name='Pgruppe' size='1'>";
					// in Feldeinlesen
					echo "<option value=0>keine Auswahl</option>";
					while ( $row = $user2->usergruppe->fetch_assoc() ) {
						$sel = '';
						if ($row ['gruppe'] == $user2->grnr) {
							$sel = 'selected';
						}
						echo "<option value=$row[gruppe] $sel>", $row ['name'], "</option>";
					}
					echo "</select>";
					echo "</div>";
					echo "</div>";
					echo "<div class='zeile hellgrau'>";
					echo "<div class='ffeld200'>EMail:</div>";
					echo "<div class='ffeld200'><input type='text' name='Pmail' value='$user2->mail' size=40></input></div>";
					echo "</div>";
					echo "<div class='zeile hellgrau'>";
					
					$check = '';
					if ($user2->verteiler == 1) {
						$check = 'checked';
					}
					echo "<div class='ffeld200'>Verteiler:</div>";
					echo "<div class='feld50'><input type='checkbox' $check value=1 name='Pverteiler' value='$user2->verteiler' ></input></div>";
					echo "</div>";
					// Knopf Benutzer �ndern
					echo "<div class='zeile hellgrau'>";
					echo "<div class='ffeld200'><input type='submit' name='senden' value='$vknopf3'></input></form></div>";
					echo "</div><br>";
					
					if ($mRecht >= KBerAendern) {
						echo "<hr>";
						echo "<div class='zeile1 hellgrau'>";
						echo "<div class='dform'><form name='pwup' method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
						echo "<input type='hidden' name='PUser1'   value='$PUser1' ></input>";
						echo "<input type='hidden' name='PUser2'   value='$PUser2' ></input>";
						echo "<div class='ffeld400'>Hier setzen sie ein neues Passwort:</div>";
						echo "</div>";
						
						echo "<div class='zeile1'>";
						echo "<div class='ffeld200'>neues Passwort:</div>";
						echo "<div class='ffeld200'><input type='password' name='Pnpw1' value='' ></input></div>";
						echo "</div>";
						
						echo "<div class='zeile1'>";
						echo "<div class='ffeld200'>neues Passwort wiederholen:</div>";
						echo "<div class='ffeld200'><input type='password' name='Pnpw2' value='' ></input></div>";
						
						echo "<div class='ffeld200'><input type='submit' name='senden' value='$vknopf4'></input></form></div>";
						echo "</div><br><br>";
					} else {
						echo "<div class='zeile1 hellgrau'>";
						echo "<div class='dform'><form name='pwup' method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
						echo "<input type='hidden' name='PUser1'   value='$PUser1' ></input>";
						echo "<input type='hidden' name='PUser2'   value='$PUser2' ></input>";
						echo "<div class='ffeld400'>Hier ändern sie ihr Passwort:</div>";
						echo "</div>";
						
						echo "<div class='zeile1'>";
						echo "<div class='ffeld200'>altes Passwort:</div>";
						echo "<div class='ffeld200'><input type='password' name='Papw' value='' ></input></div>";
						echo "</div>";
						
						echo "<div class='zeile1'>";
						echo "<div class='ffeld200'>neues Passwort:</div>";
						echo "<div class='ffeld200'><input type='password' name='Pnpw1' value='' ></input></div>";
						echo "</div>";
						
						echo "<div class='zeile1'>";
						echo "<div class='ffeld200'>neues Passwort wiederholen:</div>";
						echo "<div class='ffeld200'><input type='password' name='Pnpw2' value='' ></input></div>";
						
						echo "<div class='ffeld200'><input type='submit' name='senden' value='$vknopf1'></input></form></div>";
						echo "</div><br><br>";
					}
					
					// Knopf Benutzer neu anlegen
					echo "<hr>";
					echo "<div class='zeile'>";
					echo "<div class='ffeld200'>Benutzername:</div>";
					echo "<div class='ffeld200'>Name:</div>";
					echo "<div class='ffeld200'>Vorname:</div>";
					echo "<div class='ffeld200'>Gruppe:</div>";
					echo "</div>";
					echo "<div class='zeile'>";
					echo "<div class='dform'><form name='pwup' method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
					echo "<input type='hidden' name='PUser1'   value='$PUser1' ></input>";
					echo "<div class='ffeld200'><input type='text' name='PUser2' value='' ></input></div>";
					echo "<div class='ffeld200'><input type='text' name='Pnname' value='' ></input></div>";
					echo "<div class='ffeld200'><input type='text' name='Pvname' value='' ></input></div>";
					
					if ($user2->alleGruppen ( $mWerk )) {
						echo "<div class='ffeld200'>";
						echo "<select name='Pgruppe' size='1'>";
						// in Feldeinlesen
						echo "<option value=0>keine Auswahl</option>";
						while ( $row = $user2->usergruppe->fetch_assoc()  ) {
							echo "<option value=$row[gruppe]>", $row ['name'], "</option>";
						}
						echo "</select>";
						echo "</div>";
					}
					
					echo "<div class='ffeld200'><input type='submit' name='senden' value='$vknopf5'></input></form></div>";
				}
			} else {
				echo "<div class='zeile hellgrau'>";
				echo "<div class='ffeld200'>Name:</div>";
				echo "<div class='ffeld200 fett'>", $user2->vname, " ", $user2->nname, "</div>";
				echo "</div>";
				echo "<div class='zeile hellgrau'>";
				echo "<div class='ffeld200'>Gruppe:</div>";
				echo "<div class='ffeld500 fett'>", $user2->grname, "</div>";
				echo "</div>";
				
				echo "<hr>";
				echo "<div class='zeile hellgrau'>";
				echo "<div class='dform'><form name='pwup' method='POST' action='$_SERVER[PHP_SELF]' target=''></div>";
				echo "<input type='hidden' name='PUser1'   value='$PUser1' ></input>";
				echo "<input type='hidden' name='PUser2'   value='$PUser2' ></input>";
				echo "<div class='ffeld400'>Hier setzen sie ein neues Passwort:</div>";
				echo "</div>";
				
				echo "<div class='zeile'>";
				echo "<div class='ffeld400'>neues Passwort:</div>";
				echo "<div class='ffeld200'><input type='password' name='Pnpw1' value='' ></input></div>";
				echo "</div>";
				
				echo "<div class='zeile'>";
				echo "<div class='ffeld400'>neues Passwort wiederholen:</div>";
				echo "<div class='ffeld200'><input type='password' name='Pnpw2' value='' ></input></div>";
				
				echo "<div class='ffeld200'><input type='submit' name='senden' value='$vknopf4'></input></form></div>";
				echo "</div><br><br>";
				
			}
			echo "<br>";
			echo "<br>";
			echo "<br>";
		}
	}
}

?>

</body>
