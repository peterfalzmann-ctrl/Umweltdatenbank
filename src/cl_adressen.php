<?php
require_once ('dbzugriff.php');
class cl_adressen {
	function __construct() {
		$this->db = new dbzugriff ();
		$this->dbvb = $this->db->connect ();
		$this->tab = 'adressen';
	}
	function holealle() {
		$sql = "SELECT   id as 'id',
				             name as 'name'
          FROM " . $this->tab . " where 1 order by name asc";
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
		// cho "sql: ", $sql, "<br>";
		if ($this->ares = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function Suche($u, $o, $w, $sorter) {
		$sql = "SELECT   id as 'id',
				             name as 'name',
				             strasse as 'strasse',
				             plz as 'plz',
				             ort as 'ort',
				             benutzer as 'benutzer',
				             zeitstempel as 'zeit',  
				             status as 'status',
				             atyp as 'typ'
          FROM " . $this->tab . " " . $w . $sorter . " Limit $u, $o";
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
		// cho "sql: ", $sql, "<br>";
		if ($this->vsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function Sucheid($id) {
		$sql = "SELECT   id as 'id',
				             name as 'name',
				             ansprechpartner as 'ap',
				             strasse as 'strasse',
				             plz as 'plz',
				             ort as 'ort',
				             tel as 'tel1',
				             tel2 as 'tel2',
				             fax as 'fax',
				             email as 'email',
				             atyp as 'typ',
								     benutzer as 'benutzer',
				             zeitstempel as 'zeit',  
				             status as 'status'
				
          FROM " . $this->tab . " where id = '$id'";
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
		// cho "sql: ", $sql, "<br>";
		if ($this->idres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function statusok($id, $status, $benutzer, $zeit) {
		$status = 0;
		$sql = "Update adressen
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
	function isttyp($tab, $feld, $id) {
		$sql = "SELECT count(*) as 'anz'
            FROM " . $tab . "
		        where " . $feld . " = '$id' ";
		# echo "sql: ", $sql, "<br>";
		if ($res = $this->db->senden ( $sql )) {
			$row = $res->fetch_assoc ();
			if ($row ['anz'] > 0) {
				return (TRUE);
			}
		}
		return (FALSE);
	}
	function neuertyp($tab, $feld, $id, $benutzer) {
		$sql = "Insert into " . $tab . " (" . $feld . ", benutzer) values ('$id', '$benutzer')";
	#	echo "sql: ", $sql, "<br>";
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function aendern($id, $name, $ap, $tel1, $tel2, $fax, $email, $plz, $ort, $str, $typ, $PUser, $status) {
		if ($status == 2) {
			$status = 1;
		}
		$sql = "Update adressen
				    set name= '$name',
				        ansprechpartner = '$ap',
				        strasse = '$str',
				        plz = '$plz',
				        ort = '$ort',
				        tel = '$tel1',
				        tel2 = '$tel2',
				        fax = '$fax',
				        email = '$email',
				        status = '$status',
				        atyp = '$typ'
				     where id = '$id'";
		#echo $sql;
		if ($res = $this->db->repl ( $sql )) {
			switch ($typ) {
				case 0 : // noch keine Auswahl getroffen
					break;
				case 1 : // Entsorger
					if (!$this->isttyp ( 'entsorger', 'entsorger', $id )) {
						// dieser Entsorger existiert noch nicht 
						if ($this->neuertyp ( 'entsorger', 'entsorger', $id, $PUser )) {
						}
					}
					break;
				case 2 : // Beförderer
					if (!$this->isttyp ( 'befoerderer', 'befoerderer', $id )) {
					// dieser Beförderer existiert noch nicht 
						if ($this->neuertyp ( 'befoerderer', 'befoerderer', $id, $PUser )) {
						}
					}
					break;
				case 3 : // Erzeuger
					if (!$this->isttyp ( 'erzeuger', 'erzeuger', $id )) {
						// dieser Erzeuger existiert noch nicht 
						if ($this->neuertyp ( 'erzeuger', 'erzeuger', $id, $PUser )) {
						}
					}
					break;
			}
			return (TRUE);
		}
		return (FALSE);
	}
	function alleerzeuger() {
		$sql = "Select e.id,
				           e.erzeuger as 'eid',
				           e.erznr as 'erznr',
				           a.name
				    from erzeuger as e
				    Left join adressen as a on (e.erzeuger = a.id )
				    where e.id > 0 order by a.name asc";
		if ($this->aeres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function alleentsorger() {
		$sql = "Select e.id,
				           e.entsorger as 'eid',
				           e.nummer as 'nr',
				           a.name,
				           a.ort,
				           a.strasse as 'str' 
				    from entsorger as e
				    Left join adressen as a on (e.entsorger = a.id )
				    where e.id > 0 order by a.name asc";
		if ($this->aentres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function entsorgerdeponie() {
		$sql = "Select e.id,
				           e.entsorger as 'eid',
				           e.nummer as 'nr',
				           a.name,
				           a.ort,
				           a.strasse as 'str'
				    from entsorger as e
				    Left join adressen as a on (e.entsorger = a.id )
				    where e.id > 0 order by a.name asc";
		if ($this->aentres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holeadr($id) {
		$sql = "SELECT   id as 'id',
				             name as 'name',
				             strasse as 'strasse',
				             plz as 'plz',
				             ort as 'ort',
				             ansprechpartner as 'ap',
				             tel as 'tel1', 
				             tel2 as 'tel2', 
				             fax as 'fax', 
				             email as 'email',
			            	 benutzer as 'benutzer',
				             zeitstempel as 'zeit',  
				             status as 'status',
				             atyp as 'typ'
          FROM " . $this->tab . " where id = '$id'";
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
		// cho "sql: ", $sql, "<br>";
		if ($this->adrres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function allebef() {
		$sql = "Select e.id,
				           e.befoerderer as 'bid',
				           e.nummer as 'nr',
				           a.name,
				           a.ort,
				           a.strasse as 'str' 
				
				    from befoerderer as e
				    Left join adressen as a on (e.befoerderer = a.id )
				    where e.id > 0 order by a.name asc";
		if ($this->befres = $this->db->senden ( $sql )) {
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
		$sql = "Delete from  " . $this->tab . "  
		where id = '$id' and
		((zeitstempel is NULL) or (zeitstempel = '$zeit'))";
		// echo "<br><br><br><br><br><br><br>",$sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function neu($id, $benutzer) {
		$sql = "Insert into " . $this->tab . "(id, name, benutzer, status)
		Values ('$id', '___  NEU ANGEGELGT ____', '$benutzer',2)";
		#echo "<br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			// Erfolgreich angelegt, jetzt die neue Nr ermitteln
			$this->neuenr = $this->db->letzteid ();
			return (true);
		}
	}
	function neu2($benutzer) {
		$sql = "Insert into " . $this->tab . "(name, benutzer, status)
		Values ('___  NEU ANGEGELGT ____', '$benutzer',2)";
		#echo "<br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			// Erfolgreich angelegt, jetzt die neue Nr ermitteln
			$this->neuenr = $this->db->letzteid ();
			return (true);
		}
	}
}

?>