<template>
    <b-row>
      <b-col sm="12">
        <form id="serviceForm" @submit.prevent="handleSubmit" :novalidate="true" enctype="multipart/form-data">
          <b-card class="p-0 shadow" header-tag="header" footer-tag="footer">
            <div class="row">
              <div class="col-md-12">
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="name" class="form-control-label"> {{formTranslation.healthians_packages.booking_address_lbl}} <span class="text-danger">*</span></label>
                      <input
                          id="name"
                        :class="{ ' is-invalid': submitted && $v.service.name.$error }"
                        v-model="service.name"
                        :placeholder="formTranslation.healthians_packages.booking_address_lbl"
                        required="required" name="name" type="text" class="form-control">
                      <div v-if="submitted && !$v.service.name.required"
                          class="invalid-feedback">{{formTranslation.healthians_packages.booking_address_required}}
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3" >
                    <div class="form-group ">
                      <label for="status" class="form-control-label">
                        {{formTranslation.common.status}} <span class="text-danger">*</span></label>
                      <div class="kivi-pr">
                          <multi-select
                            v-model="service.status"
                            :tag-placeholder="formTranslation.service.tag_select_doc_plh"
                            id="status"
                            name="status"
                            :placeholder="formTranslation.service.select_status_plh"
                            label="label"
                            track-by="id"
                            :options="[{ id: 1, label: formTranslation.common.active }, { id:0 , label: formTranslation.common.inactive}]"
                          ></multi-select>
                          <span class="select_clear_btn"  @click="service.status = ''">×</span>
                      </div>
                      <div v-if="submitted && !$v.service.status.required" class="invalid-feedback">
                        {{formTranslation.appointments.status_required}}
                      </div>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group ">
                      <label for="multiservice" class="form-control-label">
                        {{formTranslation.healthians_packages.is_default_address_lbl}} <span class="text-danger">*</span></label>
                      <div class="kivi-pr">
                        <multi-select
                            v-model="service.multiservice"
                            :tag-placeholder="formTranslation.healthians_packages.is_default_address_lbl"
                            id="multiservice"
                            name="multiservice"
                            :placeholder="formTranslation.healthians_packages.is_default_address_lbl"
                            label="label"
                            track-by="id"
                            :options="multiServiceOptions"
                        ></multi-select>
                        <span class="select_clear_btn"  @click="service.multiservice = ''">×</span>
                      </div>
                      <div v-if="submitted && !$v.service.multiservice.required" class="invalid-feedback">
                        {{formTranslation.healthians_packages.is_default_address_required}}
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row mt-3">
              <div class="col-md-12 p-0">
                <div class="d-flex justify-content-end">
                  <button v-if="!loading" class="btn btn-primary rtl-ml-2" type="submit">
                   <i class="fa fa-save"></i> {{ formTranslation.service.save_btn }}
                  </button>
                  <button v-else class="btn btn-primary" type="submit" disabled>
                    <i class="fa fa-sync fa-spin"></i> &nbsp; {{formTranslation.common.loading}}
                  </button>
                  <button type="button" class="btn btn-outline-primary" @click="closeForm" > {{formTranslation.common.cancel}} </button>
                </div>
              </div>
            </div>
          </b-card>
        </form>
      </b-col>
    </b-row>
  </template>
  
  <script>
  
  import VueTimepicker from 'vue2-timepicker'
  import 'vue2-timepicker/dist/VueTimepicker.css'
  import {maxLength, maxValue, minLength, minValue, required, requiredIf} from "vuelidate/lib/validators";
  import {post, get} from "../../config/request";
  import {validateForm } from "../../config/helper";
  
  export default {
    components:{
      VueTimepicker
    },
    data: () => {
      return {
        curency: {},
        oldDoctorList: [],
        serviceSelectAll: [],
        doctorSelectAll: '',
        clinicSelectAll:'',
        cardTitle: 'Add service',
        encounter_id: 0,
        types: [],
        serviceList: [],
        outcomes: [],
        service: {},
        loading: false,
        submitted: false,
        buttonText: '<i class="fa fa-save"></i> Save',
        doctors: [],
        clinic:[],
        clinic_id: 0,
        hideDoctor:false,
        profileImage: '',
        file:'',
        categoryMultiselectLoader:true,
        doctorMultiselectLoader:true,
        time_slots:[],
        multiServiceOptions:[
          {
            id:'no',
            label:'Single'
          },
          {
            id:'yes',
            label:'Multiple'
          }
        ],
        clinicMultiselectLoader:false,
        selected_clinic_id: [],
        service_clinic_id: 0
  
      }
    },
    props:{
      serviceId:[Number,String],
      props_doctor_id:{
        type:[Number,String],
        default() {
          return -1
        }
      }
    },
    validations: {
      service: {
        name: {
          required
        },
        status: {required},
        multiservice:{required},
      },
    },
    mounted() {   
      this.service = this.defaultServiceData();
      if(this.props_doctor_id !== undefined && this.props_doctor_id !== -1 && this.props_doctor_id !== '-1'){
        this.hideDoctor = true;
        this.service.doctor_id = [{
          id:this.props_doctor_id
        }];
        this.clinicList({
                data_type: 'clinics',
                doctor_id:this.props_doctor_id
          });
      }else{
        this.clinicList({
                  data_type: 'clinic_list',
              });
      }
      this.profileImage = window.request_data.kiviCarePluginURL + 'assets/images/kc-demo-img.png';
      this.init();
    },
    methods: {
      changeDurationHandler(event) {
        const duration = parseInt(event.data.HH) * 60 + parseInt(event.data.mm);
        this.service.duration = duration.toString();   
      },
      init: function () {
        this.getTimeSlots()
       
        if (this.$store.state.userDataModule.clinic !== undefined) {
          this.clinic_id = this.$store.state.userDataModule.clinic.id;
          if (this.getUserRole() !== 'doctor') {
            if(!this.hideDoctor){
              this.getDoctorDropdown();
            }
          } else {
            this.service.doctor_id = {
              id: this.$store.state.userDataModule.user.ID,
              label: this.$store.state.userDataModule.user.display_name
            }
          }
        } else {
          this.$store.dispatch("userDataModule/fetchUserData", {});
          setTimeout(() => {
            this.clinic_id = this.$store.state.userDataModule.clinic.id;
            if (this.getUserRole() !== 'doctor') {
              if(!this.hideDoctor){
                this.getDoctorDropdown();
              }
            } else {
              this.service.doctor_id = {
                id: this.$store.state.userDataModule.user.ID,
                label: this.$store.state.userDataModule.user.display_name
              }
            }
          }, 1000);
        }
        this.multiServiceOptions = this.multiServiceOptions.map( (item) => {
          item.label = this.formTranslation.common[item.id];
          return item;
        })
  
        if(this.serviceId != -1){
          this.cardTitle = this.formTranslation.common.edit_service;
          this.buttonText = '<i class="fa fa-save"></i>'+this.formTranslation.common.save;
          this.get_service(this.serviceId)
        }
  
        if(this.$route.params.id !== undefined){
          this.get_service(this.$route.params.id)
        }
      },
      getTimeSlots: function () {
        this.time_slots = [
            {value:5,label:'5min'},
          {value:10,label:'10min'},
          {value:15,label:'15min'},
          {value:20,label:'20min'},
          {value:25,label:'25min'},
          {value:30,label:'30min'},
          {value:35,label:'35min'},
          {value:40,label:'40min'},
          {value:45,label:'45min'},
          {value:50,label:'50min'},
          {value:55,label:'55min'},
          {value:60,label:'1hr'},
          {value:75,label:'1hr 15min'},
          {value:90,label:'1hr 30min'},
          {value:105,label:'1hr 45min'},
          {value:120,label:'2hr'},
          {value:150,label:'2hr 30min'}
        ]
      },
      closeForm(){
        if(this.hideDoctor){
          this.$emit('closeServiceModal')
          this.hideDoctor = false;
        }
        this.$emit('closeForm')
        if(this.$route.params.id !== undefined){
          this.$router.push({name: 'service'});
        }
      },  
      clinicChange(selectedOption) {
        if (this.getUserRole() !== 'doctor') {
          if (this.selected_clinic_id.some(option => option.id === selectedOption.id)){
            const index = this.selected_clinic_id.findIndex(option => option.id === selectedOption.id);
            if (index !== -1) {
              this.selected_clinic_id.splice(index, 1);
            }
          }else{
            this.selected_clinic_id.push(selectedOption);
          }
          let clinic_id = '';
          if(selectedOption !== undefined){
            if(Array.isArray(this.selected_clinic_id)){
              clinic_id = this.selected_clinic_id.map((index)=>{
                return index.id;
              })
            }
          }
          else{
            if(Array.isArray(this.service.clinic_id)){
              clinic_id = this.service.clinic_id.map((index)=>{
              return index.id;
            })
            }else{
              clinic_id = this.service.clinic_id.id
            }
          } 
          this.service.doctor_id = '';
          this.doctorSelectAll = '';
          this.doctorMultiselectLoader = true;
          get('get_static_data', {
            data_type: 'get_users_by_clinic',
            clinic_id: clinic_id,
            telemed_service: this.service.telemed_service,
            type: 'doctor'
          })
              .then((response) => {
                this.doctorMultiselectLoader = false;
                if (response.data.status !== undefined && response.data.status === true) {
                  this.doctors = response.data.data;
                } else {
                  displayErrorMessage(response.data.message)
                }
  
              })
              .catch((error) => {
                this.doctorMultiselectLoader = false;
                console.log(error);
                displayErrorMessage(this.formTranslation.common.internal_server_error)
              })
        }
      },
      uploadProfile() {
        let _this = this;
  
        var custom_uploader = kivicareCustomImageUploader(this.formTranslation)
  
        custom_uploader.on('select', function () {
          var attachment = custom_uploader.state().get('selection').first().toJSON();
          _this.profileImage = attachment.url;
          _this.service.profile_image = attachment.id;
          _this.service.image = _this.profileImage
        });
  
        //Open the uploader dialog
        custom_uploader.open();
      },
      handleSubmit: function () {
        this.loading = true;
  
        this.submitted = true;
        // stop here if form is invalid
        this.$v.$touch();
  
        if (this.$v.service.$invalid) {
          this.loading = false;
          return;
        }

        this.service.patient_id = this.userId;
        
        if (validateForm("serviceForm")) {
          post('kc_save_patient_address', this.service)
            .then((response) => {
              this.loading = false;
              this.submitted = false;
              if (response.data.status !== undefined && response.data.status === true) {
                this.service = this.defaultServiceData();
                displayMessage(response.data.message);
                this.$emit('closeForm');
                this.getService()
                if(this.hideDoctor){
                  this.$emit('closeServiceModal')
                  this.hideDoctor = false;
                }
              } else {
                displayErrorMessage(response.data.message)
              }
            })
            .catch((error) => {
              console.log(error);
              this.loading = false;
              this.submitted = false;
              displayErrorMessage(this.formTranslation.common.internal_server_error)
            })
        }
      },
      defaultServiceData: function () {
        return {
          name: '',
          status: { id: 1, label: this.formTranslation.common.active },
          multiservice:{id:"no",label:this.formTranslation.common.no},
        }
      },
      getDoctorDropdown: function () {
        this.doctorMultiselectLoader = true;
        get('get_static_data', {
          data_type: 'clinic_doctors',
          module_type:'service_module',
          clinic_id: this.service_clinic_id
        }).then((response) => {
          this.doctorMultiselectLoader = false;
          if (response.data.status !== undefined && response.data.status === true) {
            this.doctors = response.data.data;
            this.oldDoctorList = this.doctors;
          } else {
            displayErrorMessage(response.data.message)
          }
        })
          .catch((error) => {
            this.doctorMultiselectLoader = false;
            console.log(error);
            displayErrorMessage(this.formTranslation.common.internal_server_error)
          })
      },
      getService() {
         this.$emit('getServiceData')
      },
      get_service(serviceId){
        if(!serviceId){
          return
        }
        get('kc_get_patient_address', {
          id: serviceId,
          patient_id: this.userId
        })
            .then((response) => {
              if (response.data.status !== undefined && response.data.status === true) {
                //this.service_clinic_id = response.data.data.clinic_id.id;
                this.service.id = response.data.address_data.id;
                this.service.name = response.data.address_data.address;
                this.service.status = response.data.address_status;
                this.service.multiservice = response.data.address_is_default;
                //scroll to top
                const element = this.$el;
                if (element) {
                  element.scrollIntoView({ behavior: "smooth", block: "start" });
                }
              }
            })
            .catch((error) => {
              console.log(error);
              displayErrorMessage(this.formTranslation.widgets.record_not_found);
            })
      },
      clinicList(data){
        this.clinicMultiselectLoader = true;
        get('get_static_data', data)
          .then((response) => {
            this.clinicMultiselectLoader = false;
              if (response.data.status !== undefined && response.data.status === true) {
                  this.clinic = response.data.data;
              }
          })
          .catch((error) => {
            this.clinicMultiselectLoader = false;
              console.log(error);
              displayErrorMessage('Internal server error');
          })
      }
    },
    computed: {
      currency: function() {
        return  this.currencyData
      },
      currencyPrefix: function () {
        if(this.currency !== undefined && this.currency !== null && this.currency !== '') {
          return this.currency.currency_prefix;
        }
      },
      currencyPostfix: function () {
        if(this.currency !== undefined && this.currency !== null && this.currency !== '') {
          return this.currency.currency_postfix;
        }
      },
      clinicId: function () {
        if (this.$store.state.userDataModule.clinic !== undefined) {
            return this.$store.state.userDataModule.clinic.id
        }
      },
      isServiceEdit: function () {
        return !(this.serviceId !== undefined && this.serviceId !== 0 && this.serviceId !== -1);
      },
      userData () {
        return this.$store.state.userDataModule.user;
      },
      userId () {
        return this.$store.state.userDataModule.user.ID;
      },
    },
    watch: {
      serviceId(serviceId, oldVal) {
        if (serviceId !== undefined && serviceId !== 0 && serviceId !== -1) {
          this.cardTitle = this.formTranslation.common.edit_service;
          this.buttonText = '<i class="fa fa-save"></i>'+this.formTranslation.common.save;
          this.get_service(serviceId)        
        }
      },
      doctorSelectAll(value) { 
        if( this.serviceId == undefined || this.serviceId == 0 || this.serviceId == -1 ){
          if (value === 'not_accepted') {
            this.service.doctor_id = [] ;
          } else if(value === 'accepted') {
            this.service.doctor_id = this.doctors ;
          }else{
            this.service.doctor_id = [];
          }
        }
      },
      clinicSelectAll(value){
        if (value === 'not_accepted') {
          this.service.clinic_id = [] ;
        } else {
          this.service.clinic_id = this.clinic ;
        }
        this.clinicChange()
      },
    }
  }
  </script>
  
  <style scoped>
  label{
    display: unset !important;
  }
  </style>