<?php
require_once ('dbzugriff.php');
class cl_sachverst {
	function __construct() {
		$this->db = new dbzugriff ();
		$this->dbvb = $this->db->connect ();
		$this->tab = 'tab_sachverst';
	}
	function Suche($u, $o, $w, $sorter) {
		$sql = "SELECT     nr as 'nr',
				             name as 'name',
				             land as 'land',
				             notruf as 'notruf',
				             ap as 'ap',
				             tel as 'tel',
				             plz as 'plz',
				             ort as 'ort'
          FROM " . $this->tab . " " . $w . $sorter . " Limit $u, $o";
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
		#echo "sql: ", $sql, "<br>";
		if ($this->vsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function Sucheid($nr) {
		$sql = "SELECT     nr as 'nr',
				             name as 'name',
				             land as 'land',
				             strasse as 'strasse',
				             plz as 'plz',
				             ort as 'ort',
				             ap as 'ap',
				             email as 'email',
				             notruf as 'notruf',
				             tel as 'tel',
				             benutzer as 'benutzer',
				             date_format(zeitstempel,'%d.%m.%Y %H:%i:%s') as 'lbearb',
			 	             zeitstempel as 'zeit'
          FROM " . $this->tab . " where nr = '$nr' ";
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
		#echo "sql: ", $sql, "<br>";
		if ($this->rnrsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function aendern25 ($nr, $name, $ap, $plz, $ort, $strasse, $land, $email, $notruf, $tel,  $PUser, $Pzeit) {
		$sql = "Update " . $this->tab . "
		set name = '$name',
		    ap = '$ap',
		    plz = '$plz',
		    ort = '$ort',
		    strasse = '$strasse',
		    land = '$land',
		    tel = '$tel',
		    email = '$email',
		    notruf = '$notruf',
		    benutzer  = '$PUser'
		where nr = '$nr' and
		((zeitstempel is NULL) or (zeitstempel = '$Pzeit'))";
		#echo "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function Anzahl() {
		$sql = $this->sql2;
		$res = $this->db->senden ( $sql );
		echo $sql, "<br>";
		$row = $res->fetch_assoc ();
		$this->Anzahl = $row ['Anzahl'];
		return ($this->Anzahl);
	}
	function allesachverst() {
		$sql = "SELECT   nr as 'nr',
				             name as 'name',
				             tel as 'tel',
				             ap as 'ap',
				             email as 'email',
				             plz,
				             ort,
				             land
          FROM " . $this->tab . " where 1 order by name";
		if ($this->sachsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function neuerSatz ($PUser) {
		$sql = "Insert into " . $this->tab . " (name, benutzer) Values ('__neuer Datensatz','$PUser')";
		#echo "<br><br><br><br><br><br>", $sql;
	   if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function sqlausf ( $sql ) {
	  if ($this->ressql = $this->db->senden ( $sql )) {
	  		return (TRUE);
	  }
	  return (FALSE);
	}
  
}
?>
