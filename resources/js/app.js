import './bootstrap';
import Alpine from 'alpinejs';
import { registerServiceWorker } from './register-sw';
import { workshop } from './workshop';

window.Alpine = Alpine;
Alpine.data('workshop', workshop);

registerServiceWorker().then(() => {
    Alpine.start();
});
