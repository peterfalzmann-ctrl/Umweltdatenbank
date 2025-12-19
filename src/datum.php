<?php

class datum {

  function setzeDatum () {
    $this->datum  = date("d.m.Y");   #aktuelles Datum setzen
    $this->tag    = substr($this->datum,0,2);
    $this->monat  = substr($this->datum,3,2);
    $this->jahr   = substr($this->datum,6,4);
  }

  function Datumok ($dat) {
    $tag   = substr($dat,0,2);
    $monat = substr($dat,3,2);
    $jahr  = substr($dat,6,4);
    $this->datum = '';
    if (strlen ($dat) < 10) {
      # Datum ist nicht im Format TT.MM.JJJJ aber gültig
      # 1. Reparaturversuch --> Jahr um 2 Stellen verlängern
      $dat = substr($dat,0,6) . '20' . substr($dat,6,2);
    }
    settype($tag,"integer");
    settype($monat,"integer");
    settype($jahr,"integer");
    if (($jahr) < 100) {
      $jahr = $jahr + 2000;
    }
    if (($tag >= 1) and ($tag <= 31)) {
      # 1. Schritt: Tag liegt zwischen 01 - 31
      if (($monat >= 1) and ($monat <= 12)) {
        # 2. Schritt Monat liegt zwischen 01 und 12
        if (($jahr >= 1990) and ($jahr <= 2032)) {
          # 3. Schritt Jahr liegt im gültigen Bereich
          if (checkdate(substr($dat,3,2), substr($dat,0,2), substr($dat,6,4)) ) {
            $this->datum = $dat;
            return (TRUE);
          }
        }
      }
    }
    return (FALSE);
  }

  function leerdat ($datum) {
    if ($datum == '') {
      $datum = '00.00.0000';
    }
    return ($datum);
  }

  function GetAktJahr () {
    setzeDatum ();
    $this->AktJahr = $this->jahr;
  }

  function PutAktJahr ($jahr) {
    $this->AktJahr = $jahr;
  }

  function sqldatum ($dat) {
    ## Datum wird als TT.MM.JJJJ geliefert und in der Form JJJJMMTT zurückgeschickt
    $datum = substr($dat,6,4) . substr($dat,3,2) . substr($dat,0,2);
    return ($datum);
  }
  function sqldatum2 ($dat) {
  	## Datum wird als TT.MM.JJJJ geliefert und in der Form JJJJ-MM-TT zurückgeschickt
  	$datum = substr($dat,6,4) . '-' . substr($dat,3,2) . '-' . substr($dat,0,2);
  	return ($datum);
  }
  function sqldatum4 ($dat, $trenner = '.') {
  	## Datum wird als TT.MM.JJJJ geliefert und in der Form JJJJ#Trenner#MM#Trenner#TT zurückgeschickt
  	$datum = substr($dat,6,4) . $trenner . substr($dat,3,2) . $trenner . substr($dat,0,2);
  	return ($datum);
  }
  
  function datumtxt ($dat) {
    ## Datum wird als JJJJ.MM.TT geliefert und in der Form TT.MM.JJJJ zurückgeschickt
    $datum = substr($dat,6,2) . '.' . substr($dat,4,2) . '.' . substr($dat,0,4);
    return ($datum);
  }

  function sqltotxt ($dat) {
    ## Datum wird als JJJJ-MM-TT geliefert und in der Form TT.MM.JJJJ zurückgeschickt
    $datum = substr($dat,8,2) . '.' . substr($dat,5,2) . '.' . substr($dat,0,4);
    return ($datum);
  }
  
  
  function germdatvergl ($dat1, $dat2) {
    $datum1 = $this->sqldatum($dat1);
    $datum2 = $this->sqldatum($dat2);
    if ($datum1 > $datum2) {
      ## Datum 1 ist größer --> Falsch
      return (false);
    }
    else {
      return (true);
    }
  }

