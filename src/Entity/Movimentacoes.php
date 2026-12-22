<?php

namespace App\Entity;

use App\Repository\MovimentacoesRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MovimentacoesRepository::class)]
class Movimentacoes
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $data_movimentacao = null;

    #[ORM\Column(length: 255)]
    private ?string $titulo = null;

    #[ORM\Column(length: 255)]
    private ?string $descricao = null;

    #[ORM\ManyToOne(targetEntity: Processos::class, inversedBy: 'movimentacoes')]
    #[ORM\JoinColumn(name: 'processo_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    private ?Processos $processo = null;

    public function getProcesso(): ?Processos
    {
        return $this->processo;
    }

    public function setProcesso(Processos $processo): static
    {
        $this->processo = $processo;

        return $this;
    }   
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDataMovimentacao(): ?string
    {
        //formata a data de movimentação para exibição
        return $this->data_movimentacao ? $this->data_movimentacao->format('d/m/Y H:i:s') : null;
    }

    public function setDataMovimentacao(\DateTime $data_movimentacao): static
    {
        $this->data_movimentacao = $data_movimentacao;

        return $this;
    }

    public function getTitulo(): ?string
    {
        return $this->titulo;
    }

    public function setTitulo(string $titulo): static
    {
        $this->titulo = $titulo;

        return $this;
    }

    public function getDescricao(): ?string
    {
        return $this->descricao;
    }

    public function setDescricao(string $descricao): static
    {
        $this->descricao = $descricao;

        return $this;
    }

     
}
