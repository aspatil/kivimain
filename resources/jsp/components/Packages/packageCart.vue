<template>
    <div>
      <ModalPopup v-if="packageCartModal" modalId="package-cart-modal" modalSize="lg"
        :openModal="packageCartModal" :modalTitle="formTranslation.healthians_packages.cart_lbl"
        @closeModal="closeModal">
        <div v-if="packageDetails.length !== undefined && packageDetails.length > 0" class="animated fadeIn session_slots">
          <form id="packageCartCard" @submit.prevent="handleSubmit" :novalidate="true">
            <div class="row border-bottom p-2">
              <div class="col">
                  <h4 class="text-primary border-bottom pb-2 mb-2"> {{ formTranslation.healthians_packages.dt_lbl_packages }} </h4>
                  <div v-if="packageDetails.length !== undefined && packageDetails.length > 0" class="animated fadeIn session_slots">
                      <div class="row mb-2" v-for="(item, index) in packageDetails" :key="index">
                          <div class="col-10">
                            <div class="row">
                              <div class="col-sm-8">
                                <h4 class="mb-0"> {{ item.test_name }} </h4>
                              </div>
                              <div class="col-sm-4">
                                <span>{{ formTranslation.healthians_packages.price_lbl }} : {{ item.price }}</span>
                              </div>
                            </div>
                          </div>
                          <div class="col-2 text-right">
                            <button v-if="getUserRole() === 'patient'" v-b-tooltip.hover :title="formTranslation.clinic_schedule.dt_lbl_dlt"
                                @click="deleteCartItem(index, item.id)" class="btn btn-sm btn-outline-danger">
                                <i class="fa fa-trash"></i>
                            </button>
                          </div>
                      </div>
                  </div>
              </div>
              
              <!-- <div class="col">
              </div> -->
            </div>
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
                  <!-- <input id="postal_code" :disabled=true v-model="fieldData.postal_code" :placeholder="formTranslation.clinic.pcode_plh" name="postal_code" type="text"
                    class="form-control"> -->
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
        </div>
        <div v-if="!packageDetailsLoading && packageDetails.length == 0">
          <b-row>
              <div class="col-12">
                <div class="text-danger text-center m-5">
                    {{ formTranslation.common.no_data_found }}
                </div>
              </div>
          </b-row>
        </div>
      </ModalPopup>
    </div>
  </template>
  
  <script>
  import {required} from "vuelidate/lib/validators";
  import {post, get} from "../../config/request";
  import {validateForm, specialCharacters} from "../../config/helper";
  import ModalPopup from '../Modal/Index'
  
  export default {
    name: "packageCartCard",
    components: { ModalPopup },
    props: {
      packageCartModal: {
        type: [Boolean],
        default() {
          return false
        }
      },
      zipcode: {
        type: [String],
        default() {
          return false
        }
      },
      /* packageDetails: {
        type: [Object, Array],
        default() {
          return {}
        }
      } */
    },
    data: () => {
      return {
        fieldData:{
          date: '',
          postal_code: '',
          zone_id: ''
        },
        timeSlots: [],
        packageDetails: [],
        cart_test_names: '',
        appointmentFormObj: {
          appointment_start_time: null,
          stm_id: '',
          state_id: '',
          city_id: '',
          payment_mode: '',
          address: ''
        },
        packageDetailsLoading: true 
      }
    },
    validations: {
      fieldData: {
        date: {required},
        postal_code: {required}
      },
      appointmentFormObj: {
        appointment_start_time: {required},
        address: {required},
        payment_mode: {required}
      },
      payment_mode: {}
    },
    mounted() {
      this.init();
      this.fieldData.postal_code = this.zipcode;
      if(this.getUserRole() === 'patient' && Object.keys(this.userData.all_payment_method).length > 0)
      {
        this.payment_mode = Object.keys(this.userData.all_payment_method)[0];
      }
  
    },
    methods: {
      init() {
        if (this.getUserRole() === 'patient') {
          this.appointmentFormObj.patient_id = {
            id: this.userData.ID,
            label: this.userData.display_name
          }
          this.getHealthiansCartData();
        }
      },
      getHealthiansCartData(){
        //this.packageDetailsLoading = true;
        get('kc_get_healthians_cart_data')
          .then((response) => {
            if (response.data.status !== undefined && response.data.status === true) {
              this.packageDetails = response.data.cart_data;
              if (response.data.cart_test_names !== undefined && response.data.cart_test_names !== '') {
                this.cart_test_names = response.data.cart_test_names;
              }
              this.packageDetailsLoading = false;
            }else {
              this.packageDetails = [];
              this.packageDetailsLoading = false;
            }
            /* setTimeout(() => {
              but.prop('disabled', false);
              icon.removeClass('fa-sync fa-spin').addClass('fa-check');
            }, 1000); */
          }).catch((error) => {
            /* but.prop('disabled', false);
            icon.removeClass('fa-sync fa-spin').addClass('fa-check'); */
            console.log(error);
            displayErrorMessage(this.formTranslation.common.internal_server_error);
            this.packageDetailsLoading = false;
          });
      },
      deleteCartItem: function (index, id) {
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
              get( 'kc_delete_cart_item', {
                id: id,
              })
                .then((data) => {
                    if (data.data.status !== undefined && data.data.status === true) {
                      this.packageDetails.splice((index - 1), 1);
                      displayMessage(data.data.message);
                      if(data.data.cart_count !== undefined ){
                        this.$emit('updateCartCount', data.data.cart_count);
                      }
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
                this.appointmentFormObj.address = response.data.address;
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
        var element =$('#book_now_btn').find("i");
        $('#book_now_btn').prop('disabled',true);
        element.removeClass('fa fa-save ')
        element.addClass("fa fa-spinner fa-spin");
  
        this.$v.$touch();
  
        if (this.$v.appointmentFormObj.$invalid) {
          $('#book_now_btn').prop('disabled',false);
          element.addClass('fa fa-save ')
          element.removeClass("fa fa-spinner fa-spin");
          return;
        }

        let packages = this.packageDetails;

        if(this.packageDetails.length === 0){
          $('#book_now_btn').prop('disabled',false);
          element.addClass('fa fa-save ')
          element.removeClass("fa fa-spinner fa-spin");
          return;
        }
  
        let combinedData = {
          ...this.appointmentFormObj,
          ...this.fieldData,
          //...this.packageDetails,
          packageDetails: this.packageDetails,
        };
  
        post('create_booking_v1', combinedData)
          .then((data) => {
            $('#book_now_btn').prop('disabled',false);
            element.removeClass("fa fa-spinner fa-spin");
            element.addClass("fa fa-save");
            
            //let checkWoocommerceCart = data.data;
            if (data.data.woocommerce_cart_data !== undefined && data.data.woocommerce_cart_data != null ) {
              if(data.data.woocommerce_cart_data.woocommerce_redirect !== undefined) {
                location.href = data.data.woocommerce_cart_data.woocommerce_redirect ;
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
              }
            }
  
            if (data.data.status !== undefined && data.data.status === true) {
              displayMessage(data.data.data.message);
              this.packageCartModal = false;
            } else if(data.data.status !== undefined && data.data.status === false){
              displayErrorMessage(data.data.message)
            }else {
              displayErrorMessage(data.data.data.message)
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
      closeModal() {
        this.$emit('closePackageCartModal')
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
      user() {
        if (this.$store.state.userDataModule !== undefined && this.$store.state.userDataModule.user !== undefined) {
          return this.$store.state.userDataModule.user;
        } else {
          return [];
        }
      },
    }
  }
  </script>
  
  <style scoped>
      [type="date"] {
      background:#fff url(https://cdn1.iconfinder.com/data/icons/cc_mono_icon_set/blacks/16x16/calendar_2.png)  97% 50% no-repeat ;
      }
      [type="date"]::-webkit-inner-spin-button {
      display: none;
      }
      [type="date"]::-webkit-calendar-picker-indicator {
      opacity: 0;
      }
      label {
      display: block;
      }
      #doc_birthdate {
          border: 1px solid #c4c4c4;
          border-radius: 5px;
          background-color: #fff;
          padding: 3px 5px;
          box-shadow: inset 0 3px 6px rgba(0,0,0,0.1);
          /* width: 190px; */
          width: 100%;
          height: 45px;
          color:#8c9cad
      }
      #doc_birthdate ::placeholder{
          color:#8c9cad
      }
      .badge{
        text-transform: unset !important;
      }
  </style>