<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NewsSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
      for ($i = 1; $i <= 100; $i++) {
          DB::table('news')->insert([
              'title' => 'news title ' . $i,
              'description' => 'news description ' . $i,
          ]);
      }
    }
}

