import { Controller } from '@hotwired/stimulus';
import { Modal } from 'bootstrap';

/*
* The following line makes this controller "lazy": it won't be downloaded until needed
* See https://symfony.com/bundles/StimulusBundle/current/index.html#lazy-stimulus-controllers
*/

/* stimulusFetch: 'lazy' */
export default class extends Controller {
    static targets = [
        'numero_processo', 'nome_parte', 'situacao', 'classe',
        'tabela', 'order', 'favorito', 'alert', 'alertMessage',
        'classe', 'totalProcessos', 'totalEmAndamento', 'totalAguardandoAto', 'totalBaixados'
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

    /*
     * Aplica os filtros de busca aos campos do formulário
     * E atualiza o conteúdo da tabela de resultados
     * Pega os filtros de busca atuais do formulário 
     */
    async atualizarTabela() {
        let filtros = this.getFiltros();
        let data = await this.fetchData('POST', filtros, '/busca-processos-filtrado');
        let tabelaHTML = this.geraTabelaHTML(data.processos, data.favoritos);
        this.tabelaTarget.innerHTML = tabelaHTML;
        this.atualizaPai(data.total_processos);



    }
    /**
     * executa uma requisição ao backend para buscar processos com base nos filtros atuais
     */
    async fetchData(METHOD = 'POST', BODY = null, URL) {

        try {
            const response = await fetch(URL, {
                method: METHOD,
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(BODY)
            });
            const data = await response.json();
            if (response.ok) {
                return data;
            } else {
                return Promise.reject(data.message);
            }
        } catch (error) {
            return Promise.reject(error);
        }
    }

    atualizaPai(totais) {

        console.log(totais)
        this.totalEmAndamentoTarget.textContent = totais.EM_ANDAMENTO ? totais.EM_ANDAMENTO : 0;
        this.totalAguardandoAtoTarget.textContent = totais.AGUARDANDO_ATO ? totais.AGUARDANDO_ATO : 0;
        this.totalBaixadosTarget.textContent = totais.BAIXADO ? totais.BAIXADO : 0;
        this.totalProcessosTarget.textContent = totais.PROCESSOS;


    }

    geraTabelaHTML(processos, favoritos) {
        let html = '';

        processos.forEach(processo => {



            let situacaoClass = 'badge-status';
            if (processo.situacao === 'EM_ANDAMENTO') {
                situacaoClass += ' andamento';
            } else if (processo.situacao === 'BAIXADO') {
                situacaoClass += ' baixado';
            } else if (processo.situacao === 'AGUARDANDO_ATO') {
                situacaoClass += ' aguardando';
            }
            const btnDetailHTML = `<button class="btn-detail" data-action="processo-detalhes#showDetalhes" data-id="\${processo.id}">
                                    <i class="bi bi-eye me-1"></i>
                                    Detalhes
                                </button>`;
            html += `<tr>
                        <td class="numero_processo">${processo.numero_processo}</td>
                        <td>${processo.partes}</td>
                        <td class="situacao"><span class="${situacaoClass}">● ${processo.situacao}</span></td>
                        <td>${processo.classe}</td>
                        <td>${processo.ultima_movimentacao ?? ''}</td>
                        <td>
                                                        <div class="d-flex align-items-center gap-2">
                                                            <button class="btn-detail" data-action="processo-detalhes#showDetalhes" data-id="${processo.id}">
                                                                <i class="bi bi-eye me-1"></i>
                                                                Detalhes
                                                            </button>

                                                            <button class="favorite ${favoritos.includes(processo.id) ? 'selected' : ''}" data-fav="0" aria-label="Alternar favorito" data-index-target="favorito" value="${processo.id}" data-action="click->index#setFavorito">
                                                                <i class="bi bi-star-fill"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                     </tr>`;
        });
        return html;
    }
    /**
     * Buscar filtros de busca atuais do formulário
     * @returns 
     */
    getFiltros() {
        return {
            numero_processo: this.numero_processoTarget.value,
            nome_parte: this.nome_parteTarget.value,
            situacao: this.situacaoTarget.value,
            order: this.orderTarget.value
        };

    }

    async setFavorito(event) {
        const button = event.currentTarget;
        const favoritoId = button.value;

        if (button.classList.contains('selected')) {
            var url = '/remover-favorito';
        } else {
            var url = '/salvar-favorito';
        }

        // Salvar favorito via requisição ao backend ou deletar favorito se já estiver marcado como favorito

        try {
            let response = await this.fetchData('POST', { 'favoritoId': favoritoId, usuario: 'Admin Admin' }, url);
            this.alertTarget.style.display = 'block';
            this.alertMessageTarget.textContent = response.message;
        } catch (error) {
            this.alertTarget.style.display = 'block';
            this.alertMessageTarget.textContent = 'Erro ao salvar ou remover favorito: ' + error;
        }

    }

    limpar() {
        this.numero_processoTarget.value = '';
        this.nome_parteTarget.value = '';
        this.situacaoTarget.value = '';
        this.orderTarget.value = '';
    }

}
