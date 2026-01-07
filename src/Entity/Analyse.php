<?php

namespace App\Entity;

use App\Repository\AnalyseRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AnalyseRepository::class)]
#[ORM\Table(name: 'analyse')]
class Analyse
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Client::class, inversedBy: 'analyses')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Client $client = null;

    #[ORM\Column(type: 'string', length: 50)]
    private ?string $typeAnalyse = null;

    #[ORM\Column(type: 'text')]
    private ?string $resultat = null;

    #[ORM\Column(type: 'decimal', precision: 5, scale: 2, nullable: true)]
    private ?string $score = null;

    #[ORM\Column(type: 'integer', options: ['default' => 0])]
    private int $recommandationsGenerees = 0;

    #[ORM\Column(type: 'integer', options: ['default' => 0])]
    private int $anomaliesDetectees = 0;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $dateAnalyse = null;

    public function __construct()
    {
        $this->dateAnalyse = new \DateTime();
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

    public function getTypeAnalyse(): ?string
    {
        return $this->typeAnalyse;
    }

    public function setTypeAnalyse(string $typeAnalyse): self
    {
        $this->typeAnalyse = $typeAnalyse;
        return $this;
    }

    public function getResultat(): ?string
    {
        return $this->resultat;
    }

    public function setResultat(string $resultat): self
    {
        $this->resultat = $resultat;
        return $this;
    }

    public function getScore(): ?string
    {
        return $this->score;
    }

    public function setScore(?string $score): self
    {
        $this->score = $score;
        return $this;
    }

    public function getRecommandationsGenerees(): int
    {
        return $this->recommandationsGenerees;
    }

    public function setRecommandationsGenerees(int $recommandationsGenerees): self
    {
        $this->recommandationsGenerees = $recommandationsGenerees;
        return $this;
    }

    public function getAnomaliesDetectees(): int
    {
        return $this->anomaliesDetectees;
    }

    public function setAnomaliesDetectees(int $anomaliesDetectees): self
    {
        $this->anomaliesDetectees = $anomaliesDetectees;
        return $this;
    }

    public function getDateAnalyse(): ?\DateTimeInterface
    {
        return $this->dateAnalyse;
    }

    public function setDateAnalyse(\DateTimeInterface $dateAnalyse): self
    {
        $this->dateAnalyse = $dateAnalyse;
        return $this;
    }

    public function getScoreBadge(): string
    {
        $score = (float) $this->score;
        if ($score >= 8) {
            return 'success';
        } elseif ($score >= 5) {
            return 'warning';
        } else {
            return 'danger';
        }
    }
}
