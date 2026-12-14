<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    private const int MIN_PASSWORD_LENGTH = 12;

    /**
     * Crée le compte administrateur unique à partir de ADMIN_EMAIL / ADMIN_PASSWORD.
     * Ne modifie jamais un compte existant (le mot de passe se change depuis l'admin).
     */
    public function run(): void
    {
        $email = config('shop.admin.email');
        $password = config('shop.admin.password');

        if (blank($email) || blank($password)) {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD absents du .env : administrateur non créé.');

            return;
        }

        if (mb_strlen((string) $password) < self::MIN_PASSWORD_LENGTH) {
            $this->command?->error('ADMIN_PASSWORD doit contenir au moins '.self::MIN_PASSWORD_LENGTH.' caractères : administrateur non créé.');

            return;
        }

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => config('shop.admin.name'),
                'password' => $password,
            ],
        );

        if ($user->wasRecentlyCreated) {
            $user->forceFill(['email_verified_at' => now()])->save();
            $this->command?->info("Administrateur {$email} créé.");
        }
    }
}
