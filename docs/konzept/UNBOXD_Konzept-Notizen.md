# UNBOXD · Konzept-Notizen M290

## Grundidee
Mystery-Box-Webshop: Kunde wählt Thema + Budget und bekommt zufällige Produkte zugeschickt.
Getarnter "Gambling"-Shop mit Seltenheitsstufen und garantiertem Warenwert.

## Branding
- Name: UNBOXD
- Slogan: Gamble your stuff.
- Logo: Würfel mit U, B, X (Varianten Schwarz, Weiss, Neon)
- Farben: Schwarz #0A0A0A · Weiss #FFFFFF · Neon #D3FF54 · Grau #8A8A8A
- Schrift: Space Grotesk (Titel), Inter (Text)

## Themen
Technik · Gaming · Beauty & Care · Snacks & Drinks · Lifestyle · Alkohol (18+)

## Budgetstufen
| Stufe   | Preis   | Garantierter Warenwert |
|---------|---------|------------------------|
| Starter | 25 CHF  | ab 30 CHF              |
| Classic | 50 CHF  | ab 65 CHF              |
| Premium | 100 CHF | ab 130 CHF             |

## Seltenheit
Common 70 % · Rare 25 % · Legendary 5 %

## Geschäftsregeln
- Alkohol-Box nur ab 18 (Geburtsdatum Kunde vs. Mindestalter Thema)
- Warenwert der Box >= garantierter Warenwert
- Ein Produkt gehört zu genau einem Thema
- Bestellung <-> Produkt ist n:m, aufgelöst mit Zwischentabelle Box_Inhalt

## Rechtliches (für Doku)
Fiktives Schulprojekt. Ein echter Betrieb müsste wegen Zufallsgewinnen nach dem Geldspielgesetz (BGS) geprüft werden.

## Nächste Schritte
1. Anforderungsspezifikation ausformulieren
2. SQL-Schema in DataGrip (CREATE TABLE)
3. >50 Produkte mit Bildern
4. Web GUI (PHP, JOINs, CRUD)
5. Doku (max. 5 Seiten) + SQL-Dump
