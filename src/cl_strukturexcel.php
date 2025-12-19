<?php
/* PHP und MySQL */
require_once ("meine_daten.php");
require_once ("funktionen.php");
require_once ('dbzugriff.php');
class cl_strukturexcel {
	function __construct() {
		require_once (KExcelPfad1 . 'PHPExcel.php');
		require_once (KExcelPfad2 . 'Helper/HTML.php');
		
		$this->objPHPExcel = new PHPExcel ();
		$this->help = new PHPExcel_Helper_HTML ();
		$this->db = new dbzugriff ();
		$this->db->connect ();
		
		// Dateiname
		$this->dateiname = 'Anlagenstruktur' . '.xls';
		
		// Ränder für Excel
		$this->top = '2.04';
		$this->right = '0.47';
		$this->left = '0.9';
		$this->bottom = '0.98';
		$this->aktzeile = 13;
		$this->Blattnr = 0;
		
		$this->Anfang = 'A'; // HPExcel_Cell::stringFromColumnIndex(0);
		$this->Ende = 'X';
		
		$this->HgFarbe = 'E5E5E5';
		
		error_reporting ( E_ALL );
		ini_set ( 'display_errors', TRUE );
		ini_set ( 'display_startup_errors', TRUE );
		date_default_timezone_set ( 'Europe/Berlin' );
	}
	function kopfdaten() {
		$zeile = 3;
		$spalte = 0;
		
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Anlagen-Id.' ); // ID aus Anlagen
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Anlagen-Nr.' ); // Nr aus Anlagen
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Bezeichnung' ); // Bezeichnung
		
		for($i = 1; $i < $this->Maxtiefe; $i++) {
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Unteranlage' ); // Unteranlage
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Anlagen-Nr.' ); // Nr
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Bezeichnung' ); // Bezeichnung
		}
		
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'A' )->setWidth ( '15' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'B' )->setWidth ( '20' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'C' )->setWidth ( '40' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'D' )->setWidth ( '15' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'E' )->setWidth ( '20' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'F' )->setWidth ( '40' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'G' )->setWidth ( '15' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'H' )->setWidth ( '20' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'I' )->setWidth ( '40' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'J' )->setWidth ( '15' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'K' )->setWidth ( '20' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'L' )->setWidth ( '40' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'M' )->setWidth ( '15' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'N' )->setWidth ( '20' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'O' )->setWidth ( '40' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'P' )->setWidth ( '15' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'Q' )->setWidth ( '20' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'R' )->setWidth ( '40' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'S' )->setWidth ( '15' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'T' )->setWidth ( '20' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'U' )->setWidth ( '40' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'V' )->setWidth ( '15' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'W' )->setWidth ( '20' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'X' )->setWidth ( '40' );
		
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
		require_once 'cl_struktur.php';
		$struktur = new cl_struktur ();
		
		if ($struktur->alleanlagen ()) {
			$this->Blatt = 'Anlagenstruktur';
			// this->objPHPExcel->setActiveSheetIndex($this->Blattnr);
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getPageSetup ()->setPaperSize ( PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4 )->setOrientation ( PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getPageSetup ()->setFitToWidth ( 1 );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getPageSetup ()->setFitToHeight ( 0 );
			
			// Seitenränder setzen
			$this->objPHPExcel->getActiveSheet ()->getPageMargins ()->setTop ( $this->top )->setRight ( $this->right )->setLeft ( $this->left )->setBottom ( $this->bottom );
			$this->objPHPExcel->getActiveSheet ()->setTitle ( $this->Blatt );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( 0, 1, 'Anlagenliste' );
			
		}
		$pes = '';
		$this->Maxtiefe = 0;
		$this->aktzeile = 4;
		
		while ( $row = $struktur->anlagenres->fetch_assoc () ) {
			$aktspalte = 0;
			$this->tiefe = 1;
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $this->aktzeile, $row ['id'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $this->aktzeile, $row ['anr'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $this->aktzeile, $row ['bez'] );
			if ($row ['id'] != '') {
				$this->holeunter ( $row ['id'], $this->aktzeile, $aktspalte, $this->objPHPExcel, $this->Blattnr );
			}
			$this->aktzeile ++;
		}
		$this->kopfdaten ();
		// bereich = 'A1:L' . $aktzeile;
		// this->objPHPExcel->getActiveSheet ()->getStyle ( $bereich )->getAlignment ()->setHorizontal ( PHPExcel_Style_Alignment::HORIZONTAL_LEFT );
		// this->objPHPExcel->getActiveSheet() ->getStyle($volumenFormat) ->getAlignment() ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_RIGHT);
		// this->objPHPExcel->getActiveSheet() ->getStyle($gefFormat) ->getAlignment() ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
	}
	function holeunter($sucher, $zeile, $spalte, $ExcelObjekt, $Blatt) {
		require_once 'cl_struktur.php';
		$struktur = new cl_struktur ();
		$delta = 0;
		$sp = $spalte;
		$this->tiefe++;
		$this->zeile = $zeile;
		if ($struktur->unteranlagen ( $sucher )) {
			$res = $struktur->row;
			while ( $row = $res->fetch_assoc () ) {
				// letzte Stufe Prüfen und dann die Zeile erhöhen
				$ExcelObjekt->setActiveSheetIndex ( $Blatt )->setCellValueByColumnAndRow ( $sp, $this->zeile, $row ['uanlage'] );
				$ExcelObjekt->setActiveSheetIndex ( $Blatt )->setCellValueByColumnAndRow ( $sp + 1, $this->zeile, $row ['anr'] );
				$ExcelObjekt->setActiveSheetIndex ( $Blatt )->setCellValueByColumnAndRow ( $sp + 2, $this->zeile, $row ['bez'] );
				if (($struktur->letzteStufe ( $row ['uanlage'] ) == TRUE)) {
					if ($this->Maxtiefe < $this->tiefe) {
						$this->Maxtiefe = $this->tiefe;
					}
					$this->tiefe = 1;
					$this->zeile ++;
					$this->aktzeile ++;
				}
				$this->holeunter ( $row ['uanlage'], $this->zeile, $spalte + 3, $ExcelObjekt, $Blatt );
			}
		} else {
			$this->aktzeile ++;
		}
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