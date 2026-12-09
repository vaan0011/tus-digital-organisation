# TuS Mingolsheim – WordPress Theme

## Aktueller Stand (09.12.2026)
**Wiederherstellung der freigegebenen Designquelle:** Der vollständige unveränderte HTML-Prototyp aus Google Drive `Wordpress / TuS Homepage – Designprototyp / index.html` liegt als `prototype/index.html` im Theme. Die WordPress-Template-Datei `front-page.php` stellt ihn auf der Startseite vollständig dar. WordPress Playground lädt dieses Theme direkt aus dem Entwicklungsbranch.

### Was damit erreicht ist
- Visuelle Vergleichsbasis in WordPress ist **der vollständige freigegebene Prototyp**, nicht das zuvor vereinfachte WordPress-Block-Template.
- Die originalen Layouts, Bilder/Inline-Assets, Styling- und Prototyp-Interaktionen bleiben vorhanden.
- Colibri auf der produktiven Homepage bleibt unverändert.

### Was ausdrücklich NOCH NICHT erreicht ist
- `prototype/index.html` ist **statisches Design**. In der Demo angezeigte Spiele, Team-Editor, Partner, Inhalte, Kontakt- und Mitgliederprozesse sind nicht automatisch mit WordPress oder Fachplugins verbunden.
- Das Template enthält eigene HTML-Head/Body-Struktur und nutzt noch **nicht** WordPress Header/Footer, Navigation, WP_Query und Live-Content. Die semantische Block-Theme-Architektur bleibt das Ziel.
- Die bisherigen Block-Templates existieren weiterhin als separate technische Grundlage, dürfen **aber nicht als visuelles Ersatzdesign** verstanden werden.
- Ein echter Browser- und WordPress-Playground-Lauf wurde in dieser Laufzeit nicht ausgeführt. Vor Freigabe prüfen, ob die Git-Verzeichnisinstallation und PHP-Template-Hierarchie wie erwartet funktionieren.
- Keine Live-Installation; nicht mergen oder deployen, solange noch Demonstrationsdaten, Prototyp-Adminflächen und unbestätigte Inhalte enthalten sind.

## Nächster Entwicklungsmodus
**Kontrollierte Extraktion aus dem Original statt Neudesign**: Prototyp visuell vollständig bewahren, Layout in native WordPress Templates/Blocks/Patterns übertragen und Bereich für Bereich direkt durch echtes WordPress-Core-Content beziehungsweise sichere Plugin-Ausgaben ersetzen. Nach jedem Baustein visueller Vergleich mit `prototype/index.html`. Keine Doppeleingabe von Mannschaften/Spielen/Events/Partnern. Sportmedia/Team Manager/Event Planner bleiben die fachlichen Quellen.

Verbindliche Spezifikationen: `design/homepage-standard.md`, `projects/homepage/ARCHITECTURE.md`, `VISITOR-FUNCTION-MAP.md`, Themenissues #220–#235.

## Playground
Siehe `projects/homepage/playground-blueprint.json`; Vorschau: `https://playground.wordpress.net/?blueprint-url=https%3A%2F%2Fraw.githubusercontent.com%2Fvaan0011%2Ftus-digital-organisation%2Ffeature%2Fhomepage-block-theme-v1%2Fprojects%2Fhomepage%2Fplayground-blueprint.json`.
