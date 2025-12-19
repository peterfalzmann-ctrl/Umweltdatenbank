<?php
require_once ('meine_daten.php');
require_once ('dbzugriff.php');
require_once ('../tools/fpdf/fpdf.php');
require_once ('cl_stoffdaten.php');
require_once ('cl_abteilungen.php');
class cl_prgeffilter extends FPDF {
	function __construct() {
		parent::FPDF ( 'L', 'mm', 'A4' ); // # Konstruktor der Basisklasse aufrufen !!!!
		$this->DatExt = ".pdf";
		$this->Seite = 1;
		$this->db = new dbzugriff ();
		$this->dbvb = $this->db->connect ();
		
		$this->titel = 'Gefahrstoffliste vom: ' . date ( 'd-M-Y' );
		$this->uezeile1 = strtoupper ( 'Liste der Gefahrstoffe' );
		
		$this->hgfarbe1 = 220; // rot
		$this->hgfarbe2 = 20;
		$this->hgfarbe3 = 60;
		
		$this->maxbreite = 265;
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
		$this->ln ( 2 );
		
		// Zeile 2 Filterbedingungen
		$this->Ln ( 5 );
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
		$stoff = new cl_stoffdaten ();
		$abt = new cl_abteilungen ();
		$this->abteilungsname = '';
		if ($this->abtsuche == TRUE) {
			switch ($this->abt) {
				case 'x' :
					$this->abteilungsname = 'leer';
					break;
				case 'y' :
					$this->abteilungsname = 'beliebig';
					break;
				default :
					if ($abt->findeabtnr ( $this->abt )) {
						$rowabt = $abt->abtres->fetch_assoc ();
						$this->abteilungsname = $rowabt ['abt'];
					}
					break;
			}
		}
		$suname = '';
		$sumatnr = '';
		$suwgk = '';
		$suabt = '';
		$sustat = '';
		$sulagerkl = '';
		$suaktiv = '';
		$sugefstoff = '';
		
		if ($this->artikel != '') {
			$suname = "Artikel ist ähnlich wie '" . $this->artikel . "' ";
		}
		if ($this->matnr != '') {
			$sumatnr = "Materialnr ist ähnlich wie '" . $this->matnr . "' ";
		}
		if ($this->lagerkl != '') {
			$sulagerkl = "Lagerklasse ist ähnlich wie '" . $this->lagerkl . "' ";
		}
		if (($this->wgk != '') and ($this->wgk != 99)) {
			$suwgk = 'WGK = ' . $this->wgk;
		}
		if (($this->abt != '') and ($this->abt != 13)) {
			$suabt = 'Abteilung ist:  ' . $this->abteilungsname;
		}
		if (($this->aktiv != '') and ($this->aktiv != '5')) {
			if ($this->aktiv == 0) {
				$suaktiv = "Aktiv = 'nein' ";
			} else {
				$suaktiv = "Aktiv = 'ja' ";
			}
		}
		if (($this->gefstoff != '') and ($this->gefstoff != '5')) {
			if ($this->gefstoff == 0) {
				$sugefstoff = "Gefahrstoff = 'nein' ";
			} else {
				$sugefstoff = "Gefahrstoff = 'ja' ";
			}
		}
		if ( ($this->status != '') and ($this->status != 0) ) {
			$sustat = "Status  ist '" . $this->status . "' ";
		}
		
		$startbed = '';
		$bed = '';
		$nor = ' und ';
		$bed = bedingung ( $bed, $suname, $nor, $startbed );
		$bed = bedingung ( $bed, $sumatnr, $nor, $startbed );
		$bed = bedingung ( $bed, $suwgk, $nor, $startbed );
		$bed = bedingung ( $bed, $suabt, $nor, $startbed );
		$bed = bedingung ( $bed, $sustat, $nor, $startbed );
		$bed = bedingung ( $bed, $suaktiv, $nor, $startbed );
		$bed = bedingung ( $bed, $sugefstoff, $nor, $startbed );
		$bed = bedingung ( $bed, $sulagerkl, $nor, $startbed );
		$this->textbed = $bed;
		
		$this->AliasNbPages ();
		$this->AddPage ();
		
		if ($stoff->suche ( 'x', 'x', $this->bed, $this->sorter, $this->abtsuche )) {
			
			$this->SetFillColor ( $this->hgfarbe1, $this->hgfarbe2, $this->hgfarbe3 );
			
			// Überschriften
			$this->SetFont ( '', 'B', 8 );
			$this->Cell ( 100, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'Artikel' ), 1, 0, 'L', 0 );
			$this->Cell ( 10, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'WGK' ), 1, 0, 'C', 0 );
			$this->Cell ( 20, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'Lagerklasse' ), 1, 0, 'L', 0 );
			$this->Cell ( 50, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'GHS-Symbole' ), 1, 0, 'L', 0 );
			$this->Cell ( 15, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'UN-Nr.' ), 1, 0, 'L', 0 );
			$this->Cell ( 70, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', 'Abteilungen' ), 1, 1, 'L', 0 );
			$this->SetFont ( '', '', 8 );
			
			while ( $row = $stoff->vsuche->fetch_assoc () ) {
				$this->Cell ( 100, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', substr ( $row ['name'], 0, 60 ) ), 1, 0, 'L', 0 );
				$this->Cell ( 10, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['wgk'] ), 1, 0, 'C', 0 );
				$this->Cell ( 20, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['lagerklasse'] ), 1, 0, 'L', 0 );
				// GHS-Symbole
				$x1 = $this->GetX ();
				$y1 = $this->GetY ();
				if ($stoff->holeghs ( $row ['id'] )) {
					$text = '';
					$i = 2;
					$x = $this->GetX () + 2;
					$y = $this->GetY () + 1;
					$this->Cell ( 50, $this->zhoehe, '', 'TBR', 0, 'L', 0 );
					$this->SetXY ( $x, $y );
					while ( $rowghs = $stoff->ghssuche->fetch_assoc () ) {
						if ($rowghs ['prtdatei'] == '') {
							$this->SetXY ( $x1 + 22, $y - 1 );
							$this->Cell ( 7, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', $rowghs ['bez'] ), 0, 0, 'L', 0 ); // $rowghs ['bez']
							$i = $i + 7;
						} else {
							$this->Image ( $rowghs ['prtdatei'], $x, $y, 4 );
							$this->SetXY ( $x + 5, $y );
							$x = $this->GetX ();
							$y = $this->GetY ();
							$i = $i + 5;
						}
					}
				} else {
					$this->Cell ( 50, $this->zhoehe, '', 1, 0, 'L', 0 );
				}
				$this->SetXY ( $x1 + 50, $y1 );
				$this->Cell ( 15, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['unnr'] ), 1, 0, 'L', 0 );
				// Abteilungen
				if ($stoff->holeabt ( $row ['id'] )) {
					$abttext = '';
					while ( $rowabt = $stoff->abtsuche->fetch_assoc () ) {
						$abttext = $abttext . $rowabt ['abt'] . " // ";
					}
					$this->Cell ( 70, $this->zhoehe, iconv ( 'UTF-8', 'windows-1252', $abttext ), 1, 1, 'L', 0 );
				}
			}
		} else {
			// keine Daten zum ausgeben gefunden
		}
		$DatName = "Stoffliste-" . date ( 'Ymd' ) . ".pdf";
		$this->Output ( $DatName, 'I' );
	}
}

?>