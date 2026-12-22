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

    public function getDataInicio(): ?\DateTime
    {
        return $this->dataInicio;
    }

    public function setDataInicio(\DateTime $dataInicio): static
    {
        $this->dataInicio = $dataInicio;

        return $this;
    }

    // #Gera um array com as partes do processo (autor e réu) randomicamente
    // public function getPartes(): array
    // {

    //     $array_partes = [
    //         [
    //             'autor' => 'João Marcos',
    //             'reu' => 'Maria Silva'
    //         ],
    //         [
    //             'autor' => 'Pedro Santos',
    //             'reu' => 'Ana Costa'
    //         ],
    //         [
    //             'autor' => 'Carlos Lima',
    //             'reu' => 'Beatriz Rocha'
    //         ],
    //         [
    //             'autor' => 'Mariana Alves',
    //             'reu' => 'Oi Telefônica'
    //         ],
    //         [
    //             'autor' => 'Fernanda Pereira',
    //             'reu' => 'Lucas Martins'
    //         ],
    //         [
    //             'autor' => 'Gabriel Fernandes',
    //             'reu' => 'Vivo Telecom'
    //         ],
    //         [
    //             'autor' => 'Rafael Carvalho',
    //             'reu' => 'Camila Mendes'
    //         ],
    //         [
    //             'autor' => 'Thiago Gomes',
    //             'reu' => 'Claro Telecom'
    //         ],
    //         [
    //             'autor' => 'Daniela Costa',
    //             'reu' => 'Felipe Santos'
    //         ],
    //         [
    //             'autor' => 'Bruno Almeida',
    //             'reu' => 'Larissa Fernandes'
    //         ]


    //     ];

    //     return $array_partes[array_rand($array_partes)];
    // }

    // //Gera tipos de despachos conforme os tipos
    // public function getTiposDespachos(): array
    // {
    //     $tipos = [
    //         [
    //             'tipo' => 'Despacho',
    //             'descricao' => 'Proferido despacho'
    //         ],
    //         [
    //             'tipo' => 'Decisão',
    //             'descricao' => 'Proferida decisão'
    //         ],
    //         [
    //             'tipo' => 'Sentença',
    //             'descricao' => 'Proferida sentença'
    //         ],
    //         [
    //             'tipo' => 'Audiência',
    //             'descricao' => 'Realizada audiência'
    //         ],
    //         [
    //             'tipo' => 'Despacho Interlocutório',
    //             'descricao' => 'Proferido despacho interlocutório'
    //         ],
    //         [
    //             'tipo' => 'Juntada de documento',
    //             'descricao' => 'Documento juntado'
    //         ],
    //         [
    //             'tipo' => 'Arquivamento',
    //             'descricao' => 'Processo arquivado'
    //         ],
    //         [
    //             'tipo' => 'Expedição de mandado',
    //             'descricao' => 'Mandado expedido'
    //         ],
    //         [
    //             'tipo' => 'Trânsito em julgado',
    //             'descricao' => 'Processo transitado em julgado'
    //         ],
    //         [
    //             'tipo' => 'Conclusão ao juiz',
    //             'descricao' => 'Conclusão enviada ao juiz'
    //         ]

    //     ];
    //     return $tipos[array_rand($tipos)];
    // }

    // public function getClasse($id = null): array
    // {
    //     $classes = [
    //         ['id' => 1, 'nome' => 'Ação Cível Pública'],
    //         ['id' => 2, 'nome' => 'Mandado de segurança'],
    //         ['id' => 3, 'nome' => 'Execução Fiscal'],
    //         ['id' => 4, 'nome' => 'Procedimento Comum Cível'],
    //         ['id' => 5, 'nome' => 'Cobrança'],
    //         ['id' => 6, 'nome' => 'Ação de despejo'],
    //         ['id' => 7, 'nome' => 'Indenização por danos morais'],
    //         ['id' => 8, 'nome'  => 'Ação previdenciária'],
    //     ];

    //     if ($id !== null) {
    //         foreach ($classes as $classe) {
    //             if ($classe['id'] === $id) {
    //                 return $classe;
    //             }
    //         }   
    //     }
    //     return $classes[random_int(0,7)];
    // }

    public function gerarNumeroProcesso(): string
    {
        //padrão de numero de processo 0001234-56.2024.8.19.0001
        $data = date('Y');
        $numero = random_int(1, 999);
        return str_pad($numero, 7, '0', STR_PAD_LEFT) . '-' . random_int(10, 99) . '.' . $data . '.8.19.0001';
    }

    // public function getSituacao($id = null): array
    // {
    //     $situacoes = [
    //         ['id' => 1, 'nome' => 'Em andamento'],
    //         ['id' => 2, 'nome' => 'Concluído'],
    //         ['id' => 3, 'nome' => 'Arquivado'],
    //         ['id' => 4, 'nome' => 'Aguardando ato'],
    //         ['id' => 5, 'nome' => 'Baixado'],
    //         ['id' => 6, 'nome' => 'Arquivamento']      
    //     ];

    //     if ($id !== null) {
    //         foreach ($situacoes as $situacao) {
    //             if ($situacao['id'] === $id) {
    //                 return $situacao;
    //             }
    //         }   
    //     }
    //     return $situacoes[random_int(0,2)];
    // }
}
