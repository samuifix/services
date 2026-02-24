<?php

namespace App\Console\Commands;

use App\Admin;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CreateAdminCommand extends Command
{
    protected $signature = 'admin:create 
                            {--username=admin : Login username}
                            {--email=admin@example.com : Admin email}
                            {--password= : Password (min 6 chars, default: password)}
                            {--name=Admin : Display name}';

    protected $description = 'Create an admin user for logging in at /login/admin';

    public function handle()
    {
        $username = $this->option('username');
        $email = $this->option('email');
        $password = $this->option('password') ?: 'password';
        $name = $this->option('name');

        if (strlen($password) < 6) {
            $this->error('Password must be at least 6 characters.');
            return Command::FAILURE;
        }

        if (Admin::where('username', $username)->exists()) {
            $this->warn("Admin with username '{$username}' already exists.");
            if (!$this->confirm('Update password for this admin?', false)) {
                return Command::SUCCESS;
            }
            Admin::where('username', $username)->update([
                'password' => Hash::make($password),
                'email' => $email,
                'name' => $name,
            ]);
            $this->info("Admin '{$username}' password updated. You can login at: " . url('/login/admin'));
            return Command::SUCCESS;
        }

        Admin::create([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'super_admin',
            'email_verified' => 0,
        ]);

        $this->info("Admin created. Login at: " . url('/login/admin'));
        $this->info("Username: {$username}");
        $this->info("Password: " . ($this->option('password') ? '(your chosen password)' : 'password'));

        return Command::SUCCESS;
    }
}
