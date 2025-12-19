<!DOCTYPE html PUBLIC '-//W3C//DTD HTML 4.01 Transitional//EN'>

<html>
<head>
</HEAD>
<Body>

	<script language="JavaScript" type="text/javascript">

function okabfrage (text) {
	  var p = text;
	  if (p == 1) p = 'Wollen Sie wirklich löschen?';
	  s = window.confirm(p);
	  return s;
	}


function updateSelect(kd, modell) {
	<?php
	require_once 'cl_stoffdaten.php';
	$stoff = new cl_stoffdaten();
	$artfeld = array ();
	if ($stoff->allegfverh ()) {
		while ( $row = $stoff->gfres->fetch_assoc () ) {
			$artfeld [] = $row ['art'];
		}
	}
  echo 'var atyp=new Array(); ';
	for ($i = 0; $i < sizeof ( $artfeld ); $i ++) {
		$y = $i + 1;
		echo 'atyp[' . $y . ']=new Array("' . $artfeld [$i] . '"';
		if ($stoff->gfverh ( $artfeld [$i] )) {
			while ( $row1 = $stoff->gfveres->fetch_assoc () ) {
				echo ',' . ' new Array("' . $row1['bezeichnung'] . '")';
			}
		}
		echo ' ); ';
	}
	?>
	if (kd == 0) {
		var parentElement = document.getElementById('kd');
		for (var i = 1; i < atyp.length ; i++) {
			newChild = document.createElement('option');
			newChild.setAttribute('value', i);
			newChild.innerHTML = atyp[i][0]; 
			parentElement.appendChild(newChild);
		}
	} else {
			if (modell == 0) {  // update modells
				var parentElement = document.getElementById('modell');
				for (var i = parentElement.length; i > 0; i--) {
					parentElement.options[0] = null;
				}
				for (var i = 1; i < atyp[kd].length; i++) {
					newChild = document.createElement('option');
					newChild.setAttribute('value', i);
					newChild.innerHTML = atyp[kd][i][0];
					parentElement.appendChild(newChild);
				}
				//updateSelect(kd, 1);
			}
	}
	
	}


</script>