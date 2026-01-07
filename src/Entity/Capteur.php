<?php

namespace App\Entity;

use App\Repository\CapteurRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CapteurRepository::class)]
#[ORM\Table(name: 'capteur')]
class Capteur
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Lieu::class, inversedBy: 'capteurs')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Lieu $lieu = null;

    #[ORM\Column(type: 'string', length: 50)]
    private ?string $type = null;

    #[ORM\Column(type: 'string', length: 100, nullable: true)]
    private ?string $emplacement = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    private ?string $valeurActuelle = null;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    private ?string $unite = null;

    #[ORM\Column(type: 'string', length: 20)]
    private ?string $statut = 'actif';

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $dateInstallation = null;

    #[ORM\OneToMany(mappedBy: 'capteur', targetEntity: Appareil::class)]
    private Collection $appareils;

    public function __construct()
    {
        $this->dateInstallation = new \DateTime();
        $this->appareils = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }

    public function getEmplacement(): ?string
    {
        return $this->emplacement;
    }

    public function setEmplacement(?string $emplacement): self
    {
        $this->emplacement = $emplacement;
        return $this;
    }

    public function getValeurActuelle(): ?string
    {
        return $this->valeurActuelle;
    }

    public function setValeurActuelle(?string $valeurActuelle): self
    {
        $this->valeurActuelle = $valeurActuelle;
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

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): self
    {
        $this->statut = $statut;
        return $this;
    }

    public function getDateInstallation(): ?\DateTimeInterface
    {
        return $this->dateInstallation;
    }

    public function setDateInstallation(\DateTimeInterface $dateInstallation): self
    {
        $this->dateInstallation = $dateInstallation;
        return $this;
    }

    /**
     * @return Collection<int, Appareil>
     */
    public function getAppareils(): Collection
    {
        return $this->appareils;
    }

    public function addAppareil(Appareil $appareil): self
    {
        if (!$this->appareils->contains($appareil)) {
            $this->appareils[] = $appareil;
            $appareil->setCapteur($this);
        }
        return $this;
    }

    public function removeAppareil(Appareil $appareil): self
    {
        if ($this->appareils->removeElement($appareil)) {
            if ($appareil->getCapteur() === $this) {
                $appareil->setCapteur(null);
            }
        }
        return $this;
    }

    public function getStatutBadge(): string
    {
        return match($this->statut) {
            'actif' => 'success',
            'inactif' => 'secondary',
            'erreur' => 'danger',
            default => 'secondary',
        };
    }

    public function __toString(): string
    {
        return $this->type . ' - ' . ($this->emplacement ?? 'Non défini');
    }
}
