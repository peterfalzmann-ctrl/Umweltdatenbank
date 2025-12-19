<?php
require_once ('dbzugriff.php');
require_once ('funktionen.php');
require_once ('meine_daten.php');

class cl_anlagen {
	function __construct() {
		$this->db = new dbzugriff ();
		$this->dbvb = $this->db->connect ();
		$this->tab = 'anlagen';
	}
	function alleanlagen() {
		$sql = "SELECT   id as 'id', bezeichnung as 'bez'
          FROM " . $this->tab . " order by id asc ";
		if ($this->aares = $this->db->senden ( $sql )) {
			return (true);
		}
		return (FALSE);
	}
	function alleanlagenohneid($id) {
		$sql = "SELECT   id as 'id', bezeichnung as 'bez'
          FROM " . $this->tab . " where id <> '$id' order by id asc ";
		if ($this->aares = $this->db->senden ( $sql )) {
			return (true);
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
	function abtanlagen ($id) {
		$sql = "Select a.id as 'id', a.anlnr, a.bezeichnung as 'bez', a.awsv as 'awsv', b.anlage, b.ueberanlage
					from anlagen as a, anlagenstruktur as b
					where b.ueberanlage = '$id' and a.id = b.anlage order by  b.anlage *1 asc";
		if ($this->aares = $this->db->senden ( $sql )) {
			return (true);
		}
		return (FALSE);
	}
	function Suche($u, $o, $w, $sorter) {
		$sql = "SELECT   a.id as 'id',
				             a.produktionsbereich as 'pber',
				             a.betreiber as 'betr',
				             a.gebaeude as 'geb',
				             SUBSTRING(a.gebaeude,1,13) as 'geb1',
				             a.geschoss as 'geschoss',
				             a.kostenstelle as 'kst',
				             a.anlagenart   as 'aart',
				             a.anlagenstatus  as 'astatus',
				             a.abteilung as 'abt',
				             a.gemarkung as 'gem',
				             a.abt as 'abt2',
				             a.BAfreitext as freitext,
				             t.abt as 'abteilung', 
				             a.anlnr as 'anr',
				             #if(a.awsv=0,'nein','ja') as 'awsv',
				             a.awsv as 'awsv',
				             a.wsg as 'wsg',
				             a.bezeichnung as 'bez',
				             a.anlagenabgrenzung as 'aabgr',
				             a.flur as 'lip',
				             a.flurstueck as 'nip',
				             a.bemlip as 'bemlip',
				             a.bemnip as 'bemnip',
				             a.status,
				             a.benutzer,
				             a.BAlpruefung as 'lpruef',
				             a.BAbemlpruefung as 'bemlep',
				             a.BAbemnpruefung as 'bemnep',
				             a.BAnpruefung as 'npruef',
				             a.mvolumen as 'mvolumen',
				             a.gefstufe as 'gefstufe',
				             a.zeitstempel as 'zeit' 
          FROM " . $this->tab . " as a left join tab_abteilungen as t on a.abt = t.nr ";
		if ($u == 'x' and $o == 'x') {
			$sql = $sql . $w . $sorter;
		} else {
			$sql = $sql . $w . $sorter . " Limit $u, $o";
		}
	#echo "<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>", $sql;
		if ($this->vsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function loeschen($id, $zeit) {
		$sql = "Delete from anlagen
		where id = '$id'
		and ((zeitstempel is NULL) or (zeitstempel = '$zeit'))";
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function neueanlage($benutzer) {
		$this->Meldung = '';
		$Anlagenart = KTAnlagenart;
		$status = 2; // rot
			             // noch
			             // nicht
			             // bearbeitet
		$sql = "Insert into anlagen (BAfbp, BAppf, anlagenart, awsv, benutzer, status) values ('nein', 'nein', '$Anlagenart' , 'nein' ,'$benutzer', '$status')";
		#echo "<br><br><br>",$sql;
		if ($res = $this->db->repl ( $sql )) {
			$this->neueId = $this->db->letzteid();
			$this->Meldung = 'Anlage angelegt';
			return (TRUE);
		}
		return (FALSE);
	}
	function neuealt($id, $benutzer) {
		$this->Meldung = '';
		if ($this->anlageda ( $id )) {
			$this->Meldung = 'Anlage ist schon vorhanden';
		} else {
			$status = 2; // rot
			// noch
			// nicht
			// bearbeitet
			$sql = "Insert into anlagen (id, BAfbp, BAppf, benutzer, status) values ('$id', 'nein', 'nein', '$benutzer', '$status')";
			#echo "<br><br><br>",$sql;
			if ($res = $this->db->repl ( $sql )) {
				$this->Meldung = 'Anlage angelegt';
				return (TRUE);
			}
		}
		return (FALSE);
	}
	function anlageda($id) {
		$sql = "SELECT   id as 'id'
          FROM " . $this->tab . " where id = '$id' ";
		if ($res = $this->db->senden ( $sql )) {
			$row = $res->fetch_assoc ();
			if ($row ['id'] == $id) {
				return (TRUE);
			}
		}
		return (FALSE);
	}
	function findeueanlage($id) {
		$sql = "Select anlage, ueberanlage, benutzer, zeitstempel from anlagenstruktur where anlage = '$id'";
		if ($res = $this->db->senden ( $sql )) {
			$row = $res->fetch_assoc ();
			if ($row ['anlage'] == $id) {
				return (TRUE);
			}
		}
		return (false);
	}
	function ueberanlage($id, $ueid, $user) {
		if ($this->findeueanlage ( $id )) {
			// bestehende
			// Überschreiben
			$sql = "Update anlagenstruktur set ueberanlage = '$ueid', benutzer = '$user' where anlage = '$id'";
		} else {
			// neue
			// Überanlage
			// festlegen
			$sql = "Insert into anlagenstruktur (anlage, ueberanlage, benutzer) values ('$id', '$ueid', '$user')";
		}
		// cho
		// $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (false);
	}
	function unteranlage ($id) {
		$sql = "Select s.anlage as 'anr', s.ueberanlage, a.bezeichnung as 'aname'
				from anlagenstruktur as s
				left join anlagen as a on s.anlage = a.id 
				where s.ueberanlage = '$id'
		      order by s.anlage";
		#echo $sql;
		if ($this->unterres = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (false);
	}
	function sucheid($id) {
		$sql = "SELECT   a.id as 'id',
				             a.produktionsbereich as 'pber',
				             a.anlnr as 'anlnr',
				             a.betreiber as 'betr',
				             a.abteilung as 'abt2',
				             a.abt as 'abt',
				             a.gebaeude as 'geb',
				             a.geschoss as 'geschoss',
				             a.kostenstelle as 'kst',
				             a.anlagenart   as 'aart',
				             a.BAfreitext as freitext,
				             if(a.awsv=0,'nein','ja') as 'awsvjanein',
				             a.awsv as 'awsv',
				             a.wsg as 'wsg',
				             a.bezeichnung as 'bez',
				             a.anlagenabgrenzung as 'aabgr',
				             a.anlagenabgr_erl as 'aabgr_e',
				             a.anlagenstatus as 'astat',
				             a.oberunterirdisch as 'ou',
				             a.gewbereich as 'gewb',
				             a.bemerkung as 'bem',
				             a.inbetriebnahme as 'ibn',
				             a.baujahr as 'bj',
				             a.hersteller as 'hst',
				             a.herstellernr as 'hstnr',
				             a.abmass_l as 'laenge',
				             a.abmass_b as 'breite',
				             a.abmass_h as 'hoehe',
				             a.abmass_d as 'dm',
				             a.mvolumen as 'mvolumen',
						    	 a.quelle as 'que',
						   	 a.gemarkung as 'gemark',
						   	 a.flur as 'flur',
			                a.bemlip as 'bemlip',
				             a.bemnip as 'bemnip',
			                a.flurstueck as 'fst',
				             a.status,
				             a.benutzer,
				             b.ueberanlage as 'ueanl',
				             a.zeitstempel as 'zeit',
				             a.BAwgk as 'wgk',
				             a.BAbetrdruck as 'druck',
							 a.BAfbp as 'fbp',
							 a.BAppf as 'ppf',
				          a.sachverst as 'sachverst',
				          a.prfreiw as 'prfreiw',
							 a.abt as 'blabt',
							 a.BAihabt as 'ihabt',
							 a.BAlpruefung as 'lpruefung',
				          a.BAbemlpruefung as 'bemlep',
				          a.BAbemnpruefung as 'bemnep',
							 a.BAnpruefung as 'npruefung',
				          a.BAsofreitext as 'basofrei',
				          a.gefstufe as 'gefstufe'
          FROM " . $this->tab . " as a 
		      left join anlagenstruktur as b on (id = b.anlage)
		      where id = '$id' ";
		// DATE_FORMAT(p.npruefung,
		// '%m
		// /
		// %Y')
		// as
		// 'np'
		#echo $sql, "<br>";
		if ($this->ridsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function aendern($Pid, $Panlnr, $Pstatus, $Pbez, $Paart, $Phst, $Pastat, $Phstnr, $Pwsg, $Pber, $Plzg, $Pou, $Pbetr, $Paabgr, $Pkst, $Paabgre, $Pabt, $Pgeb, $Pgeschoss, $Pbj, 
			           $Pibn, $Plaenge, $Pbreite, $Phoehe, $Pdm, $Pbemerk, $Pque, $Pgem, $Pawsv, $Pmvolumen, $PUser, $Pzeit) {
		if ($Pstatus == 2) {
			$Pstatus = 1;
		}
		if ($Pbj == '') {
			$Pbj = '0000';
		}
		if ($Pibn == '') {
			$Pibn = '0000';
		}
		if ($Plaenge == '') {
			$Plaenge = '0';
		}
		if ($Pbreite == '') {
			$Pbreite = '0';
		}
		if ($Phoehe == '') {
			$Phoehe = '0';
		}
		if ($Pdm == '') {
			$Pdm = '0';
		}
		$sql = "Update anlagen
				    set betreiber = '$Pbetr',
				        bezeichnung = '$Pbez',
				        anlagenart = '$Paart',
				        anlnr = '$Panlnr', 
				        anlagenstatus = '$Pastat',
				        awsv = '$Pawsv',
				        anlagenabgrenzung = '$Paabgr',
				        anlagenabgr_erl = '$Paabgre',
				        abt = '$Pabt',
				        hersteller = '$Phst',
				        herstellernr = '$Phstnr',
				        gebaeude  = '$Pgeb',
				        geschoss = '$Pgeschoss',
				        baujahr = '$Pbj',
				        inbetriebnahme = '$Pibn',
				        abmass_l = '$Plaenge',
				        abmass_b = '$Pbreite',
				        abmass_h = '$Phoehe',
				        abmass_d = '$Pdm',
				        kostenstelle = '$Pkst',
				        bemerkung = '$Pbemerk',
				        wsg = '$Pwsg',
				        gewbereich = '$Plzg',
				        oberunterirdisch = '$Pou',
				        produktionsbereich = '$Pber',
				        betreiber = '$Pbetr',
				        quelle = '$Pque',
				        gemarkung = '$Pgem',
				        status = '$Pstatus',
				        mvolumen = '$Pmvolumen'
				    where id = '$Pid' and
				      ( (zeitstempel is NULL) or (zeitstempel = '$Pzeit') )";
		#echo "<br><br><br><br><br><br><br>", $sql;
		if ($this->ridsuche = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function updateBA ($Pid, $Pwgk, $Pdruck, $Pfbp, $Pppf, $Pprfreiw, $Psachv,
			           $ihabt, $Plpruef, $Pnpruef, $Pbemlep, $Pbemnep, $Plip, $Pnip, $Pbemlip, $Pbemnip, $Pfreitext, $PUser, $Pzeit) {
		#$ri = str_replace ( ",", ".", "$ri" );
		$sql = "Update anlagen
		set 
		    BAwgk = '$Pwgk',
		    BAbetrdruck = '$Pdruck',
		    BAfbp = '$Pfbp',
		    BAppf = '$Pppf',
		    prfreiw = '$Pprfreiw',
		    sachverst = '$Psachv',
		    BAlpruefung = '$Plpruef',
		    BAnpruefung = '$Pnpruef',
		    BAbemlpruefung = '$Pbemlep',
		    BAbemnpruefung = '$Pbemnep',
		    BAfreitext = '$Pfreitext',
		    flur = '$Plip',
		    bemlip = '$Pbemlip',
		    bemnip = '$Pbemnip',
			 flurstueck = '$Pnip',
		    BAihabt = '$ihabt'
		
		where id = '$Pid' and
		( (zeitstempel is NULL) or (zeitstempel = '$Pzeit') )";
		
		if ($this->ridsuche = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function gefstufe ($Pid, $Pgefstufe, $PUser) {
		$sql = "Update anlagen
	   	     set gefstufe = '$Pgefstufe'
  		        where id = '$Pid'";
		#( (zeitstempel is NULL) or (zeitstempel = '$Pzeit') )";
		#echo $sql;
		if ($this->ridsuche = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function statusok($id, $status, $benutzer, $zeit) {
		$sql = "Update anlagen
		set status = '$status',
		benutzer  = '$benutzer'
		where id = '$id' and
		((zeitstempel is NULL) or (zeitstempel = '$zeit'))";
		// cho
		// $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function awsvbaok ($id) {
		// sind die Pflichteingaben für die AW
		$sql = "Select a.bezeichnung, a.id, if(a.anlnr>'',1,0) as 'Anlagennr',
				         if(a.bezeichnung > '', 1,0) as 'Bezeichnung',
				         if (a.awsv = 1,1,0) as 'awsv',
				         if (a.anlagenart <> 'keine VAws-Anlage',1,0) as 'Anlagenart',
				         if (a.abt > '0',1,0) as 'Abteilung',
				         if (a.BAfbp in ('ja','nein'),1,0) as 'BAfbp',
				         if (a.BAppf <> '',1,0) as 'BAppf'
				  from anlagen as a
                  left join anlagenstoffe as s on a.id = s.anlage
				  where a.id = '$id' and a.awsv = 1 and s.stoff is not NULL and
				    (a.anlnr > '' and a.bezeichnung > '' and a.anlagenart  <> 'keine VAws-Anlage' and a.abt > 0 and a.BAfbp in ('ja','nein') and a.BAppf <> '')
                  group by a.id";
		#echo $sql;
		if ($res = $this->db->senden ( $sql )) {
			if ($this->db->NumRows > 0) {
				return (TRUE);
			}
		}
		return (FALSE);
	}
	function Anzahl() {
		$sql = $this->sql2;
		$res = $this->db->senden ( $sql );
		#echo  $sql, "<br>";
		$row = $res->fetch_assoc ();
		$this->Anzahl = $row ['Anzahl'];
		return ($this->Anzahl);
	}
	function alleaa() {
		// alle Anlagenarten
		$sql = "select art, erlaeuterung as 'erl', typ 
				    from anlagenart 
				    where 1
				    order by art";
		if ($this->aares = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function suchestoffe($id, $sorter = 2) {
		if ($sorter == 3) {
			$sortierung = ' order by d.bezeichnung asc';
		}
		if ($sorter == 2) {
			$sortierung = ' order by d.matnr asc';
		}
		$sql = "SELECT   a.anlage as 'anlage',
				             a.pos as 'pos',
				             a.stoff as 'stoff',
				             s.name as 'name',
				             s.wgk as 'wgk',
				             s.dichte as  'dichte', 
				             d.matnr as 'matnr',
				             d.bezeichnung as 'sapbez',
				             d.gebinde as 'gebinde',
				             t.gebinde as 'gebindename',
				             t.menge as 'gebindemenge',
				             t.einheit as 'gebindeeinheit',
				             a.menge as 'menge',
				             a.benutzer as 'benutzer',
				             a.zeitstempel as 'zeit'
          FROM anlagenstoffe as a, 
               stoffdaten as s, 
               stoffdatensap as d,
               tab_gebinde as t
		where anlage = '$id' and 
		     a.stoff =  s.id and 
		     a.stoff =  d.stoffid and 
		     a.lfdnr = d.lfdnr and
		     d.gebinde = t.id
		group by  a.anlage, a.pos, a.stoff " . $sortierung;
		#order by s.name asc ";
		#echo $sql;
		if ($this->rstoffsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function anzahlstoffe($id) {
		$sql = "SELECT count(*) as 'Anzahl'
		        FROM anlagenstoffe as a
		   	  where anlage = '$id'";
		#echo $sql;
		$this->StoffAnzahl = 0;
		if ($res = $this->db->senden ( $sql )) {
			$row = $res->fetch_assoc();
			$this->StoffAnzahl = $row['Anzahl'];
			return ($this->StoffAnzahl);
		}
		return ($this->StoffAnzahl);
	}
	function neuerstoff($id, $stoff, $lfdnr, $benutzer) {
		$sql = "Insert into anlagenstoffe (anlage, stoff, lfdnr, menge, benutzer) values ('$id', '$stoff', '$lfdnr','0',  '$benutzer')";
		#echo $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function loeschestoff($id, $stoff, $pos, $zeit, $benutzer) {
		$sql = "Delete from anlagenstoffe 
		        where anlage = '$id' 
		         and pos = '$pos' 
		         and stoff = '$stoff' 
		         and ((zeitstempel is NULL) or (zeitstempel = '$zeit'))";
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function aenderestoff($id, $stoff, $pos, $menge, $zeit, $benutzer) {
		$menge = str_replace ( ",", ".", "$menge" );
		$sql = "Update anlagenstoffe
		        Set menge = '$menge',
		            benutzer = '$benutzer',
		            stoff = '$stoff'
		         where anlage = '$id'
		           and pos = '$pos'
               and ((zeitstempel is NULL) or (zeitstempel = '$zeit'))";
		#echo $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function aenderestoffgebinde($id, $pos, $menge, $zeit, $benutzer) {
		$sql = "Update anlagenstoffe
		Set menge = '$menge',
		   benutzer = '$benutzer'
		where anlage = '$id'
		and pos = '$pos'
		and ((zeitstempel is NULL) or (zeitstempel = '$zeit'))";
		#echo $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function neuedoku($id, $dok, $benutzer) {
		$aktdatum = date('Y.m.d');
		$sql = "insert into anlagendoku (anlage, dok, datum, benutzer)
		values ('$id', '$dok', '$aktdatum' ,'$benutzer' )";
		#echo $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		} else {
			return (FALSE);
		}
	}
	function holedokumente ($id, $sorter = 'a.dok asc') {
		$sql = "SELECT a.anlage as 'id',
		               a.dok as 'dok',
		               a.datwvl as 'datwvlsql',
		               date_format(a.datum, '%d.%m.%Y') as 'adatum',
		               date_format(a.datwvl, '%d.%m.%Y') as 'datwvl',
		               d.name as 'name',
		               date_format(d.datum, '%d.%m.%Y') as 'ddatum',
		               d.intname as 'intname',
		               d.beschreibung as 'bes',
		               k.kategorie, 
				         g.grundlage, 
				         t.typ,
		               a.benutzer as 'benutzer',
		               a.zeitstempel as 'zeit'
		        FROM anlagendoku as a
                left join dokumente as d on a.dok = d.id 
						left join recht as r on d.recht  = r.nr 
						left join rkategorie as k on r.kategorie = k.nr
						left join rgrundlage as g on r.recht = g.nr
						left join rtyp as t on r.typ = t.nr
		        where a.anlage = '$id' " . $sorter;
		#echo "<br><br><br><br><br>", $sql; // cho
		// $sql;
		if ($this->rdoku = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function holedokument($id, $pos) {
		$sql = "SELECT id as 'id',
							bezeichnung as 'bez',
							benutzer as 'benutzer',
							zeitstempel as 'zeit'
						FROM dokumente 
		        where id = '$id' and 
		              pos = '$pos'";
		// cho
		// $sql;
		if ($this->edoku = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function aenderedoku($id, $dok, $dat, $dwvl, $zeit, $benutzer) {
		if ($dwvl == '--') {
			$dwvl = '0000-00-00';
		}
		$sql = "Update anlagendoku
		        Set datum = '$dat',
					datwvl = '$dwvl',
					benutzer = '$benutzer'
		        where anlage = '$id'
					and dok = '$dok'
					and ((zeitstempel is NULL) or (zeitstempel = '$zeit'))";
		#echo $sql;
		if ($res = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function aenderedoku2($id, $pos, $bez, $zeit, $benutzer) {
		$sql = "Update dokumente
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
	function loeschedoku($id, $dok, $zeit, $benutzer) {
		$sql = "Delete from anlagendoku
				where anlage  = '$id'
				and dok = '$dok'
				and ((zeitstempel is NULL) or (zeitstempel = '$zeit'))";
		#echo $sql;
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
