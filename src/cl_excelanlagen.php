<?php
/* PHP und MySQL */
require_once ("meine_daten.php");
require_once ("funktionen.php");
require_once ('dbzugriff.php');

class cl_excelanlagen 
{

  function __construct()
  {
    require_once (KExcelPfad1 . 'PHPExcel.php');
    require_once (KExcelPfad2 . 'Helper/HTML.php');
    
    $this->objPHPExcel = new PHPExcel();
    $this->help = new PHPExcel_Helper_HTML();
    $this->db   = new dbzugriff();
    $this->db->connect();
    
    // RÃ¤nder für Excel
    $this->top = '2.04';
    $this->right = '0.47';
    $this->left = '0.9';
    $this->bottom = '0.98';
    $this->aktzeile = 13;
    $this->Blattnr = 0;
    
    $this->Anfang = 'A'; // HPExcel_Cell::stringFromColumnIndex(0);
    $this->Ende = 'O';
    
    $this->HgFarbe = 'E5E5E5';
    $this->HgFarbe = '33CCCC';
    
    error_reporting(E_ALL);
    ini_set('display_errors', TRUE);
    ini_set('display_startup_errors', TRUE);
    date_default_timezone_set('Europe/Berlin');
   
  }

  function kopfdaten()
  {
    $zeile = 3;
    $spalte = 0;
    $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($spalte ++, $zeile, mb_convert_encoding('Bezeichnung','UTF-8', 'windows-1252'));
    $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($spalte ++, $zeile, mb_convert_encoding('Anlagen-Nr','UTF-8', 'windows-1252'));
    $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($spalte ++, $zeile, mb_convert_encoding('Gebäude','UTF-8', 'windows-1252'));
    $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($spalte ++, $zeile, mb_convert_encoding('Fachbetriebspflicht','UTF-8', 'windows-1252'));
    $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($spalte ++, $zeile, mb_convert_encoding('Sachverständigenprüfpflicht','UTF-8', 'windows-1252'));
    $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($spalte ++, $zeile, mb_convert_encoding('Datum letzte Pruefung','UTF-8', 'windows-1252'));
    $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($spalte ++, $zeile, mb_convert_encoding('Bemerkung','UTF-8', 'windows-1252'));
    $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($spalte ++, $zeile, mb_convert_encoding('Datum naechste Pruefung','UTF-8', 'windows-1252'));
    $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($spalte ++, $zeile, mb_convert_encoding('Bemerkung','UTF-8', 'windows-1252'));
    $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($spalte ++, $zeile, mb_convert_encoding('letzte interne Prüfung','UTF-8', 'windows-1252'));
    $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($spalte ++, $zeile, mb_convert_encoding('Bemerkung','UTF-8', 'windows-1252'));
    $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($spalte ++, $zeile, mb_convert_encoding('nächste interne Prüfung','UTF-8', 'windows-1252'));
    $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($spalte ++, $zeile, mb_convert_encoding('Bemerkung','UTF-8', 'windows-1252'));
    $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($spalte ++, $zeile, mb_convert_encoding('Prüfung freiw.','UTF-8', 'windows-1252'));
    $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($spalte ++, $zeile, mb_convert_encoding('Sachverständiger','UTF-8', 'windows-1252'));
    
    $header_range = "{$this->Anfang}" . $zeile . ":{$this->Ende}" . $zeile;
    $this->cellColor($header_range, $this->HgFarbe);
    $zeile ++;
    $this->aktzeile = $zeile;
  }

