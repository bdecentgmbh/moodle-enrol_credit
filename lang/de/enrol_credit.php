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
 * Strings for component 'enrol_credit', language 'de'.
 *
 * @package    enrol_credit
 * @copyright  2026 bdecent gmbh <https://bdecent.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['canntenrol'] = 'Einschreibung deaktiviert oder inaktiv';
$string['canntenrolearly'] = 'Sie können sich noch nicht einschreiben, weil die Einschreibung erst am {$a} beginnt.';
$string['canntenrollate'] = 'Sie können sich nicht mehr einschreiben, weil die Einschreibung am {$a} beendet wurde.';
$string['check_creditfields_details'] = '<p>Kurs-Credits werden in Nutzerprofilfeldern gespeichert. Nutzer/innen dürfen diese Felder nicht selbst ändern können, sonst könnten sie sich selbst Credits geben. Ein Credit-Feld muss ein Feld vom Typ "Eingabezeile" sein, das gesperrt ist ("Ist dieses Feld gesperrt?": Ja), nicht auf der Registrierungsseite angezeigt wird ("Auf der Registrierungsseite anzeigen?": Nein) und nicht eindeutig sein muss. Felder, die das nicht erfüllen, werden nicht verwendet: Nutzer/innen können damit weder einschreiben noch bezahlen, bis sie unter Website-Administration > Nutzer/innen > Nutzerprofilfelder korrigiert sind.</p>';
$string['check_creditfields_disabled'] = 'Die Einschreibung mit Kurs-Credits ist deaktiviert.';
$string['check_creditfields_name'] = 'Profilfelder für Kurs-Credits';
$string['check_creditfields_notset'] = 'In "Profilfeld für Credits" der Einschreibung mit Kurs-Credits ist kein Profilfeld gewählt.';
$string['check_creditfields_ok'] = 'Nutzer/innen können die Profilfelder mit ihren Kurs-Credits nicht ändern.';
$string['check_creditfields_problems'] = 'Diese Profilfelder für Kurs-Credits könnten Nutzer/innen ändern und werden daher nicht verwendet:';
$string['checkout'] = '{$a->credit_cost} Kurs-Credits werden von Ihrem Guthaben von {$a->user_credits} Credits abgezogen.';
$string['cohortnonmemberinfo'] = 'Nur Mitglieder der globalen Gruppe \'{$a}\' können sich einschreiben.';
$string['cohortonly'] = 'Nur für Mitglieder der globalen Gruppe';
$string['cohortonly_help'] = 'Die Einschreibung kann auf Mitglieder einer globalen Gruppe beschränkt werden. Eine Änderung dieser Einstellung wirkt sich nicht auf bestehende Einschreibungen aus.';
$string['confirmbulkdeleteenrolment'] = 'Möchten Sie die Einschreibung dieser Nutzer/innen wirklich löschen?';
$string['credit:config'] = 'Einschreibungen mit Kurs-Credits konfigurieren';
$string['credit:holdkey'] = 'Als Inhaber/in des Einschreibekennworts angezeigt werden';
$string['credit:manage'] = 'Eingeschriebene Nutzer/innen verwalten';
$string['credit:managecredits'] = 'Kurs-Credits von Nutzer/innen verwalten (Credits per Webservice gutschreiben)';
$string['credit:unenrol'] = 'Nutzer/innen vom Kurs abmelden';
$string['credit:unenrolself'] = 'Sich selbst vom Kurs abmelden';
$string['credit_cost'] = 'Preis in Credits';
$string['credit_cost_help'] = 'Die Anzahl der Credits, die Nutzer/innen bei der Einschreibung abgezogen werden.';
$string['customwelcomemessage'] = 'Individueller Begrüßungstext';
$string['customwelcomemessage_help'] = 'Ein individueller Begrüßungstext kann als reiner Text oder im Moodle-Auto-Format eingegeben werden, auch mit HTML- und Multi-Language-Tags.

Folgende Platzhalter können im Text verwendet werden:

