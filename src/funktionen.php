<?php
// Funktionen für das Programm QS
function farbwahl($nr) {
	$farbe = '';
	switch ($nr) {
		case (7) : // Komissionierlager wird Orange dargestellt wenn ide Vorbereitung abgeschlossen ist
		           // $farbe = 'FF9900';
			break;
		case (8) : // Komissionierlager wird grün dargestellt wenn es leer ist
		           // $farbe = '33CC00';
			break;
		case (9) : // Lagerbox wird blau dargestelle wenn sie leer ist
			$farbe = '#00BFFF';
			break;
		default : // Stapler oder LKW-Weg wird weiß dargestellt
			$farbe = 'FFFFFF';
			break;
	}
	return ($farbe);
}
function Seitenanzahl($Anzahl, $delta) {
	return ((($Anzahl - 1) / $delta) + 1);
}
function cursor($formular, $feld) {
	$string = "document.forms['$formular']." . $feld . ".focus();";
	echo "<script type='text/javascript'>";
	echo $string;
	echo "</script>";
}
function getvar($name) {
	global $_GET, $_POST, $_SESSION;
	if (isset ( $_SESSION [$name] )) {
		return $_SESSION [$name];
	} else {
		if (isset ( $_GET [$name] )) {
			return $_GET [$name];
		} else {
			if (isset ( $_POST [$name] )) {
				return $_POST [$name];
			} else {
				return false;
			}
		}
	}
}
function zeigerohfertig($rohfertig) {
	$text = 'Fertigteil';
	if ($rohfertig == 0) {
		$text = 'Rohteil';
	}
	return ($text);
}
function zeilenfarbe($i, $farbe = 'hellgrau') {
	// hier wird folgendes zurückgeliefert:
	// ist die Zeile gerade: hellgrau
	// ist die Zeile ungerade: nichts
	if (($i % 2) == 0) {
		$zeifarbe = $farbe;
	} else {
		$zeifarbe = '';
	}
	return ($zeifarbe);
}
function bedingung($bed, $bed1, $nor, $start = ' where ') {
	if ($bed == $start) {
		if ($bed1 != '') {
			$bed = $bed . $bed1;
		}
	} else {
		if ($bed1 != '') {
			$bed = $bed . $nor . $bed1;
		}
	}
	return ($bed);
}
function blaettern($knopf) {
	// cho $knopf, "<br>";
	$Pweg = 0;
	if ($knopf == KESeite) {
		$Pweg = 0;
	}
	if ($knopf == KVSeite) {
		$Pweg = 1;
	}
	if ($knopf == KNSeite) {
		$Pweg = 2;
	}
	if ($knopf == KLSeite) {
		$Pweg = 3;
	}
	if ($knopf == KTaendern) {
		$Pweg = 4;
	}
	if ($knopf == KTsuchen) {
		$Pweg = 5;
	}
	if ($knopf == KTaktual) {
		$Pweg = 6;
	}
	return ($Pweg);
}
function FeldOK($status) {
	if ($status == 1) {
		Return ('hellgruen');
	} else {
		Return ('rot');
	}
}
function divnull ($dividend, $divisor) {
	if ($divisor == 0) {
		return (0);
	} else {
		return ($dividend / $divisor);
	}
}
function umschalter($status, $unten, $delta, $anzahl) {
	// cho $status, "-", $unten, "-", $delta, "-", $anzahl, "<br>";
	if ($unten == '') {
		$unten = 0;
	}
	switch ($status) {
		case 0 : // erste Seite
			$unten = 0;
			break;
		
		case 1 : // vorherige Seite
			$unten -= $delta;
			break;
		
		case 2 : // nächste Seite
			$unten += $delta;
			if ($unten > $anzahl) {
				$unten -= $delta;
			}
			break;
		
		case 4 :
			// nichts machen Seite bleibt gleich
			break;
		
		case 3 : // letzte Seite
			if (($anzahl % $delta) == 0) {
				// exakte Anzahl von Seiten, die letzte Seite ist von oben bis unten gef�llt
				$unten = (($anzahl / $delta) - 1) * $delta;
			} else {
				$unten = (floor ( $anzahl / $delta )) * $delta;
			}
			break;
		
		case 5 : // mit Suchbegriff
			$unten = 0;
			break;
		case 6 : // Aktualisieren, bleibe auf der gleichen Seite
			$unten = $unten;
			break;
	}
	if ($unten < 0) {
		$unten = 0;
	}
	return ($unten);
}
function bildverkleinern($bild, $bildordner, $vsordner, $breite) {
	$PicPathIn = $bildordner; // "./vdoku/"; // Pfad Original Bilder
	$PicPathOut = $vsordner; // "./vorschau/"; // Pfad kleine Bilder? Chmod 777 !!
	$picbreite = $breite; // ??? Pixel soll Bild breit sein
	                      
	// Bilddaten feststellen
	$size = getimagesize ( "$PicPathIn" . "$bild" );
	$breite = $size [0];
	$hoehe = $size [1];
	$neueBreite = $picbreite;
	$neueHoehe = intval ( $hoehe * $neueBreite / $breite );
	
	if ($size [2] == 1) {
		// Es ist ein GIF
		$altesBild = ImageCreateFromGIF ( "$PicPathIn" . "$bild" );
		$neuesBild = ImageCreate ( $neueBreite, $neueHoehe );
		ImageCopyResized ( $neuesBild, $altesBild, 0, 0, 0, 0, $neueBreite, $neueHoehe, $breite, $hoehe );
		ImageGIF ( $neuesBild, "$PicPathOut" . "tn_" . "$bild" );
	}
	
	if ($size [2] == 2) {
		// Es ist ein JPG
		$altesBild = ImageCreateFromJPEG ( "$PicPathIn" . "$bild" );
		$neuesBild = imagecreatetruecolor ( $neueBreite, $neueHoehe );
		ImageCopyResized ( $neuesBild, $altesBild, 0, 0, 0, 0, $neueBreite, $neueHoehe, $breite, $hoehe );
		ImageJPEG ( $neuesBild, "$PicPathOut" . "tn_" . "$bild" );
	}
	
	if ($size [2] == 3) {
		// Es ist ein PNG
		$altesBild = ImageCreateFromPNG ( "$PicPathIn" . "$bild" );
		$neuesBild = ImageCreate ( $neueBreite, $neueHoehe );
		ImageCopyResized ( $neuesBild, $altesBild, 0, 0, 0, 0, $neueBreite, $neueHoehe, $breite, $hoehe );
		ImagePNG ( $neuesBild, "$PicPathOut" . "tn_" . "$bild" );
	}
}
function FensterZu() {
	echo "<div class='dform'><form method='POST' action='zu.php' target=''></div>";
	$vknopf = 'Fenster schliessen';
	echo "<div class='ffeld200'><input type='submit' value='$vknopf'></input></form></div>";
}
function FensterZu2() {
	echo "<div class='ffeld100'>&nbsp;</div>";
	$stil = "style='width:12em; height: 35px; font-size:14pt;'";
	echo "<div class='dform'><form method='POST' action='zu.php' target=''></div>";
	$vknopf = 'Fenster schliessen';
	echo "<div class='ffeld300'><input type='submit' value='$vknopf' $stil></input></form></div>";
}
function Hilfe() {
	$doku = KTdoku;
	$stil = "style='width:12em; height: 35px; font-size:14pt; background-color:#FFFF00;'";
	echo "<div class='dform'><form action='$doku' target='_blank' method='POST'></div>";
	echo "<div class='ffeld300'><input type='submit' value='Hilfe' $stil></input></form></div>";
}


