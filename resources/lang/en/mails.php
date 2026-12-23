<?php

return [
    'retry' => [
        'subject' => ':app - process :id [:channel] retrying, channel waiting',
        'heading' => 'Process retrying',
    ],
    'lockdown' => [
        'subject' => ':app - PROCESS MANAGER LOCKDOWN!',
        'heading' => 'LOCKDOWN!',
    ],
    'soft_lock' => [
        'subject' => ':app - soft lock detected',
        'heading' => 'Soft Lockdown',
    ],
    'warning' => [
        'heading' => 'Warning',
    ],
    'command_aborted' => [
        'subject' => '[:env] :app | Microservice - command aborted: :command',
    ],
];
