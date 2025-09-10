<template>
  <div>
    
    <div class="page-loader-section" v-if="isLoading">
      <loader-component-2></loader-component-2>
    </div>
    <div v-else>
      <div class="row border-bottom p-2">
        <div class="col-md-12">
          <p class="mb-0 d-flex">
            <span class="font-weight-bold">
              {{ formTranslation.healthians_packages.report_url_lbl }} :&nbsp;
            </span>
            <span v-if="appointmentFormObj.report_url">
              <a :href="appointmentFormObj.report_url" target="_blank">
                {{ formTranslation.healthians_packages.click_to_view_lbl }}
              </a>
            </span>
          </p>
        </div>
        <div class="col-md-12">
          <p class="mb-0 d-flex">
            <span class="font-weight-bold">
              {{ formTranslation.healthians_packages.test_name_lbl }} :&nbsp;
            </span>
            <span v-if="appointmentFormObj.includeTest.length > 0">
              {{ appointmentFormObj.includeTest.map(test => test.product_name).join(', ') }}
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
    name: "CustomerReportModal",
    components:{ModalPopup},
    props:{
        CustomerReportModal:{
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
          report_url: '',
          includeTest: {}
        },
      }
    },
    mounted() {
      this.init();
    },
    methods:{
      init(){
        this.booking_id = this.bookingID;
        this.isLoading = true;

        get('get_customer_report', {booking_id: this.booking_id})
          .then((data) => {
            //console.log('data.data == ?? >>', data.data);
            if(data.data.status !== undefined && data.data.status === true){
              this.appointmentFormObj.report_url = data.data.data.report_url;
              this.appointmentFormObj.includeTest = data.data.data.includeTest;
              displayMessage(data.data.message);
            }else if(data.data.status !== undefined && data.data.status === false){
              displayErrorMessage(data.data.message);
              this.$emit('onBillCancel')
            }
            this.isLoading = false;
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