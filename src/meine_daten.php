<?php
/* meine_daten.php                                     */
/* =================================================== */

$lokal = TRUE;  ## nur Testumgebung
$lokal = FALSE;  ## Produktivumgebung

if ($lokal) {
	#$Datverz     = 'D:\Downloads';
	#$FontVerz    = '../tools/fpdf/font/';
}
else {
	#$Datverz     = 'd:/xampp/htdocs/qs/files/';
	#$FontVerz    = 'd:/xampp/htdocs/qs/fpdf/font/';
}

/* Felder */
$Feinheiten = array ('L');
$FGebinde = array ('BigBag','Eimer', 'Fass', 'Gasflasche, groß', 'Gasflasche, klein', 'Gebinde', 'Hobbock (Kunststoffdeckelfass)', 'IBC', 'Kanister', 'Kanne', 'Kartusche', 'Kleingebinde', 'lose', 'Ölfass', 'Sack', 'Spraydose', 'Stahlkanne', 'Tankcontainer' );
$FGebindeEinheiten = array ('kg', 'L');
$FGefStufenFeld = array ('','A','B','C');
$Fstatus = array (0 => 'alle', 1 => 'grün', 2 => 'gelb', 3 => 'rot');
$Faktiv = array (0 => 'aktiv', 1 => 'inaktiv');
$Faktiv2 = array (2 => 'alle', 0 => 'aktiv', 1 => 'inaktiv');
$Fawsvekvo1 = array ('alle','AwSV', 'EKVO','nein');
$Fawsvekvo2 = array ('AwSV', 'EKVO','nein');
$Fjaneintext = array ('ja', 'nein');
$Fjaneinleertext = array ('', 'ja', 'nein');
$Fjanein = array (5 => 'alle', 0 => 'nein', 1 => 'ja');
$Fjaneinonly = array (0 => 'nein', 1 => 'ja');
$Fanlagenstatus = array ('Bagatellgrenze', 'Betrieb', 'demontiert', 'stillgelegt', 'inaktiv');
$FPBereich = array ('GW','SW', 'O.K.', 'PW');
$FAbteilung = array ('ABT1','ABT2', 'ABT3');
$Fwsg = array ('kein Wasserschutzgebiet', 'Wasserschutzgebiet');
$Fou =array (1 => 'oberirdisch', 2 => 'unterirdisch');
$Flzg =array (1 => 'außerhalb', 2 => 'innerhalb');
$Fentnwart =array (2 => '', 0 =>'Entsorgungsnachweis', 1 => 'Sammelentsorgung');
$Fwgk = array (1 => '1 schwach wassergefährdend', 2 => '2 deutlich wassergefährdend' , 3 => '3 stark wassergefährdend', 'nwg' => 'nicht wassergefährdend', 'k.A.' => 'k.A.');
$Ffeststoff = array (0 => 'Feststoff', 1 => 'Flüssigkeit');
$Fwgksuchen = array (1, 2, 3, 'nwg', 'k.A.');
$Faggzs = array ('flüssig', 'fest', 'gasförmig', 'pastös');
$Fvbf = array ('---' => '---','A I' =>  'A I Flammpunkt < 21°C', 'A II' => 'A II Flammpunkt >= 21°C <= 55°C', 'A III' => 'A III Flammpunkt > 55°C < 100°C', 'B' => 'B Flammpunkt < 21°C u. bei 15°C wasserlöslich');
$Fadrtyp = array (1 => 'Entsorger', 2 => 'Beförderer', 3 => 'Erzeuger', 4=> 'Gef.stoff-Lief.');
$FKategorie = array ('Genehmigungen (G)', 
'Widerspruchsbescheide (W)',
'Urteile (U)',
'Nachträgliche Anordnungen (AN)',
'Anzeigen gem. $67 Abs. 2 BImSchG (AZ)',
'Bedeutende Mitteilungen (M)',
'Anzeigen gem. §15 BImSchG (A15)',
'Verzichtserklärungen (V)',
'Sonstiges (S)');

$FMaTyp = array (0 => 'MA', 1 => 'stv. Abt.leiter', 2 => 'Abteilungsleiter', 4 => 'extern' );

define ('Kmenuelaenge',35);

###### Menüpunkte Gefahrstoff bearbeiten (Abschnitt 1 - 3)
$Laenge = Kmenuelaenge;
$Gefstoffnamensfeld = array ();
$Gefstoffnamensfeld[] = str_pad ( 'Stammdaten', $Laenge, ' ' );
$Gefstoffnamensfeld[] = str_pad ( 'SAP-Daten', $Laenge, ' ' );
$Gefstoffnamensfeld[] = str_pad ( 'Kennzeichen', $Laenge, ' ' );
$Gefstoffnamensfeld[] = str_pad ( 'Gef. Inhaltsstoffe', $Laenge, ' ' );
$Gefstoffnamensfeld[] = str_pad ( 'BA', $Laenge, ' ' );

