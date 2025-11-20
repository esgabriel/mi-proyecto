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





/*Admin users*/
Vue.component('admin-users-table', require('./components/AdminUser/AdminUsersTable').default);
Vue.component('admin-users-edit', require('./components/AdminUser/AdminUsersEdit').default);
Vue.component('admin-users-buttons', require('./components/AdminUser/AdminUsersButtons').default);

/*Users*/
Vue.component('companies-users-table',require('./components/User/UsersTable').default);

/*Companies*/
Vue.component('companies-table', require('./components/Company/CompaniesTable.vue').default);
Vue.component('companies-edit-data', require('./components/Company/CompaniesEditData.vue').default);
Vue.component('companies-edit-integrations', require('./components/Company/CompaniesEditIntegrations.vue').default);
Vue.component('companies-table-buttons', require('./components/Company/CompaniesButtons.vue').default);

/**Brands**/
Vue.component('companies-brands-table', require('./components/Brand/BrandsTable').default);
Vue.component('companies-brands-image', require('./components/Brand/BrandsImage').default);
Vue.component('companies-brands-buttons', require('./components/Brand/BrandsButtons').default);

/**Branches**/
Vue.component('companies-branches-table', require('./components/Branch/BranchesTable').default);
Vue.component('companies-branches-buttons', require('./components/Branch/Branches-Buttons').default);
Vue.component('companies-branches-logo', require('./components/Branch/Branches-logo').default);

/** Dashboard components**/
Vue.component('dashboard-companies-table', require('./components/Dashboard/CompaniesTable').default);
Vue.component('dashboard-company-table-button', require('./components/Dashboard/Company-table-buttons').default);
Vue.component('dashboard-company-name-column', require('./components/Dashboard/Company-name-column').default);

/**Input fields component**/
Vue.component('companies-input-fields-table', require('./components/InputField/InputFieldsTable.vue').default);
Vue.component('companies-input-field-buttons', require('./components/InputField/InputField-Buttons').default);

/** Leads Table **/
Vue.component('companies-leads-table', require('./components/Lead/LeadsTable').default)
Vue.component('companies-leads-buttons', require('./components/Lead/Lead-Buttons').default)

/** Error Table **/
Vue.component('data-error-table', require('./components/DataSource/DataErrorTable').default)
Vue.component('data-error-table-button', require('./components/DataSource/DataerrorButton').default)
Vue.component('modaldataerror', require('./components/DataSource/ModalDataerror').default)
Vue.component('data-event-error', require('./components/DataSource/DataErrorEvent').default)

/** DataSourcDetail table **/
Vue.component('data-detail-table', require('./components/DataSource/DataSourceDetail').default)

/** Data Sources **/
Vue.component('data-source-table', require('./components/DataSource/DataSourcesTable').default)
Vue.component('data-source-table-buttons', require('./components/DataSource/DatasourceFieldButtons').default)
Vue.component('data-sources-registers-table', require('./components/DataSource/DataSourcesRegistersTable').default);

/** New Datasource Edit structure **/

Vue.component('data-source-edit-main', require('./components/DataSource/Edit/DataSourceEditMainComponent').default);
Vue.component('data-source-edit-general', require('./components/DataSource/Edit/DatasourceGeneralInfo').default);
Vue.component('data-source-edit-form', require('./components/DataSource/Edit/DataSourceForm').default);
Vue.component('data-source-aiwifi-integration', require('./components/DataSource/Edit/DataSourceEditAiWifi').default);
Vue.component('data-source-type-form-integration', require('./components/DataSource/Edit/DataSourceEditTyformIntegration').default);
Vue.component('data-source-notifications', require('./components/DataSource/Edit/DataSourceNotifications').default)
Vue.component('data-source-import', require('./components/DataSource/Edit/DataSourceImportComponent').default)
Vue.component('data-source-import-buttons', require('./components/DataSource/Edit/DataSourceImportButtonsComponent').default)

/*Log Registers*/
Vue.component('log-registers-table', require('./components/LogRegister/LogRegistersTable').default)
Vue.component('logs-table-buttons', require('./components/LogRegister/LogsFieldButtons').default)
Vue.component('log-registers-table-status', require('./components/LogRegister/StatusComponent').default)
Vue.component('log-registers-table-source', require('./components/LogRegister/SourceComponent').default)
/*Log Emails*/
Vue.component('log-emails-table', require('./components/LogEmails/LogEmailsTable').default)
Vue.component('log-emails-table-created', require('./components/LogEmails/CreatedComponent').default)
Vue.component('logs-email-buttons', require('./components/LogEmails/LogEmailButton.vue').default)
Vue.component('modalerror', require('./components/LogEmails/ModalLogEmail.vue').default)


/*Log Mailgun*/
Vue.component('log-mailgun-table', require('./components/LogMailgun/LogMailgunTable').default)
Vue.component('log-mailgun-table-events', require('./components/LogMailgun/EventsComponent.vue').default)
Vue.component('logs-mailgun-buttons', require('./components/LogMailgun/LogsMailgunButtons.vue').default)
Vue.component('modal', require('./components/LogMailgun/Modal.vue').default)


/** API **/
Vue.component('data-source-api', require('./components/DataSourceApi/DataSourceApi').default)

/** Email Campaign **/

Vue.component('email-campaign-emails-table', require('./components/EmailCampaigns/EmailsCampaignEmails').default);
Vue.component('email-campaign-table-buttons', require('./components/EmailCampaigns/EmailsCampaignsButtonsTable').default);
Vue.component('email-campaign-rules', require('./components/EmailCampaigns/Rules').default);
// =>> Email triggers
Vue.component('email-campaign-trigger-table', require('./components/EmailCampaigns/Trigger/Table').default);
Vue.component('email-campaign-trigger-edit', require('./components/EmailCampaigns/Trigger/Edit').default);

// =>> Email Manual
Vue.component('email-campaign-manual-table', require('./components/EmailCampaigns/manual/Table').default);
Vue.component('email-campaign-manual-edit', require('./components/EmailCampaigns/manual/Edit').default);
Vue.component('email-campaign-manuals', require('./components/EmailCampaigns/manuals').default);


// =>> Email Jobs
Vue.component('email-campaign-job-table', require('./components/EmailCampaigns/Job/Table').default);
Vue.component('email-campaign-job-edit', require('./components/EmailCampaigns/Job/Edit').default);
Vue.component('email-campaign-job-data-source', require('./components/EmailCampaigns/Job/DataSourceRelated').default);

Vue.component('email-campaign-programed-table', require('./components/EmailCampaigns/programed/Table').default);
Vue.component('email-campaign-programed-edit', require('./components/EmailCampaigns/programed/Edit').default);
Vue.component('email-campaign-programed-data-source', require('./components/EmailCampaigns/programed/DataSourceRelated').default);


/**
 * Next, we will create a fresh Vue application instance and attach it to
 * the page. Then, you may begin adding components to this application
 * or customize the JavaScript scaffolding to fit your unique needs.
 */

const app = new Vue({
    el: '#app',
});
