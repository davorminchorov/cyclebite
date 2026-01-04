<?php

declare(strict_types=1);

namespace CycleBite\Tenant\ConfigureSettings;

use App\Contracts\CommandInterface;

/**
 * Command to configure tenant settings.
 */
final readonly class ConfigureSettingsCommand implements CommandInterface
{
    /**
     * @param array<string, mixed> $settings
     */
    public function __construct(
        public string $tenantId,
        public ?string $timezone = null,
        public ?string $locale = null,
        public array $settings = [],
    ) {}
}
