<?php

declare(strict_types=1);

require_once IPS_GetScriptFile(GetLocalConfig('HM_INSTANCE_REVISE_HELPER'));

// HM_ExtractNormalize('HmIP-XXXX', 'xxxxxxxxxxxxxx', true);

/* HM-LC-Dim1TPBU-FM */
// 
HM_Normalize('HM-LC-Dim1TPBU-FM', 'QEQ0342340', 'Lichtschiene'); // Garderobe

/* HM-LC-Sw4-Ba-PCB */
// HM_Normalize('HM-LC-Sw4-Ba-PCB', 'OEQ1048777', 'Trafo', [ 1 => 'Trafo#1 - Feinstaubsensor' ]); // Schuppen

/* ELV-SH-CTH */
// HM_Normalize('ELV-SH-CTH', '004B2560000B82', 'Schaltkasten Küchenbeet'); // Garten
// HM_Normalize('ELV-SH-CTH', '004B2560000B85', 'Schaltkasten Wall'); // Garten
// HM_Normalize('ELV-SH-CTH', '004B2560000F8A', 'Schaltkasten'); // Garage
// HM_Normalize('ELV-SH-CTH', '004B2560000FB1', 'Schaltkasten'); // Schuppen

/* HmIP-BRC2 */
// HM_Normalize('HmIP-BRC2', '0019DA49A71714', 'Lichtschiene Taster'); // Küche
// HM_Normalize('HmIP-BRC2', '0019DBE98FB2F2', 'Lichtschiene Esstisch Taster'); // Wohnzimmer
// HM_Normalize('HmIP-BRC2', '0019DBE98FB3E0', 'Hängeschrank Taster'); // Küche
// HM_Normalize('HmIP-BRC2', '0019DBE98FB417', 'Licht Taster 1'); // Kellerflur
// HM_Normalize('HmIP-BRC2', '0019DBE98FB8DE', 'Lichtschiene Sofa Taster'); // Wohnzimmer
// HM_Normalize('HmIP-BRC2', '0019DBE9942C5A', 'Licht Taster 1'); // Flur
// HM_Normalize('HmIP-BRC2', '0019DBE9942C66', 'Licht Taster 2'); // Kellerflur
// HM_Normalize('HmIP-BRC2', '0019DBE9942C74', 'Licht Taster 2'); // Flur
// HM_Normalize('HmIP-BRC2', '0019DBE9943135', 'Licht Taster'); // Dachflur
// HM_Normalize('HmIP-BRC2', '0019DBE9943159', 'Licht Taster 1'); // Empore
// HM_Normalize('HmIP-BRC2', '0019DBE994315D', 'Licht Taster 2'); // Empore
// HM_Normalize('HmIP-BRC2', '0019DBE9943161', 'Licht vorne Taster'); // Kellerraum groß
// HM_Normalize('HmIP-BRC2', '0019DBE99D7AED', 'Taster', [ 1 => 'Taster unten', 2 => 'Taster oben' ]); // Eltern-Schlafzimmer

/* HmIP-BROLL */
// HM_Normalize('HmIP-BROLL', '00111BE98B7EAB', 'Rolladen'); // Gäste-WC
// HM_Normalize('HmIP-BROLL', '00111BE99841D0', 'Rolladen mitte'); // Wohnzimmer
// HM_Normalize('HmIP-BROLL', '00111BE99841E9', 'Rolladen'); // Gäste-WC
// HM_Normalize('HmIP-BROLL', '00111BE99841F0', 'Rolladen'); // Gäste-Schlafzimmer
// HM_Normalize('HmIP-BROLL', '00111BE998424B', 'Rolladen Garten'); // Küche
// HM_Normalize('HmIP-BROLL', '00111BE9984251', 'Rolladen links'); // Wohnzimmer
// HM_Normalize('HmIP-BROLL', '00111BE9984264', 'Rolladen rechts'); // Wohnzimmer
// HM_Normalize('HmIP-BROLL', '00111BE998426D', 'Rolladen Vorplatz'); // Küche
// HM_Normalize('HmIP-BROLL', '00111BE99843A1', 'Rolladen'); // Garderobe
// HM_Normalize('HmIP-BROLL', '00111D8994B20A', 'Rolladen'); // Kellerraum klein
// HM_Normalize('HmIP-BROLL', '00111D8994B25D', 'Rolladen'); // Waschküche

