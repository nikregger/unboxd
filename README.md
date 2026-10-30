# UNBOXD
**Gamble your stuff.** Mystery-Box-Webshop · Projektarbeit M290 (wird in M291 weitergeführt)

## Team & Aufgaben
| Wer   | Bereich | Aufgaben |
|-------|---------|----------|
| Nik   | Konzept, Design, Doku | Branding, Anforderungsspezifikation, ER-Diagramm, CSS/Look vom Web GUI, Doku zusammenstellen |
| Tim   | Datenbank | Schema in DataGrip (`sql/schema.sql`), Primär-/Fremdschlüssel, Constraints, SQL optimieren, SQL-Dump |
| Lorik | Daten & Bilder | >50 Produkte recherchieren, Bilder in `web/img/produkte/`, INSERTs in `sql/data.sql`, Test Cases |
| Misha | Web GUI (PHP) | DB-Verbindung, Tabellen mit JOINs anzeigen, Formulare für INSERT / UPDATE / DELETE |

Jede Person dokumentiert die SQL Queries aus ihrem Bereich (kommt in die Doku).

## Ordner
```
docs/          Konzept, ER-Diagramm, Doku
sql/           schema.sql (Tabellen) + data.sql (Daten)
web/           Web GUI (HTML, CSS, JS, PHP)
assets/logo/   Logos
```

## Setup
1. Repo klonen (nicht in kDrive/iCloud, sonst geht .git kaputt)
2. `web/includes/config.example.php` kopieren nach `config.php` und eigene DB-Daten eintragen
3. In DataGrip `sql/schema.sql`, dann `sql/data.sql` ausführen

## Regeln
- Vor dem Arbeiten immer **Pull**, danach **Commit + Push**
- Kurze, klare Commit-Messages, z.B. `Produkte Gaming hinzugefügt`
- `config.php` nie pushen (steht im .gitignore)

## Abgabe
`Projektarbeit_M290.zip` via Teams: Doku (max. 5 Seiten), Web GUI Code, SQL-Dump
