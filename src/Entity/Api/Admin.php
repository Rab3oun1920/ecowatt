<?php

namespace App\Entity\Api;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'api_admin')]
class Admin extends User
{
    #[ORM\Column(type: 'json')]
    private array $permissions = [];

    public function __construct()
    {
        parent::__construct();
        $this->setRoles(['ROLE_USER', 'ROLE_ADMIN']);
    }

    public function getPermissions(): array
    {
        return $this->permissions;
    }

    public function setPermissions(array $permissions): static
    {
        $this->permissions = $permissions;
        return $this;
    }
}
