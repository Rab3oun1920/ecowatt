<?php

namespace App\Entity;

use App\Repository\HistoriqueRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: HistoriqueRepository::class)]
#[ORM\Table(name: 'historique')]
class Historique
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Appareil::class, inversedBy: 'historiques')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Appareil $appareil = null;

    #[ORM\Column(type: 'string', length: 255)]
    private ?string $action = null;

    #[ORM\Column(type: 'string', length: 100, nullable: true)]
    private ?string $valeurAvant = null;

    #[ORM\Column(type: 'string', length: 100, nullable: true)]
    private ?string $valeurApres = null;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $dateAction = null;

    #[ORM\ManyToOne(targetEntity: Utilisateur::class)]
    #[ORM\JoinColumn(nullable: true)]
    private ?Utilisateur $utilisateur = null;

    public function __construct()
    {
        $this->dateAction = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getAppareil(): ?Appareil
    {
        return $this->appareil;
    }

    public function setAppareil(?Appareil $appareil): self
    {
        $this->appareil = $appareil;
        return $this;
    }

    public function getAction(): ?string
    {
        return $this->action;
    }

    public function setAction(string $action): self
    {
        $this->action = $action;
        return $this;
    }

    public function getValeurAvant(): ?string
    {
        return $this->valeurAvant;
    }

    public function setValeurAvant(?string $valeurAvant): self
    {
        $this->valeurAvant = $valeurAvant;
        return $this;
    }

    public function getValeurApres(): ?string
    {
        return $this->valeurApres;
    }

    public function setValeurApres(?string $valeurApres): self
    {
        $this->valeurApres = $valeurApres;
        return $this;
    }

    public function getDateAction(): ?\DateTimeInterface
    {
        return $this->dateAction;
    }

    public function setDateAction(\DateTimeInterface $dateAction): self
    {
        $this->dateAction = $dateAction;
        return $this;
    }

    public function getUtilisateur(): ?Utilisateur
    {
        return $this->utilisateur;
    }

    public function setUtilisateur(?Utilisateur $utilisateur): self
    {
        $this->utilisateur = $utilisateur;
        return $this;
    }
}
