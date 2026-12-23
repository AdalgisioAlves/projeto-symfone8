<?php

namespace App\Entity;

use App\Enum\SituacoesEnum;
use App\Enum\ClassesEnum;
use App\Repository\ProcessosRepository;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\Collection;
use Doctrine\Common\Collections\ArrayCollection;

#[ORM\Entity(repositoryClass: ProcessosRepository::class)]
class Processos
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 25)]
    private ?string $processo = null;

    #[ORM\Column(length: 255)]
    private ?string $autor = null;

    #[ORM\Column(length: 255)]
    private ?string $reu = null;

    #[ORM\Column(length: 255, enumType: ClassesEnum::class)]
    private ?ClassesEnum $classe = null;

    #[ORM\Column(length: 255, enumType: SituacoesEnum::class)]
    private ?SituacoesEnum $situacao = null;

    #[ORM\Column]
    private ?\DateTime $dataInicio = null;    
    
    #[ORM\OneToMany(targetEntity: Movimentacoes::class, mappedBy: 'processo')]
    private Collection $movimentacoes;

    public function __construct()
    {
        $this->movimentacoes = new ArrayCollection();
    }

    public function getMovimentacoes(): iterable
    {
        return $this->movimentacoes;
    }

    public function addMovimentacao(Movimentacoes $movimentacao): static
    {
        $this->movimentacoes[] = $movimentacao;

        return $this;
    }
    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getProcesso(): ?string
    {
        return $this->processo;
    }

    public function setProcesso(string $processo): static
    {
        $this->processo = $processo;

        return $this;
    }

    public function getAutor(): ?string
    {
        return $this->autor;
    }

    public function setAutor(string $autor): static
    {
        $this->autor = $autor;

        return $this;
    }

    public function getReu(): ?string
    {
        return $this->reu;
    }

    public function setReu(string $reu): static
    {
        $this->reu = $reu;

        return $this;
    }

    public function getClasse(): ?ClassesEnum
    {
        return $this->classe;
    }

    public function setClasse(ClassesEnum $classe): static
    {
        $this->classe = $classe;

        return $this;
    }

    public function getSituacao(): ?SituacoesEnum
    {
        return $this->situacao;
    }

    public function setSituacao(SituacoesEnum $situacao): static
    {
        $this->situacao = $situacao;

        return $this;
    }

    public function getDataInicio(): ?string
    {   
        //formata data de inicio para o formato 'd/m/Y'
        $data = $this->dataInicio ? $this->dataInicio->format('d/m/Y') : null;
        return $data;
    }

    public function setDataInicio(\DateTime $dataInicio): static
    {
        $this->dataInicio = $dataInicio;

        return $this;
    }

    public function gerarNumeroProcesso(): string
    {
        //padrão de numero de processo 0001234-56.2024.8.19.0001
        $data = date('Y');
        $numero = random_int(1, 999);
        return str_pad($numero, 7, '0', STR_PAD_LEFT) . '-' . random_int(10, 99) . '.' . $data . '.8.19.0001';
    }

    
   
}
