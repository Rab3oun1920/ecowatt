<?php

namespace App\Entity;

use App\Repository\AppareilRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AppareilRepository::class)]
#[ORM\Table(name: 'appareil')]
class Appareil
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Lieu::class, inversedBy: 'appareils')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Lieu $lieu = null;

    #[ORM\ManyToOne(targetEntity: Capteur::class, inversedBy: 'appareils')]
    #[ORM\JoinColumn(nullable: true)]
    private ?Capteur $capteur = null;

    #[ORM\Column(type: 'string', length: 100)]
    private ?string $nom = null;

    #[ORM\Column(type: 'string', length: 50)]
    private ?string $type = null;

    #[ORM\Column(type: 'string', length: 20)]
    private ?string $statut = 'eteint';

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    private ?string $consommationHoraire = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, nullable: true)]
    private ?string $puissance = null;

    #[ORM\Column(type: 'string', length: 100, nullable: true)]
    private ?string $localisation = null;

    #[ORM\Column(type: 'boolean')]
    private bool $estProgrammable = false;

    #[ORM\OneToMany(mappedBy: 'appareil', targetEntity: ConsommationEnergie::class, cascade: ['persist', 'remove'])]
    private Collection $consommations;

    #[ORM\OneToMany(mappedBy: 'appareil', targetEntity: Historique::class, cascade: ['persist', 'remove'])]
    private Collection $historiques;

    #[ORM\OneToMany(mappedBy: 'appareil', targetEntity: Programmation::class, cascade: ['persist', 'remove'])]
    private Collection $programmations;

    #[ORM\OneToMany(mappedBy: 'appareil', targetEntity: Alerte::class)]
    private Collection $alertes;

    public function __construct()
    {
        $this->consommations = new ArrayCollection();
        $this->historiques = new ArrayCollection();
        $this->programmations = new ArrayCollection();
        $this->alertes = new ArrayCollection();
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

    public function getCapteur(): ?Capteur
    {
        return $this->capteur;
    }

    public function setCapteur(?Capteur $capteur): self
    {
        $this->capteur = $capteur;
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

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): self
    {
        $this->type = $type;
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

    public function getConsommationHoraire(): ?string
    {
        return $this->consommationHoraire;
    }

    public function setConsommationHoraire(?string $consommationHoraire): self
    {
        $this->consommationHoraire = $consommationHoraire;
        return $this;
    }

    public function getPuissance(): ?string
    {
        return $this->puissance;
    }

    public function setPuissance(?string $puissance): self
    {
        $this->puissance = $puissance;
        return $this;
    }

    public function getLocalisation(): ?string
    {
        return $this->localisation;
    }

    public function setLocalisation(?string $localisation): self
    {
        $this->localisation = $localisation;
        return $this;
    }

    public function isEstProgrammable(): bool
    {
        return $this->estProgrammable;
    }

    public function setEstProgrammable(bool $estProgrammable): self
    {
        $this->estProgrammable = $estProgrammable;
        return $this;
    }

    /**
     * @return Collection<int, ConsommationEnergie>
     */
    public function getConsommations(): Collection
    {
        return $this->consommations;
    }

    public function addConsommation(ConsommationEnergie $consommation): self
    {
        if (!$this->consommations->contains($consommation)) {
            $this->consommations[] = $consommation;
            $consommation->setAppareil($this);
        }
        return $this;
    }

    public function removeConsommation(ConsommationEnergie $consommation): self
    {
        if ($this->consommations->removeElement($consommation)) {
            if ($consommation->getAppareil() === $this) {
                $consommation->setAppareil(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Historique>
     */
    public function getHistoriques(): Collection
    {
        return $this->historiques;
    }

    public function addHistorique(Historique $historique): self
    {
        if (!$this->historiques->contains($historique)) {
            $this->historiques[] = $historique;
            $historique->setAppareil($this);
        }
        return $this;
    }

    public function removeHistorique(Historique $historique): self
    {
        if ($this->historiques->removeElement($historique)) {
            if ($historique->getAppareil() === $this) {
                $historique->setAppareil(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Programmation>
     */
    public function getProgrammations(): Collection
    {
        return $this->programmations;
    }

    public function addProgrammation(Programmation $programmation): self
    {
        if (!$this->programmations->contains($programmation)) {
            $this->programmations[] = $programmation;
            $programmation->setAppareil($this);
        }
        return $this;
    }

    public function removeProgrammation(Programmation $programmation): self
    {
        if ($this->programmations->removeElement($programmation)) {
            if ($programmation->getAppareil() === $this) {
                $programmation->setAppareil(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Alerte>
     */
    public function getAlertes(): Collection
    {
        return $this->alertes;
    }

    public function addAlerte(Alerte $alerte): self
    {
        if (!$this->alertes->contains($alerte)) {
            $this->alertes[] = $alerte;
            $alerte->setAppareil($this);
        }
        return $this;
    }

    public function removeAlerte(Alerte $alerte): self
    {
        if ($this->alertes->removeElement($alerte)) {
            if ($alerte->getAppareil() === $this) {
                $alerte->setAppareil(null);
            }
        }
        return $this;
    }

    public function getStatutBadge(): string
    {
        return match($this->statut) {
            'allume' => 'success',
            'eteint' => 'secondary',
            'veille' => 'warning',
            'hors_ligne' => 'danger',
            default => 'secondary',
        };
    }

    public function getIconByType(): string
    {
        return match($this->type) {
            'climatisation' => 'bi-snow',
            'chauffage' => 'bi-fire',
            'eclairage' => 'bi-lightbulb',
            'electromenager' => 'bi-lightning-charge',
            'multimedia' => 'bi-tv',
            default => 'bi-cpu',
        };
    }

    public function __toString(): string
    {
        return $this->nom ?? '';
    }
}
