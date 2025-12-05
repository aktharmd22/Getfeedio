<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class CreateSuperAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'system:create-superadmin';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create the initial system superadmin account';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = env('SYSTEM_SUPERADMIN_EMAIL');
        $password = env('SYSTEM_SUPERADMIN_PASSWORD');

        if (!$email || !$password) {
            $this->error('SYSTEM_SUPERADMIN_EMAIL or SYSTEM_SUPERADMIN_PASSWORD missing in .env');
            return Command::FAILURE;
        }

        $existing = User::where('email', $email)->first();

        if ($existing) {
            $this->info("Superadmin already exists: $email");
            return Command::SUCCESS;
        }

        User::create([
            'name' => 'Super Admin',
            'email' => $email,
            'password' => bcrypt($password),
            'role' => 'superadmin'
        ]);

        $this->info("Superadmin created successfully: $email");
        return Command::SUCCESS;
    }
}
