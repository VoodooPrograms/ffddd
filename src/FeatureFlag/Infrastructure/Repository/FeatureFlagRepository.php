<?php

namespace App\FeatureFlag\Infrastructure\Repository;

use App\FeatureFlag\Domain\FeatureFlag;
use App\FeatureFlag\Domain\FeatureFlagRepositoryInterface;
use App\SharedKernel\Infrastructure\Doctrine\DoctrineORMRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query;

class FeatureFlagRepository extends DoctrineORMRepository implements FeatureFlagRepositoryInterface
{
    protected const string ENTITY_CLASS = FeatureFlag::class;
    protected const string ALIAS = 'flag';

    public function __construct(EntityManagerInterface $manager)
    {
        parent::__construct($manager, self::ENTITY_CLASS, self::ALIAS);
    }

    public function add(FeatureFlag $featureFlag): void
    {
        $this->entityManager->persist($featureFlag);
    }

    public function exists(string $name): bool
    {
        return $this->entityManager->createQueryBuilder()
            ->select('1')
            ->from(self::ENTITY_CLASS, self::ALIAS)
            ->where(self::ALIAS . '.name = :name')
            ->setParameter('name', $name)
            ->getQuery()
            ->getOneOrNullResult(Query::HYDRATE_SINGLE_SCALAR) > 0
        ;
    }
}
