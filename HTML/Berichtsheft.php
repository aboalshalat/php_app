<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="stylesheet" type="text/css" herf="../CSS/Styless.css" /> -->
    <link rel="stylesheet" type="text/css" href="../CSS/Styles_Desktop.css">
    <link rel="stylesheet" type="text/css" href="../CSS/Styles_Modile.css">
    <link rel="stylesheet" type="text/css" href="../CSS/Styles_Tablet.css">
    <link rel="stylesheet" media="print" href="../CSS/PDF_print.css">
    <title>Berichtsheft</title>
</head>

<body>
<?php include_once('/home/amer/Webentwicklung/PHP_App/HTML/Navigation.php'); ?>

    <header>
        <table border="1" class="Berichtsheft-header-table">
            <tr>
                <td>Name:</td>
                <td>Max</td>
                <td>Vorname:</td>
                <td>Mustermann</td>
                <td>Ausbildungaabteilung:</td>
                <td>IT-Abteilung</td>
            </tr>
            <tr>
                <td>Nr. Ausbildungswoche</td>
                <td>xx</td>
                <td>Von Jahr</td>
                <td>20xx</td>
                <td>Ausbildungsjahr</td>
                <td>x</td>
            </tr>
        </table>
    </header>
    <h1>Ausbildungsnachweis</h1>
    <table border="1">
        <tr>
            <td>Betriebliche Tätigkeiten</td>
        </tr>
        <tr>
            <td>
                <pre>
- Installation eines SQL Adaptive Server Enterprise 11.3 für Testzwecke
- Kopieren der Installationsverzeichnisse
- Installationsverzeichnisse entpacken
- Update der Binaries sydload und sybinit installieren und konfigurieren
- Installation eines Open Clients zu dem SQL Server
- Rechte für die Directories devlib und lib vergeben
- Erstellung der Dokumentation über die SQL Server-Installation
- Schreiben des Ausbildungsnachweises dieser Woche
            </pre>
            </td>
        </tr>
        <tr>
            <td>Unterweisungen, Lehrgespräche, betrieblicher Unterricht, sonstige Schulungen</td>
        </tr>
        <tr>
            <td>
                <pre>
- Einrichtung einer USV, Datenschutz und Urheberrecht, Einführung in die betriebsintern
  genutzte Datenbank
- Subnetting, Web 2.0, Objektorientierte Programmierung im Betrieb
            </pre>
            </td>
        </tr>
        <tr>
            <td>Berufsschule (Unterrichtsthemen)</td>
        </tr>
        <tr>
            <td>
                <pre>
IT-Systeme: Hardwarekomponenten, elektrotechnische Grundkenntnisse, BIOS-Konfiguration
Vernetzte Systeme: ISO/OSI Layer, IP-Adressierung, Subnetting, Verzeichnisdienste
Programmierung und Anwendungsentwicklung: Objektorientierte Programmierung in Java: einfache Klassen, Testtreiber; Entwurfsmuster: Model-View-Controller, Immutable, Singleton
Betriebswirtschaftliche Prozesse: Prozessorientierte Ablauforganisationen
Sozialkunde: Ausbildung und Beruf, Rechte, Wirtschaft und Wirtschaftspolitik
Englisch: Fachenglisch - mündliche und schriftliche Kommunikation
Deutsch: Grundlagen der Präsentation, Arbeitstechniken, Rechtschreibung, Prüfungsvorbereitung
Religion: Respektvoller Umgang mit meinen Mitmenschen 
            </pre>
            </td>
        </tr>
    </table>
    <div>
        <span>Durch die nachfolgenden Unterschriften wird die Richtigkeit und Vollständigkeit der obigen Angaben
            bestätigt.</span>
    </div>
    <table border="1">
        <tr>
            <td>Datum:xx.xx.20xx</td>
            <td>Datum:xx.xx.20xx</td>
            <td>Datum:xx.xx.20xx</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>Auszubildende/-r</td>
            <td>Ausbilder/-in</td>
            <td>Gesetzliche/-r Vertreter/-in</td>
        </tr>
    </table>
    <?php include_once('/home/amer/Webentwicklung/PHP_App/HTML/Footer.php'); ?>
</body>

</html>