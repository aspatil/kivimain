<template>
  <b-row>
    <b-col sm="12">
      <template #overlay>
              <overlay-message addon_type="pro"></overlay-message>
      </template>
      <b-card class="p-0 shadow" body-class="p-0" header-tag="header" footer-tag="footer">
        <template v-slot:header>
          <b-row class="align-items-center">
            <b-col sm="12" md="8" lg="8">
              <h3 class="mb-0">{{ formTranslation.healthians_packages.healthians_bookings_list }}</h3>
            </b-col>
            <b-col sm="12" md="4" lg="4">
              <div class="d-flex justify-content-end">
                <button type="button" class="btn btn-sm btn-primary" @click="$router.go(-1);">
                  <i class="fa fa-angle-double-left"></i> {{ formTranslation.common.back }}
                </button>

                <router-link 
                    v-if="getUserRole() === 'patient'"
                    class="btn btn-sm btn-primary"
                    :to="{ name: 'packages' }">
                  <i class="fa fa-plus"></i> {{formTranslation.healthians_packages.new_booking}}
                </router-link>

                <!-- <button v-if="addEncounterButton && kcCheckPermission('patient_encounter_add')"
                  class="btn btn-sm btn-primary" @click="handleEncounterForm({})"
                  :to="{ name: 'patient-encounter.create', params: { patient_id: patientEncountersRequest.login_id } }">
                  <i v-if="!visible" class="fa fa-plus"></i> <i v-else class="fa fa-minus"></i>
                  {{ (visible ? formTranslation.encounter_dashboard.close_form :
                    formTranslation.healthians_packages.new_booking) }}
                </button> -->

              </div>
            </b-col>
          </b-row>
        </template>
        <!-- <b-collapse id="encounterDataForm" :visible="showAddForm" v-if="showAddForm && !isEncounterTemp">
          <Create :encounterId="encounterId" @getPatientEncountersData="getPatientEncountersData"
            @closeEncounterForm="closeEncounterForm" :patientField="patientField" :clinicField="clinicField" />
        </b-collapse>
        <b-collapse :visible="showEditForm" role="tabpanel" v-if="showEditForm && encounterId">
          <Create v-if="encounterId" :encounterId="encounterId" @getPatientEncountersData="getPatientEncountersData"
            @closeEncounterForm="closeEncounterForm" :patientField="patientField" />
        </b-collapse> -->
        <!-- <ModalPopup v-if="showAddTemplateForm" modalId="create-encounter-template" modalSize="md"
          :openModal="showAddTemplateForm" :modalTitle="formTranslation.common.add_encounter_template"
          @closeModal="closeEncounterTemplateForm()">
          <div class="form-group">
            <label for="template_name" class="form-control-label"> {{ formTranslation.encounter_dashboard.template_name
            }}<span class="text-danger">*</span></label>
            <input class="form-control" id="template_name" v-model="encounter_template.name"
              :placeholder="formTranslation.encounter_dashboard.template_name_placeholder">
            <div v-if="formSubmitted && (!$v.encounter_template.name.required)" class="invalid-feedback">
              {{ formTranslation.patient_bill.encounter_template_name_required }}. </div>
          </div>
          <div class="d-flex justify-content-end">
            <button class="btn btn-outline-primary" @click="closeEncounterTemplateForm()">
              {{ formTranslation.common.cancel }}
            </button>
          </div>
        </ModalPopup> -->
        <ModalPopup v-if="RescheduleModal" modalId="bill-details-modal" modalSize="lg" :openModal="RescheduleModal"
          :modalTitle="formTranslation.healthians_packages.reschedule_booking_lbl" @closeModal="RescheduleModal = false">
          <RescheduleModal :bookingID="bookingID" :postalCode="postalCode" :clinic_extra="clinic_extra"
            @onBillCancel="RescheduleModal = false;" />
        </ModalPopup>
        <ModalPopup v-if="BookingStatusModal" modalId="bill-details-modal" modalSize="lg" :openModal="BookingStatusModal"
          :modalTitle="formTranslation.healthians_packages.booking_status_lbl" @closeModal="BookingStatusModal = false">
          <BookingStatusModal :bookingID="bookingID" :clinic_extra="clinic_extra"
            @onBillCancel="BookingStatusModal = false;" />
        </ModalPopup>
        <ModalPopup v-if="CustomerReportModal" modalId="bill-details-modal" modalSize="lg" :openModal="CustomerReportModal"
          :modalTitle="formTranslation.healthians_packages.customer_report_lbl" @closeModal="CustomerReportModal = false">
          <CustomerReportModal :bookingID="bookingID" :clinic_extra="clinic_extra"
            @onBillCancel="CustomerReportModal = false;" />
        </ModalPopup>
        <b-row>
          <b-col sm="12" md="12" lg="12">
            <div v-show="pageLoader" class="page-loader-section">
              <loader-component-2></loader-component-2>
            </div>
            <div class="mb-0">
              <vue-good-table ref="dataTable" :columns="patientBookingList.column" :rows="patientBookingList.data"
                :search-options="{
                  enabled: true,
                  placeholder: formTranslation.common.search_encounter_field_data_global_placeholder,
                }" mode="remote" styleClass="vgt-table striped" @on-sort-change="onSortChange"
                @on-column-filter="onColumnFilter" @on-page-change="onPageChange" @on-per-page-change="onPerPageChange"
                :totalRows="totalRows" :pagination-options="{
                  enabled: true,
                  mode: 'pages',
                }" @on-search="globalFilter"
                compactMode>
                <div slot="emptystate" class="text-danger text-center">
                  {{ formTranslation.common.no_data_found }}
                </div>
                <template slot="column-filter" slot-scope="{ column, updateFilters }">
                  <div v-if="column.field === 'encounter_date'" class="d-flex justify-content-start align-items-center">
                    <vc-date-picker id="appointmentDate" title-position="left"
                      @input="(value) => updateFilters(column, serverParams.columnFilters.encounter_date)"
                      v-model="serverParams.columnFilters.encounter_date" :popover="{ visibility: 'click' }" is-expanded
                      mode='range'>
                      <template v-slot="{ inputValue }">
                        <input :value="inputValue" class="form-control-sm"
                          :placeholder="formTranslation.appointments.plh_date" style="border: #fff" />
                      </template>
                    </vc-date-picker>
                    <span class="form-control-sm"
                      @click="updateFilters(column, serverParams.columnFilters.encounter_date = '')">X</span>
                  </div>
                </template>
                <template slot="table-row" slot-scope="props">
                  <div v-if="props.column.field == 'encounter_date'">
                    {{ props.row.encounter_date }}
                  </div>
                  <div v-else-if="props.column.field == 'patient_id'">
                    {{ props.row.patient_name }}
                  </div>
                  <div v-else-if="props.column.field == 'payment_status'">
                    <span class="badge badge-danger" v-if="props.row.payment_status == 'unpaid'"> {{ formTranslation.appointments.unpaid }} </span>
                    <span class="badge badge-success" v-if="props.row.payment_status == 'paid'"> {{ formTranslation.appointments.paid }} </span>
                  </div>
                  <div v-else-if="props.column.field == 'status'">
                    <span class="badge badge-danger" v-if="props.row.status == '0'"> {{ formTranslation.appointments.cancelled }} </span>
                    <span class="badge badge-success" v-if="props.row.status == '1'"> {{ formTranslation.appointments.booked }} </span>
                  </div>
                  <div class="btn-group" v-else-if="props.column.field == 'actions' && props.row.last_row !== 'yes'">
                    <button v-if="(getUserRole() === 'administrator' || getUserRole() === 'patient') && props.row.payment_status === 'unpaid' && props.row.checkout_url !== ''" v-b-tooltip.hover :title="formTranslation.widget_setting.pay"
                      @click.prevent="openCheckoutUrlInNewTab(props.row.checkout_url)"
                      class="btn btn-sm btn-outline-primary">
                      <i class="fas fa-money-check-alt"></i>
                    </button>

                    <button v-if="getUserRole() === 'administrator' || getUserRole() === 'patient'" v-b-tooltip.hover :title="formTranslation.common.view"
                      @click="handleBookingStatusModal(props.row)" class="btn btn-sm btn-outline-primary">
                      <i class="fa fa-eye"></i>
                    </button>
                    <button v-if="getUserRole() === 'patient'" v-b-tooltip.hover :title="formTranslation.healthians_packages.customer_report_lbl"
                      @click="handleCustomerReportModal(props.row)" class="btn btn-sm btn-outline-primary">
                      <i class="fa fa-file"></i>
                    </button>
                    <button v-if="getUserRole() === 'patient'" v-b-tooltip.hover :title="formTranslation.common.edit"
                      @click="handleRescheduleModal(props.row)" class="btn btn-sm btn-outline-primary">
                      <i class="fa fa-pen-alt"></i>
                    </button>
                    <button v-if="getUserRole() === 'patient'" v-b-tooltip.hover :title="formTranslation.clinic_schedule.dt_lbl_dlt"
                      @click="cancelBooking(index, props.row.booking_id, props.row.customer_id)" class="btn btn-sm btn-outline-danger">
                      <i class="fa fa-trash"></i>
                    </button>
                  </div>
                  <div v-else>
                    {{ props.formattedRow[props.column.field] }}
                  </div>
                </template>
              </vue-good-table>
            </div>
          </b-col>
        </b-row>
      </b-card>
    </b-col>
  </b-row>
