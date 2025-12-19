<?php
require_once ('dbzugriff.php');
class cl_betreiber {
	function __construct() {
		$this->db = new dbzugriff ();
		$this->dbvb = $this->db->connect ();
		$this->tab = 'betreiber';
	}
	function Suche($w) {
		$sql = "SELECT   nr as 'nr', 
				             name as 'name',
				             postfach as 'postfach',
								     plz as 'plz',
				             ort as 'ort',
				             bundesland as 'bland',
				             benutzer as 'benutzer',
				             zeitstempel as 'zeit'
          FROM " . $this->tab . " " . $w;
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
		#echo "sql: ", $sql, "<br>";
		if ($this->vsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function aendern ($nr, $name, $pfach, $plz, $ort, $bland, $benutzer, $zeit) {
		$sql = "Update " . $this->tab . " 
				    set name = '$name',
				        postfach = '$pfach',
								plz = '$plz',
				        ort = '$ort',
				        bundesland = '$bland',
				        benutzer = '$benutzer'
				    where nr = '$nr' and
				     ((zeitstempel is Null) or (zeitstempel = '$zeit') )";
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
		#echo "sql: ", $sql, "<br>";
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

}
?>
