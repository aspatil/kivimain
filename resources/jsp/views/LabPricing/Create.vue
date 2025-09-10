<template>
    <b-row>
      <div class="page-loader-section" v-if="formLoader">
        <loader-component-2></loader-component-2>
      </div>
        <b-col sm="12">
            <form id="labPricingDataForm" @submit.prevent="handleSubmit" :novalidate="true">
                <b-card class="p-0 shadow" header-tag="header" footer-tag="footer">
                    <template v-slot:header>
                        <b-row>
                            <b-col sm="12" md="8" lg="8">
                                <h3 class="mb-0">Add New Lab Pricing</h3>
                            </b-col>
                            <b-col sm="12" md="4" lg="4">
                                <div class="d-flex justify-content-end">
                                    <button type="button" class="btn btn-sm btn-primary" @click="$router.go(-1);">
                                        <i class="fa fa-angle-double-left"></i> {{formTranslation.common.back}}
                                    </button>
                                </div>
                            </b-col>
                        </b-row>
                    </template>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="test_name" class="form-control-label">Test Name
                                <span class="text-danger">*</span></label>
                                <input id="test_name"
                                       :class="{ ' is-invalid': submitted && $v.labPricingData.test_name.$error }"
                                       v-model="labPricingData.test_name" 
                                       placeholder="Test Name"
                                       required="required" 
                                       name="test_name" 
                                       type="text" 
                                       class="form-control">
                                <div v-if="submitted && !$v.labPricingData.test_name.required"
                                     class="invalid-feedback">Test Name is Required
                                </div>
                                <div
                                    v-else-if="submitted"
                                    class="invalid-feedback">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="product_type_id" class="form-control-label">
                                    Product Type ID <span class="text-danger">*</span>
                                </label>
                                <input id="product_type_id"
                                       :class="{ ' is-invalid': submitted && $v.labPricingData.product_type_id.$error }"
                                       v-model="labPricingData.product_type_id" 
                                       placeholder="Product Type ID"
                                       required="required" name="product_type_id" type="number" class="form-control">
                                <div v-if="submitted && !$v.labPricingData.product_type_id.required"
                                     class="invalid-feedback">
                                     Product Type ID  is Required
                                </div>
                                <div
                                    v-else-if="submitted"
                                    class="invalid-feedback"> 
                                </div>
                            </div>
                        </div>
                       
                    </div>


                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="deal_id" class="form-control-label">Deal ID
                                <span class="text-danger">*</span></label>
                                <input id="deal_id"
                                       :class="{ ' is-invalid': submitted && $v.labPricingData.deal_id.$error }"
                                       v-model="labPricingData.deal_id" 
                                       placeholder="Deal ID"
                                       required="required" 
                                       name="deal_id" 
                                       type="text" 
                                       class="form-control">
                                <div v-if="submitted && !$v.labPricingData.deal_id.required"
                                     class="invalid-feedback">Deal ID  is Required
                                </div>
                                <div
                                    v-else-if="submitted"
                                    class="invalid-feedback"> 
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="price" class="form-control-label">
                                    Price <span class="text-danger">*</span>
                                </label>
                                <input id="price"
                                       :class="{ ' is-invalid': submitted && $v.labPricingData.price.$error }"
                                       v-model="labPricingData.price" 
                                       placeholder="Price"
                                       required="required" name="price" type="number" class="form-control">
                                       
                                       <input
    v-model="labPricingData.id"
    type="hidden"
    name="id"
    class="form-control">   
                                <div v-if="submitted && !$v.labPricingData.price.required"
                                     class="invalid-feedback">
                                     price  is Required
                                </div>
                                <div
                                    v-else-if="submitted"
                                    class="invalid-feedback">
                                </div>
                            </div>
                        </div>
                       
                    </div>

                    

                    
                    <template v-slot:footer>
                        <div class="row p-0">
                            <div class="col-md-12 p-0">
                                <div class="d-flex justify-content-end">
                                    <button v-if="!loading" class="btn btn-primary" type="submit"
                                            > <i class="fa fa-save"></i> {{ formTranslation.receptionist.save_btn }} </button>
                                    <button v-else class="btn btn-primary" type="submit" disabled>
                                        <i class="fa fa-sync fa-spin"></i>&nbsp; {{formTranslation.common.loading}}
                                    </button>
                                    <button type="button" class="btn btn-outline-primary" @click="$router.go(-1);"> {{formTranslation.common.cancel}}</button>
                                </div>
                            </div>
                        </div>
                    </template>
                </b-card>
            </form>
        </b-col>
    </b-row>
</template>

<script>
import VuePhoneNumberInput from 'vue-phone-number-input';
import 'vue-phone-number-input/dist/vue-phone-number-input.css';
import {
    required,
    numeric,
    requiredIf,
    alpha,
    minLength,
    maxLength,
    minValue,
    maxValue
} from "vuelidate/lib/validators";
import {post,get} from "../../config/request";
import {validateForm, randomString, phoneNumber, alphaSpace, emailValidate} from "../../config/helper";

