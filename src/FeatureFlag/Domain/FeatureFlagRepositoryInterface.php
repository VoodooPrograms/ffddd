<?php

namespace App\FeatureFlag\Domain;

interface FeatureFlagRepositoryInterface
{
    public function add(FeatureFlag $featureFlag): void;

    public function exists(string $name): bool;
}