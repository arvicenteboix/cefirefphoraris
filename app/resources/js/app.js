/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

import './bootstrap';
import './home';

import Toast from 'vue-toastification';
import 'vue-toastification/dist/index.css';
import VCalendar from 'v-calendar';

// FontAwesome (prebuilt CSS so Vite copies the webfonts automatically).
import '@fortawesome/fontawesome-free/css/all.css';

// jQuery (used by some legacy helpers and Bootstrap tooltips).
import $ from 'jquery';
window.$ = window.jQuery = $;

import Vue from 'vue';
window.Vue = Vue;

// Components whose kebab-case tag does not match the auto-registered
// PascalCase basename (or that clash with an Ajuda help component of the
// same basename). Registered explicitly, exactly like the original app.
import CentresComponent from './components/Centres/CentresComponent.vue';
import BuscahorariComponent from './components/BuscahorariComponent.vue';
import LinegrafComponent from './components/Reports/LinegrafComponent.vue';
import PiegrafComponent from './components/Reports/PiegrafComponent.vue';
import AfegirVacancesComponent from './components/Vacances/AfegirVacancesComponent.vue';
import FitxatgessumaComponent from './components/FitxatgessumaComponent.vue';
import EscriuiavissetmanaComponent from './components/avisos/EscriuiavissetmanaComponent.vue';

/**
 * Register every .vue component by its basename.
 *
 * `import.meta.glob` replaces the old webpack `require.context`. It is eager
 * so components are available immediately, but a single broken component no
 * longer aborts the whole boot (Vite isolates the import errors).
 */
const componentModules = import.meta.glob('./**/*.vue', { eager: true });

Object.keys(componentModules).forEach((path) => {
    const name = path.split('/').pop().split('.')[0];
    const component = componentModules[path].default || componentModules[path];
    if (component) {
        Vue.component(name, component);
    }
});

// Explicit kebab-case registrations (see imports above).
Vue.component('centres-component', CentresComponent);
Vue.component('buscahorari-component', BuscahorariComponent);
Vue.component('line-component', LinegrafComponent);
Vue.component('pie-component', PiegrafComponent);
Vue.component('afegirvacances-component', AfegirVacancesComponent);
Vue.component('fitxatgessuma-component', FitxatgessumaComponent);
Vue.component('escriuavissetmana-component', EscriuiavissetmanaComponent);

/**
 * Es dona d'alta el websocket (Pusher).
 *
 * La clau es llig de l'entorn (VITE_PUSHER_APP_KEY). Si no n'hi ha cap,
 * l'aplicació continua funcionant sense actualitzacions en temps real.
 */
const pusherKey = import.meta.env.VITE_PUSHER_APP_KEY;
const pusherCluster = import.meta.env.VITE_PUSHER_APP_CLUSTER || 'eu';

if (pusherKey && window.Pusher) {
    window.pusher = new window.Pusher(pusherKey, {
        cluster: pusherCluster,
        encrypted: true,
    });
    window.channel = window.pusher.subscribe('cefire');
} else {
    // Canal no-op perquè els components que fan channel.bind no fallen.
    window.pusher = null;
    window.channel = {
        bind: () => {},
        unbind: () => {},
        subscribe: () => {},
    };
}

Vue.use(VCalendar, {
    componentPrefix: 'v',
    screens: {
        tablet: '576px',
        este2: '1293px',
        este1: '1621px',
    }, // Use <vc-calendar /> instead of <v-calendar />
});

//L'error més comú que tens quan modifiques una cosa d'ací, no està funcionant npm run watch, o compila a npm run build

Vue.use(Toast, {
    transition: 'Vue-Toastification__bounce',
    maxToasts: 5,
    newestOnTop: true,
});

Vue.prototype.$eventBus = new Vue();

/**
 * Next, we will create a fresh Vue application instance and attach it to
 * the page. Then, you may begin adding components to this application
 * or customize the JavaScript scaffolding to fit your unique needs.
 */