// das FEld mit den Programmaufrufen definieren
$Gefstoffaufruffeld = array ();
$Gefstoffaufruffeld [] = 'A_M_gefahr10.php'; // Stammdaten
$Gefstoffaufruffeld [] = 'A_M_gefahr60.php'; // SAP-Daten
$Gefstoffaufruffeld [] = 'A_M_gefahr20.php'; // Kennzeichen: Gefahrenkenzeichen / H-Sätze, P-Sätze / BRand- und Schutzmaßnahmen
$Gefstoffaufruffeld [] = 'A_M_gefahr30.php'; // Gef.-Inhaltsstoffe
$Gefstoffaufruffeld [] = 'A_M_gefahr40.php'; // Betriebsanweisung drucken und Daten erfassen

/* Konstanten */
define ('KOLGK', 'LGK');
define ('KDSDBAlter', 3); // Die Sicherheitsdatenblätter werden nach 3 Jahren gelb markiert damit sie ausgetauscht werden können

/* feste Texte */
define ('KBerLesen',1);
define ('KBerAendern',2);
define ('KBerLoeschen',3);
define ('Kdelta',50);
define ('KTSeitenlaenge',30);

/* Konstante Texte */
define ('KAUTOR', 'vR production (Duktus)');
define ('KFIRMA', 'vR production (Duktus)');
define ('KLOGO',  'Logo.jpg');
if ($lokal == true) {
define ('KPROGRAMMTITEL',  'Umweltdatenbank TEST');
} else {
	define ('KPROGRAMMTITEL',  'Duktus Umweltdatenbank');
}
define ('KTITEL',  'Duktus');
define ('KTdoku', 'dokumentation/Kurzanleitung Datenbank.pdf');
define ('KESeite','erste Seite');
define ('KNSeite','nächste Seite');
define ('KVSeite','vorherige Seite');
define ('KLSeite','letzte Seite');
define ('KSeiten', 0 );

define ('KTlistedrucken','Liste drucken');
define ('KTlistedrucken1','PDF-Liste');
define ('KTlistedrucken2','Excel-Liste');
define ('KTprint','drucken'); 
define ('KTbaprint','BA drucken'); 
define ('KTsuchen','suchen');
define ('KTstatusok','Status OK');
define ('KTneu','neu anlegen');
define ('KTneueAnlage','neue Anlage anlegen');
define ('KTliefneu','Lieferant hinzufügen');
define ('KTlfentfernen','Lieferant entfernen');
define ('KTloeschen','löschen');
define ('KTaendern','ändern');
define ('KTspeichern','speichern');
define ('KTfest','festlegen');
define ('KTadraendern','Adresse ändern');
define ('KTlesen','ansehen');
define ('Ksenden','senden');
define ('KTnm','neues Modell anlegen');
define ('KTaktual','aktualisieren');
define ('KTuebernehmen','Daten übernehmen');
define ('KTbearb','bearbeiten');
define ('KTsort','sortieren');
define ('KTdatei','Datei hochladen');
define ('KTsidablattloeschen', 'Sicherheitsdatenblatt löschen');
define ('KTzert','Zertifikat hochladen');
define ('KTzertaendern','Zertifikat ändern');
define ('KTzertloeschen','Zertifikat löschen');
define ('KTAnlagenStruktur', 'Anl.-Struktur');

define ('KTzuordnen','Doku. zuordnen');
define ('KTwegnehmen','Doku. entfernen');
define ('KTbildordner','doku/');
define ('KTlogBAGEF','BAgefstoff/');
define ('KTbildbreite',25);
define ('KTResetPasswort', 'duktus' );
define ('KTPwreset', 'Passwort zurücksetzen' );
define ('KTPwaendern', 'Passwort ändern' );

define ('KTstoffzuordnen','neu zuordnen');
define ('KTstoffkopieren','Stoff kopieren');
define ('KTstoffinaktiv','Inaktiv setzen');
define ('KTstoffaktiv','Aktiv setzen');

define ('KTskneu','neue Stoffkomponente');
define ('KTneuabt','neue Abteilung');
define ('KTskaendern','Komponente ändern');
define ('KTskloeschen','Komponente löschen');

define ('KTsdbneu','neue Komponente');
define ('KTsdbaendern','Komp. ändern');
define ('KTsdbloeschen','Komp. löschen') ;
define ('KTrgneu','neue Rechtsgrundlage') ;
define ('KTtneu','neuer Typ') ;
define ('KTneurg','neue R.-grundlage') ;
define ('KTneulieferant','neuer Lieferant') ;
define ('KTneudok','Dokument hinzufügen') ;

define ('KPfeilo', 'gifs/pfeiloben.jpg');
define ('KPfeilu', 'gifs/pfeilunten.jpg');

define ( 'KExcelPfad1', '../tools/' );
define ( 'KExcelPfad2', '../tools/PHPExcel/' );


require_once ("konstanten.php");
?>