<?php

namespace App\FeatureFlag\Domain;

use Doctrine\Common\Collections\Collection;

interface ProjectEnvironmentRepositoryInterface
{
    public function getByProjectId(string $projectId): Collection;
}