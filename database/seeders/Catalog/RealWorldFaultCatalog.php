<?php

declare(strict_types=1);

namespace Database\Seeders\Catalog;

use Database\Seeders\Support\FaultCodeRow;

/**
 * Real-world fault codes for Chinese trucks (workshop reference data).
 * Sources: OBD-II diesel common rail, J1939 SPN/FMI, Weichai blink patterns.
 */
final class RealWorldFaultCatalog
{
    /** @return list<array<string, mixed>> */
    public static function all(): array
    {
        return array_merge(
            self::weichaiWp12Blink(),
            self::weichaiWp12PCode(),
            self::howoMc11(),
            self::sitrakJ1939(),
            self::sitrakMc11PCode(),
            self::shacmanX3000(),
            self::fawCa6dm(),
            self::fotonEngines(),
        );
    }

    /** @return list<array<string, mixed>> */
    private static function weichaiWp12Blink(): array
    {
        $rows = [];
        $blinkMap = [
            '1-1-1' => ['TPS (gaz pedal) signali noto\'g\'ri', 'TPS — pedal qutisi, havo filtri orqasida'],
            '1-2-1' => ['Yuqori bosim nasosi (rampa) xatosi', 'Rampa nasosi — motor chap, Common Rail'],
            '1-3-1' => ['Havo kirish harorati (IAT) xatosi', 'IAT — interkuler chiqish trubkasi'],
            '1-4-1' => ['Aylanish datchigi (CKP) signali yo\'q', 'CKP — flyukel qopqog\'i yonida'],
            '1-5-1' => ['ECU aloqa xatosi (CAN)', 'ECU — kabina osti, CAN o\'qi mashinasi'],
            '1-6-1' => ['Quvvat past (derate) rejimi', 'ECU — cheklangan quvvat, diagnostika kerak'],
            '2-0-1' => ['Forsunkalar umumiy xatosi', 'Common Rail rampa — barcha forsunkalar'],
            '3-1-1' => ['Sovutish suyuqligi harorati yuqori', 'Termostat — radiator chiqishi'],
            '3-2-1' => ['Moy bosimi past', 'Moy bosim datchigi — karter pastki qismi'],
            '3-3-1' => ['Havo filtri tiqilib qolgan', 'Havo filtri — quti oldi'],
            '3-4-1' => ['Yoqilg\'i filtri tiqilib qolgan', 'Yoqilg\'i filtri — nasos oldi'],
            '4-1-1' => ['Turbo bosimi past (wastegate)', 'Turbo — o\'ng tomonda, interkuler oldi'],
            '4-2-1' => ['Interkuler bosimi past', 'Interkuler — turbo va motor orasi'],
            '4-3-1' => ['EGR oqimi xatosi', 'EGR klapan — kollektor yonida'],
        ];

        foreach ($blinkMap as $code => [$title, $location]) {
            $rows[] = FaultCodeRow::make('Weichai', $code, 'Blink', 'WP12', $title, $location, FaultCodeRow::standardDatchikSteps());
        }

        for ($cyl = 1; $cyl <= 6; $cyl++) {
            $rows[] = FaultCodeRow::make(
                'Weichai',
                "2-{$cyl}-1",
                'Blink',
                'WP12',
                "{$cyl}-cilindr forsunka deviatsiyasi",
                "{$cyl}-cilindr forsunka — rampa, chapdan hisoblangan",
                FaultCodeRow::standardForsunkaSteps(),
            );
        }

        return $rows;
    }

    /** @return list<array<string, mixed>> */
    private static function weichaiWp12PCode(): array
    {
        return array_merge(
            self::commonRailPCodes('Weichai', 'WP12'),
            self::injectorRange('Weichai', 'WP12', 200, 6),
            self::injectorBalanceRange('Weichai', 'WP12', 261, 6),
        );
    }

