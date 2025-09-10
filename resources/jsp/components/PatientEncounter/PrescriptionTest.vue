<template>
    <b-row v-if="userData.addOns.kiviPro == true ? getEnablePrescription[0]['status'] == 1 : true">
        <b-col sm="12">
            <div class="card p-0 shadow" v-if="kcCheckPermission('prescription_list')">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-4">
                            <h3 class="mb-0">{{formTranslation.lab_test.prescribe_lab_test_lbl}}</h3>
                        </div>
                        <div class="col-md-8">
                          <div class="d-flex justify-content-end align-items-center">
                            <!-- <button id="send_prescription" v-if="prescriptionList.length > 0 && !isEcounterTemplateModule" @click="mailPrescriptionAdd"  class="btn btn-sm btn-primary"  type="button">
                              <i class="fas fa-paper-plane"></i> {{ formTranslation.clinic.dt_lbl_email }}
                            </button> -->
                            <button v-if="encounterData.status != 0 && kcCheckPermission('prescription_add')" @click="handlePrescriptionAdd" class="btn btn-sm btn-primary" :to="{ name: 'prescription_add' }">
                              <i v-if="!showAddForm" class="fa fa-plus"></i> <i v-else class="fa fa-minus"></i> {{ ( showAddForm ? formTranslation.common.close_form_btn : formTranslation.encounter_dashboard.add_prescription_btn ) }}
                            </button>
                          </div>
                        </div>
                    </div>
                  <ModalPopup
                    v-if="showAddForm"
                    modalId="appointment-details-modal"
                    modalSize="lg"
                    :openModal="showAddForm"
                    :modalTitle="prescriptionData.id ? formTranslation.patient_encounter.edit_prescription : formTranslation.patient_encounter.add_prescription"
                    @closeModal="showAddForm = false"
                  >
                    <div class="m-4" v-if="kcCheckPermission('prescription_add') && encounterStatus === '1'">
                        <form id="prescriptionTestDataForm" @submit.prevent="handkeSubmit" :novalidate="true">
                            <div class="row">
                                <b-col sm="12" md="12" lg="12">
                                    <div class="form-group d-flex align-items-center mb-0">
                                        <label for="name" class="col-md-2 form-control-label mb-0">
                                        {{ formTranslation.healthians_packages.zip_code_lbl }} <span class="text-danger">*</span>
                                        </label>
                                        <input id="name"
                                            v-model="zipcode"
                                            :placeholder="formTranslation.healthians_packages.zip_code_lbl"
                                            required="required"
                                            name="zipcode"
                                            type="text"
                                            class="form-control col-md-6">
                                        <button v-if="!isLoadingproductsLoading" class="col-md-4 btn btn-primary ml-2" type="button" @click="getPartnerProducts()">
                                            <i class="fa fa-sync"></i> {{ formTranslation.healthians_packages.check_availibility_lbl }}
                                        </button>
                                        <button v-else class="col-md-4 btn btn-primary" type="submit" disabled>
                                            <i class="fa fa-sync fa-spin"></i>&nbsp; {{ formTranslation.common.loading }}
                                        </button>
                                    </div>
                                </b-col>
                            </div>
                            <b-row class="row mt-3">
                                <b-col sm="12" md="12" lg="12">
                                <b-row class="align-items-center" v-if="packagesList.length > 0">
                                    <div class="col-sm-4 col-md-4 col-lg-4" v-for="(pkg, index) in packagesList" :key="index">
                                    <div class="card">
                                        <h4 class="card-header">{{ pkg.test_name }}</h4>
                                        <div class="card-body">
                                        <p class="card-text">City: {{ pkg.city_name }}</p>
                                        <p class="card-text">Price: <del>₹{{ pkg.mrp }}</del> ₹{{ pkg.price }}</p>
                                        <b-button 
                                            :id="'prescribe_to_patient_' + index"
                                            variant="btn btn-sm btn-primary" 
                                            data-trigger="hover" 
                                            :title="formTranslation.common.view" 
                                            @click="PrescribeToPatient(pkg, index)"
                                            :disabled="isProcessing">
                                            <i :class="buttonIcon(index)"></i> Prescribe
                                        </b-button>
                                        </div>
                                    </div>
                                    </div>
                                </b-row>
                                <b-row v-if="packagesList.length === 0">
                                    <div class="col-12">
                                    <div class="text-danger text-center m-5">
                                        {{ formTranslation.common.no_data_found }}
                                    </div>
                                    </div>
                                </b-row>
                                </b-col>
                            </b-row>

                            <!-- <div class="row mt-3">
                                <div class="col-md-12">
                                    <div class="float-right">
                                    <button v-if="!loading" class="btn btn-primary" type="submit" >
                                        <i class="fa fa-plus"></i> {{ formTranslation.encounter_dashboard.presciption_save_btn }}
                                    </button>
                                    <button v-else class="btn btn-primary" type="button" disabled>
                                        <i class="fa fa-sync fa-spin"></i>&nbsp; {{formTranslation.common.loading}}
                                    </button>
                                    <button type="button" class="btn btn-outline-primary" @click="close()"> {{formTranslation.common.cancel}}</button>
                                    </div>
                                </div>
                            </div> -->
                        </form>
                    </div>
                </ModalPopup>

                <ModalPopup
                    v-if="showViewForm"
                    modalId="appointment-details-modal"
                    modalSize="lg"
                    :openModal="showViewForm"
                    :modalTitle="formTranslation.lab_test.prescribe_lab_test_lbl"
                    @closeModal="showViewForm = false"
                  >
                    <div class="m-4" v-if="encounterStatus === '1'">
                        <b-row class="row mt-3">
                            <b-col sm="12" md="12" lg="12">
                                <h2 class="card-header">{{ formTranslation.healthians_packages.test_name_lbl }} : {{ prescribedLabTest.test_name }}</h2>
                                    <b-row class="align-items-center">
                                        <b-col sm="12" md="12" lg="12">
                                            <form id="checkPackageAvailibilityCard" @submit.prevent="createLabBooking" :novalidate="true">
                                                <div class="row border-bottom p-2">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                    <label for="dob" class="form-control-label">{{ formTranslation.common.date }}
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="date" name="date" v-model="fieldData.date" id="doc_birthdate" :min="new Date().toISOString().slice(0, 10)">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                    <label for="postal_code" class="col-md-12 form-control-label">{{ formTranslation.common.postal_code }}
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <input id="postal_code" v-model="fieldData.postal_code" :placeholder="formTranslation.clinic.pcode_plh" name="postal_code" type="text"
                                                        class="form-control">
                                                    </div>
                                                </div>
                                                </div>
                                                <div class="row p-0 mt-2">
                                                <div class="col-md-12 p-0">
                                                    <div class="d-flex justify-content-end">
                                                    <button class="btn btn-primary" id="save_btn" type="button" @click="checkAvailibility()">
                                                        <i class="fa fa-check" id="save_icon"></i> {{ formTranslation.healthians_packages.check_availibility_slots_lbl }}
                                                    </button>
                                                    </div>
                                                </div>
                                                </div>

                                                <div class="row p-2">
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                        <label class="form-control-label">
                                                            {{formTranslation.appointments.available_slot}} <span class="text-danger">*</span>
                                                        </label>
                                                        
                                                        <div class="time-slot" :style="'height: 120px;'">
                                                            <div v-if="timeSlots.length !== undefined && timeSlots.length > 0" class="animated fadeIn session_slots">
                                                            <label class="form-control-label">
                                                                <!-- {{formTranslation.appointments.session}} -->
                                                            </label>
                                                            <div class="d-inline" v-for="(slot, index) in timeSlots" :key="index">
                                                                <span
                                                                class="badge badge-custom mr-2 mb-2 cursor-pointer badge-danger"
                                                                v-if="slot.available === false">
                                                                <del>{{ (slot.slot_time) }}</del>
                                                                </span>

                                                                <span
                                                                v-else
                                                                class="badge badge-custom mr-2 mb-2 cursor-pointer"
                                                                :class="{'badge-primary': appointmentFormObj.appointment_start_time === slot.slot_time, 'badge-outline-primary': appointmentFormObj.appointment_start_time !== slot.slot_time}"
                                                                @click="handleTimeChange(slot)"
                                                                >{{ (slot.slot_time) }}</span>
                                                            </div>
                                                            </div>
                                                            <div style="margin: auto" v-else>
                                                            <p class="text-primary mb-0 small"><b>{{formTranslation.appointments.no_time_slots_found}}</b></p>
                                                            </div>
                                                        </div>

                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row" v-if="(timeSlots.length !== undefined) && (timeSlots.length > 0)">
                                                    <div class="col">
                                                        <h4 class="text-primary text-center border-bottom pb-2 mb-2"> {{ formTranslation.common.address }} </h4>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <div class="form-group">
                                                            <label for="address" class="form-control-label">{{formTranslation.common.address}}<span
                                                                class="text-danger"> *</span></label>
                                                            <textarea
                                                                name="address"
                                                                id="address"
                                                                class="form-control"
                                                                v-model="appointmentFormObj.address"
                                                                :placeholder="formTranslation.patient.address_placeholder">
                                                            </textarea>
                                                        </div>
                                                    </div>
                                                    </div>

                                                <div class="row" v-if="(Object.keys(user.all_payment_method).length > 0) && (timeSlots.length !== undefined) && (timeSlots.length > 0)">
                                                    <div class="col">
                                                        <h4 class="text-primary text-center border-bottom pb-2 mb-2"> {{ formTranslation.settings.payment }} </h4>
                                                    </div>
                                                    </div>
                                                    <div class="row m-1" v-if="(Object.keys(user.all_payment_method).length > 0) && (timeSlots.length !== undefined) && (timeSlots.length > 0)">
                                                    <b-form-group label="" v-slot="{ ariaDescribedby }">
                                                        <b-form-radio-group
                                                        id="radio-group-1"
                                                        v-model="appointmentFormObj.payment_mode"
                                                        :options="user.all_payment_method"
                                                        :aria-describedby="ariaDescribedby"
                                                        name="radio-options"
                                                        ></b-form-radio-group>
                                                    </b-form-group>
                                                    </div>
                                                    <div class="row p-0 mt-2">
                                                    <div class="col-md-12 p-0">
                                                        <div class="d-flex justify-content-end">
                                                        <button v-if="timeSlots.length !== undefined && timeSlots.length > 0" class="btn btn-primary" id="book_now_btn" type="submit">
                                                            <i class="fa fa-save"></i> {{ formTranslation.patient_dashboard_widget.book_now_btn }}
                                                        </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                        </b-col>
                                    </b-row>
                            </b-col>
                        </b-row>
                    </div>
                </ModalPopup>

                </div>
                <div class="card-body">
                    <div class="row text-uppercase mb-3 d-md-flex d-none">
                        <div class="col-6 text-left">
                            <h5 class="mb-0">{{formTranslation.common.name}}</h5>
                        </div>
                        <div class="col-4">
                            <h5 class="mb-0">{{formTranslation.common.status}}</h5>
                        </div>
                        <div class="col-2">
                            <h5 class="mb-0">{{formTranslation.common.action}}</h5>
                        </div>
                    </div>
                    <div v-if="prescriptionList.length > 0">
                      <div class="card encounter-prescription mb-3 p-3 shadow-lg" v-for="(prescription, index) in prescriptionList" v-if="prescription !== undefined" :key="index">
                        <div class="row animated fadeInUp">
                              <div class="col-md-6">
                                  <h5 class="mb-2 d-md-none">{{formTranslation.common.name}}</h5>
                                  <h5 class="text-primary mb-0">{{ prescription.name.label }}</h5>
                              </div>
                              <div class="col-md-4 col-6 mt-md-0 mt-3">
                                  <h5 class="mb-0">{{ prescription.booking_status }}</h5>
                              </div>
                              <div class="col-md-2 col-12 mt-md-0 mt-4">
                                  <h5 class="mb-2 d-md-none">{{formTranslation.common.action}}</h5>
                                  <div  v-if="encounterStatus === '1'" >
                                      <b-button-group size="sm">
                                          <b-button variant="outline-primary" v-if="kcCheckPermission('prescription_edit') && (prescription.booking_status !== 'Booked') && getUserRole() !== 'patient'"  @click="handlePrescriptionEdit(prescription,prescription.id)" v-b-tooltip.hover :title="formTranslation.common.edit">
                                              <i class="fa fa-edit"></i>
                                          </b-button>
                                          <b-button variant="outline-danger" v-if="kcCheckPermission('prescription_delete') && getUserRole() !== 'patient'" v-b-tooltip.hover :title="formTranslation.clinic_schedule.dt_lbl_dlt" @click="deletePrescriptionData(index)">
                                              <i class="fa fa-trash"></i>
                                          </b-button>
                                          <b-button variant="outline-primary" v-if="getUserRole() === 'patient' && prescription.booking_status !== 'Booked'" v-b-tooltip.hover :title="formTranslation.common.view" @click="viewPrescriptionData(prescription)">
                                              <i class="fa fa-eye"></i>
                                          </b-button>
                                      </b-button-group>
                                  </div>
                                  <span v-else> - </span>
                              </div>
                        </div>
                      </div>
                    </div>
                    <div v-else-if="prescriptionLoader" class="h2 font-weight-bold mb-0 text-center">
                      <i class="fa fa-spinner fa-spin" aria-hidden="true"></i>
                    </div>
                    <div v-else>
                      <div class="row">
                            <div class="col-md-12">
                                <h4 class="text-danger text-center my-3">{{formTranslation.patient_encounter.no_prescription_found}}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </b-col>
    </b-row>
