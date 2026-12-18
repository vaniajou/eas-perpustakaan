<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $members = [
            ['member_code' => 'M001', 'name' => 'Andi Pratama', 'email' => 'andi@example.test', 'phone' => '081234560001', 'address' => 'Surabaya'],
            ['member_code' => 'M002', 'name' => 'Citra Lestari', 'email' => 'citra@example.test', 'phone' => '081234560002', 'address' => 'Sidoarjo'],
            ['member_code' => 'M003', 'name' => 'Dewi Anggraini', 'email' => 'dewi@example.test', 'phone' => '081234560003', 'address' => 'Gresik'],
            ['member_code' => 'M004', 'name' => 'Eko Saputra', 'email' => 'eko@example.test', 'phone' => '081234560004', 'address' => 'Malang'],
            ['member_code' => 'M005', 'name' => 'Fajar Nugroho', 'email' => 'fajar@example.test', 'phone' => '081234560005', 'address' => 'Mojokerto'],
            ['member_code' => 'M006', 'name' => 'Gita Permata', 'email' => 'gita@example.test', 'phone' => '081234560006', 'address' => 'Pasuruan'],
        ];

        foreach ($members as $member) {
            Member::create($member);
        }
    }
}
