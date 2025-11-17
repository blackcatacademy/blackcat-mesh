<?php

declare(strict_types=1);

namespace BlackCat\Mesh;

/**
 * Auto-generated descriptor stub to anchor blackcat-mesh source tree.
 * Populate orchestrators/services per docs/ROADMAP.md.
 */
final class Manifest
{
    public const REPOSITORY = 'blackcat-mesh';

    public static function describe(): array
    {
        return [
            'repository' => self::REPOSITORY,
            'role' => 'Service mesh / zero-trust layer.',
            'integrations' => 'Ensures mTLS, authorization, and telemetry across services; integrates with auth/governance/observability.',
            'status' => 'bootstrap',
        ];
    }
}
