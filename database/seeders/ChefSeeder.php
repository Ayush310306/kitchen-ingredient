<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Chef;

class ChefSeeder extends Seeder
{
    public function run(): void
    {
        $chefs = [
            'Rahul Sharma',
            'Amit Patel',
            'Vikram Singh',
            'Rohan Mehta',
            'Suresh Kumar',
            'Arjun Desai',
            'Karan Shah',
            'Neha Joshi',
            'Priya Nair',
            'Ananya Rao'
        ];

        foreach ($chefs as $name) {
            Chef::firstOrCreate(['name' => $name]);
        }
    }
}