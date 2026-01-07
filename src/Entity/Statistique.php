<?php

namespace App\Entity;

use App\Repository\StatistiqueRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: StatistiqueRepository::class)]
#[ORM\Table(name: 'statistique')]
class Statistique
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Client::class, inversedBy: 'statistiques')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Client $client = null;

    #[ORM\ManyToOne(targetEntity: Lieu::class, inversedBy: 'statistiques')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Lieu $lieu = null;

    #[ORM\Column(type: 'string', length: 50)]
    private ?string $typeStat = null;

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $periodeDebut = null;

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $periodeFin = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private ?string $valeur = null;

    #[ORM\Column(type: 'string', length: 50, nullable: true)]
    private ?string $unite = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $details = null;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $dateCalcul = null;

    public function __construct()
    {
        $this->dateCalcul = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getClient(): ?Client
    {
        return $this->client;
    }

    public function setClient(?Client $client): self
    {
        $this->client = $client;
        return $this;
    }

    public function getLieu(): ?Lieu
    {
        return $this->lieu;
    }

    public function setLieu(?Lieu $lieu): self
    {
        $this->lieu = $lieu;
        return $this;
    }

    public function getTypeStat(): ?string
    {
        return $this->typeStat;
    }

    public function setTypeStat(string $typeStat): self
    {
        $this->typeStat = $typeStat;
        return $this;
    }

    public function getPeriodeDebut(): ?\DateTimeInterface
    {
        return $this->periodeDebut;
    }

    public function setPeriodeDebut(?\DateTimeInterface $periodeDebut): self
    {
        $this->periodeDebut = $periodeDebut;
        return $this;
    }

    public function getPeriodeFin(): ?\DateTimeInterface
    {
        return $this->periodeFin;
    }

    public function setPeriodeFin(?\DateTimeInterface $periodeFin): self
    {
        $this->periodeFin = $periodeFin;
        return $this;
    }

    public function getValeur(): ?string
    {
        return $this->valeur;
    }

    public function setValeur(string $valeur): self
    {
        $this->valeur = $valeur;
        return $this;
    }

    public function getUnite(): ?string
    {
        return $this->unite;
    }

    public function setUnite(?string $unite): self
    {
        $this->unite = $unite;
        return $this;
    }

    public function getDetails(): ?array
    {
        return $this->details;
    }

    public function setDetails(?array $details): self
    {
        $this->details = $details;
        return $this;
    }

    public function getDateCalcul(): ?\DateTimeInterface
    {
        return $this->dateCalcul;
    }

    public function setDateCalcul(\DateTimeInterface $dateCalcul): self
    {
        $this->dateCalcul = $dateCalcul;
        return $this;
    }
}
