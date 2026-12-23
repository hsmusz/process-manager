<?php

declare(strict_types=1);

namespace Tests\Unit;

use Movecloser\ProcessManager\Lockdown\Mail\Lockdown;
use Tests\TestCase;

class LockdownMailTest extends TestCase
{
    public function test_locale_without_package_translations_gets_english_defaults(): void
    {
        app()->setLocale('pl');
        config()->set('app.fallback_locale', 'pl');
        app('translator')->setFallback('pl');

        $this->assertSame(
            'Aelia - process 7 [default] retrying, channel waiting',
            Lockdown::translate('retry.subject', ['app' => 'Aelia', 'id' => 7, 'channel' => 'default']),
        );
        $this->assertStringContainsString('<h1>Process retrying</h1>', (new Lockdown('s', 'm', Lockdown::LOCKDOWN_TYPE_RETRY, []))->render());
    }

    public function test_application_translations_override_package_defaults(): void
    {
        app()->setLocale('pl');
        app('translator')->addLines([
            'mails.retry.subject' => ':app - proces :id [:channel] ponawiany',
            'mails.retry.heading' => 'Proces ponawiany',
        ], 'pl', 'process-manager');

        $this->assertSame(
            'Aelia - proces 7 [default] ponawiany',
            Lockdown::translate('retry.subject', ['app' => 'Aelia', 'id' => 7, 'channel' => 'default']),
        );
        $this->assertStringContainsString('<h1>Proces ponawiany</h1>', (new Lockdown('s', 'm', Lockdown::LOCKDOWN_TYPE_RETRY, []))->render());
    }

    public function test_default_subjects_keep_previous_texts(): void
    {
        $this->assertSame('Aelia - PROCESS MANAGER LOCKDOWN!', Lockdown::translate('lockdown.subject', ['app' => 'Aelia']));
        $this->assertSame('Aelia - soft lock detected', Lockdown::translate('soft_lock.subject', ['app' => 'Aelia']));
        $this->assertSame(
            '[production] Aelia | Microservice - command aborted: App\Console\Export',
            Lockdown::translate('command_aborted.subject', ['env' => 'production', 'app' => 'Aelia', 'command' => 'App\Console\Export']),
        );
    }

    public function test_each_type_has_its_own_heading(): void
    {
        $headings = [
            Lockdown::LOCKDOWN_TYPE_SOFTLY => 'Soft Lockdown',
            Lockdown::LOCKDOWN_TYPE_HARD => 'LOCKDOWN!',
            Lockdown::LOCKDOWN_TYPE_RETRY => 'Process retrying',
            Lockdown::LOCKDOWN_TYPE_WARNING => 'Warning',
        ];

        foreach ($headings as $type => $heading) {
            $this->assertStringContainsString("<h1>{$heading}</h1>", (new Lockdown('s', 'm', $type, []))->render(), $type);
        }
    }
}
