<?php

namespace App\FeatureFlag\Domain;

use App\FeatureFlag\Infrastructure\Repository\FeatureFlagStatusRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FeatureFlagStatusRepository::class)]
class FeatureFlagStatus
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public string $id;

    #[ORM\ManyToOne(targetEntity: FeatureFlag::class)]
    public FeatureFlag $featureFlag;

    #[ORM\ManyToOne(targetEntity: ProjectEnvironment::class)]
    public ProjectEnvironment $projectEnvironment;

    #[ORM\Column(type: 'smallint')]
    public int $status;
}