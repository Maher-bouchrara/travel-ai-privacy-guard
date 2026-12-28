<?php

// All the patterns used to find personal data.
//
//   'TYPE' => 'pattern'     TYPE is the name used in the placeholder: [EMAIL_1]
//
// The order matters: the app searches from top to bottom.

// the start of each month in English, Spanish and French: "août", "agosto", "Aug."
$months = '(jan|ene|feb|fév|fev|mar|apr|abr|avr|may|mai|jun|juin|jul|juil|aug|ago|aoû|aou|sep|oct|nov|dec|déc|dic)\p{L}*\.?';

return [

    // ana.ruiz@example.com   |   ana arroba example.com
    //  name             @ or arroba or (at)                     domain       .com
    'EMAIL' => '/[\p{L}\p{N}._%+-]+(@| @ | ?\(at\) ?| arroba | arobase )[\p{L}\p{N}.-]+\.\p{L}{2,}/iu',

    // ES91 2100 0418 4502 0005 1332   |   GB18 NWBK 6093 1748 2056 31
    //  country + 2 digits, then: all together  OR  groups separated by spaces
    'IBAN' => '/\b[A-Z]{2}\d{2}([A-Z0-9]{11,30}|( [A-Z]{4})?([ -][A-Z0-9]*\d[A-Z0-9]*){3,8})\b/iu',

    // X1234567L   |   X-1234567-L
    //  X, Y or Z + 7 digits + 1 letter
    'NIE' => '/\b[XYZ][ -]?\d[. ]?\d{3}[. ]?\d{3}[ -]?[A-Z]\b/iu',

    // 12345678Z   |   12.345.678-Z
    //  8 digits + 1 letter
    'DNI' => '/\b\d{2}[. ]?\d{3}[. ]?\d{3}( [A-Z]|-?[A-Za-z])?\b/',

    // PAA123456   |   18FV44071   |   passport 533380006   |   A 4071 8265
    //  6 to 10 letters or digits, with at least 5 digits
    //  (only digits? then the word "passport" must be before it: see Redactor.php)
    'PASSPORT' => '/\b(?=([A-Z]*\d){5})[A-Z0-9]{6,10}\b|\b(?-i:[A-Z]) \d{4} ?\d{4}\b/i',

    // 4111 1111 1111 1111   |   3782 822463 10005 (Amex)
    'CARD' => '/\b([2-6]\d{3}([ -]?\d{4}){3}|3\d{3}[ -]?\d{6}[ -]?\d{4,5})\b/u',

    // DATES: 5 shapes, one per line. [\/.-] = a slash, a dot or a dash
    'BIRTHDATE' => '/(?<![\d.\/-])('
        // 1. 04/07/2011   4-7-11   04.07.2011      (day 1-31, month 1-12, year)
        .'(0?[1-9]|[12]\d|3[01])[\/.-](0?[1-9]|1[0-2])[\/.-](\d{4}|\d{2})'
        // 2. 04 07 2011                            (spaces: the year needs 4 digits)
        .'|(0?[1-9]|[12]\d|3[01]) (0?[1-9]|1[0-2]) (19|20)\d{2}'
        // 3. 2011/07/04   2011-07-04               (year on the left)
        .'|(19|20)\d{2}[\/.-]\d{1,2}[\/.-]\d{1,2}'
        // 4. 1er août 1983   8 de mayo de 1957   12-Aug-2015
        .'|\d{1,2}(er|st|nd|rd|th|º)?[ \/.-]?(de |of )?'.$months.',?[ \/.-]?(de |del |of )?(\d{4}|\d{2})'
        // 5. August 14th, 2015
        .'|'.$months.' \d{1,2}(st|nd|rd|th)?,? \d{4}'
        .')(?![\/.-]?\d)/iu',

    // +33 6 39 98 12 34   |   06 39 98 12 34   |   612 345 678   |   25565854   |   (212) 555-0147
    'PHONE' => '/(\+|\b00)\d{1,2}( ?\(0\))?([ .-]?\d){7,10}\b|\b0[1-9]([ .-]?\d){8,9}\b|\b[6-9]\d{2}([ .-]?\d){6}\b|\b[1-9]( ?\d){7}\b(?! ?\d)|(?<![\w.-]|\d{3} )\(?[2-9]\d{2}\)?[ .-]?[2-9]\d{2}[ .-]?\d{4}\b/',

];
