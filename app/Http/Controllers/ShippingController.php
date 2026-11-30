<?php

namespace App\Http\Controllers;

use App\Services\PostalCodeService;
use App\Services\RajaOngkirService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function __construct(
        private readonly RajaOngkirService $rajaOngkir,
        private readonly PostalCodeService $postalCodes,
    ) {}

    /**
     * POST /shipping/cost
     * Hitung ongkos kirim ke kota tujuan (berdasarkan kode pos / nama kota alamat tersimpan).
     */
    public function cost(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'destination' => ['nullable', 'string', 'max:50'],
            'kode_pos' => ['nullable', 'string', 'max:10'],
            'kota' => ['nullable', 'string', 'max:100'],
            'weight' => ['nullable', 'integer', 'min:1'],
            'courier' => ['nullable', 'string', 'in:jne,tiki,pos'],
        ]);

        $destinationId = $validated['destination']
            ?? $this->rajaOngkir->resolveDestinationId(
                $validated['kode_pos'] ?? null,
                $validated['kota'] ?? null,
            );

        if (! $destinationId) {
            return response()->json([]);
        }

        $results = $this->rajaOngkir->getCost(
            destinationId: (string) $destinationId,
            weightGram: (int) ($validated['weight'] ?? 1000),
            courier: $validated['courier'] ?? 'jne',
        );

        return response()->json($results);
    }

    /**
     * GET /shipping/lookup-postal?code=65111
     * Cari wilayah berdasarkan kode pos dari dataset lokal — untuk auto-fill form alamat.
     *
     * @return JsonResponse {postal_code, village, district, city, province}|{error}
     */
    public function lookupPostal(Request $request): JsonResponse
    {
        $kodePos = trim((string) $request->get('code', ''));

        if (strlen(preg_replace('/\D/', '', $kodePos)) < 4) {
            return response()->json(['error' => 'Kode pos tidak valid.'], 422);
        }

        $match = $this->postalCodes->lookup($kodePos);

        if (! $match) {
            return response()->json(['error' => 'Kode pos tidak ditemukan.'], 404);
        }

        return response()->json([
            'postal_code' => $kodePos,
            'village' => $match['village'],
            'district' => $match['district'],
            'city' => $match['city'],
            'province' => $match['province'],
        ]);
    }
}