// Only mount on pages that actually provide the #app root (dashboard,
// centres, ...). On the login/welcome pages there is no #app and mounting
// would run created() (and its /logat_id request) needlessly.
if (document.querySelector('#app')) {
    new Vue({
    el: '#app',
    data: {
        showMissatge: false,
        showModal: false,
        showavisdiasetmana: false,
        showModalInc: false,
        showPermisllarg: false,
        showCalendariguardies: false,
        // calendar: false,
        // horari: false,
        showEdita: false,
        view: 'principal',
        ajuda: '',
    },
    components: {
        /**
         * En funció del valor de la variable view es canviarà el component a mostrar
         */
        'calendar': {
            template: '<div><calendar-component/></div>'
        },
        'horari': {
            template: '<div><fitxar-component /></div>'
        },
        'horaritots': {
            template: '<div><horaris-component/></div>'
        },
        'buscaenhoraris': {
            template: '<div><buscahorari-component/></div>'
        },
        'principal': {
            template: '<div><avisos-component /></div>'
        },
        'centres': {
            template: '<div><centres-component :editable="true"/></div>'
        },
        'centresmeus': {
            template: '<div><centresmeus-component /></div>'
        },
        'report1': {
            template: '<div><report-component /></div>'
        },
        'controlass': {
            template: '<div><controlass-component /></div>'
        },
        'personals': {
            template: '<div><dadespersonals-component /></div>'
        },
        'configuracio': {
            template: '<div><configuracio-component /></div>'
        },
        'llistatpermisos': {
            template: '<div><llistatpermisos-component /></div>'
        },
        'ajuda': {
            template: '<div><ajuda-component /></div>',
        },
        'incidencies': {
            template: '<div><incidencies-component /></div>',
        },
        'compensacions': {
            template: '<div><llistatcompensacions-component /></div>',
        },
        'afegirvacances': {
            template: '<div><afegirvacances-component /></div>',
        },
        'fitxatgessuma': {
            template: '<div><fitxatgessuma-component /></div>',
        },
    },
    methods: {
        /**
         * Tenim diferents metodes per a obrir i tancar alguns modals
         */
        canvi() {
            this.horari = false;
            this.calendar = true;
        },
        tanca_avis() {
            this.showModal = false;
        },
        tanca_missatge() {
            this.showMissatge = false;
        },
        tanca_edita() {
            this.showEdita = false;
        },
        tanca_incidencia() {
            this.showModalInc = false;
        },
        tanca_avisdiasetmana() {
            this.showavisdiasetmana = false;
        },
        log() {
            axios.get('logat_id')
                .then((res) => {
                    console.log(res);
                    Vue.prototype.$user_id = res.data;
                })
                .catch((err) => {
                    console.error(err);
                });
        },
        ajuda_f() {
            this.ajuda = this.view;
            this.view = 'ajuda';
        },
        obre_avisdiasetmana() {
            this.showavisdiasetmana = true;
        },
        tanca_permisllarg() {
            this.showPermisllarg = false;
        },
        tanca_calendariguardies() {
            this.showCalendariguardies = false;
        },
    },
    created() {
        // Creem els elements que es van a escoltar pel bus
        this.$eventBus.$on('tanca-avis', this.tanca_avis);
        this.$eventBus.$on('tanca-incidencia', this.tanca_incidencia);
        this.$eventBus.$on('tanca-missatge', this.tanca_missatge);
        this.$eventBus.$on('tanca-edita', this.tanca_edita);
        this.$eventBus.$on('tanca-avisdiasetmana', this.tanca_avisdiasetmana);
        this.$eventBus.$on('obre-avisdiasetmana', this.obre_avisdiasetmana);
        this.$eventBus.$on('tanca-permisllarg', this.tanca_permisllarg);
        this.$eventBus.$on('tanca-calendariguardies', this.tanca_calendariguardies);

        this.log();
    },
    beforeDestroy() {
        this.$eventBus.$off('tanca-avis');
        this.$eventBus.$off('tanca-missatge');
        this.$eventBus.$off('tanca-edita');
        this.$eventBus.$off('tanca-incidencia');
        this.$eventBus.$off('tanca-avisdiasetmana');
        this.$eventBus.$off('tanca-permisllarg');
        this.$eventBus.$off('tanca_calendariguardies');
    },
    });
}
