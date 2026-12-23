<?php

declare(strict_types=1);

namespace Movecloser\ProcessManager\Lockdown\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Lang;

class Lockdown extends Mailable
{
    use SerializesModels;

    public const string LOCKDOWN_TYPE_SOFTLY = 'softly';
    public const string LOCKDOWN_TYPE_HARD = 'hard';
    public const string LOCKDOWN_TYPE_RETRY = 'retry';
    public const string LOCKDOWN_TYPE_WARNING = 'warning';

    protected array $details;
    protected string $msg;
    protected string $type;

    public function __construct(string $subject, string $msg, string $type, array $details)
    {
        $this->subject = $subject;
        $this->msg = $msg;
        $this->type = $type;
        $this->details = $details;
    }

    public static function translate(string $key, array $replace = []): string
    {
        $key = 'process-manager::mails.' . $key;

        // aplikacja bez tłumaczeń paczki dla swojego locale dostaje domyślne en zamiast klucza
        return Lang::has($key) ? __($key, $replace) : __($key, $replace, 'en');
    }

    public function build(): self
    {
        $this->subject($this->subject)
            ->view('process-manager::mails.lockdown', [
                'msg' => $this->msg,
                'heading' => self::translate(match ($this->type) {
                    self::LOCKDOWN_TYPE_SOFTLY => 'soft_lock',
                    self::LOCKDOWN_TYPE_RETRY => 'retry',
                    self::LOCKDOWN_TYPE_WARNING => 'warning',
                    default => 'lockdown',
                } . '.heading'),
                'details' => $this->details,
            ]);

        return $this;
    }
}
