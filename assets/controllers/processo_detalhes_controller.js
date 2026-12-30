import { Controller } from '@hotwired/stimulus';
import { Modal } from 'bootstrap';


/*
* The following line makes this controller "lazy": it won't be downloaded until needed
* See https://symfony.com/bundles/StimulusBundle/current/index.html#lazy-stimulus-controllers
*/

/* stimulusFetch: 'lazy' */
export default class extends Controller {
    static targets = [
        'loading', 'content', 'detalhe_numero_processo', 'situacaoBadge',
        'partes', 'classe', 'movimentacoesList','distribuicao', 'situacao_detalhes'
    ];
    initialize() {
        // Called once when the controller is first instantiated (per element)

        // Here you can initialize variables, create scoped callables for event
        // listeners, instantiate external libraries, etc.
        // this._fooBar = this.fooBar.bind(this)
    }

    connect() {
        // Called every time the controller is connected to the DOM
        // (on page load, when it's added to the DOM, moved in the DOM, etc.)

        // Here you can add event listeners on the element or target elements,
        // add or remove classes, attributes, dispatch custom events, etc.
        // this.fooTarget.addEventListener('click', this._fooBar)
    }

    // Add custom controller actions here
    // fooBar() { this.fooTarget.classList.toggle(this.bazClass) }

    disconnect() {
        // Called anytime its element is disconnected from the DOM
        // (on page change, when it's removed from or moved in the DOM, etc.)

        // Here you should remove all event listeners added in "connect()" 
        // this.fooTarget.removeEventListener('click', this._fooBar)
    }


    /**
     * Busca movimentações de um processo pelo ID
     * Abre modal com os detalhes do processo
     */

    showDetalhes(event) {
        const processoId = event.currentTarget.dataset.id;

        // Exibe o modal de detalhes do processo
        this.loadingTarget.classList.remove('d-none');
        const modal = Modal.getOrCreateInstance(document.getElementById('processoDetalhesModal'));
        modal.show();

        fetch(`/movimentacoes/${processoId}`)
            .then(response => response.json())
            .then(data => {


                const movimentacoes = data.movimentacoes;
                const processo = data.processo;
                let classe_css = 'badge-status';
                console.log(classe_css);
                 if (processo.situacao == 'Em andamento') {
                    classe_css += ' andamento';
                } else if (processo.situacao == 'Baixado') {
                    classe_css += ' baixado';
                } else if (processo.situacao == 'Aguardando ato') {
                    classe_css += ' aguardando';
                }
                

                let situacao_elemento = '<span class="' + classe_css + '"> ● ' + processo.situacao + '</span>';
               
                console.log(processo.situacao);

                this.loadingTarget.classList.add('d-none');
                // Preencher os detalhes do processo no modal
                this.detalhe_numero_processoTarget.textContent = processo.numero;
                this.situacaoBadgeTarget.innerHTML =  '<button class="favorite ' + (processo.favorito ? 'selected' : '') + ' " value="' + processo.processo_id + '" data-action="click->index#setFavorito"><i class="bi bi-star-fill"></i></button>';
                this.partesTarget.textContent = processo.parte;
                this.classeTarget.textContent = processo.classe;
                this.distribuicaoTarget.textContent = processo.data_distribuicao;
                this.situacao_detalhesTarget.innerHTML = situacao_elemento;
                this.contentTarget.classList.remove('d-none');
                this.movimentacoesListTarget.innerHTML = '';

                movimentacoes.forEach(movimentacao => {
                    const li = document.createElement('li');

                    for (const [classe, texto] of [
                        ['timeline-titulo', movimentacao.titulo],
                        ['timeline-data', movimentacao.data],
                        ['timeline-descricao', movimentacao.descricao],
                    ]) {
                        const elemento = document.createElement('span');
                        elemento.className = classe;
                        elemento.textContent = texto;
                        li.appendChild(elemento);
                    }

                    this.movimentacoesListTarget.appendChild(li);
                });

            })
            .catch(error => console.error('Erro ao buscar movimentações:', error));
    }
}
