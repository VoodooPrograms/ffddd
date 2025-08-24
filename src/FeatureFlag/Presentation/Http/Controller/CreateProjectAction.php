<?php

namespace App\FeatureFlag\Presentation\Http\Controller;

use App\FeatureFlag\Application\CreateProject\CreateProjectCommand;
use App\FeatureFlag\Presentation\Http\Constraint\CreateProjectConstraint;
use App\FeatureFlag\Presentation\Http\Request\CreateProjectDto;
use App\SharedKernel\Application\CommandBusInterface;
use App\SharedKernel\Presentation\Http\ValidatorService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Routing\Annotation\Route;

#[Route(path: '/project', methods: 'POST')]
class CreateProjectAction extends AbstractController
{
    private CommandBusInterface $commandBus;
    private ValidatorService $validatorService;

    public function __construct(CommandBusInterface $commandBus, ValidatorService $validatorService)
    {
        $this->commandBus = $commandBus;
        $this->validatorService = $validatorService;
    }

    public function __invoke(#[MapRequestPayload] CreateProjectDto $dto): JsonResponse
    {
        $this->validatorService->validate($dto, CreateProjectConstraint::class);

        $this->commandBus->dispatch(new CreateProjectCommand(
            $dto->name,
            $dto->description,
        ));

        return new JsonResponse(
            ['message' => 'OK']
        );
    }
}