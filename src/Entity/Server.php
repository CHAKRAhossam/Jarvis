<?php

namespace App\Entity;

use App\Repository\ServerRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ServerRepository::class)]
class Server
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 70)]
    private ?string $host = null;

    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $deleted_at = null;

    /**
     * @var Collection<int, Site>
     */
    #[ORM\OneToMany(targetEntity: Site::class, mappedBy: 'server')]
    private Collection $sites;

    /**
     * @var Collection<int, Crontab>
     */
    #[ORM\OneToMany(targetEntity: Crontab::class, mappedBy: 'server')]
    private Collection $crontabs;

    public function __construct()
    {
        $this->sites = new ArrayCollection();
        $this->crontabs = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getHost(): ?string
    {
        return $this->host;
    }

    public function setHost(string $host): static
    {
        $this->host = $host;

        return $this;
    }

    public function getDeletedAt(): ?\DateTimeInterface
    {
        return $this->deleted_at;
    }

    public function setDeletedAt(?\DateTimeInterface $deleted_at): static
    {
        $this->deleted_at = $deleted_at;

        return $this;
    }

    /**
     * @return Collection<int, Site>
     */
    public function getSites(): Collection
    {
        return $this->sites;
    }

    public function addSite(Site $site): static
    {
        if (!$this->sites->contains($site)) {
            $this->sites->add($site);
            $site->setServer($this);
        }

        return $this;
    }

    public function removeSite(Site $site): static
    {
        if ($this->sites->removeElement($site)) {
            // set the owning side to null (unless already changed)
            if ($site->getServer() === $this) {
                $site->setServer(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Crontab>
     */
    public function getCrontabs(): Collection
    {
        return $this->crontabs;
    }

    public function addCrontab(Crontab $crontab): static
    {
        if (!$this->crontabs->contains($crontab)) {
            $this->crontabs->add($crontab);
            $crontab->setServer($this);
        }

        return $this;
    }

    public function removeCrontab(Crontab $crontab): static
    {
        if ($this->crontabs->removeElement($crontab)) {
            // set the owning side to null (unless already changed)
            if ($crontab->getServer() === $this) {
                $crontab->setServer(null);
            }
        }

        return $this;
    }
}