/* HmIP-BS2 */
// HM_Normalize('HmIP-BS2', '00315F298E56D2', 'Schalter', [ 4 => 'Schalter Licht (oben)', 8 => 'Schalter Ventilator (unten)' ]); // Gäste-Schlafzimmer
// HM_SetPresentation('00315F298E56D2:4', 'STATE', 'Switch', 'Local.Licht');
// HM_Normalize('HmIP-BS2', '00315F298E5B66', 'Schalter', [ 1 => 'Schalter (Taster oben)', 2 => 'Schalter (Taster unten)', 4 => 'Schalter Licht (oben)', 8 => 'Schalter Ventilator (unten)' ]); // Gäste-Wohnzimmer
// HM_SetPresentation('00315F298E5B66:4', 'STATE', 'Switch', 'Local.Licht');

/* HmIP-BSM */
// HM_Normalize('HmIP-BSM', '00085A498AB678', 'Licht'); // Vorratskeller
// HM_Normalize('HmIP-BSM', '00085A499BEC01', 'Wandleuchte'); // Terrasse
// HM_Normalize('HmIP-BSM', '00085BE98C269F', 'Licht Fenster'); // Eltern-Badezimmer
// HM_Normalize('HmIP-BSM', '00085BE98C26A7', 'Licht'); // Dachflur
// HM_Normalize('HmIP-BSM', '00085BE98C26ED', 'Nachtlicht'); // Eltern-Badezimmer
// HM_Normalize('HmIP-BSM', '00085BE98C2788', 'Lichtschiene Esstisch'); // Wohnzimmer
// HM_Normalize('HmIP-BSM', '00085BE98C2797', 'Sideboard'); // Wohnzimmer
// HM_SetPresentation('00085BE98C2797:4', 'STATE', 'Switch', 'Local.Steckdose');
// HM_Normalize('HmIP-BSM', '00085BE98C27A9', 'Lichtschiene Sofa'); // Wohnzimmer
// HM_Normalize('HmIP-BSM', '00085BE98C27B5', 'Wandleuchte', [ 1 => 'Wandleuchte (Taster unten)', 2 => 'Wandleuchte (Taster oben)' ]); // Vorplatz
// HM_Normalize('HmIP-BSM', '00085BE98C27B8', 'Lichtschiene'); // Kellerflur
// HM_Normalize('HmIP-BSM', '00085BE98C27C9', 'Licht'); // Gäste-WC
// HM_Normalize('HmIP-BSM', '00085BE98C27CC', 'Licht Tür'); // Eltern-Badezimmer
// HM_Normalize('HmIP-BSM', '00085BE98C27CD', 'Deckenventilator'); // Wohnzimmer
// HM_SetPresentation('00085BE98C27CD:4', 'STATE', 'Switch', 'Local.Ventilator');
// HM_Normalize('HmIP-BSM', '00085BE98EF971', 'Licht'); // Flur
// HM_Normalize('HmIP-BSM', '00085BE98EF9F1', 'Licht'); // Kellerflur
// HM_Normalize('HmIP-BSM', '00085BE98F127F', 'Licht'); // Hausanschlussraum
// HM_Normalize('HmIP-BSM', '00085BE9941E2F', 'Licht', [ 1 => 'Licht (Taster unten)', 2 => 'Licht (Taster oben)' ]); // Arbeitszimmer
// HM_Normalize('HmIP-BSM', '00085BE9941E4B', 'Licht'); // Waschküche
// HM_Normalize('HmIP-BSM', '00085BE9941E4F', 'Licht'); // Kellerraum klein
// HM_Normalize('HmIP-BSM', '00085BE9941E52', 'Licht'); // Empore
// HM_Normalize('HmIP-BSM', '00085BE9941E8F', 'Lichtschiene'); // Küche
// HM_Normalize('HmIP-BSM', '00085BE9941E98', 'Hängeschrank'); // Küche
// HM_Normalize('HmIP-BSM', '00085BE9941F4F', 'Licht hinten'); // Kellerraum groß
// HM_Normalize('HmIP-BSM', '00085BE9941F53', 'Licht vorne'); // Kellerraum groß
// HM_Normalize('HmIP-BSM', '00085BE9941F59', 'Lichtschiene'); // Zockerbude
// HM_Normalize('HmIP-BSM', '00085BE994202C', 'Licht'); // Kellerbad
// HM_Normalize('HmIP-BSM', '00085BE9942044', 'Spiegelschrank'); // Gäste-Badezimmer
// HM_Normalize('HmIP-BSM', '00085BE9942051', 'Deckenleuchte'); // Gäste-Badezimmer

