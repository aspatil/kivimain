<template>
    <div>
      <div class="page-loader-section" v-if="isLoading">
        <loader-component-2></loader-component-2>
      </div>
      <div v-else>
        <div class="row border-bottom p-2">
          <div class="col-md-6">
            <p class="mb-0 d-flex">
              <span class="font-weight-bold">
                {{ formTranslation.healthians_packages.booking_id }} :&nbsp;
              </span>
              <span>
                {{ appointmentFormObj.booking_id }}
              </span>
            </p>
          </div>
          <div class="col-md-6">
            <p class="mb-0 d-flex">
              <span class="font-weight-bold">
                {{ formTranslation.healthians_packages.booking_status_lbl }} :&nbsp;
              </span>
              <span>
                {{ appointmentFormObj.booking_status }}
              </span>
            </p>
          </div>
        </div>
        <div class="row border-bottom p-2">
          <div class="col-md-6">
            <p class="mb-0 d-flex">
              <span class="font-weight-bold">
                {{ formTranslation.healthians_packages.customer_id_lbl }} :&nbsp;
              </span>
              <span>
                {{ appointmentFormObj.vendor_customer_id }}
              </span>
            </p>
          </div>
          <div class="col-md-6">
            <p class="mb-0 d-flex">
              <span class="font-weight-bold">
                {{ formTranslation.healthians_packages.test_name_lbl }} :&nbsp;
              </span>
              <span>
                {{ appointmentFormObj.test_list.test_name }}
              </span>
            </p>
          </div>
        </div>
      </div>
    </div>
</template>
  
  <script>
  import ModalPopup from '../Modal/Index';
  import {get} from "../../config/request";
  export default {
    name: "BookingStatusModal",
    components:{ModalPopup},
    props:{
        BookingStatusModal:{
        type:[Boolean],
        default(){
          return false
        }
      },
      bookingID : {
        type: [ String, Number ],
        default() {
            return 0
        }
      },
    },
    data: () => {
      return {
        isLoading: false,
        booking_id: '',
        appointmentFormObj: {
            booking_id: '',
            booking_status: '',
            vendor_customer_id: '',
            test_list: {},
        },
      }
    },
    mounted() {
      this.init();
    },
    methods:{
      init(){
        this.booking_id = this.bookingID;
        this.isLoading= true;
        get('get_booking_status', {booking_id: this.booking_id})
          .then((data) => {
              if (data.data.status !== undefined && data.data.status === false && data.data.message !== undefined) {
                displayErrorMessage(data.data.message)
                setTimeout(()=>{
                  this.closeModal()
                },300)
              }else if(data.data.data.booking_id !== undefined){
                this.appointmentFormObj.booking_id = data.data.data.booking_id;
                this.appointmentFormObj.booking_status = data.data.data.booking_status;
                this.appointmentFormObj.vendor_customer_id = data.data.data.customer[0].vendor_customer_id;
                this.appointmentFormObj.test_list = data.data.data.customer[0].test_list[0];
              }
              this.isLoading= false;
              if (data.data.status !== undefined && data.data.status === true) {
                  displayMessage(data.data.data.message);
              }
          })
          .catch((error) => {
              console.log(error);
          })
          
      },
      closeModal(){
        this.$emit('closeModal')
      }
    },
  }
  </script>
  
  <style scoped>
  
  </style>