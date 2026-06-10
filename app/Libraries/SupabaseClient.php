<?php

namespace App\Libraries;

class SupabaseClient
{
    private string $url;
    private string $key;
    private string $baseApi;

    public function __construct()
    {
        $url = env('SUPABASE_URL');
        $key = env('SUPABASE_ANON_KEY');

        if (! $url || ! $key) {
            throw new \RuntimeException('SUPABASE_URL atau SUPABASE_ANON_KEY belum diset di .env');
        }

        $this->url     = $url;
        $this->key     = $key;
        $this->baseApi = $this->url . '/rest/v1';
    }

    private function request(string $method, string $endpoint, array $params = []): array
    {
        $url = $this->baseApi . $endpoint;

        if (! empty($params)) {
            $url .= '?' . http_build_query($params);
        }

        $headers = [
            'apikey: ' . $this->key,
            'Authorization: Bearer ' . $this->key,
            'Content-Type: application/json',
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true) ?? [];
    }

    public function getAllLapangan(array $filters = []): array
    {
        $params = [
            'status_aktif' => 'eq.true',
            'order'        => 'rating.desc',
            'select'       => '*',
        ];

        if (! empty($filters['musholla']) && $filters['musholla'] === 'true') {
            $params['fasilitas_musholla'] = 'eq.true';
        }
        if (! empty($filters['parkir']) && $filters['parkir'] === 'true') {
            $params['or'] = '(fasilitas_parkir_mobil.eq.true,fasilitas_parkir_motor.eq.true)';
        }
        if (! empty($filters['kantin']) && $filters['kantin'] === 'true') {
            $params['fasilitas_kantin'] = 'eq.true';
        }
        if (! empty($filters['wifi']) && $filters['wifi'] === 'true') {
            $params['fasilitas_wifi'] = 'eq.true';
        }
        if (! empty($filters['ac']) && $filters['ac'] === 'true') {
            $params['fasilitas_ac'] = 'eq.true';
        }

        return $this->request('GET', '/lapangan', $params);
    }

    public function getLapanganById(int $id): array
    {
        $result = $this->request('GET', '/lapangan', [
            'id'     => 'eq.' . $id,
            'select' => '*',
        ]);
        return $result[0] ?? [];
    }

    public function getUlasanByLapangan(int $lapanganId): array
    {
        return $this->request('GET', '/ulasan', [
            'lapangan_id' => 'eq.' . $lapanganId,
            'order'       => 'created_at.desc',
            'select'      => '*',
        ]);
    }
}