<?php

namespace App\FeatureFlag\Infrastructure\Repository;

use App\FeatureFlag\Domain\Project;
use App\FeatureFlag\Domain\ProjectRepositoryInterface;
use App\SharedKernel\Infrastructure\Doctrine\DoctrineORMRepository;
use Doctrine\ORM\EntityManagerInterface;

class ProjectRepository extends DoctrineORMRepository implements ProjectRepositoryInterface
{
    protected const string ENTITY_CLASS = Project::class;
    protected const string ALIAS = 'project';

    public function __construct(EntityManagerInterface $manager)
    {
        parent::__construct($manager, self::ENTITY_CLASS, self::ALIAS);
    }

    public function add(Project $project): void
    {
        $this->entityManager->persist($project);
    }
}