* Kursname {$a->coursename}
* Link zum Nutzerprofil {$a->profileurl}
* E-Mail-Adresse {$a->email}
* Vollständiger Name {$a->fullname}';
$string['defaultrole'] = 'Rolle im Kurs';
$string['defaultrole_desc'] = 'Wählen Sie die Rolle, die Nutzer/innen bei der Einschreibung zugewiesen wird.';
$string['deleteselectedusers'] = 'Ausgewählte Einschreibungen löschen';
$string['editselectedusers'] = 'Ausgewählte Einschreibungen bearbeiten';
$string['enrol_credit'] = 'Mit Kurs-Credits einschreiben';
$string['enrolenddate'] = 'Einschreibungsende';
$string['enrolenddate_help'] = 'Wenn diese Option aktiviert ist, können Nutzer/innen sich nur bis zu diesem Zeitpunkt einschreiben.';
$string['enrolenddaterror'] = 'Das Einschreibungsende muss nach dem Einschreibungsbeginn liegen.';
$string['enrolfailed'] = 'Die Einschreibung ist fehlgeschlagen. Es wurden keine Credits abgezogen.';
$string['enrolme'] = 'Einschreiben';
$string['enrolperiod'] = 'Teilnahmedauer';
$string['enrolperiod_desc'] = 'Standarddauer, für die die Einschreibung gültig ist. Bei 0 ist die Teilnahmedauer standardmäßig unbegrenzt.';
$string['enrolperiod_help'] = 'Die Zeitdauer, in der die Einschreibung gültig ist, beginnend mit dem Moment der Einschreibung. Wenn diese Option deaktiviert ist, ist die Teilnahmedauer unbegrenzt.';
$string['enrolstartdate'] = 'Einschreibungsbeginn';
$string['enrolstartdate_help'] = 'Wenn diese Option aktiviert ist, können Nutzer/innen sich erst ab diesem Zeitpunkt einschreiben.';
$string['error_creditcost'] = 'Der Preis in Credits muss null oder eine positive Zahl sein.';
$string['expiredaction'] = 'Aktion bei Ablauf der Kurseinschreibung';
$string['expiredaction_help'] = 'Legen Sie fest, was nach dem Ablauf der Einschreibung passiert. Beachten Sie, dass beim Abmelden einige Nutzerdaten und Einstellungen aus dem Kurs gelöscht werden.';
$string['expirymessageenrolledbody'] = 'Hallo {$a->user},

Ihre Einschreibung im Kurs \'{$a->course}\' läuft am {$a->timeend} ab.

Wenn Sie Fragen haben, wenden Sie sich bitte an {$a->enroller}.';
$string['expirymessageenrolledsubject'] = 'Ihre Einschreibung läuft in Kürze ab';
$string['expirymessageenrollerbody'] = 'Im Kurs \'{$a->course}\' läuft für folgende Nutzer/innen die Einschreibung innerhalb der nächsten {$a->threshold} ab:

{$a->users}

Sie können die Teilnahmedauer hier verlängern: {$a->extendurl}';
$string['expirymessageenrollersubject'] = 'Einschreibungen laufen in Kürze ab';
$string['fieldnotusable'] = 'Die Einschreibung mit Kurs-Credits ist nicht möglich, weil die Credits auf dieser Website nicht richtig eingerichtet sind. Bitte wenden Sie sich an die Administration.';
$string['fieldnotusable_option'] = '{$a->name} - nicht verwendbar: {$a->problems}';
$string['fieldproblem_datatype'] = 'keine Eingabezeile';
$string['fieldproblem_missing'] = 'das Feld existiert nicht';
$string['fieldproblem_notlocked'] = 'nicht gesperrt, Nutzer/innen können es bearbeiten';
$string['fieldproblem_signup'] = 'auf der Registrierungsseite angezeigt, Nutzer/innen können es bei der Registrierung setzen';
$string['fieldproblem_unique'] = 'eindeutige Werte erforderlich';
$string['fieldproblems'] = 'Diese Profilfelder werden nicht für Kurs-Credits verwendet, bis sie unter Website-Administration > Nutzer/innen > Nutzerprofilfelder korrigiert sind:';
$string['groupkey'] = 'Einschreibekennwort für Gruppen verwenden';
$string['groupkey_desc'] = 'Standardmäßig Einschreibekennwörter für Gruppen verwenden.';
$string['groupkey_help'] = 'Zusätzlich zum Einschreibekennwort für den Kurs lassen sich Einschreibekennwörter für Gruppen festlegen. Mit einem Einschreibekennwort für Gruppen werden Nutzer/innen bei der Einschreibung automatisch einer Gruppe zugewiesen.

