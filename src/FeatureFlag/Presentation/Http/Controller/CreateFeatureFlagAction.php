<?php

namespace App\FeatureFlag\Presentation\Http\Controller;

use App\FeatureFlag\Application\CreateFeatureFlag\CreateFeatureFlagCommand;
use App\FeatureFlag\Presentation\Http\Constraint\CreateFeatureFlagConstraint;
use App\FeatureFlag\Presentation\Http\Request\CreateFeatureFlagDto;
use App\SharedKernel\Application\CommandBusInterface;
use App\SharedKernel\Presentation\Http\ValidatorService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/flag', methods: 'POST')]
class CreateFeatureFlagAction extends AbstractController
{
    private CommandBusInterface $commandBus;
    private ValidatorService $validatorService;

    public function __construct(CommandBusInterface $commandBus, ValidatorService $validatorService)
    {
        $this->commandBus = $commandBus;
        $this->validatorService = $validatorService;
    }

    public function __invoke(#[MapRequestPayload] CreateFeatureFlagDto $dto): JsonResponse
    {
        $this->validatorService->validate($dto, CreateFeatureFlagConstraint::class);

        $this->commandBus->dispatch(new CreateFeatureFlagCommand(
            $dto->name,
            $dto->description,
            $dto->projectId,
        ));

        return new JsonResponse(
            ['message' => 'OK']
        );
    }
}