<?php
require_once ('meine_daten.php');
require_once ('dbzugriff.php');
require_once ('../tools/fpdf/fpdf.php');
require_once ('datum.php');

class cl_pdf_abfall2 extends FPDF {
	function __construct($bed, $vdat, $bdat, $ent, $abfall, $begl, $me) {
		parent::FPDF ( 'L', 'mm', 'A4' ); // # Konstruktor der Basisklasse aufrufen !!!!
		$this->DatExt = ".pdf";
		$this->Seite = 1;
		$this->db = new dbzugriff ();
		$this->dbvb = $this->db->connect ();
		// Variablennamen definieren
		$this->bed = $bed;
		$this->vdat = $vdat;
		$this->bdat = $bdat;
		$this->ent = $ent;
		$this->abfall = $abfall;
		$this->begl = $begl;
		$this->me = $me;
		
		$this->titel = 'Abfälle im Zeitraum: ' . $this->vdat . ' bis: ' .  $this->bdat;
		$this->uezeile = 'Abfälle im Zeitraum vom: ' .$this->vdat . ' bis: ' .  $this->bdat;
		$this->maxbreite = 270;
		$this->SetTitle ( $this->titel );
		$this->SetAuthor ( 'vR production (Duktus) GmbH' );
		$this->SetCreator ( 'vR production (Duktus) GmbH' );
		$this->AliasNbPages ();
		$this->AddPage ();
	}
	function Header() {
			$zhoehe = 8;
			$this->SetFont ( 'Arial', 'B', 10);
			$this->Cell ( $this->maxbreite, $zhoehe, iconv ( 'UTF-8', 'windows-1252', 'Gefilterte Vorgaenge: ' ), 0, 1, 'L' );
			$this->Cell ( $this->maxbreite, $zhoehe, iconv ( 'UTF-8', 'windows-1252', "Zeitraum: " . $this->vdat . " bis: " . $this->bdat), 0, 1, 'L' );
			$this->Cell ( $this->maxbreite, $zhoehe, iconv ( 'UTF-8', 'windows-1252', "Entsorgungsnachweis: " . $this->ent . ""), 0, 1, 'L' );
			$this->Cell ( $this->maxbreite, $zhoehe, iconv ( 'UTF-8', 'windows-1252', "Abfall: " . $this->abfall), 0, 1, 'L' );
			$this->Cell ( $this->maxbreite, $zhoehe, iconv ( 'UTF-8', 'windows-1252', "Begleitschein: " . $this->begl), 0, 1, 'L' );
			$this->Cell ( $this->maxbreite, $zhoehe, iconv ( 'UTF-8', 'windows-1252', "Menge: >=" . $this->me), 0, 1, 'L' );
			$this->ln(2);
			$zhoehe = 6;
			$this->SetFont ( 'Arial', '', 12 );
			$this->Cell ( 40, $zhoehe, 'Datum' , 0, 0, 'L' );
			$this->Cell ( 50, $zhoehe, 'Entsorgungsnachweis' , 0, 0, 'L' );
			$this->Cell ( 20, $zhoehe, 'AVV', 0, 0, 'L' );
			$this->Cell ( 80, $zhoehe, 'Abfall', 0, 0, 'L' );
			$this->Cell ( 40, $zhoehe, 'Begleitschein-Nr' , 0, 0, 'L' );
			$this->Cell ( 20, $zhoehe, 'Menge', 0, 1, 'L' );
			$this->SetFont ( '', '', 12 );
	}
	function Footer() {
		$zhoehe = 5;
		$this->SetY ( - 16 );
		$datum = date ( "D, d.m.Y" );
		// Seitenzahl
		$this->SetFont ( '', '', 6 );
		$this->Cell ( 60, $zhoehe, 'Seite: ' . $this->PageNo () . ' von {nb}', 'T', 0, 'L' );
		$this->Cell ( $this->maxbreite - 60, $zhoehe, ' ' . $datum, 'T', 1, 'R' );
	}
	function Seitenumbruch($h) {
		// If the height h would cause an overflow, add a new page immediately
		if ($this->GetY () + $h > $this->PageBreakTrigger) {
			$this->Seite ++;
			$this->AddPage ( $this->CurOrientation );
			return (true);
		}
		return (false);
	}

	function holeabfall($nr) {
		$sql = "Select a.intbez, a.avv, v.bezeichnung
		        from abfaelle as a
            left join avv as v on a.avv = v.avv
	          where a.id = '$nr'";
		if ($res = $this->db->senden ( $sql )) {
			$row = $res->fetch_assoc ();
			$this->abbez1 = $row ['intbez'];
			$this->abbez2 = $row ['bezeichnung'];
			$this->abavv = $row ['avv'];
		}
	}
	function drucken() {
		$sql = "Select date_format(v.datum2,'%d.%m.%Y') as 'datum', 
				       v.abfall as 'abfall', 	
				       e.nachweisnr as 'enw',
		               a.intbez as 'intbez',
		               v.nachweisnur as 'begl',
				       v.menge as 'menge'
				    from vorgaenge as v  
		        left join entsorgungsnachweise as e on (v.entsorgungsnachweis = e.id)
		        left join abfaelle as a on (v.abfall = a.id)	" .
				    $this->bed . "
				    order by v.datum2 asc ";
		#secho "<br><br><br><br><br> " . $sql;
		if ($res = $this->db->senden ( $sql )) {
			$this->SetFont ( '', '', 10 );
			$zhoehe = 6;
			
			while ( $row = $res->fetch_assoc () ) {
				$this->holeabfall ( $row ['abfall'] );
				$this->Cell ( 40, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['datum'] ), '', 0, 'L' );
				$this->Cell ( 50, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['enw'] ), '', 0, 'L' );
				$this->Cell ( 20, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $this->abavv), '', 0, 'L' );
				$this->Cell ( 80, $zhoehe, iconv ( 'UTF-8', 'windows-1252', substr($row ['intbez'],0,45) ), '', 0, 'L' );
				$this->Cell ( 40, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['begl'] ), '', 0, 'L' );
				$this->Cell ( 20, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['menge'] ), '', 1, 'L' );
			}
		}
		$DatName = "Abfaelle.pdf";
		$this->Output($DatName, 'D' );
		return;
	}
}
?>