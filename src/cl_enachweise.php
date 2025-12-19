<?php
require_once ('dbzugriff.php');
class cl_enachweise {
	function __construct() {
		$this->db = new dbzugriff ();
		$this->dbvb = $this->db->connect ();
		$this->tab = 'entsorgungsnachweise';
	}
	function Suche($u, $o, $w, $sorter) {
		$sql = "SELECT   b.id as 'id',
				             b.nachweisnr as 'nachweisnr', 
				             b.nachweisart as 'nachweisart', 
				             b.nwa as 'nwa',
				             b.aktiv as 'aktiv',
                         a1.intbez as 'abfall',
                         b.erklaerung as 'erklaerung',
                         date_format(b.gueltig,'%d.%m.%Y') as 'gueltig',
                         a2.anfallort as 'anfallort',
				             b.benutzer as 'benutzer',
				             b.status,
				             b.zeitstempel as 'zeit'
          FROM " . $this->tab . ' as b ' . " Left join abfaelle as a1 on (b.abfall = a1.id )
                    Left join anfallorte as a2 on (b.anfallort = a2.id )
		      		" . $w . $sorter . " Limit $u, $o";
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
		// cho "<br><br><br><br><br><br>sql: ", $sql, "<br>";
		if ($this->vsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function Sucheid($id) {
		$sql = "SELECT   b.id as 'id',
				             b.nachweisnr as 'nwnr',
				             b.nachweisart as 'nwart',
				             b.nwa as 'nwa',
				             b.abfall as 'abfnr',
				             b.status,
		             		 b.aktiv as 'aktiv',
				             b.zeitstempel as 'zeit',
                     a1.intbez as 'abfall',
                     b.erklaerung as 'erklaerung',
                     date_format(b.gueltig,'%d.%m.%Y') as 'gueltig',
				             b.erzeuger as 'enr',
				             e1.name as 'erzeuger',
				             b.entsorger as 'entsnr',
				             s2.name as 'entsorger',
				             b2.name as 'befoerderer',
				             b.befoerderer as 'befnr',
				             b.anfallort as 'aortnr',
                     a2.anfallort as 'anfallort',
				             b.jahresmengemax as 'jmm'  
          FROM " . $this->tab . ' as b ' . " Left join erzeuger as ez1 on (b.erzeuger = ez1.id)
            Left join adressen as e1 on (ez1.erzeuger = e1.id )
            
            Left join befoerderer as b1 on (b.befoerderer = b1.id)
            Left join adressen as b2 on (b1.befoerderer = b2.id )
                   
            Left join entsorger as s1 on (b.entsorger = s1.id)
            Left join adressen as s2 on (s1.entsorger = s2.id )
		              	        
	          Left join abfaelle as a1 on (b.abfall = a1.id )
            Left join anfallorte as a2 on (b.anfallort = a2.id )
		   		where b.id = '$id'";
		// cho "<br><br><br><br><br><br>sql: ", $sql, "<br>";
		if ($this->idsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function aendern($Pid, $Pnwnr, $Pnwart, $Pabfall, $Perzeuger, $Pentsorger, $Pbef, $Paort, $Perkl, $Pguelt, $Pjmm, $status, $aktiv, $benutzer, $zeit) {
		if ($Pjmm == '') {
			$Pjmm = 0;
		}
		if ($status == 2) {
			$status = 1;
		}
	  $sql = "Update entsorgungsnachweise 
	  		    Set nachweisart = '$Pnwart',
	  		        nachweisnr = '$Pnwnr',
	  		        erzeuger = '$Perzeuger',
	  		        entsorger = '$Pentsorger',
	  		        abfall = '$Pabfall',
	  		        erklaerung = '$Perkl',
	  		        gueltig = '$Pguelt',
	  		        benutzer = '$benutzer',
	  		        status = '$status',
	  		        aktiv = '$aktiv',
	  		        jahresmengemax = '$Pjmm',
	  		        befoerderer = '$Pbef',
	  		        anfallort  = '$Paort'
	  		    where id = '$Pid' and ((zeitstempel is NULL) or (zeitstempel = '$zeit'))  ";
	 #echo "<br><br><br><br><br><br>sql: ", $sql, "<br>";
	  if ($res = $this->db->repl ( $sql )) {
	  	return (TRUE);
	  }
	  return (FALSE);
	   
	  
	}
	function neuerSatz ($benutzer) {
		$sql = "Insert into " . $this->tab . " (benutzer, status) values ('$benutzer', '2')";
		#echo $sql;
		if ($res = $this->db->repl ( $sql )) {
			$this->neueId = $this->db->letzteid();
			return (TRUE);
		}
		return (FALSE);
	}
	function alleorte() {
		$sql = "Select e.id,
  			           e.anfallort as 'ort'
				    from anfallorte as e
				    where e.id > 0 order by e.anfallort asc";
		#echo $sql;
		if ($this->aores = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function Anzahl() {
		$sql = $this->sql2;
		#echo "<br><br><br><br><br><br>sql: ", $sql, "<br>";
		$res = $this->db->senden ( $sql );
		$row = $res->fetch_assoc ();
		$this->Anzahl = $row ['Anzahl'];
		return ($this->Anzahl);
	}
	function loeschen($id, $benutzer, $zeit) {
		$sql = "delete from " . $this->tab . " where id = '$id' and 
		        ((zeitstempel is NULL) or (zeitstempel = '$zeit') )  ";
		// cho $sql;
		if ($res = $this->dbvb->query ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holealle () {
		$sql = "SELECT   id as 'id',
				             nachweisnr as 'nachweisnr',
				             nachweisart as 'nachweisart',
                     gueltigkeit as 'gueltigkeit'
          FROM " . $this->tab . " where 1 order by nachweisnr";
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
		echo "<br><br><br><br><br><br>sql: ", $sql, "<br>";
		if ($this->ares = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holeallenr ($sorter) {
		$sql = "SELECT   b.id as 'id',
				             b.nachweisnr as 'nachweisnr',
				             b.nachweisart as 'nachweisart',
                     b.gueltigkeit as 'gueltigkeit',
			            	 s2.name as 'entsorger',
				             a1.intbez as 'abfall'
          FROM " . $this->tab . " as b
          Left join entsorger as s1 on (b.entsorger = s1.id)
          Left join adressen as s2 on (s1.entsorger = s2.id )
          Left join abfaelle as a1 on (b.abfall = a1.id )
          Left join anfallorte as a2 on (b.anfallort = a2.id )
          where b.id > 0 
          order by " . $sorter;
		echo "<br><br><br><br><br><br>sql: ", $sql, "<br>";
		if ($this->ares = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function statusok($id, $status, $benutzer, $zeit) {
		$status = 0;
		$sql = "Update " . $this->tab. " 
		set status = '$status',
		benutzer  = '$benutzer'
		where id = '$id' and
		((zeitstempel is NULL) or (zeitstempel = '$zeit'))";
		#echo $sql;
		if ($res = $this->db->repl ( $sql )) {
		return (TRUE);
		}
		return (FALSE);
	}
}

?>
 