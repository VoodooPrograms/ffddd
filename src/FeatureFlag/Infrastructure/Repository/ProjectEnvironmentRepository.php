<?php

namespace App\FeatureFlag\Infrastructure\Repository;

use App\FeatureFlag\Domain\ProjectEnvironment;
use App\FeatureFlag\Domain\ProjectEnvironmentRepositoryInterface;
use App\SharedKernel\Infrastructure\Doctrine\DoctrineORMRepository;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\EntityManagerInterface;

class ProjectEnvironmentRepository extends DoctrineORMRepository implements ProjectEnvironmentRepositoryInterface
{
    protected const string ENTITY_CLASS = ProjectEnvironment::class;
    protected const string ALIAS = 'pe';

    public function __construct(EntityManagerInterface $manager)
    {
        parent::__construct($manager, self::ENTITY_CLASS, self::ALIAS);
    }

    public function getByProjectId(string $projectId): Collection
    {
        return $this->queryBuilder
            ->where('projectId = :projectId')
            ->setParameter('projectId', $projectId)
            ->getQuery()
            ->getResult();
    }
}