Hinweis: Dafür muss in den Einschreibeeinstellungen ein Einschreibekennwort für den Kurs und in den Gruppeneinstellungen ein Einschreibekennwort für die Gruppen festgelegt sein.';
$string['instancefields'] = 'Profilfelder pro Einschreibemethode';
$string['instancefields_desc'] = 'Profilfelder, die Trainer/innen in einer Einschreibung mit Kurs-Credits (und in der Voraussetzung "Bezahlung mit Kurs-Credits") statt des obigen "Profilfeld für Credits" wählen dürfen, zum Beispiel für getrennte Guthaben pro Produkt oder Kunde. Nur Felder, die Nutzer/innen nicht selbst ändern können, sind wählbar: Eingabezeilen, die gesperrt sind, nicht auf der Registrierungsseite angezeigt werden und nicht eindeutig sein müssen. Ist keines gewählt, verwenden alle Einschreibungen das "Profilfeld für Credits".';
$string['insufficient_credits'] = 'Ihr Guthaben reicht für die Einschreibung nicht aus. Benötigt werden {$a->credit_cost} Credits, Ihr Guthaben beträgt {$a->user_credits} Credits.';
$string['keyholder'] = 'Sie sollten das Einschreibekennwort erhalten haben von:';
$string['longtimenosee'] = 'Inaktive abmelden nach';
$string['longtimenosee_help'] = 'Wenn Nutzer/innen lange Zeit nicht auf den Kurs zugegriffen haben, werden sie automatisch abgemeldet. Dieser Parameter legt die maximale Inaktivitätsdauer fest.';
$string['maxenrolled'] = 'Maximale Einschreibungen';
$string['maxenrolled_help'] = 'Die maximale Anzahl von Nutzer/innen, die sich einschreiben können (0 = unbeschränkt).';
$string['maxenrolledreached'] = 'Die maximale Anzahl von Einschreibungen ist bereits erreicht.';
$string['messageprovider:expiry_notification'] = 'Benachrichtigungen zum Ablauf von Einschreibungen mit Kurs-Credits';
$string['newenrols'] = 'Neue Einschreibungen erlauben';
$string['newenrols_desc'] = 'Nutzer/innen dürfen sich standardmäßig in neue Kurse einschreiben.';
$string['newenrols_help'] = 'Diese Option legt fest, ob Nutzer/innen sich in diesen Kurs einschreiben dürfen.';
$string['not_set'] = 'Nicht festgelegt';
$string['pluginname'] = 'Einschreibung mit Kurs-Credits';
$string['pluginname_desc'] = '';
$string['privacy:metadata'] = 'Das Plugin Einschreibung mit Kurs-Credits speichert selbst keine personenbezogenen Daten. Guthaben werden in einem Nutzerprofilfeld gespeichert, Einschreibungen in den Einschreibungstabellen von Moodle; beide werden von Moodle verwaltet und exportiert.';
$string['profile_field_instance'] = 'Profilfeld für Credits';
$string['profile_field_instance_help'] = 'Das Nutzerprofilfeld, von dessen Guthaben bei der Einschreibung über diese Methode abgebucht wird. "Standard der Website" verwendet das "Profilfeld für Credits" aus den Plugin-Einstellungen. Welche weiteren Felder zur Wahl stehen, legt die Administration in "Profilfelder pro Einschreibemethode" fest.';
$string['profile_field_map'] = 'Profilfeld für Credits';
$string['profile_field_map_help'] = 'Wählen Sie das Nutzerprofilfeld, in dem die Kurs-Credits gespeichert werden. Nur Eingabezeilen, die gesperrt sind, nicht auf der Registrierungsseite angezeigt werden und nicht eindeutig sein müssen, sind wählbar, damit Nutzer/innen ihre Credits nicht selbst ändern können. Einschreibungen verwenden dieses Feld, wenn für sie kein anderes gewählt ist (siehe "Profilfelder pro Einschreibemethode").';
$string['profile_field_missing'] = 'Gelöschtes Profilfeld (ID {$a})';
$string['profile_field_sitedefault'] = 'Standard der Website: {$a}';
$string['purchase'] = 'Kaufen';
$string['role'] = 'Rolle im Kurs';
$string['sendcoursewelcomemessage'] = 'Begrüßungstext versenden';
$string['sendcoursewelcomemessage_help'] = 'Nach der Einschreibung kann Nutzer/innen ein Begrüßungstext per E-Mail gesendet werden. Wenn er vom Kurskontakt gesendet wird (standardmäßig Trainer/in) und mehrere Personen diese Rolle haben, wird die E-Mail von der Person gesendet, der die Rolle zuerst zugewiesen wurde.';
$string['sendexpirynotificationstask'] = 'Einschreibung mit Kurs-Credits: Benachrichtigungen zum Ablauf senden';
$string['showhint'] = 'Hinweis zeigen';
$string['showhint_desc'] = 'Erstes Zeichen des Gastzugangsschlüssels zeigen.';
$string['status'] = 'Bestehende Einschreibungen aktiv halten';
$string['status_desc'] = 'Einschreibung mit Kurs-Credits in neuen Kursen aktivieren.';
$string['status_help'] = 'Wenn diese Option aktiviert und "Neue Einschreibungen erlauben" deaktiviert ist, haben nur bereits eingeschriebene Nutzer/innen Zugriff auf den Kurs. Wenn sie deaktiviert ist, ist diese Einschreibemethode praktisch abgeschaltet: Alle bestehenden Einschreibungen sind gesperrt und neue sind nicht möglich.';
$string['syncenrolmentstask'] = 'Einschreibung mit Kurs-Credits: Einschreibungen synchronisieren';
$string['unenrol'] = 'Nutzer/in abmelden';
$string['unenrolselfconfirm'] = 'Möchten Sie sich wirklich vom Kurs "{$a}" abmelden?';
$string['unenroluser'] = 'Möchten Sie "{$a->user}" wirklich vom Kurs "{$a->course}" abmelden?';
$string['unenrolusers'] = 'Nutzer/innen abmelden';
$string['welcometocourse'] = 'Willkommen im Kurs {$a}';
$string['welcometocoursetext'] = 'Willkommen im Kurs {$a->coursename}!

Falls noch nicht geschehen, ergänzen Sie bitte Ihr Profil, damit wir mehr über Sie erfahren:

  {$a->profileurl}';
