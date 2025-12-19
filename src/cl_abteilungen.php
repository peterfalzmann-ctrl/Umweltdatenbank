<?php
require_once ('dbzugriff.php');
class cl_abteilungen {
	function __construct() {
		$this->db = new dbzugriff ();
		$this->dbvb = $this->db->connect ();
		$this->tab = 'abteilungen';
	}
	function alleabt() {
		// alle Abteilungen
		$sql = "select nr, abt, abtleiter
				    from tab_abteilungen 
				    where 1
				    order by abt";
		if ($this->aabtres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function alleinstandhalter() {
		// alle Abteilungen
		$sql = "select nr, abt, abtleiter
				    from tab_abteilungen
				    where abt in ('PWTS', 'PWTE')
				    order by abt";
		if ($this->aabtres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function alleabteilungen() {
		// alle Abteilungen
		$sql = "select nr, abt, bezeichnung
				    from tab_abteilungen
				    where nr <> 13
				    order by abt";
		if ($this->aabtres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	
	function findeabt($abt) {
		$sql = "Select nr, abt, abtleiter, vorname, nachname, festnetz, mobil, email, benutzer, zeitstempel 
		        from tab_abteilungen 
		        where nr = '$abt'";
		#echo $sql;
		if ($this->abtres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function findeabtnr ($nr) {
		$sql = "Select nr, abt, abtleiter, vorname, nachname, festnetz, mobil, email, benutzer, zeitstempel
					from tab_abteilungen
					where nr = '$nr'";
		#echo $sql;
		if ($this->abtres = $this->db->senden ( $sql )) {
		return (TRUE);
	}
	return (FALSE);
	}
	function suche () {
		// alle Abteilungen
		$sql = "select nr, abt, abtleiter, nachname, vorname, festnetz, mobil, email 
				    from tab_abteilungen
				    where 1
				    order by abt";
		if ($this->aabtres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function update ($nr, $abteilung, $abtleiter, $festnetz, $mobil, $email, $PUser, $Pzeit) {
		$sql = "Update tab_abteilungen 
		          set abt = '$abteilung', 
		              abtleiter = '$abtleiter', 
		              festnetz = '$festnetz', 
		              mobil = '$mobil', 
		              email = '$email', 
		              benutzer = '$PUser' 
		          where nr = '$nr' and ((zeitstempel is NULL) or (zeitstempel = '$Pzeit'))";
		#echo "<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function loeschenok ($abtnr) {
		$sql = "Select count(*) as 'anzahl' 
				  from stoffdatenabteilungen
				   where abt = '$abtnr'";
		$loeschen = TRUE;
		#echo "<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->senden ($sql)) {
			$row = $res->fetch_assoc();
			if ($row['anzahl'] > 0) {
				$loeschen = false;
			}
		} else {
			$loeschen = FALSE;
		}
		if ($abtnr == 13) {
			$loeschen = FALSE;
		}
		return ($loeschen);
	}
	function sqlausf ( $sql ) {
		if ($this->ressql = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function Anzahl() {
		$sql = $this->sql2;
		$res = $this->db->senden ( $sql );
		// cho $sql, "<br>";
		$row = $res->fetch_assoc ();
		$this->Anzahl = $row ['Anzahl'];
		return ($this->Anzahl);
	}
}

?>