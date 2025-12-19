<?php
require_once ('meine_daten.php');
require_once ('dbzugriff.php');
require_once ('../tools/fpdf/fpdf.php');
require_once ('cl_anlagen.php');
require_once ('cl_abteilungen.php');
require_once ('datum.php');
class cl_prbaawsv extends FPDF {
	function __construct() {
		parent::FPDF ( 'P', 'mm', 'A4' ); // # Konstruktor der Basisklasse aufrufen !!!!
		$this->DatExt = ".pdf";
		$this->Seite = 1;
		$this->db = new dbzugriff ();
		$this->dbvb = $this->db->connect ();
		// Variablennamen definieren
		// etlocale ( LC_ALL, 'de_DE' );
		$this->titel = 'Betriebsanweisung - AwSV';
		$this->uezeile1 = strtoupper ( 'Betriebsanweisung' );
		$this->uezeile3 = 'nach §44 Verordnung über Anlagen zum Umgang mit';
		$this->uezeile32 = 'wassergefährdenden Stoffen';
		$this->uezeile4 = 'Anlage';
		$this->Logo = 'img/191106_vRproduction_RGB.jpg';
		
		// this->uezeile2 = 'Betriebsanweisung und Kennzeichnung';
		// this->uezeile5 = 'Anlagenzuordnung:';
		// this->uezeile6 = 'Standort:';
		// this->uezeile7 = 'Gef.-Stufe:';
		// this->uezeile8 = 'zul. Betriebsdruck:';
		// this->uezeile9 = 'Tank-Nr.:';
		// this->uezeile10 = 'Kostenstelle:';
		// this->uezeile11 = 'Verantwortl. Abteilung:';
		// this->uezeile12 = 'Betriebsleiter';
		// this->uezeile13 = 'Instandhalter';
		// this->uezeile14 = 'Fachbetriebspflicht (§45 AwSV)';
		// this->uezeile15 = 'JA';
		// this->uezeile16 = 'Name:';
		// this->uezeile17 = 'Abteilung:';
		// this->uezeile18 = 'Sachverständigen-Prüfpflicht (§46 Abs. 2 AwSV)';
		// this->uezeile19 = 'JA';
		// this->uezeile20 = 'Tel-Nr. intern:';
		// this->uezeile21 = 'Mobiltelefon:';
		
		// this->uezeile100 = 'Eingesetzte wassergefährdende Stoffe';
		// this->uezeile200 = 'Überwachungs-, Wartungs- und Instandhaltungsmaßnahmen';
		// this->uezeile300 = 'Im Schadens- / Havarie-Fall';
		
		$this->azuord = array (
				'L' => 'AwsV-Lager',
				'V' => 'AwsV-Anlage',
				'A' => 'AwsV-Abfüllplatz' 
		);
		
		$this->hgfarbe1 = 4; // grün
		$this->hgfarbe2 = 180;
		$this->hgfarbe3 = 95;
		
		$this->maxbreite = 200;
		$this->zhoehe = 5; // Standardzeilenhoehe
		$this->ZeilenhoeheKopf = 8; // Zeilenhöhe Header
		$this->ZeilenhoeheText = 4;
		$this->ZeilenhoeheUS = 5; // Zeilenhöhe für die Überschriften
		$this->LinkerRand = 5; // Abstand vom Seitenrand genügend für den farbigen Strich
		$this->LinkerTextRand = 10; // Textrand vom Seitenrand
		$this->Strichbreite = 2; // Breite der linken und rechten Striche
		
		$this->LeftMargin = 10;
		$this->TopMargin = 5;
		$this->BlockAbstand = 2;
		$this->SetLeftMargin ( $this->LeftMargin );
		$this->SetTopMargin ( $this->TopMargin );
		$this->SetTitle ( $this->titel );
		$this->SetAuthor ( 'Duktus GmbH' );
		$this->SetCreator ( 'Duktus GmbH' );
	}
	function Textgestaltung ($text, $laenge, $zeilenumbruch, $abstandszeichen) {
		$finde = " ";  // Suche ein Leerzeichen ab der Stelle $laenge - 10
		$i = 2;
		$pos = 1;
		while (($pos > 0 ) and ($pos !== false))  {
		  $pos = strpos($text, $finde, $laenge - 10);
		  $text = substr($text,0,$pos) . $zeilenumbruch . $abstandszeichen . substr($text,$pos);
		  $laenge = $laenge * $i;
		  if ($laenge > strlen($text)) {
		  	$pos = false;
		  }
		  $i++;
		}
		return ($text);
	}
	function Zeile1($text, $zhoehe, $fuellen, $Ausrichtung = 'C') {
		// this->SETX ($this->LinkerTextRand);
		$this->Cell ( $this->maxbreite - $this->Strichbreite, $zhoehe, (iconv ( 'UTF-8', 'windows-1252', $text )), 0, 1, $Ausrichtung, $fuellen );
	}
	function Zeile2($text1, $text2, $zhoehe, $fuellen) {
		// this->SETX ($this->LinkerTextRand);
		$this->Cell ( 50, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text1 ), 0, 0, 'L', $fuellen );
		$this->Cell ( $this->maxbreite - $this->Strichbreite - 50, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text2 ), 0, 1, 'L', $fuellen );
	}
	function Zeile3($text1, $text2, $text3, $zhoehe, $fuellen, $Ausrichtung, $rahmen = 1) {
		// this->SETX ($this->LinkerTextRand);
		$this->Cell ( 90, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text1 ), $rahmen, 0, $Ausrichtung, $fuellen );
		$this->Cell ( 30, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text2 ), $rahmen, 0, $Ausrichtung, $fuellen );
		$this->Cell ( $this->maxbreite - 2 * $this->Strichbreite - 125, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text3 ), $rahmen, 1, $Ausrichtung, $fuellen );
	}
	function Zeile5($text1, $text2, $text3, $text4, $text5, $text6, $zhoehe, $fuellen, $Ausrichtung) {
		// this->SETX ($this->LinkerTextRand);
		$this->Cell ( 102, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text1 ), 1, 0, 'L', $fuellen );
		$this->Cell ( 20, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text2 ), 1, 0, 'C', $fuellen );
      // Der Inhalt der Spalte WGK soll größer gedruckt werden
		if ($text3 != 'WGK') {
			$this->SetFont ( '', '', 12 );
		}
		$this->Cell ( 10, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text3 ), 1, 0, 'C', $fuellen );
		if ($text3 != 'WGK') {
			$this->SetFont ( '', '', 8 );
		}
		#### Ende dieser Sonderfunktion
		$this->Cell ( 20, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text4 ), 1, 0, $Ausrichtung, $fuellen );
		$this->Cell ( 15, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text5 ), 1, 0, $Ausrichtung, $fuellen );
		$this->Cell ( 20, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text6 ), 1, 0, $Ausrichtung, $fuellen );
		$this->Cell ( $this->maxbreite - 2 * $this->Strichbreite - 150, $zhoehe, iconv ( 'UTF-8', 'windows-1252', '' ), 0, 1, $Ausrichtung, $fuellen );
	}
	function ZeileUebers($text, $zhoehe, $fuellen, $Ausrichtung = 'C', $format = '', $f1 = 255, $f2 = 255, $f3 = 255) {
		$this->SetFont ( 'Arial', $format, 10 );
		$this->SetTextColor ( $f1, $f2, $f3 );
		$this->SETX ( $this->LinkerRand );
		$this->Cell ( $this->maxbreite, $zhoehe, (iconv ( 'UTF-8', 'windows-1252', $text )), 0, 1, $Ausrichtung, $fuellen );
		$this->SetFont ( '', '', 8 );
		$this->SetTextColor ( 0, 0, 0 );
	}
	function ZeileUS($text1, $text2, $zhoehe, $fuellen) {
		// this->Cell ( 5, $zhoehe, '', 0, 0, 'C', 0 ); // vorderer Strich
		$this->Cell ( ($this->maxbreite - 10) / 2, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text1 ), 0, 0, 'L', $fuellen );
		$this->Cell ( ($this->maxbreite - 10) / 2, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text2 ), 0, 0, 'L', $fuellen );
		$this->Cell ( 5, $zhoehe, '', 0, 1, 'C', 0 ); // hinterer Strich
	}
	function Zeilenfp1($text1, $text2, $zhoehe, $fuellen, $Ausrichtung, $rahmen) {
		$this->Cell ( 30, $zhoehe, '', 0, 0, $Ausrichtung, $fuellen );
		$this->Cell ( 65, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text1 ), $rahmen, 0, $Ausrichtung, $fuellen );
		$this->Cell ( 65, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text2 ), $rahmen, 0, $Ausrichtung, $fuellen );
		$this->Cell ( $this->maxbreite - 2 * $this->Strichbreite - 160, $zhoehe, iconv ( 'UTF-8', 'windows-1252', '' ), 0, 1, $Ausrichtung, $fuellen );
	}
	function Zeilenfp2($text1, $zhoehe, $fuellen, $Ausrichtung, $rahmen) {
		$this->Cell ( 30, $zhoehe, '', 0, 0, $Ausrichtung, $fuellen );
		$this->Cell ( 130, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text1 ), $rahmen, 0, $Ausrichtung, $fuellen );
		$this->Cell ( $this->maxbreite - 2 * $this->Strichbreite - 160, $zhoehe, iconv ( 'UTF-8', 'windows-1252', '' ), 0, 1, $Ausrichtung, $fuellen );
	}
	function Zeilensm1($text1, $zhoehe, $fuellen, $Ausrichtung, $rahmen) {
		$this->Cell ( $this->maxbreite - 2 * $this->Strichbreite - 8, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text1 ), $rahmen, 1, $Ausrichtung, $fuellen );
	}
	function Zeilensm2($text1, $text2, $zhoehe, $fuellen, $Ausrichtung, $rahmen = '') {
		$sp1 = 50;
		$this->Cell ( $sp1, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text1 ), $rahmen, 0, $Ausrichtung, $fuellen );
		$this->Cell ( $this->maxbreite - 2 * $this->Strichbreite - 8 - $sp1, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text2 ), $rahmen, 1, $Ausrichtung, $fuellen );
	}
	function Zeilensm3($text1, $text2, $text3, $zhoehe, $fuellen, $Ausrichtung) {
		$sp1 = 50;
		$sp2 = 5;
		$this->Cell ( $sp1, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text1 ), '', 0, $Ausrichtung, $fuellen );
		$this->Cell ( $sp2, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text2 ), '', 0, $Ausrichtung, $fuellen );
		$y = $this->GetY ();
		$x = $this->GetX ();
		$this->Cell ( $this->maxbreite - 2 * $this->Strichbreite - 8 - $sp1 - $sp2, $zhoehe, '', '', 0, $Ausrichtung, $fuellen );
		$this->SETXY ( $x, $y );
		$this->multicell ( $this->maxbreite - 2 * $this->Strichbreite - 8 - $sp1 - $sp2, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $text3 ), '', $Ausrichtung );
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
		$this->SetFillColor ( $this->hgfarbe1, $this->hgfarbe2, $this->hgfarbe3 );
		$this->SetTextColor ( 0, 0, 0 );
		$this->ZeileUebers ( '', $this->ZeilenhoeheUS, 1 ); // leere grüne obere Zeile
		$this->Anfangx = $this->GETX ();
		$this->Anfangy = $this->GETY () - 1;
		$this->Image ( $this->Logo, $this->Anfangx + 1, $this->Anfangy + 3, 30, 0, 'jpg' );
		$this->SetFont ( 'Arial', 'B', 14 );
		$this->Zeile1 ( $this->uezeile1, 7, 0 ); // Betriebsanweisung
		$this->SetFont ( '', '', 10 );
		$this->Zeile1 ( $this->uezeile3, $this->zhoehe, 0 ); // nach § 44
		$this->Zeile1 ( $this->uezeile32, $this->zhoehe, 0 ); // wassergefährdende Stoffe
		$this->Ln ( 7 );
		
		$this->ZeileUebers ( $this->uezeile4, $this->ZeilenhoeheUS, 1 ); // Anlage
		$this->SetFont ( '', '', 10 );
		$this->Zeile2 ( 'Bezeichnung:', $this->Aname, $this->zhoehe, 0 ); // Bezeichnung
		$this->Zeile2 ( 'Standort:', 'Gebäude: ' . $this->AGeb, $this->zhoehe, 0 ); // Standort
		$this->Zeile2 ( 'Anlagenbeschreibung:', $this->Atyp, $this->zhoehe, 0 ); // Anlagenbeschreibung
		$this->Zeile2 ( 'Anlagen-Nr:', $this->Anr, $this->zhoehe, 0 ); // Anlagen-Nr
		$this->Zeile2 ( 'Gefährdungs-Stufe:', $this->Gefstufe, $this->zhoehe, 0 ); // Gefahrenstufe
	}
	function Footer() {
		$zhoehe = $this->zhoehe;
		// Position 1,5 cm von unten
		$this->SetY ( - 16 );
	}
	function Seitenumbruch($h, $AnfangX, $AnfangY, $Rechts) {
		if ($this->GetY () + $h > $this->PageBreakTrigger) {
			$Korrektur = 0.1;
			$this->ln ( 2 );
			$this->ZeileUebers ( '', $this->ZeilenhoeheUS, 1 ); // Abschlusszeile
			$EndeX = $this->GETX ();
			$EndeY = $this->GETY () - 1;
			$this->SetDrawColor ( $this->hgfarbe1, $this->hgfarbe2, $this->hgfarbe3 );
			$this->SetLineWidth ( 2 );
			$this->line ( $AnfangX - $Korrektur, $AnfangY, $AnfangX - $Korrektur, $EndeY );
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
	function pfeil($startx, $starty1, $Kastenbreite, $Kastenhoehe, $Pfeillaenge, $Schenkellaenge) {
		$breite = $Kastenbreite; // Breite des Kastens
		$start = $startx;
		$anfang = $start;
		$ende = $start + $breite;
		$starty = $starty1;
		$laenge = $anfang + ($breite / 2);
		$hoehe = $Kastenhoehe; // 5 Kastenhoehe
		$Pfeilhoehe = $Pfeillaenge; // 4; // vom Kasten bis zur Spitze
		$Schenkel = $Schenkellaenge; // 3 vom Kasten nach außen
		                             // Pfeil malen
		$this->line ( $anfang, $starty, $ende, $starty ); // 1. Linie waagerecht durchgezogen
		$this->line ( $anfang, $starty, $anfang, $starty + $hoehe ); // 2. Linie senkrecht links
		$this->line ( $ende, $starty, $ende, $starty + $hoehe ); // 3. Linie senkrecht rechts
		
		$this->line ( $ende, $starty + $hoehe, $ende + $Schenkel, $starty + $hoehe ); // 4. linie waagerecht nach links ziehen weg vom Start
		$this->line ( $anfang - $Schenkel, $starty + $hoehe, $anfang, $starty + $hoehe ); // 5. linie waagerecht nach rechts ziehen weg vom Start
		
		$this->line ( $anfang - $Schenkel, $starty + $hoehe, $laenge, $starty + $hoehe + $Pfeilhoehe ); // 6. linie schräg zur Mitte nach unten
		$this->line ( $ende + $Schenkel, $starty + $hoehe, $laenge, $starty + $hoehe + $Pfeilhoehe ); // 6. linie schräg zur Mitte nach unten
	}
	function drucken($Aid) {
		$anlage = new cl_anlagen ();
		$abteilung = new cl_abteilungen ();
		$rechts = $this->maxbreite - 2;
		$Listenpunkt = "•";
		$Leerzeichen = " ";
		if ($anlage->sucheid ( $Aid )) {
			$this->row = $anlage->ridsuche->fetch_assoc ();
			$this->ANr = $Aid; // Nummer
			$this->Aname = $this->row ['bez']; // Bezeichnung, Name
			$this->AKst = $this->row ['kst']; // Kostenstelle
			$this->AGeb = $this->row ['geb']; // Gebäude
			$this->ABetr = $this->row ['betr']; // Betreiber
			$this->Anr = $this->row ['anlnr']; // Anlagennummer
			$this->AAbt = $this->row ['abt']; // Abteilung
			$this->Afreitext = $this->row['freitext']; // Freitext für die BA
			$this->Atyp = $this->row ['hstnr']; // Typ
			$this->Alpruefung = $this->row ['lpruefung']; // letzte Prüfung
			$this->bemlep = $this->row ['bemlep']; // Bemerkung letzte Prüfung
			$this->Anpruefung = $this->row ['npruefung']; // nächste Prüfung
			$this->bemnep = $this->row ['bemnep']; // Bemerkung nächste Prüfung
			$this->Gefstufe = $this->row ['gefstufe']; // Gefährdungsstufe
			$this->Fbp = $this->row ['fbp']; // Fachbetriebspflicht
			$this->mvolumen = $this->row ['mvolumen']; // maßgebendes Volumen
			$this->basofrei = $this->row ['basofrei']; // BA Freitext für diese Anlage im Bereich sonstige Maßnahmen
			if ($abteilung->findeabt ( $this->row ['blabt'] )) {
				$abtrow = $abteilung->abtres->fetch_assoc ();
				$this->blname = $abtrow ['abtleiter']; // $abtrow ['nachname'] . ', ' . $abtrow ['vorname'];
				$this->bltelint = $abtrow ['festnetz'];
				$this->bltelmobil = $abtrow ['mobil'];
			}
			if ($abteilung->findeabt ( $this->row ['ihabt'] )) {
				$abtrow = $abteilung->abtres->fetch_assoc ();
				$this->ihname = $abtrow ['abtleiter']; // $abtrow ['nachname'] . ', ' . $abtrow ['vorname'];
				$this->ihtelint = $abtrow ['festnetz'];
				$this->ihtelmobil = $abtrow ['mobil'];
			}
		}
		$this->AnfangX = $this->LinkerRand;
		$this->AnfangY = 0 + $this->TopMargin + 1;
		
		$this->AliasNbPages ();
		$this->AddPage ();
		$this->SetFillColor ( $this->hgfarbe1, $this->hgfarbe2, $this->hgfarbe3 );
		
		$zhoehe = $this->ZeilenhoeheText;
		$rahmen = 0;
		$wo = 'L';
		
		// Block 1 - Eingesetzte wassergefährdende Stoffe
		$this->ZeileUebers ( 'Eingesetzte wassergefährdende Stoffe', $this->ZeilenhoeheUS, 1 ); // Anlage
		$this->SetFont ( '', '', 10 );
		$this->ln ( 1 );
		$zhoehe = $this->zhoehe;
		$Rahmen = 'LBRT';
		$this->Zeile5 ( 'Stoffbezeichnung', 'SAP-Mat.Nr', 'WGK', 'Anzahl', 'Inhalt', 'Summe', $zhoehe, 0, 'L', 'B' );
		$this->SetFont ( '', '', 8 );
		$einheitentext = '';
		$tausendersep = '.';
		$dezimalsep = ',';
		$dezimalstellen = 2;
		$volumen = 0;
		if ($anlage->suchestoffe ( $Aid )) {
			$gessumme = 0;
			$volumen = 0;
			while ( $strow = $anlage->rstoffsuche->fetch_assoc () ) {
				$text1 = substr ( $strow ['name'], 0, 70 ); // wassergefährdender Stoff
				$text2 = $strow ['matnr']; // SAP-MAterialNr
				$text3 = $strow ['wgk']; // Wassergefährdungsklasse
				$text4 = number_format ( $strow ['menge'], $dezimalstellen, $dezimalsep, $tausendersep ); // Rauminhalt * 1000
				$einheitentext = sprintf ( "%2s\n", $strow ['gebindeeinheit'] );
				$einheitentext = sprintf ( "%2s\n", 'L' );
				$dichte = 1;
				if ($strow ['gebindeeinheit'] == 'kg') {
					$dichte = $strow ['dichte'];
				}
				$div = divnull ( $strow ['gebindemenge'], $dichte );
				$inhalt = number_format ( $div, $dezimalstellen, $dezimalsep, $tausendersep );
				$summe = $div * $strow ['menge'];
				$text5 = $inhalt . $einheitentext; // Gebindename printf("[%10s]\n", $s)
				$text6 = number_format ( $summe, $dezimalstellen, $dezimalsep, $tausendersep ) . ' ' . $einheitentext; // Anzahl der GEbinde * Menge des Gebindes
				$gessumme += $summe;
				$this->Zeile5 ( $text1, $text2, $text3, $text4, $text5, $text6, $zhoehe, 0, 'R', '' );
			}
			
			$gessumme = number_format ( $gessumme, $dezimalstellen, $dezimalsep, $tausendersep );
			$this->Zeile5 ( 'Gesamtsumme', '', '', '', '', $gessumme . $einheitentext, $zhoehe, 0, 'R', '' );
			$volumen = number_format ( $this->mvolumen, $dezimalstellen, $dezimalsep, $tausendersep );
			$this->Zeile5 ( 'maßgebendes Volumen', '', '', '', '', $volumen . ' m³', $zhoehe, 0, 'R', '' );
		}
		$this->SetFont ( '', '', 8 );
		$text = 'siehe separate Betriebsanweisungen gem. Gef. StoffV § 14';
		$this->Zeile1 ( $text, $zhoehe, 0, '', 'L' );
		
		$this->ZeileUebers ( 'Schutzmassnahmen und Verhaltensregeln', $this->ZeilenhoeheUS, 1 ); // Schutzmaßnahmen und Verhaltensregeln
		// Änderung am 24.02.2025 zusätzliceh Ausgabe eines Freitextes
		if ($this->Afreitext <> '') {
			// Freitext ist gefüllt, daher Ausgabe
			$this->SetFont ( '', 'B', '' );
			$this->Ln (1);
			if (strlen ( $this->Afreitext ) > ($this->maxbreite-50) ) {
				$y = $this->GetY ();
				$x = $this->GetX ();
				$y = $this->multizeile ( $x, $y, $this->Afreitext, $this->maxbreite - 5, $zhoehe, '' );
				$this->SETY ( $y );
			} else {
				$this->Zeile1 ( $this->Afreitext, $zhoehe, 0, 'L' );  // normale Ausgabe weil der Text nicht zu breit ist.
			}
			$this->SetFont ( '', '', '' );
		}
		$this->Ln ( 1 );
		$this->SetFont ( '', '', 8 );
		$zhoehe = $this->ZeilenhoeheText;
		$sql = "Select t.id, t.sorter, t.text, a.textid as 'textok', a.zeitstempel as 'batzeit' from tab_ba_texte as t left join anlagenbatexte as a on anlage = '$Aid' and textid = t.id where t.id < 20 order by sorter";
		if ($anlage->sqlausf ( $sql )) {
			// jetz werden die BA-Texte angezeigt und können ausgewählt werden
			while ( $barow = $anlage->ressql->fetch_assoc () ) {
				if (is_NULL ( $barow ['textok'] )) {
					// es gibt keinen Eintrag für diesen Textbaustein in der Tabelle damit ist er nicht gesperrt und wird gedruckt
					$text = $Listenpunkt . $Leerzeichen .  $barow ['text'];   ## Aufzählungspunkt, offenes Problem: die Ausrichtung in der zweiten Zeile liegt direkt unter dem Punkt nicht versetzt
					$text = str_replace ( '#Anlagenname', $this->Aname, $text );
					if (strlen ( $text ) > $this->maxbreite) {
						$text = $this->Textgestaltung ($text, 150, "\n", "  ");
						$y = $this->GetY ();
						$x = $this->GetX ();
						$y = $this->multizeile ( $x, $y, $text, $this->maxbreite - 10, $zhoehe, '' );
						$this->SETY ( $y );
					} else {
						$this->Zeile1 ( $text, $zhoehe, 0, 'L' ); // Leerzeile
					}
				}
			}
		}
		
		$this->Ln ( 1 ); // Leerzeile
		if ($this->Seitenumbruch ( 60, $this->Anfangx - 4, $this->Anfangy, $rechts )) {
		}
		$zhoehe = $this->ZeilenhoeheUS;
		$this->ZeileUebers ( 'Instandhaltungs-/Ueberwachungsplan', $this->ZeilenhoeheUS, 1 ); // Instandhaltungs-/Überwachungsplan
		$this->ln ( 2 );
		$this->SetFont ( '', 'B', 10 );
		$this->Zeile3 ( 'Was ist zu tun?', 'Wie oft/Wann?', 'Wer muss es tun?', $zhoehe, 0, 'C' );
		$this->Zeile3 ( 'Eigenüberwachung durch regelmäßige Kontrolle', '', '', $zhoehe, 0, 'L' );
		$this->SetFont ( '', '', 8 );
		$zhoehe = $this->zhoehe;
		$this->Zeile3 ( 'Geeignetes Bindemittel für Leckagen vorhalten', 'ständig', 'unterwiesenes Personal', $zhoehe, 0, 'L' );
		$this->Zeile3 ( 'Anlage auf Beschädigungen, austretende Stoffe und ', '', '', $zhoehe, 0, 'L', 'LTR' );
		$this->Zeile3 ( 'unsachgemäße Lagerung kontrollieren', 'Bei jedem Einlagern', 'unterwiesenes Personal', $zhoehe, 0, 'L', 'LBR' );
		$this->Zeile3 ( 'Bei Fehlfunktionen Vorgesetzten und Instandhaltung informieren', 'Bei Bedarf', 'unterwiesenes Personal', $zhoehe, 0, 'L' );
		$this->SetFont ( '', 'B', 10 );
		$this->Ln ( 2 );
		
		$this->Zeile3 ( 'Sachverständigenprüfung', '', 'Bemerkungen', $zhoehe, 0, 'L' );
		$this->SetFont ( '', '', 8 );
		$this->Zeile3 ( '', 'I.d.R. alle 5 Jahre', 'Sachverständiger nach AwSV', $zhoehe, 0, 'L' );
		$this->Zeile3 ( 'Letzte Prüfung', $this->Alpruefung, $this->bemlep, $zhoehe, 0, 'L' );
		$this->Zeile3 ( 'Nächste Prüfung', $this->Anpruefung, $this->bemnep, $zhoehe, 0, 'L' );
		$this->Ln ( 1 );
		
		if ($this->Seitenumbruch ( 14, $this->Anfangx - 4, $this->Anfangy, $rechts )) {
		}
		
		$this->ZeileUebers ( 'sonstige Bestimmungen', $this->ZeilenhoeheUS, 1 ); // sonstige Bestimmungen
		$this->SetFont ( '', 'B', 10 );
		$this->Zeile1 ( 'Befüllen und Entleeren von Anlagen', $zhoehe, 0, 'C' ); // Leerzeile
		$this->SetFont ( 'Arial', '', 8 );
		$zhoehe = $this->zhoehe;
		$sql = "Select t.id, t.sorter, t.text, a.textid as 'textok', a.zeitstempel as 'batzeit' from tab_ba_texte as t left join anlagenbatexte as a on anlage = '$Aid' and textid = t.id where t.id >= 20 and t.id <= 25 order by sorter";
		if ($anlage->sqlausf ( $sql )) {
			// jetz werden die BA-Texte angezeigt und können ausgewählt werden
			while ( $barow = $anlage->ressql->fetch_assoc () ) {
				if (is_NULL ( $barow ['textok'] )) {
					// es gibt keinen Eintrag für diesen Textbaustein in der Tabelle damit ist er nicht gesperrt und wird gedruckt
					if ($barow ['id'] == 20) {
						if ($this->Fbp != 'nein') {
							$text = $barow ['text'];
							$this->Zeile1 ( $text, $zhoehe, 0, 'L' );
						}
					} else {
						$text = $Listenpunkt . $Leerzeichen . $barow ['text'];
						if ($text != '') {
							$y = $this->GetY ();
							$x = $this->GetX ();
							$y = $this->multizeile ( $x, $y, $text, $this->maxbreite - 10, $zhoehe, '' );
							$this->SETY ( $y );
						}
					}
					if ($barow ['id'] == 25) {
						// Sonderfall Freitext, der wird aus der Tabelle Anlagen gelesen
						$text = $this->basofrei;
						$this->Zeile1 ( $text, $zhoehe, 0, 'L' );
					}
				}
			}
		}
		$this->Ln ( 1 ); // Leerzeile
		                 // Seitenumbruch erzwingen, dabei werden die linken und rechten Linien und die Abschlußzeile gedruckt
		if ($this->Seitenumbruch ( 170, $this->Anfangx - 4, $this->Anfangy, $rechts )) {
		}
		// Neue Seite
		// this->addPage ();
		// Notfallplan
		$this->SetTextColor ( 0, 0, 0 );
		$this->SetDrawColor ( 0, 0, 0 );
		$this->SetLineWidth ( 0.2 );
		$this->SetFont ( '', 'B', 12 );
		$this->ZeileUebers ( strtoupper ( 'Notfallplan' ), $this->ZeilenhoeheUS, 1, 'C', 'B', 0, 0, 0 ); // sonstige Bestimmungen
		$this->SetTextColor ( 0, 0, 0 );
		$this->SetFont ( '', 'B', 10 );
		$this->Zeile1 ( 'Kann ein Umweltschaden sicher ausgeschlossen werden?', $zhoehe, 0, 'C' );
		$this->SetFont ( 'Arial', '', 8 );
		$x = $this->GetX ();
		$y = $this->GetY ();
		
		// Parameter für Pfeil $Start-X, Start-Y, Kastenbreite, Kastenhöhe, $Pfeilhöhe, $Schenkel des Kastens nach außen
		$this->pfeil ( $x + 58, $y + 3, 11, 4, 3, 3 );
		$this->pfeil ( $x + 123, $y + 3, 11, 4, 3, 3 );
		// this->pfeil ($x+90, $y+2, 20, 5, 8, 6);
		
		$this->SetXY ( $x, $y );
		$this->Zeilenfp1 ( 'JA', 'NEIN', 10, 0, 'C', 0 );
		// this->Zeile1 ( '', $zhoehe, 0, 'C' ); // Leerzeile
		$this->Zeilenfp1 ( 'Meldung an betroffenen Betrieb/Betreiber', 'Meldung an:', 8, 0, 'C', 'LRT' );
		$this->Zeilenfp1 ( 'Betriebsleiter: ' . $this->blname, 'Notrufzentrale: Tel 112 oder ', 8, 0, 'C', 'LR' );
		$this->Zeilenfp1 ( 'Telefon-Mobil: ' . $this->bltelmobil, 'Vom Mobil-Tel.: 06441/49 112 (mit Duktus melden)', 8, 0, 'C', 'LRB' );
		
		$this->SetFont ( '', 'B', 12 );
		$this->Zeile1 ( 'und', 8, 0, 'C' );
		$this->SetFont ( '', '', 12 );
		$this->Zeilenfp2 ( 'Wenn möglich Sofortmaßnahmen ergreifen', 8, 0, 'C', 'LRTB' );
		$this->Zeile1 ( '', $zhoehe, 0, 'C' );
		
		$this->Image ( 'pikto/E004 Notruftelefon.jpg', $this->LinkerTextRand, $y + 6, 15, 0, 'jpg' );
		$this->Image ( 'pikto/E003 Erste Hilfe.jpg', $this->LinkerTextRand, $y + 30, 15, 0, 'jpg' );
		
		$this->SetTextColor ( 255, 255, 255 );
		$this->SetFont ( '', 'B', 12 );
		$this->ZeileUebers ( strtoupper ( 'Sofortmassnahmen' ), $this->ZeilenhoeheUS, 1, 'C', 'B' ); // sonstige Bestimmungen
		$this->SetTextColor ( 0, 0, 0 );
		$zhoehe = 6;
		$this->SetFont ( '', 'B', 10 );
		$this->Zeilensm1 ( 'Massnahmen und Meldungen im Schadensfall', $zhoehe, 0, 'L', 'B' );
		$this->SetFont ( '', '', 10 );
		$this->Zeilensm2 ( 'Schadensfall', 'Maßnahmen', $zhoehe, 0, 'L', 'B' );
		$this->Zeilensm3 ( 'Undichtigkeit an Behältern', '1.', 'PSA beachten', $zhoehe, 0, 'L', '' );
		$this->Zeilensm3 ( '', '2.', 'Ermittlung der Schadensursache', $zhoehe, 0, 'L', '' );
		$this->Zeilensm3 ( '', '3.', 'Abdichtung der Austrittstelle', $zhoehe, 0, 'L', '' );
		$this->Zeilensm3 ( '', '4.', 'Wassergefährdende Stoffe (z.B. mit Bindemittel) aufnehmen, abpumpen in geeignete Gefäße', $zhoehe, 0, 'L', '' );
		$this->Zeilensm3 ( '', '5.', 'Meldung an den Vorgesetzen oder UMB', $zhoehe, 0, 'L', '' );
		$this->Zeilensm2 ( '', '', 1, 0, 'L', 'B' );
		$this->Zeilensm3 ( 'Brandfall', '1.', 'Verunreinigtes Löschwasser möglichst auffangen bzw. zurückhalten und nicht in die Kanalisation oder das Erdreich gelangen lassen', $zhoehe, 0, 'L', '' );
		
		$this->ZeileUebers ( '', $this->ZeilenhoeheUS, 1, 'C', 'B' ); // Abschlusszeile in grün
		
		$this->SetTextColor ( 0, 0, 0 );
		$this->SetFont ( '', '', 10 );
		$datum = date ( 'd.m.Y' );
		$this->ZeileUS ( 'Datum: ' . $datum, 'Abteilungsleiter: ' . $this->blname, 8, 0 ); // Unterschriftenzeile
		$this->SetFont ( '', '', 6 );
		$this->Zeile1 ( 'Die Betriebsanweisung ist elektronisch erstellt und daher ohne Unterschrift gültig.', 3, 0, 'C' ); // Unterschriftenzeile
		$this->ZeileUebers ( '', $this->ZeilenhoeheUS, 1, 'C', 'B' ); // Abschlusszeile in grün
		                                                              
		// Linke und Rechte Linie in grün zeichnen
		$EndeY = $this->GETY () - 1;
		$this->SetDrawColor ( $this->hgfarbe1, $this->hgfarbe2, $this->hgfarbe3 );
		$this->SetLineWidth ( 2 );
		$Rechts = $this->maxbreite - $this->Strichbreite + 1;
		$this->line ( $this->AnfangX, $this->AnfangY, $this->AnfangX, $EndeY );
		$this->line ( $this->AnfangX + $Rechts, $this->AnfangY, $this->AnfangX + $Rechts, $EndeY );
		$this->SetFont ( '', '', 10 );
		
		$DatName = "BA-AwSV-" . ".pdf";
		$this->Output ( $DatName, 'I' );
	}
}
?>