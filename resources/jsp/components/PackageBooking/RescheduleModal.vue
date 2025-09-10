<template>
    <b-row>
        <b-col sm="12">
            <form id="checkPackageAvailibilityCard" @submit.prevent="handleSubmit" :novalidate="true">
                <div class="row border-bottom p-2">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="dob" class="form-control-label">{{ formTranslation.common.date }}
                                <span class="text-danger">*</span>
                            </label>
                            <input type="date" name="date" v-model="fieldData.date" id="doc_birthdate"
                                :min="new Date().toISOString().slice(0, 10)">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="postal_code" class="col-md-12 form-control-label">{{
                                formTranslation.common.postal_code }}
                                <span class="text-danger">*</span>
                            </label>
                            <input id="postal_code" v-model="fieldData.postal_code"
                                :placeholder="formTranslation.clinic.pcode_plh" name="postal_code" type="text"
                                readonly
                                class="form-control">
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="dob" class="form-control-label">{{ formTranslation.healthians_packages.reschedule_reason }}
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="reschedule_reason" class="form-control" v-model="fieldData.reschedule_reason">
                        </div>
                    </div>
                </div>
                <div class="row p-0 mt-2">
                    <div class="col-md-12 p-0">
                        <div class="d-flex justify-content-end">
                            <button class="btn btn-primary" id="save_btn" type="button" @click="checkAvailibility()">
                                <i class="fa fa-check" id="save_icon"></i> {{
                                    formTranslation.healthians_packages.check_availibility_slots_lbl }}
                            </button>
                        </div>
                    </div>
                </div>

                <div class="row border-bottom p-2">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-control-label">
                                {{ formTranslation.appointments.available_slot }} <span class="text-danger">*</span>
                            </label>

                            <div class="time-slot" :style="'height: 120px;'">
                                <div v-if="timeSlots.length !== undefined && timeSlots.length > 0"
                                    class="animated fadeIn session_slots">
                                    <label class="form-control-label">
                                        <!-- {{formTranslation.appointments.session}} -->
                                    </label>
                                    <div class="d-inline" v-for="(slot, index) in timeSlots" :key="index">
                                        <span class="badge badge-custom mr-2 mb-2 cursor-pointer badge-danger"
                                            v-if="slot.available === false">
                                            <del>{{ (slot.slot_time) }}</del>
                                        </span>

                                        <span v-else class="badge badge-custom mr-2 mb-2 cursor-pointer"
                                            :class="{ 'badge-primary': appointmentFormObj.appointment_start_time === slot.slot_time, 'badge-outline-primary': appointmentFormObj.appointment_start_time !== slot.slot_time }"
                                            @click="handleTimeChange(slot)">{{ (slot.slot_time) }}</span>
                                    </div>
                                </div>
                                <div style="margin: auto" v-else>
                                    <p class="text-primary mb-0 small">
                                        <b>{{ formTranslation.appointments.no_time_slots_found }}</b></p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="row p-0 mt-2">
                    <div class="col-md-12 p-0">
                        <div class="d-flex justify-content-end">
                            <button v-if="timeSlots.length !== undefined && timeSlots.length > 0"
                                class="btn btn-primary" id="book_now_btn" type="submit">
                                <i class="fa fa-save"></i> {{ formTranslation.healthians_packages.reschedule_btn }}
                            </button>
                        </div>
                    </div>
                </div>

            </form>
        </b-col>
    </b-row>
</template>

<script>
import {required} from "vuelidate/lib/validators";
import {post,get} from "../../config/request";
import {validateForm, specialCharacters} from "../../config/helper";
export default {
    data: () => {
        return {
            fieldData:{
                date: '',
                postal_code: '',
                zone_id: ''
            },
            timeSlots: [],
            appointmentFormObj: {
                appointment_start_time: null,
                stm_id: '',
                state_id: '',
                city_id: '',
                booking_id: ''
            },
            services: [],
            patientBillData: {
                clinic:{
                    address:'',
                    city:'',
                    postal_code:''
                },
                patient:{
                    display_name:'',
                    gender:'',
                    dobL:new Date(),
                },
                total_amount:'',
                discount:'',
                actual_amount:''
            },
            clinic_currency_prefix:'',
            clinic_currency_postfix:'',
        }
    },
    validations: {
        fieldData: {
            date: { required },
            postal_code: { required }
        },
        appointmentFormObj: {
            appointment_start_date: { required },
            appointment_start_time: { required },
            visit_type: { required },
            patient_id: { required }
        },
    },
    mounted() {
        this.init();
        if(this.clinic_extra.currency_prefix !== undefined && this.clinic_extra.currency_prefix != null){
            this.clinic_currency_prefix = this.clinic_extra.currency_prefix;
        }else if(this.clinic_extra.prefix !== undefined && this.clinic_extra.prefix != null){
            this.clinic_currency_prefix = this.clinic_extra.prefix;
        }else{
            this.clinic_currency_prefix = '';
        }

        if(this.clinic_extra.currency_postfix !== undefined && this.clinic_extra.currency_postfix != null){
            this.clinic_currency_postfix = this.clinic_extra.currency_postfix;
        }else if(this.clinic_extra.postfix !== undefined && this.clinic_extra.postfix != null){
            this.clinic_currency_postfix = this.clinic_extra.postfix;
        }else{
            this.clinic_currency_postfix = '';
        }
    },
    props: {
        bookingID : {
            type: [ String, Number ],
            default() {
                return 0
            }
        },
        postalCode : {
            type: [ String, Number ],
            default() {
                return ''
            }
        },
       clinic_extra:{
         type: [Object, Array,String],
       },
    },
    methods: {
        init() {
            this.appointmentFormObj.booking_id = this.bookingID;
            this.fieldData.postal_code = this.postalCode;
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
        handleSubmit() {
            var element = $('#book_now_btn').find("i");
            $('#book_now_btn').prop('disabled', true);
            element.removeClass('fa fa-save ')
            element.addClass("fa fa-spinner fa-spin");

            let combinedData = {
                ...this.appointmentFormObj,
                ...this.fieldData,
                ...this.packageDetails
            };

            post('reschedule_booking', combinedData)
                .then((data) => {
                    $('#book_now_btn').prop('disabled', false);
                    element.removeClass("fa fa-spinner fa-spin");
                    element.addClass("fa fa-save")
                    if (data.data.status !== undefined && data.data.status === true) {
                        displayMessage(data.data.message);
                    } else if (data.data.status !== undefined && data.data.status === false) {
                        displayMessage(data.data.message);
                    }else {
                        displayErrorMessage(this.formTranslation.common.internal_server_error);
                    }
                })
                .catch((error) => {
                    console.log(error);
                })
        },
        handleTimeChange: function (slot) {
            this.appointmentFormObj.appointment_start_time = slot.slot_time;
            this.appointmentFormObj.stm_id = slot.stm_id;
            this.appointmentFormObj.city_id = slot.city_id;
            this.appointmentFormObj.state_id = slot.state_id;
        },
    },
    computed: {
        userData() {
            return this.$store.state.userDataModule.user;
        },
      }
}
</script>

<style scoped>
 @media print {
   @page {
     margin: 10px;
   }
 }
</style>