<?php

namespace App\Entity;

use App\Repository\CrontabRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CrontabRepository::class)]
class Crontab
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $defaultUser = 'www-data';

    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $createdAt=null;

    #[ORM\Column(length: 100)]
    private ?string $cmdLine = null;

    #[ORM\Column(length: 100)]
    private ?string $logPath = null;

    #[ORM\Column(length: 100)]
    private ?string $timing = null;

    #[ORM\ManyToOne(inversedBy: 'crontabs')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Server $server = null;

    #[ORM\ManyToOne(inversedBy: 'crontabs')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Site $site = null;

    #[ORM\Column(length: 70)]
    private ?string $status = null;

    #[ORM\ManyToOne(inversedBy: 'crontabs')]
    private ?User $owner = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDefaultUser(): ?string
    {
        return $this->defaultUser;
    }

    public function setDefaultUser(?string $defaultUser): static
    {
        $this->defaultUser = $defaultUser;

        return $this;
    }

    public function getCmdLine(): ?string
    {
        return $this->cmdLine;
    }

    public function setCmdLine(?string $cmdLine): static
    {
        $this->cmdLine = $cmdLine;

        return $this;
    }

    public function getLogPath(): ?string
    {
        return $this->logPath;
    }

    public function setLogPath(?string $logPath): static
    {
        $this->logPath = $logPath;

        return $this;
    }

    public function getTiming(): ?string
    {
        return $this->timing;
    }

    public function setTiming(?string $timing): static
    {
        $this->timing = $timing;

        return $this;
    }

    public function getServer(): ?Server
    {
        return $this->server;
    }

    public function setServer(?Server $server): static
    {
        $this->server = $server;

        return $this;
    }

    public function getSite(): ?Site
    {
        return $this->site;
    }

    public function setSite(?Site $site): static
    {
        $this->site = $site;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getOwner(): ?User
    {
        return $this->owner;
    }

    public function setOwner(?User $owner): static
    {
        $this->owner = $owner;

        return $this;
    }
    
    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }
}
