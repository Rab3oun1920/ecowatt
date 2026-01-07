<?php

namespace App\Entity;

use App\Repository\ConsommationEnergieRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ConsommationEnergieRepository::class)]
#[ORM\Table(name: 'consommation_energie')]
class ConsommationEnergie
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Appareil::class, inversedBy: 'consommations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Appareil $appareil = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 3)]
    private ?string $consommation = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    private ?string $puissanceInstantanee = null;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $dateHeure = null;

    #[ORM\Column(type: 'integer', nullable: true)]
    private ?int $dureeMinutes = null;

    public function __construct()
    {
        $this->dateHeure = new \DateTime();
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

    public function getConsommation(): ?string
    {
        return $this->consommation;
    }

    public function setConsommation(string $consommation): self
    {
        $this->consommation = $consommation;
        return $this;
    }

    public function getPuissanceInstantanee(): ?string
    {
        return $this->puissanceInstantanee;
    }

    public function setPuissanceInstantanee(?string $puissanceInstantanee): self
    {
        $this->puissanceInstantanee = $puissanceInstantanee;
        return $this;
    }

    public function getDateHeure(): ?\DateTimeInterface
    {
        return $this->dateHeure;
    }

    public function setDateHeure(\DateTimeInterface $dateHeure): self
    {
        $this->dateHeure = $dateHeure;
        return $this;
    }

    public function getDureeMinutes(): ?int
    {
        return $this->dureeMinutes;
    }

    public function setDureeMinutes(?int $dureeMinutes): self
    {
        $this->dureeMinutes = $dureeMinutes;
        return $this;
    }
}
