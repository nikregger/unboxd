-- UNBOXD Datenbank

DROP DATABASE IF EXISTS unboxd;
CREATE DATABASE unboxd CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE unboxd;

CREATE TABLE thema (
    thema_id      INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    name          VARCHAR(50)      NOT NULL,
    mindestalter  TINYINT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (thema_id),
    UNIQUE (name)
);

CREATE TABLE budgetstufe (
    stufe_id       INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    name           VARCHAR(30)   NOT NULL,
    preis          DECIMAL(8,2)  NOT NULL,
    min_warenwert  DECIMAL(8,2)  NOT NULL,
    PRIMARY KEY (stufe_id),
    UNIQUE (name),
    CHECK (preis > 0),
    CHECK (min_warenwert > preis)
);

CREATE TABLE seltenheit (
    seltenheit_id  INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    name           VARCHAR(30)   NOT NULL,
    drop_chance    DECIMAL(5,2)  NOT NULL,
    PRIMARY KEY (seltenheit_id),
    UNIQUE (name),
    CHECK (drop_chance BETWEEN 0 AND 100)
);

CREATE TABLE kunde (
    kunde_id      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    vorname       VARCHAR(50)  NOT NULL,
    nachname      VARCHAR(50)  NOT NULL,
    email         VARCHAR(100) NOT NULL,
    geburtsdatum  DATE         NOT NULL,
    adresse       VARCHAR(255) NOT NULL,
    PRIMARY KEY (kunde_id),
    UNIQUE (email)
);

-- bild = nur Dateiname, z.B. gaming_ps5.jpg (liegt in web/img/produkte/)
CREATE TABLE produkt (
    produkt_id     INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    name           VARCHAR(100)  NOT NULL,
    bild           VARCHAR(255)  NOT NULL,
    warenwert      DECIMAL(8,2)  NOT NULL,
    thema_id       INT UNSIGNED  NOT NULL,
    seltenheit_id  INT UNSIGNED  NOT NULL,
    PRIMARY KEY (produkt_id),
    CONSTRAINT fk_produkt_thema
        FOREIGN KEY (thema_id) REFERENCES thema (thema_id),
    CONSTRAINT fk_produkt_seltenheit
        FOREIGN KEY (seltenheit_id) REFERENCES seltenheit (seltenheit_id),
    CHECK (warenwert > 0)
);

-- preis = bezahlter Preis, wird beim Bestellen aus der Budgetstufe übernommen
CREATE TABLE bestellung (
    bestellung_id  INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    datum          DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    preis          DECIMAL(8,2)  NOT NULL,
    status         ENUM('offen','bezahlt','versendet','zugestellt','storniert') NOT NULL DEFAULT 'offen',
    kunde_id       INT UNSIGNED  NOT NULL,
    thema_id       INT UNSIGNED  NOT NULL,
    stufe_id       INT UNSIGNED  NOT NULL,
    PRIMARY KEY (bestellung_id),
    CONSTRAINT fk_bestellung_kunde
        FOREIGN KEY (kunde_id) REFERENCES kunde (kunde_id),
    CONSTRAINT fk_bestellung_thema
        FOREIGN KEY (thema_id) REFERENCES thema (thema_id),
    CONSTRAINT fk_bestellung_stufe
        FOREIGN KEY (stufe_id) REFERENCES budgetstufe (stufe_id)
);

-- Zwischentabelle für Bestellung <-> Produkt (n:m)
CREATE TABLE box_inhalt (
    bestellung_id  INT UNSIGNED NOT NULL,
    produkt_id     INT UNSIGNED NOT NULL,
    PRIMARY KEY (bestellung_id, produkt_id),
    CONSTRAINT fk_box_inhalt_bestellung
        FOREIGN KEY (bestellung_id) REFERENCES bestellung (bestellung_id) ON DELETE CASCADE,
    CONSTRAINT fk_box_inhalt_produkt
        FOREIGN KEY (produkt_id) REFERENCES produkt (produkt_id)
);

INSERT INTO thema (name, mindestalter) VALUES
    ('Technik', 0),
    ('Gaming', 0),
    ('Beauty & Care', 0),
    ('Snacks & Drinks', 0),
    ('Lifestyle', 0),
    ('Alkohol', 18);

INSERT INTO budgetstufe (name, preis, min_warenwert) VALUES
    ('Starter', 25.00, 30.00),
    ('Classic', 50.00, 65.00),
    ('Premium', 100.00, 130.00);

INSERT INTO seltenheit (name, drop_chance) VALUES
    ('Common', 70.00),
    ('Rare', 25.00),
    ('Legendary', 5.00);

-- Indizes für schnellere JOINs
CREATE INDEX idx_produkt_thema      ON produkt (thema_id);
CREATE INDEX idx_produkt_seltenheit ON produkt (seltenheit_id);
CREATE INDEX idx_bestellung_kunde   ON bestellung (kunde_id);
CREATE INDEX idx_bestellung_thema   ON bestellung (thema_id);
CREATE INDEX idx_bestellung_stufe   ON bestellung (stufe_id);
CREATE INDEX idx_box_inhalt_produkt ON box_inhalt (produkt_id);
