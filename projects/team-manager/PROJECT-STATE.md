# Team Manager – Project State

## Purpose

Diese Datei ist der kompakte Projekt-Checkpoint für den TuS Team Manager.

Sie hält den aktuellen Stand, offene Datenklärungen, bekannte Risiken und den nächsten sinnvollen Schritt fest.

## Core Principle

Die gemeinsame Mannschaftsidentität, die saisonale Historie und die reale Trainingsbelegung werden vor dem ersten Plugin-Inkrement so konkretisiert, dass keine zweite Mannschafts- oder Trainingsdatenwelt entsteht.

## Main Content

### Current Goal

Die bestehende UX-Demo wird als kleines installierbares WordPress-Plugin für Mannschaftsidentität und saisonbezogene öffentliche Darstellung umgesetzt. Das vollständige Trainings- und Ressourcenmodell einschließlich Konfliktprüfung bleibt ein separates Folgeinkrement.

Parallel bleibt der bereits beschlossene Provider-Spike für das Matchdaten-Modul offen.

Ein erstes installierbares Plugin-MVP 0.1.0 wurde erstellt. Der Code ist noch nicht auf einer echten WordPress-Testinstallation ausgeführt und bleibt bis zur Staging-Abnahme Entwicklungsstand.

### Verified

- Der langfristige fachliche Funktionsumfang ist in `FUNCTIONAL-SCOPE.md` dokumentiert.
- `DATA-STANDARD.md` definiert Mannschaft, Mannschaftssaison, Personenrollen, JSG-Beziehungen, Ressourcen und Trainingseinheiten.
- `ADR-0013` entscheidet eine gemeinsame saisonübergreifende `team_id` und eine saisonbezogene `team_season_id` für alle Verbraucher.
- Event Planner, Platzbelegung und Matchdaten-Modul führen keine eigenen Mannschaftslisten.
- Die realen Saisonquellen 2026/27 sind in `SEASON-2026-27.md` strukturiert ausgewertet.
- Das TuS-Sportgelände besitzt Hauptplatz, Trainingsfeld 1 mit Q1/Q2 sowie Trainingsfeld 2 mit Q3/Q4.
- Für den Winterbetrieb sind Schönbornhalle, Ohrenberghalle und das Kunstrasen-Kleinfeld am TuS-Gelände als Trainingsstätten bestätigt.
- Außen- und Winterplan werden als getrennte `training_period` innerhalb derselben Saison geführt; ein Plan überschreibt den anderen nicht.
- `../platzbelegung/CAPACITY-AND-BLOCKING.md` definiert die Auslastung je Ressource, Hallen-Sondertermine, freie Trainingsfenster und Quadrantensperrungen.
- Im Quellbild gilt: Q1 oben rechts, Q2 oben links, Q3 unten rechts, Q4 unten links.
- Der aktuelle TuS-Trainingsplan mit Zeiten und roten Quadrantenzuordnungen ist vollständig als Prüftabelle dokumentiert.
- Die männlichen A-, B- und C-Junioren bilden 2026/27 eine JSG aus TuS Mingolsheim, VfR Kronau und TSV Langenbrücken.
- Reguläre JSG-Trainingsstandorte: A-Junioren Mingolsheim, B-Junioren Langenbrücken, C-Junioren Kronau.
- Juniorinnen werden nicht aufgrund der Altersklasse automatisch der JSG zugeordnet.
- Trainerrollen werden saisonbezogen modelliert; Name, Telefon und E-Mail besitzen getrennte Veröffentlichungsfreigaben mit Standard `false`.
- Private Kontaktdaten aus der Drive-Trainerliste werden nicht in dieses öffentliche Repository kopiert.
- `ADR-0012` legt das Matchdaten-Modul als Bestandteil des Team Managers fest; der Matchday Editor bleibt lesender Verbraucher.

### Open Data Clarifications

Vor Veröffentlichung oder produktivem Seed-Import müssen die betroffenen Datensätze geklärt werden:

1. Die TuS-Planzeile `B-Junioren` widerspricht dem bestätigten regulären Trainingsort Langenbrücken und überschneidet sich dienstags auf Q3 mit Herren 2. Zu prüfen ist insbesondere, ob `B-Juniorinnen` gemeint ist.
2. Die Jahrgangsangabe `D1 – TuS 2014/2025` ist fehlerhaft; die vermutete Korrektur `2014/2015` benötigt Bestätigung.
3. Jahrgänge E2, E3 und D-Juniorinnen fehlen.
4. Bambini-Trainer fehlen.
5. D-Juniorinnen-Trainer fehlen.
6. Bei C-Juniorinnen fehlen Rolle und Kontaktstatus der zweiten Person.
7. Exakte Zeiten und Ressourcen der B-/C-Junioren an den Partnerstandorten fehlen.
8. Offizielle JSG-Bezeichnung, Vereinsreihenfolge und federführender Verein sind zu bestätigen.
9. Für den Winterbetrieb fehlen Periodengrenzen, Mannschaftszuordnungen, Zeiten und gegebenenfalls Hallenteilflächen.

