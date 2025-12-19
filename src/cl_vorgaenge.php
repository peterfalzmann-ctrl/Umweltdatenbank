<?php
require_once ('dbzugriff.php');
class cl_vorgaenge {
	function __construct() {
		$this->db = new dbzugriff ();
		$this->dbvb = $this->db->connect ();
		$this->tab = 'vorgaenge';
	}
	function Suche($u, $o, $w, $sorter) {
		$sql = "SELECT   v.id as 'id',
				             date_format(v.datum2,'%d.%m.%Y') as 'datum', 
				             v.nachweisnur as 'nwnr',
				             v.sammelentsorgung as 'se',
				             v.entsorgungsnachweis as 'enw',
				             v.gefaehrlich as 'gef',
				             v.kosttrans as 'kosttrans',
				             v.menge as 'menge',  
				             e.nachweisnr as 'enwnr',
				             v.nachweisnur as 'kennz',
				             v.abfall as 'anr',
				             a.intbez as 'abfall',  
			                v.status as 'status',
				             v.benutzer,
				             date_format(v.zeitstempel, '%d.%m.%Y') as 'adatum',
				             v.zeitstempel as 'zeit'
          FROM " . $this->tab . " as v  
          left join entsorgungsnachweise as e on (v.entsorgungsnachweis = e.id)	
          left join abfaelle as a on (v.abfall = a.id) " . $w . $sorter . " Limit $u, $o";
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
		#echo "<br><br><br><br><br><br><br>", $sql, "<br>";
		if ($this->vsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function neu($benutzer) {
		$datum = date ( 'Y-m-d' );
		$sql = "Insert into " . $this->tab . "(datum2, gefaehrlich, benutzer, kostenent, kosttrans, kostsonstig, kosterst, verwertbeseit)
				    Values ('$datum', '0',  '$benutzer', NULL, NULL, NULL, NULL, NULL)";
		#echo "<br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			// Erfolgreich angelegt, jetzt die neue Nr ermitteln
			$this->neuenr = $this->db->letzteid ();
			return (true);
		}
	}
	function neueschlacke ($Pdatum2, $Pmenge, $Pabfall, $Pentsorgung, $Psammel, $Paort, $Pnachweisnur, 
				              $Perzeuger, $Pentsorger, $Pbefoerderer, $Pvwb, $PUser) {
		$menge = str_replace(',','.',$Pmenge);
		$datum = date ( 'Y-m-d' );
		$sql = "Insert into " . $this->tab . "(datum2, menge,abfall,entsorgungsnachweis, sammelentsorgung,anfallorte,nachweisnur,erzeuger, entsorger, befoerderer, verwertbeseit, benutzer,status )
		Values ('$Pdatum2', '$menge', '$Pabfall', '$Pentsorgung', '$Psammel', '$Paort', '$Pnachweisnur', '$Perzeuger', '$Pentsorger', '$Pbefoerderer', '$Pvwb', '$PUser',0 )";
		#echo "<br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			// Erfolgreich angelegt, jetzt die neue Nr ermitteln
			$this->neuenr = $this->db->letzteid ();
			return (true);
		}
	}
	function upschlacke ($id, $menge, $abfall, $user, $Pzeit) {
		$menge =str_replace(',', '.', $menge);
		$sql = "Update vorgaenge 
		         set menge = '$menge',
		             abfall = '$abfall',
		             benutzer = '$user'
         		where id = '$id' and
		            ((zeitstempel is NULL) or (zeitstempel = '$Pzeit'))";
		#
		#echo $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function uebernehmeNW($id, $nwnr, $user) {
		$sql = "Update vorgaenge as v, entsorgungsnachweise as s, abfaelle as a
				      set v.entsorgungsnachweis = s.id,
				          v.sammelentsorgung = if(s.nachweisart='Sammelentsorgung',1,0),
				          v.erzeuger = s.erzeuger ,
				          v.gefaehrlich = 1,
				          v.entsorger = s.entsorger,
				          v.abfall = s.abfall,
				          v.befoerderer = s.befoerderer,
				          v.anfallorte = s.anfallort,
				          v.benutzer = '$user',
				          v.verwertbeseit = a.verwertbeseit
				       where v.id = '$id' and s.id = '$nwnr' and a.id = s.abfall";
		#echo $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function uebernehmeabf($id, $abfall, $status, $user) {
		$sql = "Update vorgaenge as v, abfaelle as a
		set v.sammelentsorgung = 1,
		    v.entsorgungsnachweis = 0,
		    v.anfallorte = 0,
		    v.erzeuger = 6,
		    v.befoerderer = 0,
		    v.status = '$status',
		    v.abfall = '$abfall',
		    v.verwertbeseit = a.verwertbeseit,
		    v.gefaehrlich = 0,
		    v.benutzer = '$user'
		where v.id = '$id' 
		  and a.id = '$abfall' ";
		#echo $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function statusok($id, $status, $benutzer, $zeit) {
		$status = 0;
		$sql = "Update vorgaenge 
		set status = '$status',
		benutzer  = '$benutzer'
		where id = '$id' and
		((zeitstempel is NULL) or (zeitstempel = '$zeit'))";
		// cho $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function aendern($Pid, $Pdatum, $Pmenge, $Perzeuger, $Pabfall, $Pnr, $Pnwart, $Pbsnr, $Pbem, $Paort, $Pent, $Pbef, $Pkent, $Pktransp, $Pksonst, $Pkerst, $Pstatus, $PUser, $Pzeit, $Pvwb) {
		$Pstatus = 0;
		$kstat = 0;
		$kopfstat = 0;
		$Pkent = str_replace(',', '.', $Pkent);
		$Pktransp = str_replace(',', '.', $Pktransp);
		$Pksonst = str_replace(',', '.', $Pksonst);
		$Pkerst = str_replace(',', '.', $Pkerst);
		if (($Pmenge == '' ) or ($Pmenge == NULL) ) {
			$Pmenge = NULL;
		}
		if (($Pkent == '') or ($Pkent == NULL) ){
			$Pkent = 'NULL';
		}
		if (($Pktransp == '') or ($Pktransp == NULL) ){
			$Pktransp = 'NULL';
		}
		if (($Pksonst == '') or ($Pksonst == NULL) ){
			$Pksonst = 'NULL';
		}
		if (($Pkerst == '') or ($Pkerst == NULL) ){
			$Pkerst = 'NULL';
		}
		if (($Pkent == 'NULL') or ($Pktransp == 'NULL')  or ( $Pksonst == 'NULL') or ($Pkerst== 'NULL') ) {
			// einer der Kostenwerte wurde nicht geseetzt, == der Status ist mindestens gelb
			$kstat = 1;
		}
		if ( empty($Pdatum) or empty($Pnr) or empty($Pbsnr) or empty($Paort)  or empty($Pbef) ) {
			#echo "Hallo", $Pdatum, "--", $Pnr, "---", $Pbsnr, "---", $Paort, "---", $Pbef, '---';
			$kopfstat = 2;
		}
		$Pstatus = max ($kstat, $kopfstat);
		if ($Pnr == '') {
			$Pnr = 0;
		}
			
		$sql = "Update vorgaenge
				    set datum2 = '$Pdatum',
				        menge = '$Pmenge',
				        entsorgungsnachweis = '$Pnr',
				        sammelentsorgung = '$Pnwart',
				        nachweisnur = '$Pbsnr',
				        bemerkungen = '$Pbem',
				        verwertbeseit = '$Pvwb', 
				        anfallorte = '$Paort',
				        abfall = '$Pabfall',
				        erzeuger = '$Perzeuger', 
				        entsorger = '$Pent',
				        befoerderer = '$Pbef',
				        kostenent = if('$Pkent'   = 'NULL', NULL, '$Pkent'),
				        kosttrans = if('$Pktransp' = 'NULL', NULL, '$Pktransp'),
				        kostsonstig = if('$Pksonst'  = 'NULL', NULL, '$Pksonst'),
				        kosterst = if('$Pkerst'   = 'NULL', NULL, '$Pkerst'),
				        status = '$Pstatus',
				        benutzer  = '$PUser' 
		         where id = '$Pid' and
		         ((zeitstempel is NULL) or (zeitstempel = '$Pzeit'))";
		#echo $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function Anzahl() {
		$sql = $this->sql2;
		$res = $this->db->senden ( $sql );
		$row = $res->fetch_assoc ();
		$this->Anzahl = $row ['Anzahl'];
		return ($this->Anzahl);
	}
	function loeschen($id, $zeit) {
		$sql = "delete from " . $this->tab . " where id = '$id' and ((zeitstempel is NULL) or (zeitstempel = '$zeit' ) )  ";
    #echo "<br><br><br><br><br><br><br>", $sql, "<br>";
		if ($this->lbres = $this->dbvb->query ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function Sucheid($id) {
		$sql = "SELECT   v.id as 'id',
				              date_format(v.datum2,'%d.%m.%Y') as 'datum', 
				             v.nachweisnur as 'nwnr',
				             v.sammelentsorgung as 'se',
				             v.entsorgungsnachweis as 'enw',
			                 v.gefaehrlich as 'gef',
				             v.abfall as 'anr',
				             v.verwertbeseit as 'vwb',
				             v.erzeuger as 'erznr',
				             v.befoerderer as 'befnr', 
				             v.anfallorte as 'aortnr',
				             v.bemerkungen as 'bem', 
				             v.entsorger as 'entsnr',
				             v.kostenent as 'kent', 
				             v.kosttrans as 'ktrans', 
				             v.kostsonstig as 'ksonst', 
				             v.kosterst as 'kerst', 
				             v.menge as 'menge',  
			                 v.status as 'status',
				             v.benutzer,
				             v.zeitstempel as 'zeit'
          FROM " . $this->tab . " as v  
           where v.id = '$id'";
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
		#echo "sql: ", $sql, "<br>";
		if ($this->idsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
}

?>