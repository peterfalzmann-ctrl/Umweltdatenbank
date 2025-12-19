<script language="JavaScript" type="text/javascript">
function okabfrage (text) {
	  var p = text;
	  if (p == 1) p = 'Wollen Sie wirklich löschen?';
	  s = window.confirm(p);
	  return s;
	}
function updateSelect(gebname, volumen, nr) {
	<?php
	require_once 'cl_gebinde.php';
	$geb = new cl_gebinde ();
	$gebindefeld = array ();
	$gebindename = array ();
	
	if ($geb->allegebinde ()) {
		while ( $row = $geb->sallegebinde->fetch_assoc () ) {
			$gebindefeld [] = $row ['gebinde'];
		}
	}
	echo 'gebinde=new Array(); ';
	for($i = 0; $i < sizeof ( $gebindefeld ); $i ++) {
		$y = $i + 1;
		echo 'gebinde[' . $y . ']=new Array("' . $gebindefeld [$i] . '"';
		unset ( $gebindename );
		if ($geb->suchegebindename ( $gebindefeld [$i] )) {
			while ( $row1 = $geb->sgebname->fetch_assoc () ) {
				// jetzt alle Mengen für dieses Gebinde einlesen
				$gebindename [] = $row1 ['menge'] . ' ' . $row1 ['einheit'];
			}
		}
		for($z = 0; $z < count ( $gebindename ); $z ++) {
			echo ',' . ' new Array("' . $gebindename [$z] . '")';
		}
		echo ');';
	}
	?>
	if (gebname == 0) {  // populate selects
		var parentElement = document.getElementById(nr);
		for (var i = 1; i < gebinde.length; i++) {
			newChild = document.createElement('option');
			newChild.setAttribute('value', i);
			newChild.innerHTML = gebinde[i][0];
			if (i == gebname) {
				newChild.setAttribute('selected','selected');
			}
			parentElement.appendChild(newChild);
		}
	} else {  // update selects
		if (volumen == '') {  // update modells
			var parentElement = document.getElementById(nr+1);
			for (var i = parentElement.length; i > 0; i--) {
				parentElement.options[0] = null;
			}
			for (var i = 1; i < gebinde[gebname].length; i++) {
				newChild = document.createElement('option');
				newChild.setAttribute('value', i);
				newChild.innerHTML = gebinde[gebname][i][0];
				parentElement.appendChild(newChild);
			}
		}
	}
}
function updateSAP(sucher) {
	var inhalt = document.suchesap.Psapname.value;
	<?php
	$sucher = 'Bak';
	require_once 'cl_stoffdaten.php';
	$stoff = new cl_stoffdaten ();
	$stofffeld = array ();
	$stoffid = array ();
	if ($stoff->allestoffe2 ($sucher)) {
		while ( $row = $stoff->stoffsuche->fetch_assoc () ) {
			$stofffeld [] = $row ['name'];
			$stoffid []   = $row['id'];
		}
	}
	echo 'stoffe=new Array(); ';
	echo 'stoffid=new Array(); ';
	for($i = 0; $i < sizeof ( $stofffeld ); $i ++) {
		$y = $i + 1;
		echo 'stoffe[' . $y . ']=new Array("' . $stofffeld [$i] . '"';
		echo ');';
		echo 'stoffid[' . $y . ']=new Array("' . $stoffid [$i] . '"';
		echo ');';
	}
	?>
		var parentElement = document.getElementById(2);
		for (var i = 1; i < stoffe.length; i++) {
			newChild = document.createElement('option');
			newChild.setAttribute('value', stoffid[i]);
			newChild.innerHTML = stoffe[i];
			parentElement.appendChild(newChild);
		}
}
</script>