export default {
    components: {
        VuePhoneNumberInput,
    },
    data: () => {
        return {
            labPricingData: {},
            loading: false,
            submitted: false,
            qualificationSubmitted: false,
            cardTitle: 'Add Lab Pricing',
            buttonText: '<i class="fa fa-save"></i> Save',
            // price_type: ['range', 'fixed'],
            // randomString: randomString(8),
        //   imagePreview: pluginBASEURL + 'assets/images/kc-demo-img.png',
          formLoader:false,
        //   clinicMultiselectLoader:true,
        //   defaultCountryCode: null,
        //   defaultUserRegistrationFormSettingData: 'on',
        }
    },
    mounted() {
        // this.getCountryCodeData();
        // this.getUserRegistrationFormData();
        this.labPricingData = this.defaultlabPricingData();
        this.init();
    },
    validations: {
        labPricingData: {
            test_name: {
                required,
            },
            product_type_id: {
                required,
            },
            deal_id: {
                required,
            },
            price: {
                required,
            },
        }
    },
    methods: {
        contactUpdateHandaler: function (val) {
            // this.labPricingData.country_code = val.countryCode;
            // this.labPricingData.country_calling_code = val.countryCallingCode;
        },
        init: function () {
    if (this.$route.params.id !== undefined) {
        this.formLoader = true;
        get('lab_pricing_edit', { id: this.$route.params.id })
            .then((response) => {
                if (response.data.status === true) {
                    this.labPricingData = {
                        ...this.defaultlabPricingData(), // Use default structure
                        ...response.data.lab_pricing_data, // Merge with response data
                        id: response.data.lab_pricing_data.id || this.$route.params.id, // Ensure ID is set
                    };
                    this.formLoader = false;
                }
            })
            .catch((error) => {
                this.formLoader = false;
                console.error(error);
                displayErrorMessage(this.formTranslation.widgets.record_not_found);
            });
    }
},

        
        defaultlabPricingData: function () {
            var oneYearFromNow = new Date();
            oneYearFromNow.setFullYear(oneYearFromNow.getFullYear() - 18);
            return {
                id: '',
                test_name: '',
                product_type_id: '',
                price: '',
                deal_id: '',
                            }
        },
        handleSubmit: function () {
            this.loading = true;

            this.submitted = true;

            // stop here if form is invalid
            this.$v.$touch();
            this.$nextTick(() => {
              if (document.querySelector('.is-invalid') !== null && document.querySelector('.is-invalid') !== undefined) {
                document.querySelector('.is-invalid').scrollIntoView({block: "center", behavior: "smooth"})
              } else if (document.querySelector('.invalid-feedback') !== null && document.querySelector('.invalid-feedback') !== undefined) {
                document.querySelector('.invalid-feedback').scrollIntoView({block: "center", behavior: "smooth"})
              }
            })
            if (this.$v.labPricingData.$invalid) {
                this.loading = false;
                return;
            }

            // this.labPricingData.dob = moment(this.labPricingData.dob).format("YYYY-MM-DD");

            if (validateForm("labPricingDataForm")) {
                post('lab_pricing_save', this.labPricingData)
                    .then((response) => {
                        this.loading = false;
                        if (response.data.status !== undefined && response.data.status === true) {
                            displayMessage(response.data.message);
                            this.$router.push({name: 'lab_pricing_list'});
                        } else {
                            // this.labPricingData.dob = new Date(this.labPricingData.dob + ' 00:00');
                            displayErrorMessage(response.data.message)
                        }

                    })
                    .catch((error) => {
                        console.log(error);
                        this.loading = false;
                        displayErrorMessage(this.formTranslation.common.internal_server_error)
                    })
            }
        },
        // getCountryCodeData: function () {
        //     get('get_country_code_settings_data', {})
        //         .then((response) => {
        //             if (response.data.status !== undefined && response.data.status === true) {
        //                 this.defaultCountryCode = response.data.data.country_code;
        //             }
        //         })
        //         .catch((error) => {
        //             console.log(error);
        //             displayErrorMessage(this.formTranslation.common.internal_server_error);
        //         })
        // },
        // getUserRegistrationFormData: function () {
        //     get('get_user_registration_form_settings_data', {})
        //         .then((response) => {
        //             if (response.data.status !== undefined && response.data.status === true) {
        //                 this.defaultUserRegistrationFormSettingData = response.data.data.userRegistrationFormSettingData;
        //             }
        //         })
        //         .catch((error) => {
        //             console.log(error);
        //             displayErrorMessage(this.formTranslation.common.internal_server_error);
        //         })
        // },
    },
    computed: {
        // userData() {
        //     return this.$store.state.userDataModule.user;
        // },
        // clinics() {
        //     this.clinicMultiselectLoader = false;
        //     return this.$store.state.clinic
        // },
        // formTranslation: function () {
        //     return this.$store.state.staticDataModule.langTranslateData ;
        // }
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
</style>