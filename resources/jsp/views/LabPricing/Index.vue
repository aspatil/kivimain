<template>
  <b-row>
    <b-col sm="12">
      <b-card class="p-0 shadow" body-class="p-0" header-tag="header" footer-tag="footer">
        <template v-slot:header>
          <b-row>
            <b-col sm="4" md="4" lg="4">
              <h3 class="mb-0">Lab Pricing</h3>
            </b-col>
            <b-col sm="8" md="8" lg="8">
              <div class="d-flex justify-content-end">
                <button type="button" class="btn btn-sm btn-primary" @click="$router.go(-1);">
                  <i class="fa fa-angle-double-left"></i> {{ formTranslation.common.back }}
                </button>
                <router-link 
                  v-if="getUserRole() === 'administrator'"
                  class="btn btn-sm btn-primary"
                  :to="{ name: 'lab_pricing_list.create' }">
                  <i class="fa fa-plus"></i> Add Lab Pricing
                </router-link>
              </div>
            </b-col>
          </b-row>
        </template>
        <b-row>
          <b-col sm="12" md="12" lg="12">
            <div class="page-loader-section" v-show="pageLoader">
              <loader-component-2></loader-component-2>
            </div>
            <vue-good-table
              ref="dataTable"
              :columns="LabPricingList.column"
              :rows="LabPricingList.data"
              mode="remote"
              @on-sort-change="onSortChange"
              @on-column-filter="onColumnFilter"
              @on-page-change="onPageChange"
              @on-per-page-change="onPerPageChange"
              :totalRows="totalRows"
              :pagination-options="{ enabled: true, mode: 'pages' }"
              @on-search="globalFilter"
              styleClass="vgt-table striped"
              compactMode
            >
              <template slot="emptystate" class="text-danger text-center">
                {{ formTranslation.common.no_data_found }}
              </template>

              <template slot="table-row" slot-scope="props">
                <div v-if="props.column.field == 'test_name'">{{ props.row.test_name }}</div>
                <div v-else-if="props.column.field == 'price'">Rs. {{ props.row.price }}</div>
                <div v-else-if="props.column.field == 'product_type_id'">{{ props.row.product_type_id }}</div>
                <div v-else-if="props.column.field == 'deal_id'">{{ props.row.deal_id }}</div>
                <div class="btn-group" v-else-if="props.column.field =='actions'">
                  <router-link  v-b-tooltip.hover :title="formTranslation.clinic_schedule.dt_lbl_edit" class="btn btn-sm btn-outline-primary"
                                :to="{ name: 'lab_pricing_list.edit', params: { id: props.row.id } }">
                    <i class="fa fa-pen-alt"></i>
                  </router-link>
                  
                  <button v-if="props.row.user_deactivate == 'no' && getUserRole() === 'administrator'" v-b-tooltip.hover :title="formTranslation.common.verified"  class="btn btn-sm btn-outline-primary" @click="verifyPopupModal = true;verifyModalData=props.row">
                    <i class="fas fa-check-circle"></i>
                  </button>
                  <button v-b-tooltip.hover :title="formTranslation.clinic_schedule.dt_lbl_dlt" :id="'lab_pricing_delete_'+props.index + 1" class="btn btn-outline-danger btn-sm"
                          @click="deleteReceptionistData(props.index + 1)"><i
                      class="fa fa-trash"></i></button>
                </div>
              </template>
            </vue-good-table>
          </b-col>
        </b-row>
      </b-card>
    </b-col>

   
  </b-row>
</template>

<script>
import { get } from "../../config/request";

export default {
  data() {
    return {
      openModal: false,
      selectedOrder: null,
      pageLoader: true,
      LabPricingList: {
        data: [],
        column: [
          { field: "test_name", label: "Test Name" },
          { field: "price", label: "Price", width: "150px" },
          { field: "product_type_id", label: "Product Type ID", width: "150px" },
          { field: "deal_id", label: "Deal ID", width: "250px" },
          { field: "actions", label: "Actions", sortable: false },
        ],
      },
      serverParams: {
        columnFilters: {},
        sort: [],
        page: 1,
        perPage: 10,
        searchTerm: "",
      },
      totalRows: 0,
    };
  },
  methods: {
    getServiceData() {
      this.pageLoader = true;
      get("lab_pricing_list", this.serverParams)
        .then((data) => {
          console.log(data);
          this.pageLoader = false;
          if (data.data.status) {
            this.LabPricingList.data = data.data.pricinglist;
            this.totalRows = data.data.total_rows;
          } else {
            this.LabPricingList.data = [];
            this.totalRows = 0;
          }
        })
        .catch(() => {
          this.pageLoader = false;
        });
    },

    deleteReceptionistData: function (index) {
      if (this.LabPricingList.data[index - 1] !== undefined) {
        console.log(index);
        let ele = $('#lab_pricing_delete_'+index);
        $.confirm({
          title: this.formTranslation.clinic_schedule.dt_are_you_sure,
          content: 'Press yes to delete Lab Pricing',
          type: 'red',
          buttons: {
            ok: {
              text:this.formTranslation.common.yes,
              btnClass: 'btn-danger',
              keys: ['enter'],
              action: () => {
                ele.prop('disabled',true);
                $(ele).find('i').removeClass('fa fa-trash')
                $(ele).find('i').addClass('fa fa-sync fa-spin')
                get('lab_pricing_delete', {
                  id: this.LabPricingList.data[index - 1].id
                })
                    .then((data) => {
                      ele.prop('disabled',false);
                      $(ele).find('i').removeClass('fa fa-sync fa-spin')
                      $(ele).find('i').addClass('fa fa-trash')
                      if (data.data.status !== undefined && data.data.status === true) {
                        this.LabPricingList.data.splice((index - 1), 1);
                        displayMessage(data.data.message);
                      }
                    })
                    .catch((error) => {
                      ele.prop('disabled',false);
                      $(ele).find('i').removeClass('fa fa-sync fa-spin')
                      $(ele).find('i').addClass('fa fa-trash')
                      console.log(error);
                      displayErrorMessage(this.formTranslation.common.internal_server_error);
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
    modalClose() {
      this.openModal = false;
      this.selectedOrder = null;
    },
    formatAddress(address) {
      return address
        ? `${address.first_name || 'N/A'} ${address.last_name || 'N/A'}, ${address.address_1 || 'N/A'} ${address.address_2 || ''}, ${address.city || 'N/A'}, ${address.state || 'N/A'}, ${address.postcode || 'N/A'} - ${address.country || 'N/A'}`
        : 'No address available';
    },
    onPageChange({ currentPage }) {
      this.serverParams.page = currentPage;
      this.getServiceData();
    },
    onPerPageChange({ currentPerPage }) {
      this.serverParams.perPage = currentPerPage;
      this.getServiceData();
    },
    onSortChange({ sort }) {
      this.serverParams.sort = sort;
      this.getServiceData();
    },
    onColumnFilter({ columnFilters }) {
      this.serverParams.columnFilters = columnFilters;
      this.getServiceData();
    },
    globalFilter({ searchTerm }) {
      this.serverParams.searchTerm = searchTerm;
      this.getServiceData();
    },
  },
  mounted() {
    this.getServiceData();
  },
};
</script>

<style scoped></style>
