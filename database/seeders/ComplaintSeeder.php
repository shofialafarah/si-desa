<?php

namespace Database\Seeders;

use App\Models\Complaint;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ComplaintSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Complaint::create([
            'penduduk_id'   => 1,
            'title'         => 'Sampah menumpul pak Kades', 
            'content'       => 'Halo pak Kades, sampah menumpuk nih',
        ]);
    }
}