### Open Technical Work

1. Technisches Schema und Migrationen einschließlich `training_period` aus dem fachlichen Datenstandard ableiten.
2. Geschützte Personen-/Kontaktdatenhaltung und Feldfreigaben implementieren.
3. Seed-/Importformat für bestätigte Saison- und Ressourcendaten einschließlich gemeinsamer Trainingsserien festlegen.
4. Konfliktprüfung für Ressourcenhierarchie, Zeitüberschneidungen sowie aktive Sperrungen und Sondertermine der Platzbelegung implementieren.
5. Lesende Servicegrenze für Event Planner und Platzbelegung definieren.
6. Sportmedia-Zugang, Bedingungen, Kosten, Dateiformat und Beispieldaten verifizieren.
7. Homepage- und Matchday-Read-only-Verträge nach Schema- und Provider-Spike konkretisieren.

### Excluded / Not Yet Decided

- Kein Scraping von fussball.de wird ungeprüft als Architekturstandard festgelegt.
- Saisonale FUSSBALL.DE-Widget-Codes werden nicht zur Zielarchitektur.
- WordPress-Seiten werden nicht zur fachlichen Hauptdatenquelle.
- Private Kontaktdaten werden nicht in Seed-Dateien des öffentlichen Repositories abgelegt.
- Widersprüchliche Quelldaten werden nicht stillschweigend korrigiert oder veröffentlicht.
- Custom Post Types versus eigene Tabellen wird erst aus dem technischen Schema entschieden.
- Es wird kein großes kombiniertes Plugin-Inkrement begonnen.

### UI-Entwurf und Homepage-Anbindung (03.12.2026)

