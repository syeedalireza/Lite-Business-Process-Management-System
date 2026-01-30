<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\ApiProperty;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Patch;
use ApiPlatform\Metadata\Delete;
use App\Repository\ProcessRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ProcessRepository::class)]
#[ORM\Table(name: 'processes')]
#[ApiResource(
    operations: [
        new Get(),
        new GetCollection(),
        new Post(),
        new Patch(),
        new Delete(),
    ],
    normalizationContext: ['groups' => ['process:read']],
    denormalizationContext: ['groups' => ['process:write']],
    security: "is_granted('ROLE_USER')"
)]
class Process
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['process:read'])]
    #[ApiProperty(description: 'Process unique identifier')]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Groups(['process:read', 'process:write'])]
    #[ApiProperty(description: 'Process name', example: 'Leave Approval Workflow')]
    private ?string $name = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['process:read', 'process:write'])]
    private ?string $description = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Groups(['process:read', 'process:write'])]
    private ?string $bpmnXml = null;

    #[ORM\Column(length: 50)]
    #[Groups(['process:read', 'process:write'])]
    private string $status = 'draft';

    #[ORM\Column(length: 50, unique: true)]
    #[Assert\NotBlank]
    #[Groups(['process:read', 'process:write'])]
    #[ApiProperty(description: 'Unique process key identifier', example: 'leave_approval_v1')]
    private ?string $processKey = null;

    #[ORM\Column]
    #[Groups(['process:read', 'process:write'])]
    private int $version = 1;

    #[ORM\OneToMany(mappedBy: 'process', targetEntity: WorkflowInstance::class, cascade: ['remove'])]
    private Collection $instances;

    #[ORM\Column]
    #[Groups(['process:read'])]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column]
    #[Groups(['process:read'])]
    private ?\DateTimeImmutable $updatedAt = null;

    public function __construct()
    {
        $this->instances = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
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
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function getBpmnXml(): ?string
    {
        return $this->bpmnXml;
    }

    public function setBpmnXml(?string $bpmnXml): static
    {
        $this->bpmnXml = $bpmnXml;
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;
        $this->updatedAt = new \DateTimeImmutable();
        return $this;
    }

    public function getProcessKey(): ?string
    {
        return $this->processKey;
    }

    public function setProcessKey(string $processKey): static
    {
        $this->processKey = $processKey;
        return $this;
    }

    public function getVersion(): int
    {
        return $this->version;
    }

    public function setVersion(int $version): static
    {
        $this->version = $version;
        return $this;
    }

    public function getInstances(): Collection
    {
        return $this->instances;
    }

    public function addInstance(WorkflowInstance $instance): static
    {
        if (!$this->instances->contains($instance)) {
            $this->instances->add($instance);
            $instance->setProcess($this);
        }
        return $this;
    }

    public function removeInstance(WorkflowInstance $instance): static
    {
        if ($this->instances->removeElement($instance)) {
            if ($instance->getProcess() === $this) {
                $instance->setProcess(null);
            }
        }
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }
}
