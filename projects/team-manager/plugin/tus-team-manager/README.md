# TuS Team Manager – MVP 0.1.0

**Status: Entwicklungsstand / Staging-Kandidat, nicht auf Produktiv-WordPress getestet oder freigegeben.**

## Installation (nur Testumgebung)

1. ZIP `tus-team-manager-0.1.0.zip` in einem **separaten WordPress-Staging** über Plugins → Installieren → Plugin hochladen installieren.
2. Aktivieren. Das Menü **TuS Teams** erscheint links im WordPress-Backend.
3. Unter **Mannschaften** zunächst eine Mannschaft anlegen und einen Bereich auswählen. Ein stabiler `team_id`-Slug wird beim ersten Speichern erzeugt.
4. Unter **Mannschaftssaisons** einen Datensatz für die Saison erstellen, eine vorhandene Mannschaft auswählen und z. B. `2026/27` eingeben. Name, Beschreibung, Mannschaftsfoto und öffentliche Hinweise pflegen. Nicht bestätigte Daten auf **Prüfung offen** lassen.
5. Erst nach fachlicher Prüfung sowohl **Datenstatus: Bestätigt** als auch WordPress-Status **Veröffentlicht** wählen.
6. Eine WordPress-Seite mit `[tus_tm_teams season="2026/27"]` oder `[tus_tm_team id="herren-1" season="2026/27"]` anlegen. Optional Bereich filtern: `[tus_tm_teams season="2026/27" area="junioren"]`.

## Architektur und Grenzen

- Zwei native WordPress-Post-Types: `tus_tm_team` (dauerhafte Mannschaft), `tus_tm_team_season` (öffentliche, saisonbezogene Darstellung). Persistenz in WordPress `posts` und `postmeta`; keine zweite Datenbank, keine Browser-Only-Speicherung, keine eigene Tabelle.
- Im MVP ist die Saison ein geprüfter Schlüssel `YYYY/YY` je Mannschaftssaison, **noch kein eigenständiges `season`-Objekt**. Die weitere Domänenmodellierung wird vor Trainings-/Platzbelegungsmodulen entschieden.
- Stabile menschlich lesbare Schlüssel: `team_id` aus dem Mannschaftsnamen beim ersten Speichern; `team_season_id` = `<team_id>--<start>-<ende>` (z. B. `herren-1--2026-27`). Zuordnung und Saison sind nach Erstellung bewusst gesperrt. Kein automatischer Import oder Seeder.
- Nur öffentliche, fachlich bestätigte Team-Saison-Datensätze werden über die zwei Shortcodes gerendert. Editor-Personendaten, Telefonnummern und E-Mail-Adressen gehören **nicht** in diesen ersten Stand.
- Das Team-Plugin ist Daten-/Funktionsowner; das aktive Theme bestimmt seine Farben und Typografie über globale Style-Tokens. Kein Theme-PHP und keine Produktionsseite wird geändert.
- Keine Trainingsserien, Platz-/Hallenressourcen oder Konflikterkennung, Trainerrollen, JSG-Mitgliedsvereinsliste, Jahrgangsautomatik, Saisonwechsel-Automatik, Spielplan-/Ergebnisimport, REST-API oder echte Integration mit Matchday Editor/Event Planner. Diese Punkte bleiben in `projects/team-manager/` als Folge-Inkremente spezifiziert.
- Beim Deaktivieren bleiben alle Datensätze erhalten. Es existiert **kein automatisches Uninstall-Löschen**.
- Keine produktive WP-/PHP-Version ist bislang bestätigt. Das Paket wurde hier mit PHP 8.4 syntaxgeprüft; reale Kompatibilität, Rechte, Speicherdauerhaftigkeit und UI müssen auf Staging mit tatsächlicher WordPress-Installation getestet werden.

## Staging-Abnahme

- Team anlegen, speichern, im Backend neu öffnen: Bereich und stabile ID erhalten.
- Namen ändern: ID bleibt unverändert.
- Saison anlegen, speichern, wieder öffnen: Jahreszuordnung und Saison-ID unverändert.
- Dieselbe Mannschaft/Saison erneut anlegen: keine zweite freigegebene Ausgabe.
- Datenstatus `needs_review` und Entwurf: keine öffentliche Ausgabe; nach bewusster Freigabe erscheint die Mannschaft.
- Zwei Personen mit unterschiedlichen WordPress-Rollen prüfen (Autorisierung), CSRF-Nonce gegen fehlende Form-Nachrichten testen.
- Shortcodes in Blocktheme und altem Theme prüfen; responsive, Tastatur, fehlende Bilder, unvollständige Informationen.
- Deaktivieren/erneut aktivieren: Daten unverändert.

## Source of Truth

GitHub: `projects/team-manager/` und die ADR-0011/0012/0013. Der Designprototyp auf Google Drive bleibt eine **getrennte UX-Referenz**, keine Live-Datenquelle.
