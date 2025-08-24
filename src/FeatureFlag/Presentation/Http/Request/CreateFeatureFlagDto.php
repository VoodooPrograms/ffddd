<?php

namespace App\FeatureFlag\Presentation\Http\Request;

class CreateFeatureFlagDto
{
    public function __construct(
        public string $name,
        public string $description,
        public string $projectId,
    ) {
    }
}
