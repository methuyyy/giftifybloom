<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RajaOngkirService
{
    private string $apiKey;

    private string $baseUrl;

    public string $originId;

    public function __construct()
    {
        $this->apiKey = (string) config('services.rajaongkir.api_key', '');
        $this->baseUrl = rtrim((string) config('services.rajaongkir.base_url', 'https://rajaongkir.komerce.id/api/v1'), '/');
        $this->originId = (string) config('services.rajaongkir.origin_id', '46759');
    }

    /**
     * Cari destinasi (level kelurahan/kecamatan) berdasarkan kata kunci: nama kota, kecamatan, atau kode pos.
     *
     * @return array<int, array{id: int|string, label: string, province_name: string, city_name: string, district_name: string, subdistrict_name: string, zip_code: string}>
     */
    public function searchDestinations(string $keyword, int $limit = 20): array
    {
        $keyword = trim($keyword);

        if ($keyword === '') {
            return [];
        }

        $data = $this->get('/destination/domestic-destination', [
            'search' => $keyword,
            'limit' => $limit,
        ]);

        return $data['data'] ?? [];
    }

    /**
     * Tentukan destination id dari data alamat. Prioritas: kode pos, lalu nama kota.
     * Hasil dengan kode pos & nama kota yang cocok dipilih lebih dahulu.
     */
    public function resolveDestinationId(?string $kodePos, ?string $kota): ?string
    {
        $zip = preg_replace('/\D/', '', (string) $kodePos) ?: '';

        $results = $zip !== '' ? $this->searchDestinations($zip) : [];

        if (empty($results) && trim((string) $kota) !== '') {
            $results = $this->searchDestinations((string) $kota);
        }

        if (empty($results)) {
            return null;
        }

        $best = $this->pickBestDestination($results, $kota, $zip) ?? $results[0];

        return isset($best['id']) ? (string) $best['id'] : null;
    }

    /**
     * Hitung ongkos kirim dari kota asal toko ke destination id tujuan.
     *
     * @param  string  $destinationId  destination id dari hasil searchDestinations
     * @param  int  $weightGram  berat dalam gram (min 1)
     * @param  string  $courier  jne | tiki | pos
     * @return array<int, array{name: string, code: string, service: string, description: string, cost: int|string, etd: string}>
     */
    public function getCost(string $destinationId, int $weightGram = 1000, string $courier = 'jne'): array
    {
        $data = $this->post('/calculate/domestic-cost', [
            'origin' => $this->originId,
            'destination' => $destinationId,
            'weight' => max(1, $weightGram),
            'courier' => $courier,
        ]);

        return $data['data'] ?? [];
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    /**
     * Pilih destinasi paling relevan berdasarkan kecocokan kode pos & nama kota.
     *
     * @param  array<int, array<string, mixed>>  $results
     * @return array<string, mixed>|null
     */
    private function pickBestDestination(array $results, ?string $kota, string $zip): ?array
    {
        $cityNorm = $this->normalize($kota);
        $best = null;
        $bestScore = -1;

        foreach ($results as $result) {
            $score = 0;

            if ($zip !== '' && (string) ($result['zip_code'] ?? '') === $zip) {
                $score += 2;
            }

            $cityName = $this->normalize($result['city_name'] ?? '');
            if ($cityNorm !== '' && $cityName === $cityNorm) {
                $score += 2;
            } elseif ($cityNorm !== '' && $cityName !== '' && str_contains($cityName, $cityNorm)) {
                $score += 1;
            }

            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $result;
            }
        }

        return $best;
    }

    private function normalize(?string $value): string
    {
        return trim(preg_replace('/\s+/', ' ', mb_strtolower((string) $value)));
    }

    /**
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     */
    private function get(string $endpoint, array $query = []): array
    {
        try {
            $response = Http::withHeaders(['key' => $this->apiKey])
                ->timeout(10)
                ->get($this->baseUrl.$endpoint, $query);

            // Endpoint pencarian mengembalikan 404 saat tidak ada hasil — bukan error.
            if ($response->status() === 404) {
                return [];
            }

            return $response->throw()->json() ?? [];
        } catch (\Throwable $e) {
            Log::error('RajaOngkir GET error', ['endpoint' => $endpoint, 'error' => $e->getMessage()]);

            return [];
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function post(string $endpoint, array $data = []): array
    {
        try {
            return Http::withHeaders(['key' => $this->apiKey])
                ->timeout(15)
                ->asForm()
                ->post($this->baseUrl.$endpoint, $data)
                ->throw()
                ->json() ?? [];
        } catch (\Throwable $e) {
            Log::error('RajaOngkir POST error', ['endpoint' => $endpoint, 'error' => $e->getMessage()]);

            return [];
        }
    }
}
