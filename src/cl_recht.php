<?php
require_once ('dbzugriff.php');
class cl_recht {
  function __construct() {
    $this->db = new dbzugriff ();
    $this->dbvb = $this->db->connect ();
    $this->tab = 'recht';
  }
  function Suche($u, $o, $w, $sorter) {
    $sql = "SELECT   r.nr  as 'nr',
				             r.kategorie as 'kategorie',
				             r.recht as 'recht',
				             r.typ as 'typ',
				             r.bemerkung as 'bem',
		                 r.benutzer as 'benutzer',
		                 r.zeitstempel as 'zeit'
          FROM " . $this->tab . " as r 
          " . $w . $sorter . " Limit $u, $o";
    // DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
    #echo "sql: ", $sql, "<br>";
    if ($this->vsuche = $this->db->senden ( $sql )) {
      return (TRUE);
    }
    return (FALSE);
  }
  function aendern ($nr, $kat, $recht, $typ, $bem, $benutzer, $zeit) {
    $sql = "Update " . $this->tab . "
				    set kategorie = '$kat',
				        recht = '$recht',
				        typ   = '$typ',
				        bemerkung = '$bem',
		            benutzer = '$benutzer'
          where nr = '$nr' and 
          (( zeitstempel is NULL) or (zeitstempel = '$zeit')) ";
    #echo "sql: ", $sql, "<br>";
    if ($res = $this->db->repl ( $sql )) {
      return (TRUE);
    }
    return (FALSE);
  }
  function neuesRecht($benutzer) {
    $sql = "Insert into " . $this->tab . "(kategorie, recht, typ, bemerkung, benutzer) 
	                   values (0,0,0,'__neuer Datensatz __', '$benutzer')";
    // cho "sql: ", $sql, "<br>";
    if ($res = $this->db->repl ( $sql )) {
      $this->neuenr = $this->db->letzteid();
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
  function sqlausf ( $sql ) {
  	if ($this->ressql = $this->db->senden ( $sql )) {
  		return (TRUE);
  	}
  	return (FALSE);
  }
  function rrloeschenok ($nr) {
    // kann dieses Recht gelöscht werden
  	$sql = "Select count(*) as 'Anzahl' from dokumente where recht = '$nr' ";
  	#echo $sql;
  	$res = $this->db->senden ( $sql );
    $row = $res->fetch_assoc ();
    if ($row['Anzahl'] > 0) {
    	return (false);
    }
    return (true);
  }
  function rgloeschenok ($nr) {
    ## kann diese Rechtsgrundlage gelöscht werden
    $sql = "Select count(*) as 'Anzahl' from recht where recht = '$nr' ";
    $res = $this->db->senden ( $sql );
    $row = $res->fetch_assoc ();
    if ($row['Anzahl'] > 0) {
      return (false);
    }
    return (true);
  }
  function rtloeschenok ($nr) {
    ## kann dieser Typ gelöscht werden
  	$sql = "Select count(*) as 'Anzahl' from recht where typ = '$nr' ";
  	$res = $this->db->senden ( $sql );
  	$row = $res->fetch_assoc ();
  	if ($row['Anzahl'] > 0) {
  		return (false);
  	}
  	return (true);
  }
}
?>
