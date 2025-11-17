<?php

declare(strict_types=1);

return [
    [
        'name' => 'blackcat-auth',
        'category' => 'identity',
        'summary' => 'Authentication, OAuth/OIDC, RBAC policies and device trust.',
        'capabilities' => ['oauth2', 'passwordless', 'device-code-auth'],
        'dependencies' => ['blackcat-database', 'blackcat-crypto'],
        'cli' => ['php ../blackcat-auth/bin/auth-http'],
        'docs' => ['docs/modules/auth.md'],
    ],
    [
        'name' => 'blackcat-database',
        'category' => 'data',
        'summary' => 'Primary SQL abstraction (migrations, event sourcing, CDC).',
        'capabilities' => ['migrations', 'outbox', 'cdc'],
        'dependencies' => ['blackcat-crypto'],
        'cli' => ['php ../blackcat-database/bin/database'],
        'docs' => ['docs/modules/database.md'],
    ],
    [
        'name' => 'blackcat-orchestrator',
        'category' => 'workflow',
        'summary' => 'Scheduler and workflow runtime for sync + governance operations.',
        'capabilities' => ['workflow-engine', 'cron', 'policy-hooks'],
        'dependencies' => ['blackcat-messaging'],
        'cli' => ['php ../blackcat-orchestrator/bin/orchestrator'],
        'docs' => ['docs/modules/orchestrator.md'],
    ],
];