  function pruefencrdat ($dat1, $dat2) {
    ## Anfangs- und Enddatum werden übergeben
    ## beide müssen geprüft und verglichen werden (Bed. Dat1 <= Dat2)
    $ok = false;
    $dat1 = $this->leerdat($dat1);  ## Wenn leer auf 00.00.0000 setzen
    $dat2 = $this->leerdat($dat2);

    if (($dat1 == '00.00.0000') and ($dat2 == '00.00.0000')) {
      $ok = True;
    }
    else {
      if (($dat1 == '00.00.0000') and ($dat2 > '00.00.0000')) {
      }
      else {
        if ($this->Datumok($dat1)) {
          if (($this->Datumok($dat2)) or ($dat2 == '00.00.0000')) {
            if (($this->germdatvergl($dat1, $dat2)) or ($dat2 == '00.00.0000')) {
              $ok = True;
            }
          }
        }
      }
    }
    return ($ok);
  }

  function datpunkt ($dat) {
    if (strpos($dat, '.') > 0) {
      ## es sind Punkte vorhanden, Format scheint ok
    }
    else {
      if (strlen($dat) == 6) {
        $dat = substr($dat,0,2) . '.' . substr($dat,2,2) . '.' . substr($dat,4,2);
        return ($dat);
      }
      else {
        if (strlen($dat) == 8) {
          $dat = substr($dat,0,2) . '.' . substr($dat,2,2) . '.' . substr($dat,4,4);
          return ($dat);
        }
      }
    }
    return ($dat);
  }

  function naechsterTag ($dat) {
    ## $Datumsübergabe in der Form  = '01.01.2009';
    $mkdat1 = mktime(0,0,0,substr($dat,3,2),substr($dat,0,2),substr($dat,6,4));
    $mkdat1 = $mkdat1 + 1*(24*60*60);
    return (date('d.m.Y', $mkdat1));
  }
  function heuteminus ($dat, $multi) {
  	## $Datumsübergabe in der Form  = '01.01.2009';
  	$mkdat1 = mktime(0,0,0,substr($dat,3,2),substr($dat,0,2),substr($dat,6,4));
  	$mkdat1 = $mkdat1 + $multi*(24*60*60);
  	return (date('d.m.Y', $mkdat1));
  }

  function wochentag ($dat) {
    ## Übergabe erfolgt in der Form tt.mm.YYYY;
    $dat1 = mktime(0,0,0,substr($dat,3,2),substr($dat,0,2),substr($dat,6,4));
    $tag = date('w', $dat1);
    $tage = array('Sonntag', 'Montag', 'Dienstag', 'Mittwoch', 'Donnerstag', 'Freitag', 'Samstag');
    #echo "Heute ist: ", $tag;
    return($tage[$tag]);
  }

  function monat ($dat) {
      ## Übergabe erfolgt in der Form tt.mm.YYYY;
    $dat1 = mktime(0,0,0,substr($dat,3,2),substr($dat,0,2),substr($dat,6,4));
    $mon = date('n', $dat1);
    $Monate = array('','Januar', 'Februar', 'März', 'April', 'Mai', 'Juni', 'Juli', 'August', 'September', 'Oktober', 'November', 'Dezember');

    return($Monate[$mon]);
  }

  function letzterTagMonat ($jahr, $monat) {
  	$m1 = $monat + 1;
  	if ($m1	> 12) {
  		$m1 = 1;
  		$jahr = $jahr + 1;
  	}
  	if ($m1 < 10) {
  		$m1 = '0' . $m1;
  	}
  	$dat1 = $jahr . $m1 . '01';
  	$dat2 = $this->Tagplus($dat1, -1);
  	return($dat2);
  }
  
  function Tagplus ($dat, $plus) {
  	## Datum in der Form JJJJmmdd, Plus sind Anzahl der Tage die hinzugezählt werden
  	$mkdat1 = mktime(0,0,0,substr($dat,4,2),substr($dat,6,2),substr($dat,0,4));
  	$mkdat1 = $mkdat1 + $plus * (24*60*60);
  	return (date('d.m.Y', $mkdat1));
  }
  


}

?>