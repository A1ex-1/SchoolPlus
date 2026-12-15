<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;

class CreateAdmin extends Command
{
    protected $signature = 'user:create-admin {email} {password}';
    protected $description = 'Create a platform admin account';

    public function handle(): int
    {
        if (User::where('email', $this->argument('email'))->exists()) {
            $this->error('A user with this email already exists.');
            return self::FAILURE;
        }

        User::create([
            'email'     => $this->argument('email'),
            'password'  => $this->argument('password'), // hashed by the model cast
            'role_id'   => Role::where('name', 'admin')->value('id'),
            'school_id' => null, // platform admins belong to no single school
        ]);

        $this->info('Admin created.');
        return self::SUCCESS;
    }
}