</template>

<script>
import { get, post } from "../../config/request";
import PackageList from "./PackageList";
import RescheduleModal from "../../components/PackageBooking/RescheduleModal";
import ModalPopup from "../../components/Modal/Index"
import { RouterLink } from "vue-router";
import { required } from "vuelidate/lib/validators";
import BookingStatusModal from "../../components/PackageBooking/BookingStatusModal";
import CustomerReportModal from "../../components/PackageBooking/CustomerReportModal";
export default {
  data: () => {
    return {
      pageLoader: true,
      visible: false,
      showEditForm: false,
      showAddForm: false,
      patientBookingList: {
        data: [],
        column: []
      },
      patientEncountersRequest: {
        login_id: 0,
        limit: 10,
        offset: 0,
        patient_id: 0
      },
      bookingID: 0,
      postalCode: '',
      encounterData: {},
      serverParams: {
        columnFilters: {},
        sort: [
          {
            field: '',
            type: ''
          }
        ],
        page: 1,
        perPage: 10,
        searchTerm: '',
      },
      oldServerParams: {
        columnFilters: {

        },
        searchTerm: '',
        perPage: 10
      },
      totalRows: 0,
      encounterId: -1,
      addEncounterButton: true,
      editEncounter: false,
      patientField: false,
      clinicField: true,
      clinic_extra: {
        prefix: "",
        postfix: ""
      },
      RescheduleModal: false,
      BookingStatusModal: false,
      CustomerReportModal: false,
      isEncounterTempName: '',
      isEncounterTemp: false,
      encounterName: '',
      addEncounterTemplateButton: false,
      showAddTemplateForm: false,
      encounter_template: {
        id: '',
        name: ''
      },
      formSubmitted: false,
      globalCheckboxApplyData: {},
      globalCheckboxApplyDataActions: [

      ],
      encounterCustomFormData:{},
      encounterCustomFormModal:false,
      encounterCustomFormViewMode:false
    }
  },
  components: { BookingStatusModal, CustomerReportModal, RescheduleModal, PackageList, ModalPopup, RouterLink },
  mounted() {
    this.init();

    if ('patient_id' in this.$route.params) {
      this.patientField = false
      this.clinicField = false
      this.patientEncountersRequest.patient_id = this.$route.params.patient_id
    } else {
      this.patientField = true
      this.clinicField = true
    }
  },
  validations: {
    encounter_template: {
      name: { required }
    }
  },
  methods: {
    init: function () {
      this.setWhichTemplate(false);

      let userRole = this.getUserRole();
      if (userRole == 'patient') {
        this.patientField = true
      }
      if (this.$route.params.patient_id === undefined) {
        this.patientEncountersRequest.login_id = this.login_id
      } else {
        this.patientEncountersRequest.patient_id = this.$route.params.patient_id
      }
   
      this.patientBookingList = this.defaultPatientEncountersData();
      this.getPatientEncountersData()
    },
    openCheckoutUrlInNewTab(checkout_url) {
      window.open(checkout_url);
    },
    setWhichTemplate: function (kc_router) {
      let route;
      if (kc_router == false) {
        route = this.$route.name
      } else {
        route = kc_router.name
      }
    },
    defaultPatientEncountersData: function () {
      return {
        totalRow: 0,
        column: [
          {
            field: 'id',
            label: this.formTranslation.common.id,
            width: '100px',
            filterOptions: {
              enabled: true,
              placeholder: this.formTranslation.common.id,
              filterValue: '',
            }
          },
          {
            field: 'booking_id',
            label: this.formTranslation.healthians_packages.booking_id,
            filterOptions: {
              enabled: true,
              placeholder: this.formTranslation.healthians_packages.booking_id,
              filterValue: '',
            }
          },
          {
            field: 'test_name',
            label: this.formTranslation.healthians_packages.dt_lbl_packages,
            filterOptions: {
              enabled: !(window.request_data.current_user_role === 'kiviCare_clinic_admin' || window.request_data.current_user_role === 'kiviCare_receptionist'),
              placeholder: this.formTranslation.healthians_packages.dt_lbl_packages,
              filterValue: '',
            }
          },
          {
            field: 'patient_name',
            label: this.formTranslation.patient_encounter.dt_lbl_patient,
            hidden: this.patientField,
            filterOptions: {
              enabled: true,
              placeholder: this.formTranslation.patient_encounter.dt_plh_fltr_patient,
              filterValue: '',
            }
          },
          {
            field: 'booking_date_time',
            label: this.formTranslation.patient_encounter.dt_lbl_name,
            filterOptions: {
              enabled: true,
              placeholder: this.formTranslation.patient_encounter.dt_lbl_name,
              filterValue: '',
            }
          },
          {
            field: 'payment_amount',
            label: this.formTranslation.healthians_packages.paypal_amount_lbl,
            filterOptions: {
              enabled: true,
              placeholder: this.formTranslation.healthians_packages.paypal_amount_lbl,
              filterValue: '',
            }
          },
          {
            field: 'due_amount',
            label: this.formTranslation.healthians_packages.amount_due_lbl,
            filterOptions: {
              enabled: true,
              placeholder: this.formTranslation.healthians_packages.amount_due_lbl,
              filterValue: '',
            }
          },
          {
            field: 'payment_mode',
            label: this.formTranslation.healthians_packages.paypal_mode_lbl,
            filterOptions: {
              enabled: true,
              placeholder: this.formTranslation.healthians_packages.paypal_mode_lbl,
              filterValue: '',
            }
          },
          {
            field: 'payment_status',
            label: this.formTranslation.healthians_packages.payment_status_lbl,
            filterOptions: {
              enabled: true,
              placeholder: this.formTranslation.healthians_packages.payment_status_lbl,
              filterValue: '',
            }
          },
          {
            field: 'status',
            //label: this.formTranslation.healthians_packages.booking_status_lbl,
            label: this.formTranslation.common.status,
            filterOptions: {
              enabled: true,
              placeholder: this.formTranslation.static_data.dt_lbl_plh_sr_fltr_status,
              filterValue: '',
              filterDropdownItems: [
                { value: '1', text: this.formTranslation.appointments.booked },
                { value: '0', text: this.formTranslation.appointments.cancelled }]
            }
          },
          {
            field: 'actions',
            sortable: false,
            label: this.formTranslation.patient_encounter.dt_lbl_action,
            html: true
          }
        ],
        data: []
      }
    },
    cancelBooking: function (index, booking_id, customer_id) {
      $.confirm({
        title: this.formTranslation.clinic_schedule.dt_are_you_sure,
        content: this.formTranslation.common.py_delete,
        type: 'red',
        buttons: {
          ok: {
            text: this.formTranslation.common.yes,
            btnClass: 'btn-danger',
            keys: ['enter'],
            action: () => {
              get( 'cancel_booking', {
                booking_id: booking_id,
                customer_id: customer_id
              })
                .then((data) => {
                  if (data.data.status !== undefined && data.data.status === true) {
                    this.patientBookingList.data.splice((index - 1), 1);
                    displayMessage(data.data.message);
                  }else if(data.data.status !== undefined && data.data.status === 'false'){
                    displayErrorMessage(data.data.message);
                  }
                })
                .catch((error) => {

                  if (error.response.data !== undefined && error.response.data.message !== undefined) {
                    displayErrorMessage(error.response.data.message);
                  } else {
                    displayErrorMessage(this.formTranslation.common.internal_server_error);
                  }

                })
            }
          },
          cancel: {
            text: this.formTranslation.common.cancel
          }
        }
      });
    },
    getPatientEncountersData: function () {
      this.pageLoader = true;
      let serverParams = Object.assign({}, this.serverParams)
      if (serverParams.columnFilters.encounter_date && serverParams.columnFilters.encounter_date.start && serverParams.columnFilters.encounter_date.end) {
        serverParams.columnFilters.encounter_date.start = moment(serverParams.columnFilters.encounter_date.start).format('YYYY-MM-DD')
        serverParams.columnFilters.encounter_date.end = moment(serverParams.columnFilters.encounter_date.end).format('YYYY-MM-DD')
      }
      if (this.login_id == this.$route.params.patient_id) {
        this.patientEncountersRequest.login_id = this.login_id
        this.patientEncountersRequest.patient_id = 0;
      }

      get( 'patient_booking_list', { ...this.patientEncountersRequest, ...serverParams  })
        .then((data) => {
          this.pageLoader = false;
          if ( (data.data.status !== undefined && data.data.status === true) || ( data?.data?.success == true)) {
            this.patientBookingList.data = data.data.data;

            this.totalRows = data.data.data.total_rows;
            if (data.data.clinic_extra !== undefined && data.data.clinic_extra !== null) {
              this.clinic_extra = data.data.clinic_extra
            }
          } else {
            this.totalRows = 0;
            this.patientBookingList.data = []
          }
        })
        .catch((error) => {
          this.pageLoader = false;
          if(error.response.status==403){
            displayErrorMessage(error.response.data.data);
            return;
          }
          displayErrorMessage(this.formTranslation.common.internal_server_error);
        })
    },
    globalCheckboxApply() {
      this.pageLoader = true;
      post('module_wise_multiple_data_update', this.globalCheckboxApplyData)
        .then((data) => {
          this.pageLoader = false;
          if (data.data.status !== undefined && data.data.status === true) {
            displayMessage(data.data.message);
            this.getPatientEncountersData();
          } else {
            displayErrorMessage(data.data.message)
          }
        })
        .catch((error) => {
          this.pageLoader = true;
          console.log(error);
        })
    },

    updateParams: function (newProps) {
      this.serverParams = Object.assign({}, this.serverParams, newProps);
      this.getPatientEncountersData()
    },

    onPageChange(params) {
      this.updateParams({ page: params.currentPage });
    },

    onPerPageChange(params) {
      if (this.oldServerParams.perPage === params.currentPerPage) {
        return;
      }
      this.oldServerParams.perPage = params.currentPerPage;
      this.updateParams({ perPage: params.currentPerPage, page: params.currentPage });
    },

    onSortChange(params) {
      this.updateParams({
        sort: params,
      });
    },
    handleRescheduleModal: function (props) {
      this.RescheduleModal = true;
      this.bookingID = props.booking_id;
      this.postalCode = props.zipcode;
    },
    handleBookingStatusModal: function (props) {
      this.BookingStatusModal = true;
      this.bookingID = props.booking_id;
    },
    handleCustomerReportModal: function (props) {
      this.CustomerReportModal = true;
      this.bookingID = props.booking_id;
    },
    globalFilter: _.debounce(function (params) {

      if (this.oldServerParams.searchTerm === params.searchTerm) {
        return;
      }
      this.oldServerParams.searchTerm = params.searchTerm;
      this.updateParams({ searchTerm: params.searchTerm, perPage: this.serverParams.perPage, page: 1 });
    }, 300),
    onColumnFilter: _.debounce(function (params) {

      var emptyValue = true;
      var emptyValue2 = true;
      Object.values(params.columnFilters).map(function (value, index, array) {
        if (value) {
          emptyValue = false;
        }
      })
      Object.values(this.oldServerParams.columnFilters).map(function (value, index, array) {
        if (value) {
          emptyValue2 = false;
        }
      })
      if (!emptyValue || !emptyValue2) {
        this.oldServerParams.columnFilters = Object.assign({}, params.columnFilters)
        this.updateParams({ columnFilters: params.columnFilters, perPage: this.serverParams.perPage, page: 1 });
      }
    }, 300),
    handleEncounterForm() {
      this.closeEncounterForm();
      if (!this.showAddForm) {
        this.visible = true
        this.showAddForm = true
        this.showEditForm = false
      } else {
        this.visible = false
        this.showAddForm = false
        this.showEditForm = false
      }
    },
    closeEncounterForm() {
      this.visible = false
      this.encounterId = -1;
      this.showAddForm = false
      this.showEditForm = false
    },
    handleEncounterTemplateForm: function () {
      this.showAddTemplateForm = true;
    },
    closeEncounterTemplateForm: function () {
      this.showAddTemplateForm = false;
      this.encounter_template.name;
      this.encounter_template= {
        id: '',
        name: ''
      };
    },
    customFormOpen(props,custom_form_data){
        this.encounterCustomFormData = custom_form_data;
        this.encounterCustomFormData.module_id = custom_form_data.module_type === 'appointment_module' ? props.appointment_id : props.id;
        this.encounterCustomFormViewMode = props.status === '0';
        this.encounterCustomFormModal = true;
        console.log(this.encounterCustomFormData.module_id)
    },
    customFormCondition(props,custom_form_data){
      return props.custom_forms && props.custom_forms.length 
      &&  (custom_form_data.clinic_ids.length === 0 || custom_form_data.clinic_ids.includes[props.clinic_id])
      && ((custom_form_data.module_type === 'appointment_module' && props.appointment_id) || (custom_form_data.module_type === 'patient_encounter_module'))
    }
  },
  computed: {
    getSpeciality: function () {
      return (salut) => {
        salut = JSON.parse(salut)
        if (salut !== undefined && salut.length > 0) {
          let specialties = '';
          salut.map(function (spec, index) {
            specialties += (salut.length === (index + 1) ? spec.label : spec.label + ', ');
            return spec;
          });
          return specialties;
        }
        return ' - ';
      }
    },
    login_id() {
      return this.$store.state.userDataModule.user.ID
    },
    userData() {
      return this.$store.state.userDataModule.user;
    },
  },
  watch: {
    getSidebarOpen(newValue, oldValue) {
      this.$root.$on('bv::collapse::state', (collapseId, isJustShown) => { })
    },
    '$route': function (route) {
      this.updateParams();
      this.setWhichTemplate(route)
      this.patientBookingList = this.defaultPatientEncountersData();
    },
    encounter_template(newValue, oldValue){
      if(this.showAddTemplateForm){
        this.formSubmitted= newValue.length != 0
      }
    }
  },
}
</script>

<style>
 @media (max-width: 576px){
  .vgt-compact td:before{
    padding-left: 0 !important;
  }
}
</style>
