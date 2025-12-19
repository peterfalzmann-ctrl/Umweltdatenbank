<?php
require_once ('dbzugriff.php');
class cl_dokumente {
	function __construct() {
		$this->db = new dbzugriff ();
		$this->dbvb = $this->db->connect ();
		$this->tab = 'anlagen';
	}
	function alledokumente() {
		$sql = "SELECT id as 'id',
			        datum as 'datumsql',
			        date_format(datum, '%d.%m.%Y') as 'datum',
			        date_format(datwvl, '%d.%m.%Y') as 'datwvl',
					name as 'name',
					intname as 'intname',
					bezeichnung as 'bez',
					beschreibung as 'bes',
				    recht as 'recht',
					benutzer as 'benutzer',
					zeitstempel as 'zeit'
		        FROM dokumente 
		        where 1
				order by id desc ";
		if ($this->rdoku = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function Anzahl($bed) {
		$sql = "Select count(*) as 'Anzahl'
	          from dokumente " . $bed . " ";
		if ($res = $this->db->repl ( $sql )) {
			$row = $res->fetch_assoc ();
			
			return ($row ['Anzahl']);
		}
		return (0);
	}
	function suchedokumente($unten, $oben, $bed, $sorter) {
		$sql = "SELECT id as 'id',
			        datum as 'datumsql',
			        date_format(datum, '%d.%m.%Y') as 'datum',
			        date_format(datwvl, '%d.%m.%Y') as 'datwvl',
					name as 'name',
					intname as 'intname',
					bezeichnung as 'bez',
					beschreibung as 'bes',
				    recht as 'recht',
					benutzer as 'benutzer',
				  date_format(zeitstempel, '%d.%m.%Y') as 'lae',
					zeitstempel as 'zeit'
		        FROM dokumente " . $bed . $sorter . " Limit $unten, $oben";
		;
		#echo "<br><br>",$sql;
		if ($this->rdoku = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function findedokurechte($unten, $oben, $bed, $sorter, $id) {
		$sql = "Select d.id, date_format(d.datum, '%d.%m.%Y') as 'datum',
			        date_format(d.datwvl, '%d.%m.%Y') as 'datwvl',
				     d.datum as 'datumsql',
				     d.recht, 
				     if(a.anlage is NULL,0,1) as 'ok', 
				     k.kategorie, 
				     g.grundlage, 
				     t.typ, 
				     r.bemerkung,
			        d.name,
			        d.intname,
			        d.bezeichnung as 'bez',
					  d.beschreibung as 'bes',
				     a.zeitstempel as 'zeit'
            from dokumente as d
				left join anlagendoku as a on a.anlage = '$id' and d.id = a.dok
				left join recht as r on d.recht  = r.nr 
				left join rkategorie as k on r.kategorie = k.nr
				left join rgrundlage as g on r.recht = g.nr
				left join rtyp as t on r.typ = t.nr
				" . $bed . $sorter . " Limit $unten, $oben";
		// cho "<br><br><br><br><br><br><br><br><br><br><br><br>",$sql;
		if ($this->rdoku = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function anzahldokurechte($bed, $id) {
		$sql = "Select count(*) as 'Anzahl'
		from dokumente as d
		left join anlagendoku as a on a.anlage = '$id' and d.id = a.dok
		left join recht as r on d.recht  = r.nr
		left join rkategorie as k on r.kategorie = k.nr
		left join rgrundlage as g on r.recht = g.nr
		left join rtyp as t on r.typ = t.nr
		" . $bed;
		// cho "<br><br><br><br><br><br><br><br><br><br><br><br>",$sql;
		if ($this->resanzahl = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function alledokumente2($id) {
		$sql = "Select id as 'id',
			        datum as 'datumsql',
			        date_format(datum, '%d.%m.%Y') as 'datum',
			        date_format(datwvl, '%d.%m.%Y') as 'datwvl',
					name as 'name',
					intname as 'intname',
					bezeichnung as 'bez',
					beschreibung as 'bes',
				    recht as 'recht',
					benutzer as 'benutzer',
					zeitstempel as 'zeit'
				from dokumente as d
		        where d.id not in (Select dok from anlagendoku where anlage = '$id')
	         	order by id";
		if ($this->rdoku = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function neuedoku($datum, $datei, $benutzer, $ext) {
		$sql = "Insert into dokumente (datum, datumanlage, name, benutzer, benutzeranlage)
                	values ('$datum', '$datum', '$datei','$benutzer', '$benutzer')";
		if ($res = $this->db->repl ( $sql )) {
			$this->letzteid = $this->db->letzteid ();
			$intname = $this->letzteid . '.' . $ext;
			$sql = "Update dokumente
		             set intname = '$intname'
		           where id = '$this->letzteid' ";
			$this->intname = $intname;
			$res = $this->db->repl ( $sql );
			return (TRUE);
		} else {
			return (FALSE);
		}
	}
	function holedokumente($id) {
		$sql = "SELECT id as 'id',
					pos as 'pos',
					datum as 'datumsql',
					date_format(datum, '%d.%m.%Y') as 'datum',
					date_format(datwvl, '%d.%m.%Y') as 'datwvl',
					name as 'name',
					intname as 'intname',
					bezeichnung as 'bez',
					benutzer as 'benutzer',
					zeitstempel as 'zeit'
			   FROM dokumente where id = '$id' order by pos asc ";
		// cho
		// $sql;
		if ($this->rdoku = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holedokument($id) {
		$sql = "SELECT id as 'id',
					bezeichnung as 'bez',
					benutzer as 'benutzer',
					zeitstempel as 'zeit'
				FROM dokumente
				where id = '$id'";
		// cho
		// $sql;
		if ($this->edoku = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function aenderedoku($id, $bes, $recht, $dat, $zeit, $benutzer) {
		$sql = "Update dokumente
		Set beschreibung = '$bes',
		    recht = '$recht',
			datum = '$dat',
			benutzer = '$benutzer'
		   where id = '$id'
  		    and ((zeitstempel is NULL) or (zeitstempel = '$zeit'))";
		#echo $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function aenderedoku2($id, $bez, $zeit, $benutzer) {
		$sql = "Update dokumente
				Set bezeichnung = '$bez',
					benutzer = '$benutzer'
				where id = '$id'
				and ((zeitstempel is NULL) or (zeitstempel = '$zeit'))";
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function loeschedoku($id, $zeit, $benutzer) {
		$sql = "Delete from dokumente
            	where id  = '$id'
				and ((zeitstempel is NULL) or (zeitstempel = '$zeit'))";
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function bildvorschau($bildname) {
		$bildext = '.jpg'; // nur
		                   // jpg-Bilder
		                   // zulässig
		$bildordner = 'doku/';
		$vorsordner = 'vorschau/';
		$vskuerzel = 'tn_';
		$vsext = '.jpg';
		$breite = 25;
		$linkzd = $bildordner . $bildname; // hier
		                                   // liegt
		                                   // das
		                                   // Originalbild
		
		$pos = strrpos ( $bildname, '.' ) + 1; // Position
		                                       // des
		                                       // Punktes
		$dateiextension = strtolower ( substr ( $bildname, $pos ) ); // Extension
		                                                             // der
		                                                             // Originaldatei
		                                                             // ermitteln
		$dateistamm = substr ( $bildname, 0, $pos - 1 ); // Dateiname
		                                                 // ohne
		                                                 // Extension
		$vsbild = $dateistamm . $vsext;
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
						bildverkleinern ( $bildname, $bildordner, $vorsordner, 450 ); // das
							                                                              // Orignailbild
							                                                              // verkleinern
							                                                              // und
							                                                              // als
							                                                              // Thumbnail
							                                                              // im
							                                                              // entsprechenden
							                                                              // Ornder
							                                                              // ablegen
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