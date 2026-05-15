<?php

declare(strict_types=1);

namespace Database\Seeders\Support;

final class FaultCodeRow
{
    /**
     * @param  list<string>  $fixSteps
     * @return array{
     *     brand: string,
     *     code: string,
     *     code_type: string,
     *     engine_model: string,
     *     title_uz: string,
     *     fix_steps_uz: list<string>,
     *     location_uz: string
     * }
     */
    public static function make(
        string $brand,
        string $code,
        string $codeType,
        string $engineModel,
        string $titleUz,
        string $locationUz,
        array $fixSteps,
    ): array {
        return [
            'brand' => $brand,
            'code' => $code,
            'code_type' => $codeType,
            'engine_model' => $engineModel,
            'title_uz' => $titleUz,
            'fix_steps_uz' => $fixSteps,
            'location_uz' => $locationUz,
        ];
    }

    /** @return list<string> */
    public static function standardForsunkaSteps(): array
    {
        return [
            '1. Forsunka raz\'yomini ajrating, kontaktlarni tozalang.',
            '2. Provodkada uzilish yoki massa sinishini multimetr bilan tekshiring.',
            '3. Qaytargich trubkasini suring — yoqilg\'i sizib chiqmasligi kerak.',
            '4. Forsunkani sinov stendida tekshiring; almashtiring va ECU da kodlang.',
        ];
    }

    /** @return list<string> */
    public static function standardDatchikSteps(): array
    {
        return [
            '1. Datchik raz\'yomini tozalang (sprey, quruq mato).',
            '2. Provodkani butun uzunlikda ko\'zdan kechiring.',
            '3. Datchik masofasi va o\'rnatilishini tekshiring.',
            '4. Kerak bo\'lsa datchikni almashtiring, xatoni o\'chiring.',
        ];
    }

    /** @return list<string> */
    public static function standardRampaSteps(): array
    {
        return [
            '1. Yoqilg\'i filtri va suv ajratgichni almashtiring.',
            '2. Past bosim nasosini eshitib tekshiring.',
            '3. Rampa trubkalarini qisqich bilan torting — sizib chiqish yo\'qmi.',
            '4. Skaner bilan rampa bosimini o\'qing.',
        ];
    }
}
