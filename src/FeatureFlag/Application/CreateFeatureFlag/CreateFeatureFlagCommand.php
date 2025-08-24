<?php

namespace App\FeatureFlag\Application\CreateFeatureFlag;

class CreateFeatureFlagCommand
{
    public function __construct(
        public string $name,
        public string $description,
        public string $projectId,
    ) {
    }
}