</template>


<script>

import {post,get} from "../../config/request";
import {validateForm} from "../../config/helper";
import {required} from "vuelidate/lib/validators";
import ModalPopup from '../Modal/Index'
export default {
    props: {
        encounterId : {
              type: [ String, Number ],
              default() {
                  return 0
              }
          },
        encounterData: {
            type: [Object, Array],
            default() {
                return {}
            }
        },
        updateCounter:0,
        isEcounterTemplateModule:false
    },
    validations: {
        prescriptionData: {
            name: {required},
            frequency: {required},
            duration: {required},
        },
        fieldData: {
            date: {required},
            postal_code: {required}
        },
        appointmentFormObj: {
            //appointment_start_date: {required},
            //appointment_start_time: {required},
            //visit_type: {required},
            // patient_id: {required},
            address: {required},
            payment_mode: {required}
        },
        payment_mode: {}
    },
    data: () => {
        return {
            isLoadingproductsLoading: false,
            isLoading: false,
            loadingIndex: null,
            isProcessing: false,
            zipcode: '',
            //zipcode: '122001',
            packagesList: [],
            showAddForm:false,
            showViewForm:false,
            prescriptionList: [],
            prescriptionData: {},
            durations: [],
            formTitle: 'Add prescription',
            loading: false,
            submitted: false,
            componentKey: 0,
            prescriptionLoader:true,
            prescriptionNames:[],
            printPrescriptionLoader:false,
            exportPrescription:[],
            timeSlots: [],
            appointmentFormObj: {
                appointment_start_time: null,
                stm_id: '',
                state_id: '',
                city_id: '',
                payment_mode: '',
                address: ''
            },
            prescribedLabTest: {},
            fieldData:{
                date: '',
                postal_code: '',
                zone_id: ''
            }
        }
    },
    mounted() {
        this.init();
        if(this.getUserRole() === 'patient' && Object.keys(this.userData.all_payment_method).length > 0)
        {
            this.payment_mode = Object.keys(this.userData.all_payment_method)[0];
        }
    },
    components:{
      ModalPopup
    },
    methods: {
        init: function () {
            this.prescriptionData = this.defaultFormData()
            setTimeout(() => {
                this.getPrescriptionRecords()
            },200)
            if (this.getUserRole() === 'patient') {
                this.appointmentFormObj.patient_id = {
                    id: this.userData.ID,
                    label: this.userData.display_name
                }
            }
        },
        forceRerender() {
          this.componentKey += 1;
        },
        defaultFormData: function () {
            return {
                encounter_id: this.encounterData.encounter_id,
            }
        },
        buttonIcon(index) {
            return this.loadingIndex === index ? 'fa fa-sync fa-spin' : 'fa fa-save';
        },
        PrescribeToPatient(pkg, index) {
            this.loadingIndex = index;
            this.isProcessing = true;

            post('prescribe_to_patient', { 'pkg': pkg, 'encounter_id': this.encounterData.encounter_id, 'prescriptionData': this.prescriptionData })
                .then((data) => {
                    if (data.data.status === true) {
                        displayMessage(data.data.message);
                    } else {
                        displayErrorMessage(data.data.message);
                    }
                    this.showAddForm = false;
                    location.reload()
                })
                .catch((error) => {
                    console.error(error);
                    displayErrorMessage(this.formTranslation.common.internal_server_error);
                })
                .finally(() => {
                    this.loadingIndex = null;
                    this.isProcessing = false;
                });
        },
        getPartnerProducts() {
            this.isLoadingproductsLoading = true;
            get('get_partner_products', {'zipcode': this.zipcode} )
            .then((data) => {
                if (data.data.status === true) {
                    if(data.data.data === null){
                        displayErrorMessage('No data found');
                    }else if(data.data.data.data){
                        this.packagesList = data.data.data.data;
                    }else{
                        displayErrorMessage('No data found');
                    }
                }
                this.isLoadingproductsLoading = false;
            })
            .catch((error) => {
                console.error(error);
                displayErrorMessage(this.formTranslation.common.internal_server_error);
            });
        },
        getPrescriptionRecords: function () {
            if (this.encounterData.encounter_id !== undefined) {
              get('lab_prescription_list', this.encounterData )
              .then((data) => {
                    this.prescriptionNames = data.data.prescriptionNames;
                    this.prescriptionLoader = false;
                    if (data.data.status !== undefined && data.data.status === true) {
                        if(data.data.data !== undefined && data.data.data.length > 0){
                            this.prescriptionList = data.data.data;
                        }
                    }
                })
                .catch((error) => {
                    this.prescriptionLoader = false;
                    console.log(error);
                    displayErrorMessage(this.formTranslation.common.internal_server_error);;
                })
            }
        },
        checkAvailibility(){
            this.loading = true;
            this.$v.$touch();
            if (this.$v.fieldData.$invalid) {
                this.loading = false;
                return;
            }

            let but = $('#save_btn');
            let icon = $('#save_icon');
            
            but.prop('disabled', true);
            icon.removeClass('fa-check').addClass('fa-sync fa-spin');
            
            get('check_availibility', { data: this.fieldData })
                .then((response) => {
                if (response.data.status !== undefined && response.data.status === true) {
                    this.timeSlots = response.data.data;
                    if (response.data.zone_id !== undefined) {
                    this.fieldData.zone_id = response.data.zone_id;
                    }
                }else {
                    this.timeSlots = [];
                }
                setTimeout(() => {
                    but.prop('disabled', false);
                    icon.removeClass('fa-sync fa-spin').addClass('fa-check');
                }, 1000);
                }).catch((error) => {
                but.prop('disabled', false);
                icon.removeClass('fa-sync fa-spin').addClass('fa-check');
                console.log(error);
                displayErrorMessage(this.formTranslation.common.internal_server_error);
                });
        },
        createLabBooking() {
            var element =$('#book_now_btn').find("i");
            $('#book_now_btn').prop('disabled',true);
            element.removeClass('fa fa-save ')
            element.addClass("fa fa-spinner fa-spin");

            this.$v.$touch();
            
            if (this.$v.appointmentFormObj.$invalid) {
                $('#book_now_btn').prop('disabled',false);
                element.removeClass("fa fa-spinner fa-spin");
                element.addClass("fa fa-save");
                return;
            }

            let combinedData = {
                ...this.appointmentFormObj,
                ...this.fieldData,
                ...this.packageDetails,
                ...this.prescribedLabTest
            };

            post('create_booking_v1', combinedData)
                .then((data) => {
                $('#book_now_btn').prop('disabled',false);
                element.removeClass("fa fa-spinner fa-spin");
                element.addClass("fa fa-save");
                let checkWoocommerceCart = data.data;
                
                if (checkWoocommerceCart.woocommerce_cart_data !== undefined && checkWoocommerceCart.woocommerce_cart_data != null ) {
                    if(checkWoocommerceCart.woocommerce_cart_data.woocommerce_redirect !== undefined) {
                    location.href = checkWoocommerceCart.woocommerce_cart_data.woocommerce_redirect ;
                    return;
                    }
                }else {
                    if(this.appointmentFormObj.payment_mode === 'paymentRazorpay'){
                        if(data.data.checkout_detail){
                        kivicareCreateRazorpayCheckoutPage(data.data.checkout_detail)
                        this.overlaySpinner = true;
                        this.timer = setInterval(this.checkChildWindow, 500);
                        }else{
                        displayErrorMessage(data.data.message);
                        }
                    }else{
                        displayMessage(data.data.data.message);
                        this.showViewForm = false;
                        setTimeout(function () {
                            location.reload();
                        }, 1000);
                    }
                }

                // if (data.data.status !== undefined && data.data.status === true) {
                //   displayMessage(data.data.data.message);
                //   this.packageDetailsModel = false;
                // } else if(data.data.status !== undefined && data.data.status === false){
                //   displayErrorMessage(data.data.message)
                // }else {
                //   displayErrorMessage(data.data.data.message)
                // }
                })
                .catch((error) => {
                console.log(error);
                })
        },
        handleSubmit: function () {
            this.loading = true;
            this.submitted = true;

            // stop here if form is invalid
            this.$v.$touch();
            if (this.$v.prescriptionData.$invalid) {
                this.loading = false;
                return;
            }

            if (validateForm("prescriptionTestDataForm")) {
                post( this.isEcounterTemplateModule?'save_encounter_template_prescription' : 'prescription_save', this.prescriptionData)
                    .then((response) => {
                        this.loading = false;
                        if (response.data.status !== undefined && response.data.status === true) {
                            displayMessage(response.data.message);
                              this.showAddForm = false;
                            if (this.prescriptionData.id === undefined) {
                                this.prescriptionList.push(response.data.data)
                            }
                            this.prescriptionData = this.defaultFormData()
                            this.submitted = false;
                            this.prescriptionData.encounter_id = this.encounterData.encounter_id;
                            this.forceRerender()
                        } else {
                            displayErrorMessage(response.data.message)
                        }
                    })
                    .catch((error) => {
                        console.log(error);
                        this.loading = false;
                        displayErrorMessage(this.formTranslation.common.internal_server_error);
                    })
            }
        },
        mailPrescriptionAdd:function (){
          if(this.prescriptionData.encounter_id !== undefined) {
            var element =$('#send_prescription').find("i");
            element.removeClass('fa fa-paper-plane');
            element.addClass("fa fa-spinner fa-spin");
            get('prescription_mail', this.prescriptionData)
              .then((response) => {
                element.removeClass("fa fa-spinner fa-spin");
                element.addClass("fa fa-paper-plane")
                if (response.data.status !== undefined && response.data.status === true) {
                  displayMessage(response.data.message);
                } else {
                  displayErrorMessage(response.data.message)
                }
              })
              .catch((error) => {
                console.log(error);
                displayErrorMessage(this.formTranslation.common.internal_server_error);
              })
        }
        },
        close(){
          this.showAddForm = false
          this.prescriptionData = this.defaultFormData()
        },
        handlePrescriptionAdd: function (){
          this.showAddForm = !this.showAddForm
          this.prescriptionData = this.defaultFormData()
        },
        handlePrescriptionEdit: function (prescription,collapseID){
            this.showAddForm = true
            this.prescriptionData = prescription;
        },
        handleTimeChange: function (slot) {
            this.appointmentFormObj.appointment_start_time = slot.slot_time;
            this.appointmentFormObj.stm_id = slot.stm_id;
            this.appointmentFormObj.city_id = slot.city_id;
            this.appointmentFormObj.state_id = slot.state_id;
        },
        viewPrescriptionData: function (prescription) {
            this.prescribedLabTest.prescribed_lab_test_id = prescription.id;
            this.prescribedLabTest.test_name = prescription.test_name;
            this.prescribedLabTest.deal_id = prescription.deal_id;
            this.prescribedLabTest.product_type = prescription.product_type ?? 'profile';
            this.prescribedLabTest.product_type_id = prescription.product_type_id;
            this.prescribedLabTest.price = prescription.price;
            this.showViewForm = true;
        },
        deletePrescriptionData: function (index) {
            if (this.prescriptionList[index] !== undefined) {
                $.confirm({
                    title: this.formTranslation.clinic_schedule.dt_are_you_sure,
                    content: this.formTranslation.common.py_delete_prescription,
                    type: 'red',
                    buttons: {
                        ok: {
                            text: this.formTranslation.common.yes,
                            btnClass: 'btn-danger',
                            keys: ['enter'],
                            action: () => {
                                get('lab_prescription_delete', {
                                    id: this.prescriptionList[index].id
                                })
                                    .then((data) => {
                                        if (data.data.status !== undefined && data.data.status === true) {
                                            this.prescriptionList.splice((index), 1);
                                            displayMessage(data.data.message);
                                        }
                                    })
                                    .catch((error) => {

                                        if (error.response.data !== undefined && error.response.data.message !== undefined) {
                                            displayErrorMessage(error.response.data.message);
                                        } else {
                                            displayErrorMessage(this.formTranslation.common.internal_server_error);;
                                        }
                                    })
                            }
                        },
                        cancel: {
                          text:this.formTranslation.common.cancel
                        }
                    }
                });
            }
        },
        filterNonNumeric:function(evt) {
            const keysAllowed= ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
            const keyPressed = evt.key;
        
            if (!keysAllowed.includes(keyPressed)) {
                    evt.preventDefault()
            }
        }
    },
    computed: {
        userData() {
            if(this.$store.state.userDataModule !== undefined && this.$store.state.userDataModule.user !== undefined) {
                return this.$store.state.userDataModule.user;
            } else {
                return [];
            }
        },
        encounterStatus() {
            return this.encounterData.status !== undefined ? this.encounterData.status : '1'
        },
        getEnablePrescription(){
            if(this.userData.prescription_module_config !== undefined){
                return this.userData.prescription_module_config
            }
        },
        user() {
            if (this.$store.state.userDataModule !== undefined && this.$store.state.userDataModule.user !== undefined) {
                return this.$store.state.userDataModule.user;
            } else {
                return [];
            }
        },
        // formTranslation: function () {
        //     return this.$store.state.staticDataModule.langTranslateData ;
        // }
    },
    watch: {
        encounterData(val, oldVal) {
            this.prescriptionData.encounter_id = val.encounter_id
        },
       prescriptionList(val,old){
          let _this = this;
         val = val.map(function(val){
           return Object.keys(val).reduce((acc, elem) => {
             switch (elem){
               case 'name':
                 acc[_this.formTranslation.common.name] = val[elem].label
                 break;
               case 'frequency':
                 acc[_this.formTranslation.patient_encounter.frequency] = val[elem];
                 break;
               case 'duration':
                 acc[_this.formTranslation.patient_encounter.duration_Days] = val[elem];
                 break;
               case 'instruction':
                 acc[_this.formTranslation.patient_encounter.instruction] = val[elem];
                 break;
               case 'default':
                 break;
             }
             return acc;
           }, {});
         });
         this.exportPrescription = val;
       },
       updateCounter(){
        this.prescriptionList.length = 0
        this.prescriptionLoader= true
        this.init();
       }
    }
}
</script>

<style media="print" scoped>
@page {
  margin-bottom: 0;
}
</style>
