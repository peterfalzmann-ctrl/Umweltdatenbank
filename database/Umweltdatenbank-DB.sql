-- phpMyAdmin SQL Dump
-- version 4.2.11
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Erstellungszeit: 19. Dez 2025 um 08:14
-- Server Version: 5.6.21
-- PHP-Version: 5.6.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Datenbank: `amm`
--
CREATE DATABASE IF NOT EXISTS `amm` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `amm`;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `abfaelle`
--

DROP TABLE IF EXISTS `abfaelle`;
CREATE TABLE IF NOT EXISTS `abfaelle` (
`id` int(4) NOT NULL,
  `intbez` varchar(150) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'interne Bezeichnung',
  `avvalt` varchar(15) COLLATE latin1_general_ci DEFAULT NULL,
  `avv` varchar(12) COLLATE latin1_general_ci DEFAULT NULL,
  `beseitigung` varchar(5) COLLATE latin1_general_ci DEFAULT NULL,
  `massnahmen` varchar(40) COLLATE latin1_general_ci DEFAULT NULL,
  `verwertbeseit` int(11) DEFAULT NULL,
  `benutzer` varchar(30) COLLATE latin1_general_ci DEFAULT NULL,
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `aktiv` int(1) NOT NULL COMMENT '1=aktiv,0=inaktiv wird nicht mehr eingeblendet',
  `status` int(1) DEFAULT '0'
) ENGINE=MyISAM AUTO_INCREMENT=210 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `adressen`
--

DROP TABLE IF EXISTS `adressen`;
CREATE TABLE IF NOT EXISTS `adressen` (
`id` int(5) NOT NULL,
  `name` varchar(150) COLLATE latin1_general_ci DEFAULT NULL,
  `strasse` varchar(100) COLLATE latin1_general_ci DEFAULT NULL,
  `plz` varchar(20) COLLATE latin1_general_ci DEFAULT NULL,
  `ort` varchar(150) COLLATE latin1_general_ci DEFAULT NULL,
  `ansprechpartner` varchar(100) COLLATE latin1_general_ci DEFAULT NULL,
  `tel` varchar(20) COLLATE latin1_general_ci DEFAULT NULL,
  `tel2` varchar(20) COLLATE latin1_general_ci DEFAULT NULL,
  `fax` varchar(20) COLLATE latin1_general_ci DEFAULT NULL,
  `email` varchar(50) COLLATE latin1_general_ci DEFAULT NULL,
  `benutzer` varchar(30) COLLATE latin1_general_ci DEFAULT NULL,
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` int(1) DEFAULT NULL,
  `atyp` int(1) DEFAULT NULL COMMENT '1 = Entsorger, 2 = Beförderer, 3 = Erzeuger'
) ENGINE=MyISAM AUTO_INCREMENT=263 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `anfallorte`
--

DROP TABLE IF EXISTS `anfallorte`;
CREATE TABLE IF NOT EXISTS `anfallorte` (
`id` int(5) NOT NULL,
  `anfallort` varchar(200) COLLATE latin1_general_ci NOT NULL,
  `benutzer` varchar(40) COLLATE latin1_general_ci NOT NULL COMMENT 'Benutzer der letzten Änderung',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Datum der letzten Änderung'
) ENGINE=MyISAM AUTO_INCREMENT=194 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `anlagen`
--

DROP TABLE IF EXISTS `anlagen`;
CREATE TABLE IF NOT EXISTS `anlagen` (
`id` int(10) NOT NULL COMMENT 'fortlaufende Nummer als Primärindex',
  `anlnr` varchar(22) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Anlagennummer ###-##-###-#######-#',
  `produktionsbereich` varchar(20) COLLATE latin1_general_ci DEFAULT NULL,
  `betreiber` varchar(40) COLLATE latin1_general_ci DEFAULT NULL,
  `gebaeude` varchar(40) COLLATE latin1_general_ci DEFAULT NULL,
  `geschoss` varchar(20) COLLATE latin1_general_ci DEFAULT NULL,
  `kostenstelle` varchar(10) COLLATE latin1_general_ci DEFAULT NULL,
  `abteilung` varchar(30) COLLATE latin1_general_ci DEFAULT NULL,
  `abt` int(2) DEFAULT NULL COMMENT 'Abteilungsschlüssel',
  `anlagenart` varchar(50) COLLATE latin1_general_ci DEFAULT NULL,
  `awsv` varchar(6) COLLATE latin1_general_ci NOT NULL COMMENT 'AwSV/EkVo oder leer',
  `anlagenstatus` varchar(50) COLLATE latin1_general_ci DEFAULT NULL,
  `oberunterirdisch` varchar(30) COLLATE latin1_general_ci DEFAULT NULL,
  `WSG` varchar(50) COLLATE latin1_general_ci DEFAULT NULL,
  `gewbereich` varchar(30) COLLATE latin1_general_ci DEFAULT NULL,
  `bemerkung` varchar(650) COLLATE latin1_general_ci DEFAULT NULL,
  `hersteller` varchar(50) COLLATE latin1_general_ci DEFAULT NULL,
  `herstellernr` varchar(70) COLLATE latin1_general_ci DEFAULT NULL,
  `bezeichnung` varchar(80) COLLATE latin1_general_ci DEFAULT NULL,
  `baujahr` int(4) DEFAULT NULL COMMENT 'Baujahr',
  `inbetriebnahme` int(4) DEFAULT NULL COMMENT 'Jahr der Inbetriebnahme',
  `abmass_l` decimal(5,2) DEFAULT NULL COMMENT 'Länge',
  `abmass_b` decimal(5,2) DEFAULT NULL COMMENT 'Breite',
  `abmass_h` decimal(5,2) DEFAULT NULL COMMENT 'Höhe',
  `abmass_d` decimal(5,2) DEFAULT NULL COMMENT 'Durchmesser',
  `anlagenabgrenzung` varchar(20) COLLATE latin1_general_ci DEFAULT NULL,
  `anlagenabgr_erl` varchar(50) COLLATE latin1_general_ci DEFAULT NULL,
  `quelle` varchar(50) COLLATE latin1_general_ci DEFAULT NULL,
  `gemarkung` varchar(5) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'laufende Nr. gem. Zeichnung',
  `flur` varchar(10) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Datum der letzen internen Prüfung',
  `bemlip` varchar(120) COLLATE latin1_general_ci DEFAULT NULL,
  `flurstueck` varchar(10) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Datum der nächsten internen Prüfung',
  `bemnip` varchar(120) COLLATE latin1_general_ci DEFAULT NULL,
  `benutzer` varchar(30) COLLATE latin1_general_ci DEFAULT NULL,
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` int(1) DEFAULT NULL,
  `BAwgk` varchar(1) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Wassergefährdungsklasse',
  `BAbetrdruck` varchar(3) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Betriebsdruck',
  `BAfbp` varchar(4) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Fachbetriebspflicht',
  `BAppf` varchar(4) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Prüfpflicht',
  `prfreiw` varchar(4) COLLATE latin1_general_ci NOT NULL DEFAULT 'nein' COMMENT 'Prüfung freiwillig (ja, nein)',
  `sachverst` int(2) NOT NULL DEFAULT '0' COMMENT 'Index des Sachverständigen',
  `BAblabt` varchar(10) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Betriebsleiter Abteilung',
  `BAihabt` varchar(10) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Instandhalter Abteilung',
  `BAlpruefung` varchar(10) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'BA letzte Prüfung',
  `BAbemlpruefung` varchar(120) COLLATE latin1_general_ci DEFAULT NULL,
  `BAnpruefung` varchar(10) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'BA nächste Prüfung',
  `BAbemnpruefung` varchar(120) COLLATE latin1_general_ci DEFAULT NULL,
  `mvolumen` decimal(7,2) DEFAULT NULL COMMENT 'massgebendes Volumen',
  `BAsofreitext` varchar(254) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Freitext für die BA Punkt sonstige',
  `gefstufe` varchar(1) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Gefahrenstufe A,B,C oder leer',
  `BAfreitext` varchar(750) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Freitext für die Ausgabe oberhalb der Schutzmassnahmen'
) ENGINE=MyISAM AUTO_INCREMENT=261 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `anlagenart`
--

