import ShortLinkFieldtype from './components/ShortLinkFieldtype.vue';

Statamic.booting(() => {
    Statamic.$components.register('short_link-fieldtype', ShortLinkFieldtype);
});
