<?php

// DICTIONARY: each word tells us what the number after it is.
// Small letters, no accents (movil, not móvil). Add words any time.
return [

    'PASSPORT' => [
        'passport', 'passports',                                        // English
        'pasaporte', 'pasaportes', 'pasap',                             // Spanish
        'passeport', 'passeports',                                      // French
        'pas', 'ppt',                                                   // short forms
    ],

    'DNI' => ['dni', 'nif', 'identidad', 'identity', 'identite'],

    'PHONE' => [
        'phone', 'telephone', 'mobile', 'cell', 'call', 'text', 'reach',        // English
        'telefono', 'movil', 'llama', 'llamar', 'llamame', 'contacto',          // Spanish
        'portable', 'appelle', 'appeler', 'appelez', 'joindre', 'joignable',    // French
        'tel', 'tfno', 'tlf', 'whatsapp', 'sms', 'contact',                     // all
    ],

    // file or booking numbers: NOT personal data
    'REFERENCE' => [
        'booking', 'reservation', 'order', 'invoice', 'ticket', 'file', 'confirmation',     // English
        'reserva', 'pedido', 'factura', 'billete', 'expediente', 'localizador', 'bono',     // Spanish
        'dossier', 'commande', 'facture', 'billet', 'devis', 'resa',                        // French
        'ref', 'reference', 'referencia', 'voucher',                                        // all
    ],

    // a birth date comes after these words
    'BIRTH' => [
        // English
        'born', 'birth', 'birthdate', 'birthday', 'bday', 'dob', 'newborn', 'baby', 'infant',
        // Spanish
        'nacido', 'nacida', 'nacidos', 'nacidas', 'nacio', 'naci', 'nac', 'nacimiento', 'cumpleanos', 'bebe',
        // French
        'ne', 'nee', 'nes', 'nees', 'naissance', 'naissances', 'anniversaire', 'ddn', 'nourrisson',
    ],

    // a trip or document date comes after these words: NOT a birth date
    'TRIP' => [
        // English
        'departure', 'departed', 'arrival', 'arrived', 'return', 'returned', 'flew', 'left', 'travelled',
        'stayed', 'issued', 'expired', 'expires', 'married', 'booked', 'paid',
        // Spanish
        'salida', 'salio', 'sale', 'llegada', 'llego', 'regreso', 'vuelta', 'volvio', 'viajo', 'volo',
        'expedido', 'emitido', 'caduca', 'caducado', 'casados', 'casaron', 'reservado', 'pagado',
        // French
        'depart', 'parti', 'partis', 'partie', 'arrivee', 'arrive', 'arrives', 'retour', 'rentre', 'rentres',
        'voyage', 'delivre', 'emis', 'expire', 'maries', 'reserve', 'paye',
    ],

];
