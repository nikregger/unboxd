# UNBOXD · Aufgaben M290

## Tim · Datenbank
**Ziel:** Die leere Datenbank steht und läuft fehlerfrei.
1. In DataGrip die Datenbank `unboxd` anlegen
2. 7 Tabellen erstellen, genau in dieser Reihenfolge:
   - `thema` (thema_id, name, mindestalter)
   - `budgetstufe` (stufe_id, name, preis, min_warenwert)
   - `seltenheit` (seltenheit_id, name, drop_chance)
   - `kunde` (kunde_id, vorname, nachname, email, geburtsdatum, adresse)
   - `produkt` (produkt_id, name, bild, warenwert, thema_id, seltenheit_id)
   - `bestellung` (bestellung_id, datum, kunde_id, thema_id, stufe_id)
   - `box_inhalt` (bestellung_id, produkt_id)
3. Pro Tabelle: Primärschlüssel mit AUTO_INCREMENT, passende Datentypen (Preise als DECIMAL, nicht FLOAT)
4. Fremdschlüssel setzen, `email` UNIQUE, Pflichtfelder NOT NULL
5. Bei `box_inhalt` einen zusammengesetzten Primärschlüssel (bestellung_id + produkt_id)
6. Stammdaten einfügen: 6 Themen, 3 Budgetstufen, 3 Seltenheiten
7. SQL optimieren: Indizes auf Fremdschlüssel, kurz notieren warum (für die Doku)

**Abgabe:** `sql/schema.sql` im Repo
**Fertig wenn:** Das Script läuft auf einer leeren DB ohne Fehler durch.

## Lorik · Daten & Bilder
**Ziel:** Über 50 echte Produkte mit Bild in der Datenbank.
1. Zuerst eine Liste (Excel oder Google Sheet): Name, Thema, Warenwert in CHF, Seltenheit, Bildname
2. 9 Produkte pro Thema = 54 Produkte. Pro Thema: 6 Common, 2 Rare, 1 Legendary
3. Warenwerte realistisch wählen, so dass jede Budgetstufe ihren garantierten Warenwert erreichen kann
4. Bilder: quadratisch, JPG, 800 × 800 px, Name klein und ohne Leerzeichen, z.B. `gaming_ps5.jpg`
5. Bilder in `web/img/produkte/` ablegen
6. Sobald Tims Schema steht: INSERTs in `sql/data.sql` schreiben
   - 54 Produkte
   - 10 Kunden, davon 1 unter 18
   - 15 Bestellungen mit Inhalt in `box_inhalt`
7. Mind. 5 Test Cases aufschreiben, z.B.:
   - Kunde unter 18 bestellt Alkohol-Box: muss blockiert werden
   - Warenwert einer Box liegt unter dem Minimum: muss auffallen
   - Produkt löschen, das in einer Bestellung vorkommt: was passiert?

**Abgabe:** `sql/data.sql`, Bilder, Test Cases als Liste
**Fertig wenn:** `data.sql` läuft nach `schema.sql` fehlerfrei und jedes Produkt hat ein Bild.

## Misha · Web GUI (PHP)
**Ziel:** Man sieht und bearbeitet die Datenbank im Browser.
1. Lokal XAMPP oder MAMP installieren, `config.example.php` zu `config.php` kopieren
2. `web/includes/db.php`: Verbindung mit PDO
3. `web/includes/header.php` mit Navigation, auf allen Seiten einbinden
4. Seiten bauen:
   - `produkte.php`: alle Produkte mit Thema und Seltenheit (JOIN)
   - `bestellungen.php`: Bestellungen mit Kunde, Thema, Budgetstufe und Summe Warenwert (JOIN + SUM)
   - `bestellung.php?id=`: Inhalt einer Box mit Bildern (JOIN über box_inhalt)
   - `kunden.php`: alle Kunden
5. CRUD für Produkte: hinzufügen, bearbeiten, löschen (Formulare)
6. Immer Prepared Statements verwenden (Schutz vor SQL Injection)
7. HTML mit dem W3C-Validator prüfen

**Abgabe:** Ordner `web/`
**Fertig wenn:** Alle Seiten laufen, CRUD funktioniert, Validator zeigt keine Fehler.

## Nik · Konzept, Design, Doku
**Ziel:** Saubere Doku (max. 5 Seiten) und ein Web GUI im UNBOXD-Look.
1. Anforderungsspezifikation ausformulieren (Akteure, Funktionen, Daten, Regeln)
2. ER-Diagramm final prüfen und in die Doku
3. `web/css/style.css`: Look für Mishas Seiten (Schwarz, Weiss, Neon, Inter/Space Grotesk)
4. Doku aufbauen:
   1. Konzept (Name, Logo, Slogan, Idee)
   2. Anforderungen + ER-Diagramm
   3. Schema + SQL-Optimierung (von Tim)
   4. SQL Queries erklärt (von allen)
   5. Web GUI + Abweichungen vom Konzept
5. Am Schluss: `Projektarbeit_M290.zip` mit Doku, `web/` und SQL-Dump, Abgabe über Teams

**Fertig wenn:** Zip ist abgegeben.

## Alle
- Eigene SQL Queries aufschreiben und Nik schicken (Query + 1 Satz, was sie macht)
- Vor dem Arbeiten Pull, danach Commit + Push

## Reihenfolge
1. Tim: Schema (alle anderen warten darauf)
2. Parallel: Lorik sammelt Produkte + Bilder, Misha baut Verbindung + Header, Nik schreibt Anforderungen
3. Lorik: INSERTs · Misha: Seiten + CRUD · Nik: CSS + Doku
4. Zusammen testen, Dump, Zip
