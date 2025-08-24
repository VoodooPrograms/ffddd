<?php

namespace App\FeatureFlag\Domain;

use App\FeatureFlag\Infrastructure\Repository\ProjectEnvironmentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProjectEnvironmentRepository::class)]
class ProjectEnvironment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public string $id;

    #[ORM\Column(length: 100)]
    public string $name;

    #[ORM\Column]
    public bool $isProtected;

    #[ORM\ManyToOne(inversedBy: 'environments')]
    #[ORM\JoinColumn(nullable: false)]
    public Project $project;

    /**
     * @var Collection<int, FeatureFlagStatus>
     */
    #[ORM\OneToMany(targetEntity: FeatureFlagStatus::class, mappedBy: 'projectEnvironment')]
    public Collection $featureFlags;

    public function __construct(Project $project, string $name, bool $isProtected)
    {
        $this->project = $project;
        $this->name = $name;
        $this->isProtected = $isProtected;
        $this->featureFlags = new ArrayCollection();
    }

    /**
     * @return Collection<int, FeatureFlag>
     */
    public function getFeatureFlags(): Collection
    {
        return $this->featureFlags;
    }

    public function addFeatureFlag(FeatureFlag $featureFlag): static
    {
        if (!$this->featureFlags->contains($featureFlag)) {
            $this->featureFlags->add($featureFlag);
            $featureFlag->addEnvironment($this);
        }

        return $this;
    }

    public function removeFeatureFlag(FeatureFlag $featureFlag): static
    {
        if ($this->featureFlags->removeElement($featureFlag)) {
            $featureFlag->removeEnvironment($this);
        }

        return $this;
    }
}