/* HmIP-BWTH */
// HM_Normalize('HmIP-BWTH', '000C98A98AB0C9', 'Thermostat'); // Arbeitszimmer
// HM_Normalize('HmIP-BWTH', '000C9A4999F283', 'Thermostat'); // Eltern-Schlafzimmer
// HM_Normalize('HmIP-BWTH', '000C9A4999F288', 'Thermostat'); // Wohnzimmer
// HM_Normalize('HmIP-BWTH', '000C9A4999F28E', 'Thermostat'); // Flur
// HM_Normalize('HmIP-BWTH', '000C9A4999F290', 'Thermostat'); // Gäste-WC
// HM_Normalize('HmIP-BWTH', '000C9A4999F291', 'Thermostat'); // Gäste-Wohnzimmer
// HM_Normalize('HmIP-BWTH', '000C9A4999F295', 'Thermostat'); // Gäste-Schlafzimmer
// HM_Normalize('HmIP-BWTH', '000C9A4999F296', 'Thermostat'); // Zockerbude
// HM_Normalize('HmIP-BWTH', '000C9A4999F299', 'Thermostat'); // Gäste-Badezimmer
// HM_Normalize('HmIP-BWTH', '000C9A4999F29D', 'Thermostat'); // Küche

/* HmIP-DSD-PCB */
// HM_Normalize('HmIP-DSD-PCB', '0026DA49A82717', 'Türklingel'); // Hausanschlussraum

/* HmIP-ESI */
// HM_Normalize('HmIP-ESI', '003FA0C9AD71FE', 'Energiezähler'); // Waschküche

/* HmIP-eTRV-2 */
// HM_Normalize('HmIP-eTRV-2', '002A9F29B39514', 'Heizkörper'); // Gäste-Badezimmer
// HM_Normalize('HmIP-eTRV-E', '002A9D89AFA5F1', 'Heizkörper'); // Waschküche
// HM_Normalize('HmIP-eTRV-E', '002A9D89AFA8FD', 'Heizkörper'); // Kellerbad
// HM_Normalize('HmIP-eTRV-E', '002A9D89AFA903', 'Heizkörper'); // Kellerraum klein
// HM_Normalize('HmIP-eTRV-E', '002A9D89AFB403', 'Heizkörper'); // Kellerraum groß

/* HmIP-FDT */
// HM_Normalize('HmIP-FDT', '000E1BE98F22EE', 'Strahler Wand'); // Terrasse
// HM_SetPresentation('000E1BE98F22EE:2', 'STATE', 'Switch', 'Local.Strahler');
// HM_Normalize('HmIP-FDT', '000E1BE98F24CE', 'Strahler Vordach'); // Terrasse
// HM_SetPresentation('000E1BE98F24CE:2', 'STATE', 'Switch', 'Local.Strahler');
// HM_Normalize('HmIP-FDT', '000E1D898EED49', 'Schrank oben'); // Wohnzimmer
// HM_SetPresentation('000E1D898EED49:2', 'STATE', 'Switch', 'Local.Licht');
// HM_Normalize('HmIP-FDT', '000E1D898EFB80', 'Schrank mitte'); // Wohnzimmer
// HM_SetPresentation('000E1D898EFB80:2', 'STATE', 'Switch', 'Local.Licht');
// HM_Normalize('HmIP-FDT', '000E1D898EFB8C', 'Schrank unten'); // Wohnzimmer
// HM_SetPresentation('000E1D898EFB8C:2', 'STATE', 'Switch', 'Local.Licht');

/* HmIP-FSI16 */
// HM_Normalize('HmIP-FSI16', '00255D89B20ABC', 'Deckenlicht'); // Garage
// HM_SetPresentation('00255D89B20ABC:3', 'STATE', 'Switch', 'Local.Licht');

