<?php

namespace App\FeatureFlag\Presentation\Http\Constraint;

use App\SharedKernel\Presentation\Http\ConstraintCollectionInterface;
use Symfony\Component\Validator\Constraints as Assert;

class CreateFeatureFlagConstraint implements ConstraintCollectionInterface
{
    public static function rules(): Assert\Collection
    {
        return new Assert\Collection([
            'name' => [
                new Assert\Required(),
                new Assert\Type('string'),
                new Assert\Length(min: 3, max: 100),
            ],
            'description' => [
                new Assert\Optional(),
                new Assert\Type('string'),
            ],
            'project_id' => [
                new Assert\Required(),
                new Assert\Type('string'),
                new Assert\Uuid(),
            ]
        ], null, null, false);
    }
}