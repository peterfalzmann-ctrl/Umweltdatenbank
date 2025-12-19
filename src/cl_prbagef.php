<?php
require_once ('meine_daten.php');
require_once ('dbzugriff.php');
require_once ('../tools/fpdf/fpdf.php');
require_once ('cl_stoffdaten.php');
require_once ('cl_abteilungen.php');
class cl_prbagef extends FPDF {
	function __construct() {
		parent::FPDF ( 'P', 'mm', 'A4' ); // # Konstruktor der Basisklasse aufrufen !!!!
		$this->DatExt = ".pdf";
		$this->Seite = 1;
		$this->db = new dbzugriff ();
		$this->dbvb = $this->db->connect ();
		// Variablennamen definieren
		// etlocale ( LC_ALL, 'de_DE' );
		$this->strichbreite = 2; // Links und rechts von der BA sind senkrechte Striche in dieser Breite
		$this->titel = 'Betriebsanweisung - AwSV';
		$this->uezeile1 = strtoupper ( 'Betriebsanweisung' );
		$this->uezeile2 = 'gemäß §14 GefStoffV';
		$this->uezeile3 = 'Gefahrstoffbezeichnung';
		$this->uezeile4 = 'Gefahren für Mensch und Umwelt';
		$this->uezeile5 = 'Schutzmaßnahmen und Verhaltensregeln';
		$this->uezeile6 = 'Verhalten im Gefahrenfall';
		$this->uezeile7 = 'Erste Hilfe';
		$this->uezeile8 = 'Sachgerechte Entsorgung';
		
		$this->LeftMargin = 5; // Linker Rand
		$this->TopMargin = 2; // Oberer Rand
		$this->Abstand = 3; // Textabstand vom linken Rand
		
		$this->hgfarbe1 = 255; // orange
		$this->hgfarbe2 = 99;
		$this->hgfarbe3 = 00;
		
		$this->maxbreite = 200;
		$this->rechterStrich = $this->maxbreite - 17; // Rechter Strich vor den Grafiken
		$this->ZeilenhoeheKopf = 5; // Zeilenhöhe für den Header
		$this->Zeilenhoehe = 4; // Standardzeilenhoehe für den normalen Text
		$this->Zeilenhoehetext = 4;
		; // H- und P-Sätze
		$this->linkerStrich = 20; // linker Strich hinter der ersten Grafik
		$this->kleinerStrich = 20; // Platz vom vorderen Rand bis zum ersten dünnen Strich nach dem ersten Bild
		$this->Grafikstartlinks = $this->strichbreite + $this->LeftMargin + 2;
		
		$this->BlockAbstand = 2;
		$this->SetLeftMargin ( $this->LeftMargin );
		$this->SetTopMargin ( $this->TopMargin );
		$this->SetTitle ( $this->titel );
		$this->SetAuthor ( 'Duktus GmbH' );
		$this->SetCreator ( 'Duktus GmbH' );
		
		// Überschriften für die Hinweise
		$this->ErsteHilfe = ARRAY (
				'Allgemeine Hinweise: ',
				'Nach Einatmen: ',
				'Nach Hautkontakt: ',
				'Nach Augenkontakt: ',
				'Nach Verschlucken: ' 
		);
		
		// Level 1 Hinweise für Erste Hilfe
		$this->ErsteHilfeLevel1 = Array (
				'Verunreinigte Kleidungsstücke entfernen.',
				'Bei Atembeschwerden an die frische Luft bringen und in einer Position ruhigstellen, die das Atmen erleichtert.',
				'Mit viel Wasser und Seife abwaschen / duschen.',
				'Mindestens 10 Minuten mit Wasser spülen (Augenspülflasche / Augendusche).',
				'Kein Erbrechen auslösen. Mund mit Wasser ausspülen.' 
		);
		
		// Level 2 Hinweise für Erste Hilfe
		$this->ErsteHilfeLevel2 = Array (
				'Verunreinigte Kleidungsstücke entfernen. Bei Exposition, Unwohlsein oder Auftreten von Symptomen ärztliche Hilfe hinzuziehen und SDB / BA / Etikett bereithalten.',
				'An die frische Luft bringen und in einer Position ruhigstellen, die das Atmen erleichtert.',
				'Mit viel Wasser und Seife abwaschen / duschen.',
				'Mindestens 10 Minuten mit Wasser spülen (Augenspülflasche / Augendusche). Vorhandene Kontaktlinsen nach Möglichkeit entfernen. Weiter spülen.',
				'Kein Erbrechen auslösen. Mund mit Wasser ausspülen.' 
		);
		
		// Level 3 Hinweise für Erste Hilfe
		$this->ErsteHilfeLevel3 = Array (
				'Verunreinigte Kleidungsstücke entfernen. Sofort ärztliche Hilfe hinzuziehen / Giftnotruf / Notruf anrufen und SDB / BA / Etikett bereithalten.',
				'An die frische Luft bringen und in einer Position ruhigstellen, die das Atmen erleichtert.',
				'Mit viel Wasser und Seife abwaschen / duschen.',
				'Mindestens 10 Minuten mit Wasser spülen (Augenspülflasche / Augendusche). Vorhandene Kontaktlinsen nach Möglichkeit entfernen. Weiter spülen.',
				'Kein Erbrechen auslösen. Mund mit Wasser ausspülen.' 
		);
	}
	function strich($zhoehe) {
		// nur einen waagerechten Strich in der aktuellen Füllfarbe über die gesamte Breite ziehen
		$this->Cell ( $this->maxbreite, $zhoehe, '', 0, 1, 'C', 1 ); // vorderer Strich
	}
	function Zeile1($text, $zhoehe, $fuellen, $Ausrichtung, $fett) {
		// Zeile mit einem Text und linker und rechter Begrenzung in bestimmter Höhe und mit Fülloption
		$this->SetFont ( '', $fett, 10 );
		// this->Cell ( $this->strichbreite, $zhoehe, '', 0, 0 ); // Platz für den vorderen Strich
		$this->Cell ( $this->maxbreite - 1, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text ), 0, 1, $Ausrichtung, $fuellen );
		$this->SetFont ( '', '', 8 );
	}
	function ZeileUS($text1, $text2, $zhoehe, $fuellen) {
		// Zeile mit zwei Texten mit linker und rechter Begrenzung in bestimmter Höhe und mit Fülloption
		$this->Cell ( $this->strichbreite, $zhoehe, '', 0, 0, 'C', 1 ); // vorderer Strich
		$this->Cell ( ($this->maxbreite - (2 * $this->strichbreite)) / 2, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text1 ), 0, 0, 'L', $fuellen );
		$this->Cell ( ($this->maxbreite - (2 * $this->strichbreite)) / 2, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text2 ), 0, 1, 'L', $fuellen );
	}
	function Zeile4a($text1, $text2, $text3, $zhoehe) {
		$feld1 = $this->kleinerStrich;
		$this->Cell ( $this->strichbreite, $zhoehe, '', 0, 0 ); // Platz für den vorderen Strich
		$this->SetFont ( '', '', '8' );
		$this->Cell ( $feld1, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text1 ), '', 0 );
		$this->SetFont ( '', 'B', '8' );
		$b2 = ceil ( $this->GetStringWidth ( $text2 ) );
		$feldbreite = $this->maxbreite - (2 * $this->strichbreite) - $feld1;
		$this->Cell ( $b2, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text2 ), 0, 0, '' );
		$this->SetFont ( '', '', '8' );
		$this->Cell ( $feldbreite - $b2, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text3 ), '', 1, '' );
	}
	function ZeileErsteHilfe($text1, $zhoehe) {
		$feld1 = $this->kleinerStrich;
		$this->SetFont ( '', 'B', '8' );
		$b2 = ceil ( $this->GetStringWidth ( $text1 ) );
		$this->Cell ( $b2, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text1 ), 0, 0, 'L' );
		$this->SetFont ( '', '', '8' );
	}
	function normalerText($text, $Anfang, $Laenge, $zhoehe, $Format = '', $Umbruch, $Rahmen = '') {
		$this->SetFont ( '', $Format, '' );
		$this->SETX ( $Anfang );
		$this->Cell ( $Laenge, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text ), $Rahmen, $Umbruch );
	}
	function multizeile($x, $y, $text, $textlaenge, $hoehe, $ausrichtung) {
		$this->SetXY ( $x, $y );
		$text = iconv ( 'UTF-8', 'windows-1252', $text );
		$this->multicell ( $textlaenge, $hoehe, $text, '', $ausrichtung );
		$y = $this->GetY ();
		return ($y);
	}
	function Header() {
		$zhoehe = $this->ZeilenhoeheKopf;
		$wo = 'L';
		$this->SetFont ( 'Arial', 'B', 12 );
		$this->SetFillColor ( $this->hgfarbe1, $this->hgfarbe2, $this->hgfarbe3 );
		$this->SetTextColor ( 255, 255, 255 );
		$this->SetTextColor ( 0, 0, 0 );
		
		$this->strich ( 2 ); // Startzeile ohne Text
		$this->Anfangx = $this->GETX ();
		$this->Anfangy = $this->GETY () - 1;
		$this->Image ( 'img/191106_vRproduction_RGB.jpg', $this->Anfangx + 5, $this->Anfangy + 3, 30, 0, 'jpg' );
		// Nächste Zeile mit der BA-Anweisung
		$this->Cell ( $this->strichbreite, $zhoehe, '', 0, 0 ); // Platz für den vorderen Strich
		$this->Cell ( 40, $zhoehe, iconv ( 'UTF-8', 'windows-1252', '' ), 0, 0, 'L', 0 );
		$this->SetFont ( '', 'BU', 12 );
		$this->Cell ( 90, $zhoehe, iconv ( 'UTF-8', 'windows-1252', strtoupper ( $this->uezeile1 ) ), 'L', 0, 'L', 0 );
		$this->SetFont ( '', '', 8 );
		$this->Cell ( 30, $zhoehe, iconv ( 'UTF-8', 'windows-1252', ($this->uezeile2) ), 'R', 0, 'L', 0 );
		$this->Cell ( $this->maxbreite - 160 - 2 * $this->strichbreite, $zhoehe, iconv ( 'UTF-8', 'windows-1252', '' ), 'L', 1, 'L', 0 );
		
		// Zeile 2
		$this->Cell ( $this->strichbreite, $zhoehe, '', 0, 0 ); // Platz für den vorderen Strich
		$this->Cell ( 40, $zhoehe, iconv ( 'UTF-8', 'windows-1252', '' ), 0, 0, 'L', 0 );
		$this->SetFont ( '', '', 12 );
		$this->Cell ( 90, $zhoehe, iconv ( 'UTF-8', 'windows-1252', '' ), 'LB', 0, 'L', 0 );
		$this->SetFont ( '', '', 8 );
		$this->Cell ( 30, $zhoehe, iconv ( 'UTF-8', 'windows-1252', '' ), 'RB', 0, 'L', 0 );
		$heute = date ( 'd.m.Y' ); // aktuelles Datum spiegelt den Stand des SDB wieder
		$this->Cell ( $this->maxbreite - 160 - 2 * $this->strichbreite, $zhoehe, iconv ( 'UTF-8', 'windows-1252', 'Stand: ' . $heute ), '', 1, 'R', 0 ); // hier Stand der BA einfügen aus der DB
		                                                                                                                                                 
		// Zeile 3
		$this->SetFont ( '', '', 8 );
		$abteilung = new cl_abteilungen ();
		$this->abttext = '';
		$sql = "SELECT g.gefstoff, a.abt
					from stoffdatenabteilungen as g
					left join tab_abteilungen as a on g.abt = a.nr
					where g.gefstoff = '$this->Gefstoff'
					order by a.abt";
		$abttext = '';
		$r1 = $abteilung->db->senden ( $sql );
		while ( $rowabt = $r1->fetch_assoc () ) {
			$this->abttext = $this->abttext . $rowabt ['abt'] . ' // ';
		}
		
		$this->Cell ( $this->strichbreite, $zhoehe, '', 0, 0 ); // Platz für den vorderen Strich
		$this->Cell ( 40, $zhoehe, iconv ( 'UTF-8', 'windows-1252', '' ), 0, 0, 'L', 0 );
		$this->SetFont ( '', 'B', 8 );
		$this->Cell ( 25, $zhoehe, iconv ( 'UTF-8', 'windows-1252', 'Arbeitsplatz:' ), 'LT', 0, 'L', 0 );
		$this->SetFont ( '', '', 8 );
		$this->Cell ( 95, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $this->abttext ), 'RT', 1, 'L', 0 );
		
		// Zeile 4
		$this->SetFont ( '', '', 8 );
		$this->Cell ( $this->strichbreite, $zhoehe, '', 0, 0 ); // Platz für den vorderen Strich
		$this->Cell ( 40, $zhoehe, iconv ( 'UTF-8', 'windows-1252', '' ), 0, 0, 'L', 0 );
		$this->SetFont ( '', 'B', 8 );
		$this->Cell ( 25, $zhoehe, iconv ( 'UTF-8', 'windows-1252', 'Verantwortlich: ' ), 'TL', 0, 'L', 0 );
		$this->SetFont ( '', '', 8 );
		$this->Cell ( 95, $zhoehe, iconv ( 'UTF-8', 'windows-1252', 'Abteilungsleitung' ), 'RT', 1, 'L', 0 );
		#$this->Cell ( $this->maxbreite - 160 - 2 * $this->strichbreite, $zhoehe, iconv ( 'UTF-8', 'windows-1252', '' ), '', 1, 'L', 0 );
		
		// Zeile 5
		$this->SetFont ( '', '', 8 );
		$this->Cell ( $this->strichbreite, $zhoehe, '', 0, 0 ); // Platz für den vorderen Strich
		$this->Cell ( 40, $zhoehe, iconv ( 'UTF-8', 'windows-1252', '' ), 0, 0, 'L', 0 );
		$this->SetFont ( '', 'B', 8 );
		$this->Cell ( 25, $zhoehe, iconv ( 'UTF-8', 'windows-1252', 'Tätigkeit: ' ), 'LT', 0, 'L', 0 ); // . $this->vbetrieb
		$this->SetFont ( '', '', 8 );
		$text = $this->vbetrieb;
		$this->Cell ( 95, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text ), 'TR', 1, 'L', 0 );
		#$this->Cell ( $this->maxbreite - 160 - 2 * $this->strichbreite, $zhoehe, iconv ( 'UTF-8', 'windows-1252', '' ), '', 1, 'L', 0 );
	}
	function Footer() {
		$zhoehe = $this->Zeilenhoehe;
		$this->SetY ( - 16 );
	}
	function Seitenumbruch($h, $AnfangX, $AnfangY, $Rechts) {
		if ($this->GetY () + $h > $this->PageBreakTrigger) {
			$this->ln ( 2 );
			$this->Zeile1 ( '', 2, 1, 'L', 'B' ); // Abschlusszeile
			$EndeX = $this->GETX ();
			$EndeY = $this->GETY () - 1;
			$this->SetDrawColor ( $this->hgfarbe1, $this->hgfarbe2, $this->hgfarbe3 );
			$this->SetLineWidth ( 2 );
			$this->line ( $AnfangX, $AnfangY, $AnfangX, $EndeY );
			$this->line ( $AnfangX + $Rechts, $AnfangY, $AnfangX + $Rechts, $EndeY );
			$this->Seite ++;
			if ($h == 1000) {
			} else {
				$this->SetLineWidth ( 0.2 );
				$this->SetDrawColor ( 0, 0, 0 );
				$this->AddPage ( $this->CurOrientation );
			}
			return (true);
		}
		
		return (false);
	}
	function drucken($Sid) {
		$linkerRand = 22; // this->LeftMargin + 5;
		$rechts = $this->maxbreite - 1;
		$symbolhoehe = 14;
		$Bildhoehe = 15;
		$Bildabstand = 1;
		$grafikstart = $this->rechterStrich + 2; // Hier startet die 2. Grafik
		$this->Gefstoff = $Sid;
		
		$stoff = new cl_stoffdaten ();
		if ($stoff->sucheid ( $Sid )) {
			$this->row = $stoff->idsuche->fetch_assoc ();
			$this->stoffname = $this->row ['name']; // Stoffname
			$this->lieferant = $this->row ['lieferant']; // Lieferant
			$this->liefnr = $this->row ['liefnr']; // Lieferantenschlüssel
			$this->notruf = $this->row ['notruf']; // Notrufnummer
			$this->bemerkungen = $this->row ['bem']; // allg. Bemerkungen
			$this->bemgefahr = $this->row ['bemgefahr']; // allg. Bemerkungen im Gefahrenfall
			$this->bemschutz = $this->row ['bemschutz']; // Bemerkungen Schutzmaßnahmen
			$this->bemerstehilfe = $this->row ['bemerstehilfe']; // Bemerkungen Erste Hilfe
			$this->bemmensch = $this->row ['bemmensch']; // Bemerkungen Mensch und Umwelt
			$this->bemarbmed = $this->row ['bemarbmed']; // Bemerkungen ArbMed VV
			$this->erstehilfelevel = $this->row ['erstehilfe']; // Erste Hilfe Level für die allgemeinen Texte
			$this->gefahrstoff = $this->row ['gefstoff']; // Ist es ein Gefahrstoff 1 = ja, 0 = nein
			$this->standsdb = $this->row ['dsdb'];
			$this->vbetrieb = $this->row ['vbetr']; // Verwendung im Betreib, wird im Kopf unter Tätigkeit gedruckt
			$this->vsdb = $this->row ['vsdb'];
			$this->gasflasche = false;
			$this->gasflasche = $stoff->H280 ( $Sid );
		}
		$this->istoffe = '';
		if ($stoff->suchestoffe ( $Sid )) {
			while ( $rstoffe = $stoff->ssres->fetch_assoc () ) {
				$this->istoffe = $this->istoffe . $rstoffe ['name'] . ', ';
			}
			$this->istoffe = substr ( $this->istoffe, 0, strlen ( $this->istoffe ) - 2 );
		}
		
		$this->AliasNbPages ();
		$this->AddPage ();
		$this->SetAutoPageBreak ( false, 1 );
		$this->SetFillColor ( $this->hgfarbe1, $this->hgfarbe2, $this->hgfarbe3 );
		$this->SetFont ( 'Arial', '', 10 );
		
		// Gefahrstoffbeizchnung
		$this->SetFont ( '', 'B', 9 );
		$this->SetTextColor ( 255, 255, 255 );
		$this->Zeile1 ( strtoupper ( $this->uezeile3 ), 6, 1, 'C', 'B' ); // Gefahrstoffbezeichnung
		$this->SetTextColor ( 0, 0, 0 );
		$this->Zeile1 ( $this->stoffname, 6, 0, 'C', 'B' ); // Gefahrstoffbezeichnung aus der DB
		                                                    // hole den Lieferanten
		$lname = '';
		$ladr = '';
		$lland = '';
		$ltel = '';
		$lstr = '';
		
		if ($this->liefnr > 0) {
			if ($stoff->holelieferant ( $this->liefnr )) {
				$liefrow = $stoff->lfres->fetch_assoc ();
				$lname = $liefrow ['name'];
				$lland = $liefrow ['land'];
				$lstr = $liefrow ['strasse'];
				$ltel = $liefrow ['tel'];
				$ladr = $liefrow ['plz'] . '-' . $liefrow ['ort'];
			}
			;
		}
		$zhoehe = $this->Zeilenhoehe;
		$Abstand = $this->Abstand; // Textabstand vom linken Rand;
		$spalte1 = 30;
		$spalte2 = $this->maxbreite - $spalte1 - $this->strichbreite - 3;
		$this->normalerText ( 'Hersteller / Lieferant:', $this->LeftMargin + $Abstand, $spalte1, $zhoehe, 'B', 0 );
		$startwert = $spalte1 + $this->LeftMargin + $Abstand;
		$this->normalerText ( $lname, $startwert, $spalte2, $zhoehe, '', 1 );
		$this->normalerText ( $lstr, $startwert, $spalte2, $zhoehe, '', 1 );
		$this->normalerText ( $ladr, $startwert, $spalte2, $zhoehe, '', 1 );
		$this->normalerText ( 'Tel: ' . $ltel, $startwert, $spalte2, $zhoehe, '', 1 );
		if ($lland != 'Deutschland') {
			// this->Zeile2 ( '', $lland, $zhoehe );
			$this->normalerText ( $lland, $startwert, $spalte2, $zhoehe, '', 1 );
		}
		
		$this->normalerText ( 'Notrufnummer:', $this->LeftMargin + $Abstand, $spalte1, $zhoehe, 'B', 0 );
		$this->normalerText ( $this->notruf, $startwert, $spalte2, $zhoehe, '', 1 );
		$y1 = $this->Gety ();
		
		$this->normalerText ( 'Inhaltsstoffe:', $this->LeftMargin + $Abstand, $spalte1, $zhoehe, 'B', 1 );
		$this->SetXY ( $startwert, $y1 );
		$text = iconv ( 'UTF-8', 'windows-1252', $this->istoffe );
		$this->SetFont ( '', '', '8' );
		$this->multicell ( $this->maxbreite - $spalte1 - $this->strichbreite * 2, 4, $text, '', 'L' );
		$this->ln ( 0 );
		$y2 = $this->Gety ();
		
		// ############### ############################ Gefahren für Mensch und Umwelt
		$this->SetTextColor ( 255, 255, 255 );
		$this->Zeile1 ( strtoupper ( $this->uezeile4 ), 6, 1, 'C', 'B' ); // // Gefahren für Mensch und Umwelt
		$this->SetTextColor ( 0, 0, 0 );
		// x = $this->GETX();
		$y = $this->GetY () + 5;
		$y1 = $y;
		$grafikbreite = 30;
		$textlaenge = $this->maxbreite - $this->strichbreite * 2 - $grafikbreite * 2 - 6;
		$startwert = $this->LeftMargin + $Abstand + $this->linkerStrich;
		// ##############
		// die H-Sätze ausgeben
		$zhoehe = $this->Zeilenhoehetext;
		$this->SetFont ( '', '', 8 );
		// H-Sätze drucken
		if ($stoff->holehsaetze ( $Sid )) {
			while ( $rstoffe = $stoff->hssuche->fetch_assoc () ) {
				$y1 = $this->multizeile ( $startwert, $y1, $rstoffe ['bezeichnung'], $textlaenge, $zhoehe, 'L' );
			}
		}
		// EuH-Sätze drucken
		if ($stoff->holeeuhsaetze ( $Sid )) {
			while ( $rstoffe = $stoff->hssuche->fetch_assoc () ) {
				$y1 = $this->multizeile ( $startwert, $y1, $rstoffe ['bezeichnung'], $textlaenge, $zhoehe, 'L' );
			}
		}
		if ($this->gefahrstoff == 0) {
			// es handelt sich nicht um einen Gefahrstoff, deshalb diesen Standardtext andrucken
			$y1 = $this->multizeile ( $startwert, $y1, 'Die beim Umgang mit Chemikalien üblichen Sicherheitsvorkehrungen sind zu treffen.', $textlaenge, $zhoehe, 'L' );
		}
		if ($this->bemmensch != '') {
			// Bemerkungstext drucken wenn er vorhanden ist
			$y1 = $this->multizeile ( $startwert, $y1, $this->bemmensch, $textlaenge, $zhoehe, 'L' );
		}
		// y1 = $this->GetY ();
		$textzaehler = 0;
		
		// ##########################################################// Gefahrensymbole ausgeben wenn vorhanden
		if ($stoff->holeghs ( $Sid )) {
			$i = 1;
			$yStartwert = $y - 4;
			while ( $rghs = $stoff->ghssuche->fetch_assoc () ) {
				$reihe = ceil ( $i / 2 ) - 1; // das i-te Bild ist in Reihe (Ganzzahl (i/2)
				if ($i % 2 != 0) { // ist i gerade ist das Bild rechts, ist i ungerade ist das Bild vorn
				                   // ungerade
					$posx = $this->Grafikstartlinks;
				} else {
					// gerade
					$posx = $this->rechterStrich + $this->LeftMargin - 2;
				}
				$posy = $yStartwert + ($reihe * ($Bildhoehe + $Bildabstand));
				
				if ($rghs ['prtdatei'] == '') {
					// nur den Text ausgeben
					$this->SetFont ( '', 'B', 10 );
					$this->SetXY ( $this->LeftMargin + 80 + ($textzaehler * 35), $y - 4 );
					$this->Cell ( 30, 5, iconv ( 'UTF-8', 'windows-1252', $rghs ['bez'] ), 0, 0, 'C', 0 );
					$textzaehler = $textzaehler + 1;
					$this->SetFont ( '', '', 10 );
				} else {
					// Grafikdatei ausgeben
					$this->Image ( $rghs ['prtdatei'], $posx, $posy, $Bildhoehe, 0, 'jpg' );
					$y2 = $posy + $Bildhoehe + $Bildabstand;
				}
				$i ++;
			}
		}
		$y2 = max ( $y1, $y2, $y + $Bildhoehe );
		$this->ln ( 0 );
		$this->SetLineWidth ( 0 );
		$this->SetDrawColor ( 0, 0, 0 );
		$this->SetXY ( $startwert, $y2 );
		$this->line ( $startwert, $y - 5, $startwert, $y2 );
		$this->line ( $this->rechterStrich + $this->LeftMargin - 4, $y - 5, $this->rechterStrich + $this->LeftMargin - 4, $y2 );
		
		// ############################################################## Schutzmaßnahmen und Verhaltensregeln ######################
		$this->SetTextColor ( 255, 255, 255 );
		$this->ln ( 0 );
		$this->Zeile1 ( strtoupper ( $this->uezeile5 ), 6, 1, 'C', 'B' );
		$this->SetTextColor ( 0, 0, 0 );
		$y = $this->GetY () + 1;
		$y1 = $y;
		$rau = false;
		$hand = false;
		$augen = false;
		$flamme = false;
		
		// die P-Sätze ausgeben (ohne die für die erste Hilfe P300 - P353
		if ($stoff->holepsaetze ( $Sid )) {
			while ( $rstoffe = $stoff->hssuche->fetch_assoc () ) {
				$y1 = $this->multizeile ( $startwert, $y1, $rstoffe ['bezeichnung'], $textlaenge, $zhoehe, 'L' );
			}
		}
		
		if ($this->bemschutz != '') {
			// Bemerkungstext drucken wenn er vorhanden ist
			$y1 = $this->multizeile ( $startwert, $y1, $this->bemschutz, $textlaenge, $zhoehe, 'L' );
		}
		If ($this->gasflasche == TRUE) {
			$this->normalerText ( 'Gasflaschen immer gegen Umfallen sichern.', $startwert, $textlaenge, $zhoehe, '', 1 );
		}
		
		if ($stoff->holepsaetzeAtem ( $Sid )) {
			// Es gibt P-Sätze für Atemschutz
			$this->normalerText ( 'Atemschutz', $startwert, $spalte1, $zhoehe, 'B', 1 );
			$this->normalerText ( 'Atemschutz tragen', $spalte1, $spalte2, $zhoehe, '', 1 );
		}
		// ########### jetzt noch die Schutzausrüstung aus der tabelle stoffdatenschutz andrucken ###################
		$sql = "SELECT count(*) as 'Anzahl'
		from stoffdatenschutz as s
		where s.stoffid = '$Sid'";
		if ($r1 = $stoff->db->senden ( $sql )) {
			// Anzahl der Schutzausürstung ermitteln
			$row = $r1->fetch_assoc ();
			$SchutzAnzahl = $row ['Anzahl'];
		}
		$sql = "SELECT t.id, t.bezeichnung
		from stoffdatenschutz as s
		left join tab_gef_schutz as t on t.id = s.schutz
		where s.stoffid = '$Sid'
		order by t.sorter";
		$zhoehe = $this->Zeilenhoehetext;
		
		if ($r1 = $stoff->db->senden ( $sql )) {
			$this->Ln ( 2 );
			if ($SchutzAnzahl > 0) {
				$this->normalerText ( 'Schutzausrüstung', $startwert, $spalte2, $zhoehe, 'B', 1 );
			}
			$this->normalerText ( 'Berührung mit den Augen und der Haut vermeiden. ', $startwert, $spalte2, $zhoehe, '', 1 );
			$y2 = $this->Gety ();
			$texthand = '';
			$this->SetXY ( $startwert, $y2 );
			$handtext = 'Handschuhe aus / gegen: ';
			$texthand = '';
			$komma = ' ';
			while ( $rowb = $r1->fetch_assoc () ) {
				$this->SetXY ( $startwert, $y2 );
				$text = $rowb['bezeichnung'];   #iconv ( 'UTF-8', 'windows-1252', $rowb ['bezeichnung'] );
				$texthand = $texthand . $komma . $text;
				$komma = ', ';
			}
			if ($texthand != '') {
				$texthand = $handtext . trim ( $texthand ) . ' tragen.';
				$hand = true;
			}
			// this->multicell ( $textlaenge, 4, $texthand, '', 'L' );
			$y2 = $this->multizeile ( $startwert, $y2, $texthand, $textlaenge, $zhoehe, 'L' );
			if ($SchutzAnzahl > 0 and $this->gefahrstoff != 0) {
				$y2 = $this->multizeile ( $startwert, $y2, 'Vor den Pausen und nach dem Arbeitsende Hände waschen. Hautpflege nicht vergessen.', $textlaenge, $zhoehe, 'L' );
			}
			$y2 = $this->Gety ();
		}
		
		$flamme = $stoff->hsaetzeentzuendbar ( $Sid );
		$rau = $flamme;
		$Bildzaehler = 0;
		$Bildlinks = 1;
		$Bildrechts = 1;
		if ($hand == TRUE) {
			$this->Image ( 'pikto/M009_Handschutz_benutzen.jpg', $this->Grafikstartlinks, $y + ($Bildabstand * $Bildlinks), $Bildhoehe, 0, 'jpg' );
			$Bildzaehler ++;
			$Bildlinks ++;
		}
		if ($rau == TRUE) {
			$this->Image ( 'pikto/P002 Rauchen verboten.jpg', 1 + $grafikstart, $y + ($Bildabstand * $Bildrechts), $Bildhoehe, 0, 'jpg' );
			$Bildzaehler ++;
			$Bildrechts ++;
		}
		$this->Image ( 'pikto/M004 Augenschutz benutzen.jpg', $this->Grafikstartlinks, $y + ($Bildlinks - 1) * $Bildhoehe + ($Bildlinks * $Bildabstand), $Bildhoehe, 0, 'jpg' );
		$Bildlinks ++;
		$Bildzaehler ++;
		$grafikstart = $this->rechterStrich + $this->LeftMargin - 2;
		
		if ($flamme == TRUE) {
			$this->Image ( 'pikto/P003 Keine offene Flamme.jpg', $grafikstart, $y + ($Bildrechts - 1) * $Bildhoehe + $Bildrechts * $Bildabstand, $Bildhoehe, 0, 'jpg' );
			$Bildrechts ++;
		}
		if ($this->gasflasche == TRUE) {
			$this->Image ( 'pikto/gasflasche.jpg', $this->Grafikstartlinks, $y + ($Bildlinks - 1) * $Bildhoehe + ($Bildlinks * $Bildabstand), $Bildhoehe, 0, 'jpg' );
			$Bildlinks ++;
			$Bildzaehler ++;
		}
		
		$i = $Bildzaehler;
		// Jetzt auch noch die zusätzlichen Gebotskennzeichen ausgeben wenn welche gespeichert wurden
		if ($stoff->holegebote ( $Sid )) {
			$yStartwert = $y;
			while ( $rghs = $stoff->gebotssuche->fetch_assoc () ) {
				$reihe = ceil ( $i / 2 ); // das i-te Bild ist in Reihe (Ganzzahl (i/2)
				if ($i % 2 != 0) { // ist i gerade ist das Bild rechts, ist i ungerade ist das Bild vorn
				                   // ungerade
					$posx = $this->Grafikstartlinks;
					$Bildlinks ++;
				} else {
					// gerade
					$posx = $this->rechterStrich + $this->LeftMargin - 2;
				}
				$posy = $yStartwert + ($reihe * $Bildhoehe) + (($reihe + 1) * $Bildabstand);
				
				// Grafikdatei ausgeben
				$this->Image ( $rghs ['prtdatei'], $posx, $posy, $Bildhoehe, 0, 'jpg' );
				$i ++;
			}
		}
		$this->ln(3);
		$y1 = max ( $y1, $y + (($Bildlinks-1) * $Bildhoehe)  + (($Bildlinks + 1) * $Bildabstand), $y2 );
		$this->ln ( 0 );
		$this->line ( $startwert, $y - 1, $startwert, $y1 );
		$this->line ( $this->rechterStrich + $this->LeftMargin - 4, $y - 1, $this->rechterStrich + $this->LeftMargin - 4, $y1 );
		$this->SETY($y1);
		// ########################################## Verhalten im Gefahrenfall ###################################################
		$this->SetTextColor ( 255, 255, 255 );
		$this->Zeile1 ( strtoupper ( $this->uezeile6 ), 6, 1, 'C', 'B' );
		$this->SetTextColor ( 0, 0, 0 );
		$y1 = $this->GetY ();
		$y2 = $y1;
		$Psaetze = 0;
		$textlaenge = $this->maxbreite - $grafikbreite;
		if ($stoff->holepsaetzeBrand ( $Sid )) {
			while ( $rstoffe = $stoff->hssuche->fetch_assoc () ) {
				$this->SetXY ( $startwert, $y2 );
				$text = iconv ( 'UTF-8', 'windows-1252', $rstoffe ['bezeichnung'] );
				$this->multicell ( $textlaenge, 4, $text, '', 'L' );
				$y2 = $this->Gety ();
				$Psaetze ++;
			}
		}
		// ########### jetzt noch die Löschmittel aus der tabelle stoffdatenbrand andrucken ###################
		$sql = "SELECT t.id, t.bezeichnung, t.sorter
		         from stoffdatenbrand as s
					left join tab_gef_brand as t on t.id = s.brand
					where s.stoffid = '$Sid'
		         order by t.sorter";
		if ($r1 = $stoff->db->senden ( $sql )) {
			$this->SetXY ( $startwert, $y2 );
			if ($Psaetze > 0) {
				$this->Ln ( 1 );
			} else {
			}
			$this->normalerText ( 'Brandbekämpfung: ', $startwert, $spalte2, $zhoehe, 'B', 1 );
			$y2 = $this->Gety ();
			$loeschmittel = 0;
			while ( $rowb = $r1->fetch_assoc () ) {
				$this->SetXY ( $startwert, $y2 );
				$text1 = '';
				$text2 = '';
				if (($rowb ['sorter'] < 8) and ($loeschmittel == 0)) {
					// der Text geeignete Löschmittel sind: muss gedruckte werden, aber nur beim ersten Mal
					$this->normalerText ( 'Geeignete Löschmittel sind: ', $startwert, $spalte2, $zhoehe, 'B', 1 );
					$y2 = $this->Gety ();
					$this->SetXY ( $startwert, $y2 );
					$loeschmittel = 1;
				}
				if ($rowb ['id'] == 9) {
					$text1 = 'Bei Aerosolbildung, Dampf oder Staubbildung ';
					$text2 = ' tragen.';
					$text1 = 'Im Brandfall entstehen giftige Gase, ';
					$text2 = ' verwenden.';
				}
				$this->SetFont ( '', '', '' );
				$text = iconv ( 'UTF-8', 'windows-1252', $text1 . $rowb ['bezeichnung'] . $text2 );
				// this->multicell ( $textlaenge, 4, $text, '', 'L' );
				$this->normalerText ( $rowb ['bezeichnung'], $startwert, $textlaenge, $zhoehe, '', 1 );
				$y2 = $this->Gety ();
			}
			$this->Ln ( 1 );
		}
		if ($this->bemgefahr != '') {
			// Bemerkungstext drucken wenn er vorhanden ist
			$this->SetXY ( $startwert, $y2 );
			$text = iconv ( 'UTF-8', 'windows-1252', $this->bemgefahr );
			$this->multicell ( $textlaenge, $zhoehe, $text, '', 'L' );
			$y2 = $this->GetY ();
		}
		// zusätzlicher TEXT für die Flüssigkeiten
		$text1 = "Bei unbeabsichtigter Freisetzung: ";
		$text2 = "Nicht in die Kanalisation/Oberflächenwasser/Grundwasser gelangen lassen. Ausgelaufene Flüssigkeit mit inertem Bindemittel (geringe Mengen mit Papiertuch / Vlies) aufnehmen, ausgetretene Feststoffe staubfrei mechanisch aufnehmen. Gebrauchtes Bindemittel der Entsorgung zuführen und nicht im Hausmüll entsorgen!";
		$zhoehe = $this->Zeilenhoehetext;
		$this->normalerText ( $text1, $startwert, $spalte2, $zhoehe, 'B', 1 );
		$this->SetFont ( '', '', '' );
		$y2 = $this->GetY ();
		
		$this->SetXY ( $startwert, $y2 );
		$text = iconv ( 'UTF-8', 'windows-1252', $text2 );
		$this->multicell ( $textlaenge, $zhoehe, $text, '', 'L' );
		$this->ln ( 1 );
		
		$y2 = $this->Gety ();
		$this->Image ( 'pikto/F001 Feuerloescher.jpg', $this->Grafikstartlinks, $y1 + 3, $Bildhoehe, 0, 'jpg' );
		
		$y2 = max ( $y1, $y2, $y1 + 20 );
		$this->line ( $startwert, $y1, $startwert, $y2 );
		
		// ############################################ ERSTE HILFE ################################
		$this->SetTextColor ( 255, 255, 255 );
		$this->Zeile1 ( strtoupper ( $this->uezeile7 ), 6, 1, 'C', 'B' ); // Erste Hilfe
		$y1 = $this->GetY ();
		$y2 = $y1;
		$this->Image ( 'pikto/E003 Erste Hilfe.jpg', $this->Grafikstartlinks, $y1 + 3, $Bildhoehe, 0, 'jpg' );
		
		$this->SetTextColor ( 0, 0, 0 );
		
		$zhoehe = $this->Zeilenhoehetext;
		$this->SetFont ( '', '', 8 );
		$feld = '';
		switch ($this->erstehilfelevel) {
			case 1 :
				$feld = $this->ErsteHilfeLevel1;
				break;
			case 2 :
				$feld = $this->ErsteHilfeLevel2;
				break;
			case 3 :
				$feld = $this->ErsteHilfeLevel3;
				break;
		}
		
		$textlaenge = $this->maxbreite - $grafikbreite - 30;
		for($i = 0; $i < sizeof ( $feld ); $i ++) {
			$this->normalerText ( $this->ErsteHilfe [$i], $startwert, $spalte1, $zhoehe, 'B', 0 );
			$this->SetFont ( '', '', '' );
			$this->SetX ( $startwert + $spalte1 );
			$text = iconv ( 'UTF-8', 'windows-1252', $feld [$i] );
			$this->multicell ( $textlaenge, $zhoehe, $text, '', 'L' );
			$y2 = $this->Gety ();
		}
		
		if ($this->bemerstehilfe != '') {
			$textlaenge = $textlaenge + 37;
			// Bemerkungstext drucken wenn er vorhanden ist
			$this->SetXY ( $startwert, $y2 );
			$text = iconv ( 'UTF-8', 'windows-1252', $this->bemerstehilfe );
			$this->multicell ( $textlaenge, $zhoehe, $text, '', 'L' );
			$y2 = $this->GetY ();
		}
		$this->ln ( 1 );
		$y3 = $this->GETY();		
		$y2 = max ( $y1, $y2, $y1 + 20, $y3 );

		$this->line ( $startwert, $y1, $startwert, $y2 );
		
		if ($this->Seitenumbruch ( 14, $this->Anfangx, $this->Anfangy, $rechts )) {
		}
		
		// #################################### SACHGERECHTE ENTSORGUNG ################################
		
		$this->SetTextColor ( 255, 255, 255 );
		$this->Zeile1 ( strtoupper ( $this->uezeile8 ), 6, 1, 'C', 'B' ); // Sachgerechte Entsorgung
		$this->ln ( 1 );
		$this->SetTextColor ( 0, 0, 0 );
		$zhoehe = $this->Zeilenhoehetext;
		if ($this->gasflasche == TRUE) {
			$this->normalerText ( 'Die Gasflaschen werden an den Händler zurückgeliefert.', $startwert, $textlaenge, $zhoehe, 'B', 1, '' );
		} else {
			$this->normalerText ( 'Darf nicht im Hausmüll entsorgt werden. Abfälle sammeln und Entsorgung zuführen.', $startwert, $textlaenge, $zhoehe, 'B', 1, '' );
		}
		
		if ($this->Seitenumbruch ( 1000, $this->Anfangx, $this->Anfangy, $rechts )) {
			// Seitenende erzwingen durch die 1000, aber keine neue Seite mehr einfügen
		}
		
		// text = 'Datum: ' . date ( "d.m.Y H:i" );
		$ordner = KTlogBAGEF;
		$zeit = date ( 'Ymd-his' );
		$DatName = $zeit . "-" . $this->stoffname;
		// fülle LOG-Tabelle
		$DateiName = $DatName;
		$sql = "Insert into log_bagef (datei, stoffid, benutzer) values ('$DateiName.pdf' , $Sid, '$this->benutzer')";
		// cho $sql;
		$stoff->sqlausf ( $sql );
		$this->Output ( $DatName, 'I' ); // Ausgabe auf dem Rechner / Brwoser des Benutzers
		$this->Output ( $ordner . $DateiName, 'F' ); // Ablage auf dem Server
	}
}
?>