/* HmIP-FSI6 */
// HM_Normalize('HmIP-FSI6', '005C65A999BEF7', 'Deckenlicht'); // Schuppen
// HM_SetPresentation('005C65A999BEF7:3', 'STATE', 'Switch', 'Local.Licht');

/* HmIP-FSM */
// HM_Normalize('HmIP-FSM', '000895699E532E', 'Flutlicht Stellplatz'); // Schuppen
// HM_SetPresentation('000895699E532E:2', 'STATE', 'Switch', 'Local.Flutlicht');
// HM_Normalize('HmIP-FSM', '000895699E557B', 'Drainagepumpe'); // Garten
// HM_Normalize('HmIP-FSM', '000895699E55BA', 'Beleuchtungskreis 2 - Trafo'); // Schuppen
// HM_Normalize('HmIP-FSM', '000895699E58F1', 'Kamera Vorplatz'); // Garage
// HM_Normalize('HmIP-FSM', '00089A498B6759', 'Kaltwasser-Ventil'); // Dachflur
// HM_Normalize('HmIP-FSM', '00089BE98DA709', 'Flutlicht Vorplatz'); // Vorplatz
// HM_SetPresentation('00089BE98DA709:2', 'STATE', 'Switch', 'Local.Flutlicht');
// HM_Normalize('HmIP-FSM', '00089BE98DA8B8', 'Steckdosen Vordach'); // Terrasse
// HM_SetPresentation('00089BE98DA8B8:2', 'STATE', 'Switch', 'Local.Steckdose');
// HM_Normalize('HmIP-FSM', '00089BE98DAA11', 'Strahler'); // Grillplatz
// HM_SetPresentation('00089BE98DAA11:2', 'STATE', 'Switch', 'Local.Strahler');
// HM_Normalize('HmIP-FSM', '00089BE98DAABA', 'Strahler rechts'); // Schuppen
// HM_SetPresentation('00089BE98DAABA:2', 'STATE', 'Switch', 'Local.Strahler');
// HM_Normalize('HmIP-FSM', '00089BE98DAACD', 'Strahler vorne'); // Schuppen
// HM_SetPresentation('00089BE98DAACD:2', 'STATE', 'Switch', 'Local.Strahler');
// HM_Normalize('HmIP-FSM', '00089BE98DAAF9', 'Poller Grillplatz'); // Grillplatz
// HM_SetPresentation('00089BE98DAAF9:2', 'STATE', 'Switch', 'Local.Poller');
// HM_Normalize('HmIP-FSM', '00089BE99164BD', 'Flutlicht Schuppen'); // Schuppen
// HM_SetPresentation('00089BE99164BD:2', 'STATE', 'Switch', 'Local.Flutlicht');
// HM_Normalize('HmIP-FSM', '00089BE998DEFC', 'Flutlicht Terrasse'); // Garten
// HM_SetPresentation('00089BE998DEFC:2', 'STATE', 'Switch', 'Local.Flutlicht');
// HM_Normalize('HmIP-FSM', '00089D89A168E1', 'Heizungsaktor'); // Eltern-Badezimmer

/* HmIP-FSM16 */
// HM_Normalize('HmIP-FSM16', '000B9BE9993D9C', 'Steckdosen links'); // Terrasse
// HM_SetPresentation('000B9BE9993D9C:2', 'STATE', 'Switch', 'Local.Steckdose');
// HM_Normalize('HmIP-FSM16', '000B9BE9993DAD', 'Steckdose rechts'); // Terrasse
// HM_SetPresentation('000B9BE9993DAD:2', 'STATE', 'Switch', 'Local.Steckdose');
// HM_Normalize('HmIP-FSM16', '000B9BE9A246C1', 'Stromversorgung Vordach'); // Terrasse
// HM_SetPresentation('000B9BE9A246C1:2', 'STATE', 'Switch', 'Local.Stromversorgung');
// HM_Normalize('HmIP-FSM16', '000B9F29A728D3', 'Steckdosen Grillplatz'); // Garten
// HM_SetPresentation('000B9F29A728D3:2', 'STATE', 'Switch', 'Local.Steckdose');
// HM_Normalize('HmIP-FSM16', '000B9F29A728D9', 'Steckdose Vorplatz'); // Schuppen
// HM_SetPresentation('000B9F29A728D9:2', 'STATE', 'Switch', 'Local.Steckdose'); //
// HM_Normalize('HmIP-FSM16', '000BA4098C92CC', 'Stromversorgung Wall'); // Garten
// HM_SetPresentation('000BA4098C92CC:2', 'STATE', 'Switch', 'Local.Stromversorgung');