- **Interaktiver Frontend-/Admin-Konzeptentwurf erstellt**, kein installierbares Plugin und kein produktiver Deployment-Schritt.
- Öffentliche Teamseite und WordPress-ähnliche Pflegeoberfläche sind im **gleichen zentralen Designprototyp** der TuS-Homepage verankert: `index.html`, Abschnitt `#tmm-demo`.
- Verbindlicher visueller Artefaktort: [TuS Homepage – Designprototyp / index.html](https://drive.google.com/file/d/1AmGVmmPI16ipugsIHjp-7te0UJCX0Z9z/view), ergänzt in der bestehenden Datei `TUS-DESIGN-REGELN.md` des gleichen Drive-Ordners. Keine parallele Prototyp-Source-of-Truth in GitHub.
- Demonstriert: Mannschaftsauswahl und Filter (Herren, Frauen, JSG, TuS-Jugend), öffentliche Teamdetailansicht, Wechsel zur Adminansicht, Bearbeitung des sichtbaren Mannschaftsnamens, Kurztexts und der öffentlichen Trainingshinweise, direkte Vorschau und Zurücksetzen.
- **Technische Grenze:** Änderungen nur im Browser-Arbeitsspeicher, keine Datenspeicherung, kein WordPress-Backend, kein Import, keine Veröffentlichung. Die Demo bleibt unabhängig vom späteren fachlichen Datenmodell.
- Basis sind ausschließlich nicht-private Mannschafts- und Trainingsinformationen aus `SEASON-2026-27.md`. Außenplan nicht als bestätigter Winterplan ausgeben; ungeklärte JSG-Bezeichnungen, Zeiten und Personenveröffentlichungen bleiben offen.
- **Abnahme-/Umsetzungsfolge:** zuerst UX-Konzept abstimmen und die neun fachlichen Klärfälle kontrolliert bearbeiten; danach ein kleines funktionales Plugin-Inkrement auf Staging mit stabiler `team_id` / `team_season_id`, Training-Perioden/Resource-Links und öffentlicher lesender Ansicht. Die Theme- und Plugin-Grenze aus ADR-0011/0013 und der Provider-Gate aus ADR-0012 bleiben gültig.

### Plugin-MVP 0.1.0 – Entwicklungsstand (07.12.2026)

- **Implementiert:** `plugin/tus-team-manager/` mit eigenem PHP-Einstieg und kleinem öffentlichem CSS; installierbares ZIP `tus-team-manager-0.1.0.zip` im bestehenden [Google-Drive-Ordner Team Manager](https://drive.google.com/drive/folders/1hh5zPTjCzEMraz4sxOVmjeG552XVWIvY).
- **Persistente V1:** Zwei nicht öffentliche WordPress-Custom-Post-Types (`tus_tm_team`, `tus_tm_team_season`) mit nativer WP-Verwaltung und POST-/Metadaten-Speicherung; dauerhafter lesbarer `team_id`-Schlüssel und eindeutige `team_season_id` je Mannschaft/Saison. Namenswechsel ändern den Schlüssel nicht; Saison-/Team-Zuordnung nach erster Anlage gesperrt.
- **Bewusste Modellgrenze:** Eine Saison wird im ersten Inkrement als validierter Schlüssel `YYYY/YY` pro Mannschaftssaison geführt, **nicht** als eigenes `season`-Objekt. Vor Trainings-/Ressourcen- und Saisonwechsel-Funktionen ist die eigenständige Saison-Entität gemäß `DATA-STANDARD.md` nachzuziehen; historische Zuordnungen bleiben dabei unverändert.
- **Freigabegate:** Nur `publish` **und** `_tus_tm_quality=confirmed` mit gültigem eindeutigen Saison-Schlüssel ergeben öffentliche Ausgabe. Nicht geprüfte, ungültige oder doppelte Saisondatensätze bleiben unsichtbar.
- **Öffentlicher Leseweg:** `[tus_tm_teams season="2026/27"]` und `[tus_tm_team id="herren-1" season="2026/27"]` ohne zusätzliche Homepage-Datenwelt. Markendarstellung folgt WordPress-Theme-Tokens statt Plugin-Hexfarben.
- **Sicherheits-/Privacy-Grenzen:** Form-Nonce, Edit-Capability, Sanitization/Escaping, öffentliche Daten nur mit expliziter Freigabe. Keine privaten Trainerkontakte, keine Seed-Imports und keine externen Spiel-Abrufe.
- **Tests:** PHP 8.4 CLI Syntaxprüfung für Hauptdatei und Testskript **bestanden**; `tests/smoke.php` mit 15 isolierten Assertions **bestanden** (IDs, Saisonvalidierung, Dubletten, Sichtbarkeit, Escaping, Nonce). Diese Stubs ersetzen keine echte WordPress-End-to-End-Prüfung.
- **Nicht produktionsreif:** keine Installation auf WordPress, keine Bestätigung der produktiven PHP-/WP-Version, keine Browser-/Admin-Abnahme, keine geprüften Rollen und keine durchgehende Persistenzprüfung mit realer Datenbank. Das Paket ist **Staging-Kandidat, noch kein Last Known Good**.
- **Kein Produktiv-Deployment oder Änderung am Homepage-Prototyp** in diesem Inkrement. Der bereits freigegebene visuelle Entwurf bleibt Referenz.

### Active Development

Branch `feat/team-manager-mvp-0-1-0`; neuer Plugin-Code im Review. Kein Merge ohne Freigabe gemäß `roles/wordpress-developer/development-standard.md`.

### Next Meaningful Step

1. Plugin 0.1.0 auf einer vom Produktivsystem getrennten WordPress-Testinstallation installieren und Create/Edit/Reload, Rechte, Nonces, Freigaben, Shortcodes und Theme-Kompatibilität mit realer Datenbank prüfen.
2. Produktive WP-/PHP-Baseline erfassen; danach Plugin-Header/Kompatibilitätsangaben, technische Testabnahme und Review/Go-No-Go festlegen.
3. Die neun offenen fachlichen Saison- und Trainingsklärungen mit Jugendleitung/Planverantwortlichen lösen, bevor reale Seeds oder Trainingspläne veröffentlicht werden.
4. Eigenständiges `season`-Objekt und periodisierte Trainings-/Ressourcen-Daten gemäß `DATA-STANDARD.md` im folgenden abgegrenzten Inkrement implementieren; danach Konfliktprüfung/Platzbelegung anbinden.
5. Sportmedia-Provider-Spike für die Matchdaten separat fortführen.

## Relationship to other documents

- `README.md`
- `DATA-STANDARD.md`
- `SEASON-2026-27.md`
- `FUNCTIONAL-SCOPE.md`
- `MATCH-DATA-MODULE.md`
- `../event-planner/FUNCTIONAL-SCOPE.md`
- `../platzbelegung/PROJECT-STATE.md`
- `../platzbelegung/CAPACITY-AND-BLOCKING.md`
- `../../architecture/platform-architecture.md`
- `../../architecture/stability-and-simplicity.md`
- `../../standards/iteration-and-progress.md`
- `../../roles/wordpress-developer/development-standard.md`
- `../../design/ui-standard.md`
- `../../decisions/ADR-0011-wordpress-theme-and-domain-content-boundary.md`
- `../../decisions/ADR-0012-team-manager-match-data-module.md`
- `../../decisions/ADR-0013-shared-team-identity-and-season-model.md`

## Future Development

Nach fachlicher Klärung der markierten Quelldaten wird der Projektstand auf das erste testbare Trainingsdaten-Inkrement aktualisiert. Matchdaten bleiben ein abgegrenztes paralleles Modul mit eigenem Provider-Gate.
