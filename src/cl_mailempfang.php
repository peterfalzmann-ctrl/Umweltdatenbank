<?php
class cl_mailempfang {
	
	function setparam($verz, $datei, $lokal) {
		$this->verz = $verz;
		$this->datei = $datei;
		$this->lokal = $lokal;
		$this->subject = 'Dies ist ein TEST!! Bitte eine kurze Nachricht an Peter Falzmann';
		$this->ext = ".pdf";
		if ($this->lokal) {
			$this->fromname = 'vR production (DUKTUS)';
			$this->from = "mail@falzmann.com";
			$this->to = 'qs@falzmann.com';
		} else {
			$this->from = "mail@falzmann.com";
			$this->from = 'QSBSG@spezialguss.com';
			$this->fromname = 'vR production (Duktus)';
			$this->to = 'stephan.gundlach@duktus.welt';
			// this->to = 'qs@falzmann.com';
		}
	}
	
	function sendeemail() {
		define ( 'KMailverz', '' );
		require_once (KMailverz . 'geekMail-1.0.php');
		$this->dateiname = $this->verz . $this->datei . $this->ext;
		
		$geekMail = new geekMail ();
		$geekMail->setMailType ( 'text' );
		$geekMail->from ( $this->from, $this->fromname );
		$geekMail->to ( $this->to );
		
		$geekMail->subject ( $this->subject );
		$geekMail->message ( 'Hier steht jetzt ein ganz wichtiger TEXT, dieser sollte unbedingt gelesen werden.' );
		
		if (is_file ( $this->dateiname )) {
			$geekMail->attach ( $this->dateiname );
		}
		
		if (! $geekMail->send ()) {
			$errors = $geekMail->getDebugger ();
			print_r ( $errors );
			return (false);
		} else {
			return (true);
		}
	}
}

?>