<?php

namespace Database\Seeders;

use App\Models\Lead;
use App\Models\LeadStatusLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $admin = User::updateOrCreate(
                ['email' => 'admin@contoh.test'],
                [
                    'name' => 'Staf Administrasi',
                    'password' => Hash::make('password'),
                    'role' => 'admin',
                ]
            );

            User::updateOrCreate(
                ['email' => 'viewer@contoh.test'],
                [
                    'name' => 'PO Viewer',
                    'password' => Hash::make('password'),
                    'role' => 'viewer',
                ]
            );

            $contohLeads = [
                ['Alya Pratama', '081200000001', 'alya@example.test', 'sudah_dihubungi', 840, 20],
                ['Bima Saputra', '081200000002', 'bima@example.test', 'sudah_dihubungi', 12, 19],
                ['Citra Maharani', '081200000003', 'citra@example.test', 'valid', null, 18],
                ['Danu Firmansyah', '081200000004', 'danu@example.test', 'baru', null, 17],
                ['Eka Wulandari', '081200000005', 'eka@example.test', 'tidak_valid', null, 16],
                ['Fajar Nugraha', '081200000006', 'fajar@example.test', 'sudah_dihubungi', 35, 15],
                ['Gita Permata', '081200000007', 'gita@example.test', 'valid', null, 14],
                ['Hadi Wijaya', '081200000008', 'hadi@example.test', 'sudah_dihubungi', 7, 13],
                ['Intan Lestari', '081200000009', 'intan@example.test', 'baru', null, 12],
                ['Joko Kurniawan', '081200000010', 'joko@example.test', 'duplikat', null, 11],
                ['Kirana Putri', '081200000011', 'kirana@example.test', 'sudah_dihubungi', 18, 10],
                ['Lukman Hakim', '081200000012', 'lukman@example.test', 'valid', null, 9],
                ['Maya Anggraini', '081200000013', 'maya@example.test', 'sudah_dihubungi', 4, 8],
                ['Naufal Rizki', '081200000014', 'naufal@example.test', 'tidak_valid', null, 7],
                ['Ovi Rahmawati', '081200000015', 'ovi@example.test', 'baru', null, 6],
                ['Putra Ramadhan', '081200000016', 'putra@example.test', 'sudah_dihubungi', 55, 5],
                ['Qori Azzahra', '081200000017', 'qori@example.test', 'duplikat', null, 4],
                ['Raka Prakoso', '081200000018', 'raka@example.test', 'sudah_dihubungi', 9, 3],
                ['Salsa Nabila', '081200000019', 'salsa@example.test', 'baru', null, 2],
                ['Tio Mahendra', '081200000020', 'tio@example.test', 'valid', null, 1],
            ];

            foreach ($contohLeads as [$nama, $telepon, $email, $status, $menitRespons, $hariLalu]) {
                // Dua baris sengaja memakai kontak yang sudah muncul untuk contoh duplikat.
                if ($nama === 'Joko Kurniawan') {
                    $telepon = '081200000001';
                } elseif ($nama === 'Qori Azzahra') {
                    $email = 'bima@example.test';
                }

                $dibuat = now()->subDays($hariLalu)->setTime(9, 0);
                $lead = Lead::updateOrCreate(
                    ['name' => $nama, 'email' => $email, 'prodi' => 'Teknik Informatika'],
                    [
                        'phone' => $telepon,
                        'phone_normalized' => preg_replace('/[\s-]+/', '', $telepon),
                        'email' => $email,
                        'source' => ['Instagram', 'Google', 'Facebook', 'Lainnya'][$hariLalu % 4],
                        'status' => $status,
                        'validated_at' => in_array($status, ['valid', 'tidak_valid', 'sudah_dihubungi'], true) ? $dibuat->copy()->addMinutes(3) : null,
                        'contacted_at' => $menitRespons === null ? null : $dibuat->copy()->addMinutes($menitRespons),
                        'contacted_by' => $menitRespons === null ? null : $admin->id,
                        'response_minutes' => $menitRespons,
                        'note' => $status === 'tidak_valid' ? 'Nomor tidak dapat dihubungi.' : null,
                        'created_at' => $dibuat,
                        'updated_at' => $dibuat,
                    ]
                );

                $lead->statusLogs()->delete();
                $statusAwal = $status === 'duplikat' ? 'duplikat' : 'baru';
                LeadStatusLog::updateOrCreate(
                    ['lead_id' => $lead->id, 'from_status' => null, 'to_status' => $statusAwal],
                    ['user_id' => null, 'created_at' => $dibuat]
                );

                if ($status === 'sudah_dihubungi') {
                    LeadStatusLog::updateOrCreate(
                        ['lead_id' => $lead->id, 'from_status' => 'baru', 'to_status' => 'valid'],
                        ['user_id' => $admin->id, 'created_at' => $dibuat->copy()->addMinutes(3)]
                    );
                    LeadStatusLog::updateOrCreate(
                        ['lead_id' => $lead->id, 'from_status' => 'valid', 'to_status' => 'sudah_dihubungi'],
                        ['user_id' => $admin->id, 'created_at' => $lead->contacted_at]
                    );
                } elseif (in_array($status, ['valid', 'tidak_valid'], true)) {
                    LeadStatusLog::updateOrCreate(
                        ['lead_id' => $lead->id, 'from_status' => 'baru', 'to_status' => $status],
                        ['user_id' => $admin->id, 'created_at' => $dibuat->copy()->addMinutes(3)]
                    );
                }
            }
        });
    }
}
