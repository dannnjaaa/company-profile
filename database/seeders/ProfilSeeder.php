<?php

namespace Database\Seeders;

use App\Models\Profil;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProfilSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Profil::create([
            'path_img' => 'profil_img/meeting.jpg',
            'deskripsi' => 'Ini adalah deskripsi profil perusahaan.',
            'visi' => 'Menjadi perusahaan terkemuka di bidangnya.',
            'misi' => 'Menyediakan layanan terbaik kepada pelanggan.',
        ]);
    }
}
