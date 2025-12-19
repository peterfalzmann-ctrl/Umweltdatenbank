<?php
require_once ('dbzugriff.php');
class cl_stoffdaten {
	function __construct() {
		$this->db = new dbzugriff ();
		$this->dbvb = $this->db->connect ();
		$this->tab = 'stoffdatenkomponenten';
		$this->tab = 'stoffdaten';
	}
	function Suche($u, $o, $w, $sorter, $abteilungssuche = false, $materialsuche = false) {
		$gruppe = '';
		$sql = "SELECT   s.id as 'id',
				             s.name as 'name',
				             s.gefahrstoff as 'gefstoff',
				             s.erstehilfe as 'erstehilfe',
				             s.materialnr as 'matnr',
				             s.bez as 'bez',
				             s.wgk as 'wgk',
				             s.lagerklasse as 'lagerklasse',
				             s.lieferant as 'lieferant',
				             s.liefnr as 'liefnr',
				             s.unnr,
				             s.standsdb as 'sdb',
				             date_format(concat(substring(s.standsdb,7,4), substring(s.standsdb,4,2) , substring(s.standsdb,1,2)),'%Y.%m.%d') as 'standsdbsql',
				             if(s.aktiv=1,'ja','nein') as 'aktiv',
				             if(s.arbmed=1,'ja','nein') as 'arbmed',
				             s.aktiv as 'numaktiv',
				             if(s.gefahrstoff=1,'ja','nein') as 'gefstoff2',
				             if(s.feststoff='1','Flüssigkeit','Feststoff') as 'feststoff',
				             s.verwbetrieb as 'vbetr',
				             s.zeitstempel as zeit ";
		
		if ($abteilungssuche == TRUE) {
			$sql = $sql . " FROM " . $this->tab . " as s " . " left join stoffdatenabteilungen as ag on s.id = ag.gefstoff
		             left join tab_abteilungen as ab on ab.nr = ag.abt  ";
			$gruppe = " group by s.id";
		} else {
			if ($materialsuche == TRUE) {
				$sql = $sql . " From stoffdatensap as a " . " left join stoffdaten as s on a.stoffid = s.id";
				$gruppe = " group by s.id";
			} else {
				$sql = $sql . " FROM " . $this->tab . " as s ";
			}
		}
		if ($u == 'x' and $o == 'x') {
			$sql = $sql . $w . $gruppe . $sorter;
		} else {
			$sql = $sql . $w . $gruppe . $sorter . " Limit $u, $o";
		}
		// DATE_FORMAT(p.npruefung, '%m / %Y') as 'np'
		#echo "<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>sql: ", $sql, "<br>";
		$this->xsql = $sql;
		if ($this->vsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function Sucheid($id) {
		$sql = "SELECT   s.id as 'id',
					s.name as 'name',
					s.gefahrstoff as 'gefstoff',
					s.erstehilfe as 'erstehilfe',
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
					s.verwsdb as 'vsdb',
					s.verwbetrieb as 'vbetr',
					s.abemerkungen as 'abem',
					s.bemerkungen as 'bem',
					s.bemgefahr as 'bemgefahr',
					s.bemschutz as 'bemschutz',
					s.bemerstehilfe as 'bemerstehilfe',
					s.bemmensch as 'bemmensch',
					s.bemarbmed as 'bemarbmed',
					s.arbmed as 'arbmed',
					s.bez as 'sapbez',
					s.materialnr as 'matnr',
					s.geloescht as 'geloescht',
					s.dichte as 'dichte',
					s.feststoff as 'feststoff',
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
		               if(s.liefnr > 0,1,0) as 'liefnr',
		               if(s.lagerklasse > '',1,0) as 'lagerklasse',
		               if(s.unnr > '',1,0) as 'unnr',
		               if(s.standsdb > '',1,0) as 'standsdb',
		               if (h.hsatz is NULL,0,1) as 'hsaetze',
		               if (p.hsatz is NULL,0,1) as 'psaetze',
		               if (g.hsatz is NULL,0,1) as 'gefkz',
		               if (c.cas is NULL,0,1) as 'cas',
		               if (ss.schutz is NULL,0,1) as 'schutz',
		               if (sb.brand is NULL,0,1) as 'brand',
		               if (ab.abt is NULL,0,1) as 'abteilung'
		        from stoffdaten as s
		        left join stoffdatenhsaetze as h on s.id = h.stoffid
		        left join stoffdatenpsaetze as p on s.id = p.stoffid
		        left join stoffdatengefkz   as g on s.id = g.stoffid
		        left join stoffdatencas     as c on s.id = c.stoffid
		        left join stoffdatenschutz as ss on s.id = ss.stoffid
		        left join stoffdatenbrand  as sb on s.id = sb.stoffid
		        left join stoffdatenabteilungen  as ab on s.id = ab.gefstoff
		        where s.id = '$Pid'
		        group by s.id "; // hsaetze, psaetze, gefkz, cas, gi
		if ($this->baokres = $this->db->senden ( $sql )) {
			$barow = $this->baokres->fetch_assoc ();
			$this->abteilung = $barow ['abteilung'];
			$this->notruf = $barow ['notruf'];
			$this->wgk = $barow ['wgk'];
			$this->liefnr = $barow ['liefnr'];
			$this->lagerklasse = $barow ['lagerklasse'];
			$this->unnr = $barow ['unnr'];
			$this->standsdb = $barow ['standsdb'];
			$this->hsaetze = $barow ['hsaetze'];
			$this->psaetze = $barow ['psaetze'];
			$this->gefkz = $barow ['gefkz'];
			$this->cas = $barow ['cas'];
			$this->brand = $barow ['brand'];
			$this->schutz = $barow ['schutz'];
			$baok = $barow ['notruf'] + $barow ['wgk'] + $barow ['liefnr'] + $barow ['lagerklasse'] + $barow ['unnr'] + $barow ['standsdb'] + $barow ['hsaetze'] + $barow ['psaetze'] + $barow ['gefkz'] + $barow ['cas'] + $barow ['brand'] + $barow ['schutz'] + $barow ['abteilung'];
			if ($baok >= 13) {
				return (TRUE);
			}
		}
		return (FALSE);
	}
	function sucheanlagen ($Pid) {
		## Gefahrstoff wird übergeben und in den Anlagen (Tabelle: Anlagenstoffdaten und Anlagen
		$sql = "SELECT s.id, s.name, a1.id as 'aid', a1.anlnr as 'anr', a1.bezeichnung as 'bez'
              FROM stoffdaten as s
                left join anlagenstoffe as a on s.id = a.stoff
                left join anlagen as a1 on a.anlage = a1.id
              WHERE s.id = '$Pid'";
		if ($this->gefanlagenres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	
	function holeghs($id) {
		$sql = "Select s.datei, s.bezeichnung as 'bez', s.prtdatei, if(p.hsatz is NULL,'','X') as 'h'
                from stoffdatengefkz as p
                left join tab_saetzegefkz as s on s.nr = p.hsatz
                where p.stoffid = '$id'
                order by s.datei desc";
		if ($this->ghssuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holegebote($id) {
		$sql = "Select s.datei, s.bezeichnung as 'bez', s.prtdatei, if(p.hsatz is NULL,'','X') as 'h'
		from stoffdatengebot as p
		left join tab_saetzegebot as s on s.nr = p.hsatz
		where p.stoffid = '$id'
		order by s.datei desc";
		if ($this->gebotssuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holealleghs() {
		$sql = "Select bezeichnung as 'bez', nr
					from tab_saetzegefkz
					where 1";
		if ($this->ghssuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (false);
	}
	function holeabt($id) {
		$sql = "SELECT g.gefstoff, a.abt
					from stoffdatenabteilungen as g
					left join tab_abteilungen as a on g.abt = a.nr
					where gefstoff = '$id'
					order by a.abt";
		if ($this->abtsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holeallehsaetze($id) {
		$sql = "Select s.nr, s.satz, s.bezeichnung as 'bez', if(h.hsatz is NULL,'','X') as 'h'
					from tab_saetzeh as s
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
					left join tab_saetzeh as h on s.hsatz = h.nr and s.stoffid = '$id'
					where s.stoffid = '$id'
					order by h.satz asc";
		if ($this->hssuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function H280($id) {
		$sql = "Select count(*) as 'Anzahl'
		from stoffdatenhsaetze as s
		left join tab_saetzeh as h on s.hsatz = h.nr
		where s.stoffid = '$id' and h.satz = 'H280'";
		// cho $sql;
		if ($res = $this->db->senden ( $sql )) {
			if ($row = $res->fetch_assoc ()) {
				if ($row ['Anzahl'] > 0) {
					return (true);
				}
			}
		}
		return (FALSE);
	}
	function holepsaetze($id) {
		$sql = "Select h.satz, h.bezeichnung
		from stoffdatenpsaetze s
		left join tab_saetzep as h on s.hsatz = h.nr and s.stoffid = '$id'
		where s.stoffid = '$id' and (h.satz < 'P300' or h.satz > 'P380') and (h.satz <> 'P284') and (h.satz <> 'P285') and (h.erstehilfe <> 9)
		order by h.satz asc";
		if ($this->hssuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holeallepsaetze($id) {
		$sql = "Select h.satz, h.bezeichnung
		from stoffdatenpsaetze s
		left join tab_saetzep as h on s.hsatz = h.nr and s.stoffid = '$id'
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
		left join tab_saetzep as h on s.hsatz = h.nr and s.stoffid = '$id'
		where s.stoffid = '$id' and h.satz >= 'P300' and h.satz <= 'P353' and h.erstehilfe <> 9";
		// cho $sql;
		if ($this->hssuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holepsaetzebestimmteErsteHilfe($id, $typ) {
		$sql = "Select count(*) as 'Anzahl'
		from stoffdatenpsaetze s
		left join tab_saetzep as h on s.hsatz = h.nr and s.stoffid = '$id'
		where s.stoffid = '$id' and h.erstehilfe = '$typ'";
		if ($res = $this->db->senden ( $sql )) {
			$row = $res->fetch_assoc ();
			return ($row ['Anzahl']);
		}
		return (0);
	}
	function holepsaetzeAtem($id) {
		$sql = "Select count(*) as 'Anzahl'
		from stoffdatenpsaetze s
		left join tab_saetzep as h on s.hsatz = h.nr and s.stoffid = '$id'
		where s.stoffid = '$id' and (h.satz = 'P284' or h.satz = 'P285')
		order by h.satz asc";
		if ($this->hssuche = $this->db->senden ( $sql )) {
			$res = $this->hssuche->fetch_assoc ();
			if ($res ['Anzahl'] > 0) {
				return (TRUE);
			}
		}
		return (FALSE);
	}
	function hsaetzeentzuendbar($id) {
		$sql = "Select count(*) as 'Anzahl'
	         	from stoffdatenhsaetze s
		         left join tab_saetzeh as h on s.hsatz = h.nr and s.stoffid = '$id'
					where s.stoffid = '$id' and ((h.satz >= 'H220' and h.satz <= 'H228') or (h.satz >= 'H270' and h.satz <= 'H272') )
					order by h.satz asc";
		if ($this->hssuche = $this->db->senden ( $sql )) {
			if ($row = $this->hssuche->fetch_assoc ()) {
				if ($row ['Anzahl'] > 0) {
					return (TRUE);
				}
			}
		}
		return (FALSE);
	}
	function holepsaetzeBrand($id) {
		$sql = "Select h.satz, h.bezeichnung
		from stoffdatenpsaetze s
		left join tab_saetzep as h on s.hsatz = h.nr and s.stoffid = '$id'
		where s.stoffid = '$id' and h.satz >= 'P360' and h.satz <= 'P380'
		order by h.satz asc";
		if ($this->hssuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holeeuhsaetze($id) {
		$sql = "Select h.satz, h.bezeichnung
		from stoffdateneuhsaetze s
		left join tab_saetzeeuh as h on s.hsatz = h.nr and s.stoffid = '$id'
		where s.stoffid = '$id'
		order by h.satz asc";
		if ($this->hssuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function neuerSatz() {
		$sql = "Insert into " . $this->tab . "(name, geloescht, status, aktiv, lieferant, liefnr, feststoff, benutzer) values ('___Neu angelegter Stoff',0, 2, 1, '',0,1,'Falzmann')";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($this->vsuche = $this->db->repl ( $sql )) {
			$this->letztenr = $this->db->letzteid ();
			// echo "Letzte-Ne: ", $this->letztenr;
			return (TRUE);
		}
		return (FALSE);
	}
	function gefstoffspeichern($id, $gefstoff, $benutzer, $zeit) {
		$sql = "Update stoffdaten
				  set gefahrstoff = '$gefstoff'
		        where id = '$id' and ((zeitstempel is NULL) or (zeitstempel = '$zeit'))";
		if ($res = $this->db->repl ( $sql )) {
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
	function aendern10($id, $name, $vsdb, $dsdb, $vbetr, $liefnr, $notruf, $lagerkl, $wgk, $unnr, $feststoff, $dichte, $bem, $PUser, $Pzeit) {
		$dichte = str_replace(',', '.', $dichte);
		if ($dichte == 0.00) {$dichte = 'NULL';}
		$sql = "Update stoffdaten
        		set name = '$name',
		            verwsdb = '$vsdb', 
		            verwbetrieb = '$vbetr',
		            standsdb = '$dsdb',
		            liefnr = '$liefnr',
		            feststoff= '$feststoff', 
		            dichte = $dichte, 
		            lagerklasse = '$lagerkl',
		            notruf = '$notruf',
		            abemerkungen = '$bem',
		            wgk   = '$wgk',
						unnr = '$unnr',
            		benutzer  = '$PUser'
						where id = '$id' and
						((zeitstempel is NULL) or (zeitstempel = '$Pzeit'))";
		#echo "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function aendernbem($id, $bem, $Pbemgefahr, $Pbemschutz, $Pbemerstehilfe, $Pbemmensch, $Pbemarbmed, $Parbmed, $PHilfe, $PUser, $Pzeit) {
		$sql = "Update stoffdaten
					set bemerkungen = '$bem',
					bemgefahr = '$Pbemgefahr',
					bemschutz = '$Pbemschutz',
					bemerstehilfe = '$Pbemerstehilfe',
					bemmensch = '$Pbemmensch',
					bemarbmed = '$Pbemarbmed',
					arbmed = '$Parbmed',
					erstehilfe = '$PHilfe',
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
		#echo "<br><br><br>", $sql;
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
	function allestoffe2($name) {
		$sql = "SELECT   id as 'id',
				             name as 'name',
				             bez as 'bez',
				             wgk as 'wgk'
				     
          FROM " . $this->tab . " where name like '%$name%' order by name";
		// cho $sql;
		if ($this->stoffsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function allesapmatnr() {
		$sql = "SELECT   d.id as 'id',
				           d.name as 'name',
				           d.bez as 'bez',
				           d.wgk as 'wgk',
				           s.matnr as 'sapmatnr',
				           s.lfdnr as 'lfdnr',
				           s.bezeichnung as 'sapbez',
				           s.gebinde as 'gebinde'
          FROM stoffdatensap as s
				left join stoffdaten as d on s.stoffid = d.id   
			 where 1 
			 order by s.matnr";
		// cho $sql;
		if ($this->stoffsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function suchestoffe($id) {
		$sql = "SELECT   c.stoffid as 'id',
				           c.lfdnr as 'lfdnr',
				           t.name as 'name',
				           c.cas as 'cas',
				           c.benutzer,
				           c.zeitstempel as 'zeit'
          FROM stoffdatencas as c 
          left join tab_gef_inhalt as t on c.cas = t.cas
          where stoffid = '$id' 
		    order by lfdnr";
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
	           where s.stoffid = '$id'
		        order by t.sorter";
		
		// cho $sql;
		if ($this->ssres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function suchecas($id) {
		$sql = " SELECT s.stoffid, s.lfdnr, s.cas as 'cas', t.name as 'name', t.ag1 as 'ag1', t.ag2 as 'ag2', s.zeitstempel as 'zeit'
					FROM stoffdatencas as s
					left join tab_gef_inhalt as t on s.cas = t.cas
					where s.stoffid = '$id'
		order by t.name asc";
		// cho $sql;
		if ($this->ssres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function suchesap($id) {
		$sql = " SELECT s.stoffid, s.lfdnr, s.matnr as 'matnr', s.bezeichnung as 'bez', s.gebinde as 'gebinde', 
		                s.benutzer as 'benutzer', s.zeitstempel as 'zeit'
		FROM stoffdatensap as s
		where s.stoffid = '$id'
		order by s.lfdnr desc";
		#echo $sql;
		#die;
		if ($this->sapres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function neuesapnr($id, $benutzer) {
		$sql = "Insert into stoffdatensap (stoffid, benutzer)
		values ('$id','$benutzer' )";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function loeschesapnr($id, $lfdnr, $zeit) {
		$sql = "Delete from stoffdatensap 
		        where stoffid = '$id' and lfdnr = '$lfdnr' and
		        ((zeitstempel is NULL) or (zeitstempel = '$zeit'))";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function aenderesap($id, $lfdnr, $matnr, $bez, $gebinde, $PUser, $Pzeit) {
		$sql = "Update stoffdatensap 
		set matnr = '$matnr',
		bezeichnung = '$bez',
		gebinde  = '$gebinde',
		benutzer = '$PUser'
		where stoffid = '$id' and lfdnr = '$lfdnr' and
		((zeitstempel is NULL) or (zeitstempel = '$Pzeit'))";
		$this->sql = $sql;
		// cho "<br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}

	function stoffsuche ($sucher, $id) {
		$sql = " SELECT s.stoffid, s.lfdnr, s.matnr as 'matnr', s.bezeichnung as 'bez', s.gebinde 
		FROM stoffdatensap as s
		where " . $sucher . " and s.lfdnr NOT IN
					 (
					  SELECT c.stoff
					  FROM anlagenstoffe as c
					  WHERE c.anlage = '$id' and s.stoffid = c.stoff ) 
		order by s.matnr";
		#echo $sql;
		if ($this->sapres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	
	function suchegi($sucher, $id) {
		$sql = "SELECT t.cas, t.name, t.ag1, t.ag2
              FROM tab_gef_inhalt as t
              WHERE " . $sucher . " and t.cas NOT IN
					 (
					  SELECT c.cas
					  FROM stoffdatencas as c
					  WHERE c.stoffid = '$id' )";
		// cho $sql;
		if ($this->ssres = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function neuecas($cas, $id, $benutzer) {
		$sql = "Insert into stoffdatencas (stoffid, cas, benutzer)
				       values ('$id','$cas','$benutzer' )";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function loeschecas($id, $lfdnr, $zeit) {
		$sql = "Delete from stoffdatencas
		where stoffid = '$id' and lfdnr = '$lfdnr' and
		(( zeitstempel is Null) or (zeitstempel = '$zeit'))";
		// echo "<br><br><br><br><br><br><br><br>", $sql;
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
	function sqlausf($sql) {
		#echo $sql;
		if ($this->ressql = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function updateinhalt($altcas, $cas, $name, $ag1, $ag2, $PUser, $Pzeit) {
		$sql = "Update tab_gef_inhalt
		        set name = '$name',
					   cas = '$cas', 
					   ag1 = '$ag1',
					   ag2 = '$ag2',
					   benutzer = '$PUser'
					where cas = '$altcas' and
					((zeitstempel is NULL) or (zeitstempel = '$Pzeit'))";
		$this->sql = $sql;
		// cho "<br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function casvorhanden($cas) {
		$sql = "Select count(*) as 'Anzahl' from stoffdatencas where cas = '$cas'";
		$this->casanzahl = 0;
		if ($res = $this->db->senden ( $sql )) {
			$row = $res->fetch_assoc ();
			$this->casanzahl = $row ['Anzahl'];
			return ($this->casanzahl);
		}
		return ($this->casanzahl);
	}
	function kopiereabteilungen($kopierevon, $kopierenach, $Puser) {
		$sql = "Insert into stoffdatenabteilungen (gefstoff, abt, benutzer)
		        Select '$kopierenach', abt, '$Puser'
		          from stoffdatenabteilungen
		          where gefstoff = '$kopierevon' ";
		// echo "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function kopierebrand($kopierevon, $kopierenach, $Puser) {
		$sql = "Insert into stoffdatenbrand (stoffid, brand, benutzer)
		Select '$kopierenach', brand, '$Puser'
		from stoffdatenbrand
		where stoffid = '$kopierevon' ";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function kopiereschutz($kopierevon, $kopierenach, $Puser) {
		$sql = "Insert into stoffdatenschutz (stoffid, schutz, benutzer)
		Select '$kopierenach', schutz, '$Puser'
		     from stoffdatenschutz
		     where stoffid = '$kopierevon' ";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function kopierehsaetze($kopierevon, $kopierenach, $Puser) {
		$sql = "Insert into stoffdatenhsaetze (stoffid, hsatz, benutzer)
		Select '$kopierenach', hsatz, '$Puser'
		from stoffdatenhsaetze
		where stoffid = '$kopierevon' ";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function kopierepsaetze($kopierevon, $kopierenach, $Puser) {
		$sql = "Insert into stoffdatenpsaetze (stoffid, hsatz, benutzer)
		Select '$kopierenach', hsatz, '$Puser'
		from stoffdatenpsaetze
		where stoffid = '$kopierevon' ";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function kopiereeuhsaetze($kopierevon, $kopierenach, $Puser) {
		$sql = "Insert into stoffdateneuhsaetze (stoffid, hsatz, benutzer)
		Select '$kopierenach', hsatz, '$Puser'
		from stoffdateneuhsaetze
		where stoffid = '$kopierevon' ";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function kopieregefkz($kopierevon, $kopierenach, $Puser) {
		$sql = "Insert into stoffdatengefkz (stoffid, hsatz, benutzer)
		Select '$kopierenach', hsatz, '$Puser'
		from stoffdatengefkz
		where stoffid = '$kopierevon' ";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function kopierekomponenten($kopierevon, $kopierenach, $Puser) {
		$sql = "Insert into stoffdatenkomponenten (id, name, cas, benutzer)
		Select '$kopierenach', name, cas, '$Puser'
		from stoffdatenkomponenten
		where id = '$kopierevon' ";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function kopierecas($kopierevon, $kopierenach, $Puser) {
		$sql = "Insert into stoffdatencas (stoffid, cas, benutzer)
		Select '$kopierenach',  cas, '$Puser'
		from stoffdatencas
		where stoffid = '$kopierevon' ";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function kopierestoff($kopierevon, $PUser) {
		$sql = "Insert into stoffdaten 
				   (name, notruf, wgk, liefnr, lagerklasse, unnr, lagerort, reachkonf, verwsdb, verwbetrieb, bemerkungen, standsdb, erstelldatum, benutzer, aktiv, status, geloescht) 
				  Select concat('Kopie von: ', name), notruf, wgk, liefnr, lagerklasse, unnr, lagerort, reachkonf, verwsdb, verwbetrieb, bemerkungen, standsdb, erstelldatum, '$PUser', aktiv, status, geloescht
		        from stoffdaten where id = '$kopierevon'";
		// cho "<br><br><br><br><br><br><br><br>", $sql;
		if ($this->vsuche = $this->db->repl ( $sql )) {
			$this->letztenr = $this->db->letzteid ();
			// jetzt die kopien von Abteilungen, GHS, H- und P-Sätzen EuH-Sätzen
			$this->kopiereabteilungen ( $kopierevon, $this->letztenr, $PUser );
			$this->kopierebrand ( $kopierevon, $this->letztenr, $PUser );
			$this->kopiereschutz ( $kopierevon, $this->letztenr, $PUser );
			$this->kopierehsaetze ( $kopierevon, $this->letztenr, $PUser );
			$this->kopierepsaetze ( $kopierevon, $this->letztenr, $PUser );
			$this->kopiereeuhsaetze ( $kopierevon, $this->letztenr, $PUser );
			$this->kopieregefkz ( $kopierevon, $this->letztenr, $PUser );
			$this->kopierekomponenten ( $kopierevon, $this->letztenr, $PUser );
			$this->kopierecas ( $kopierevon, $this->letztenr, $PUser );
			// cho "Letzte-Ne: ", $this->letztenr;
			return (TRUE);
		}
		return (FALSE);
	}
	function aendernbenutzer ($id, $PUser) {
		$sql = "Update stoffdaten
		set benutzer  = '$PUser',
		    zeitstempel = now()
		where id = '$id' ";
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
}

?>