<?php
require_once ('dbzugriff.php');
require_once ('funktionen.php');
require_once ('meine_daten.php');
class cl_struktur {
	function __construct() {
		$this->db = new dbzugriff ();
		$this->dbvb = $this->db->connect ();
	}
	function alleanlagen() {
		$sql = "SELECT   a.id as 'id', a.bezeichnung as 'bez', a.anlnr as 'anr', a.anlagenart as 'aart'
          FROM anlagen as a where 1 order by id asc ";
		if ($this->anlagenres = $this->db->senden ( $sql )) {
			return (true);
		}
		return (FALSE);
	}
	function unteranlagen($Anlagenid) {
		$sql = "SELECT  s.anlage as 'uanlage', s.ueberanlage as 'anlage', a.bezeichnung as 'bez', a.anlnr as 'anr', a.anlagenart as 'aart'
          FROM anlagenstruktur as s
          left join anlagen as a on s.anlage = a.id
			 where s.ueberanlage = '$Anlagenid'	order by s.anlage * 1 asc";
		if ($this->unterres = $this->db->senden ( $sql )) {
			$this->row = $this->unterres;
			return (true);
		}
		return (FALSE);
	}
	function ueberanlagen($Anlagenid) {
		$sql = "SELECT  s.anlage, s.ueberanlage, a.bezeichnung
		FROM anlagenstruktur as s
		left join anlagen as a on s.ueberanlage = a.id
		where s.anlage = '$Anlagenid'	order by s.ueberanlage * 1 asc";
		if ($this->ueberres = $this->db->senden ( $sql )) {
			return (true);
		}
		return (FALSE);
	}
	function letzteStufe ($Anlagenid) {
		$this->AnzahlinStufe = 0;
		$sql = "SELECT  count(*) as 'Anzahl'
	           FROM anlagenstruktur as s
        		  where s.ueberanlage = '$Anlagenid'	";
		if ($res = $this->db->senden ( $sql )) {
			$row = $res->fetch_assoc();
			if ($row['Anzahl'] > 0) {
				$this->AnzahlinStufe = $row['Anzahl'];
				return(false);
			}
			return (true);
		}
		return (true);
	}
}
?>