<?php

namespace App\Entity;

use App\Repository\FavoritosRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: FavoritosRepository::class)]
class Favoritos
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $usuario = null;

    #[ORM\Column]
    private ?int $processo_id = null;
    
    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getUsuario(): ?string
    {
        return $this->usuario;
    }

    public function setUsuario(string $usuario): static
    {
        $this->usuario = $usuario;

        return $this;
    }

    public function getProcessoId(): ?int
    {
        return $this->processo_id;
    }

    public function setProcessoId(int $processo_id): static
    {
        $this->processo_id = $processo_id;

        return $this;
    }
}
