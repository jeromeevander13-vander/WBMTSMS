import './bootstrap';
import Alpine from 'alpinejs';
import intersect from '@alpinejs/intersect';

Alpine.plugin(intersect);

if (!window.Alpine) {
    window.Alpine = Alpine;
    Alpine.start();
}
