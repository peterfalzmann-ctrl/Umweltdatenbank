<?php
/* PHP und MySQL */
require_once ("meine_daten.php");
require_once ("funktionen.php");
require_once ('dbzugriff.php');
class cl_prabtanlagenexcel {
	function __construct() {
		require_once (KExcelPfad1 . 'PHPExcel.php');
		require_once (KExcelPfad2 . 'Helper/HTML.php');
		
		define ( 'KTAwsvAnlage', 'AwSV' );
		define ( 'KTEkvoAnlage', 'EKVO' );
		
		$this->objPHPExcel = new PHPExcel ();
		$this->help = new PHPExcel_Helper_HTML ();
		$this->db = new dbzugriff ();
		$this->db->connect ();
		
		// Dateiname
		$this->dateiname = 'Anlagen je Abteilung' . '.xls';
		
		// Ränder für Excel
		$this->top = '2.04';
		$this->right = '0.47';
		$this->left = '0.9';
		$this->bottom = '0.98';
		$this->aktzeile = 13;
		$this->Blattnr = 0;
		
		$this->Anfang = 'A'; // HPExcel_Cell::stringFromColumnIndex(0);
		$this->Ende = 'D';
		
		$this->HgFarbe = 'E5E5E5';
		
		error_reporting ( E_ALL );
		ini_set ( 'display_errors', TRUE );
		ini_set ( 'display_startup_errors', TRUE );
		date_default_timezone_set ( 'Europe/Berlin' );
	}
	function kopfdaten() {
		$zeile = 3;
		$spalte = 0;
		require_once ('cl_abteilungen.php');
		$abteilung = new cl_abteilungen ();
		
		if (($this->abt != '') and ($this->abt != '13')) {
			$this->abtname = '';
			if ($abteilung->findeabt ( $this->abt )) {
				$rowabt = $abteilung->abtres->fetch_assoc ();
				$this->abtname = $rowabt ['abt'];
			}
		}
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( 0, 1, 'Abteilung: ' . $this->abtname );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( 1, 1, 'AwSV-Anlage');
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( 2, 1, 'EKVO-Anlage');
		$this->farbenwechsel ('', KTAwsvAnlage, 'B1:B1');
		$this->farbenwechsel ('', KTEkvoAnlage, 'C1:C1');
		
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Anlage' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Anlagenteil' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Komponente' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte ++, $zeile, 'Unterkomponente' );
		
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'A' )->setWidth ( '50' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'B' )->setWidth ( '50' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'C' )->setWidth ( '50' );
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getColumnDimension ( 'D' )->setWidth ( '80' );
		
