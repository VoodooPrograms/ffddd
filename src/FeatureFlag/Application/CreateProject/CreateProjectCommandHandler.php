<?php

namespace App\FeatureFlag\Application\CreateProject;

use App\FeatureFlag\Domain\Project;
use App\FeatureFlag\Domain\ProjectRepositoryInterface;
use App\Repository\ProjectRepository;
use App\SharedKernel\Infrastructure\Tools\IdGenerator;
use Symfony\Component\Clock\ClockInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
class CreateProjectCommandHandler
{
    public function __construct(
        private IdGenerator $idGenerator,
        private ClockInterface $clock,
        private ProjectRepositoryInterface $projectRepository,
    ) {
    }

    public function __invoke(CreateProjectCommand $command): void
    {
        $createdAt = $this->clock->now();

        $project = new Project(
            $this->idGenerator->generate()->toRfc4122(),
            $command->name,
            $command->description,
            $createdAt,
            $createdAt
        );

        $this->projectRepository->add($project);
    }
}