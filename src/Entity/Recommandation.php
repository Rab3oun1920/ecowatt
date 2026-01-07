<?php

namespace App\Entity;

use App\Repository\RecommandationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: RecommandationRepository::class)]
#[ORM\Table(name: 'recommandation')]
class Recommandation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Client::class, inversedBy: 'recommandations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Client $client = null;

    #[ORM\Column(type: 'text')]
    private ?string $contenu = null;

    #[ORM\Column(type: 'string', length: 50)]
    private ?string $categorisation = null;

    #[ORM\Column(type: 'string', length: 20)]
    private ?string $priorite = 'moyenne';

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    private ?string $economieEstimee = null;

    #[ORM\Column(type: 'decimal', precision: 5, scale: 2, nullable: true)]
    private ?string $pourcentageEconomie = null;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $dateGeneration = null;

    #[ORM\Column(type: 'boolean')]
    private bool $estAppliquee = false;

    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $dateApplication = null;

    public function __construct()
    {
        $this->dateGeneration = new \DateTime();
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

    public function getContenu(): ?string
    {
        return $this->contenu;
    }

    public function setContenu(string $contenu): self
    {
        $this->contenu = $contenu;
        return $this;
    }

    public function getCategorisation(): ?string
    {
        return $this->categorisation;
    }

    public function setCategorisation(string $categorisation): self
    {
        $this->categorisation = $categorisation;
        return $this;
    }

    public function getPriorite(): ?string
    {
        return $this->priorite;
    }

    public function setPriorite(string $priorite): self
    {
        $this->priorite = $priorite;
        return $this;
    }

    public function getEconomieEstimee(): ?string
    {
        return $this->economieEstimee;
    }

    public function setEconomieEstimee(?string $economieEstimee): self
    {
        $this->economieEstimee = $economieEstimee;
        return $this;
    }

    public function getPourcentageEconomie(): ?string
    {
        return $this->pourcentageEconomie;
    }

    public function setPourcentageEconomie(?string $pourcentageEconomie): self
    {
        $this->pourcentageEconomie = $pourcentageEconomie;
        return $this;
    }

    public function getDateGeneration(): ?\DateTimeInterface
    {
        return $this->dateGeneration;
    }

    public function setDateGeneration(\DateTimeInterface $dateGeneration): self
    {
        $this->dateGeneration = $dateGeneration;
        return $this;
    }

    public function isEstAppliquee(): bool
    {
        return $this->estAppliquee;
    }

    public function setEstAppliquee(bool $estAppliquee): self
    {
        $this->estAppliquee = $estAppliquee;
        return $this;
    }

    public function getDateApplication(): ?\DateTimeInterface
    {
        return $this->dateApplication;
    }

    public function setDateApplication(?\DateTimeInterface $dateApplication): self
    {
        $this->dateApplication = $dateApplication;
        return $this;
    }

    public function getPrioriteBadge(): string
    {
        return match($this->priorite) {
            'haute' => 'danger',
            'moyenne' => 'warning',
            'basse' => 'info',
            default => 'secondary',
        };
    }

    public function getCategorieIcon(): string
    {
        return match($this->categorisation) {
            'economie' => 'bi-piggy-bank',
            'ecologie' => 'bi-tree',
            'confort' => 'bi-heart',
            'maintenance' => 'bi-tools',
            'securite' => 'bi-shield-check',
            default => 'bi-lightbulb',
        };
    }
}
