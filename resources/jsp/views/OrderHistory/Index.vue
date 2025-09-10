<template>
  <b-row>
    <b-col sm="12">
      <b-card class="p-0 shadow" body-class="p-0" header-tag="header" footer-tag="footer">
        <template v-slot:header>
          <b-row>
            <b-col sm="12" md="8" lg="8">
              <h3 class="mb-0">Order History</h3>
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
              :columns="serviceList.column"
              :rows="serviceList.data"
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
                <div v-if="props.column.field == 'order_id'">{{ props.formattedRow.order_id }}</div>
                <div v-else-if="props.column.field == 'order_date'">
                  {{ formatOrderDate(props.row.order_date) }}
                </div>
                <div v-else-if="props.column.field == 'order_status'">
                  <span :class="getStatusClass(props.row.order_status)">
                    {{ props.row.order_status }}
                  </span>
                </div>
                <div v-else-if="props.column.field == 'total_amount'">
                  ${{ props.row.total_amount }}
                </div>
                <div v-else-if="props.column.field == 'items'">
                  <ul>
                    <li v-for="(item, index) in props.row.items" :key="index">
                      {{ item.product_name }} ({{ item.quantity }})
                    </li>
                  </ul>
                </div>
                <div v-else-if="props.column.field == 'actions'">
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-primary"
                    @click="viewOrderDetails(props.row)"
                  >
                    <i class="fa fa-eye"></i> View
                  </button>
                </div>
              </template>
            </vue-good-table>
          </b-col>
        </b-row>
      </b-card>
    </b-col>

    <!-- Simple Modal Popup for Order Details -->
    <b-modal
      :id="'orderDetailsModal'"
      :size="'lg'"
      :hide-footer="true"
      v-model="openModal"
      centered
      no-close-on-esc
      no-close-on-backdrop
    >
      <template v-slot:modal-header>
        <h5 class="modal-title">Order Details</h5>
        <button type="button" class="close" @click="modalClose">
          <span aria-hidden="true">&times;</span>
        </button>
      </template>
      <template v-slot:default>
        <div v-if="selectedOrder">
          <h5>Product Details</h5>
          <ul>
            <li v-for="(item, index) in selectedOrder.items" :key="index">
              {{ item.product_name }} × {{ item.quantity }}
            </li>
          </ul>
          <h5>Amount Details</h5>
          <table class="table">
            <tr><td>Subtotal:</td><td>{{ selectedOrder.subtotal }}</td></tr>
            <tr><td>Shipping:</td><td>{{ selectedOrder.shipping_total }}</td></tr>
            <tr><td>Tax:</td><td>{{ selectedOrder.tax }}</td></tr>
            <tr><td>Total:</td><td>{{ selectedOrder.total }}</td></tr>
          </table>
          <h5>Shipping Address</h5>
          <p>{{ formatAddress(selectedOrder.shipping_address) }}</p>
          <h5>Billing Address</h5>
          <p>{{ formatAddress(selectedOrder.billing_address) }}</p>
        </div>
      </template>
    </b-modal>
  </b-row>
</template>

<script>
import { get } from "../../config/request";

export default {
  data() {
    return {
      openModal: false, // Controls the visibility of the modal
      selectedOrder: null,
      pageLoader: true,
      serviceList: {
        data: [],
        column: [
          { field: "order_id", label: "ORDER ID", width: "150px" },
          { field: "order_date", label: "DATE" },
          { field: "order_status", label: "STATUS", width: "150px" },
          { field: "total_amount", label: "TOTAL", width: "150px" },
          { field: "items", label: "ITEMS" },
          { field: "actions", label: "ACTIONS", sortable: false },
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
      get("kc_get_order_history", this.serverParams)
        .then((data) => {
          this.pageLoader = false;
          if (data.data.status) {
            this.serviceList.data = data.data.orders;
            this.totalRows = data.data.total_rows;
          } else {
            this.serviceList.data = [];
            this.totalRows = 0;
          }
        })
        .catch(() => {
          this.pageLoader = false;
        });
    },
    formatOrderDate(orderDate) {
      return new Date(orderDate).toLocaleDateString();
    },
    getStatusClass(status) {
      return {
        processing: "badge badge-warning",
        completed: "badge badge-success",
        cancelled: "badge badge-danger",
      }[status] || "badge badge-secondary";
    },
    viewOrderDetails(order) {
      this.selectedOrder = order;
      this.openModal = true; // Show modal
    },
    modalClose() {
      this.openModal = false; // Close the modal
      this.selectedOrder = null; // Reset the selected order
    },
    formatAddress(address) {
      // return `${address.first_name} ${address.last_name}, ${address.address_1} ${address.address_2 || ""}, ${address.city}, ${address.state}, ${address.postcode} - ${address.country}`;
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

<style scoped>
</style>
