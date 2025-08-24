<?php

namespace App\FeatureFlag\Presentation\Http\Request;

class CreateProjectDto
{
    public function __construct(
        public string $name,
        public string $description,
    ) {
    }
}
