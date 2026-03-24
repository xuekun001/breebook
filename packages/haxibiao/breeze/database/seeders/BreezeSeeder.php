<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BreezeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return   void
     */
    public function run()
    {
        $this->call(UserSeeder::class);
        $this->call(SeoSeeder::class);
        $this->call(AsoSeeder::class);

        // //这个是content模版站群用的
        // $this->call(SiteSeeder::class);
    }
}