/* HmIP-HAP */
// HM_Normalize('HmIP-HAP', '0003DBE98D3878', 'Homematic HAP (KG)'); // Hausanschlussraum
// HM_Normalize('HmIP-HAP', '0003DBE98D3D4A', 'Homematic HAP (DG)'); // Arbeitszimmer

/* HmIP-MOD-OC8 */
$names = [
    10 => 'Rechts - Licht!',
    14 => 'Rechts - Lüften!',
    18 => 'Rechts - Zu!',
    22 => 'Rechts - Auf!',
    26 => 'Links - Licht!',
    30 => 'Links - Lüften!',
    34 => 'Links - Zu!',
    38 => 'Links - Auf!'
];
// HM_Normalize('HmIP-MOD-OC8', '000D18A9A5AC93', 'Tor-Aktor', i$names); // Garage
$names = [
    10 => 'Leuchtturm (BK 2-1)',
    14 => 'Leuchten Nachbarn (BK 2-2)',
    18 => 'Lichterkette Nachbarn (BK 2-3)',
    22 => 'Brunnenbeleuchtung (BK 2-4)',
    26 => 'Hochbeete (BK 2-5)',
    30 => 'Beleuchtungskreis 2-6',
    34 => 'Beleuchtungskreis 2-7',
    38 => 'Beleuchtungskreis 2-8'
];
// HM_Normalize('HmIP-MOD-OC8', '000D20C9913ABB', 'Beleuchtungskreis 2', $names); // Garten
// HM_SetPresentation('000D20C9913ABB:10', 'STATE', 'Switch', 'Local.Leuchtturm');
// HM_SetPresentation('000D20C9913ABB:14', 'STATE', 'Switch', 'Local.Leuchte');
// HM_SetPresentation('000D20C9913ABB:18', 'STATE', 'Switch', 'Local.Lichterkette');
// HM_SetPresentation('000D20C9913ABB:22', 'STATE', 'Switch', 'Local.Licht');
// HM_SetPresentation('000D20C9913ABB:26', 'STATE', 'Switch', 'Local.Licht');
// HM_SetPresentation('000D20C9913ABB:30', 'STATE', 'Switch', 'Local.Licht');
// HM_SetPresentation('000D20C9913ABB:34', 'STATE', 'Switch', 'Local.Licht');
// HM_SetPresentation('000D20C9913ABB:38', 'STATE', 'Switch', 'Local.Licht');

/* HmIP-MOD-RC8 */
$names = [
    1 => 'Rechts - Unten?',
    2 => 'Rechts - Oben?',
    3 => 'Rechts - Licht?',
    5 => 'Links - Unten?',
    6 => 'Links - Oben?',
    7 => 'Links - Licht?'
];
// HM_Normalize('HmIP-MOD-RC8', '00145709AED9FE', 'Tor-Kontakt', $names); // Garage

/* HmIP-PCBS */
// HM_Normalize('HmIP-PCBS', '00045A49A87691', 'Lichterkette Zaun (BK 3B)'); // Garten
// HM_SetPresentation('00045A49A87691:3', 'STATE', 'Switch', 'Local.Lichterkette');
// HM_Normalize('HmIP-PCBS', '00045A49A87866', 'Leuchten Küchenbeet (BK 3A)'); // Garten
// HM_SetPresentation('00045A49A87866:3', 'STATE', 'Switch', 'Local.Leuchte');
// HM_Normalize('HmIP-PCBS', '00045A49A87C79', 'Lichterkette Bäume (BK 1B)'); // Garten
// HM_SetPresentation('00045A49A87C79:3', 'STATE', 'Switch', 'Local.Lichterkette');
// HM_Normalize('HmIP-PCBS', '00045A49A87C9D', 'Pflanztrog Garage (BK 4A)'); // Vorplatz
// HM_SetPresentation('00045A49A87C9D:3', 'STATE', 'Switch', 'Local.Licht');
// HM_Normalize('HmIP-PCBS', '00045A49A87D23', 'Poller Vorplatz (BK 1C)'); // Garten
// HM_SetPresentation('00045A49A87D23:3', 'STATE', 'Switch', 'Local.Poller');
// HM_Normalize('HmIP-PCBS', '00045A49A87E1E', 'Beleuchtungskreis 3C'); // Garten
// HM_Normalize('HmIP-PCBS', '00045A49A87E2F', 'Leuchten Garten (BK 1A)'); // Garten
// HM_SetPresentation('00045A49A87E2F:3', 'STATE', 'Switch', 'Local.Leuchte');
// HM_Normalize('HmIP-PCBS', '000460C99F693F', 'Türöffner'); // Hausanschlussraum

