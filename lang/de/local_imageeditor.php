<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Strings for component 'local_imageeditor', language 'de'.
 *
 * @package    local_imageeditor
 * @copyright  2026 Marcus Green
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aibackend'] = 'KI-System für Bilder';
$string['aibackend_core_ai_subsystem'] = 'KI-Subsystem von Moodle';
$string['aibackend_desc'] = 'Das KI-System, das die Bilder erzeugt. Das KI-Subsystem von Moodle (ab Moodle 4.5) verwendet die KI-Anbieter unter Website-Administration > Allgemein > KI. Local AI manager (https://github.com/mebis-lp/moodle-local_ai_manager) verwendet seinen Einsatzzweck „Bildgenerierung“ mit eigenen Mandanten, Kontingenten und Limits. tool_aiconnect wird nicht angeboten, da es keine Bilder erzeugen kann.';
$string['aibackend_local_ai_manager'] = 'Local AI manager';
$string['aibackendnotinstalled'] = '{$a} (nicht installiert)';
$string['aigenerateimage'] = 'Bilder mit KI erzeugen';
$string['aigenerateimage_desc'] = 'Erlaubt Lehrenden, in Formularen, die das anbieten, Bilder mit den KI-Anbietern der Website in den Bildeditor zu erzeugen. Ein Anbieter, der Bilder erzeugen kann, muss aktiviert sein (Website-Administration > Allgemein > KI). Lehrende benötigen die Fähigkeit local/imageeditor:generateimage und müssen zuerst der KI-Richtlinie zustimmen.';
$string['aiheading'] = 'KI-Bilder';
$string['aiheading_desc'] = 'Bilder mit den KI-Anbietern der Website erzeugen.';
$string['ainotavailable'] = 'Das Erzeugen von Bildern mit KI ist hier nicht verfügbar.';
$string['aipolicynotaccepted'] = 'Sie müssen der KI-Richtlinie zustimmen, bevor Sie Bilder erzeugen.';
$string['aipurposeplace'] = 'Erzeugen von Bildern im Bildeditor, in Formularen, die ihn verwenden (etwa im Formular der Bildauswahl-Frage).';
$string['aistatus_backendmissing'] = 'Das Erzeugen von Bildern mit KI wird nicht angezeigt, weil das in den Einstellungen des Bildeditors gewählte KI-System nicht installiert ist.';
$string['aistatus_backendunavailable'] = 'Die Bilderzeugung ist im gewählten KI-System nicht verfügbar.';
$string['aistatus_courseoff'] = 'Das Erzeugen von Bildern mit KI wird nicht angezeigt, weil KI-Werkzeuge in diesem Kurs ausgeschaltet sind.';
$string['aistatus_nocapability'] = 'Das Erzeugen von Bildern mit KI wird nicht angezeigt, weil Sie hier nicht die nötige Fähigkeit haben.';
$string['aistatus_nomodel'] = 'Das Erzeugen von Bildern mit KI wird nicht angezeigt, weil bei keinem KI-Anbieter, der Bilder erzeugen kann, ein Modell eingestellt ist. Prüfen Sie die Einstellungen für die Bilderzeugung unter {$a}.';
$string['aistatus_noprovider'] = 'Das Erzeugen von Bildern mit KI wird nicht angezeigt, weil kein KI-Anbieter für die Bilderzeugung aktiviert ist. Richten Sie einen unter {$a} ein.';
$string['aspectratio'] = 'Seitenverhältnis';
$string['aspectratiofree'] = 'Frei';
$string['cropapplyhint'] = 'Zuschnitt übernehmen (Eingabetaste)';
$string['cropcancelhint'] = 'Zuschnitt abbrechen (Esc)';
$string['cropimage'] = 'Bild zuschneiden';
$string['cropoptions'] = 'Zuschnittoptionen';
$string['deleteimage'] = 'Bild löschen';
$string['discardchanges'] = 'Verwerfen';
$string['dropimage'] = 'Bild hierher ziehen oder zum Hochladen klicken';
$string['flipimagehorizontal'] = 'Horizontal spiegeln';
$string['flipimagevertical'] = 'Vertikal spiegeln';
$string['imageeditor:generateimage'] = 'Bilder mit KI im Bildeditor erzeugen';
$string['imagetools'] = 'Bildwerkzeuge';
$string['pluginname'] = 'Bildeditor';
$string['privacy:metadata'] = 'Der Bildeditor speichert keine personenbezogenen Daten. Bilder werden im Entwurfsbereich der Person gespeichert, den das Formular mit dem Editor speichert.';
$string['redoedit'] = 'Wiederholen';
$string['replaceimage'] = 'Bild ersetzen';
$string['resetimage'] = 'Auf Original zurücksetzen';
$string['resolutionlow'] = 'Für die beste Qualität empfehlen wir ein Bild mit mindestens 512 Pixel Breite.';
$string['rotateimageleft'] = 'Nach links drehen';
$string['rotateimageright'] = 'Nach rechts drehen';
$string['savechanges'] = 'Änderungen speichern';
$string['undoedit'] = 'Rückgängig';
$string['unsavededits'] = 'Ungespeicherte Änderungen';
$string['uploadimage'] = 'Bild hochladen';
