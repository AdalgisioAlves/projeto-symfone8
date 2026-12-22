import { startStimulusApp } from '@symfony/stimulus-bundle';
import index from './controllers/index_controller.js';
import processoDetalhes from './controllers/processo_detalhes_controller.js';

const app = startStimulusApp();
app.register('index', index);
app.register('processo-detalhes', processoDetalhes);
