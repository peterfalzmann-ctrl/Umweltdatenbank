<?php
require_once ('meine_daten.php');
require_once ('dbzugriff.php');
require_once ('../tools/fpdf/fpdf.php');
require_once ('cl_anlagen.php');
require_once ('cl_abteilungen.php');
class cl_pranlagenfilter extends FPDF {
	function __construct() {
		parent::FPDF ( 'L', 'mm', 'A4' ); // # Konstruktor der Basisklasse aufrufen !!!!
		$this->DatExt = ".pdf";
		$this->Seite = 1;
		$this->db = new dbzugriff ();
		$this->dbvb = $this->db->connect ();
		
		$this->titel = 'Anlagenliste vom: ' . date ( 'd-M-Y' );
		$this->uezeile1 = strtoupper ( 'Liste der Anlagen' );
		
		$this->hgfarbe1 = 220; // rot
		$this->hgfarbe2 = 20;
		$this->hgfarbe3 = 60;
		
		$this->maxbreite = 275;
		$this->zhoehe = 6;
		$this->LeftMargin = 10;
		$this->TopMargin = 5;
		
		$this->SetLeftMargin ( $this->LeftMargin );
		$this->SetTopMargin ( $this->TopMargin );
		$this->SetTitle ( $this->titel );
		$this->SetAuthor ( 'Duktus GmbH' );
		$this->SetCreator ( 'Duktus GmbH' );
	}
	function Header() {
		$this->SetTextColor ( 0, 0, 0 );
		$this->SetFont ( 'Arial', 'B', 12 );
		$this->Cell ( 50, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', $this->uezeile1 ), 0, 1, 'C', 0 );
		$this->SetFont ( 'Arial', 'B', 10 );
		$this->Cell ( $this->maxbreite, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'Bedingungen: ' . $this->textbed ), 1, 1, 'L', 0 );
		// Überschriften
		$this->SetFont ( '', 'B', 8 );
		$Rand = 'LTR';
		$this->zhoehe = 4;
		$this->Cell ( 12, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'lfd.-' ), $Rand, 0, 'L', 0 );
		$this->Cell ( 80, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'Anlage' ), $Rand, 0, 'L', 0 );
		$this->Cell ( 10, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'Abt.' ), $Rand, 0, 'L', 0 );
		$this->Cell ( 21, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'Anlagen-' ), $Rand, 0, 'L', 0 );
		$this->Cell ( 20, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'Gebäude' ), $Rand, 0, 'L', 0 );
		$this->Cell ( 10, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'Gef.-' ), $Rand, 0, 'L', 0 );
		$this->Cell ( 16, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'maß.' ), $Rand, 0, 'L', 0 );
		$this->Cell ( 30, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'Anlagen-' ), $Rand, 0, 'L', 0 );
		$this->Cell ( 40, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'Anlagen-' ), $Rand, 0, 'L', 0 );
		$this->Cell ( 36, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'letzte / ' ), $Rand, 1, 'L', 0 );
		
		## 2. Zeile
		$Rand = 'LRB';
		$this->Cell ( 12, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'Nr.' ), $Rand, 0, 'L', 0 );
		$this->Cell ( 80, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', '' ), $Rand, 0, 'L', 0 );
		$this->Cell ( 10, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', '' ), $Rand, 0, 'L', 0 );
		$this->Cell ( 21, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'status' ), $Rand, 0, 'L', 0 );
		$this->Cell ( 20, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', '' ), $Rand, 0, 'L', 0 );
		$this->Cell ( 10, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'Stufe' ), $Rand, 0, 'L', 0 );
		$this->Cell ( 16, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'Inhalt m³' ), $Rand, 0, 'L', 0 );
		$this->Cell ( 30, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'art' ), $Rand, 0, 'L', 0 );
		$this->Cell ( 40, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'Nr.' ), $Rand, 0, 'L', 0 );
		$this->Cell ( 36, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'nä. externe Prüfung' ), $Rand, 1, 'L', 0 );
		
		// Zeile 2 Filterbedingungen
		$this->Ln ( 1 );
		$this->zhoehe = 6;
	}
	function Footer() {
		$zhoehe = 5;
		$this->SetY ( - 16 );
		$datum = date ( "d.m.Y H:i:s" ); // "D, d.m.Y"
		$this->SetFont ( '', '', 6 );
		$this->Cell ( $this->maxbreite, $zhoehe, 'Seite: ' . $this->PageNo () . ' von {nb}' . '   //   ' . ' gedruckt am: ' . $datum, 'T', 1, 'R' );
	}
	function Seitenumbruch($h) {
		if ($this->GetY () + $h > $this->PageBreakTrigger) {
			$this->Seite ++;
			$this->AddPage ( $this->CurOrientation );
			return (true);
		}
		return (false);
	}
	function drucken() {
		$anl = new cl_anlagen ();
		$abt = new cl_abteilungen ();
		
		$suawsv = '';
		$subez = '';
		$suabt = '';
		$suatyp = '';
		$sugeb = '';
		$sugef = '';
		$suastatus = '';
		if ($this->awsv == '1') {
			$suawsv = "AWSV-Anlage";
		} else {
			if ($this->awsv == '0') {
				$suawsv = "keine AWSV-Anlage";
			}
		}
		if ($this->bez != '') {
			$subez = "Bezeichnung ähnlich wie '" . $this->bez . "' ";
		}
		if (($this->atyp != '99')) {
			$suatyp = 'Anlagenart ist gleich:  ' . $this->atyp;
		}
		if (($this->geb != '')) {
			$suatyp = 'Gebäude ist gleich:  ' . $this->geb;
		}
		if (($this->gef != '99')) {
			if ($this->gef == '') {
				$sugef = 'Gef.-Stufe ist leer ';
			} else {
				$sugef = 'Gef.-Stufe ist gleich: ' . $this->gef;
			}
		}
		if (($this->abt != '') and ($this->abt != '13')) {
			$abtname = '';
			if ($abt->findeabt ( $this->abt )) {
				$rowabt = $abt->abtres->fetch_assoc ();
				$abtname = $rowabt ['abt'];
			}
			$suabt = 'Abteilung ist gleich: ' . $abtname;
		}
		if (($this->astatus != '')) {
			$suastatus = 'Anlagenstatus ist gleich:  ' . $this->astatus;
		}
		
		$startbed = '';
		$bed = '';
		$nor = ' und ';
		$bed = bedingung ( $bed, $suawsv, $nor, $startbed );
		$bed = bedingung ( $bed, $subez, $nor, $startbed );
		$bed = bedingung ( $bed, $sugeb, $nor, $startbed );
		$bed = bedingung ( $bed, $sugef, $nor, $startbed );
		$bed = bedingung ( $bed, $suatyp, $nor, $startbed );
		$bed = bedingung ( $bed, $suabt, $nor, $startbed );
		$bed = bedingung ( $bed, $suastatus, $nor, $startbed );
		$this->textbed = $bed;
		#$this->sorter = '';
		
		$this->AliasNbPages ();
		$this->AddPage ();
		
		if ($anl->suche ( 'x', 'x', $this->bed, $this->sorter )) {
			$this->SetFillColor ( $this->hgfarbe1, $this->hgfarbe2, $this->hgfarbe3 );
			
			$this->SetFont ( '', '', 8 );
			
			while ( $row = $anl->vsuche->fetch_assoc () ) {
				$this->Cell ( 12, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', substr ( $row ['gem'], 0, 5 ) ), 1, 0, 'L', 0 );
				$this->Cell ( 80, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', substr ( $row ['bez'], 0, 60 ) ), 1, 0, 'L', 0 );
				$this->Cell ( 10, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['abteilung'] ), 1, 0, 'L', 0 );
				$this->Cell ( 21, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['astatus'] ), 1, 0, 'L', 0 );
				$this->Cell ( 20, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['geb1'] ), 1, 0, 'L', 0 );
				$this->Cell ( 10, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['gefstufe'] ), 1, 0, 'L', 0 );
				$this->Cell ( 16, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', number_format($row ['mvolumen'],2) ), 1, 0, 'L', 0 );
				$this->Cell ( 30, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['aart'] ), 1, 0, 'L', 0 );
				$this->Cell ( 40, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['anr'] ), 1, 0, 'L', 0 );
				$this->Cell ( 18, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['lpruef'] ), 1, 0, 'L', 0 );
				$this->Cell ( 18, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['npruef'] ), 1, 1, 'L', 0 );
			}
		} else {
			// keine Daten zum ausgeben gefunden
		}
		$DatName = "Anlagenliste-" . date ( 'Ymd' ) . ".pdf";
		$this->Output ( $DatName, 'I' );
	}
}

?>