function statusfarbe($status) {
	$bgfarbe = '';
	if (($status == 2) or ($status == NULL)) {
		// rot
		$bgfarbe = 'background-color:#FF0000;';
	} else {
		if ($status == 1) {
			// gelb
			$bgfarbe = 'background-color:#FFFF00;';
		} else {
			// grün
			$bgfarbe = 'background-color:#33CC00;';
		}
	}
	return ($bgfarbe);
}
function statussdb($anzahl, $datum, $warnalter) {
	require_once 'datum.php';
	$dat = new datum ();
	$datumsdb = '';
	$datumheute = '';
	if ($datum != '') {
		$datumheute = date ( 'Ymd' );
		$datumsdb = (substr ( $datum, 6, 4 ) + KDSDBAlter) . substr ( $datum, 3, 2 ) . Substr ( $datum, 0, 2 );
	}
	// cho "<div class='zeile'>";
	// echo "Datumheute:" , $datumheute, " Datums SDB: ", $datum, "errechnetes Alter: ", $datumsdb, " KDSDBAlter : ", $warnalter;
	// cho " Datum: ", $datumheute, "errechnetes Alter: ", $datumsdb;
	// Wenn keine Sicherheitsdatenblatt vorhanden ist, ist der Schalter rot
	// ist eins vorhanden geht es nach Alter, ist der Stand älter als die Konstante KDSDBAlter (in Jahren) wird der Schalter gelb oder wenn es jünger ist grün
	$bgfarbe = '';
	if (($anzahl == 0) or ($anzahl == NULL)) {
		// kein SDB vorhanden
		$bgfarbe = 'background-color:#FF0000;'; // rot
	} else {
		if ($datum == '') {
			$bgfarbe = 'background-color:#FF0000;'; // rot
		} else {
			if ($datumsdb >= $datumheute) {
				$bgfarbe = 'background-color:#33CC00;'; // grün
			} else {
				$bgfarbe = 'background-color:#FFFF00;'; // gelb
			}
		}
	}
	return ($bgfarbe);
}
function warten($sekunden) {
	$zeit = time ();
	// cho 'Startzeit: '.$zeit.'<br>';
	// ddiere nun die wartezeit in Sekunden zu $zeit hinzu.
	$zeit = $zeit + $sekunden;
	
	// warten
	while ( $zeit > time () ) {
		// arte;
	}
	// cho 'Endezeit: '.time().'<br
}

?>