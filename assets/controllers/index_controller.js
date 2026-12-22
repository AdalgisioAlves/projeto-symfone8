import { Controller } from '@hotwired/stimulus';
import { Modal } from 'bootstrap';

/*
* The following line makes this controller "lazy": it won't be downloaded until needed
* See https://symfony.com/bundles/StimulusBundle/current/index.html#lazy-stimulus-controllers
*/

/* stimulusFetch: 'lazy' */
export default class extends Controller {
    static targets = [
        'numero_processo', 'nome_parte', 'situacao','numero', 'situacaoBadge', 'parte', 'classe', 'movimentacoesList',
        'tabela', 'order', 'favorito', 'alert', 'alertMessage', 'processoDetalhesModal', 'loading', 'error', 'errorText', 'content',
        'classe', 'partes', 'situacao_detalhe','distribuicao'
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


    setFavorito(event) {
        const button = event.currentTarget;
        const favoritoId = button.value;

        if (button.classList.contains('selected')) {
            var url = '/remover-favorito';
        } else {
            var url = '/salvar-favorito';
        }
        // Salvar favorito via requisição ao backend ou deletar favorito se já estiver marcado como favorito

        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ 'favoritoId': favoritoId, usuario: 'Admin Admin' })
        })
            .then(response => response.json())
            .then(data => {
                // Aqui você pode adicionar lógica para atualizar a interface do usuário se necessário
                if (data.success) {
                    this.alertTarget.style.display = 'block';
                    this.alertMessageTarget.textContent = data.message;
                } else {
                    this.alertTarget.style.display = 'block';
                    this.alertMessageTarget.textContent = data.message;
                }
            })
            .catch(error => {
                this.alertTarget.style.display = 'block';
                this.alertMessageTarget.textContent = 'Erro ao salvar ou remover favorito: ' + error;
            });

    }

    limpar() {
        this.numero_processoTarget.value = '';
        this.nome_parteTarget.value = '';
        this.situacaoTarget.value = '';
        this.orderTarget.value = '';
    }

}
