<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venue extends Model
{
    protected $table = 'venues';

    protected $fillable = [
        'name', 'description', 'address', 'kelurahan', 'kecamatan',
        'latitude', 'longitude', 'jumlah_lapangan', 'harga_per_jam',
        'harga_min', 'harga_max', 'rating', 'jumlah_ulasan', 'foto',
        'telepon', 'jam_buka',
        'has_musholla', 'has_parkir_mobil', 'has_parkir_motor',
        'has_kantin', 'has_wifi', 'has_toilet', 'has_loker',
        'has_ac', 'has_tribun',
        'tipe_indoor', 'tipe_outdoor', 'tipe_vinyl', 'tipe_kayu', 'tipe_karpet',
        'is_active'
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'rating' => 'float',
        'has_musholla' => 'boolean',
        'has_parkir_mobil' => 'boolean',
        'has_parkir_motor' => 'boolean',
        'has_kantin' => 'boolean',
        'has_wifi' => 'boolean',
        'has_toilet' => 'boolean',
        'has_loker' => 'boolean',
        'has_ac' => 'boolean',
        'has_tribun' => 'boolean',
        'tipe_indoor' => 'boolean',
        'tipe_outdoor' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function getFasilitasArrayAttribute(): array
    {
        $fasilitas = [];
        if ($this->has_musholla)     $fasilitas[] = ['key' => 'musholla',      'label' => 'Musholla',      'icon' => '🕌'];
        if ($this->has_parkir_mobil) $fasilitas[] = ['key' => 'parkir_mobil',  'label' => 'Parkir Mobil',  'icon' => '🚗'];
        if ($this->has_parkir_motor) $fasilitas[] = ['key' => 'parkir_motor',  'label' => 'Parkir Motor',  'icon' => '🛵'];
        if ($this->has_kantin)       $fasilitas[] = ['key' => 'kantin',        'label' => 'Kantin',        'icon' => '🍽️'];
        if ($this->has_wifi)         $fasilitas[] = ['key' => 'wifi',          'label' => 'Free WiFi',     'icon' => '📶'];
        if ($this->has_toilet)       $fasilitas[] = ['key' => 'toilet',        'label' => 'Toilet',        'icon' => '🚻'];
        if ($this->has_loker)        $fasilitas[] = ['key' => 'loker',         'label' => 'Loker',         'icon' => '🔒'];
        if ($this->has_ac)           $fasilitas[] = ['key' => 'ac',            'label' => 'AC',            'icon' => '❄️'];
        if ($this->has_tribun)       $fasilitas[] = ['key' => 'tribun',        'label' => 'Tribun',        'icon' => '🏟️'];
        return $fasilitas;
    }

    public function getTipeArrayAttribute(): array
    {
        $tipe = [];
        if ($this->tipe_indoor)  $tipe[] = 'Indoor';
        if ($this->tipe_outdoor) $tipe[] = 'Outdoor';
        if ($this->tipe_vinyl)   $tipe[] = 'Lantai Vinyl';
        if ($this->tipe_kayu)    $tipe[] = 'Lantai Kayu';
        if ($this->tipe_karpet)  $tipe[] = 'Lantai Karpet';
        return $tipe;
    }
}