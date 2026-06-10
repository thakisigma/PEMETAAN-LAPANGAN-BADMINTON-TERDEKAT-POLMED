<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $lapangan = $this->supabase->getAllLapangan();

        $data = [
            'title'          => 'SIG Lapangan Badminton Terdekat Politeknik Negeri Medan',
            'total_lapangan' => count($lapangan),
        ];

        return view('layouts/main', [
            'content' => view('home/index', $data),
            'title'   => $data['title'],
        ]);
    }
}