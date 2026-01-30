<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Patch;
use App\Repository\WorkflowInstanceRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: WorkflowInstanceRepository::class)]
#[ORM\Table(name: 'workflow_instances')]
#[ApiResource(
    operations: [
        new Get(),
        new GetCollection(),
        new Post(),
        new Patch(),
    ],
    normalizationContext: ['groups' => ['instance:read']],
    denormalizationContext: ['groups' => ['instance:write']],
    security: "is_granted('ROLE_USER')"
)]
class WorkflowInstance
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['instance:read'])]
    #[ApiProperty(description: 'Workflow instance unique identifier')]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'instances')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['instance:read', 'instance:write'])]
    private ?Process $process = null;

    #[ORM\Column(length: 50)]
    #[Groups(['instance:read'])]
    #[ApiProperty(description: 'Workflow instance status', example: 'active')]
    private string $status = 'active';

    #[ORM\Column(type: Types::JSON, nullable: true)]
    #[Groups(['instance:read', 'instance:write'])]
    private ?array $variables = null;

    #[ORM\Column(length: 100, nullable: true)]
    #[Groups(['instance:read'])]
    private ?string $currentState = null;

    #[ORM\OneToMany(mappedBy: 'instance', targetEntity: Task::class, cascade: ['remove'])]
    private Collection $tasks;

    #[ORM\Column]
    #[Groups(['instance:read'])]
    private ?\DateTimeImmutable $startedAt = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['instance:read'])]
    private ?\DateTimeImmutable $completedAt = null;

    public function __construct()
    {
        $this->tasks = new ArrayCollection();
        $this->startedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getProcess(): ?Process
    {
        return $this->process;
    }

    public function setProcess(?Process $process): static
    {
        $this->process = $process;
        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;
        return $this;
    }

    public function getVariables(): ?array
    {
        return $this->variables;
    }

    public function setVariables(?array $variables): static
    {
        $this->variables = $variables;
        return $this;
    }

    public function getCurrentState(): ?string
    {
        return $this->currentState;
    }

    public function setCurrentState(?string $currentState): static
    {
        $this->currentState = $currentState;
        return $this;
    }

    public function getTasks(): Collection
    {
        return $this->tasks;
    }

    public function addTask(Task $task): static
    {
        if (!$this->tasks->contains($task)) {
            $this->tasks->add($task);
            $task->setInstance($this);
        }
        return $this;
    }

    public function removeTask(Task $task): static
    {
        if ($this->tasks->removeElement($task)) {
            if ($task->getInstance() === $this) {
                $task->setInstance(null);
            }
        }
        return $this;
    }

    public function getStartedAt(): ?\DateTimeImmutable
    {
        return $this->startedAt;
    }

    public function getCompletedAt(): ?\DateTimeImmutable
    {
        return $this->completedAt;
    }

    public function setCompletedAt(?\DateTimeImmutable $completedAt): static
    {
        $this->completedAt = $completedAt;
        return $this;
    }
}
