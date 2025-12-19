<?php
require_once ('dbzugriff.php');
class cl_abfaelle {
	function __construct() {
		$this->db = new dbzugriff ();
		$this->dbvb = $this->db->connect ();
		$this->tab = 'abfaelle';
	}
	function Suche($u, $o, $w, $sorter) {
		$sql = "SELECT   id as 'id',
				             intbez as 'intbez', 
				             avv  as 'avv',
				             beseitigung  as 'bes',
				             massnahmen  as 'mass',
				             verwertbeseit as 'vwb',
			               status as 'status',
				             benutzer,
				             zeitstempel as 'zeit'
          FROM " . $this->tab . " " . $w . $sorter . " Limit $u, $o";
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
	#echo "<br><br><br><br><br><br>", $sql, "<br>";
		if ($this->vsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function neu ($benutzer) {
		$sql = "Insert into " . $this->tab . "(intbez, benutzer, status)
				    Values ('___  NEU ANGEGELGT ____', '$benutzer', 2)";
		echo "<br><br><br><br>", $sql;
		if ($res = $this->db->repl($sql) ) {
			  // Erfolgreich angelegt, jetzt die neue Nr ermitteln
			  $this->neuenr = $this->db->letzteid();
			  return (true);
		}
	}
	function statusok($id, $status, $benutzer, $zeit) {
		$status = 0;
		$sql = "Update abfaelle 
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
	function aendern($id, $avv, $bez, $vwb, $benutzer, $zeit, $status) {
		if ($status == 2) {
			$status = 1;
		}
		$sql = "Update abfaelle 
				    set avv = '$avv',
				        intbez = '$bez', 
				        verwertbeseit = '$vwb', 
				        status = '$status',
				        benutzer  = '$benutzer' 
		         where id = '$id' and
		         ((zeitstempel is NULL) or (zeitstempel = '$zeit'))";
	#	echo $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function loeschesatz ($id, $zeit) {
		$sql = "delete from abfaelle
		        where id = '$id' and
		        ((zeitstempel is NULL) or (zeitstempel = '$zeit'))";
		echo $sql;
		if ($res = $this->db->repl ( $sql )) {
		  return (TRUE);
   	}
	  return (FALSE);
	}
	function loeschenok ($id) {
		$sql = "Select count(*) as 'anzahl' from vorgaenge where abfall = '$id'";
		#echo $sql;
		if ($res = $this->db->senden ($sql)) {
			$row = $res->fetch_assoc ();
			$anz = $row['anzahl']; 
			if ($anz > 0) {
				return (false);
			} else {
			  return (true);
			}
		}
		return (false);
	}
	function Anzahl() {
		$sql = $this->sql2;
		$res = $this->db->senden ( $sql );
		$row = $res->fetch_assoc ();
		$this->Anzahl = $row ['Anzahl'];
		return ($this->Anzahl);
	}
	function loeschen($zeit, $benutzer) {
		$sql = "delete from " . $this->tab . "  ";
		// cho $sql;
		if ($this->lbres = $this->dbvb->query ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function Sucheid($id) {
		$sql = "SELECT   id as 'id',
				             intbez as 'intbez',
				             avv  as 'avv',
				             beseitigung  as 'bes',
				             massnahmen  as 'mass',
				             verwertbeseit as 'vwb',
				             status as 'status',
				             benutzer,
				             zeitstempel as 'zeit'
          FROM " . $this->tab . " where id = '$id'";
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
		//echo "sql: ", $sql, "<br>";
		if ($this->idsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holealle() {
		$sql = "SELECT   id as 'id',
				             intbez as 'intbez',
				             avv as 'avv'
          FROM " . $this->tab . " where 1 order by intbez asc ";
		if ($this->ares = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holealleavv() {
		$sql = "Select id, avv, bezeichnung as 'bez'
		from avv
		where 1 order by avv asc";
		if ($this->avv = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function Sucheavv($u, $o, $w, $sorter) {
		$sql = "SELECT   id as 'id',
				           bezeichnung as 'bez',
				           avv  as 'avv'
          FROM avv " . $w . $sorter . " Limit $u, $o";
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
		#echo "<br><br><br><br><br><br>", $sql, "<br>";
		if ($this->avvsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holealleungef() {
		$sql = "Select id, avv, intbez as 'bez'
		from abfaelle
		where !(avv like '%*%') order by avv asc";
		if ($this->ungavv = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holeschlacke() {
		$sql = "Select id, avv, intbez
		from abfaelle
		where intbez like '%Schlacke%'order by avv asc";
		if ($this->ares = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holeschlackegranuliert () {
		$sql = "Select id, avv, intbez
		from abfaelle
		where intbez like '%Schlacke, granu%'order by avv asc";
		if ($this->ares = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holeavv($id) {
		$sql = "Select id, avv, bezeichnung as 'bez'
				    from avv
				    where avv = '$id'";
		if ($this->avvsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	
}

?>