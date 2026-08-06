<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\FirebaseService;
use Illuminate\Console\Command;

class CreateOwnerAccount extends Command
{
    protected $signature = 'user:create-owner {email=owner@nurbaya.com} {password=password123} {nama=Owner Toko Nurbaya}';
    protected $description = 'Create or update an Owner account in Firebase Auth & Database';

    public function handle(): int
    {
        $email = $this->argument('email');
        $password = $this->argument('password');
        $nama = $this->argument('nama');

        $this->info("🔑 Creating/Updating Owner Account...");
        $this->line("   Email   : {$email}");
        $this->line("   Password: {$password}");
        $this->line("   Nama    : {$nama}");

        try {
            $auth = app('firebase.auth');
            $firebase = app(FirebaseService::class);

            try {
                $user = $auth->getUserByEmail($email);
                $uid = $user->uid;
                $this->info("   Found existing Firebase Auth user: {$uid}");

                // Update password if specified
                $auth->changeUserPassword($uid, $password);
            } catch (\Exception $e) {
                $createdUser = $auth->createUser([
                    'email' => $email,
                    'password' => $password,
                    'displayName' => $nama,
                ]);
                $uid = $createdUser->uid;
                $this->info("   Created new Firebase Auth user: {$uid}");
            }

            // Save to users node in Realtime Database with role 'owner'
            $firebase->set("users/{$uid}", [
                'uid' => $uid,
                'nama' => $nama,
                'email' => $email,
                'role' => 'owner',
                'created_at' => now()->toIso8601String(),
                'updated_at' => now()->toIso8601String(),
            ]);

            $this->newLine();
            $this->info("✅ BERHASIL! Akun Owner telah siap digunakan.");
            $this->table(['Email', 'Password', 'Role', 'Status'], [
                [$email, $password, 'owner', 'Aktif & Siap Login']
            ]);

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error("❌ Gagal membuat akun owner: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
