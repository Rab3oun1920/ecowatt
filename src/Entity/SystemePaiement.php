<?php

namespace App\Entity;

use App\Repository\SystemePaiementRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SystemePaiementRepository::class)]
#[ORM\Table(name: 'systeme_paiement')]
class SystemePaiement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Facture::class, inversedBy: 'paiements')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Facture $facture = null;

    #[ORM\Column(type: 'string', length: 50)]
    private ?string $moyenPaiement = null;

    #[ORM\Column(type: 'string', length: 20)]
    private ?string $statutPaiement = 'en_cours';

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $dateTransaction = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private ?string $montant = null;

    #[ORM\Column(type: 'string', length: 100, unique: true, nullable: true)]
    private ?string $referenceTransaction = null;

    #[ORM\Column(type: 'json', nullable: true)]
    private ?array $detailsTransaction = null;

    public function __construct()
    {
        $this->dateTransaction = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFacture(): ?Facture
    {
        return $this->facture;
    }

    public function setFacture(?Facture $facture): self
    {
        $this->facture = $facture;
        return $this;
    }

    public function getMoyenPaiement(): ?string
    {
        return $this->moyenPaiement;
    }

    public function setMoyenPaiement(string $moyenPaiement): self
    {
        $this->moyenPaiement = $moyenPaiement;
        return $this;
    }

    public function getStatutPaiement(): ?string
    {
        return $this->statutPaiement;
    }

    public function setStatutPaiement(string $statutPaiement): self
    {
        $this->statutPaiement = $statutPaiement;
        return $this;
    }

    public function getDateTransaction(): ?\DateTimeInterface
    {
        return $this->dateTransaction;
    }

    public function setDateTransaction(\DateTimeInterface $dateTransaction): self
    {
        $this->dateTransaction = $dateTransaction;
        return $this;
    }

    public function getMontant(): ?string
    {
        return $this->montant;
    }

    public function setMontant(string $montant): self
    {
        $this->montant = $montant;
        return $this;
    }

    public function getReferenceTransaction(): ?string
    {
        return $this->referenceTransaction;
    }

    public function setReferenceTransaction(?string $referenceTransaction): self
    {
        $this->referenceTransaction = $referenceTransaction;
        return $this;
    }

    public function getDetailsTransaction(): ?array
    {
        return $this->detailsTransaction;
    }

    public function setDetailsTransaction(?array $detailsTransaction): self
    {
        $this->detailsTransaction = $detailsTransaction;
        return $this;
    }

    public function getStatutBadge(): string
    {
        return match($this->statutPaiement) {
            'valide' => 'success',
            'en_cours' => 'warning',
            'refuse' => 'danger',
            'annule' => 'secondary',
            default => 'secondary',
        };
    }
}
