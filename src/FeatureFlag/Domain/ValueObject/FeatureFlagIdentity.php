<?php

namespace App\FeatureFlag\Domain\ValueObject;

use Symfony\Component\Uid\Uuid;

class FeatureFlagIdentity
{
    public function __construct(
        public string $id,
    ) {
        $this->id = $id ?: Uuid::v4();
    }

    public function create(string $id): self
    {
        return new static($id);
    }
}
