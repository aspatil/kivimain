<template>
    <b-row>
      <b-col sm="12">
          <b-card class="p-0 shadow" body-class="p-0" header-tag="header" footer-tag="footer">
            <template v-slot:header>
              <b-row class="align-items-center">
                <b-col sm="12" md="4" lg="4">
                  <h3 class="mb-0">{{ formTranslation.healthians_packages.healthians_packages_lbl }}</h3>
                </b-col>
                
                <b-col sm="12" md="4" lg="4">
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
                          class="form-control col-md-5">
                    <button v-if="true" class="col-md-5 btn btn-primary ml-2" type="button" @click="getPartnerProducts()">
                      <i class="fa fa-sync"></i> {{ formTranslation.healthians_packages.check_availibility_lbl }}
                    </button>
                    <button v-else class="col-md-2 btn btn-primary" type="submit" disabled>
                      <i class="fa fa-sync fa-spin"></i>&nbsp; {{ formTranslation.common.loading }}
                    </button>
                  </div>
                </b-col>

                <b-col sm="12" md="4" lg="4">
                  <div class="d-flex justify-content-end">
                    <button type="button" class="btn btn-primary" @click="openPackageCartModal()">
                      <i class="fa fa-shopping-cart"></i> {{ formTranslation.healthians_packages.cart_lbl }} ({{ cart_count }})
                    </button>
                    <button type="button" class="btn btn-primary" @click="$router.go(-1);">
                      <i class="fa fa-angle-double-left"></i> {{ formTranslation.common.back }}
                    </button>
                  </div>
                </b-col>
              </b-row>
            </template>
            
            <checkPackageAvailibilityCard
              :packageDetails="packageModalData"
              :packageDetailsModel="checkPackageAvailibilityModal"
              :zipcode="zipcode"
              v-if="checkPackageAvailibilityModal"
              @closeModal="checkPackageAvailibilityModal=false">
            </checkPackageAvailibilityCard>

            <packageCart
              :packageDetails="packageCartData"
              :packageCartModal="packageCartModal"
              :zipcode="zipcode"
              v-if="packageCartModal"
              @updateCartCount="updateCartCount"
              @closePackageCartModal="packageCartModal=false">
            </packageCart>
  
            <b-row class="page-loader-section" v-if="isLoading">
               <loader-component-2></loader-component-2>
            </b-row>

            <b-row v-else>
              <b-col sm="12" md="12" lg="12">
                <b-row class="align-items-center" v-if="packagesList.length > 0">
                    <div class="col-sm-4 col-md-3 col-lg-3" v-for="(pkg, index) in packagesList" :key="index">
                    <div class="card m-3">
                        <h4 class="card-header">{{pkg.test_name}}</h4>
                        <div class="card-body">
                        <p class="card-text">City: {{pkg.city_name}}</p>
                        <p class="card-text">Price: <del>₹{{pkg.mrp}}</del> ₹{{pkg.price}}</p>
                        <b-button
                            v-if="pkg.in_cart"
                            :disabled="pkg.loading"
                            variant="btn btn-sm btn-danger"
                            data-trigger="hover"
                            :title="formTranslation.common.view"
                            @click="removeFromcart(pkg)">
                            <i :class="pkg.loading ? 'fa fa-spinner fa-spin' : 'fa fa-shopping-cart'"></i>
                            {{ pkg.loading ? formTranslation.healthians_packages.removing_lbl : formTranslation.healthians_packages.remove_from_cart_lbl }}
                        </b-button>
                        <b-button
                            v-else
                            :disabled="pkg.loading"
                            variant="btn btn-sm btn-primary"
                            data-trigger="hover"
                            :title="formTranslation.common.view"
                            @click="addTocart(pkg)">
                            <i :class="pkg.loading ? 'fa fa-spinner fa-spin' : 'fa fa-shopping-cart'"></i>
                            {{ pkg.loading ? formTranslation.healthians_packages.adding_lbl : formTranslation.healthians_packages.add_to_cart_lbl }}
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
          </b-card>
      </b-col>
    </b-row>
  </template>
  
  <script>
  import { get,post } from "../../config/request";
  import ModalPopup from "../../components/Modal/Index"
  import { RouterLink } from "vue-router";
  import checkPackageAvailibilityCard from "../../components/Packages/checkPackageAvailibilityCard";
  import packageCart from "../../components/Packages/packageCart";
  
  export default {
    components: { checkPackageAvailibilityCard, packageCart, ModalPopup, RouterLink },
    data() {
      return {
        isLoading:false,
        isLoadingproductsLoading:false,
        checkPackageAvailibilityModal: false,
        packageCartModal: false,
        packageModalData: {},
        packageCartData: {},
        packagesList: [],
        cart_count: 0,
        zipcode: ''
      };
    },
    mounted() {
      //this.getPartnerProducts();
      this.kcGetHealthiansCartCount();
    },
    methods: {
      kcGetHealthiansCartCount() {
        get('kc_get_healthians_cart_count' )
          .then((data) => {
            if (data.data.status === true) {
              if(data.data.cart_count){
                this.cart_count = data.data.cart_count;
              }
            }
          })
          .catch((error) => {
            displayErrorMessage(this.formTranslation.common.internal_server_error);
          });
      },
      updateCartCount(newCount) {
        this.cart_count = newCount;
      },
      getPartnerProducts() {
        if(this.zipcode === '' || this.zipcode.length !== 6){
          displayErrorMessage(this.formTranslation.healthians_packages.zip_code_required);
          return
        }
        this.isLoading = true;
        this.isLoadingproductsLoading = true;
        get('get_partner_products', {'zipcode': this.zipcode} )
          .then((data) => {
            if (data.data.status === true) {
              if(data.data.data.data){
                this.packagesList = data.data.data.data;
              }else{
                displayErrorMessage('No data found');
              }
            }
            this.isLoading = false;
            this.isLoadingproductsLoading = false;
          })
          .catch((error) => {
            displayErrorMessage(this.formTranslation.common.internal_server_error);
          });
      },
      openPackageModal(pkg) {
        this.packageModalData = pkg;
        this.checkPackageAvailibilityModal = true;
      },
      openPackageCartModal() {
        this.packageCartModal = true;
      },
      removeFromcart(pkg){
        this.$set(pkg, 'loading', true);
        get('kc_delete_cart_item', {'id': pkg.cart_id})
        .then((data) => {
          if(data.data.status){
            displayMessage(data.data.message);
            this.cart_count = data.data.cart_count;
            // Update the in_cart status and cart_id
            pkg.in_cart = false;
            pkg.cart_id = null;
          }else{
            displayErrorMessage(data.data.message);
          }
          this.$set(pkg, 'loading', false);
        })
        .catch((error) => {
          console.log(error);
          this.$set(pkg, 'loading', false);
        })
      },
      addTocart(pkg){
        this.$set(pkg, 'loading', true);
        post('kc_add_to_healthians_cart', pkg)
        .then((data) => {
          if(data.data.status){
            displayMessage(data.data.message);
            this.cart_count = data.data.cart_count;
            // Update the in_cart status and cart_id
            pkg.in_cart = true;
            pkg.cart_id = data.data.cart_id;
          }else{
            displayErrorMessage(data.data.message);
          }
          this.$set(pkg, 'loading', false);
        })
        .catch((error) => {
          console.log(error);
          this.$set(pkg, 'loading', false);
        })
      }
    },
    computed: {
      userData() {
        return this.$store.state.userDataModule.user;
      },
    },
  };
  </script>
  
  <style>
  @media (max-width: 576px){
    .vgt-compact td:before{
      padding-left: 0 !important;
    }
  }
  </style>
  