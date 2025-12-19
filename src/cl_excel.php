<?php
/* PHP und MySQL */
require_once ("meine_daten.php");
require_once ("funktionen.php");
require_once ('dbzugriff.php');
class cl_excel {
	function __construct($typ = 'pdf') {
		global $MWaehrung;
		define ( 'KExcelPfad1', '../tools/' );
		define ( 'KExcelPfad2', '../tools/PHPExcel/' );
		
		require_once (KExcelPfad1 . 'PHPExcel.php');
		require_once (KExcelPfad2 . 'Helper/HTML.php');
		
		$this->objPHPExcel = new PHPExcel ();
		$this->help = new PHPExcel_Helper_HTML ();
		$this->db = new dbzugriff ();
		$this->db->connect ();
		
		// RÃ¤nder fÃ¼r Excel
		$this->top = '2.04';
		$this->right = '0.47';
		$this->left = '0.9';
		$this->bottom = '0.98';
		$this->aktzeile = 13;
		$this->Blattnr = 0;
		
		$this->Anfang = 'A'; // HPExcel_Cell::stringFromColumnIndex(0);
		$this->Ende = 'L';
		
		$this->HgFarbe = 'E5E5E5';
		
		error_reporting ( E_ALL );
		ini_set ( 'display_errors', TRUE );
		ini_set ( 'display_startup_errors', TRUE );
		date_default_timezone_set ( 'Europe/Berlin' );
		require_once (KExcelPfad1 . 'PHPExcel.php');
		require_once (KExcelPfad2 . 'Helper/HTML.php');
	}
	function kopfdaten() {
		$zeile = 3;
		$spalte = 0;
		$this->Ende = 'L';
		if ($this->Einzelwerte == 1) {
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Datum' );
			$this->Ende = 'M';
		}
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'AVV-Nummer' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'AVV-Bezeichnung' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Interne Abfallbezeichnung' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Entsorger' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Befoerderer' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Anfallstelle' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Menge' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Kosten in EUR' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Transport in EUR' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'sonstige in EUR' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Erstattung in EUR' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Gefaehrlich / nicht gefaehrlich' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Beseitigung / Verwertung' );
		
	  if ($this->Einzelwerte == 1) {
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Bemerkungen' );
			$this->Ende = 'N';
		}
		
		$this->maxspalte = $spalte - 1;
		#$this->Ende = 'L'; // PHPExcel_Cell::stringFromColumnIndex(12);
		$header_range = "{$this->Anfang}" . $zeile . ":{$this->Ende}" . $zeile;
		$this->cellColor ( $header_range, $this->HgFarbe );
		
		// this->objPHPExcel->getActiveSheet()
		// ->getStyle('A13:K15')
		// ->getAlignment()
		// ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
		
