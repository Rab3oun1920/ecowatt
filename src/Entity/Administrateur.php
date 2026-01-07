<?php

namespace App\Entity;

use App\Repository\AdministrateurRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AdministrateurRepository::class)]
#[ORM\Table(name: 'administrateur')]
class Administrateur extends Utilisateur
{
    #[ORM\Column(type: 'string', length: 50, nullable: true)]
    private ?string $niveauAcces = 'moderateur';

    #[ORM\Column(type: 'datetime', nullable: true)]
    private ?\DateTimeInterface $dateDerniereConnexion = null;

    public function __construct()
    {
        parent::__construct();
        $this->roles = ['ROLE_ADMIN', 'ROLE_USER'];
    }

    public function getNiveauAcces(): ?string
    {
        return $this->niveauAcces;
    }

    public function setNiveauAcces(?string $niveauAcces): self
    {
        $this->niveauAcces = $niveauAcces;
        return $this;
    }

    public function getDateDerniereConnexion(): ?\DateTimeInterface
    {
        return $this->dateDerniereConnexion;
    }

    public function setDateDerniereConnexion(?\DateTimeInterface $dateDerniereConnexion): self
    {
        $this->dateDerniereConnexion = $dateDerniereConnexion;
        return $this;
    }

    public function updateDerniereConnexion(): self
    {
        $this->dateDerniereConnexion = new \DateTime();
        return $this;
    }
}
