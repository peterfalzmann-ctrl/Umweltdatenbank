<?
$this->zeile4 ( '', '', 2 );

if ($r1 = $stoff->db->senden ( $sql )) {
	$this->zeile4 ( '', '', 2 );
	if ($SchutzAnzahl > 0) {
		$this->zeile4a ( '', 'Schutzausrüstung:', '', 5 );
	}
	if ($this->gefahrstoff == 0) {
		$this->zeile4 ( '', 'Berührung mit den Augen vermeiden. ', $zhoehe );
	} else {
		$this->zeile4 ( '', 'Berührung mit den Augen und der Haut vermeiden. ', $zhoehe );
	}
	$y2 = $this->Gety ();
	$x2 = $this->GetX ();
	$texthand = '';
	$this->SetXY ( $x2 + $linkerRand, $y2 );
	$handtext = 'Handschuhe aus / gegen: ';
	$texthand = '';
	$komma = ' ';
	while ( $rowb = $r1->fetch_assoc () ) {
		$this->SetXY ( $x2 + $linkerRand, $y2 );
		$text = iconv ( 'UTF-8', 'windows-1252', $rowb ['bezeichnung'] );
		$texthand = $texthand . $komma . $text;
		$komma = ', ';
	}
	if ($texthand != '') {
		$texthand = $handtext . trim ( $texthand ) . ' tragen.';
		$hand = true;
	}
	$this->multicell ( 136, 4, $texthand, '', 'L' );
	if ($SchutzAnzahl > 0) {
		$this->zeile4 ( '', 'Vor den Pausen und nach dem Arbeitsende Hände waschen. Hautpflege nicht vergessen.', $zhoehe );
	}
	$y2 = $this->Gety ();
	$x2 = $this->GetX ();
}



	if ($this->gefahrstoff == 0) {
		$this->zeile4 ( '', '', 2 );
		$this->zeile4 ( '', 'Berührung mit den Augen vermeiden. ', $zhoehe );
		if ($r1 = $stoff->db->senden ( $sql )) {
			$this->zeile4 ( '', '', 2 );
			$this->zeile4a ( '', 'Schutzausrüstung:', '', 5 );
			$this->zeile4 ( '', '', 2 );
			$y2 = $this->Gety ();
			$x2 = $this->GetX ();
			$texthand = '';
			$this->SetXY ( $x2 + $linkerRand, $y2 );
			$handtext = 'Handschuhe aus / gegen: ';
			$texthand = '';
			$komma = ' ';
			while ( $rowb = $r1->fetch_assoc () ) {
				$this->SetXY ( $x2 + $linkerRand, $y2 );
				$text = iconv ( 'UTF-8', 'windows-1252', $rowb ['bezeichnung'] );
				$texthand = $texthand . $komma . $text;
				$komma = ', ';
			}
			if ($texthand != '') {
				$texthand = $handtext . trim ( $texthand ) . ' tragen.';
				$hand = true;
			}
			$this->multicell ( 136, 4, $texthand, '', 'L' );
		}
		$y2 = $this->Gety ();
		$x2 = $this->GetX ();
	} else {
		if ($r1 = $stoff->db->senden ( $sql )) {
			$this->zeile4 ( '', '', 2 );
			$this->zeile4a ( '', 'Schutzausrüstung:', '', 5 );
			$this->zeile4 ( '', 'Berührung mit den Augen und der Haut vermeiden. ', $zhoehe );
			$y2 = $this->Gety ();
			$x2 = $this->GetX ();
			$texthand = '';
			$this->SetXY ( $x2 + $linkerRand, $y2 );
			$handtext = 'Handschuhe aus / gegen: ';
			$texthand = '';
			$komma = ' ';
			while ( $rowb = $r1->fetch_assoc () ) {
				$this->SetXY ( $x2 + $linkerRand, $y2 );
				$text = iconv ( 'UTF-8', 'windows-1252', $rowb ['bezeichnung'] );
				$texthand = $texthand . $komma . $text;
				$komma = ', ';
			}
			if ($texthand != '') {
				$texthand = $handtext . trim ( $texthand ) . ' tragen.';
				$hand = true;
			}
			$this->multicell ( 136, 4, $texthand, '', 'L' );
			// text1 = 'text1'; # iconv ( 'UTF-8', 'windows-1252', 'Vor den Pausen und nach dem Arbeitsende Hände waschen. Hautpflege nicht vergessen.' );
			$this->zeile4 ( '', 'Vor den Pausen und nach dem Arbeitsende Hände waschen. Hautpflege nicht vergessen.', $zhoehe );
			// this->zeile4 ( '', '', 2 );
			$y2 = $this->Gety ();
			$x2 = $this->GetX ();
		}
	}
}

?>