<?php
require_once ('dbzugriff.php');
class cl_gebinde {
	function __construct() {
		$this->db = new dbzugriff ();
		$this->dbvb = $this->db->connect ();
		$this->tab = 'tab_gebinde';
	}
	function Suche($u, $o, $w, $sorter) {
		$sql = "SELECT     id as 'id',
				             gebinde as 'gebinde',
				             menge as 'menge',
				             einheit as 'einheit',
				             benutzer as 'benutzer',
				             zeitstempel as 'zeit'
          FROM " . $this->tab . " " . $w . $sorter . " Limit $u, $o";
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
		// cho "sql: ", $sql, "<br>";
		if ($this->vsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function suchegebinde($id) {
		$sql = "SELECT     id as 'id',
				             gebinde as 'gebinde',
				             menge as 'menge',
				             einheit as 'einheit'
          FROM " . $this->tab . " where id = '$id' ";
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
		// cho "sql: ", $sql, "<br>";
		if ($this->sgebinde = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function gebindevorhanden($menge, $einheit, $gebinde) {
		$menge = str_replace ( ",", ".", $menge );
		$sql = "SELECT count(*) as 'Anzahl'
          FROM " . $this->tab . " where gebinde = '$gebinde' and einheit = '$einheit' and menge = '$menge' ";
		#echo "<br><br><br><br>sql: ", $sql, "<br>";
		if ($res = $this->db->senden ( $sql )) {
			$row = $res->fetch_assoc ();
			if ($row ['Anzahl'] > 0) {
				return (FALSE);
			}
		}
		return (TRUE);
	}
	function sucheeinheit() {
		$sql = "SELECT einheit as 'einheit'
          FROM " . $this->tab . " where einheit <> ' ' group by einheit ";
		// cho "<br><br><br><br><br>", $sql;
		if ($this->seinheit = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function suchegebindename($geb) {
		$sql = "SELECT     id as 'id',
				             gebinde as 'gebinde',
				             menge as 'menge',
				             einheit as 'einheit'
          FROM " . $this->tab . " where gebinde = '$geb' order by menge asc ";
		if ($this->sgebname = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function neuerSatz($PUser, $gebinde, $menge, $einheit) {
		$menge = str_replace ( ",", ".", $menge );
		$sql = "Insert into " . $this->tab . " (gebinde, menge, einheit, benutzer) Values ('$gebinde', '$menge', '$einheit', '$PUser')";
		// cho "<br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function Anzahl() {
		$sql = $this->sql2;
		$res = $this->db->senden ( $sql );
		#echo $sql, "<br>";
		$row = $res->fetch_assoc ();
		$this->Anzahl = $row ['Anzahl'];
		return ($this->Anzahl);
	}
	function allegebinde() {
		$sql = "SELECT     id as 'id',
				             gebinde as 'gebinde',
				             menge as 'menge',
				             einheit as 'einheit',
				             benutzer as 'benutzer'
          FROM " . $this->tab . " where 1 group by gebinde order by gebinde";
		if ($this->sallegebinde = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function suchegebindemenge($geb, $menge) {
		$sql = "SELECT     id as 'id',
				             gebinde as 'gebinde'
          FROM " . $this->tab . " where 1 group by gebinde order by gebinde";
		if ($res = $this->db->senden ( $sql )) {
			$i = 0;
			while ( $row = $res->fetch_assoc () ) {
				if ($i == $geb) {
					$gebinde = $row ['gebinde'];
				}
				$i ++;
			}
			// echo "das Gebinde lautet: ",$sql, " ", $geb, "-->", $gebinde;
			// Jetzt wissen wir um welches Gebinde es sich handelt, jetzt ermitteln wir die Einheit mittels der übergebenen Variablen
			$sql = "SELECT  id as 'id',
				             gebinde as 'gebinde',
		   		          menge as 'menge'
                 FROM " . $this->tab . " where gebinde = '$gebinde' order by menge";
			// cho $sql, "Menge: ", $menge;
			if ($res = $this->db->senden ( $sql )) {
				$i = 0;
				while ( $row = $res->fetch_assoc () ) {
					if ($i == $menge) {
						$gebid = $row ['id'];
					}
					$i ++;
				}
			}
			$this->gebinde = $gebid;
			return (TRUE);
		}
		return (FALSE);
	}
	function suchegebindeindex($index) {
		$sql = "SELECT     id as 'id',
				             gebinde as 'gebinde'
          FROM " . $this->tab . " where id = '$index'";
		if ($res = $this->db->senden ( $sql )) {
			$row = $res->fetch_assoc ();
			$gebinde = $row ['gebinde'];
		}
		
		$sql = "SELECT     id as 'id',
				             gebinde as 'gebinde'
          FROM " . $this->tab . " where 1 group by gebinde order by gebinde";
		if ($res = $this->db->senden ( $sql )) {
			$i = 0;
			$gebindeindex = $index;
			while ( $row = $res->fetch_assoc () ) {
				if ($gebinde == $row ['gebinde']) {
					$gebindeindex = $i;
				}
				$i ++;
			}
			// Jetzt wissen wir um welches Gebinde es sich handelt, jetzt ermitteln wir die Einheit mittels der übergebenen Variablen
			$sql = "SELECT  id as 'id',
				             gebinde as 'gebinde',
		   		          menge as 'menge',
					          einheit as 'einheit'
                 FROM " . $this->tab . " where gebinde = '$gebinde' order by menge";
			// cho $sql;
			if ($res = $this->db->senden ( $sql )) {
				$i = 0;
				$menge = 0;
				$einheit = '';
				while ( $row = $res->fetch_assoc () ) {
					if ($index == $row ['id']) {
						$menge = $i;
						$einheit = $row ['einheit'];
					}
					$i ++;
				}
			}
			$this->gebindeindex = $gebindeindex;
			$this->mengenindex = $menge;
			$this->gebindeeinheit = $einheit;
			return (TRUE);
		}
		return (FALSE);
	}
	function sqlausf($sql) {
		// cho $sql;
		if ($this->ressql = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function updgebinde ($Pid, $Pgebinde, $Peinheit, $Pmenge, $PUser, $Pzeit) {
		$Pmenge = str_replace ( ",", ".", $Pmenge );
		$sql = "Update tab_gebinde 
		         set gebinde = '$Pgebinde', 
		             einheit = '$Peinheit',
		             menge = '$Pmenge',
		             benutzer = '$PUser'
         		where id = '$Pid' and
						( (zeitstempel is NULL) or (zeitstempel = '$Pzeit') )";
		#echo "<br><br><br><br><br><br><br><br>", $sql;
		$this->Meldung = 'Gebinde wurde geaendert';
		#if ($this->ridsuche = $this->db->repl ( $sql )) {
		#	return (TRUE);
		#}
		return (True);
	}
}
?>
