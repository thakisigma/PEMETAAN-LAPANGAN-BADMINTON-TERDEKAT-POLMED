<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class Lapangan extends BaseController
{
    public function detail(int $id): string
    {
        $lapangan = $this->supabase->getLapanganById($id);

        if (empty($lapangan)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Lapangan tidak ditemukan');
        }

        $ulasan = $this->supabase->getUlasanByLapangan($id);

        $data = [
            'title'    => $lapangan['nama'] . ' - Detail',
            'lapangan' => $lapangan,
            'ulasan'   => $ulasan,
        ];

        return view('layouts/main', [
            'content' => view('lapangan/detail', $data),
            'title'   => $data['title'],
        ]);
    }

    public function apiGetAll(): ResponseInterface
    {
        $filters = [
            'musholla' => $this->request->getGet('musholla'),
            'parkir'   => $this->request->getGet('parkir'),
            'kantin'   => $this->request->getGet('kantin'),
            'wifi'     => $this->request->getGet('wifi'),
            'ac'       => $this->request->getGet('ac'),
        ];

        $lapangan = $this->supabase->getAllLapangan($filters);

        return $this->response
            ->setContentType('application/json')
            ->setJSON(['success' => true, 'data' => $lapangan]);
    }

    public function apiGetById(int $id): ResponseInterface
    {
        $lapangan = $this->supabase->getLapanganById($id);
        $ulasan   = $this->supabase->getUlasanByLapangan($id);

        return $this->response
            ->setContentType('application/json')
            ->setJSON([
                'success'  => true,
                'lapangan' => $lapangan,
                'ulasan'   => $ulasan,
            ]);
    }
}