    /** @return list<array<string, mixed>> */
    private static function howoMc11(): array
    {
        return array_merge(
            self::commonRailPCodes('Howo', 'MC11'),
            self::injectorRange('Howo', 'MC11', 200, 6),
            self::injectorBalanceRange('Howo', 'MC11', 261, 6),
            self::spnBatch('Howo', 'MC11', [
                '91-3' => ['Gaz pedal signali noto\'g\'ri', 'Pedal datchik — kabina, pedal qutisi'],
                '100-1' => ['Moy bosimi past', 'Moy bosim sensori — karter'],
                '100-4' => ['Moy bosimi juda past', 'Moy nasosi va filtri'],
                '110-0' => ['Sovutish suyuqligi yuqori', 'Radiator, termostat, ventilyator'],
                '110-3' => ['Sovutish suyuqligi signali', 'Harorat datchigi — termostat yonida'],
                '157-3' => ['Yoqilg\'i bosimi (rampa) noto\'g\'ri', 'Rampa sensori — MC11 chap'],
                '157-4' => ['Rampa bosimi diapazondan tashqari', 'Common Rail tizimi'],
                '168-2' => ['Akkumulyator kuchlanishi past', 'Akkumulyator, generator, massa'],
                '174-1' => ['Yoqilg\'i harorati yuqori', 'Yoqilg\'i sarf zanjiri'],
                '190-0' => ['Motor aylanishi juda yuqori', 'Aylanish cheklovi, turbo'],
            ]),
        );
    }

    /** @return list<array<string, mixed>> */
    private static function sitrakJ1939(): array
    {
        return self::spnBatch('Sitrak', 'MC11', [
            '91-3' => ['Gaz pedal (APP) signali', 'Pedal datchik — Sitrak C7H kabina'],
            '102-2' => ['Havo kirish bosimi past', 'MAP datchik — interkuler chiqishi'],
            '105-1' => ['Havo kirish harorati', 'IAT sensori — havo trubkasi'],
            '110-0' => ['Suyuqlik harorati yuqori', 'Radiator guruhi'],
            '120-9' => ['Moy darajasi past', 'Moy shtanga, datchik'],
            '132-3' => ['CAN aloqa xatosi', 'ECU zanjiri — kabina osti'],
            '157-3' => ['Yoqilg\'i bosim regulyatori', 'Rampa — MC11'],
            '629-1' => ['Bosh ECU ichki xatosi', 'ECU — qayta yuklash yoki almashtirish'],
            '639-2' => ['Forsunka haydash xatosi', 'Forsunkalar — rampa'],
            '639-9' => ['CAN: forsunka ma\'lumot uzildi', 'Forsunka provodkasi, raz\'yomlar'],
            '524-6' => ['Pnevmo tormoz bosimi', 'Pnevmo kontur — quruq havo'],
        ]);
    }

    /** @return list<array<string, mixed>> */
    private static function sitrakMc11PCode(): array
    {
        return array_merge(
            self::commonRailPCodes('Sitrak', 'MC11'),
            self::injectorRange('Sitrak', 'MC11', 200, 6),
            self::injectorBalanceRange('Sitrak', 'MC11', 261, 6),
            self::sitrakMc11Extra(),
        );
    }

    /** @return list<array<string, mixed>> */
    private static function sitrakMc11Extra(): array
    {
        $extra = [
            ['P2146', 'Forsunka quvvat zanjir 1 xatosi', 'ECU — forsunka quvvat provodkasi'],
            ['P2147', 'Forsunka quvvat zanjir 2 xatosi', 'ECU — forsunka quvvat provodkasi'],
            ['P2269', 'Yoqilg\'ida suv aniqlandi', 'Suv ajratgich — filtri yonida'],
            ['P2452', 'DPF bosim sensori', 'DPF — chiqish kollektori'],
            ['P2563', 'Turbo pozitsiya sensori', 'VGT aktuator — turbo'],
        ];

        $rows = [];
        foreach ($extra as [$code, $title, $loc]) {
            $rows[] = FaultCodeRow::make('Sitrak', $code, 'P-Code', 'MC11', $title, $loc, FaultCodeRow::standardDatchikSteps());
        }

        return $rows;
    }

