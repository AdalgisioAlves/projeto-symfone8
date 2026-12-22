import DataTable from 'datatables.net-dt';
import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    
    processTable() {
        const table = new DataTable('#processos-table', {
            paging: true,
            searching: true,
            ordering: true
        });
    }

    connect() {
        this.processTable();
    }
}   