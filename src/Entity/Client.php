<?php

namespace App\Entity;

use App\Repository\ClientRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ClientRepository::class)]
#[ORM\Table(name: 'client')]
class Client extends Utilisateur
{
    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    private ?string $telephone = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $adresse = null;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    private ?string $typeLogement = null;

    #[ORM\OneToMany(mappedBy: 'client', targetEntity: Lieu::class, cascade: ['persist', 'remove'])]
    private Collection $lieux;

    #[ORM\OneToMany(mappedBy: 'client', targetEntity: Facture::class, cascade: ['persist', 'remove'])]
    private Collection $factures;

    #[ORM\OneToMany(mappedBy: 'client', targetEntity: Alerte::class, cascade: ['persist', 'remove'])]
    private Collection $alertes;

    #[ORM\OneToMany(mappedBy: 'client', targetEntity: Recommandation::class, cascade: ['persist', 'remove'])]
    private Collection $recommandations;

    #[ORM\OneToMany(mappedBy: 'client', targetEntity: Statistique::class, cascade: ['persist', 'remove'])]
    private Collection $statistiques;

    #[ORM\OneToMany(mappedBy: 'client', targetEntity: Analyse::class, cascade: ['persist', 'remove'])]
    private Collection $analyses;

    public function __construct()
    {
        parent::__construct();
        $this->lieux = new ArrayCollection();
        $this->factures = new ArrayCollection();
        $this->alertes = new ArrayCollection();
        $this->recommandations = new ArrayCollection();
        $this->statistiques = new ArrayCollection();
        $this->analyses = new ArrayCollection();
        $this->roles = ['ROLE_USER'];
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(?string $telephone): self
    {
        $this->telephone = $telephone;
        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(?string $adresse): self
    {
        $this->adresse = $adresse;
        return $this;
    }

    public function getTypeLogement(): ?string
    {
        return $this->typeLogement;
    }

    public function setTypeLogement(?string $typeLogement): self
    {
        $this->typeLogement = $typeLogement;
        return $this;
    }

    /**
     * @return Collection<int, Lieu>
     */
    public function getLieux(): Collection
    {
        return $this->lieux;
    }

    public function addLieu(Lieu $lieu): self
    {
        if (!$this->lieux->contains($lieu)) {
            $this->lieux[] = $lieu;
            $lieu->setClient($this);
        }
        return $this;
    }

    public function removeLieu(Lieu $lieu): self
    {
        if ($this->lieux->removeElement($lieu)) {
            if ($lieu->getClient() === $this) {
                $lieu->setClient(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Facture>
     */
    public function getFactures(): Collection
    {
        return $this->factures;
    }

    public function addFacture(Facture $facture): self
    {
        if (!$this->factures->contains($facture)) {
            $this->factures[] = $facture;
            $facture->setClient($this);
        }
        return $this;
    }

    public function removeFacture(Facture $facture): self
    {
        if ($this->factures->removeElement($facture)) {
            if ($facture->getClient() === $this) {
                $facture->setClient(null);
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
            $alerte->setClient($this);
        }
        return $this;
    }

    public function removeAlerte(Alerte $alerte): self
    {
        if ($this->alertes->removeElement($alerte)) {
            if ($alerte->getClient() === $this) {
                $alerte->setClient(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Alerte>
     */
    public function getAlertesNonLues(): Collection
    {
        return $this->alertes->filter(function(Alerte $alerte) {
            return !$alerte->isEstLue();
        });
    }

    /**
     * @return Collection<int, Recommandation>
     */
    public function getRecommandations(): Collection
    {
        return $this->recommandations;
    }

    public function addRecommandation(Recommandation $recommandation): self
    {
        if (!$this->recommandations->contains($recommandation)) {
            $this->recommandations[] = $recommandation;
            $recommandation->setClient($this);
        }
        return $this;
    }

    public function removeRecommandation(Recommandation $recommandation): self
    {
        if ($this->recommandations->removeElement($recommandation)) {
            if ($recommandation->getClient() === $this) {
                $recommandation->setClient(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Statistique>
     */
    public function getStatistiques(): Collection
    {
        return $this->statistiques;
    }

    public function addStatistique(Statistique $statistique): self
    {
        if (!$this->statistiques->contains($statistique)) {
            $this->statistiques[] = $statistique;
            $statistique->setClient($this);
        }
        return $this;
    }

    public function removeStatistique(Statistique $statistique): self
    {
        if ($this->statistiques->removeElement($statistique)) {
            if ($statistique->getClient() === $this) {
                $statistique->setClient(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Analyse>
     */
    public function getAnalyses(): Collection
    {
        return $this->analyses;
    }

    public function addAnalyse(Analyse $analyse): self
    {
        if (!$this->analyses->contains($analyse)) {
            $this->analyses[] = $analyse;
            $analyse->setClient($this);
        }
        return $this;
    }

    public function removeAnalyse(Analyse $analyse): self
    {
        if ($this->analyses->removeElement($analyse)) {
            if ($analyse->getClient() === $this) {
                $analyse->setClient(null);
            }
        }
        return $this;
    }
}