    /** @return list<array<string, mixed>> */
    private static function shacmanX3000(): array
    {
        return array_merge(
            self::commonRailPCodes('Shacman', 'WP12'),
            self::injectorRange('Shacman', 'WP12', 200, 6),
            self::injectorBalanceRange('Shacman', 'WP12', 261, 6),
        );
    }

    /** @return list<array<string, mixed>> */
    private static function fawCa6dm(): array
    {
        return array_merge(
            self::commonRailPCodes('FAW', 'CA6DM'),
            self::injectorRange('FAW', 'CA6DM', 200, 6),
            self::injectorBalanceRange('FAW', 'CA6DM', 261, 6),
            [
                FaultCodeRow::make('FAW', 'P2269', 'P-Code', 'CA6DM', 'Yoqilg\'ida suv', 'Suv ajratgich — J6/J7 yoqilg\'i liniyasi', [
                    '1. Suv ajratgichni to\'liq quyting.',
                    '2. Yoqilg\'i filtri va bakni tekshiring.',
                    '3. Forsunkalarni shikastlanishdan saqlang.',
                ]),
            ],
        );
    }

    /** @return list<array<string, mixed>> */
    private static function fotonEngines(): array
    {
        return array_merge(
            self::commonRailPCodes('Foton', 'ISF2.8'),
            self::commonRailPCodes('Foton', 'ISG12'),
            self::injectorRange('Foton', 'ISF2.8', 200, 4),
            self::injectorRange('Foton', 'ISG12', 200, 6),
            self::spnBatch('Foton', 'ISG12', [
                '100-1' => ['Moy bosimi past (Cummins ISG)', 'Moy datchik — ISG karter'],
                '110-0' => ['Harorat yuqori', 'Radiator — Auman oldi'],
                '639-9' => ['CAN forsunka aloqa', 'ECM — kabina orqasi'],
            ]),
        );
    }

