<?php


namespace App\Support;

/**
 * Normalisasi variasi penulisan program studi.
 */
class ProgramStudi
{
    public const OPTIONS = [
        'teknik-industri' => 'Teknik Industri',
        'teknik-informatika' => 'Teknik Informatika',
        'dkv' => 'DKV',
        'bisnis-digital' => 'Bisnis Digital',
        'manajemen-ritel' => 'Manajemen Ritel',
    ];

    private const ALIASES = [
        'teknik-industri' => [
            'TEKNIKINDUSTRI',
            'TINDUSTRI',
            'TI',
        ],

        'teknik-informatika' => [
            'TEKNIKINFORMATIKA',
            'TINFORMATIKA',
            'TIF',
        ],

        'dkv' => [
            'DKV',
        ],

        'bisnis-digital' => [
            'BISNISDIGITAL',
            'BD',
        ],

        'manajemen-ritel' => [
            'MANAJEMENRITEL',
            'MANAJEMENRETAIL',
            'MR',
        ],
    ];

    /**
     * Menghilangkan spasi, titik, strip, dan tanda baca.
     */
    public static function normalize(?string $value): string
    {
        $value = strtoupper(trim((string) $value));

        return preg_replace('/[^A-Z0-9]/u', '', $value) ?? '';
    }

    /**
     * Mengambil key berdasarkan nama atau singkatan jurusan.
     */
    public static function key(?string $value): ?string
    {
        $normalized = self::normalize($value);

        foreach (self::ALIASES as $key => $aliases) {
            if (in_array($normalized, $aliases, true)) {
                return $key;
            }
        }

        return null;
    }

    /**
     * Menghasilkan nama jurusan standar.
     */
    public static function label(?string $value): string
    {
        $key = self::key($value);

        if ($key !== null) {
            return self::OPTIONS[$key];
        }

        return trim((string) $value) !== ''
            ? trim((string) $value)
            : 'Belum diisi';
    }

    /**
     * Mengambil alias berdasarkan kategori.
     */
    public static function aliases(string $key): array
    {
        return self::ALIASES[$key] ?? [];
    }

    /**
     * Memilih snapshot jika terisi.
     * Jika kosong, gunakan data mahasiswa.
     */
    public static function resolve(
        ?string $snapshot,
        ?string $fallback
    ): ?string {
        return trim((string) $snapshot) !== ''
            ? $snapshot
            : $fallback;
    }

    /**
     * Normalisasi SQL untuk MySQL.
     */
    public static function sqlNormalized(string $column): string
    {
        return "UPPER(
            REPLACE(
                REPLACE(
                    REPLACE(
                        REPLACE(TRIM($column), ' ', ''),
                    '.', ''),
                '-', ''),
            '_', '')
        )";
    }
}