/* HmIP-PS */
// HM_Normalize('HmIP-PS', '0002170990E154', 'Anrichte'); // Wohnzimmer
// HM_SetPresentation('0002170990E154:3', 'STATE', 'Switch', 'Local.Tischlampe');
// HM_Normalize('HmIP-PS', '000217099E49E7', 'Nachtlicht'); // Flur
// HM_SetPresentation('000217099E49E7:3', 'STATE', 'Switch', 'Local.Stehlampe');

/* HmIP-PSM */
// HM_Normalize('HmIP-PSM', '0001D709904342', 'Beleuchtungskreis 1 - Trafo'); // Schuppen
// HM_Normalize('HmIP-PSM', '0001D70995178E', 'Zwischenstecker 5'); // Kellerraum groß (Dörrgerät)
// HM_SetPresentation('0001D70995178E:3', 'STATE', 'Switch', 'Local.Steckdose');
// HM_Normalize('HmIP-PSM', '0001DD89AAD814', 'Zwischenstecker 4'); // ohne Raum
// HM_SetPresentation('0001DD89AAD814:3', 'STATE', 'Switch', 'Local.Steckdose');

/* HmIP-PSM-2 */
// HM_Normalize('HmIP-PSM-2', '0034DD89B9B5B9', 'Zwischenstecker 8'); // Wohnzimmer
// HM_SetPresentation('0034DD89B9B5B9:3', 'STATE', 'Switch', 'Local.Steckdose');

/* HmIP-RGBW_RGBW */
// HM_Normalize('HmIP-RGBW_RGBW', '0033E5A98F29A6', 'Stimmungslicht'); // Eltern-Schlafzimmer

/* HmIP-SCI */
// HM_Normalize('HmIP-SCI', '001E1A498F6A8A', 'Briefkasten-Klappe'); // Vorplatz
// HM_Normalize('HmIP-SCI', '001E1BE98BAD44', 'Törchen Vorplatz'); // Garten
// HM_SetPresentation('001E1BE98BAD44:1', 'STATE', 'Value Presentation', 'HM.Door');
// HM_Normalize('HmIP-SCI', '001E1BE98BAFBA', 'Törchen Straße'); // Garten
// HM_SetPresentation('001E1BE98BAFBA:1', 'STATE', 'Value Presentation', 'HM.Door');
// HM_Normalize('HmIP-SCI', '001E1BE98BB097', 'Törchen Grillplatz'); // Garten
// HM_SetPresentation('001E1BE98BB097:1', 'STATE', 'Value Presentation', 'HM.Door');
// HM_Normalize('HmIP-SCI', '001E1BE994182A', 'Paketbox'); // Vorplatz
// HM_Normalize('HmIP-SCI', '001E1BE9941A4D', 'Briefkasten-Tür'); // Vorplatz

/* HmIP-SLO */
// HM_Normalize('HmIP-SLO', '000D5D89B1508C', 'Lichtsensor'); // Giebel
// HM_Normalize('HmIP-SLO', '000D58A9915BBE', 'Lichtsensor'); // Terrasse

/* HmIP-SMI55-2 */
// HM_Normalize('HmIP-SMI55-2', '00319D89B16F27', 'Bewegungsmelder'); // Gäste-WC

/* HmIP-SMO */
// HM_Normalize('HmIP-SMO', '00095BE98B5C40', 'Bewegungsmelder'); // Vorplatz

