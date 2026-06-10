<?php

if (!function_exists('format_rupiah')) {
    function format_rupiah(int $angka): string
    {
        return 'Rp ' . number_format($angka, 0, ',', '.');
    }
}

if (!function_exists('render_stars')) {
    function render_stars(float $rating): string
    {
        $html = '';
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $rating) {
                $html .= '<span class="star filled">★</span>';
            } else {
                $html .= '<span class="star">☆</span>';
            }
        }
        return $html;
    }
}

if (!function_exists('fasilitas_icon')) {
    function fasilitas_icon(string $fasilitas): string
    {
        $icons = [
            'musholla'     => '🕌',
            'parkir_mobil' => '🚗',
            'parkir_motor' => '🏍️',
            'kantin'       => '🍽️',
            'wifi'         => '📶',
            'toilet'       => '🚻',
            'tribun'       => '🏟️',
            'ac'           => '❄️',
        ];
        return $icons[$fasilitas] ?? '✓';
    }
}