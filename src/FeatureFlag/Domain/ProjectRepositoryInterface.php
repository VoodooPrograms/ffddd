<?php

namespace App\FeatureFlag\Domain;

interface ProjectRepositoryInterface
{
    public function add(Project $project): void;
}