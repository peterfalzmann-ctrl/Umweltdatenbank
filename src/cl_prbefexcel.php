<?php
/* PHP und MySQL */
require_once ("meine_daten.php");
require_once ("funktionen.php");
require_once ('dbzugriff.php');
class cl_prentsorgerexcel {
	function __construct() {
		require_once (KExcelPfad1 . 'PHPExcel.php');
		require_once (KExcelPfad2 . 'Helper/HTML.php');
		
		$this->objPHPExcel = new PHPExcel ();
		$this->help = new PHPExcel_Helper_HTML ();
		$this->db = new dbzugriff ();
		$this->db->connect ();
		
		// Dateiname
		$this->dateiname = 'Befördererliste' . '.xls';
		
		// Ränder für Excel
		$this->top = '2.04';
		$this->right = '0.47';
		$this->left = '0.9';
		$this->bottom = '0.98';
		$this->aktzeile = 13;
		$this->Blattnr = 0;
		
		$this->Anfang = 'A'; // HPExcel_Cell::stringFromColumnIndex(0);
		$this->Ende = 'G';
		
		$this->HgFarbe = 'E5E5E5';
		
		error_reporting ( E_ALL );
		ini_set ( 'display_errors', TRUE );
		ini_set ( 'display_startup_errors', TRUE );
		date_default_timezone_set ( 'Europe/Berlin' );
	}
	function kopfdaten() {
		$zeile = 3;
		$spalte = 0;
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Name' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Plz' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Ort' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Nr' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Zertifikat' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, mb_convert_encoding ( 'Gültigkeit Zertifikat', 'UTF-8', 'windows-1252' ) );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'hochgel. Zertifikate' );
		
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'A' )->setWidth ( '70' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'B' )->setWidth ( '10' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'C' )->setWidth ( '30' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'D' )->setWidth ( '15' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'E' )->setWidth ( '30' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'F' )->setWidth ( '20' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'G' )->setWidth ( '20' );
		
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
		require_once 'cl_befoerderer.php';
		$bef = new cl_befoerderer();
		$anzahlsql = "Select count(*) as 'Anzahl' from befzertifikate where id = ";
		$bed = '';
		
		if ($bef->suche ( '0', '500', $bed, $this->sorter )) {
			require_once 'datum.php';
			$dat = new datum ();
			
			$this->Blatt = 'Befoerderer';
			// this->objPHPExcel->setActiveSheetIndex($this->Blattnr);
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getPageSetup ()->setPaperSize ( PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4 )->setOrientation ( PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getPageSetup ()->setFitToWidth ( 1 );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getPageSetup ()->setFitToHeight ( 0 );
			
			// Seitenränder setzen
			$this->objPHPExcel->getActiveSheet ()->getPageMargins ()->setTop ( $this->top )->setRight ( $this->right )->setLeft ( $this->left )->setBottom ( $this->bottom );
			$this->objPHPExcel->getActiveSheet ()->setTitle ( $this->Blatt );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( 0, 1, 'Befoerdererliste' );
			$this->kopfdaten ();
		}
		$aktzeile = $this->aktzeile;
		
		while ( $row = $bef->vsuche->fetch_assoc () ) {
			$aktspalte = 0;
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['name'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['plz'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['ort'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['nummer'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['zertifikat'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['gueltig'] );
			$bef->sql2 = $anzahlsql . " '$row[id]' ";
			$zertifikate = $bef->Anzahl();
			if ($zertifikate > 0) {
				$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $zertifikate);
			}
			else {
				$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, 0);
			}
			$aktzeile ++;
		}
		$bereich = 'A1:G' . $aktzeile;
		$this->objPHPExcel->getActiveSheet ()->getStyle ( $bereich )->getAlignment ()->setHorizontal ( PHPExcel_Style_Alignment::HORIZONTAL_LEFT );
		$this->objPHPExcel->getActiveSheet ()->getStyle ( 'A1:A1' )->getAlignment ()->setHorizontal ( PHPExcel_Style_Alignment::HORIZONTAL_LEFT );
	}
	function dateizu() {
		header ( 'Content-type: application/vnd.ms-excel' );
		$dateiname = $this->dateiname;
		$headertext = "Content-Disposition: attachment;filename=" . $dateiname;
		header ( $headertext );
		header ( 'Cache-Control: max-age=0' );
		$objWriter = PHPExcel_IOFactory::createWriter ( $this->objPHPExcel, 'Excel5' );
		ob_end_clean ();
		$objWriter->save ( 'php://output' );
	}
}

?>