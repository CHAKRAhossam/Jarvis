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

    #[ORM\Column(length: 100)]
    private ?string $cmdLine = null;

    #[ORM\Column(length: 100)]
    private ?string $logPath = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $timing = null;

    #[ORM\ManyToOne(inversedBy: 'crontabs')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Server $server = null;

    #[ORM\ManyToOne(inversedBy: 'crontabs')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Site $site = null;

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

    public function getTiming(): ?\DateTimeInterface
    {
        return $this->timing;
    }

    public function setTiming(?\DateTimeInterface $timing): static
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
}
