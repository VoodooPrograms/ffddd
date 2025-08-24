<?php

namespace App\FeatureFlag\Domain;

use App\FeatureFlag\Infrastructure\Repository\FeatureFlagRepository;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FeatureFlagRepository::class)]
class FeatureFlag
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public string $id;

    #[ORM\Column(length: 100)]
    public string $name;

    #[ORM\Column(type: Types::TEXT)]
    public string $description;

    #[ORM\Column]
    public DateTimeImmutable $createdAt;

    #[ORM\Column]
    public DateTimeImmutable $updatedAt;

    /**
     * @var Collection<int, FeatureFlagStatus>
     */
    #[ORM\OneToMany(targetEntity: FeatureFlagStatus::class, mappedBy: 'featureFlag')]
    public Collection $environment {
        get {
            return $this->environment;
        }
    }

    public function __construct(
        string $id,
        string $name,
        string $description,
        DateTimeImmutable $createdAt,
        DateTimeImmutable $updatedAt
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->environment = new ArrayCollection();
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    public function delete()
    {

    }

    public function updateActivationStrategy()
    {

    }

    public function toggle(bool $activate)
    {

    }

    public function addEnvironment(ProjectEnvironment $environment): static
    {
        if (!$this->environment->contains($environment)) {
            $this->environment->add($environment);
        }

        return $this;
    }

    public function removeEnvironment(ProjectEnvironment $environment): static
    {
        $this->environment->removeElement($environment);

        return $this;
    }

    public function updateStatusInEnvironments()
    {
    }
}