  function cellColor($cells, $color)
  {
    if ($this->typ != 'pdf') {
      $this->objPHPExcel->getActiveSheet()
        ->getStyle($cells)
        ->getFill()
        ->applyFromArray(array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'startcolor' => array(
          'rgb' => $color
        )
      ));
    }
  }

  function holedaten ($von, $bis )
  {
    $sql = "SELECT  a.id,
                    a.bezeichnung as 'bez',
                    a.anlnr   as 'anlnr',
                    a.gebaeude as 'geb',
                    a.BAfbp   as 'fbp',
                    a.BAppf   as 'ppf',
                    a.BAlpruefung as 'balpr',
                    a.BAbemlpruefung as 'babemlpr',
                    a.BAnpruefung as 'banpr',
                    a.BAbemnpruefung as 'babemnpr',
                    a.prfreiw as 'prfreiw',
                    a.flur as 'lip',
                    a.bemlip as 'bemlip',
                    a.flurstueck as 'nip',
                    a.bemnip as 'bemnip',
         			  s.name as 'sachverst'

			FROM anlagen as a
			left join tab_sachverst as s on a.sachverst = s.nr
			
			WHERE STR_TO_DATE(a.BAnpruefung, '%d.%m.%Y') >= '$von' and STR_TO_DATE(a.BAnpruefung, '%d.%m.%Y') <= '$bis'
			order by STR_TO_DATE(a.BAnpruefung, '%d.%m.%Y') asc";  
    #echo $sql;
    if ($this->resdaten = $this->db->senden($sql)) {
      return (TRUE);
    }
    return (FALSE);
  }

  function drucken($von, $bis)
  {
    if (! $this->holedaten( $von, $bis)) {
      return (false);
    } else {
      require_once 'datum.php';
      $dat = new datum();
      
      $this->Blatt = 'anstehende Pruefungen';
      // this->objPHPExcel->setActiveSheetIndex($this->Blattnr);
      $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)
        ->getPageSetup()
        ->setPaperSize(PHPExcel_Worksheet_PageSetup::PAPERSIZE_A4)
        ->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
      $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)
        ->getPageSetup()
        ->setFitToWidth(1);
      $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)
        ->getPageSetup()
        ->setFitToHeight(0);
      
      // SeitenrÃ¤nder setzen
      $this->objPHPExcel->getActiveSheet()
        ->getPageMargins()
        ->setTop($this->top)
        ->setRight($this->right)
        ->setLeft($this->left)
        ->setBottom($this->bottom);
      // pm->setTop('1cm');
      
      $this->objPHPExcel->getActiveSheet()->setTitle($this->Blatt);
      
      $this->objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth('50');
      $this->objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth('40');
      $this->objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth('25');
      $this->objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth('20');
      $this->objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth('26');
      $this->objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth('25');
      $this->objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth('40');
      $this->objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth('25');
      $this->objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth('40');
      $this->objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth('25');
      $this->objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth('40');
      $this->objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth('25');
      $this->objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth('40');
      $this->objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth('25');
      $this->objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth('25');
      
      $Zeitraum = "vom: " . $dat->sqltotxt($von) . " bis: " . $dat->sqltotxt($bis);
      $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow(0, 1, 'anstehende Pruefungen ' . $Zeitraum);
      $this->kopfdaten();
    }
    $aktzeile = $this->aktzeile;
    while ($row = $this->resdaten->fetch_assoc()) {
      $aktspalte = 0;
      #$p3 = $this->help->toRichTextObject($row['bez']);
      #$text = iconv('UTF-8', 'windows-1252', $p3);
      
      $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($aktspalte ++, $aktzeile, $row['bez']);
      $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($aktspalte ++, $aktzeile, $row['anlnr']);
      $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($aktspalte ++, $aktzeile, $row['geb']);
      $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($aktspalte ++, $aktzeile, $row['fbp']);
      $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($aktspalte ++, $aktzeile, $row['ppf']);
      $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($aktspalte ++, $aktzeile, $row['balpr']);
      $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($aktspalte ++, $aktzeile, $row['babemlpr']);
      $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($aktspalte ++, $aktzeile, $row['banpr']);
      $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($aktspalte ++, $aktzeile, $row['babemnpr']);
      $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($aktspalte ++, $aktzeile, $row['lip']);
      $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($aktspalte ++, $aktzeile, $row['bemlip']);
      $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($aktspalte ++, $aktzeile, $row['nip']);
      $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($aktspalte ++, $aktzeile, $row['bemnip']);
      $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($aktspalte ++, $aktzeile, $row['prfreiw']);
      $this->objPHPExcel->setActiveSheetIndex($this->Blattnr)->setCellValueByColumnAndRow($aktspalte ++, $aktzeile, $row['sachverst']);
      $aktzeile++;
    }
  }

  function dateizu($nr)
  {
    header('Content-type: application/vnd.ms-excel');
    $dateiname = 'Pruefungen' . '.xls';
    $headertext = "Content-Disposition: attachment;filename=" . $dateiname;
    header($headertext);
    header('Cache-Control: max-age=0');
    $objWriter = PHPExcel_IOFactory::createWriter($this->objPHPExcel, 'Excel5');
    ob_end_clean();
    $objWriter->save('php://output');
  }

}

?>