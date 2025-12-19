<?php
/* PHP und MySQL */
require_once ("meine_daten.php");
require_once ("funktionen.php");
require_once ('dbzugriff.php');
class cl_prgeffilterexcel2 {
	function __construct($typ = 'pdf') {
		global $MWaehrung;
		
		require_once (KExcelPfad1 . 'PHPExcel.php');
		require_once (KExcelPfad2 . 'Helper/HTML.php');
		
		$this->objPHPExcel = new PHPExcel ();
		$this->help = new PHPExcel_Helper_HTML ();
		$this->db = new dbzugriff ();
		$this->db->connect ();
		
		// Ränder für Excel
		$this->top = '2.04';
		$this->right = '0.47';
		$this->left = '0.9';
		$this->bottom = '0.98';
		$this->aktzeile = 13;
		$this->Blattnr = 0;
		
		$this->Anfang = 'A'; // HPExcel_Cell::stringFromColumnIndex(0);
		$this->Ende = 'M';
		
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
		if ($this->spalte1 == TRUE) {
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'CAS-Nr' );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'A' )->setWidth ( '20' );
		} else {
			$spalte ++;
		}
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Bezeichnung' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Gefahrstoff' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'WGK' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Lagerklasse' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Lieferant' );
		
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'UN-Nr' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Abteilungen' );
		
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'B' )->setWidth ( '70' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'C' )->setWidth ( '70' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'D' )->setWidth ( '10' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'E' )->setWidth ( '12' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'F' )->setWidth ( '70' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'G' )->setWidth ( '15' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'H' )->setWidth ( '10' );
		
		$this->maxspalte = $spalte - 1;
		$header_range = "{$this->Anfang}" . $zeile . ":{$this->Ende}" . $zeile;
		$this->cellColor ( $header_range, $this->HgFarbe );
		$zeile ++;
		$this->aktzeile = $zeile;
	}
	function cellColor($cells, $color) {
		$this->objPHPExcel->getActiveSheet ()->getStyle ( $cells )->getFill ()->applyFromArray ( array (
				'type' => PHPExcel_Style_Fill::FILL_SOLID,
				'startcolor' => array (
						'rgb' => $color 
				) 
		) );
	}
	function drucken() {
		require_once 'cl_stoffdaten.php';
		require_once 'cl_lieferanten.php';
		$lief = new cl_lieferanten ();
		$stoff = new cl_stoffdaten ();
		$this->sqlexec = $this->sql . $this->bed;
		if ($stoff->sqlausf ( $this->sqlexec )) {
			require_once 'datum.php';
			$dat = new datum ();
			
			$this->Blatt = 'Gefahrstoffe';
			// this->objPHPExcel->setActiveSheetIndex($this->Blattnr);
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getPageSetup ()->setPaperSize ( PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4 )->setOrientation ( PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getPageSetup ()->setFitToWidth ( 1 );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getPageSetup ()->setFitToHeight ( 0 );
			
			// Seitenränder setzen
			$this->objPHPExcel->getActiveSheet ()->getPageMargins ()->setTop ( $this->top )->setRight ( $this->right )->setLeft ( $this->left )->setBottom ( $this->bottom );
			// pm->setTop('1cm');
			
			$this->objPHPExcel->getActiveSheet ()->setTitle ( $this->Blatt );
			
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( 0, 1, 'Gefahrstoffliste' );
			$this->kopfdaten ();
		}
		$aktzeile = $this->aktzeile;
		$maxAbteilungen = 1;
		while ( $row = $stoff->ressql->fetch_assoc () ) {
			$aktspalte = 0;
			if ($this->spalte1 == TRUE) {
				$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['cas'] );
			} else {
				$aktspalte ++;
			}
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['bezeichnung'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['name'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['wgk'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['lagerklasse'] );
			if ($lief->sucheid ( $row ['liefnr'] )) {
				$rowlf = $lief->rnrsuche->fetch_assoc ();
				$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $rowlf ['name'] );
			} else {
				$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, 'kein Lieferant' );
			}
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['unnr'] );
			if ($stoff->holeabt ( $row ['id'] )) {
				$i = 0;
				while ( $rowabt = $stoff->abtsuche->fetch_assoc () ) {
					$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $rowabt ['abt'] );
					$i ++;
				}
				$maxAbteilungen = max ( $maxAbteilungen, $i );
			}
			// this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $rowabt['matnr'] );
			$aktzeile ++;
		}
		$bereich = 'B1:C' . $aktzeile;
		$this->objPHPExcel->getActiveSheet ()->getStyle ( $bereich )->getAlignment ()->setHorizontal ( PHPExcel_Style_Alignment::HORIZONTAL_LEFT );
		
		$bereich = 'D1:G' . $aktzeile;
		$this->objPHPExcel->getActiveSheet ()->getStyle ( $bereich )->getAlignment ()->setHorizontal ( PHPExcel_Style_Alignment::HORIZONTAL_LEFT );
		
		// jetztz ist die max Anzahl Abteilungen bekannt, also die Überschriftenzellen verbinden
		$bereich = 'H3:M3';
		$this->objPHPExcel->getActiveSheet ()->mergeCells ( $bereich );
		
		$bereich = 'A1';
		$this->objPHPExcel->getActiveSheet ()->getStyle ( $bereich )->getAlignment ()->setHorizontal ( PHPExcel_Style_Alignment::HORIZONTAL_LEFT );
		
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'H:M' )->setWidth ( '10' );
	}
	function dateizu() {
		header ( 'Content-type: application/vnd.ms-excel' );
		$dateiname = 'Gefahrstoffliste' . '.xls';
		$headertext = "Content-Disposition: attachment;filename=" . $dateiname;
		header ( $headertext );
		header ( 'Cache-Control: max-age=0' );
		$objWriter = PHPExcel_IOFactory::createWriter ( $this->objPHPExcel, 'Excel5' );
		ob_end_clean ();
		$objWriter->save ( 'php://output' );
	}
}

?>