		$this->maxspalte = $spalte - 1;
		$header_range = "{$this->Anfang}" . $zeile . ":{$this->Ende}" . $zeile;
		$this->cellColor ( $header_range, $this->HgFarbe );
		// Überschrift Fett
		$styleArray = array (
				'font' => array (
						'bold' => true 
				) 
		);
		$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getStyle ( $header_range )->applyFromArray ( $styleArray );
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
	function farbenwechsel($hgrund, $typ, $bereich) {
		$orange = 'ffa500';
		$gelb = 'daff00';
		$farbe = $hgrund;
		if ($typ == KTAwsvAnlage) {
			$farbe = $orange;
		}
		if ($typ == KTEkvoAnlage) {
			$farbe = $gelb;
		}
		$this->cellColor ( $bereich, $farbe );
	}
	function drucken() {
		require_once 'cl_anlagen.php';
		$anl = new cl_anlagen ();
		
		$this->sql1 = "Select a.id as 'id', a.anlnr, a.bezeichnung as 'bez', a.awsv as 'awsv', b.anlage, b.ueberanlage
							from anlagen as a, anlagenstruktur as b
							where a.abt = '$this->abt' and a.id = b.anlage and not Exists 
							(Select * from anlagen as d where b.ueberanlage = d.id and d.abt = '$this->abt')";
		
		$styleArray = array (
				'borders' => array (
						'top' => array (
								'style' => PHPExcel_Style_Border::BORDER_THIN 
						) 
				) 
		);
		$styleArray = array (
				'top' => array (
						'style' => PHPExcel_Style_Border::BORDER_THIN 
				) 
		);
		$stylearray = array (
				'bottom' => array (
						'style' => PHPExcel_Style_Border::BORDER_THIN,
						'color' => array (
								'rgb' => '000000' 
						) 
				),
				'right' => array (
						'style' => PHPExcel_Style_Border::BORDER_THIN,
						'color' => array (
								'rgb' => '000000' 
						) 
				),
				'left' => array (
						'style' => PHPExcel_Style_Border::BORDER_THIN,
						'color' => array (
								'rgb' => '000000' 
						) 
				),
				'top' => array (
						'style' => PHPExcel_Style_Border::BORDER_THIN,
						'color' => array (
								'rgb' => '000000' 
						) 
				) 
		);
		// stylearray = array(
		// 'style' => PHPExcel_Style_Border::BORDER_THIN,
		// 'color' => array(
		// 'rgb' => '808080'
		// )
		// ;
		$Rahmenb = '';
		if ($anl->sqlausf ( $this->sql1 )) {
			$this->Blatt = 'Anlagenstruktur';
			// this->objPHPExcel->setActiveSheetIndex($this->Blattnr);
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getPageSetup ()->setPaperSize ( PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4 )->setOrientation ( PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getPageSetup ()->setFitToWidth ( 1 );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getPageSetup ()->setFitToHeight ( 0 );
			
			// Seitenränder setzen
			$this->objPHPExcel->getActiveSheet ()->getPageMargins ()->setTop ( $this->top )->setRight ( $this->right )->setLeft ( $this->left )->setBottom ( $this->bottom );
			$this->objPHPExcel->getActiveSheet ()->setTitle ( $this->Blatt );
			$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( 0, 1, 'Anlagenliste' );
			$this->kopfdaten ();
			
			$aktzeile = $this->aktzeile;
			$zeileanlagevorher = 0;
			$alteanlage = '';
			$abtfarbe1 = 'B0E0E6';
			$abtfarbe2 = '6495ED';
			$abtfarbe = $abtfarbe1;
			$altefarbe = '';
			$abtzaehler = 0;
			$zl1 = 0;
			$zl2 = 0;
			
			while ( $row = $anl->ressql->fetch_assoc () ) {
				$aktspalte = 0;
				$zeile = $aktzeile; // Startzeile für diese Anlage
				$this->farbenwechsel ( $abtfarbe, $row ['awsv'], 'A' . $zeile );
				if ($zeile != $this->aktzeile) {
					$Rahmenb = 'A' . $zeileanlagevorher . ':' . 'A' . ($zeile2 - 1);
					$this->objPHPExcel->getActiveSheet ()->getStyle ( $Rahmenb )->getBorders ()->applyFromArray ( $stylearray );
					if ($zeileanlagevorher <= ($zeile - 3)) {
						$this->objPHPExcel->getActiveSheet ()->mergeCells ( $Rahmenb );
						$this->objPHPExcel->getActiveSheet ()->getStyle ( $Rahmenb )->getAlignment ()->setVertical ( PHPExcel_Style_Alignment::HORIZONTAL_CENTER );
					}
				}
				// this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( 4, $zeile, 'Zoile: ' . $zeile . ' # AktZeile:' . $aktzeile . '#' . $Rahmenb );
				$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte ++, $zeile, $row ['bez'] . ' # ' . $row ['id'] );
				$alteanlage = $row ['bez'];
				if ($anl->abtanlagen ( $row ['id'] )) {
					$res2 = $anl->aares;
					$zeile2 = $aktzeile;
					$zeile2alt = $aktzeile;
					while ( $row2 = $res2->fetch_assoc () ) {
						$this->farbenwechsel ( $abtfarbe, $row2 ['awsv'], 'B' . $zeile2 );
						$this->objPHPExcel->getActiveSheet ()->getStyle ( 'B' . $zeile2 . ':B' . $zeile2 )->getBorders ()->applyFromArray ( $stylearray );
						$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $aktspalte, $zeile2, $row2 ['bez'] . ' # ' . $row2 ['id'] );
						$spalte3 = $aktspalte + 1;
						$zeile3 = $zeile2;
						$zeile2alt = $zeile3;
						if ($anl->abtanlagen ( $row2 ['id'] )) {
							$res3 = $anl->aares;
							while ( $row3 = $res3->fetch_assoc () ) {
								$this->farbenwechsel ( $abtfarbe, $row3 ['awsv'], 'C' . $zeile3 );
								$Rahmenb = 'C' . $zeile3 . ':C' . $zeile3;
								$this->objPHPExcel->getActiveSheet ()->getStyle ( $Rahmenb )->getBorders ()->applyFromArray ( $stylearray );
								$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte3, $zeile3, $row3 ['bez'] . ' # ' . $row3 ['id'] );
								
								$spalte4 = $spalte3 + 1;
								if ($anl->abtanlagen ( $row3 ['id'] )) {
									$res4 = $anl->aares;
									$zeile4 = $zeile3;
									while ( $row4 = $res4->fetch_assoc () ) {
										$this->farbenwechsel ( $abtfarbe, $row4 ['awsv'], 'D' . $zeile4 );
										$Rahmenb = 'D' . $zeile4 . ':D' . $zeile4;
										$this->objPHPExcel->getActiveSheet ()->getStyle ( $Rahmenb )->getBorders ()->applyFromArray ( $stylearray );
										$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( $spalte4, $zeile4 ++, $row4 ['bez'] . ' # ' . $row4 ['id'] );
									}
								}
								$Zelle = 'D' . $zeile4;
								$wert = $this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getCell ( $Zelle )->getValue ();
								if ($wert != '') {
									// $this->farbenwechsel($abtfarbe, '', $Zelle);
								} else {
									$this->farbenwechsel ( $abtfarbe, '', $Zelle );
									$this->objPHPExcel->getActiveSheet ()->getStyle ( $Zelle )->getBorders ()->applyFromArray ( $stylearray );
								}
								if ($zeile4 > $zeile3) {
									// In der 4. Spalte stehen mehr Werte als in der 3. daher die 3. mergen
									$Rahmenb = 'C' . ($zeile3) . ':C' . ($zeile4 - 1);
									$this->objPHPExcel->getActiveSheet ()->mergeCells ( $Rahmenb );
									$this->objPHPExcel->getActiveSheet ()->getStyle ( $Rahmenb )->getBorders ()->applyFromArray ( $stylearray );
									$this->objPHPExcel->getActiveSheet ()->getStyle ( $Rahmenb )->getAlignment ()->setVertical ( PHPExcel_Style_Alignment::HORIZONTAL_CENTER );
									$zeile3 = $zeile4;
								} else {
									$zeile3 ++;
								}
							}
							// Rahmen
						}
						#$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( 6, $zeile3, 'Wechsel Spalte B: ' . $zeile2alt . ' zeile3: ' . $zeile3 );
						if ($zeile2alt == $zeile3) {
							$Zelle = 'C' . $zeile3;
							$wert = $this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getCell ( $Zelle )->getValue ();
							if ($wert != '') {
							} else {
								$this->farbenwechsel ( $abtfarbe, '', $Zelle );
								$this->objPHPExcel->getActiveSheet ()->getStyle ( $Zelle )->getBorders ()->applyFromArray ( $stylearray );
								$Zelle = 'D' . $zeile3;
								$this->farbenwechsel ( $abtfarbe, '', $Zelle );
								$this->objPHPExcel->getActiveSheet ()->getStyle ( $Zelle )->getBorders ()->applyFromArray ( $stylearray );
							}
						}
						$zeile2 ++;
						if ($zeile4 > $zeile3) {
							$t = $zeile4;
						} else {
							$t = $zeile3;
						}
						if ($zeile2alt < $zeile3) {
							// Spalte 2 muss mergen
							$Rahmenb = 'B' . ($zeile2alt) . ':B' . ($zeile3 - 1);
							$this->objPHPExcel->getActiveSheet ()->mergeCells ( $Rahmenb );
							$this->objPHPExcel->getActiveSheet ()->getStyle ( $Rahmenb )->getBorders ()->applyFromArray ( $stylearray );
							$this->objPHPExcel->getActiveSheet ()->getStyle ( $Rahmenb )->getAlignment ()->setVertical ( PHPExcel_Style_Alignment::HORIZONTAL_CENTER );
							$zeile2 = $t;
						}
					}
					$aktzeile = $zeile2 + 1; // die aktuelle Zeile der Anlagen
					$zeileanlagevorher = $zeile; // mit welcher Zeile beginnt die vorherige Anlage
					
					// this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( 5, $zeile, 'Zeile2: ' . $zeile2 . ' Aktzeile: ' . $aktzeile );
				}
				#$this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->setCellValueByColumnAndRow ( 5, $zeile, 'Zeile: ' . $zeile . ' Aktzeile: ' . $aktzeile );
				if ($zeile == ($aktzeile-1) ) {
					$Zelle = 'B' . $zeile;
					$wert = $this->objPHPExcel->setActiveSheetIndex ( $this->Blattnr )->getCell ( $Zelle )->getValue ();
					if ($wert != '') {
					} else {
						$this->farbenwechsel ( $abtfarbe, '', $Zelle );
						$this->objPHPExcel->getActiveSheet ()->getStyle ( $Zelle )->getBorders ()->applyFromArray ( $stylearray );
						$Zelle = 'C' . $zeile;
						$this->farbenwechsel ( $abtfarbe, '', $Zelle );
						$this->objPHPExcel->getActiveSheet ()->getStyle ( $Zelle )->getBorders ()->applyFromArray ( $stylearray );
						$Zelle = 'D' . $zeile;
						$this->farbenwechsel ( $abtfarbe, '', $Zelle );
						$this->objPHPExcel->getActiveSheet ()->getStyle ( $Zelle )->getBorders ()->applyFromArray ( $stylearray );
						$Zelle = 'A' . $zeile;
						$this->objPHPExcel->getActiveSheet ()->getStyle ( $Zelle )->getBorders ()->applyFromArray ( $stylearray );
						
						$aktzeile++;
					}
				}
				$abtzaehler ++;
				$altefarbe = $abtfarbe;
				if (($abtzaehler % 2) == 0) {
					$abtfarbe = $abtfarbe1;
				} else {
					$abtfarbe = $abtfarbe2;
				}
			}
		}
		// letzte Zeile
		$Rahmenb = 'A' . $zeile . ':A' . ($zeile2 - 1);
		$this->objPHPExcel->getActiveSheet ()->getStyle ( $Rahmenb )->getBorders ()->applyFromArray ( $stylearray );
		if (($zeile2 - 1 - $zeile) > 0) {
			// mehr als eine Zeile also Mergen
			$this->objPHPExcel->getActiveSheet ()->mergeCells ( $Rahmenb );
			$this->objPHPExcel->getActiveSheet ()->getStyle ( $Rahmenb )->getAlignment ()->setVertical ( PHPExcel_Style_Alignment::HORIZONTAL_CENTER );
		}
		$bereich = 'A1:E' . $aktzeile;
		$this->objPHPExcel->getActiveSheet ()->getStyle ( $bereich )->getAlignment ()->setHorizontal ( PHPExcel_Style_Alignment::HORIZONTAL_LEFT );
		$bereich = 'A1:A1';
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