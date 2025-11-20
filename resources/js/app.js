/**
 * First we will load all of this project's JavaScript dependencies which
 * includes Vue and other libraries. It is a great starting point when
 * building robust, powerful web applications using Vue and Laravel.
 */

require('./bootstrap');

window.Vue = require('vue').default;

/**
 * The following block of code may be used to automatically register your
 * Vue components. It will recursively scan this directory for the Vue
 * components and automatically register them with their "basename".
 *
 * Eg. ./components/ExampleComponent.vue -> <example-component></example-component>
 */

// const files = require.context('./', true, /\.vue$/i)
// files.keys().map(key => Vue.component(key.split('/').pop().split('.')[0], files(key).default))

/*Vue.component('admin-user', require('../admin/js/components/AdminUser.vue').default);
Vue.component('company', require('../admin/js/components/Company.vue').default);
Vue.component('brand', require('../admin/js/components/Brand.vue').default);
Vue.component('branch', require('../admin/js/components/Branch.vue').default);*/
/**Inputfields component**/
/*Vue.component('input-fields', require('../admin/js/components/InputField/InputFields.vue').default);
Vue.component('input-field-button', require('../admin/js/components/InputField/InputField-Buttons').default);*/




/**
 * Next, we will create a fresh Vue application instance and attach it to
 * the page. Then, you may begin adding components to this application
 * or customize the JavaScript scaffolding to fit your unique needs.
 */

const app = new Vue({
    el: '#app',
});