/* HmIP-SPI */
// HM_Normalize('HmIP-SPI', '000C1BE98E07C9', 'Präsenzmelder'); // Vorratskeller
// HM_Normalize('HmIP-SPI', '000C1D898D6A9E', 'Präsenzmelder'); // Kellerraum groß
// HM_Normalize('HmIP-SPI', '000C20C99519C8', 'Präsenzmelder'); // Hausanschlussraum

/* HmIP-SRH */
// HM_Normalize('HmIP-SRH', '0007DBE98D976F', 'Fenster'); // Gäste-WC
// HM_Normalize('HmIP-SRH', '0007DBE98D9B7A', 'Fenster'); // Kellerraum klein
// HM_Normalize('HmIP-SRH', '0007DBE98DA28C', 'Fenster'); // Eltern-Schlafzimmer
// HM_Normalize('HmIP-SRH', '0007DBE991C367', 'Fenster rechts'); // Arbeitszimmer
// HM_Normalize('HmIP-SRH', '0007DBE991C36A', 'Fenster links'); // Arbeitszimmer
// HM_Normalize('HmIP-SRH', '0007DBE991C373', 'Fenster'); // Garderobe
// HM_Normalize('HmIP-SRH', '0007DBE991C38B', 'Fenster rechts'); // Zockerbude
// HM_Normalize('HmIP-SRH', '0007DBE991C39F', 'Fenster links'); // Zockerbude
// HM_Normalize('HmIP-SRH', '0007DBE9A69560', 'Fenster links'); // Gäste-Schlafzimmer
// HM_Normalize('HmIP-SRH', '0007DBE9A69571', 'Fenster rechts'); // Gäste-Schlafzimmer
// HM_Normalize('HmIP-SRH', '0007DBE9A6957D', 'Balkontür'); // Gäste-Wohnzimmer
// HM_Normalize('HmIP-SRH', '0007DBE9A6957E', 'Fenster links'); // Waschküche
// HM_Normalize('HmIP-SRH', '0007DBE9A6957F', 'Fenster'); // Gäste-Wohnzimmer
// HM_Normalize('HmIP-SRH', '0007DBE9A695B1', 'Fenster links'); // Küche
// HM_Normalize('HmIP-SRH', '0007DBE9A696DC', 'Fenster'); // Kellerbad
// HM_Normalize('HmIP-SRH', '0007DBE9A696EC', 'Fenster rechts'); // Küche
// HM_Normalize('HmIP-SRH', '0007DBE9A6970B', 'Fenster Vorplatz'); // Küche
// HM_Normalize('HmIP-SRH', '0007DBE9A6970E', 'Fenster rechts'); // Waschküche
// HM_Normalize('HmIP-SRH', '0007E0C9AAC3F5', 'Balkontür'); // Gäste-Schlafzimmer

/* HmIP-STH */
// HM_Normalize('HmIP-STH', '000E58A99C8862', 'Raumklima'); // Vorratskeller
// HM_Normalize('HmIP-STH', '000E5D89A10C50', 'Raumklima'); // Garage

/* HmIP-STH */
// HM_Normalize('HmIP-STHD', '000E98A991C454', 'Raumklima'); // Hausanschlussraum
// HM_Normalize('HmIP-STHD', '000E98A9A9FDA8', 'Raumklima'); // Waschküche

/* HmIP-STHO */
// HM_Normalize('HmIP-STHO', '000ED709B28322', 'Raumklima'); // Gewächshaus groß
// HM_Normalize('HmIP-STHO', '000EDD89B3A74E', 'Raumklima'); // Gewächshaus klein

/* HmIP-SWD */
// HM_Normalize('HmIP-SWD', '001898A9926320', 'Wassersensor'); // Waschküche

/* HmIP-SWDM */
// HM_Normalize('HmIP-SWDM', '00155A49A4EE8D', 'Tür'); // Gewächshaus klein
// HM_Normalize('HmIP-SWDM', '00155A49A4F1C1', 'Tür'); // Schuppen
// HM_Normalize('HmIP-SWDM', '00155BE9908F12', 'Tür rechts'); // Wohnzimmer
// HM_Normalize('HmIP-SWDM', '00155BE99091D9', 'Tür links'); // Wohnzimmer
// HM_Normalize('HmIP-SWDM', '00155BE9A4396A', 'Tür'); // Gewächshaus groß