		// start = $zeile - 2;
		// header_range = "{$this->Anfang}" . $start . ":{$this->Ende}" . $zeile;
		// this->objPHPExcel->setActiveSheetIndex($this->Blattnr)
		// ->getStyle($header_range)
		// ->getFont()
		// ->setBold(true);
		// this->cellColor($header_range, $this->HgFarbe);
		$zeile ++;
		$this->aktzeile = $zeile;
	}
	function cellColor($cells, $color) {
		if ($this->typ != 'pdf') {
			$this->objPHPExcel->getActiveSheet ()->getStyle ( $cells )->getFill ()->applyFromArray ( array (
					'type' => PHPExcel_Style_Fill::FILL_SOLID,
					'startcolor' => array (
							'rgb' => $color 
					) 
			) );
		}
	}
	function holedaten($von, $bis) {
		$sql = "SELECT  a.intbez as 'iabfall',
					z.bezeichnung as 'avvbez',
					a.avv as 'avvnr',
					s.name as 'entsorger',
					ifnull(o.anfallort,'') as 'anfall',
					sum(v.menge)*1 as 'menge',  
					ifNULL(sum(v.kostenent),0) as 'kosten',
					ifNULL(sum(v.kosttrans),0) as 'transport',
					ifNULL(sum(v.kostsonstig),0) as 'sonstige',
					ifNULL(sum(v.kosterst),0) as 'erstattung',
					if(substring(a.avv,9,1)='*','gefaehrlich','nicht gefaehrlich') as 'gefahr',
					if(v.verwertbeseit = '1','Verwertung','Beseitigung') as 'beseitigung',
					v.befoerderer as 'bef',
					v.bemerkungen as 'bem'

			FROM vorgaenge as v
			left join abfaelle as a on v.abfall = a.id
			left join entsorger as e on v.entsorger = e.id
			left join adressen as s on e.entsorger = s.id
			left join anfallorte as o on v.anfallorte = o.id
			left join avv as z on a.avv = z.avv
			
			WHERE datum2 >= '$von' and datum2 <= '$bis'
			group by v.abfall, v.entsorger, v.verwertbeseit, v.befoerderer
			order by a.avv, v.entsorger, v.befoerderer "; // v.abfall, v.entsorger geändert am 13.05.2020 nach Telefonat mit Gundlach
		                  // cho $sql;
		if ($this->resdaten = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holedaten2($von, $bis) {
		$sql = "SELECT   date_format(v.datum2,'%d.%m.%Y') as 'datum', 
		         a.intbez as 'iabfall',
				  	z.bezeichnung as 'avvbez',
				  	a.avv as 'avvnr',
				  	s.name as 'entsorger',
				  	ifnull(o.anfallort,'') as 'anfall',
				  	v.menge * 1 as 'menge',
				  	ifNULL((v.kostenent),0) as 'kosten',
				  	ifNULL((v.kosttrans),0) as 'transport',
				  	ifNULL((v.kostsonstig),0) as 'sonstige',
				  	ifNULL((v.kosterst),0) as 'erstattung',
				  	if(substring(a.avv,9,1)='*','gefaehrlich','nicht gefaehrlich') as 'gefahr',
				  	if(v.verwertbeseit = '1','Verwertung','Beseitigung') as 'beseitigung',
				  	v.befoerderer as 'bef',
				  	v.bemerkungen as 'bem'
				  
				  	FROM vorgaenge as v
				  	left join abfaelle as a on v.abfall = a.id
				  	left join entsorger as e on v.entsorger = e.id
				  	left join adressen as s on e.entsorger = s.id
				  	left join anfallorte as o on v.anfallorte = o.id
				  	left join avv as z on a.avv = z.avv
				  		
				  	WHERE datum2 >= '$von' and datum2 <= '$bis'
				  	
				  	order by a.avv, s.name, a.intbez, o.anfallort, v.datum2 "; // v.abfall, v.entsorger geändert am 13.05.2020 nach Telefonat mit Gundlach
		                                                 // cho $sql;
		if ($this->resdaten = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holebefoerderer ($id) {
		$sql = "Select b.id, b.befoerderer, b.nummer, b.zertifikat, date_format(b.gueltig, '%d.%m.%Y') as gueltig, a.name as 'befname'
				  from befoerderer as b
				  left join adressen as a on b.befoerderer = a.id
				  where b.id = '$id'";
		if ($this->resbef = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function drucken($von, $bis) {
		$start = FALSE;
		if (!isset($this->Einzelwerte)) {
			$this->Einzelwerte = 0;
		}
		if ($this->Einzelwerte == 1) {
			// die Daten werden via holedaten geholt mit Gruppierung
			if ($this->holedaten2 ( $von, $bis )) {
				$start = true;
			}
		} else {
			// die Daten werden via holedten2 geholt und nicht gruppiert
			if ($this->holedaten ( $von, $bis )) {
				$start = true;
			}
		}
		if ($start == true) {
			require_once 'datum.php';
			$dat = new datum ();
			define ( 'FORMAT_CURRENCY_EUR_1', '#,##0.00\ €' );
			
			$this->Blatt = 'Abfallbericht';
			// this->objPHPExcel->setActiveSheetIndex($this->Blattnr);
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getPageSetup ()->setPaperSize ( PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4 )->setOrientation ( PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getPageSetup ()->setFitToWidth ( 1 );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getPageSetup ()->setFitToHeight ( 0 );
			
			// Seitenränder setzen
			$this->objPHPExcel->getActiveSheet ()->getPageMargins ()->setTop ( $this->top )->setRight ( $this->right )->setLeft ( $this->left )->setBottom ( $this->bottom );
			// pm->setTop('1cm');
			
			$this->objPHPExcel->getActiveSheet ()->setTitle ( $this->Blatt );
			
			if ($this->Einzelwerte == 1) {
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'A' )->setWidth ( '10' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'B' )->setWidth ( '20' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'C' )->setWidth ( '50' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'D' )->setWidth ( '30' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'E' )->setWidth ( '40' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'F' )->setWidth ( '40' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'G' )->setWidth ( '40' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'H' )->setWidth ( '10' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'I' )->setWidth ( '15' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'J' )->setWidth ( '15' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'K' )->setWidth ( '15' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'L' )->setWidth ( '20' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'M' )->setWidth ( '30' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'N' )->setWidth ( '30' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'O' )->setWidth ( '50' );
			} else {
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'A' )->setWidth ( '20' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'B' )->setWidth ( '50' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'C' )->setWidth ( '30' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'D' )->setWidth ( '40' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'E' )->setWidth ( '40' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'F' )->setWidth ( '40' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'G' )->setWidth ( '10' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'H' )->setWidth ( '15' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'I' )->setWidth ( '15' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'J' )->setWidth ( '15' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'K' )->setWidth ( '20' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'L' )->setWidth ( '30' );
				$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'M' )->setWidth ( '30' );
			}
			$Zeitraum = "vom: " . $dat->sqltotxt ( $von ) . " bis: " . $dat->sqltotxt ( $bis );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( 0, 1, 'Abfallbericht ' . $Zeitraum );
			$this->kopfdaten ();
		}
		$aktzeile = $this->aktzeile;
		
		while ( $row = $this->resdaten->fetch_assoc () ) {
			$aktspalte = 0;
			$p3 = $this->help->toRichTextObject ( $row ['gefahr'] );
			$text = iconv ( 'UTF-8', 'windows-1252', $p3 );
			// p3 = $this->help->toRichTextObject ( $p11 );
			if ($this->Einzelwerte == 1) {
				$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['datum'] );
			}
			$bef = '';
			if ($row['bef'] > 0) {
				// Name des Beförderers ermitteln
				if ($this->holebefoerderer($row['bef'])) {
					$rowbef = $this->resbef->fetch_assoc();
					$bef = $rowbef['befname'];
				} 
			}
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['avvnr'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['avvbez'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['iabfall'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['entsorger'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $bef );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['anfall'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['menge'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['kosten'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['transport'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['sonstige'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['erstattung'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['gefahr'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['beseitigung'] );
			if ($this->Einzelwerte == 1) {
				$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['bem'] );
			}
			$aktzeile++;
		}
		// this->objPHPExcel->getActiveSheet()
		// >getStyle('G2:J400')
		// >getNumberFormat()
		// >setFormatCode(FORMAT_CURRENCY_EUR_1);
		// this->objPHPExcel->getActiveSheet ()->getStyle ( 'G4:J50' )->getNumberFormat ()->setFormatCode ( FORMAT_CURRENCY_EUR_1 );
	}
	function dateizu($nr) {
		header ( 'Content-type: application/vnd.ms-excel' );
		$dateiname = 'Abfallbericht' . '.xls';
		$headertext = "Content-Disposition: attachment;filename=" . $dateiname;
		header ( $headertext );
		header ( 'Cache-Control: max-age=0' );
		$objWriter = PHPExcel_IOFactory::createWriter ( $this->objPHPExcel, 'Excel5' );
		ob_end_clean ();
		$objWriter->save ( 'php://output' );
	}
	function kopfdatenx1() {
		$spalte = 0;
		// Formatierung der Ãœberschriften Pos. und der Daten
		// Überschrift wird fett
		$first_letter = 'A';
		// Spaltenbreiten richtig setzen
		$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'A' )->setWidth ( '13' );
		$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'B' )->setWidth ( '13' );
		$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'C' )->setWidth ( '40' );
		$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'D' )->setWidth ( '15' );
		$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'E' )->setWidth ( '10' );
		$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'F:M' )->setWidth ( '12' );
		$this->objPHPExcel->getActiveSheet ()->getColumnDimension ( 'G' )->setWidth ( '15' );
		
		$this->objPHPExcel->getActiveSheet ()->getStyle ( 'A4:L100' )->getAlignment ()->setHorizontal ( PHPExcel_Style_Alignment::HORIZONTAL_LEFT );
		// this->objPHPExcel->getActiveSheet()
		// ->getStyle('A7:M100')
		// ->getAlignment()
		// ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		
		$this->objPHPExcel->getActiveSheet ()->getStyle ( 'A15:A100' )->getNumberFormat ()->setFormatCode ( FORMAT_Ganzzahl );
		$this->objPHPExcel->getActiveSheet ()->getStyle ( 'I15:M100' )->getNumberFormat ()->setFormatCode ( FORMAT_CURRENCY_EUR_1 );
		$this->objPHPExcel->getActiveSheet ()->getStyle ( 'G15:H100' )->getNumberFormat ()->setFormatCode ( FORMAT_NK4 );
		$this->objPHPExcel->getActiveSheet ()->getStyle ( 'D15:D100' )->getNumberFormat ()->setFormatCode ( FORMAT_NK3 );
		
		// this->objPHPExcel->getActiveSheet ()->getStyle ( 'A7:B100' )->getNumberFormat ()->setFormatCode ( FORMAT_TSD_ONK );
		$#this->objPHPExcel->getActiveSheet ()->getStyle ( "A1:" )->getFont ()->setSize ( 11 );
      #$header_range = "{$first_letter}" . (1) . ":{$first_letter}" . 12;
      #$this->objPHPExcel->setActiveSheetIndex ( $Blattnr )->getStyle ( $header_range )->getFont ()->setBold ( true );
      #$this->objPHPExcel->setActiveSheetIndex ( $Blattnr )->getStyle ( $header_range )->getFont ()->setBold ( true );
      
      #$this->objPHPExcel->getActiveSheet ()->getStyle ( 'A1:L1' )->getAlignment ()->setHorizontal ( PHPExcel_Style_Alignment::HORIZONTAL_CENTER );
      $sp = PHPExcel_Cell::stringFromColumnIndex ( $spalte );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( 0, 1, strtoupper ( 'Buderus Guss GmbH' ) );
		$this->objPHPExcel->getActiveSheet ()->getStyle ( 'M1:M2' )->getAlignment ()->setHorizontal ( PHPExcel_Style_Alignment::HORIZONTAL_RIGHT );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( 12, 1, 'Breidenbach' );
		//
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( 0, 2, strtoupper ( 'Kalkulation: ' . $this->kalknr . ' Jahr: ' . $this->jahr ) );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( 3, 2, strtoupper ( $this->fstufe ) );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( 12, 2, 'Wertbasis: ' . $this->wertjahr );
		
		$header_range = "{$this->Anfang}" . 1 . ":{$this->Ende}" . 2;
		$this->cellColor ( $header_range, $this->HgFarbe );
		
		$meanf = PHPExcel_Cell::stringFromColumnIndex ( 3 );
		$meende = PHPExcel_Cell::stringFromColumnIndex ( 7 );
		$merange = "{$meanf}" . 16 . ":{$meende}" . 100;
		$this->objPHPExcel->getActiveSheet ()->getStyle ( $merange )->getAlignment ()->setHorizontal ( PHPExcel_Style_Alignment::HORIZONTAL_RIGHT );
	}
}

?>