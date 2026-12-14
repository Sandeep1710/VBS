<?php

/**
 * Amaron technical specifications, per manufacturer code.
 *
 * Source : amaron.com product pages (one page per code), read 2026-12-14.
 *          e.g. https://www.amaron.com/product/x/144/view
 *
 * These are Amaron's own published figures, not estimates. The price list the
 * catalog is built from carries no specifications at all, so anything absent
 * here is simply absent upstream — Amaron does not publish a page for every
 * code. Leave those blank rather than inferring them.
 *
 * warranty_free + warranty_prorata = warranty_total. Amaron's own footnote:
 * "Total warranty includes pro-rata warranty." Only the free period is a true
 * free-replacement promise, so both halves are stored and shown separately.
 *
 * @return array<string, array{capacity_ah: int|null, warranty_total: int|null,
 *                             warranty_free: int|null, warranty_prorata: int|null,
 *                             cca: int|null, dimensions: string|null}>
 */
return [
    'AAM-PR-00050B20L' => ['capacity_ah' => 40, 'warranty_total' => null, 'warranty_free' => null, 'warranty_prorata' => null, 'cca' => 380, 'dimensions' => '197 x 129 x 227 mm'],
    'AAM-PR-00050B20R' => ['capacity_ah' => 40, 'warranty_total' => null, 'warranty_free' => null, 'warranty_prorata' => null, 'cca' => 380, 'dimensions' => '197 x 129 x 227 mm'],
    'AAM-PR-0055B24LS' => ['capacity_ah' => 45, 'warranty_total' => 72, 'warranty_free' => 36, 'warranty_prorata' => 36, 'cca' => 418, 'dimensions' => '238 x 129 x 227 mm'],
    'AAM-PR-574102069' => ['capacity_ah' => 74, 'warranty_total' => 72, 'warranty_free' => 36, 'warranty_prorata' => 36, 'cca' => 690, 'dimensions' => '278 x 175 x 190 mm'],
    'AAM-PR-600109087' => ['capacity_ah' => 100, 'warranty_total' => 72, 'warranty_free' => 36, 'warranty_prorata' => 36, 'cca' => 874, 'dimensions' => '353 x 175 x 190 mm'],
    'AAM-PR-0BH80D31L' => ['capacity_ah' => 80, 'warranty_total' => 72, 'warranty_free' => 36, 'warranty_prorata' => 36, 'cca' => 710, 'dimensions' => '306 x 173 x 225 mm'],
    'AAM-FL-00040B20L' => ['capacity_ah' => 35, 'warranty_total' => 72, 'warranty_free' => 36, 'warranty_prorata' => 36, 'cca' => null, 'dimensions' => '197 x 127 x 227 mm'],
    'AAM-FL-00042B20L' => ['capacity_ah' => 35, 'warranty_total' => 72, 'warranty_free' => 36, 'warranty_prorata' => 36, 'cca' => 342, 'dimensions' => '197 x 129 x 227 mm'],
    'AAM-FL-00042B20R' => ['capacity_ah' => 35, 'warranty_total' => 72, 'warranty_free' => 36, 'warranty_prorata' => 36, 'cca' => 342, 'dimensions' => '197 x 129 x 227 mm'],
    'AAM-FL-0BH40B20L' => ['capacity_ah' => 40, 'warranty_total' => 72, 'warranty_free' => 36, 'warranty_prorata' => 36, 'cca' => 342, 'dimensions' => '197 x 139 x 227 mm'],
    'AAM-FL-0BH45D20L' => ['capacity_ah' => 45, 'warranty_total' => 60, 'warranty_free' => 30, 'warranty_prorata' => 30, 'cca' => 450, 'dimensions' => '202 x 173 x 225 mm'],
    'AAM-FL-0BH90D23L' => ['capacity_ah' => 70, 'warranty_total' => 60, 'warranty_free' => 30, 'warranty_prorata' => 30, 'cca' => 580, 'dimensions' => '232 x 173 x 225 mm'],
    'AAM-FL-545106036' => ['capacity_ah' => 45, 'warranty_total' => 60, 'warranty_free' => 30, 'warranty_prorata' => 30, 'cca' => 360, 'dimensions' => '207 x 175 x 175 mm'],
    'AAM-FL-555112054' => ['capacity_ah' => 55, 'warranty_total' => 60, 'warranty_free' => 30, 'warranty_prorata' => 30, 'cca' => 540, 'dimensions' => '242 x 175 x 190 mm'],
    'AAM-FL-566112060' => ['capacity_ah' => 66, 'warranty_total' => 60, 'warranty_free' => 30, 'warranty_prorata' => 30, 'cca' => 600, 'dimensions' => '242 x 175 x 190 mm'],
    'AAM-FL-00080D23L' => ['capacity_ah' => 55, 'warranty_total' => 60, 'warranty_free' => 30, 'warranty_prorata' => 30, 'cca' => 500, 'dimensions' => '232 x 173 x 225 mm'],
    'AAM-FL-550113042' => ['capacity_ah' => 50, 'warranty_total' => 60, 'warranty_free' => 30, 'warranty_prorata' => 30, 'cca' => null, 'dimensions' => '207  x  175  x  190 mm'],
    'AAM-FL-550114042' => ['capacity_ah' => 50, 'warranty_total' => 60, 'warranty_free' => 30, 'warranty_prorata' => 30, 'cca' => 433, 'dimensions' => '207 x 175 x 190 mm'],
    'AAM-FL-555111054' => ['capacity_ah' => 55, 'warranty_total' => 60, 'warranty_free' => 30, 'warranty_prorata' => 30, 'cca' => 540, 'dimensions' => '242 x 175 x 190 mm'],
    'AAM-FL-565106590' => ['capacity_ah' => 65, 'warranty_total' => 60, 'warranty_free' => 30, 'warranty_prorata' => 30, 'cca' => null, 'dimensions' => '278  x  175  x  175 mm'],
    'AAM-FL-580112073' => ['capacity_ah' => 80, 'warranty_total' => 60, 'warranty_free' => 30, 'warranty_prorata' => 30, 'cca' => 760, 'dimensions' => '315 x 175 x 190 mm'],
    'AAM-GO-00034B20R' => ['capacity_ah' => 32, 'warranty_total' => 60, 'warranty_free' => 30, 'warranty_prorata' => 30, 'cca' => 304, 'dimensions' => '197 x 129 x 227 mm'],
    'AAM-GO-00038B20L' => ['capacity_ah' => 35, 'warranty_total' => 60, 'warranty_free' => 30, 'warranty_prorata' => 30, 'cca' => 342, 'dimensions' => '197 x 129 x 227 mm'],
    'AAM-GO-00038B20R' => ['capacity_ah' => 35, 'warranty_total' => 60, 'warranty_free' => 30, 'warranty_prorata' => 30, 'cca' => 342, 'dimensions' => '197 x 129 x 227 mm'],
    'AAM-GO-0BH38B20R' => ['capacity_ah' => 35, 'warranty_total' => 60, 'warranty_free' => 30, 'warranty_prorata' => 30, 'cca' => 342, 'dimensions' => '197 x 139 x 227 mm'],
    'AAM-GO-00050B24L' => ['capacity_ah' => 50, 'warranty_total' => 48, 'warranty_free' => 24, 'warranty_prorata' => 24, 'cca' => null, 'dimensions' => '238  x  129  x  227 mm'],
    'AAM-GO-00095D26L' => ['capacity_ah' => 70, 'warranty_total' => 48, 'warranty_free' => 24, 'warranty_prorata' => 24, 'cca' => 560, 'dimensions' => '260 x 173 x 225 mm'],
    'AAM-GO-00095D26R' => ['capacity_ah' => 70, 'warranty_total' => 48, 'warranty_free' => 24, 'warranty_prorata' => 24, 'cca' => 560, 'dimensions' => '260 x 173 x 225 mm'],
    'AAM-GO-565106590' => ['capacity_ah' => 65, 'warranty_total' => 48, 'warranty_free' => 24, 'warranty_prorata' => 24, 'cca' => 590, 'dimensions' => '278 x 175 x 175 mm'],
    'AAM-GO-00085D23R' => ['capacity_ah' => 65, 'warranty_total' => 48, 'warranty_free' => 24, 'warranty_prorata' => 24, 'cca' => 600, 'dimensions' => '232 x 173 x 225 mm'],
    'AAM-GO-00105D26R' => ['capacity_ah' => 72, 'warranty_total' => 48, 'warranty_free' => 24, 'warranty_prorata' => 24, 'cca' => 650, 'dimensions' => '260 x 173 x 225 mm'],
    'AAM-GO-00105D26L' => ['capacity_ah' => 72, 'warranty_total' => 48, 'warranty_free' => 24, 'warranty_prorata' => 24, 'cca' => 650, 'dimensions' => '260 x 173 x 225 mm'],
    'AAM-GO-00105D31R' => ['capacity_ah' => 80, 'warranty_total' => 48, 'warranty_free' => 24, 'warranty_prorata' => 24, 'cca' => 784, 'dimensions' => '306 x 173 x 225 mm'],
    'AAM-GO-00105D31L' => ['capacity_ah' => 80, 'warranty_total' => 48, 'warranty_free' => 24, 'warranty_prorata' => 24, 'cca' => 784, 'dimensions' => '306 x 173 x 225 mm'],
    'AAM-GO-00135D31R' => ['capacity_ah' => 90, 'warranty_total' => 48, 'warranty_free' => 24, 'warranty_prorata' => 24, 'cca' => 800, 'dimensions' => '306 x 173 x 225 mm'],
    'AAM-DR-EFB60B20L' => ['capacity_ah' => 40, 'warranty_total' => 48, 'warranty_free' => 24, 'warranty_prorata' => 24, 'cca' => 400, 'dimensions' => '197 x 127 x 227 mm'],
    'AAM-DR-EFB80B24L' => ['capacity_ah' => 45, 'warranty_total' => 48, 'warranty_free' => 24, 'warranty_prorata' => 24, 'cca' => 480, 'dimensions' => '238 x 129 x 227 mm'],
    'AAM-DR-EFBDIN70L' => ['capacity_ah' => 70, 'warranty_total' => 48, 'warranty_free' => 24, 'warranty_prorata' => 24, 'cca' => 760, 'dimensions' => '278 x 175 x 190 mm'],
    'AAM-DR-EF100D23R' => ['capacity_ah' => 70, 'warranty_total' => 48, 'warranty_free' => 24, 'warranty_prorata' => 24, 'cca' => 660, 'dimensions' => '232 x 173 x 225 mm'],
    'AAM-BL-BL0300RMF' => ['capacity_ah' => null, 'warranty_total' => 24, 'warranty_free' => 24, 'warranty_prorata' => 0, 'cca' => null, 'dimensions' => '187 x 127 x 227 mm'],
    'AAM-BL-0BL400LMF' => ['capacity_ah' => null, 'warranty_total' => 24, 'warranty_free' => 24, 'warranty_prorata' => 0, 'cca' => null, 'dimensions' => '187 x 127 x 227 mm'],
    'AAM-BL-0BL400RMF' => ['capacity_ah' => null, 'warranty_total' => 24, 'warranty_free' => 24, 'warranty_prorata' => 0, 'cca' => null, 'dimensions' => '187 x 127 x 227 mm'],
    'AAM-BL-BL00500RS' => ['capacity_ah' => 45, 'warranty_total' => 24, 'warranty_free' => 24, 'warranty_prorata' => 0, 'cca' => 450, 'dimensions' => '238 x 127 x 227 mm'],
    'AAM-BL-BL00500LS' => ['capacity_ah' => 45, 'warranty_total' => 24, 'warranty_free' => 24, 'warranty_prorata' => 0, 'cca' => 450, 'dimensions' => '238 x 127 x 227 mm'],
    'AAM-BL-0BL700LMF' => ['capacity_ah' => null, 'warranty_total' => 24, 'warranty_free' => 24, 'warranty_prorata' => 0, 'cca' => null, 'dimensions' => '260 x 173 x 225 mm'],
    'AAM-BL-0BL700RMF' => ['capacity_ah' => null, 'warranty_total' => 24, 'warranty_free' => 24, 'warranty_prorata' => 0, 'cca' => null, 'dimensions' => '260 x 173 x 225 mm'],
    'AAM-BL-0BL800LMF' => ['capacity_ah' => null, 'warranty_total' => 24, 'warranty_free' => 24, 'warranty_prorata' => 0, 'cca' => null, 'dimensions' => '306 x 173 x 225 mm'],
    'AAM-BL-0BL800RMF' => ['capacity_ah' => null, 'warranty_total' => 24, 'warranty_free' => 24, 'warranty_prorata' => 0, 'cca' => null, 'dimensions' => '306 x 173 x 225 mm'],
    'AAM-BL-BL880D31R' => ['capacity_ah' => 88, 'warranty_total' => 24, 'warranty_free' => 24, 'warranty_prorata' => 0, 'cca' => 650, 'dimensions' => '306 x 173 x 225 mm'],
    'AAM-BL-BL880D31L' => ['capacity_ah' => 88, 'warranty_total' => 24, 'warranty_free' => 24, 'warranty_prorata' => 0, 'cca' => 650, 'dimensions' => '306 x 173 x 225 mm'],
    'AAM-BL-0BL900LMF' => ['capacity_ah' => null, 'warranty_total' => 24, 'warranty_free' => 24, 'warranty_prorata' => 0, 'cca' => null, 'dimensions' => '364 x 176 x 234 mm'],
    'AAM-BL-0BL900RMF' => ['capacity_ah' => null, 'warranty_total' => 24, 'warranty_free' => 24, 'warranty_prorata' => 0, 'cca' => null, 'dimensions' => '364 x 176 x 234 mm'],
    'AAM-BL-BL1000LMF' => ['capacity_ah' => null, 'warranty_total' => 24, 'warranty_free' => 24, 'warranty_prorata' => 0, 'cca' => null, 'dimensions' => '364 x 176 x 234 mm'],
    'AAM-BL-BL1000RMF' => ['capacity_ah' => null, 'warranty_total' => 24, 'warranty_free' => 24, 'warranty_prorata' => 0, 'cca' => null, 'dimensions' => '364 x 176 x 234 mm'],
    'AAM-BL-BL1300RMF' => ['capacity_ah' => null, 'warranty_total' => 24, 'warranty_free' => 24, 'warranty_prorata' => 0, 'cca' => null, 'dimensions' => '505 x 182 x 243 mm'],
    'AAM-BL-BL1500RMF' => ['capacity_ah' => 150, 'warranty_total' => 24, 'warranty_free' => 24, 'warranty_prorata' => 0, 'cca' => null, 'dimensions' => '540 x 222 x 240 mm'],
    'AAM-BL-0BL600LMF' => ['capacity_ah' => null, 'warranty_total' => 24, 'warranty_free' => 24, 'warranty_prorata' => 0, 'cca' => null, 'dimensions' => '260 x 173 x 225 mm'],
    'AAM-BL-0BL600RMF' => ['capacity_ah' => null, 'warranty_total' => 24, 'warranty_free' => 24, 'warranty_prorata' => 0, 'cca' => null, 'dimensions' => '260 x 173 x 225 mm'],
    'AAM-HW-HC620D31R' => ['capacity_ah' => 80, 'warranty_total' => 42, 'warranty_free' => 24, 'warranty_prorata' => 18, 'cca' => 550, 'dimensions' => '306 x 173 x 225 mm'],
    'AAM-HW-NT650H29R' => ['capacity_ah' => 90, 'warranty_total' => 42, 'warranty_free' => 24, 'warranty_prorata' => 18, 'cca' => 600, 'dimensions' => '364 x 176 x 234 mm'],
    'AAM-HW-NT800D04R' => ['capacity_ah' => 130, 'warranty_total' => null, 'warranty_free' => null, 'warranty_prorata' => null, 'cca' => 750, 'dimensions' => '540 x 222 x 240 mm'],
    'AAM-HW-NTX00D04R' => ['capacity_ah' => 150, 'warranty_total' => 42, 'warranty_free' => 24, 'warranty_prorata' => 18, 'cca' => 950, 'dimensions' => '540 x 222 x 240 mm'],
    'AAM-HW-HC180D04R' => ['capacity_ah' => 180, 'warranty_total' => 42, 'warranty_free' => 24, 'warranty_prorata' => 18, 'cca' => 1100, 'dimensions' => '540 x 222 x 240 mm'],
    'AAM-HW-HCX20H52R' => ['capacity_ah' => 200, 'warranty_total' => 42, 'warranty_free' => 24, 'warranty_prorata' => 18, 'cca' => 1150, 'dimensions' => '521 x 278 x 250 mm'],
    'AAM-HW-NT800E41R' => ['capacity_ah' => 120, 'warranty_total' => 42, 'warranty_free' => 24, 'warranty_prorata' => 18, 'cca' => null, 'dimensions' => '410 x 176 x 234 mm'],
    'AAM-HW-NT700E41R' => ['capacity_ah' => 100, 'warranty_total' => 42, 'warranty_free' => 24, 'warranty_prorata' => 18, 'cca' => 600, 'dimensions' => '410 x 176 x 234 mm'],
    'AAM-HW-NT800F51R' => ['capacity_ah' => 130, 'warranty_total' => 42, 'warranty_free' => 24, 'warranty_prorata' => 18, 'cca' => 750, 'dimensions' => '505 x 182 x 243 mm'],
    'AAM-HR-TR500D31L' => ['capacity_ah' => 75, 'warranty_total' => 42, 'warranty_free' => 24, 'warranty_prorata' => 18, 'cca' => 450, 'dimensions' => '306 x 173 x 225 mm'],
    'AAM-HR-TR500D31R' => ['capacity_ah' => 75, 'warranty_total' => 42, 'warranty_free' => 24, 'warranty_prorata' => 18, 'cca' => 450, 'dimensions' => '306 x 173 x 225 mm'],
    'AAM-HR-NT600H29L' => ['capacity_ah' => 90, 'warranty_total' => 42, 'warranty_free' => 24, 'warranty_prorata' => 18, 'cca' => 550, 'dimensions' => '364 x 176 x 234 mm'],
    'AAM-HR-NT600H29R' => ['capacity_ah' => 90, 'warranty_total' => 42, 'warranty_free' => 24, 'warranty_prorata' => 18, 'cca' => 550, 'dimensions' => '364 x 176 x 234 mm'],
    'AAM-HR-NT600E41R' => ['capacity_ah' => 90, 'warranty_total' => 42, 'warranty_free' => 24, 'warranty_prorata' => 18, 'cca' => 550, 'dimensions' => '410 x 176 x 234 mm'],
    'AAM-HR-NT600E41L' => ['capacity_ah' => 90, 'warranty_total' => 42, 'warranty_free' => 24, 'warranty_prorata' => 18, 'cca' => 550, 'dimensions' => '410 x 176 x 234 mm'],
];
