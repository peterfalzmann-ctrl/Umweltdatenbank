<?php
require_once ('dbzugriff.php');
class cl_user {
	function __construct() {
		$this->db = new dbzugriff ();
		$this->db->connect ();
		// Variablennamen definieren
		$this->Uken = '';
		$this->row = '';
		$this->result = '';
	}
	function suche ($Pu, $delta, $bed, $sorter) {
		$sql = "Select U.uid as 'uid',
				         U.name as 'bname',
				         U.vorname as 'vname',
				         U.nachname as 'nname',
				         U.gruppe as 'gruppe',
				         U.email as 'email',
				         U.verteiler as 'verteiler',
				         U.mobil as 'mobil',
				         U.festnetz as 'festnetz',
				         U.abteilung as 'abt',
				         U.matyp as 'matyp',
				         U.password as 'password',
				         U.zeitstempel as 'zeit'
				  from user as U "; 
		$sql = $sql . $bed . $sorter . " Limit $Pu, $delta";
		#echo $sql;
		if ($this->vsuche = $this->db->senden ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function SucheUser($name) {
		$sql = "SELECT U.name    as 'name',
		               U.vorname as 'vname',
		               U.gruppe  as 'gruppe',
		               G.name    as 'grname',
		               U.email   as 'email',
		               U.abteilung as 'abt',
		               U.verteiler as 'verteiler'
            FROM user as U
            left join usergruppen as G on (U.gruppe = G.gruppe)
            WHERE U.name = '$name'";
		$result = $this->db->senden ( $sql );
		$rscount = $this->db->NumRows;
		// cho "Anzahl: ",$rscount, $sql;;
		$this->gefunden = true;
		if ($rscount == 1) {
			$this->gefunden = true;
			$result->data_seek ( 0 );
			$this->row = $result->fetch_assoc ();
			$this->nname = $this->row ['name'];
			$this->vname = $this->row ['vname'];
			$this->grnr = $this->row ['gruppe'];
			$this->grname = $this->row ['grname'];
			$this->mail = $this->row ['email'];
			$this->verteiler = $this->row ['verteiler'];
			$this->abt = $this->row ['abt'];
		}
		return ($this->gefunden);
	}
	function alleUser() {
		$sql = "SELECT U.name    as 'name',
				          	U.vorname as 'vname',
				           U.name as 'benutzer'
						FROM user as U
						WHERE 1
		        order by U.name asc";
		if ($this->userliste = $this->db->senden ( $sql )) {
			return (true);
		}
		return (false);
	}
	function alleGruppen() {
		$sql = "SELECT G.gruppe   as 'gruppe',
                   G.name     as 'name'
            FROM usergruppen as G
            WHERE 1
            order by G.name";
		// cho $sql;
		if ($this->usergruppe = $this->db->senden ( $sql )) {
			return (true);
		}
		return (False);
	}
	function Updatedaten($name, $vname, $nname, $gruppe, $mail, $vert, $ben) {
		$sql = "Update user
		Set gruppe = '$gruppe',
		nachname = '$nname',
		vorname = '$vname',
		email = '$mail',
		benutzer = '$ben'
		where name     = '$name'";
		#echo $sql;
		$this->result = $this->db->repl ( $sql );
		if ($this->db->NumRows > 0) {
			return (true);
		}
		return (false);
	}
	function neuuser($name, $vname, $nname, $gruppe, $benutzer) {
		$sql = "Insert into user
		Set gruppe   = '$gruppe',
		name     = '$name',
		nachname = '$nname',
		vorname  = '$vname',
		benutzer = '$benutzer'";
		#echo $sql;
		$this->result = $this->db->repl ( $sql );
		if ($this->db->NumRows > 0) {
			return (true);
		}
		return (false);
	}
	function loescheuser($id, $zeit) {
		$sql = "Delete from user where uid = '$id' and ( (zeitstempel = '$zeit') or (zeitstempel IS NULL) )";
		#echo $sql;
		if ($this->result = $this->db->repl ( $sql ) ) {
			return (true);
		}
		return (false);
	}
	function neueruser($name, $benutzer) {
		$sql = "Insert into user
		Set 
		name     = '$name',
		benutzer = '$benutzer'";
		#echo $sql;
		$this->result = $this->db->repl ( $sql );
		if ($this->db->NumRows > 0) {
			return (true);
		}
		return (false);
	}
	function Suchegruppe($nr) {
		$sql = "SELECT G.gruppe        as 'gruppe',
		               G.name          as 'beschr',
		               G.verwaltung    as 'bverw',
		               G.stammdaten    as 'bstamm',
		               G.abfallvorgaenge      as 'babfallvorgaenge',
		               G.abfallstammdaten     as 'babfallstamm',
		               G.anlagen       as 'banlagen',
		               G.gefahrstoffe  as 'bgefahr'
            FROM usergruppen as G
            WHERE G.gruppe = '$nr'";
		$result = $this->db->senden ( $sql );
		$rscount = $this->db->NumRows;
		if ($rscount == 1) {
			$this->row = $result->fetch_assoc ();
			$this->Gbeschr = $this->row ['beschr'];
			$this->BVerwaltung = $this->row['bverw'];    // Berechtigung für die Verwaltung 
			$this->BStammdaten = $this->row['bstamm'];   // Berechtigung für die Stammdaten
			$this->BAnlagen    = $this->row['banlagen']; // Berechtigung für die Anlagen
			$this->BGefahrstoffe = $this->row['bgefahr'];  // Berechtigung für die Gefahrstoffe
			$this->BAbfallvorgaenge    = $this->row['babfallvorgaenge'];  // Berechtigung für die Vorgänge
			$this->BAbfallstammdaten   = $this->row['babfallstamm'];      // Berechtigung für die Aballstammdaten
			return (TRUE);
		}
		return (FALSE);
	}
	function stelleberechtigung($user) {
		if ($this->SucheUser ( $user )) {
			if ($this->Suchegruppe ( $this->grnr )) {
				return (true);
			}
		}
		return (false);
	}
	function OkUser($name, $pw) {
		$sql = "SELECT U.name as 'name'
            FROM user as U
            WHERE U.name = '$name'
              and U.password = '$pw'";
		#echo $sql;
		// this->result = $this->db->senden ($sql);
		$result = $this->db->senden ( $sql );
		$rscount = $this->db->NumRows;
		#echo "Anzahl: ", $rscount;
		if ($rscount >= 1) {
			return (true);
		}
		return (false);
	}
	function UpdateUser($name) {
		$sql = "Update user
          where name     = '$name'";
		$this->result = $this->db->repl ( $sql );
	}
	function aendereuser ($Puid, $Pbname, $Pvname, $Pnname, $Pemail, $Pgruppe, $Pabt, $Pmatyp,  $Pfestnetz, $Pmobil, $PUser, $zeit ) {
		$sql = "Update user
		        set name =  '$Pbname',
		            vorname = '$Pvname',
		            nachname = '$Pnname',
		            gruppe = '$Pgruppe',
		            abteilung = '$Pabt',
		            matyp = '$Pmatyp',
		            festnetz = '$Pfestnetz',
		            mobil = '$Pmobil',
		            email = '$Pemail'
		where uid     = '$Puid' and ((zeitstempel = '$zeit')  or (zeitstempel IS NULL))";
		#echo "<br><br><br><br><br><br><br><br><br><br>", $sql;
		if ($this->result = $this->db->repl ( $sql )) {
			return (TRUE);
		}
		return (FALSE);
	}
	function setpw($id, $pw, $User, $zeit) {
		$sql = "Update user
		        set password = '$pw',
		            benutzer = '$User' 
         	  where uid = '$id' and ((zeitstempel = '$zeit') or (zeitstempel IS NULL) )";
		#echo $sql;
		if ($this->result = $this->db->repl ( $sql )) {
			return (true);
		}
		return (false);
	}
	function resetpw($id, $User, $zeit) {
		$pw = KTResetPasswort;
		$sql = "Update user
		         set password = '$pw',
		         benutzer = '$User' 
         		where uid = '$id' and ((zeitstempel = '$zeit') or (zeitstempel IS NULL) )";
		#echo $sql;
		if ($this->result = $this->db->repl ( $sql )) {
			return (true);
		}
		return (false);
	}
	function setlogin ($name) {
		$datum = date ('Y-m-d H:i:s');
		$sql = "Update user
		set letzterlogin = '$datum',
		    logins = logins + 1
		where name  = '$name'";
		#echo $sql;
		if ($this->result = $this->db->repl ( $sql )) {
			return (true);
		}
		return (false);
	}
	
}
?>