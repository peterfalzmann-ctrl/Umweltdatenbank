<?php
require_once ('meine_daten.php');
require_once ('dbzugriff.php');
require_once ('../tools/fpdf/fpdf.php');
require_once ('datum.php');
class cl_pdf_abfall1 extends FPDF {
	function __construct($d1, $d2) {
		parent::FPDF ( 'L', 'mm', 'A4' ); // # Konstruktor der Basisklasse aufrufen !!!!
		$this->DatExt = ".pdf";
		$this->Seite = 1;
		$this->db = new dbzugriff ();
		$this->dbvb = $this->db->connect ();
		// Variablennamen definieren
		$this->dat1 = $d1;
		$uedat1 = substr ( $d1, 8, 2 ) . '.' . substr ( $d1, 5, 2 ) . '.' . substr ( $d1, 0, 4 );
		$this->dat2 = $d2;
		$uedat2 = substr ( $d2, 8, 2 ) . '.' . substr ( $d2, 5, 2 ) . '.' . substr ( $d2, 0, 4 );
		$this->titel = 'Gesamterfassung Abfälle';
		$this->uezeile = 'Gesamterfassung im Zeitraum vom: ' . $uedat1 . ' bis: ' . $uedat2;
		$this->maxbreite = 270;
		$this->SetTitle ( $this->titel );
		$this->SetAuthor ( 'vR production (Duktus) GmbH' );
		$this->SetCreator ( 'vR production (Duktus) GmbH' );
		$this->AliasNbPages ();
		$this->AddPage ();
	}
	function Header() {
		$sql = "Select e.id, e.erzeuger, e.erznr, a.name, a.plz, a.ort, a.strasse, a.tel, a.ansprechpartner as 'ap', a.email as 'em' 
				    from erzeuger as e
				    left join adressen as a on e.erzeuger = a.id
				    where e.id = '6' ";
		if ($res = $this->db->senden ( $sql )) {
			$row = $res->fetch_assoc ();
			$zhoehe = 12;
			$this->SetFont ( 'Arial', 'B', 14 );
			$this->Cell ( $this->maxbreite, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $this->uezeile ), 0, 1, 'L' );
			$this->Cell ( $this->maxbreite, $zhoehe, iconv ( 'UTF-8', 'windows-1252', "Abfallerzeuger" ), 0, 1, 'L' );
			$zhoehe = 6;
			$this->SetFont ( '', '', 12 );
			$this->Cell ( 100, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['name'] ), 0, 0, 'L' );
			$this->Cell ( $this->maxbreite - 100, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['erznr'] ), 0, 1, 'L' );
			$this->Cell ( $this->maxbreite, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['strasse'] ), 0, 1, 'L' );
			$this->Cell ( $this->maxbreite, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['plz'] . ' ' . $row ['ort'] ), 0, 1, 'L' );
			$this->ln ( 6 );
			$this->SetFont ( '', 'B', 12 );
			$this->Cell ( 60, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['ap'] ), 'B', 0, 'L' );
			$this->Cell ( 60, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['tel'] ), 'B', 0, 'L' );
			$this->Cell ( $this->maxbreite - 120, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['em'] ), 'B', 1, 'L' );
			$this->ln ( 6 );
			$this->Cell ( 60, $zhoehe, 'Abfall', 0, 0, 'L' );
			$this->Cell ( 20, $zhoehe, 'Menge', 0, 0, 'C' );
			$this->Cell ( 40, $zhoehe, 'Anfallort', 0, 0, 'L' );
			$this->Cell ( 50, $zhoehe, 'Beförderer', 0, 0, 'C' );
			$this->Cell ( 50, $zhoehe, 'Entsorger', 0, 0, 'C' );
			$this->Cell ( 50, $zhoehe, 'Kosten', 0, 1, 'C' );
			// #
			$this->Cell ( 60, $zhoehe, 'AVV-Schlüssel u. -text', 'B', 0, 'L' );
			$this->Cell ( 20, $zhoehe, '[T]', 'B', 0, 'C' );
			$this->Cell ( 40, $zhoehe, '', 'B', 0, 'L' );
			$this->Cell ( 50, $zhoehe, '', 'B', 0, 'C' );
			$this->Cell ( 50, $zhoehe, '', 'B', 0, 'C' );
			$this->Cell ( 50, $zhoehe, 'in €', 'B', 1, 'C' );
			$this->SetFont ( '', '', 12 );
		}
	}
	function Footer() {
		$zhoehe = 5;
		// Position 1,5 cm von unten
		$this->SetY ( - 20 );
		// Arial kursiv 8
		// this->SetFont('Arial','I',8);
		// aktuelles Datum ausgeben
		$datum = date ( "d.m.Y" ); // "D, d.m.Y"
		                           // Seitenzahl
		$this->SetFont ( '', '', 6 );
		// this->Cell ( 60, $zhoehe, 'Gesamterfassung', '', 0, 'L' );
		// this->Cell(60,$zhoehe,Kbenutzer . $this->user,'T',0, 'L');
		$this->Cell ( $this->maxbreite, $zhoehe, 'Seite: ' . $this->PageNo () . ' von {nb}' . '   //   ' . ' gedruckt am: ' . $datum, 'T', 1, 'R' );
		// this->Cell ( $this->maxbreite - 60, $zhoehe, ' ' . $datum, 'T', 1, 'R' );
		// Fussnote für AVV
		$fussnotentext1 = '* Abfallverzeichnis-Verordnung vom 10. Dezember 2001 BGBL I S. 3379, zuletzt geändert durch Artikel 1 der Verordnung zur Umsetzung der novellierten';
		$fussnotentext2 = ' abfallrechtlichen Gefährlichkeitskriterien vom 4. März, 2016 BGBL S. 382';
		$this->ln ( 2 );
		$this->Cell ( $this->maxbreite, $zhoehe, $fussnotentext1 . $fussnotentext2, '', 1, 'L' );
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
	function holebef($nr) {
		$sql = "Select b.nummer, b.zertifikat, b.gueltig, a.name, a.plz, a.ort, a.strasse
				    from befoerderer as b
				    left join adressen as a on (b.befoerderer = a.id)
				    where b.id = '$nr'";
		if ($res = $this->db->senden ( $sql )) {
			$row = $res->fetch_assoc ();
			$this->bnr = $row ['nummer'];
			$this->bname = $row ['name'];
			$this->bort = $row ['ort'];
		}
	}
	function holeent($nr) {
		$sql = "Select b.nummer, b.zertifikat, b.gueltig, b.esa, a.name, a.plz, a.ort, a.strasse
		from entsorger as b
		left join adressen as a on (b.entsorger = a.id)
		where b.id = '$nr'";
		if ($res = $this->db->senden ( $sql )) {
			$row = $res->fetch_assoc ();
			$this->enr = $row ['nummer'];
			$this->ename = $row ['name'];
			$this->eort = $row ['ort'];
			$this->eesa = $row ['esa'];
		}
	}
	function holeort($nr) {
		$sql = "Select a.anfallort
		from anfallorte as a 
		where a.id = '$nr'";
		if ($res = $this->db->senden ( $sql )) {
			$row = $res->fetch_assoc ();
			$this->afort = $row ['anfallort'];
		}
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
		$bed = "where v.datum2 >= '$this->dat1' and
				          v.datum2 <= '$this->dat2'";
		$sql = "Select date_format(v.datum2,'%d.%m.%Y') as 'Datum', v.abfall as 'abfall', 
				           v.anfallorte, sum(v.menge) as 'menge' , v.erzeuger, v.befoerderer, v.entsorger, 
				           sum(v.kostenent) as 'kent',  sum(v.kostsonstig) as 'ksonst', sum(v.kosttrans) as 'ktrans' , sum(v.kosterst) as 'kerst',
				           sum(v.kostenent) + sum(v.kostsonstig) + sum(v.kosttrans) - IF (sum(v.kosterst) is NULL, 0, sum(v.kosterst))  as 'ksumme'  
				    from vorgaenge as v Left join abfaelle as a on v.abfall = a.id " . $bed . "
				    group by v.abfall, v.erzeuger, v.entsorger, v.befoerderer
				    order by a.avv asc, a.intbez asc ";
		$sqlsumme = "Select sum(v.kostenent) as 'kent',  sum(v.kostsonstig) as 'ksonst', sum(v.kosttrans) as 'ktrans' , sum(v.kosterst) as 'kerst',
		            	   sum(v.kostenent) + sum(v.kostsonstig) + sum(v.kosttrans) - IF (sum(v.kosterst) is NULL, 0, sum(v.kosterst))  as 'ksumme'  
				    from vorgaenge as v " . $bed;
		#echo $sql;
		// cho "<br>";
		// cho $sqlsumme;
		if ($res = $this->db->senden ( $sql )) {
			$this->SetFont ( '', '', 6 );
			$fl = 220;
			$this->SetFillColor ( $fl, $fl, $fl );
			$zhoehe = 4;
			$rahmen = 0;
			$align = 'L';
			$linebreak = "\n";
			$kostfeld = array ();
			$kostfeld [] = 'Entsorgung:';
			$kostfeld [] = 'Transport:';
			$kostfeld [] = 'Sonstiges:';
			$kostfeld [] = 'Erstattung:';
			$kostfeld [] = 'Summe Kosten:';
			$kfeld = array ();
			
			while ( $row = $res->fetch_assoc () ) {
				$this->holeabfall ( $row ['abfall'] );
				$this->holebef ( $row ['befoerderer'] );
				$this->holeent ( $row ['entsorger'] );
				$this->holeort ( $row ['anfallorte'] );
				$avvlaenge = max ( 5, 1 + ceil ( strlen ( $this->abbez2 ) / 45 ) ); // Höhe der Abfallbezeichnung in Zeilen messen (mindestens 5, oder die Anzahl der benötigten Zeilen)
				$this->Seitenumbruch ( $zhoehe * $avvlaenge );
				
				$x1 = $this->GetX ();
				$y1 = $this->GetY ();
				$y = $this->GetY ();
				$this->SetFont ( '', 'B', 6 );
				$this->Cell ( 60, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $this->abbez1 ), '', 0, 'L' );
				$this->SetFont ( '', '', 6 );
				$this->SetXY ( $x1, $y + $zhoehe );
				$this->MultiCell ( 15, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $this->abavv ), 0 );
				$this->SetXY ( $x1 + 15, $y + $zhoehe );
				$this->MultiCell ( 45, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $this->abbez2 ), 0 );
				$this->SetXY ( $x1 + 60, $y );
				$this->Cell ( 20, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['menge'] ), '', 0, 'R' );
				// this->Cell ( 30, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $row ['anfallorte'] ), '', 0, $align );
				$aforttext = $this->afort . $linebreak; // . $this->afsp . " " . $this->afkst; (Sparte und Kostenstelle wurden entfernt)
				$this->MultiCell ( 40, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $aforttext ), 0 );
				$this->SetXY ( $x1 + 120, $y );
				$beftext = $this->bname . $linebreak . $this->bnr;
				$this->MultiCell ( 50, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $beftext ), 0 );
				$this->SetXY ( $x1 + 170, $y );
				$enttext = $this->ename . $linebreak . $this->eesa;
				$this->MultiCell ( 50, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $enttext ), 0 );
				$this->SetXY ( $x1 + 220, $y );
				unset ( $kfeld );
				$kfeld [] = sprintf ( '%0.2f €', $row ['kent'] );
				$kfeld [] = sprintf ( '%0.2f €', $row ['ktrans'] );
				$kfeld [] = sprintf ( '%0.2f €', $row ['ksonst'] );
				$kfeld [] = sprintf ( '%0.2f €', - 1 * $row ['kerst'] );
				$kfeld [] = sprintf ( '%0.2f €', $row ['ksumme'] );
				
				for($i = 1; $i <= 5; $i ++) {
					$this->SetXY ( $x1 + 220, $y + ($i - 1) * $zhoehe );
					$ustrich = '';
					if ($i == 4) {
						$ustrich = 'B';
					}
					$this->Cell ( 25, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $kostfeld [$i - 1] ), $ustrich, 0, 'L' );
					$this->Cell ( 25, $zhoehe, $kfeld [$i - 1], $ustrich, 1, 'R' );
				}
				
				$y1 = $y1 + $zhoehe * $avvlaenge; // vorher 5;
				if ($this->GetY () + ($zhoehe * $avvlaenge) > $this->PageBreakTrigger) {
					// es erfolgt gleich ein Seitenumbruch daher keine Linie mehr zeichnen
				} else {
					$this->Line ( $x1, $y1, $x1 + 270, $y1 );
				}
				$this->SetXY ( $x1, $y1 );
			}
		}
		// Gesamtsumme ausweisen
		$this->ln ( 5 );
		if (!$this->Seitenumbruch ( $zhoehe * 7 )) {
	   	$x5 = $x1;
	   	$y5 = $y1 + $zhoehe;
		} else {
			$x5 = $this->GETX();
			$y5 = $this->GETY();
		}
		
		if ($res = $this->db->senden ( $sqlsumme )) {
			$rowsu = $res->fetch_assoc ();
			$kostfeld = array ();
			$kostfeld [] = 'Summe Entsorgung:';
			$kostfeld [] = 'Summe Transport:';
			$kostfeld [] = 'Summe Sonstiges:';
			$kostfeld [] = 'Summe Erstattung:';
			$kostfeld [] = 'Gesamtsumme Kosten:';
			unset ( $kfeld );
			$kfeld [] = sprintf ( '%0.2f €', $rowsu ['kent'] );
			$kfeld [] = sprintf ( '%0.2f €', $rowsu ['ktrans'] );
			$kfeld [] = sprintf ( '%0.2f €', $rowsu ['ksonst'] );
			$kfeld [] = sprintf ( '%0.2f €', - 1 * $rowsu ['kerst'] );
			$kfeld [] = sprintf ( '%0.2f €', $rowsu ['ksumme'] );
			
			$this->SetFont ( '', 'B', 7 );
			for($i = 1; $i <= 5; $i ++) {
				$this->SetXY ( $x5 + 220, $y5 + ($i - 1) * $zhoehe );
				$ustrich = '';
				if ($i == 4) {
					$ustrich = 'B';
				}
				$this->Cell ( 25, $zhoehe, iconv ( 'UTF-8', 'windows-1252', $kostfeld [$i - 1] ), $ustrich, 0, 'L' );
				$this->Cell ( 25, $zhoehe, $kfeld [$i - 1], $ustrich, 1, 'R' );
			}
		}
		$DatName = "Gesamterf.pdf";
		$this->Output ( $DatName, 'I' );
		return;
	}
}
?>