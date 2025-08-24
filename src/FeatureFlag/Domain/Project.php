<?php

namespace App\FeatureFlag\Domain;

use App\FeatureFlag\Infrastructure\Repository\ProjectRepository;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProjectRepository::class)]
class Project
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public string $id;

    #[ORM\Column(length: 100)]
    public ?string $name = null;

    #[ORM\Column(type: Types::TEXT)]
    public ?string $description = null;

    #[ORM\Column]
    public ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column]
    public ?\DateTimeImmutable $updatedAt = null;

    /**
     * @var Collection<int, ProjectEnvironment>
     */
    #[ORM\OneToMany(targetEntity: ProjectEnvironment::class, mappedBy: 'project', cascade: ['persist'], orphanRemoval: true)]
    private Collection $environments {
        get {
            return $this->environments;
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
        $this->environments = $this->getDefaultEnvironments();
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    public function addEnvironment(ProjectEnvironment $environment): static
    {
        if (!$this->environments->contains($environment)) {
            $this->environments->add($environment);
            $environment->setProject($this);
        }

        return $this;
    }

    public function removeEnvironment(ProjectEnvironment $environment): static
    {
        if ($this->environments->removeElement($environment)) {
            // set the owning side to null (unless already changed)
            if ($environment->getProject() === $this) {
                $environment->setProject(null);
            }
        }

        return $this;
    }

    private function getDefaultEnvironments(): Collection
    {
        return new ArrayCollection([
            new ProjectEnvironment($this, 'dev', false),
            new ProjectEnvironment($this, 'prod', true),
        ]);
    }
}
