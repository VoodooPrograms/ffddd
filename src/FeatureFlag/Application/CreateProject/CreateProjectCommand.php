<?php

namespace App\FeatureFlag\Application\CreateProject;

class CreateProjectCommand
{
    public function __construct(
        public string $name,
        public string $description,
    ) {
    }
}