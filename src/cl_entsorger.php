<?php
require_once ('dbzugriff.php');
class cl_entsorger {
	function __construct() {
		$this->db = new dbzugriff ();
		$this->dbvb = $this->db->connect ();
		$this->tab = 'entsorger';
	}
	function Suche($u, $o, $w, $sorter) {
		$sql = "SELECT     e.id as 'id',
				             e.entsorger as 'entsorger', 
				             e.nummer  as 'nr',
				             e.zertifikat as 'zertifikat',
				             date_format(e.gueltig, '%d.%m.%Y') as 'gueltig',
				             e.esa  as 'esa',
				             e.status as 'status',
                     e.zeitstempel as 'zeit',
				             a.name as 'name'				             
          FROM " . $this->tab . " as e left join adressen as a on (e.entsorger = a.id)" . $w . $sorter . " Limit $u, $o";
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
		#echo "sql: ", $sql, "<br>";
		if ($this->vsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function Sucheid($id) {
		$sql = "SELECT   e.id as 'id',
				             a.name as 'name',
				             a.atyp as 'typ',
				             e.entsorger as 'entsorger',
				             e.nummer  as 'nr',
				             e.zertifikat as 'zertifikat',
				             date_format(e.gueltig,'%d.%m.%Y') as 'gueltig',
				             e.esa  as 'esa',
				             e.status as 'status',
				             e.zeitstempel as 'zeit'
          FROM " . $this->tab . " as e 
		      left join adressen as a on (e.entsorger = a.id)
          where e.id = '$id'  		";
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
		// echo "sql: ", $sql, "<br>";
		if ($this->idsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function neu($benutzer) {
		$sql = "Insert into " . $this->tab . "(nummer, zertifikat, esa, benutzer, status)
		Values ('NEU', '_NEU__', '___  NEU ANGEGELGT ____', '$benutzer',2)";
		#echo "<br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			// Erfolgreich angelegt, jetzt die neue Nr ermitteln
			$this->neuenr = $this->db->letzteid ();
			$sql = "Update " . $this->tab . " set entsorger = '$this->neuenr' where id = '$this->neuenr'";
			$res = $this->db->repl($sql);
			$sql = "Insert into adressen (id, atyp, status) values ('$this->neuenr', 1, 2)";
			$res = $this->db->repl ($sql);
			return (true);
		}
	}
	function statusok($id, $status, $benutzer, $zeit) {
		$status = 0;
		$sql = "Update entsorger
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
	function aendern($id, $nr, $zert, $guelt, $esa, $status, $benutzer, $zeit) {
		$status = 0;
		if ($status == 2) {
			$status = 1;
		}
		$sql = "Update entsorger
		set nummer = '$nr',
		zertifikat = '$zert',
		gueltig = '$guelt',
		esa = '$esa',
		status = '$status',
		benutzer  = '$benutzer'
		where id = '$id' and
		((zeitstempel is NULL) or (zeitstempel = '$zeit'))";
		#echo $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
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
	function Anzahl() {
		$sql = $this->sql2;
		#echo $sql;
		$res = $this->db->senden ( $sql );
		$row = $res->fetch_assoc ();
		$this->Anzahl = $row ['Anzahl'];
		return ($this->Anzahl);
	}
	function holealle() {
		$sql = "SELECT   e.id as 'id',
				             a.name as 'name',
				             a.ort as 'ort'
          FROM " . $this->tab . " as e 
				  left join adressen as a on (e.entsorger = a.id)  
				  where e.id > 0 
          order by a.name asc ";
		// echo $sql;
		if ($this->ares = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holeverfahren($id) {
		$sql = "SELECT   id as 'id',
				             bezeichnung as 'bez'
          FROM verfahren where id = '$id'";
		// ho $sql;
		if ($this->avres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holealleverfahren() {
		$sql = "SELECT  id as 'id',
		                bezeichnung as 'bez'
		        FROM verfahren 
				    where 1
		        order by id asc";
		if ($this->verfares = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function neueszert ($id, $datum, $datei, $benutzer, $ext) {
		$sql = "Insert into entzertifikate (id, datum, name, benutzer)
		values ('$id', '$datum', '$datei','$benutzer')";
		// cho $sql;
		if ($res = $this->db->repl ( $sql )) {
			$this->letztepos = $this->db->letzteid ();
			$intname = $id . '-' . $this->letztepos . '.' . $ext;
			// cho $intname, "-", $id, "-", $this->letztepos, '-', $ext;
			$sql = "Update entzertifikate
			set intname = '$intname'
			where id = '$id'
			and pos = '$this->letztepos'";
			// cho $sql;
			$this->intname = $intname;
			$res = $this->db->repl ( $sql );
			return (TRUE);
		} else {
			return (FALSE);
		}
	}
	function holezertifikate($id) {
		$sql = "SELECT id as 'id',
		              pos as 'pos',
		              datum as 'datum',
		              name as 'name',
		              intname as 'intname',
		              bezeichnung as 'bez',
		              benutzer as 'benutzer',
		              zeitstempel as 'zeit'
		        FROM entzertifikate where id = '$id' order by pos asc ";
	#	echo $sql;
		if ($this->rdoku = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function aenderezert($id, $pos, $bez, $zeit, $benutzer) {
		$sql = "Update entzertifikate
		Set bezeichnung = '$bez',
		benutzer = '$benutzer'
		where id = '$id'
		and pos = '$pos'
		and ((zeitstempel is NULL) or (zeitstempel = '$zeit'))";
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function loeschezert($id, $pos, $zeit, $benutzer) {
		$sql = "Delete from entzertifikate
		where id  = '$id'
		and pos = '$pos'
		and ((zeitstempel is NULL) or (zeitstempel = '$zeit'))";
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function bildvorschau($bildname) {
		$bildext = '.jpg'; // nur jpg-Bilder zulässig
		$bildordner = './zert/';
		$vorsordner = 'vorschau/';
		$vskuerzel = 'tn_';
		$vsext = '.jpg';
		$breite = 25;
		$linkzd = $bildordner . $bildname; // hier liegt das Originalbild
	#	echo $linkzd;
		$pos = strrpos ( $bildname, '.' ) + 1; // Position des Punktes
		$dateiextension = strtolower ( substr ( $bildname, $pos ) ); // Extension der Originaldatei ermitteln
		$dateistamm = substr ( $bildname, 0, $pos - 1 ); // Dateiname ohne Extension
		$vsbild = $vskuerzel . $dateistamm . $vsext;
		if (! file_exists ( $bildordner . $bildname )) {
			$this->breite = 25;
			$this->bildlink = '';
			$this->vsbild = $vsbild = 'gifs/notfound.jpg';
			;
		} else {
			switch ($dateiextension) {
				case ('pdf') :
					$vsbild = 'gifs/pdf.jpg';
					$this->breite = $breite;
					break;
				case ('doc') :
				case ('docx') :
					$vsbild = 'gifs/word.jpg';
					$this->breite = $breite;
					break;
				case ('xls') :
				case ('xlsx') :
					$vsbild = 'gifs/excel.jpg';
					$this->breite = $breite;
					break;
				case ('jpg') :
					if (! file_exists ( $vorsordner . $vsbild )) {
						bildverkleinern ( $bildname, $bildordner, $vorsordner, 450 ); // das Orignailbild verkleinern und als Thumbnail im entsprechenden Ornder ablegen
					}
					$this->breite = 25;
					$vsbild = $vorsordner . $vskuerzel . $vsbild;
					break;
				default :
					$vsbild = 'gifs/hammer1b.gif';
					$this->breite = $breite;
					break;
			}
			$this->bildlink = $linkzd;
			$this->vsbild = $vsbild;
		}
		
		return (true);
	}
}

?>