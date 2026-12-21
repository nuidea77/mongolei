import Alpine from 'alpinejs';
import editor from './admin/editor';
import { packForms } from './admin/packed-form';
import { i18nForm, imageField, imageList, tourForm, settingsForm, slugify } from './admin/components';

window.Alpine = Alpine;
window.slugify = slugify;

Alpine.data('editor', editor);
Alpine.data('i18nForm', i18nForm);
Alpine.data('imageField', imageField);
Alpine.data('imageList', imageList);
Alpine.data('tourForm', tourForm);
Alpine.data('settingsForm', settingsForm);

// confirm before deleting: <form data-confirm="...">
document.addEventListener('submit', (e) => {
    const msg = e.target.dataset?.confirm;
    if (msg && !confirm(msg)) {
        e.preventDefault();
        e.stopImmediatePropagation();
    }
}, true);

packForms();

Alpine.start();
