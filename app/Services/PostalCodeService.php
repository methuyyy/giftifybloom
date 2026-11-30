<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class PostalCodeService
{
    /**
     * Cari wilayah (kelurahan, kecamatan, kota, provinsi) berdasarkan kode pos.
     *
     * Dataset lokal dibaca dari resources/data/kodepos.json dan di-cache agar
     * tidak di-decode ulang di setiap request.
     *
     * @return array{village: string, district: string, city: string, province: string}|null
     */
    public function lookup(string $kodePos): ?array
    {
        $kodePos = preg_replace('/\D/', '', $kodePos) ?? '';

        if ($kodePos === '') {
            return null;
        }

        $match = $this->dataset()[$kodePos] ?? null;

        if (! is_array($match)) {
            return null;
        }

        return [
            'village' => $this->titleCase($match['village'] ?? ''),
            'district' => $this->titleCase($match['district'] ?? ''),
            'city' => $this->titleCase($match['city'] ?? ''),
            'province' => $this->titleCase($match['province'] ?? ''),
        ];
    }

    /**
     * Muat seluruh dataset kode pos dari file JSON lokal.
     *
     * @return array<string, array{village: string, district: string, city: string, province: string}>
     */
    private function dataset(): array
    {
        return Cache::rememberForever('postal_codes.dataset', function (): array {
            $path = resource_path('data/kodepos.json');

            if (! is_file($path)) {
                return [];
            }

            return json_decode(file_get_contents($path), true) ?: [];
        });
    }

    private function titleCase(string $value): string
    {
        return mb_convert_case(mb_strtolower($value, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
    }
}
