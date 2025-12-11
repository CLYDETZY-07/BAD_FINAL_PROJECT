<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Account;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class HashAccounts extends Command
{
    protected $signature = 'app:hash-passwords {--apply : Actually update records (dry-run by default)}';
    protected $description = 'Detect and hash plaintext passwords in accounts and admins. Use --apply to persist changes.';

    public function handle()
    {
        $apply = $this->option('apply');

        $this->info('Scanning accounts for non-bcrypt passwords...');

        $accounts = Account::all();
        $changed = 0;
        foreach ($accounts as $a) {
            $pw = $a->password;
            if ($this->looksPlain($pw)) {
                $this->line("Account ID {$a->Account_ID} appears plaintext.");
                if ($apply) {
                    $a->password = Hash::make($pw);
                    $a->save();
                    $changed++;
                }
            }
        }

        $this->info('Scanning admins for non-bcrypt passwords...');
        $admins = Admin::all();
        $changedAdmin = 0;
        foreach ($admins as $ad) {
            $pw = $ad->Password;
            if ($this->looksPlain($pw)) {
                $this->line("Admin ID {$ad->Admin_ID} appears plaintext.");
                if ($apply) {
                    $ad->Password = Hash::make($pw);
                    $ad->save();
                    $changedAdmin++;
                }
            }
        }

        $this->info('Done. Summary:');
        $this->line("Accounts changed: {$changed}");
        $this->line("Admins changed: {$changedAdmin}");

        if (!$apply) {
            $this->warn('Dry-run only. Re-run with --apply to persist changes.');
        }

        return 0;
    }

    protected function looksPlain($pw)
    {
        if (empty($pw)) return false;
        // bcrypt hashes start with $2y$ or $2a$
        return !str_starts_with($pw, '$2y$') && !str_starts_with($pw, '$2a$');
    }
}