    /** @return list<array<string, mixed>> */
    private static function commonRailPCodes(string $brand, string $engine): array
    {
        $defs = [
            'P0087' => ['Rampa bosimi juda past', 'Common Rail — rampa, nasos', FaultCodeRow::standardRampaSteps()],
            'P0088' => ['Rampa bosimi juda yuqori', 'Qaytargich klapani — rampa', [
                '1. Qaytargich tiqilib qolmaganini tekshiring.',
                '2. Rampa bosim sensori raz\'yomini tozalang.',
                '3. Rampa bosimini skanerda solishtiring.',
            ]],
            'P0089' => ['Yoqilg\'i bosim regulyatori', 'Regulyator — rampa yonida', FaultCodeRow::standardDatchikSteps()],
            'P0093' => ['Yoqilg\'i oqimida katta sizib chiqish', 'Yuqori bosim trubkalari', [
                '1. Trubka qisqichlarini torting.',
                '2. Rampa va forsunka raz\'yomlarida yog\' izi.',
                '3. Sizgan trubkani almashtiring.',
            ]],
            'P0101' => ['Havo oqimi (MAF) diapazon xatosi', 'MAF — filtr chiqishi', [
                '1. Havo filtri almashtiring.',
                '2. MAF plastinani tozalang.',
                '3. MAF datchikni almashtiring.',
            ]],
            'P0102' => ['MAF signal past', 'MAF datchik', FaultCodeRow::standardDatchikSteps()],
            'P0103' => ['MAF signal yuqori', 'MAF datchik', FaultCodeRow::standardDatchikSteps()],
            'P0112' => ['IAT signal past', 'IAT — havo trubkasi', FaultCodeRow::standardDatchikSteps()],
            'P0113' => ['IAT signal yuqori', 'IAT — havo trubkasi', FaultCodeRow::standardDatchikSteps()],
            'P0117' => ['Sovutish suyuqligi harorati past signal', 'ECT — termostat yonida', FaultCodeRow::standardDatchikSteps()],
            'P0118' => ['Sovutish suyuqligi harorati yuqori signal', 'ECT — termostat yonida', FaultCodeRow::standardDatchikSteps()],
            'P0120' => ['TPS signali noto\'g\'ri', 'TPS — pedal', FaultCodeRow::standardDatchikSteps()],
            'P0122' => ['TPS signal past', 'TPS — pedal', FaultCodeRow::standardDatchikSteps()],
            'P0123' => ['TPS signal yuqori', 'TPS — pedal', FaultCodeRow::standardDatchikSteps()],
            'P0171' => ['Tizim juda boy (havo ko\'p)', 'Havo oqimi — sizib chiqish', [
                '1. Interkuler yoriqlarini toping.',
                '2. MAF va havo filtri.',
                '3. Turbo sizib chiqish.',
            ]],
            'P0172' => ['Tizim juda boy (yoqilg\'i ko\'p)', 'Yoqilg\'i tizimi', [
                '1. Forsunka sizib chiqish.',
                '2. Rampa bosim sensori.',
            ]],
            'P0191' => ['Rampa bosim sensori deviatsiyasi', 'Rampa sensori', FaultCodeRow::standardDatchikSteps()],
            'P0192' => ['Rampa bosim sensori past', 'Rampa sensori', FaultCodeRow::standardDatchikSteps()],
            'P0193' => ['Rampa bosim sensori yuqori', 'Rampa sensori', FaultCodeRow::standardDatchikSteps()],
            'P0234' => ['Turbo overboost', 'Turbo / wastegate', [
                '1. Wastegate pnevmo liniyasi.',
                '2. Boost sensor raz\'yomi.',
                '3. Turbo aktuator.',
            ]],
            'P0235' => ['Turbo boost sensori aylanmasi', 'Boost MAP — interkuler', FaultCodeRow::standardDatchikSteps()],
            'P0236' => ['Turbo boost sensori diapazon', 'Boost MAP', FaultCodeRow::standardDatchikSteps()],
            'P0299' => ['Turbo underboost', 'Turbo, interkuler', [
                '1. Interkuler yoriq.',
                '2. Turbo shaft o\'ynashi.',
                '3. Havo sizib chiqish (sabun usuli).',
            ]],
            'P0335' => ['CKP aylanish datchigi', 'CKP — flyukel', FaultCodeRow::standardDatchikSteps()],
            'P0336' => ['CKP diapazon xatosi', 'CKP — flyukel', FaultCodeRow::standardDatchikSteps()],
            'P0340' => ['Koleno-kam (CMP) sensori', 'CMP — gazoraspred', FaultCodeRow::standardDatchikSteps()],
            'P0380' => ['Isitgich shamollari aylanmasi', 'Isitgich — silindr bloki', [
                '1. Isitgich releysini tekshiring.',
                '2. Svechalar qarshiligi.',
                '3. Akkumulyator kuchlanishi sovuqda.',
            ]],
            'P0401' => ['EGR oqimi yetarli emas', 'EGR klapan', [
                '1. EGR klapanini cho\'miltirib tozalang.',
                '2. EGR pnevmo liniyasi.',
            ]],
            'P0402' => ['EGR oqimi ortiqcha', 'EGR klapan', [
                '1. EGR klapan qotib qolgan.',
                '2. EGR sovutgich trubkasi.',
            ]],
            'P0403' => ['EGR elektrik xatosi', 'EGR aktuator', FaultCodeRow::standardDatchikSteps()],
            'P0471' => ['Egzoz bosim sensori', 'DPF oldi sensori', FaultCodeRow::standardDatchikSteps()],
            'P0487' => ['EGR bo\'g\'im pozitsiyasi', 'EGR aktuator', FaultCodeRow::standardDatchikSteps()],
            'P0500' => ['Tezlik datchigi (VSS)', 'KPP yoki ABS dan signal', FaultCodeRow::standardDatchikSteps()],
            'P0562' => ['Tizim kuchlanishi past', 'Akkumulyator, massa', [
                '1. Akkumulyator 24V tekshiring.',
                '2. Generator zaryad.',
                '3. ECU massa nuqtasi.',
            ]],
            'P0563' => ['Tizim kuchlanishi yuqori', 'Generator regulyator', [
                '1. Kuchlanish 29V dan oshmasin.',
                '2. Generator releysi.',
            ]],
            'P0627' => ['Yoqilg\'i nasosi boshqaruvi', 'Nasos — bak yonida', FaultCodeRow::standardDatchikSteps()],
            'P0641' => ['Sensor referens kuchlanishi 1', 'ECU ichki / provodka', FaultCodeRow::standardDatchikSteps()],
            'P0698' => ['ECU kuchlanishi 3 past', 'ECU quvvat', FaultCodeRow::standardDatchikSteps()],
            'P0704' => ['Debriyaj pedali signali', 'KPP datchik — kabina', FaultCodeRow::standardDatchikSteps()],
            'P1101' => ['Havo oqimi noto\'g\'ri (ishlab chiqaruvchi)', 'Havo trubkasi, MAF', FaultCodeRow::standardDatchikSteps()],
            'P2299' => ['Turbo boshqaruvi — overboost himoya', 'Turbo', [
                '1. Wastegate.',
                '2. VNT aktuator.',
            ]],
        ];

        $rows = [];
        foreach ($defs as $code => [$title, $loc, $steps]) {
            $rows[] = FaultCodeRow::make($brand, $code, 'P-Code', $engine, $title, $loc, $steps);
        }

        return $rows;
    }

