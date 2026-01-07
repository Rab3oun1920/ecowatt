<?php

namespace App\Entity;

use App\Repository\ProgrammationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProgrammationRepository::class)]
#[ORM\Table(name: 'programmation')]
class Programmation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Appareil::class, inversedBy: 'programmations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Appareil $appareil = null;

    #[ORM\Column(type: 'string', length: 100)]
    private ?string $nom = null;

    #[ORM\Column(type: 'time')]
    private ?\DateTimeInterface $heureDebut = null;

    #[ORM\Column(type: 'time')]
    private ?\DateTimeInterface $heureFin = null;

    #[ORM\Column(type: 'json')]
    private array $joursSemaine = [];

    #[ORM\Column(type: 'string', length: 20)]
    private ?string $action = null;

    #[ORM\Column(type: 'boolean')]
    private bool $estActif = true;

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

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getHeureDebut(): ?\DateTimeInterface
    {
        return $this->heureDebut;
    }

    public function setHeureDebut(\DateTimeInterface $heureDebut): self
    {
        $this->heureDebut = $heureDebut;
        return $this;
    }

    public function getHeureFin(): ?\DateTimeInterface
    {
        return $this->heureFin;
    }

    public function setHeureFin(\DateTimeInterface $heureFin): self
    {
        $this->heureFin = $heureFin;
        return $this;
    }

    public function getJoursSemaine(): array
    {
        return $this->joursSemaine;
    }

    public function setJoursSemaine(array $joursSemaine): self
    {
        $this->joursSemaine = $joursSemaine;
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

    public function isEstActif(): bool
    {
        return $this->estActif;
    }

    public function setEstActif(bool $estActif): self
    {
        $this->estActif = $estActif;
        return $this;
    }

    public function getJoursSemaineFormatted(): string
    {
        $jours = ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
        $result = [];
        foreach ($this->joursSemaine as $jour) {
            if (isset($jours[$jour - 1])) {
                $result[] = $jours[$jour - 1];
            }
        }
        return implode(', ', $result);
    }

    public function __toString(): string
    {
        return $this->nom ?? '';
    }
}