/* HmIP-SWDO */
// HM_Normalize('HmIP-SWDO', '0000DBE9973682', 'Haustür'); // Flur
// HM_Normalize('HmIP-SWDO', '0000DD898F3FE3', 'Fenster-Kontakt unten'); // Eltern-Badezimmer
// HM_SetPresentation('0000DD898F3FE3:1', 'STATE', 'Value Presentation', 'HM.Contact');
// HM_Normalize('HmIP-SWDO', '0000DD898F4093', 'Fenster-Kontakt unten'); // Gäste-Badezimmer
// HM_SetPresentation('0000DD898F4093:1', 'STATE', 'Value Presentation', 'HM.Contact');
// HM_Normalize('HmIP-SWDO', '0000DD898F40A5', 'Fenster-Kontakt oben'); // Eltern-Badezimmer
// HM_SetPresentation('0000DD898F40A5:1', 'STATE', 'Value Presentation', 'HM.Contact');
// HM_Normalize('HmIP-SWDO', '0000DD898F4166', 'Fenster-Kontakt oben'); // Gäste-Badezimmer
// HM_SetPresentation('0000DD898F4166:1', 'STATE', 'Value Presentation', 'HM.Contact');

/* HmIP-SWSD-2 */
// HM_Normalize('HmIP-SWSD-2', '002E6409927F51', 'Rauchmelder'); // Küche
// HM_Normalize('HmIP-SWSD-2', '002E6409928090', 'Rauchmelder'); // Dachflur
// HM_Normalize('HmIP-SWSD-2', '002E640992809E', 'Rauchmelder'); // Gäste-Wohnzimmer
// HM_Normalize('HmIP-SWSD-2', '002E6409928156', 'Rauchmelder'); // Waschküche
// HM_Normalize('HmIP-SWSD-2', '002E640992815A', 'Rauchmelder'); // Kellerraum-groß
// HM_Normalize('HmIP-SWSD-2', '002E640992818B', 'Rauchmelder'); // Wohnzimmer
// HM_Normalize('HmIP-SWSD-2', '002E640992819D', 'Rauchmelder'); // Gäste-Schlafzimmer
// HM_Normalize('HmIP-SWSD-2', '002E64099281A8', 'Rauchmelder'); // Hausanschlussraum

/* HmIP-WRC6 */
$names = [
    1 => 'Taster 6-fach oben (oben-links)',
    2 => 'Taster 6-fach oben (oben-rechts)',
    3 => 'Taster 6-fach oben (mitte-links)',
    4 => 'Taster 6-fach oben (mitte-rechts)',
    5 => 'Taster 6-fach oben (unten-links)',
    6 => 'Taster 6-fach oben (unten-rechts)'
];
// HM_Normalize('HmIP-WRC6', '000B5D89BBB8F6', 'Taster 6-fach oben', $names); // Wohnzimmer
$names = [
    1 => 'Taster 6-fach unten (oben-links)',
    2 => 'Taster 6-fach unten (oben-rechts)',
    3 => 'Taster 6-fach unten (mitte-links)',
    4 => 'Taster 6-fach unten (mitte-rechts)',
    5 => 'Taster 6-fach unten (unten-links)',
    6 => 'Taster 6-fach unten (unten-rechts)'
];
// HM_Normalize('HmIP-WRC6', '000B60C9A34AD7', 'Taster 6-fach unten', $names); // Wohnzimmer

/* HmIP-WRCD */
// HM_Normalize('HmIP-WRCD', '002A5F29999206', 'Garagenöffner', [ 1 => 'Garagenöffner (Taster unten)', 2 => 'Garagenöffner (Taster oben)' ]); // Küche

/* HmIP-WTH-2 */
// HM_Normalize('HmIP-WTH-2', '000A9D89A404C0', 'Thermostat'); // Kellerraum groß
// HM_Normalize('HmIP-WTH-2', '000A9D89B665F6', 'Thermostat'); // Eltern-Badezimmer
// HM_Normalize('HmIP-WTH-2', '000A9F298A3032', 'Thermostat'); // Kellerraum klein

/* RPI-RF-MOD */
// HM_Normalize('RPI-RF-MOD', '001F58A9930185', 'Homematic Funkmodul'); // Wohnzimmer

