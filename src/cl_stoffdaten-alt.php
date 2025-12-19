<?php
require_once ('dbzugriff.php');
class cl_stoffdaten {
	function __construct() {
		$this->db = new dbzugriff ();
		$this->dbvb = $this->db->connect ();
		$this->tab = 'stoffdatenkomponenten';
		$this->tab = 'stoffdaten';
	}
	function Suche($u, $o, $w, $sorter, $abteilungssuche) {
		$sql = "SELECT   s.id as 'id',
				             s.name as 'name',
				             s.materialnr as 'matnr',
				             s.bez as 'bez',
				             s.wgk as 'wgk',
				             s.lagerklasse as 'lagerklasse',
				             s.lieferant as 'lieferant',
				             s.liefnr as 'liefnr',
				             s.unnr,
				             s.standsdb as 'sdb',
				             s.standba as 'ba',
				             if(s.aktiv=1,'ja','nein') as 'aktiv',
				             s.zeitstempel as zeit
          FROM " . $this->tab . " as s ";
		if ($abteilungssuche == TRUE) {
			$sql = $sql . " 
	              left join abtgefstoff as ag on s.id = ag.gefstoff
		           left join abteilungen as ab on ab.nr = ag.abt  ";
		}
		if ($u == 'x' and $o == 'x') {
			$sql = $sql . $w . $sorter;
		} else {
			$sql = $sql . $w . $sorter . " Limit $u, $o";
		}
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
		#echo "<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>sql: ", $sql, "<br>";
		if ($this->vsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function Sucheid($id) {
		$sql = "SELECT   s.id as 'id',
					s.name as 'name',
					s.wgk as 'wgk',
					s.notruf as 'notruf',
					s.lagerklasse as 'lagerklasse',
					s.lieferant as 'lieferant',
					s.liefnr as 'liefnr',
					s.unnr as 'unnr',
					#date_format(datenblatt,'%d.%m.%Y') as 'dbl',
					#date_format(erstelldatum,'%d.%m.%Y') as 'erst',
					s.benutzer as 'benutzer',
					s.status,
					s.standsdb as 'dsdb',
					s.standba as 'dba',
					s.verwsdb as 'vsdb',
					s.verwbetrieb as 'vbetr',
					s.bemerkungen as 'bem',
					s.bez as 'sapbez',
					s.materialnr as 'matnr',
					s.geloescht as 'geloescht',
					s.aktiv,
					s.benutzerinaktiv,
					date_format(s.datuminaktiv,'%d.%m.%Y %H:%i:%s') as 'dinaktiv',
					date_format(s.zeitstempel,'%d.%m.%Y %H:%i:%s') as 'lbearb',
					s.zeitstempel as 'zeit'
				FROM stoffdaten as s
				where s.id = '$id' and s.geloescht = 0";
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
		// cho "sql: ", $sql, "<br>";
		if ($this->idsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function BAdruckenOK($Pid) {
		// es wird geprüft ob alle Felder gefüllt sind die für das drucken der BA nötig sind
		// 1. alle Felder der Stammtabelle sind gefüllt
		$sql = "Select s.id,
		               if(s.notruf > '',1,0) as 'notruf',
		               if(s.wgk > '',1,0) as 'wgk',
		               if(s.lieferant > '',1,0) as 'lieferant',
		               if(s.liefnr > 0,1,0) as 'liefnr',
		               if(s.lagerklasse > '',1,0) as 'lagerklasse',
		               if(s.unnr > '',1,0) as 'unnr',
		               if(s.verwsdb > '',1,0) as 'verwsdb',
		               if(s.verwbetrieb > '',1,0) as 'verwbetrieb',
		               if(s.standsdb > '00.00.0000',1,0) as 'standsdb',
		               if(s.standba > '00.00.0000',1,0) as 'standba',
		               if (h.hsatz is NULL,0,1) as 'hsaetze',
		               if (p.hsatz is NULL,0,1) as 'psaetze',
		               if (g.hsatz is NULL,0,1) as 'gefkz',
		               if (c.cas is NULL,0,1) as 'cas',
		               if (i.lfdnr is NULL,0,1) as 'gi',
		               if (ss.schutz is NULL,0,1) as 'schutz',
		               if (sb.brand is NULL,0,1) as 'brand',
		               if (ab.abt is NULL,0,1) as 'abteilung'
		        from stoffdaten as s
		        left join stoffdatenhsaetze as h on s.id = h.stoffid
		        left join stoffdatenpsaetze as p on s.id = p.stoffid
		        left join stoffdatengefkz   as g on s.id = g.stoffid
		        left join stoffdatencas     as c on s.id = c.stoffid
		        left join stoffdatenkomponenten as i on s.id = i.id
		        left join stoffdatenschutz as ss on s.id = ss.stoffid
		        left join stoffdatenbrand  as sb on s.id = sb.stoffid
		        left join abtgefstoff  as ab on s.id = ab.gefstoff
		        where s.id = '$Pid'
		        group by s.id "; // hsaetze, psaetze, gefkz, cas, gi
		if ($this->baokres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holeghs($id) {
		$sql = "Select s.datei, s.bezeichnung as 'bez', s.prtdatei, if(p.hsatz is NULL,'','X') as 'h'
                from stoffdatengefkz as p
                left join saetzegefkz as s on s.nr = p.hsatz
                where p.stoffid = '$id'
                order by s.datei desc";
		if ($this->ghssuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holeabt($id) {
		$sql = "SELECT g.gefstoff, a.abt
					from abtgefstoff as g
					left join abteilungen as a on g.abt = a.nr
					where gefstoff = '$id'
					order by a.abt";
		if ($this->abtsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holeallehsaetze($id) {
		$sql = "Select s.nr, s.satz, s.bezeichnung as 'bez', if(h.hsatz is NULL,'','X') as 'h'
					from saetzeh as s
					left join stoffdatenhsaetze as h on s.nr = h.hsatz and h.stoffid = '$id'
					where h.stoffid = '$id'
					order by satz asc";
		if ($this->hssuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holehsaetze($id) {
		$sql = "Select h.satz, h.bezeichnung
					from stoffdatenhsaetze s
					left join saetzeh as h on s.hsatz = h.nr and s.stoffid = '$id'
					where s.stoffid = '$id'
					order by h.satz asc";
		if ($this->hssuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holepsaetze($id) {
		$sql = "Select h.satz, h.bezeichnung
		from stoffdatenpsaetze s
		left join saetzep as h on s.hsatz = h.nr and s.stoffid = '$id'
		where s.stoffid = '$id' and (h.satz < 'P300' or h.satz > 'P380')
		order by h.satz asc";
		if ($this->hssuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holeallepsaetze($id) {
		$sql = "Select h.satz, h.bezeichnung
		from stoffdatenpsaetze s
		left join saetzep as h on s.hsatz = h.nr and s.stoffid = '$id'
		where s.stoffid = '$id' 
		order by h.satz asc";
		if ($this->hssuche = $this->db->senden ( $sql )) {
		return (TRUE);
		}
		return (FALSE);
	}
	function holepsaetzeErsteHilfe($id) {
		$sql = "Select h.satz, h.bezeichnung
		from stoffdatenpsaetze s
		left join saetzep as h on s.hsatz = h.nr and s.stoffid = '$id'
		where s.stoffid = '$id' and h.satz >= 'P300' and h.satz <= 'P353'
		order by h.satz asc";
		if ($this->hssuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function hsaetzeentzuendbar ($id) {
		$sql = "Select count(*) as 'Anzahl'
	         	from stoffdatenhsaetze s
		         left join saetzeh as h on s.hsatz = h.nr and s.stoffid = '$id'
					where s.stoffid = '$id' and h.satz >= 'H220' and h.satz <= 'H228'
					order by h.satz asc";
		if ($this->hssuche = $this->db->senden ( $sql )) {
			if ($row = $this->hssuche->fetch_assoc()) {
				if ($row['Anzahl'] > 0 ) {
					return (TRUE);
				}
			}
		}
		return (FALSE);
	}
	function holepsaetzeBrand($id) {
		$sql = "Select h.satz, h.bezeichnung
		from stoffdatenpsaetze s
		left join saetzep as h on s.hsatz = h.nr and s.stoffid = '$id'
		where s.stoffid = '$id' and h.satz >= 'P360' and h.satz <= 'P380'
		order by h.satz asc";
		if ($this->hssuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holeeuhsaetze($id) {
		$sql = "Select h.satz
		from stoffdateneuhsaetze s
		left join saetzeeuh as h on s.hsatz = h.nr and s.stoffid = '$id'
		where s.stoffid = '$id'
		order by h.satz asc";
		if ($this->hssuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function neuerSatz() {
		$sql = "Insert into " . $this->tab . "(name, geloescht, status, aktiv, lieferant, liefnr, benutzer) values ('___Neu angelegter Stoff',0, 2, 1, '',0,'Falzmann')";
		#echo "<br><br><br><br><br><br><br><br>", $sql;
		if ($this->vsuche = $this->db->repl ( $sql )) {
			$this->letztenr = $this->db->letzteid ();
		#	echo "Letzte-Ne: ", $this->letztenr;
			return (TRUE);
		}
		return (FALSE);
	}
	function aendern1($id, $name, $bez, $einst, $wgk, $aggzs, $matnr, $status, $PUser, $Pzeit) {
		if ($status == 2) {
			$status = 1;
		}
		$sql = "Update stoffdaten
		set name = '$name',
		bez = '$bez',
		wgk = '$wgk',
		einstufung = '$einst',
		aggzs = '$aggzs',
		materialnr = '$matnr',
		status = '$status',
		benutzer  = '$PUser'
		where id = '$id' and
		((zeitstempel is NULL) or (zeitstempel = '$Pzeit'))";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	// if ($stoff->aendern1 ( $Pid, $Pname, $Pbez, $Pverw, $Pverwab, $Plief, $Pagber, $Pnotruf, $PUser, $Pzeit )) {
	function aendern10($id, $name, $vsdb, $dsdb, $vbetr, $dba, $liefnr, $notruf, $bem, $sapbez, $matnr, $lagerkl, $PUser, $Pzeit) {
		$sql = "Update stoffdaten
        		set name = '$name',
		            verwsdb = '$vsdb', 
		            verwbetrieb = '$vbetr',
		            standsdb = '$dsdb',
		            standba = '$dba', 
		            liefnr = '$liefnr',
		            lagerklasse = '$lagerkl',
		            bemerkungen = '$bem',
		            notruf = '$notruf',
		            bez = '$sapbez',
		            materialnr = '$matnr',
            		benutzer  = '$PUser'
						where id = '$id' and
						((zeitstempel is NULL) or (zeitstempel = '$Pzeit'))";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function aendern11($id, $aktiv, $PUser, $Pzeit) {
		$datumheute = date ( 'Y.m.d H:i:s' );
		$sql = "Update stoffdaten
		set aktiv = '$aktiv',
		datuminaktiv = '$datumheute',
		benutzerinaktiv = '$PUser',
		benutzer  = '$PUser'
		where id = '$id' and
		((zeitstempel is NULL) or (zeitstempel = '$Pzeit'))";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function aendern20($id, $einstufung, $einsgemv, $kennzele, $gefhin, $sihin, $PUser, $Pzeit) {
		$sql = "Update stoffdaten
		        set einstufung = '$einstufung',
		          einsgemv  = '$einsgemv',
		          kennzele  = '$kennzele',
		          gefhin    = '$gefhin',
		          sihin     = '$sihin',
		          benutzer  = '$PUser'
					where id = '$id' and
					((zeitstempel is NULL) or (zeitstempel = '$Pzeit'))";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function aendern30($id, $wgk, $unnr, $PUser, $Pzeit) {
		$sql = "Update stoffdaten
						set wgk   = '$wgk',
						    unnr = '$unnr',
							 benutzer  = '$PUser'
						where id = '$id' and
						((zeitstempel is NULL) or (zeitstempel = '$Pzeit'))";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function aendern40($id, $erstehilfe, $produktbes, $PUser, $Pzeit) {
		$sql = "Update stoffdaten
						set erstehilfe  = '$erstehilfe',
								produktbes  = '$produktbes',
								benutzer    = '$PUser'
						where id = '$id' and
						((zeitstempel is NULL) or (zeitstempel = '$Pzeit'))";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function loeschen($id, $benutzer, $zeit) {
		$sql = "Update stoffdaten
		        set geloescht = 1, benutzer = '$benutzer'
		        where id = '$id' and
		         (( zeitstempel is Null) or (zeitstempel = '$zeit'))";
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function aendern2($Pid, $Plkl, $Pstf, $Pvbf, $Pcasnr, $Punnr, $Pce, $Pdbl, $Pggvs, $Pziffbu, $Pkemmler, $Pabfall, $Preso, $Psensi, $Pschw, $PUser, $Pzeit) {
		$sql = "Update stoffdaten
	        	set 		lagerklasse = '$Plkl',
		stoerfall = '$Pstf',
		vbfgk = '$Pvbf',
		casnr = '$Pcasnr',
		unnr = '$Punnr',
		chemeigen = '$Pce',
		datenblatt = '$Pdbl',
		ggvs = '$Pggvs',
		ziffbu = '$Pziffbu',
		kemmler = '$Pkemmler',
		abfall = '$Pabfall',
		resorption = '$Preso',
    sensibil = '$Psensi',
		schwangersch = '$Pschw',
		benutzer  = '$PUser'
		where id = '$Pid' and
		((zeitstempel is NULL) or (zeitstempel = '$Pzeit'))";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function skaendern($id, $bez, $einst, $wgk, $konz, $kanz, $aggzs, $status, $PUser, $Pzeit) {
		if ($status == 2) {
			$status = 1;
		}
		$sql = "Update stoffdatenkomponenten
		set bez = '$bez',
		wgk = '$wgk',
		einstufung = '$einst',
		aggzs = '$aggzs',
		konz = '$konz',
		kanz = '$kanz',
		status = '$status',
		benutzer  = '$PUser'
		where id = '$id' and
		((zeitstempel is NULL) or (zeitstempel = '$Pzeit'))";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function sdbaendern($id, $lfdnr, $name, $anteil, $bem, $PUser, $Pzeit) {
		$sql = "Update stoffsdb
		set name = '$name',
		    anteil = '$anteil',
		    bemerkung = '$bem',
    		benutzer  = '$PUser'
		where stoffid = '$id' and lfdnr = '$lfdnr' and 
		((zeitstempel is NULL) or (zeitstempel = '$Pzeit'))";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function statusok($id, $status, $benutzer, $zeit) {
		$status = 0;
		$sql = "Update stoffdaten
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
	function Anzahl() {
		$sql = $this->sql2;
		// cho $sql;
		$res = $this->db->senden ( $sql );
		$row = $res->fetch_assoc ();
		$this->Anzahl = $row ['Anzahl'];
		return ($this->Anzahl);
	}
	function allestoffe() {
		$sql = "SELECT   id as 'id',
				             name as 'name',
				             bez as 'bez',
				             wgk as 'wgk'
				             
          FROM " . $this->tab . " where 1 order by name";
		// cho $sql;
		if ($this->stoffsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function suchestoffe($id) {
		$sql = "SELECT   id as 'id',
				             lfdnr as 'lfdnr',
				             name as 'name',
				             cas as 'cas',
				             benutzer,
				             zeitstempel as 'zeit'
          FROM stoffdatenkomponenten where id = '$id' order by lfdnr";
		// cho $sql;
		if ($this->ssres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function sucheschutz($id) {
		$sql = "SELECT t.id, t.bezeichnung
	           FROM stoffdatenschutz as s
	           left join tab_gef_schutz as t on t.id = s.schutz
	           where s.stoffid = '$id'";
		
		// cho $sql;
		if ($this->ssres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function suchecas($id) {
		$sql = " SELECT s.stoffid, s.lfdnr, s.cas as 'cas', t.name as 'name', t.ag1 as 'ag1', t.ag2 as 'ag2'
					FROM stoffdatencas as s
					left join tab_gef_inhalt as t on s.cas = t.cas
					where s.stoffid = '$id'";
		// cho $sql;
		if ($this->ssres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function sucheagw($id) {
		$sql = "SELECT s.stoffid, s.lfdnr, s.agw
		FROM stoffdatenagw as s
		where s.stoffid = '$id'";
		// cho $sql;
		if ($this->ssres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function suchekomponenten($id) {
		$sql = "SELECT  stoffid as 'sid',
		name as 'name',
		lfdnr as 'lfdnr',
		anteil as 'anteil',
		bemerkung as 'bem',
		benutzer,
		zeitstempel as 'zeit'
		FROM stoffsdb where stoffid = '$id' order by lfdnr";
		// cho $sql;
		if ($this->sdbres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holelfdnr($id) {
		$sql = "Select max(lfdnr) + 1 as 'nnr' from stoffdatenkomponenten where stoffid = '$id'";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->senden ( $sql )) {
			$row = $res->fetch_assoc ();
			$neuenr = $row ['nnr'];
			return ($neuenr);
		}
		return (FALSE);
	}
	function neuekomponente($id, $benutzer) {
		$nr = $this->holelfdnr ( $id );
		$sql = "Insert into stoffdatenkomponenten (stoffid, lfdnr, wgk, konz, aggzs, kanz, benutzer)
				       values ('$id','$nr','0', '100','',0,'$benutzer' )";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function sdbdoku($id, $datei, $benutzer) {
		$sql = "Insert into stoffdatendoku (id, name, datei, benutzer)
		values ('$id','$datei','$datei', '$benutzer' )";
		// cho $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function sdbdokuzaehlen($id) {
		$sql = "Select name, pos, count(*) as 'Anzahl' from 
		        stoffdatendoku 
		        where id = '$id' and geloescht = 0";
		// cho $sql;
		if ($res = $this->db->senden ( $sql )) {
			$row = $res->fetch_assoc ();
			$Anzahl = $row ['Anzahl'];
			$this->sdbname = $row ['name'];
			$this->sdbpos = $row ['pos'];
			return ($Anzahl);
		}
		return (0);
	}
	function sidablattloeschen($id, $pos, $PUser) {
		$sql = "Update stoffdatendoku
		       set geloescht = 1,
		       loebenutzer = '$PUser'
	          where id = '$id' and pos = '$pos'";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function neuesdbkomponente($id, $benutzer) {
		$sql = "Insert into stoffsdb (stoffid, name, anteil, bemerkung)
		values ('$id','','','')";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function sdbloesche($id, $lfdnr, $zeit) {
		$sql = "Delete from stoffsdb
		where stoffid = '$id' and lfdnr = '$lfdnr' 
		(( zeitstempel is Null) or (zeitstempel = '$zeit'))";
		// echo "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function loeschekomponente($id, $zeit) {
		$sql = "Delete from stoffdatenkomponenten 
		        where id = '$id' and 
		        (( zeitstempel is Null) or (zeitstempel = '$zeit'))";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holealle() {
		$sql = "SELECT   id as 'id',
				             name as 'bez'
          FROM " . $this->tab . " where 1 order by name";
		if ($this->ares = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function maxpos($nr) {
		$delta = 3;
		$sql = "SELECT max(pos) as 'maxipos'
            FROM anlagenstoffe  where anlage = '$nr'";
		// cho $sql;
		if ($stoffsuche = $this->db->senden ( $sql )) {
			$row2 = $stoffsuche->fetch_assoc ();
			return ($row2 ['maxipos'] + $delta);
		}
		return (1);
	}
	function holegfverhalten($id, $art) {
		$sql = "Select stoffid, art, bezeichnung
  			    from `gf_verhalten`
  			    where stoffid = '$id' and art = '$art'
  			    order by bezeichnung";
		// cho $sql;
		if ($this->gfres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holegfsym($id) {
		$sql = "Select stoffid, symbol
  	from `gf_stoff`
  	where stoffid = '$id'
  	order by symbol";
		// cho $sql;
		if ($this->gsres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holelieferant($nr) {
		$sql = "Select l.name, l.land, l.plz, l.ort, l.strasse, l.ap, l.tel, l.notruf, l.email
  	           from lieferanten as l
              where nr = '$nr'";
		// cho $sql;
		if ($this->lfres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holelieferanten() {
		$sql = "Select l.name, l.land, l.plz, l.ort, l.strasse, l.ap, l.tel, l.notruf, l.email
					from lieferanten as l
					where 1
					order by l.name";
		// cho $sql;
		if ($this->lfres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function allegfverh() {
		$sql = "Select id, art
  	from `tab_gf_verhalten`
  	where 1 group by art 
  	order by art";
		// cho $sql;
		if ($this->gfres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function gfverh($art) {
		$sql = "Select id, art, bezeichnung
  	from `tab_gf_verhalten`
  	where art = '$art' 
  	order by bezeichnung Limit 4";
		// cho $sql;
		if ($this->gfveres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function sqlausf ( $sql ) {
		echo $sql;
		if ($this->ressql = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function updateinhalt ($cas, $name, $ag1, $ag2, $PUser, $Pzeit) {
		$sql = "Update tab_gef_inhalt
		set 		name = '$name',
		   ag1 = '$ag1',
		   ag2 = '$ag2',
		   benutzer = '$PUser'
		where cas = '$cas' and
		((zeitstempel is NULL) or (zeitstempel = '$Pzeit'))";
		#echo "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
}

?>