<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $smtpSettings = [
            [
                'key' => 'mail_mailer',
                'value' => config('mail.default', 'log'),
                'group' => 'smtp',
                'type' => 'text',
            ],
            [
                'key' => 'mail_host',
                'value' => config('mail.mailers.smtp.host'),
                'group' => 'smtp',
                'type' => 'text',
            ],
            [
                'key' => 'mail_port',
                'value' => config('mail.mailers.smtp.port'),
                'group' => 'smtp',
                'type' => 'text',
            ],
            [
                'key' => 'mail_username',
                'value' => config('mail.mailers.smtp.username'),
                'group' => 'smtp',
                'type' => 'text',
            ],
            [
                'key' => 'mail_password',
                'value' => config('mail.mailers.smtp.password'),
                'group' => 'smtp',
                'type' => 'password',
            ],
            [
                'key' => 'mail_encryption',
                'value' => config('mail.mailers.smtp.scheme'),
                'group' => 'smtp',
                'type' => 'text',
            ],
            [
                'key' => 'mail_from_address',
                'value' => config('mail.from.address'),
                'group' => 'smtp',
                'type' => 'text',
            ],
            [
                'key' => 'mail_from_name',
                'value' => config('mail.from.name'),
                'group' => 'smtp',
                'type' => 'text',
            ],
        ];

        foreach ($smtpSettings as $setting) {
            $existing = DB::table('settings')->where('key', $setting['key'])->first();
            if ($existing) {
                // If it already exists, update its value using the env value if current database value is empty or default
                if (empty($existing->value) || $existing->value == 'smtp.mailtrap.io') {
                    DB::table('settings')->where('key', $setting['key'])->update([
                        'value' => $setting['value'],
                        'group' => 'smtp'
                    ]);
                } else {
                    DB::table('settings')->where('key', $setting['key'])->update([
                        'group' => 'smtp'
                    ]);
                }
            } else {
                DB::table('settings')->insert(array_merge($setting, [
                    'created_at' => now(),
                    'updated_at' => now()
                ]));
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('settings')->whereIn('key', [
            'mail_mailer',
            'mail_encryption',
            'mail_from_address',
            'mail_from_name'
        ])->delete();
    }
};
