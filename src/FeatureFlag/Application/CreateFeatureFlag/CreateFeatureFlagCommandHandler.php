<?php

namespace App\FeatureFlag\Application\CreateFeatureFlag;

use App\FeatureFlag\Domain\FeatureFlag;
use App\FeatureFlag\Domain\FeatureFlagRepositoryInterface;
use App\FeatureFlag\Domain\ProjectEnvironmentRepositoryInterface;
use App\FeatureFlag\Infrastructure\Repository\ProjectEnvironmentRepository;
use App\SharedKernel\Domain\IdGeneratorInterface;
use Symfony\Component\Clock\ClockInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class CreateFeatureFlagCommandHandler
{
    private ClockInterface $clock;

    private IdGeneratorInterface $idGenerator;
    private FeatureFlagRepositoryInterface $featureFlagRepository;
    private ProjectEnvironmentRepository $projectEnvironmentRepository;

    public function __construct(
        ClockInterface $clock,
        IdGeneratorInterface $idGenerator,
        FeatureFlagRepositoryInterface $featureFlagRepository,
        ProjectEnvironmentRepositoryInterface $projectEnvironmentRepository
    ) {
        $this->clock = $clock;
        $this->idGenerator = $idGenerator;
        $this->featureFlagRepository = $featureFlagRepository;
        $this->projectEnvironmentRepository = $projectEnvironmentRepository;
    }
    public function __invoke(CreateFeatureFlagCommand $command): void
    {
        $createdAt = $this->clock->now();

        if ($this->featureFlagRepository->exists($command->name)) {
            throw new \Exception('Feature flag already exists.');
        }

        $featureFlag = new FeatureFlag(
            $this->idGenerator->generate(),
            $command->name,
            $command->description,
            $createdAt,
            $createdAt
        );

        $this->featureFlagRepository->add($featureFlag);

        dd($this->projectEnvironmentRepository->getByProjectId($command->projectId));
//        $featureFlag->updateStatusInEnvironments($command->projectId);
    }
}