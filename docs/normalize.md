# Normalize.css in Template Presentation

Für `next-7.x` behalten wir [Normalize.css 8.0.1](https://github.com/necolas/normalize.css/tree/8.0.1) (MIT) vor den Template-Stylesheets bei. Das Browserziel ist die aktuelle und vorherige Hauptversion von Chrome, Edge, Firefox und Safari, einschließlich Safari auf iOS. Schon ein unverändertes Formular zeigt den Nutzen der Basis. Ohne Normalize fallen Eingaben und Auswahllisten auf die jeweilige Browserschrift zurück. Mobile Safari übernimmt zusätzlich das allgemeine Template-Padding für Checkboxen und Radios.

Die lokale Kopie enthält zwei Anpassungen. `:where(h1)` lässt dem Template und den Controls den Vorrang bei der Überschriftengestaltung. Die Regel für `[hidden]` blendet auch Elemente mit eigener `display`-Angabe aus und lässt `hidden="until-found"` vom Browser aufdecken.

## Befund je Regel

Die Nummern entsprechen den 34 Selektorblöcken in [normalize.css](../bin/css/normalize.css). „Ohne“ bezeichnet denselben Test mit ausgelassenem Regelblock und ansonsten identischem Template-CSS. Als Kandidaten für eine schlankere Basis gelten Regeln, für die das Template oder die Browser bereits die gewünschte Darstellung liefern. 17 Blöcke änderten in mindestens einer der neun Browserkonfigurationen einen Messwert. Ein weiterer Block wirkte beim Tab-Fokus in Firefox. Für die übrigen 16 Blöcke gab es in den geprüften Zuständen keinen eigenen Wirkungsnachweis. Ein abweichender berechneter Wert allein belegt noch keinen sichtbaren Browserfehler.

| Nr. | Selektor | Befund und Entscheidung |
| --- | --- | --- |
| 1 | `html` | Ohne die Regel ist die berechnete Zeilenhöhe am Wurzelelement `normal` statt `18.4px`. Der Body setzt seine eigene Zeilenhöhe. Auf iOS wechselt `-webkit-text-size-adjust` von `100%` auf `auto`. Den mobilen Ausgleich beibehalten. Die Messung im Hochformat belegt keine konkrete Größenänderung beim Drehen. |
| 2 | `body` | Ohne die Regel erscheinen in allen geprüften Browsern wieder 8 px Außenrand. `margin: 0` gehört zur Basis für randlose Seitenlayouts. |
| 3 | `main` | Auch ohne den IE-Ausgleich ein Blockelement. Kein zusätzlicher Bedarf im Test. |
| 4 | `:where(h1)` | Größe und Abstand der Überschrift im Abschnitt stammen aus [typography.css](../bin/css/typography.css). Kein eigener Bedarf für Presentation. |
| 5 | `hr` | Ohne die Regel wechselt das Boxmodell von `content-box` auf `border-box`, der Überlauf von `visible` auf `hidden`. Das ist eine Ausnahme vom globalen Boxmodell. Rahmen und Außenabstand der Linie gestaltet Presentation. Für eine gemeinsame Basis das gewünschte Boxmodell bewusst festlegen. |
| 6, 10 | `pre` und `code, kbd, samp` | Ohne die Regeln wird `monospace` statt `monospace, monospace` berechnet. Die gemessene Schriftgröße blieb gleich. Der Unterschied in der Familienliste allein begründet keine eigene Kopie des historischen Workarounds. |
| 7, 8, 15 | `a`, `abbr[title]`, `img` | Transparenter Linkhintergrund, gepunktete Abkürzungskennzeichnung und rahmenloses verlinktes Bild zeigten im Vergleich keinen Bedarf für die historischen Korrekturen. Bei Abkürzungen wurde die Textdekoration gemessen, der historische untere Rahmen wurde nicht separat erfasst. Die Bildregel betrifft den Rahmen. Die Ausrichtung von Bildern regeln Textkontext und Komponente. |
| 9, 11 | `b, strong` und `small` | Bei normalem umgebenden Schriftgewicht kein Unterschied. Presentation setzt `strong` und `small` selbst. Verschachtelte Fettstufen sind durch diese Stichprobe nicht abgedeckt. |
| 12–14 | `sub, sup`, `sub`, `sup` | Alle drei Regeln wirken zusammen. Bei 16 px Grundschrift entstehen 12 px Schriftgröße, Zeilenhöhe 0 und ein Versatz um 3 px nach unten bei Tiefstellung bzw. 6 px nach oben bei Hochstellung. Ohne den gemeinsamen Block betrug die berechnete Zeilenhöhe rund 21,3 px. Als gemeinsamen Typografiestandard beibehalten. |
| 16 | `button, input, optgroup, select, textarea` | Die Schriftvererbung ist wirksam. Ohne sie zeigen Textfelder in Chromium Arial, in Firefox die Systemschrift und in Safari `system-ui`. Textareas verwenden je nach Browser auch Monospace. Checkboxen und Radios erhalten wieder native Außenränder. Fontfamilie und Randnormalisierung beibehalten. Presentation setzt bei vielen Feldern Schriftgröße und Zeilenhöhe bereits selbst. |
| 17, 18 | `button, input` und `button, select` | Kein Unterschied bei Überlauf bzw. Texttransformation der geprüften Controls, auch mit Großschreibung am Formular. Kein separat belegter Bedarf in Presentation. |
| 19 | `button` und Input-Typen `button, reset, submit` | Die berechnete `appearance` wechselt ohne die Regel von `button` zu `auto`. Im iOS-Bildvergleich war die ruhende Schaltfläche in beiden Versionen pixelgleich. Die Bedienung beim Antippen separat bewerten. |
| 20 | `::-moz-focus-inner` an Buttons | Am äußeren Button war keine Änderung messbar. Das interne Pseudoelement wird im Versuchsaufbau nicht direkt vermessen. |
| 21 | `:-moz-focusring` an Buttons | Bei echter Tab-Navigation in Firefox 162 hat der fokussierte Button mit der Regel eine gepunktete 1-px-Kontur, ohne sie die native Kontur `auto 1px`. Die Regel wirkt noch. Bei einer Ablösung den sichtbaren Fokus über `:focus-visible` erhalten. |
| 22 | `fieldset` | Das getestete einfache Fieldset hatte auch mit Browserdefaults dasselbe Padding. Rahmen und seitlichen Außenrand setzt [form.css](../bin/css/form.css), weitere Abstände setzen die Formularlayouts. |
| 23 | `legend` | Ohne die Regel wird `display: block` statt `table` berechnet, die horizontale Polsterung steigt von 0 auf 2 px pro Seite, die maximale Breite fällt weg. Die randbündige Legende ist für gemeinsame Formularlayouts sinnvoll. |
| 24 | `progress` | Die Ausrichtung wechselt ohne die Regel von der Grundlinie auf einen Versatz von −3,2 px bei 16 px Grundschrift. Als bewusste Ausrichtung für Fortschrittsanzeigen im Text behandelbar. |
| 25 | `textarea` | Firefox berechnet ohne die Regel `overflow: visible` statt `auto`. Für browserübergreifend gleiches Überlaufverhalten beibehalten. |
| 26 | Checkboxen und Radios | Auf iOS verhindert `padding: 0`, dass das Padding für normale Eingabefelder greift. Ohne die Regel wurden 8 px oben und unten sowie 20 px seitlich berechnet. Das Boxmodell ist über die universelle Template-Regel abgedeckt. Beim Auslagern die Reihenfolge gegenüber den Formularstyles prüfen. |
| 27 | WebKit-Drehknöpfe an Zahleneingaben | Die Regel setzt die Höhe interner Bedienelemente auf `auto`. Am ruhenden Zahlenfeld auf iOS 26.5 und 27.0 war im Bildvergleich kein Unterschied sichtbar. Die am Desktop eingeblendeten Drehknöpfe und ihr Hover-Zustand sind damit noch offen. |
| 28 | `[type="search"]` | Ohne die Regel wechselt `appearance` von `textfield` zu `auto`, der Outline-Versatz von −2 px auf 0 im Ruhezustand. Die Suchfeldgestaltung und ihren Fokus gemeinsam prüfen. |
| 29 | `::-webkit-search-decoration` | Betrifft die interne Suchfelddekoration. Am äußeren Input kein eigener Effekt messbar. Leeres und gefülltes Suchfeld waren auf beiden iOS-Versionen im Ruhezustand im Bildvergleich identisch. Fokus und interaktive Dekoration sind gesonderte Zustände. |
| 30 | `::-webkit-file-upload-button` | Am standardisierten `::file-selector-button` gemessen. In Chromium und Safari 27 erbt der Knopf die Formschrift. Ohne die Regel verwendet er die Browserschrift, auf iOS 27 außerdem 11 statt 16 px. Auf iOS 26.5 war am standardisierten Pseudoelement keine Einzelwirkung messbar. Schriftvererbung beibehalten. |
| 31–33 | `details`, `summary`, `template` | Die Browser lieferten auch ohne diese Regeln `block`, `list-item` und `none`. Die historischen Display-Korrekturen wären in einer kleineren Basis Streichkandidaten. |
| 34 | `[hidden]:not([hidden="until-found" i])` | Ohne die QUIQQER-Anpassung wird das versteckte Control mit eigenem `display: flex` sichtbar. Die reguläre Variante bleibt ausgeblendet und die zweite Variante lässt sich per Fragmentlink öffnen. Beibehalten und beide Fälle testen. |

## Browserprüfung vom 8. Dezember 2026

| Browser | Ausgeführte Versionen | Umgebung |
| --- | --- | --- |
| Chrome | 158.0.8127.108, 157.0.8103.78 | macOS, isolierte Headless-Profile, Version 157 als Chrome for Testing |
| Microsoft Edge | 158.0.4370.61, 157.0.4341.60 | macOS, isolierte Headless-Profile |
| Firefox | 162.0, 161.0.1 | macOS, isolierte Headless-Profile |
| Safari für macOS | 27.2 | Safari auf macOS 27.2.1 |
| Safari für iOS | 27.0 und 26.5 | Mobile Safari im Apple-Simulator, iPhone 18 Pro bzw. iPhone 17 Pro |

Als Referenz dienten die reguläre `main.css` und die Komponentenstyles von ChildrenList-Cards und `quiqqer/menu` (UrlList, Standardlayout). Der Test verglich die berechneten CSS-Werte mit der Referenz, indem er bei gleicher Importreihenfolge jeweils einen Normalize-Block und zuletzt die gesamte Normalize-Datei ausließ. Kontrollmessungen bestätigten, dass die aufgeteilten Imports und der wiederhergestellte Endstand dieselben Werte wie die Referenz lieferten.

Die gewöhnliche Liste behielt ihre Punkte, die redaktionelle Liste ihre Nummern und die Footer-Linkliste blieb markerlos. Das zentrierte Bild lag mittig (0 px Abweichung), das Fließtextbild blieb inline und die Unterkante des Kartenbilds schloss bündig ab (0 px Lücke). Eingabefeld und Button wurden in Firefox 162 zusätzlich per Tab angesteuert. Das Feld erhielt eine durchgezogene 2-px-Kontur. Die Messungen verwendeten redaktionelles Frontend-Markup. Den separaten Vorher-nachher-Vergleich im echten CKEditor 4.21 und die Seitenstichprobe beschreibt [Ticket #37](https://dev.quiqqer.com/quiqqer/template-presentation/-/work_items/37#note_356635).

Für den ergänzenden iOS-Bildvergleich wurden die Blöcke 19, 27 und 29 jeweils einzeln ausgelassen. In den Ausschnitten mit ruhenden Buttons, Zahlenfeld sowie leerem und gefülltem Suchfeld waren auf beiden iOS-Versionen jeweils 0 Pixel verändert. Auch die wiederholte Referenzaufnahme war identisch.

Offen sind die vorherige Safari-Hauptversion auf macOS, ein physisches iPhone, die Schriftanpassung beim Drehen und die nativen Bedienelemente bei Fokus, Hover oder Touch. Die automatisierte Tab-Prüfung wurde zusätzlich auf Firefox 162 ausgeführt. Eine vollständige Tastaturabnahme über alle Versionen steht aus.

## Späteres gemeinsames QUI-CSS-Paket

Kandidaten für Presentation und Cologne sind Body-Rand, globales Boxmodell einschließlich Pseudoelementen, Formschrift, Checkbox-/Radio-Padding, Dateiauswahl und das Verhalten von `hidden`. Ein gemeinsamer Einstiegspunkt könnte Normalize zuerst und danach die QUI-Basis laden. Beide Templates würden diesen Einstiegspunkt jeweils einmal importieren. Überschriftenrhythmus, redaktionelle Listen, Kartenmedien und Profilabstände können weiter vom jeweiligen Template oder Control gestaltet werden. Vor der Übernahme in Cologne sollten insbesondere Produktsuche, Variantenwahl, Warenkorb und Checkout gegen dessen bestehende Kaskade geprüft werden.