DROP TABLE IF EXISTS `anlagenart`;
CREATE TABLE IF NOT EXISTS `anlagenart` (
  `art` varchar(20) COLLATE latin1_general_ci NOT NULL,
  `erlaeuterung` varchar(150) COLLATE latin1_general_ci NOT NULL,
  `typ` varchar(10) COLLATE latin1_general_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `anlagenbatexte`
--

DROP TABLE IF EXISTS `anlagenbatexte`;
CREATE TABLE IF NOT EXISTS `anlagenbatexte` (
  `anlage` int(10) NOT NULL COMMENT 'Anlagenindex',
  `textid` int(2) NOT NULL COMMENT 'BAtextindex',
  `benutzer` varchar(40) COLLATE latin1_general_ci NOT NULL COMMENT 'Benutzer',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `anlagendoku`
--

DROP TABLE IF EXISTS `anlagendoku`;
CREATE TABLE IF NOT EXISTS `anlagendoku` (
  `anlage` varchar(10) NOT NULL DEFAULT '0',
  `dok` int(10) NOT NULL,
  `datum` date NOT NULL DEFAULT '0000-00-00',
  `datwvl` date DEFAULT NULL,
  `benutzer` varchar(30) NOT NULL DEFAULT '',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `anlagenstoffe`
--

DROP TABLE IF EXISTS `anlagenstoffe`;
CREATE TABLE IF NOT EXISTS `anlagenstoffe` (
  `anlage` varchar(10) COLLATE latin1_general_ci NOT NULL COMMENT 'Anlagen ID',
`pos` int(11) NOT NULL COMMENT 'lfd. Nr.',
  `stoff` int(5) NOT NULL COMMENT 'Stoffe',
  `lfdnr` int(2) NOT NULL COMMENT 'über diese Nr wird die SAP-Matnr identifiziert Tabelle: stoffdatensap ',
  `menge` decimal(9,2) NOT NULL,
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL,
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `anlagenstruktur`
--

DROP TABLE IF EXISTS `anlagenstruktur`;
CREATE TABLE IF NOT EXISTS `anlagenstruktur` (
  `anlage` varchar(10) COLLATE latin1_general_ci NOT NULL DEFAULT '',
  `ueberanlage` varchar(10) COLLATE latin1_general_ci DEFAULT NULL,
  `benutzer` varchar(30) COLLATE latin1_general_ci DEFAULT NULL,
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `avv`
--

DROP TABLE IF EXISTS `avv`;
CREATE TABLE IF NOT EXISTS `avv` (
`id` int(11) NOT NULL,
  `avv` varchar(13) COLLATE latin1_general_ci NOT NULL,
  `bezeichnung` varchar(350) COLLATE latin1_general_ci NOT NULL
) ENGINE=InnoDB AUTO_INCREMENT=971 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `befoerderer`
--

DROP TABLE IF EXISTS `befoerderer`;
CREATE TABLE IF NOT EXISTS `befoerderer` (
`id` int(5) NOT NULL,
  `befoerderer` int(5) NOT NULL,
  `nummer` varchar(30) COLLATE latin1_general_ci DEFAULT NULL,
  `zertifikat` varchar(100) COLLATE latin1_general_ci DEFAULT NULL,
  `gueltig` date DEFAULT NULL,
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL,
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` int(1) DEFAULT NULL
) ENGINE=MyISAM AUTO_INCREMENT=116 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `befzertifikate`
--

DROP TABLE IF EXISTS `befzertifikate`;
CREATE TABLE IF NOT EXISTS `befzertifikate` (
  `id` varchar(10) NOT NULL DEFAULT '0',
`pos` int(2) NOT NULL,
  `datum` date NOT NULL DEFAULT '0000-00-00',
  `name` varchar(50) NOT NULL DEFAULT '',
  `intname` varchar(30) NOT NULL DEFAULT '',
  `intext` varchar(3) NOT NULL DEFAULT '',
  `vorschaubild` varchar(20) NOT NULL DEFAULT '',
  `bezeichnung` varchar(128) NOT NULL DEFAULT '',
  `benutzer` varchar(30) NOT NULL DEFAULT '',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `betreiber`
--

DROP TABLE IF EXISTS `betreiber`;
CREATE TABLE IF NOT EXISTS `betreiber` (
`nr` int(11) NOT NULL,
  `name` varchar(60) COLLATE latin1_general_ci NOT NULL,
  `postfach` varchar(20) COLLATE latin1_general_ci NOT NULL,
  `plz` varchar(6) COLLATE latin1_general_ci NOT NULL,
  `ort` varchar(30) COLLATE latin1_general_ci NOT NULL,
  `bundesland` varchar(20) COLLATE latin1_general_ci NOT NULL,
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL,
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `dokumente`
--

DROP TABLE IF EXISTS `dokumente`;
CREATE TABLE IF NOT EXISTS `dokumente` (
`id` int(10) NOT NULL,
  `datum` date NOT NULL DEFAULT '0000-00-00',
  `name` varchar(80) NOT NULL DEFAULT '',
  `intname` varchar(30) NOT NULL DEFAULT '',
  `intext` varchar(3) NOT NULL DEFAULT '',
  `vorschaubild` varchar(20) NOT NULL DEFAULT '',
  `bezeichnung` varchar(256) NOT NULL DEFAULT '',
  `benutzer` varchar(30) NOT NULL DEFAULT '',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `datwvl` date DEFAULT NULL COMMENT 'Datum der Wiedervorlage',
  `benutzeranlage` varchar(30) NOT NULL COMMENT 'Benutzer der das Dokument hochgeladen hat',
  `datumanlage` date NOT NULL COMMENT 'Datum des Hochladens',
  `beschreibung` varchar(256) DEFAULT NULL,
  `recht` int(3) DEFAULT NULL
) ENGINE=MyISAM AUTO_INCREMENT=2347 DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `entsorger`
--

DROP TABLE IF EXISTS `entsorger`;
CREATE TABLE IF NOT EXISTS `entsorger` (
`id` int(5) NOT NULL,
  `entsorger` int(5) DEFAULT NULL,
  `nummer` varchar(30) COLLATE latin1_general_ci DEFAULT NULL,
  `zertifikat` varchar(40) COLLATE latin1_general_ci DEFAULT NULL,
  `gueltig` date DEFAULT NULL,
  `esa` varchar(60) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Entsorgungsanlage',
  `benutzer` varchar(30) COLLATE latin1_general_ci DEFAULT NULL,
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` int(1) DEFAULT NULL COMMENT '0 = ok, 1 = bearbeitet, 2= unbearbeitet'
) ENGINE=MyISAM AUTO_INCREMENT=263 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `entsorgungsnachweise`
--

DROP TABLE IF EXISTS `entsorgungsnachweise`;
CREATE TABLE IF NOT EXISTS `entsorgungsnachweise` (
`id` int(5) NOT NULL,
  `nachweisnr` varchar(40) COLLATE latin1_general_ci DEFAULT NULL,
  `nachweisart` varchar(30) COLLATE latin1_general_ci DEFAULT NULL,
  `nwa` int(1) DEFAULT NULL,
  `erzeuger` int(5) DEFAULT NULL,
  `entsorger` int(5) DEFAULT NULL,
  `abfall` int(5) DEFAULT NULL,
  `erklaerung` varchar(80) COLLATE latin1_general_ci DEFAULT NULL,
  `gueltigkeit` varchar(20) COLLATE latin1_general_ci DEFAULT NULL,
  `gueltig` date DEFAULT NULL,
  `jahresmengemax` decimal(8,2) DEFAULT NULL,
  `befoerderer` int(5) DEFAULT NULL,
  `anfallort` int(5) DEFAULT NULL,
  `aktiv` tinyint(1) DEFAULT '0' COMMENT '0=aktiv; 1=inaktiv',
  `benutzer` varchar(30) COLLATE latin1_general_ci DEFAULT NULL,
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` int(1) DEFAULT NULL
) ENGINE=MyISAM AUTO_INCREMENT=179 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `entzertifikate`
--

DROP TABLE IF EXISTS `entzertifikate`;
CREATE TABLE IF NOT EXISTS `entzertifikate` (
  `id` varchar(10) NOT NULL DEFAULT '0',
`pos` int(2) NOT NULL,
  `datum` date NOT NULL DEFAULT '0000-00-00',
  `name` varchar(50) NOT NULL DEFAULT '',
  `intname` varchar(30) NOT NULL DEFAULT '',
  `intext` varchar(3) NOT NULL DEFAULT '',
  `vorschaubild` varchar(20) NOT NULL DEFAULT '',
  `bezeichnung` varchar(128) NOT NULL DEFAULT '',
  `benutzer` varchar(30) NOT NULL DEFAULT '',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `erzeuger`
--

DROP TABLE IF EXISTS `erzeuger`;
CREATE TABLE IF NOT EXISTS `erzeuger` (
  `id` int(5) NOT NULL,
  `erzeuger` int(5) NOT NULL,
  `erznr` varchar(20) COLLATE latin1_general_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `lieferanten`
--

DROP TABLE IF EXISTS `lieferanten`;
CREATE TABLE IF NOT EXISTS `lieferanten` (
`nr` int(11) NOT NULL COMMENT 'fortlaufende Nr. als Index',
  `id` int(10) DEFAULT NULL,
  `name` varchar(255) COLLATE latin1_general_ci DEFAULT NULL,
  `land` varchar(120) COLLATE latin1_general_ci DEFAULT NULL,
  `strasse` varchar(254) COLLATE latin1_general_ci DEFAULT NULL,
  `plz` varchar(20) COLLATE latin1_general_ci DEFAULT NULL,
  `ort` varchar(120) COLLATE latin1_general_ci DEFAULT NULL,
  `ap` varchar(60) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Ansprechpartner',
  `email` varchar(120) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Email-Adresse',
  `notruf` varchar(254) COLLATE latin1_general_ci DEFAULT NULL,
  `tel` varchar(100) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Telefonnr.',
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL COMMENT 'Benutzername',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel',
  `status` int(1) DEFAULT NULL COMMENT 'Status'
) ENGINE=MyISAM AUTO_INCREMENT=236 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `log_bagef`
--

DROP TABLE IF EXISTS `log_bagef`;
CREATE TABLE IF NOT EXISTS `log_bagef` (
`nr` int(11) NOT NULL COMMENT 'fortlaufende Nummer',
  `datei` varchar(200) COLLATE latin1_general_ci NOT NULL COMMENT 'Name der erzeugten PDF-Datei',
  `stoffid` int(11) NOT NULL COMMENT 'Gefahrstoff',
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL COMMENT 'Wer hat die BA erzeugt',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Wann wurde die BA erzeugt'
) ENGINE=MyISAM AUTO_INCREMENT=1684 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `recht`
--

DROP TABLE IF EXISTS `recht`;
CREATE TABLE IF NOT EXISTS `recht` (
`nr` int(10) NOT NULL COMMENT 'fortlaufend Nummer',
  `kategorie` int(3) NOT NULL,
  `recht` int(3) DEFAULT NULL,
  `typ` int(3) DEFAULT NULL,
  `bemerkung` varchar(50) COLLATE latin1_general_ci NOT NULL,
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL,
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM AUTO_INCREMENT=175 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `rgrundlage`
--

DROP TABLE IF EXISTS `rgrundlage`;
CREATE TABLE IF NOT EXISTS `rgrundlage` (
`nr` int(11) NOT NULL COMMENT 'Index, fortlaufende Nr.',
  `grundlage` varchar(50) COLLATE latin1_general_ci NOT NULL COMMENT 'Rechtsgrundlage',
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL COMMENT 'Benutzer',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel'
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `rkategorie`
--

DROP TABLE IF EXISTS `rkategorie`;
CREATE TABLE IF NOT EXISTS `rkategorie` (
`nr` int(11) NOT NULL COMMENT 'Index, fortlaufende Nr.',
  `kategorie` varchar(40) COLLATE latin1_general_ci NOT NULL COMMENT 'Kategorie',
  `kuerzel` varchar(5) COLLATE latin1_general_ci NOT NULL COMMENT 'Kategorie-Kürzel',
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL COMMENT 'Benutzer',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel'
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `rsaetze`
--

DROP TABLE IF EXISTS `rsaetze`;
CREATE TABLE IF NOT EXISTS `rsaetze` (
  `stoffid` int(5) NOT NULL,
  `bezeichnung` varchar(80) COLLATE latin1_general_ci NOT NULL,
  `lfdnr` int(3) NOT NULL,
  `rsatz` varchar(25) COLLATE latin1_general_ci NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `rtyp`
--

DROP TABLE IF EXISTS `rtyp`;
CREATE TABLE IF NOT EXISTS `rtyp` (
`nr` int(11) NOT NULL COMMENT 'Index, fortlaufende Nr.',
  `typ` varchar(50) COLLATE latin1_general_ci NOT NULL COMMENT 'Rechtstyp',
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL COMMENT 'Benutzer',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel'
) ENGINE=MyISAM AUTO_INCREMENT=181 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `sapnummern`
--

DROP TABLE IF EXISTS `sapnummern`;
CREATE TABLE IF NOT EXISTS `sapnummern` (
  `gefahrstoff` varchar(100) COLLATE latin1_general_ci NOT NULL,
  `sapalt` varchar(20) COLLATE latin1_general_ci NOT NULL,
  `sapneu` varchar(20) COLLATE latin1_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `stoffdaten`
--

DROP TABLE IF EXISTS `stoffdaten`;
CREATE TABLE IF NOT EXISTS `stoffdaten` (
`id` int(5) NOT NULL,
  `name` char(250) COLLATE latin1_general_ci DEFAULT NULL,
  `gefahrstoff` int(1) NOT NULL DEFAULT '1' COMMENT 'Gefahrstoff 1=ja, 0=nein',
  `bez` varchar(256) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'SAP-Stoffbezeichnung',
  `materialnr` varchar(20) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Materialnr',
  `matnralt` varchar(20) COLLATE latin1_general_ci DEFAULT NULL,
  `sapneu` varchar(20) COLLATE latin1_general_ci DEFAULT NULL,
  `sapalt` varchar(20) COLLATE latin1_general_ci DEFAULT NULL,
  `notruf` varchar(40) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Notrufnummer',
  `wgk` varchar(20) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Wassergefährdungsklasse',
  `lieferant` varchar(250) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Lieferant',
  `liefnr` int(5) DEFAULT NULL COMMENT 'Lieferantenschlüssel',
  `lagerklasse` varchar(7) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Lagerklasse',
  `unnr` varchar(10) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'UN-NR',
  `lagerort` varchar(20) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Lagerort',
  `reachkonf` int(1) DEFAULT NULL COMMENT 'REACH konform (0=nein, 1 =ja)',
  `verwsdb` varchar(70) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Verwendung im SdB',
  `verwbetrieb` varchar(70) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Verwendung im Betrieb',
  `bemerkungen` varchar(254) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'allg. Bemerkungen zur BA dieses Gefahrstoffes',
  `abemerkungen` varchar(1000) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'allgemeine Bemerkungen',
  `bemgefahr` varchar(254) COLLATE latin1_general_ci DEFAULT '' COMMENT 'Bemerkungen für den Gefahrenfall',
  `bemschutz` varchar(254) COLLATE latin1_general_ci NOT NULL DEFAULT '' COMMENT 'Bemerkungen für Schutzmaßnahmen',
  `bemerstehilfe` varchar(254) COLLATE latin1_general_ci NOT NULL DEFAULT '' COMMENT 'Bemerkungen für Erste Hilfe',
  `bemmensch` varchar(254) COLLATE latin1_general_ci NOT NULL DEFAULT '' COMMENT 'Bemerkungen für Gefahren für den Menschen',
  `bemarbmed` varchar(254) COLLATE latin1_general_ci NOT NULL DEFAULT '' COMMENT 'Bemerkungen für ArbMedVV',
  `arbmed` int(1) NOT NULL DEFAULT '0' COMMENT 'Arbeitsmedizinische Vorsorge nötig 0=nein, 1=ja',
  `standsdb` varchar(10) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Stand Sicherheitsdatenblatt',
  `erstehilfe` int(1) NOT NULL DEFAULT '1' COMMENT 'Erste Hilfe Level für BA 1-3',
  `erstelldatum` date DEFAULT NULL COMMENT 'Datum der Erstellung',
  `benutzer` varchar(30) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Benutzer der letzten Änderung',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel der letzten Änderung',
  `aktiv` int(11) NOT NULL DEFAULT '1' COMMENT 'Aktiv: 0=nein, 1=ja',
  `feststoff` int(1) DEFAULT NULL COMMENT 'Feststoff = 0, Flüssigkeit = 1',
  `dichte` decimal(7,2) DEFAULT NULL COMMENT 'Dichte des Stoffes zur Umrechung von KG in L',
  `datuminaktiv` datetime DEFAULT NULL COMMENT 'Datum des Inaktiv setzens',
  `benutzerinaktiv` varchar(40) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Benutzer des Inaktiv setzens',
  `status` int(1) DEFAULT NULL,
  `geloescht` int(1) DEFAULT NULL COMMENT 'Gelöscht = 1, Aktiv = 0'
) ENGINE=MyISAM AUTO_INCREMENT=669 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `stoffdatenabteilungen`
--

DROP TABLE IF EXISTS `stoffdatenabteilungen`;
CREATE TABLE IF NOT EXISTS `stoffdatenabteilungen` (
  `gefstoff` int(5) NOT NULL COMMENT 'Gefahrstoff Id',
  `abt` int(5) NOT NULL COMMENT 'Abteilung',
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL COMMENT 'Benutzer',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `stoffdatenbrand`
--

DROP TABLE IF EXISTS `stoffdatenbrand`;
CREATE TABLE IF NOT EXISTS `stoffdatenbrand` (
  `stoffid` int(5) NOT NULL COMMENT 'Stoffdaten Id',
  `brand` int(5) NOT NULL COMMENT 'Brandschutzbekämpfung',
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL COMMENT 'Benutzer',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `stoffdatencas`
--

DROP TABLE IF EXISTS `stoffdatencas`;
CREATE TABLE IF NOT EXISTS `stoffdatencas` (
  `stoffid` int(5) NOT NULL COMMENT 'Stoffdaten Id',
`lfdnr` int(11) NOT NULL,
  `cas` varchar(15) COLLATE latin1_general_ci NOT NULL COMMENT 'CAS-NR',
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL COMMENT 'Benutzer',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `stoffdatendoku`
--

DROP TABLE IF EXISTS `stoffdatendoku`;
CREATE TABLE IF NOT EXISTS `stoffdatendoku` (
  `id` int(5) NOT NULL,
`pos` int(2) NOT NULL,
  `name` varchar(50) COLLATE latin1_general_ci NOT NULL,
  `datei` varchar(50) COLLATE latin1_general_ci NOT NULL,
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL,
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `geloescht` int(1) NOT NULL DEFAULT '0' COMMENT '0=aktiv, 1=gelöscht',
  `loebenutzer` varchar(40) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Benutzer der gelöscht hat'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `stoffdateneuhsaetze`
--

DROP TABLE IF EXISTS `stoffdateneuhsaetze`;
CREATE TABLE IF NOT EXISTS `stoffdateneuhsaetze` (
  `stoffid` int(5) NOT NULL COMMENT 'Stoffdaten Id',
  `hsatz` int(5) NOT NULL COMMENT 'H-Satz',
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL COMMENT 'Benutzer',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `stoffdatengebot`
--

DROP TABLE IF EXISTS `stoffdatengebot`;
CREATE TABLE IF NOT EXISTS `stoffdatengebot` (
  `stoffid` int(5) NOT NULL COMMENT 'Stoffdaten Id',
  `hsatz` int(5) NOT NULL COMMENT 'H-Satz',
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL COMMENT 'Benutzer',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `stoffdatengefkz`
--

DROP TABLE IF EXISTS `stoffdatengefkz`;
CREATE TABLE IF NOT EXISTS `stoffdatengefkz` (
  `stoffid` int(5) NOT NULL COMMENT 'Stoffdaten Id',
  `hsatz` int(5) NOT NULL COMMENT 'H-Satz',
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL COMMENT 'Benutzer',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `stoffdatenhsaetze`
--

DROP TABLE IF EXISTS `stoffdatenhsaetze`;
CREATE TABLE IF NOT EXISTS `stoffdatenhsaetze` (
  `stoffid` int(5) NOT NULL COMMENT 'Stoffdaten Id',
  `hsatz` int(5) NOT NULL COMMENT 'H-Satz',
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL COMMENT 'Benutzer',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `stoffdatenpsaetze`
--

DROP TABLE IF EXISTS `stoffdatenpsaetze`;
CREATE TABLE IF NOT EXISTS `stoffdatenpsaetze` (
  `stoffid` int(5) NOT NULL COMMENT 'Stoffdaten Id',
  `hsatz` int(5) NOT NULL COMMENT 'H-Satz',
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL COMMENT 'Benutzer',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `stoffdatensap`
--

DROP TABLE IF EXISTS `stoffdatensap`;
CREATE TABLE IF NOT EXISTS `stoffdatensap` (
  `stoffid` int(5) NOT NULL COMMENT 'Stoffdaten Id',
`lfdnr` int(2) NOT NULL,
  `matnr` varchar(40) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'SAP-Materialnr',
  `matnralt` varchar(20) COLLATE latin1_general_ci DEFAULT NULL,
  `sapneu` varchar(20) COLLATE latin1_general_ci DEFAULT NULL,
  `sapalt` varchar(20) COLLATE latin1_general_ci DEFAULT NULL,
  `bezeichnung` varchar(256) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'SAP-Stoffbezeichnung',
  `gebinde` varchar(60) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Gebindegröße z.B. Eimer, Fass etc.',
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL COMMENT 'Benutzer',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `stoffdatenschutz`
--

DROP TABLE IF EXISTS `stoffdatenschutz`;
CREATE TABLE IF NOT EXISTS `stoffdatenschutz` (
  `stoffid` int(5) NOT NULL COMMENT 'Stoffdaten Id',
  `schutz` int(5) NOT NULL COMMENT 'Brandschutzbekämpfung',
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL COMMENT 'Benutzer',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `tab_abteilungen`
--

DROP TABLE IF EXISTS `tab_abteilungen`;
CREATE TABLE IF NOT EXISTS `tab_abteilungen` (
`nr` int(3) NOT NULL COMMENT 'fortlaufende Nummer',
  `abt` varchar(20) COLLATE latin1_general_ci NOT NULL COMMENT 'H-Satz Nr',
  `bezeichnung` varchar(256) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Bezeichnung',
  `abtleiter` varchar(40) COLLATE latin1_general_ci DEFAULT NULL,
  `vorname` varchar(40) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Vorname Abtleiter',
  `nachname` varchar(40) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Nachname Abtleiter',
  `festnetz` varchar(20) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Telefon Festnetz',
  `mobil` varchar(30) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Telefon Mobil',
  `email` varchar(70) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Email',
  `benutzer` varchar(30) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Benutzer',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel'
) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `tab_ba_texte`
--

DROP TABLE IF EXISTS `tab_ba_texte`;
CREATE TABLE IF NOT EXISTS `tab_ba_texte` (
`id` int(2) NOT NULL COMMENT 'Index',
  `sorter` int(2) NOT NULL,
  `text` varchar(254) COLLATE latin1_general_ci NOT NULL COMMENT 'zu druckende Text',
  `benutzer` varchar(40) COLLATE latin1_general_ci NOT NULL COMMENT 'anlegende Benutzer',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'letzte Änderung'
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `tab_gebinde`
--

DROP TABLE IF EXISTS `tab_gebinde`;
CREATE TABLE IF NOT EXISTS `tab_gebinde` (
`id` int(2) NOT NULL COMMENT 'Indexnummer',
  `gebinde` varchar(60) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Gebindebezeichnung',
  `menge` decimal(6,1) DEFAULT NULL COMMENT 'Menge pro Gebinde',
  `einheit` varchar(2) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Einheit je Gebindemenge',
  `benutzer` varchar(40) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Benutzer der letzten Änderung',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitpunkt der letzten Änderung'
) ENGINE=MyISAM AUTO_INCREMENT=84 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `tab_gef_brand`
--

DROP TABLE IF EXISTS `tab_gef_brand`;
CREATE TABLE IF NOT EXISTS `tab_gef_brand` (
  `id` int(11) NOT NULL COMMENT 'fortlaufende Nummer als Index',
  `sorter` int(2) NOT NULL COMMENT 'Sortierkriterium',
  `bezeichnung` varchar(124) COLLATE latin1_general_ci NOT NULL COMMENT 'Bezeichnung der Brandbekämpfungsmaßnahmen'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `tab_gef_inhalt`
--

DROP TABLE IF EXISTS `tab_gef_inhalt`;
CREATE TABLE IF NOT EXISTS `tab_gef_inhalt` (
  `cas` varchar(40) COLLATE latin1_general_ci NOT NULL,
  `name` char(250) COLLATE latin1_general_ci NOT NULL,
  `ag1` varchar(15) COLLATE latin1_general_ci NOT NULL COMMENT 'Grenzwert in ml/m3 (ppm)',
  `ag2` varchar(15) COLLATE latin1_general_ci NOT NULL COMMENT 'Grenzwert in mg/m3',
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL,
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` int(1) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `tab_gef_schutz`
--

DROP TABLE IF EXISTS `tab_gef_schutz`;
CREATE TABLE IF NOT EXISTS `tab_gef_schutz` (
  `id` int(11) NOT NULL COMMENT 'fortlaufende Nummer als Index',
  `sorter` int(2) NOT NULL COMMENT 'Sortierkriterium',
  `bezeichnung` varchar(124) COLLATE latin1_general_ci NOT NULL COMMENT 'Bezeichnung der Schutzausrüstung'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `tab_sachverst`
--

DROP TABLE IF EXISTS `tab_sachverst`;
CREATE TABLE IF NOT EXISTS `tab_sachverst` (
`nr` int(3) NOT NULL COMMENT 'fortlaufende Nr. als Index',
  `name` varchar(255) COLLATE latin1_general_ci DEFAULT NULL,
  `land` varchar(120) COLLATE latin1_general_ci DEFAULT NULL,
  `strasse` varchar(254) COLLATE latin1_general_ci DEFAULT NULL,
  `plz` varchar(20) COLLATE latin1_general_ci DEFAULT NULL,
  `ort` varchar(120) COLLATE latin1_general_ci DEFAULT NULL,
  `ap` varchar(60) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Ansprechpartner',
  `email` varchar(120) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Email-Adresse',
  `notruf` varchar(254) COLLATE latin1_general_ci DEFAULT NULL,
  `tel` varchar(100) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Telefonnr.',
  `benutzer` varchar(30) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Benutzername',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel',
  `status` int(1) NOT NULL DEFAULT '0' COMMENT 'Status'
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `tab_saetzeeuh`
--

DROP TABLE IF EXISTS `tab_saetzeeuh`;
CREATE TABLE IF NOT EXISTS `tab_saetzeeuh` (
`nr` int(11) NOT NULL COMMENT 'fortlaufende Nummer',
  `satz` varchar(10) COLLATE latin1_general_ci NOT NULL COMMENT 'H-Satz Nr',
  `bezeichnung` varchar(256) COLLATE latin1_general_ci NOT NULL COMMENT 'Bezeichnung',
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL COMMENT 'Benutzer',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel'
) ENGINE=MyISAM AUTO_INCREMENT=35 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `tab_saetzegebot`
--

DROP TABLE IF EXISTS `tab_saetzegebot`;
CREATE TABLE IF NOT EXISTS `tab_saetzegebot` (
`nr` int(11) NOT NULL COMMENT 'fortlaufende Nummer',
  `datei` varchar(40) COLLATE latin1_general_ci NOT NULL COMMENT 'Grafikdateiname incl. Pfad',
  `prtdatei` varchar(100) COLLATE latin1_general_ci NOT NULL,
  `bezeichnung` varchar(256) COLLATE latin1_general_ci NOT NULL COMMENT 'Bezeichnung',
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL COMMENT 'Benutzer',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel'
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `tab_saetzegefkz`
--

DROP TABLE IF EXISTS `tab_saetzegefkz`;
CREATE TABLE IF NOT EXISTS `tab_saetzegefkz` (
`nr` int(11) NOT NULL COMMENT 'fortlaufende Nummer',
  `datei` varchar(30) COLLATE latin1_general_ci NOT NULL COMMENT 'Grafikdateiname incl. Pfad',
  `prtdatei` varchar(100) COLLATE latin1_general_ci NOT NULL,
  `bezeichnung` varchar(256) COLLATE latin1_general_ci NOT NULL COMMENT 'Bezeichnung',
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL COMMENT 'Benutzer',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel'
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `tab_saetzeh`
--

DROP TABLE IF EXISTS `tab_saetzeh`;
CREATE TABLE IF NOT EXISTS `tab_saetzeh` (
`nr` int(11) NOT NULL COMMENT 'fortlaufende Nummer',
  `satz` varchar(20) COLLATE latin1_general_ci NOT NULL COMMENT 'H-Satz Nr',
  `bezeichnung` varchar(256) COLLATE latin1_general_ci NOT NULL COMMENT 'Bezeichnung',
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL COMMENT 'Benutzer',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel'
) ENGINE=MyISAM AUTO_INCREMENT=88 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `tab_saetzep`
--

DROP TABLE IF EXISTS `tab_saetzep`;
CREATE TABLE IF NOT EXISTS `tab_saetzep` (
`nr` int(11) NOT NULL COMMENT 'fortlaufende Nummer',
  `satz` varchar(20) COLLATE latin1_general_ci NOT NULL COMMENT 'H-Satz Nr',
  `bezeichnung` varchar(256) COLLATE latin1_general_ci NOT NULL COMMENT 'Bezeichnung',
  `erstehilfe` int(1) NOT NULL COMMENT '1=Verschlucken, 2=Haut, 3=Augen, 4=allg, 5=atmen',
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL COMMENT 'Benutzer',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Zeitstempel'
) ENGINE=MyISAM AUTO_INCREMENT=145 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `tab_stoerfall`
--

DROP TABLE IF EXISTS `tab_stoerfall`;
CREATE TABLE IF NOT EXISTS `tab_stoerfall` (
`id` int(5) NOT NULL,
  `stoerfallvo` varchar(10) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Stoffnr. Störfall VO',
  `einzelstoff` varchar(350) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Einzelstoff',
  `casnr` varchar(15) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'CAS-Nr',
  `benutzer` varchar(30) COLLATE latin1_general_ci NOT NULL,
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB AUTO_INCREMENT=85 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
`uid` int(4) NOT NULL,
  `name` varchar(30) COLLATE latin1_general_ci NOT NULL DEFAULT '',
  `password` varchar(10) COLLATE latin1_general_ci NOT NULL DEFAULT '',
  `nachname` varchar(30) COLLATE latin1_general_ci NOT NULL DEFAULT '',
  `vorname` varchar(30) COLLATE latin1_general_ci NOT NULL DEFAULT '',
  `gruppe` int(3) NOT NULL DEFAULT '0',
  `abteilung` int(3) DEFAULT NULL COMMENT 'Abteilungsschlüssel',
  `matyp` int(1) DEFAULT NULL COMMENT 'Mitabreitertyp 0=MA, 1=stv., 2 Abtleiter',
  `email` varchar(80) COLLATE latin1_general_ci DEFAULT NULL,
  `festnetz` varchar(20) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Festnetztelefon',
  `mobil` varchar(30) COLLATE latin1_general_ci DEFAULT NULL COMMENT 'Mobiltelefon',
  `verteiler` int(1) NOT NULL DEFAULT '0',
  `logins` int(3) NOT NULL DEFAULT '0',
  `letzterlogin` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `benutzer` varchar(30) COLLATE latin1_general_ci DEFAULT NULL,
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM AUTO_INCREMENT=105 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `usergruppen`
--

DROP TABLE IF EXISTS `usergruppen`;
CREATE TABLE IF NOT EXISTS `usergruppen` (
  `gruppe` int(3) NOT NULL DEFAULT '0' COMMENT 'Gruppennummer',
  `werk` char(2) COLLATE latin1_general_ci NOT NULL DEFAULT '' COMMENT 'erk = 01 für Wetzlar',
  `name` varchar(30) COLLATE latin1_general_ci NOT NULL DEFAULT '' COMMENT 'Name der Gruppe',
  `verwaltung` varchar(4) COLLATE latin1_general_ci NOT NULL COMMENT '1. Menü, 2. Unternehmensangabe, 2. Benutzer, 3. Adressen',
  `stammdaten` varchar(9) COLLATE latin1_general_ci NOT NULL COMMENT '1. Menü, 2. Recht, 3. Rechtsgrundlagen, 4. Typ, 5. Abteilungen, 6. Lieferanten, 7. Sachverst., 8. Inhaltsstoffe, 9. Gebinde',
  `abfallvorgaenge` varchar(4) COLLATE latin1_general_ci NOT NULL COMMENT '1. Menü, 2. Vorgänge, 3. Schlacke, 4. Berichte',
  `abfallstammdaten` varchar(5) COLLATE latin1_general_ci NOT NULL COMMENT '1. Menü, 2. Abfälle, 3 Entsorger, 4. Nachweise, 5. Beförderer',
  `anlagen` varchar(9) COLLATE latin1_general_ci NOT NULL COMMENT '1. Menü, 2. Anlagen, 3. Dokumente, 4-8 Anlagendaten, 9 Auswertungen',
  `gefahrstoffe` varchar(9) COLLATE latin1_general_ci NOT NULL COMMENT '1. Menü, 2. Alle Gef.st., 3. Abschn 1, 4. Abschn 2, 5. Abschn 3',
  `benutzer` char(2) COLLATE latin1_general_ci NOT NULL DEFAULT '' COMMENT 'Benutzer der letzen Änderung',
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Tabellenstruktur für Tabelle `vorgaenge`
--

DROP TABLE IF EXISTS `vorgaenge`;
CREATE TABLE IF NOT EXISTS `vorgaenge` (
`id` int(5) NOT NULL,
  `datum` varchar(20) COLLATE latin1_general_ci DEFAULT NULL,
  `datum2` date DEFAULT NULL,
  `abfall` int(5) DEFAULT NULL,
  `gefaehrlich` int(1) DEFAULT NULL COMMENT 'gefährlicher Abfall = 1',
  `menge` decimal(8,2) DEFAULT NULL,
  `entsorgungsnachweis` int(5) DEFAULT NULL,
  `sammelentsorgung` int(1) DEFAULT NULL,
  `erzeuger` int(5) DEFAULT NULL,
  `befoerderer` int(5) DEFAULT NULL,
  `entsorger` int(5) DEFAULT NULL,
  `blatt5altgold` int(1) DEFAULT NULL,
  `kostenent` decimal(12,2) DEFAULT NULL,
  `kosttrans` decimal(12,2) DEFAULT NULL,
  `kostsonstig` decimal(12,2) DEFAULT NULL,
  `kosterst` decimal(12,2) DEFAULT NULL,
  `befoerderer2` int(5) DEFAULT NULL,
  `befoerderer3` int(5) DEFAULT NULL,
  `befoerderer4` int(5) DEFAULT NULL,
  `nachweisnur` varchar(20) COLLATE latin1_general_ci DEFAULT NULL,
  `anfallorte` int(5) DEFAULT NULL,
  `bauabfall` int(1) DEFAULT NULL,
  `benutzer` varchar(30) COLLATE latin1_general_ci DEFAULT NULL,
  `zeitstempel` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `status` int(1) DEFAULT NULL,
  `bemerkungen` varchar(256) COLLATE latin1_general_ci DEFAULT NULL,
  `verwertbeseit` int(1) DEFAULT NULL
) ENGINE=MyISAM AUTO_INCREMENT=26799 DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

--
-- Indizes der exportierten Tabellen
--

--
-- Indizes für die Tabelle `abfaelle`
--
ALTER TABLE `abfaelle`
 ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `adressen`
--
ALTER TABLE `adressen`
 ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `anfallorte`
--
ALTER TABLE `anfallorte`
 ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `anlagen`
--
ALTER TABLE `anlagen`
 ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `anlagenart`
--
ALTER TABLE `anlagenart`
 ADD PRIMARY KEY (`art`);

--
-- Indizes für die Tabelle `anlagenbatexte`
--
ALTER TABLE `anlagenbatexte`
 ADD PRIMARY KEY (`anlage`,`textid`);

--
-- Indizes für die Tabelle `anlagendoku`
--
ALTER TABLE `anlagendoku`
 ADD PRIMARY KEY (`anlage`,`dok`);

--
-- Indizes für die Tabelle `anlagenstoffe`
--
ALTER TABLE `anlagenstoffe`
 ADD PRIMARY KEY (`anlage`,`pos`);

--
-- Indizes für die Tabelle `anlagenstruktur`
--
ALTER TABLE `anlagenstruktur`
 ADD PRIMARY KEY (`anlage`);

--
-- Indizes für die Tabelle `avv`
--
ALTER TABLE `avv`
 ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `befoerderer`
--
ALTER TABLE `befoerderer`
 ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `befzertifikate`
--
ALTER TABLE `befzertifikate`
 ADD PRIMARY KEY (`id`,`pos`);

--
-- Indizes für die Tabelle `betreiber`
--
ALTER TABLE `betreiber`
 ADD PRIMARY KEY (`nr`);

--
-- Indizes für die Tabelle `dokumente`
--
ALTER TABLE `dokumente`
 ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `entsorger`
--
ALTER TABLE `entsorger`
 ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `entsorgungsnachweise`
--
ALTER TABLE `entsorgungsnachweise`
 ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `entzertifikate`
--
ALTER TABLE `entzertifikate`
 ADD PRIMARY KEY (`id`,`pos`);

--
-- Indizes für die Tabelle `erzeuger`
--
ALTER TABLE `erzeuger`
 ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `lieferanten`
--
ALTER TABLE `lieferanten`
 ADD PRIMARY KEY (`nr`);

--
-- Indizes für die Tabelle `log_bagef`
--
ALTER TABLE `log_bagef`
 ADD PRIMARY KEY (`nr`);

--
-- Indizes für die Tabelle `recht`
--
ALTER TABLE `recht`
 ADD PRIMARY KEY (`nr`);

--
-- Indizes für die Tabelle `rgrundlage`
--
ALTER TABLE `rgrundlage`
 ADD PRIMARY KEY (`nr`);

--
-- Indizes für die Tabelle `rkategorie`
--
ALTER TABLE `rkategorie`
 ADD PRIMARY KEY (`nr`);

--
-- Indizes für die Tabelle `rsaetze`
--
ALTER TABLE `rsaetze`
 ADD PRIMARY KEY (`bezeichnung`,`lfdnr`);

--
-- Indizes für die Tabelle `rtyp`
--
ALTER TABLE `rtyp`
 ADD PRIMARY KEY (`nr`);

--
-- Indizes für die Tabelle `stoffdaten`
--
ALTER TABLE `stoffdaten`
 ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `stoffdatenabteilungen`
--
ALTER TABLE `stoffdatenabteilungen`
 ADD PRIMARY KEY (`gefstoff`,`abt`);

--
-- Indizes für die Tabelle `stoffdatenbrand`
--
ALTER TABLE `stoffdatenbrand`
 ADD PRIMARY KEY (`stoffid`,`brand`);

--
-- Indizes für die Tabelle `stoffdatencas`
--
ALTER TABLE `stoffdatencas`
 ADD PRIMARY KEY (`stoffid`,`lfdnr`);

--
-- Indizes für die Tabelle `stoffdatendoku`
--
ALTER TABLE `stoffdatendoku`
 ADD PRIMARY KEY (`id`,`pos`);

--
-- Indizes für die Tabelle `stoffdateneuhsaetze`
--
ALTER TABLE `stoffdateneuhsaetze`
 ADD PRIMARY KEY (`stoffid`,`hsatz`);

--
-- Indizes für die Tabelle `stoffdatengebot`
--
ALTER TABLE `stoffdatengebot`
 ADD PRIMARY KEY (`stoffid`,`hsatz`);

--
-- Indizes für die Tabelle `stoffdatengefkz`
--
ALTER TABLE `stoffdatengefkz`
 ADD PRIMARY KEY (`stoffid`,`hsatz`);

--
-- Indizes für die Tabelle `stoffdatenhsaetze`
--
ALTER TABLE `stoffdatenhsaetze`
 ADD PRIMARY KEY (`stoffid`,`hsatz`);

--
-- Indizes für die Tabelle `stoffdatenpsaetze`
--
ALTER TABLE `stoffdatenpsaetze`
 ADD PRIMARY KEY (`stoffid`,`hsatz`);

--
-- Indizes für die Tabelle `stoffdatensap`
--
ALTER TABLE `stoffdatensap`
 ADD PRIMARY KEY (`stoffid`,`lfdnr`);

--
-- Indizes für die Tabelle `stoffdatenschutz`
--
ALTER TABLE `stoffdatenschutz`
 ADD PRIMARY KEY (`stoffid`,`schutz`);

--
-- Indizes für die Tabelle `tab_abteilungen`
--
ALTER TABLE `tab_abteilungen`
 ADD PRIMARY KEY (`nr`);

--
-- Indizes für die Tabelle `tab_ba_texte`
--
ALTER TABLE `tab_ba_texte`
 ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `tab_gebinde`
--
ALTER TABLE `tab_gebinde`
 ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `tab_gef_brand`
--
ALTER TABLE `tab_gef_brand`
 ADD PRIMARY KEY (`bezeichnung`), ADD UNIQUE KEY `bezeichnung` (`bezeichnung`);

--
-- Indizes für die Tabelle `tab_gef_inhalt`
--
ALTER TABLE `tab_gef_inhalt`
 ADD PRIMARY KEY (`cas`);

--
-- Indizes für die Tabelle `tab_gef_schutz`
--
ALTER TABLE `tab_gef_schutz`
 ADD PRIMARY KEY (`id`), ADD UNIQUE KEY `bezeichnung` (`bezeichnung`);

--
-- Indizes für die Tabelle `tab_sachverst`
--
ALTER TABLE `tab_sachverst`
 ADD PRIMARY KEY (`nr`);

--
-- Indizes für die Tabelle `tab_saetzeeuh`
--
ALTER TABLE `tab_saetzeeuh`
 ADD PRIMARY KEY (`nr`), ADD UNIQUE KEY `EUH-Saetze` (`satz`);

--
-- Indizes für die Tabelle `tab_saetzegebot`
--
ALTER TABLE `tab_saetzegebot`
 ADD PRIMARY KEY (`nr`);

--
-- Indizes für die Tabelle `tab_saetzegefkz`
--
ALTER TABLE `tab_saetzegefkz`
 ADD PRIMARY KEY (`nr`);

--
-- Indizes für die Tabelle `tab_saetzeh`
--
ALTER TABLE `tab_saetzeh`
 ADD PRIMARY KEY (`nr`);

--
-- Indizes für die Tabelle `tab_saetzep`
--
ALTER TABLE `tab_saetzep`
 ADD PRIMARY KEY (`nr`), ADD UNIQUE KEY `P-Satz` (`satz`);

--
-- Indizes für die Tabelle `tab_stoerfall`
--
ALTER TABLE `tab_stoerfall`
 ADD PRIMARY KEY (`id`);

--
-- Indizes für die Tabelle `user`
--
ALTER TABLE `user`
 ADD PRIMARY KEY (`uid`);

--
-- Indizes für die Tabelle `usergruppen`
--
ALTER TABLE `usergruppen`
 ADD PRIMARY KEY (`gruppe`);

--
-- Indizes für die Tabelle `vorgaenge`
--
ALTER TABLE `vorgaenge`
 ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT für exportierte Tabellen
--

--
-- AUTO_INCREMENT für Tabelle `abfaelle`
--
ALTER TABLE `abfaelle`
MODIFY `id` int(4) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=210;
--
-- AUTO_INCREMENT für Tabelle `adressen`
--
ALTER TABLE `adressen`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=263;
--
-- AUTO_INCREMENT für Tabelle `anfallorte`
--
ALTER TABLE `anfallorte`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=194;
--
-- AUTO_INCREMENT für Tabelle `anlagen`
--
ALTER TABLE `anlagen`
MODIFY `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'fortlaufende Nummer als Primärindex',AUTO_INCREMENT=261;
--
-- AUTO_INCREMENT für Tabelle `anlagenstoffe`
--
ALTER TABLE `anlagenstoffe`
MODIFY `pos` int(11) NOT NULL AUTO_INCREMENT COMMENT 'lfd. Nr.';
--
-- AUTO_INCREMENT für Tabelle `avv`
--
ALTER TABLE `avv`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=971;
--
-- AUTO_INCREMENT für Tabelle `befoerderer`
--
ALTER TABLE `befoerderer`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=116;
--
-- AUTO_INCREMENT für Tabelle `befzertifikate`
--
ALTER TABLE `befzertifikate`
MODIFY `pos` int(2) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT für Tabelle `betreiber`
--
ALTER TABLE `betreiber`
MODIFY `nr` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT für Tabelle `dokumente`
--
ALTER TABLE `dokumente`
MODIFY `id` int(10) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2347;
--
-- AUTO_INCREMENT für Tabelle `entsorger`
--
ALTER TABLE `entsorger`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=263;
--
-- AUTO_INCREMENT für Tabelle `entsorgungsnachweise`
--
ALTER TABLE `entsorgungsnachweise`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=179;
--
-- AUTO_INCREMENT für Tabelle `entzertifikate`
--
ALTER TABLE `entzertifikate`
MODIFY `pos` int(2) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT für Tabelle `lieferanten`
--
ALTER TABLE `lieferanten`
MODIFY `nr` int(11) NOT NULL AUTO_INCREMENT COMMENT 'fortlaufende Nr. als Index',AUTO_INCREMENT=236;
--
-- AUTO_INCREMENT für Tabelle `log_bagef`
--
ALTER TABLE `log_bagef`
MODIFY `nr` int(11) NOT NULL AUTO_INCREMENT COMMENT 'fortlaufende Nummer',AUTO_INCREMENT=1684;
--
-- AUTO_INCREMENT für Tabelle `recht`
--
ALTER TABLE `recht`
MODIFY `nr` int(10) NOT NULL AUTO_INCREMENT COMMENT 'fortlaufend Nummer',AUTO_INCREMENT=175;
--
-- AUTO_INCREMENT für Tabelle `rgrundlage`
--
ALTER TABLE `rgrundlage`
MODIFY `nr` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Index, fortlaufende Nr.',AUTO_INCREMENT=15;
--
-- AUTO_INCREMENT für Tabelle `rkategorie`
--
ALTER TABLE `rkategorie`
MODIFY `nr` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Index, fortlaufende Nr.',AUTO_INCREMENT=10;
--
-- AUTO_INCREMENT für Tabelle `rtyp`
--
ALTER TABLE `rtyp`
MODIFY `nr` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Index, fortlaufende Nr.',AUTO_INCREMENT=181;
--
-- AUTO_INCREMENT für Tabelle `stoffdaten`
--
ALTER TABLE `stoffdaten`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=669;
--
-- AUTO_INCREMENT für Tabelle `stoffdatencas`
--
ALTER TABLE `stoffdatencas`
MODIFY `lfdnr` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT für Tabelle `stoffdatendoku`
--
ALTER TABLE `stoffdatendoku`
MODIFY `pos` int(2) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT für Tabelle `stoffdatensap`
--
ALTER TABLE `stoffdatensap`
MODIFY `lfdnr` int(2) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT für Tabelle `tab_abteilungen`
--
ALTER TABLE `tab_abteilungen`
MODIFY `nr` int(3) NOT NULL AUTO_INCREMENT COMMENT 'fortlaufende Nummer',AUTO_INCREMENT=20;
--
-- AUTO_INCREMENT für Tabelle `tab_ba_texte`
--
ALTER TABLE `tab_ba_texte`
MODIFY `id` int(2) NOT NULL AUTO_INCREMENT COMMENT 'Index',AUTO_INCREMENT=23;
--
-- AUTO_INCREMENT für Tabelle `tab_gebinde`
--
ALTER TABLE `tab_gebinde`
MODIFY `id` int(2) NOT NULL AUTO_INCREMENT COMMENT 'Indexnummer',AUTO_INCREMENT=84;
--
-- AUTO_INCREMENT für Tabelle `tab_sachverst`
--
ALTER TABLE `tab_sachverst`
MODIFY `nr` int(3) NOT NULL AUTO_INCREMENT COMMENT 'fortlaufende Nr. als Index',AUTO_INCREMENT=3;
--
-- AUTO_INCREMENT für Tabelle `tab_saetzeeuh`
--
ALTER TABLE `tab_saetzeeuh`
MODIFY `nr` int(11) NOT NULL AUTO_INCREMENT COMMENT 'fortlaufende Nummer',AUTO_INCREMENT=35;
--
-- AUTO_INCREMENT für Tabelle `tab_saetzegebot`
--
ALTER TABLE `tab_saetzegebot`
MODIFY `nr` int(11) NOT NULL AUTO_INCREMENT COMMENT 'fortlaufende Nummer',AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT für Tabelle `tab_saetzegefkz`
--
ALTER TABLE `tab_saetzegefkz`
MODIFY `nr` int(11) NOT NULL AUTO_INCREMENT COMMENT 'fortlaufende Nummer',AUTO_INCREMENT=12;
--
-- AUTO_INCREMENT für Tabelle `tab_saetzeh`
--
ALTER TABLE `tab_saetzeh`
MODIFY `nr` int(11) NOT NULL AUTO_INCREMENT COMMENT 'fortlaufende Nummer',AUTO_INCREMENT=88;
--
-- AUTO_INCREMENT für Tabelle `tab_saetzep`
--
ALTER TABLE `tab_saetzep`
MODIFY `nr` int(11) NOT NULL AUTO_INCREMENT COMMENT 'fortlaufende Nummer',AUTO_INCREMENT=145;
--
-- AUTO_INCREMENT für Tabelle `tab_stoerfall`
--
ALTER TABLE `tab_stoerfall`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=85;
--
-- AUTO_INCREMENT für Tabelle `user`
--
ALTER TABLE `user`
MODIFY `uid` int(4) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=105;
--
-- AUTO_INCREMENT für Tabelle `vorgaenge`
--
ALTER TABLE `vorgaenge`
MODIFY `id` int(5) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=26799;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
