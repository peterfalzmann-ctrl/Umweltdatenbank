<?php
require_once ('dbzugriff.php');
class cl_anfallorte {
	function __construct() {
		$this->db = new dbzugriff ();
		$this->dbvb = $this->db->connect ();
		$this->tab = 'anfallorte';
	}
	function Suche($u, $o, $w, $sorter) {
		$sql = "SELECT   o.id as 'id',
				           o.anfallort as 'anfallort',
				           o.benutzer as 'benutzer',
				           o.zeitstempel as 'zeit'
          FROM " . $this->tab . ' as o ' . 
		      $w . $sorter . " Limit $u, $o";
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
	#	echo "sql: ", $sql, "<br>";
		if ($this->vsuche = $this->db->senden ( $sql )) {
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
	function neuerSatz ($benutzer) {
		$sql = "Insert into anfallorte (anfallort, benutzer) values ('', '$benutzer')";
		#$this->sql = $sql;
		if ($res = $this->dbvb->query ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function loeschen($zeit, $benutzer) {
		$sql = "delete from " .
		$this->tab . "  ";
		// cho $sql;
		if ($this->lbres = $this->dbvb->query ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function aendereSatz ($id, $aort, $benutzer, $zeit) {
		$sql = "Update anfallorte 
				  Set anfallort = '$aort', benutzer = '$benutzer'
				  where id = '$id' and ((zeitstempel is NULL) or (zeitstempel = '$zeit') ) ";
		#echo $sql;
		if ($this->lbres = $this->dbvb->query ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function Sucheabfall($id) {
		$sql = "SELECT   o.id as 'id',
				           o.anfallort as 'anfallort',
			              o.benutzer as 'benutzer',
				           o.zeitstempel as 'zeit'
          FROM " . $this->tab . ' as o ' . "
	        where o.abfall = '$id' order by o.anfallort";   
		#echo "sql: ", $sql, "<br>";
		if ($this->abfres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holealle() {
		$sql = "SELECT   id as 'id',
				             anfallort as 'anfallort'
          FROM " . $this->tab . '' . "
	          where 1 order by anfallort asc";
		if ($this->ares = $this->db->senden ( $sql )) {
		return (TRUE);
		}
		return (FALSE);
	}
}

?>