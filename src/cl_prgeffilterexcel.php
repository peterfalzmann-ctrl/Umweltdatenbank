<?php
/* PHP und MySQL */
require_once ("meine_daten.php");
require_once ("funktionen.php");
require_once ('dbzugriff.php');
class cl_prgeffilterexcel {
	function __construct($typ = 'pdf') {
		global $MWaehrung;
		
		require_once (KExcelPfad1 . 'PHPExcel.php');
		require_once (KExcelPfad2 . 'Helper/HTML.php');
		
		$this->objPHPExcel = new PHPExcel ();
		$this->help = new PHPExcel_Helper_HTML ();
		$this->db = new dbzugriff ();
		$this->db->connect ();
		
		// Dateiname
		$this->name      = 'Gefahrstoffliste' ;
		$this->dateiname =  $this->name . '.xls';
		// Ränder für Excel
		$this->top = '2.04';
		$this->right = '0.47';
		$this->left = '0.9';
		$this->bottom = '0.98';
		$this->aktzeile = 13;
		$this->Blattnr = 0;
		
		$this->Anfang = 'A'; // HPExcel_Cell::stringFromColumnIndex(0);
		$this->Ende = 'O';
		
		$this->HgFarbe = 'E5E5E5';
		
		error_reporting ( E_ALL );
		ini_set ( 'display_errors', TRUE );
		ini_set ( 'display_startup_errors', TRUE );
		date_default_timezone_set ( 'Europe/Berlin' );
		// equire_once (KExcelPfad1 . 'PHPExcel.php');
		// equire_once (KExcelPfad2 . 'Helper/HTML.php');
	}
	function kopfdaten() {
		$zeile = 3;
		$spalte = 0;
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Gefahrstoff' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Aktiv' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Gef.stoff' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Arb.-Med. V.' );
		
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'WGK' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Lagerklasse' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Lieferant' );
		
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'UN-Nr' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'SAP-Materialnr' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, mb_convert_encoding ( 'H-Sätze', 'UTF-8', 'windows-1252' ) );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, mb_convert_encoding ( 'P-Sätze', 'UTF-8', 'windows-1252' ) );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, mb_convert_encoding ( 'EuH-Sätze', 'UTF-8', 'windows-1252' ) );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, mb_convert_encoding ( 'Feststoff / Flüssigkeit', 'UTF-8', 'windows-1252' ) );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Verwendung im Betrieb' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Abteilungen' );
		
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'A' )->setWidth ( '70' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'B' )->setWidth ( '15' );  // neu
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'C' )->setWidth ( '15' );  // neu
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'D' )->setWidth ( '15' );  // neu
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'E' )->setWidth ( '15' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'F' )->setWidth ( '20' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'G' )->setWidth ( '40' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'H' )->setWidth ( '15' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'I' )->setWidth ( '20' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'J' )->setAutoSize ( true );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'K' )->setAutoSize ( true );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'L' )->setAutoSize ( true );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'M' )->setAutoSize ( true );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'N' )->setAutoSize ( true );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'O' )->setWidth ( '10' );
		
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
		if ($stoff->suche ( 'x', 'x', $this->bed, $this->sorter, $this->abtsuche, $this->materialsuche )) {
			require_once 'datum.php';
			$dat = new datum ();
			
			$this->Blatt = $this->name ;
			// this->objPHPExcel->setActiveSheetIndex($this->Blattnr);
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getPageSetup ()->setPaperSize ( PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4 )->setOrientation ( PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getPageSetup ()->setFitToWidth ( 1 );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getPageSetup ()->setFitToHeight ( 0 );
			
			// Seitenränder setzen
			$this->objPHPExcel->getActiveSheet ()->getPageMargins ()->setTop ( $this->top )->setRight ( $this->right )->setLeft ( $this->left )->setBottom ( $this->bottom );
			// pm->setTop('1cm');
			
			$this->objPHPExcel->getActiveSheet ()->setTitle ( $this->Blatt );
			
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( 0, 1, $this->name  );
			$this->kopfdaten ();
		}
		$aktzeile = $this->aktzeile;
		$maxAbteilungen = 1;
		while ( $row = $stoff->vsuche->fetch_assoc () ) {
			$aktspalte = 0;
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['name'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['aktiv'] );  // neu  Aktiv
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['gefstoff2'] );  // neu  Gef.stoff ja/nein
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['arbmed'] );  // neu  Arb.-Med. V.
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['wgk'] );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['lagerklasse'] );
			if ($lief->sucheid ( $row ['liefnr'] )) {
				$rowlf = $lief->rnrsuche->fetch_assoc ();
				$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $rowlf ['name'] );
			} else {
				$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, 'kein Lieferant' );
			}
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row ['unnr'] );
			if ($stoff->suchesap ( $row ['id'] )) {
				$sapmatnr = '';
				$rowsap = $stoff->sapres->fetch_assoc ();
				$sapmatnr = $rowsap['matnr'];
				$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $sapmatnr ); // SAP-Materialnummer
			} else {
				$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, '' ); // Materialnummer
			}
			// # Änderung am 5.11.2021 8:34 Wünsch Gundlach alle H-P-und EuH-Sätze finügen
			$htext = '';
			$Trennzeichen = ', ';
			if ($stoff->holehsaetze ( $row ['id'] )) {
				while ( $rowh = $stoff->hssuche->fetch_assoc () ) {
					$htext = $htext . $rowh ['satz'] . $Trennzeichen;
				}
			}
			$htext = rtrim ( $htext, $Trennzeichen );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $htext ); // H-Sätze
			$ptext = '';
			if ($stoff->holeallepsaetze ( $row ['id'] )) {
				while ( $rowh = $stoff->hssuche->fetch_assoc () ) {
					$ptext = $ptext . $rowh ['satz'] . $Trennzeichen;
				}
			}
			$ptext = rtrim ( $ptext, $Trennzeichen );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $ptext ); // P-Sätze
			$euhtext = '';
			if ($stoff->holeeuhsaetze ( $row ['id'] )) {
				while ( $rowh = $stoff->hssuche->fetch_assoc () ) {
					$euhtext = $euhtext . $rowh ['satz'] . $Trennzeichen;
				}
			}
			$euhtext = rtrim ( $euhtext, $Trennzeichen );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $euhtext ); // EuH-Sätze
			                                                                                                                              // #########################
			### Feststoff oder Flüssigkeit
			$festtext = mb_convert_encoding ( $row['feststoff'], 'UTF-8', 'windows-1252' );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $festtext ); 
			
			### Verwendung im Betrieb
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $row['vbetr'] );
			
			if ($stoff->holeabt ( $row ['id'] )) {
				$i = 0;
				while ( $rowabt = $stoff->abtsuche->fetch_assoc () ) {
					$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $rowabt ['abt'] );
					$i ++;
				}
				$maxAbteilungen = max ( $maxAbteilungen, $i );
			}
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $aktzeile, $rowabt ['matnr'] );
			$aktzeile ++;
		}
		$bereich = 'B1:F' . $aktzeile;
		$this->objPHPExcel->getActiveSheet ()->getStyle ( $bereich )->getAlignment ()->setHorizontal ( PHPExcel_Style_Alignment::HORIZONTAL_CENTER );
		
		$bereich = 'G1:S' . $aktzeile;
		$this->objPHPExcel->getActiveSheet ()->getStyle ( $bereich )->getAlignment ()->setHorizontal ( PHPExcel_Style_Alignment::HORIZONTAL_LEFT );
		
		// jetztz ist die max Anzahl Abteilungen bekannt, also die Überschriftenzellen verbinden
		$bereich = 'O3:S3';
		$this->objPHPExcel->getActiveSheet ()->mergeCells ( $bereich );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'J:N' )->setWidth ( '10' );
		
		$bereich = 'A1:A1' ; // Focus auf diesen Bereich setzen
		$this->objPHPExcel->getActiveSheet ()->getStyle ( $bereich )->getAlignment ()->setHorizontal ( PHPExcel_Style_Alignment::HORIZONTAL_LEFT );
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