    /**
     * @param  array<string, array{0: string, 1: string}>  $map  code => [title, location]
     * @return list<array<string, mixed>>
     */
    private static function spnBatch(string $brand, string $engine, array $map): array
    {
        $rows = [];
        foreach ($map as $code => [$title, $location]) {
            $rows[] = FaultCodeRow::make($brand, $code, 'SPN', $engine, $title, $location, FaultCodeRow::standardDatchikSteps());
        }

        return $rows;
    }

    /** @return list<array<string, mixed>> */
    private static function injectorRange(string $brand, string $engine, int $base, int $count): array
    {
        $rows = [];
        for ($i = 1; $i <= $count; $i++) {
            $code = 'P'.str_pad((string) ($base + $i), 4, '0', STR_PAD_LEFT);
            $rows[] = FaultCodeRow::make(
                $brand,
                $code,
                'P-Code',
                $engine,
                "{$i}-cilindr forsunka aylanmasi",
                "{$i}-cilindr forsunka — Common Rail rampa",
                FaultCodeRow::standardForsunkaSteps(),
            );
        }

        return $rows;
    }

    /** @return list<array<string, mixed>> */
    private static function injectorBalanceRange(string $brand, string $engine, int $base, int $count): array
    {
        $rows = [];
        for ($i = 1; $i <= $count; $i++) {
            $code = 'P'.str_pad((string) ($base + $i - 1), 4, '0', STR_PAD_LEFT);
            $rows[] = FaultCodeRow::make(
                $brand,
                $code,
                'P-Code',
                $engine,
                "{$i}-cilindr forsunka balansi past",
                "{$i}-cilindr forsunka",
                [
                    '1. Rampa bosimini skaner bilan tekshiring.',
                    '2. Forsunka oqimini stendda o\'lchang.',
                    '3. Forsunkani almashtiring va kodlang.',
                ],
            );
        }

        return $rows;
    }
}
