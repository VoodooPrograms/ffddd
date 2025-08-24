<?php

namespace App\FeatureFlag\Infrastructure\Repository;

use App\FeatureFlag\Domain\FeatureFlagStatus;
use App\FeatureFlag\Domain\FeatureFlagStatusRepositoryInterface;
use App\SharedKernel\Infrastructure\Doctrine\DoctrineORMRepository;
use Doctrine\ORM\EntityManagerInterface;

class FeatureFlagStatusRepository extends DoctrineORMRepository implements FeatureFlagStatusRepositoryInterface
{
    protected const string ENTITY_CLASS = FeatureFlagStatus::class;
    protected const string ALIAS = 'fs';

    public function __construct(EntityManagerInterface $manager)
    {
        parent::__construct($manager, self::ENTITY_CLASS, self::ALIAS);
    }
}