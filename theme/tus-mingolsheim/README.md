# TuS Mingolsheim – Block-Theme (erster technischer Stand)

## Status
Prototyp / **nicht für Livebetrieb freigegeben**. Grundlage: freigegebener Google-Drive-Designprototyp `index.html`, Homepage-Standard und bestätigte Nutzerwege. Kein 1:1-Pixelabgleich und noch kein Staging-Test.

## Lokal installieren
Theme-Ordner nach `wp-content/themes/tus-mingolsheim` kopieren oder das ZIP in einer **Staging-WordPress-Instanz** hochladen. Im Site-Editor das Original-TuS-Logo als Website-Logo konfigurieren, Menüs zuweisen und freigegebene Inhalte bereitstellen. Live-Colibri bleibt unverändert.

## Zu beachten
- Das Theme enthält **keine Fachlogik**. Mannschaften, Spielpläne, Events, Partner und Anfragen werden später von zuständigen Plugins eingebunden.
- `#c8102e` ist **nur aus dem genehmigten HTML-Prototyp übernommen**. Technische Verifikation aus dem Original-Logo und endgültige Markenfreigabe in `design/colors.md` stehen noch aus.
- Barlow ist als Schriftfamilie vorgesehen, aber noch **nicht lokal als Font-Datei** eingebunden. Aktuell greift der definierte Fallback.
- Das Original-TuS-Logo wird nicht kopiert/rekonstruiert. Als WordPress-Site-Logo das freigegebene Asset aus dem Bestand wählen.
- Mobile-Menü ist auf rechten Drawer ausgelegt, benötigt einen realen WordPress-/Browser-Test inklusive Fokustrap, Overlay, Escape und Screenreader.
- Platzhalter in Spielen/Events und fehlende finale Links dürfen vor Go-live nicht stehen bleiben. Navigation wird in WordPress gepflegt.
- Impressum/Datenschutz und Vereinsdokumente sind erst nach Prüfung zu verbinden.

## Smoke-Test auf Staging
1. Theme aktivieren; keine PHP-Fehler, kein Verlust bestehender Daten.
2. Original-Logo konfigurieren; Navigation mit sieben beschlossenen Hauptpunkten anlegen.
3. Startseite, News-Archiv, Beitrag und normale Seite anzeigen.
4. 320 / 390 / 768 / 1024 / 1280 / 1440 px; Drawer rechts, Suche, Keyboard-/Fokussteuerung, Zoom prüfen.
5. Fehlende Fachplugins dürfen keine Fatal Errors auslösen.
6. Bilderrechte, Beitrags-Alt-Texte, Links, Formulare und rechtliche Inhalte prüfen.

Keine durchgeführten WordPress-Integrations- oder Browser-Tests behaupten, solange keine Staging-Instanz vorliegt.