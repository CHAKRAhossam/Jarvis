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

    #[ORM\Column]
    private ?bool $www_data = null;

    #[ORM\Column(length: 100)]
    private ?string $cmd_line = null;

    #[ORM\Column(length: 100)]
    private ?string $log_path = null;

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

    public function isWwwData(): ?bool
    {
        return $this->www_data;
    }

    public function setWwwData(bool $www_data): static
    {
        $this->www_data = $www_data;

        return $this;
    }

    public function getCmdLine(): ?string
    {
        return $this->cmd_line;
    }

    public function setCmdLine(string $cmd_line): static
    {
        $this->cmd_line = $cmd_line;

        return $this;
    }

    public function getLogPath(): ?string
    {
        return $this->log_path;
    }

    public function setLogPath(string $log_path): static
    {
        $this->log_path = $log_path;

        return $this;
    }

    public function getTiming(): ?\DateTimeInterface
    {
        return $this->timing;
    }

    public function setTiming(\DateTimeInterface $timing): static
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
