<template>
    <b-row>
      <b-col sm="12">
        <b-card class="p-0 shadow" body-class="p-0" header-tag="header" footer-tag="footer">
          <template v-slot:header>
            <b-row>
              <b-col sm="12" md="8" lg="8">
                <h3 class="mb-0">{{formTranslation.healthians_packages.booking_address_lbl}}</h3>
              </b-col>
              <b-col sm="12" md="4" lg="4" v-if="getUserRole() === 'patient'">
                <div class="d-flex justify-content-end">
                  <button class="btn btn-sm btn-primary" @click="handleServiceDataForm({})">
                    <i v-if="!visible" class="fa fa-plus"></i> <i v-else class="fa fa-minus"></i>
                    {{ ( visible ? formTranslation.service.close_form_btn : formTranslation.healthians_packages.add_booking_address_lbl ) }}
                  </button>
                </div>
              </b-col>
            </b-row>
          </template>
          <b-collapse id="static-data-add-tab" :visible="showAddForm">
            <Create :serviceId="-1" @getServiceData="getServiceData" @closeForm="closeForm" v-if="showAddForm"></Create>
          </b-collapse>
          <b-collapse id="static-data-edit-tab" class="mt-2" :visible="showEditForm">
            <Create :serviceId="serviceId" @getServiceData="getServiceData" @closeForm="closeForm"
                    v-if="serviceId && showEditForm"></Create>
          </b-collapse>
          <b-row>
            <b-col sm="12" md="12" lg="12">
              <div class="page-loader-section" v-show="pageLoader">
                <loader-component-2></loader-component-2>
              </div>
              <div >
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
                    :pagination-options="{
                       enabled: true,
                       mode: 'pages',
                    }"
                    @on-search="globalFilter"
                    styleClass="vgt-table striped"
                    compactMode
                >
                  <div slot="emptystate" class="text-danger text-center">
                    {{formTranslation.common.no_data_found}}
                  </div>
                  <template slot="column-filter" slot-scope="{ column, updateFilters }">
                    <div v-if="column.field === 'service_type'">
                      <select class="vgt-select" v-model="serverParams.columnFilters.service_type"  @change="(value) => updateFilters(column, serverParams.columnFilters.service_type)">
                        <option value="">{{ column.filterOptions.placeholder }}</option>
                        <option v-for="(value,index) in serviceCategory" :value="value.value" :key="index">{{value.text}}</option>
                      </select>
                    </div>
                  </template>
                  <!-- <div slot="selected-row-actions">
                    <div class="d-flex justify-content-end align-items-center">
                      <select class="form-control form-control-sm" v-model="globalCheckboxApplyData.action_perform">
  
                        <option v-for="(option, index) in globalCheckboxApplyDataActions" :value="option.value">{{ option.label
                        }}</option>
                      </select>
                      <button class="ml-2 btn btn-sm btn-primary" @click="confirmDelete">
                        {{ formTranslation.common.apply }}
                      </button>
                    </div>
                  </div> -->
                  <template slot="table-row" slot-scope="props">
                    <div v-if="props.column.field == 'name'" class="d-flex align-items-center">
                      {{props.formattedRow.name}}
                    </div>
                    <div v-else-if="props.column.field == 'status'" class="d-flex justify-content-start align-items-center">
                      <!-- <b-form-checkbox
                          v-if="getUserRole() === 'patient'"
                          v-model="props.row.status"
                          name="check-button"
                          switch
                          value="1"
                          size="lg"
                          unchecked-value="0"
                          :id="'status_change_' + props.row.id"
                          @change="changeModuleValueStatus({module_type:'doctor_service',id: props.row.id,value:props.row.status})"
                      >
                      </b-form-checkbox> -->
                      <div>
                        <span class="badge badge-success" v-if="props.row.status == '1'"> {{formTranslation.common.active}} </span>
                        <span class="badge badge-danger" v-else> {{formTranslation.common.inactive}} </span>
                      </div>
                    </div>
                    <div v-else-if="props.column.field == 'is_default'" class="d-flex justify-content-start align-items-center">
                      <div>
                        <span class="badge badge-success" v-if="props.row.is_default == '1'"> {{formTranslation.common.yes}} </span>
                        <span class="badge badge-danger" v-else> {{formTranslation.common.no}} </span>
                      </div>
                    </div>
                    <div class="btn-group" v-else-if="props.column.field =='actions'">
                      <button type="button" v-b-tooltip.hover :title="formTranslation.clinic_schedule.dt_lbl_edit" v-if="getUserRole() === 'patient'"
                              @click="editServiceData(props.row, props.row.id)" class="btn btn-sm btn-outline-primary">
                        <i class="fa fa-pen-alt"></i>
                      </button>
                      <button v-b-tooltip.hover :title="formTranslation.clinic_schedule.dt_lbl_dlt" v-if="getUserRole() === 'patient'"
                              class="btn btn-outline-danger btn-sm"
                              @click="deleteServiceData(props)">
                      <i class="fa fa-trash"></i></button>
                    </div>
                    <div class="btn-group" v-else-if="props.column.field =='duration'">
                      {{formatDuration(props.row.duration)}}
                    </div>
                    <div v-else>
                      {{ props.formattedRow[props.column.field] }}
                    </div>
                  </template>
                </vue-good-table>
              </div>
            </b-col>
          </b-row>
        </b-card>
      </b-col>
    </b-row>
  </template>
  
  <script>
  
  import {post, get} from "../../config/request";
  import Create from "../BookingAddress/Create";
  
  export default {
    components: {Create},
    data: () => {
      return {
        visible: false,
        showEditForm: false,
        showAddForm: false,
        pageLoader: true,
        serviceList: {
          data:[],
          column:[]
        },
        sessionEdit: false,
        serviceId: -1,
        editSessionDataIndex: "",
        serverParams: {
          columnFilters: {
            id:'',
            name:'',
            status:'',
            is_default:''
          },
          sort: [
            {
              field: '',
              type: ''
            }
          ],
          page: 1,
          perPage: 10,
          searchTerm:'',
          type:'list'
        },
        oldServerParams:{
          columnFilters:{
  
          },
          searchTerm:'',
          perPage:10
        },
        totalRows: 0,
        serviceCategory:[],
        globalCheckboxApplyData: {},
        globalCheckboxApplyDataActions: [
  
        ]
      }
    },
    mounted() {
      this.init();
    },
    methods: {
      // changeDurationHandler(event) {
      //   const duration = parseInt(event.data.HH) * 60 + parseInt(event.data.mm);
      //   this.serverParams.columnFilters.duration = duration.toString();
      // },
      init: function () {
        this.serviceList = this.defaultServiceList()
        this.getServiceData();
        this.globalCheckboxApplyData = this.defaultGlobalCheckboxApplyData()
        this.globalCheckboxApplyDataActions = this.defaultGlobalCheckboxApplyDataActions()
      },
      defaultServiceList: function () {
        return {
          column: [
            {
              field: 'id',
              width:'150px',
              label: this.formTranslation.common.id,
              filterOptions: {
                enabled: true,
                placeholder: this.formTranslation.common.id,
                filterValue: '',
              }
            },
            {
              field: 'address',
              label: this.formTranslation.healthians_packages.booking_address_lbl,
              filterOptions: {
                enabled: true,
                placeholder: this.formTranslation.healthians_packages.booking_address_lbl,
                filterValue: '',
              }
            },
            {
              field: 'status',
              width:'150px',
              label: this.formTranslation.service.dt_lbl_status,
              filterOptions: {
                enabled: true,
                placeholder: this.formTranslation.static_data.dt_lbl_plh_sr_fltr_status,
                filterValue: '',
                filterDropdownItems: [
                  { value: 'active', text: this.formTranslation.common.active },
                  { value: 'inactive', text: this.formTranslation.common.inactive } ]
              },
            },
            {
              field: 'is_default',
              width:'150px',
              label: this.formTranslation.healthians_packages.is_default_address_lbl,
              filterOptions: {
                enabled: true,
                placeholder: this.formTranslation.healthians_packages.is_default_address_lbl,
                filterValue: '',
                filterDropdownItems: [
                  { value: 'yes', text: this.formTranslation.common.yes },
                  { value: 'no', text: this.formTranslation.common.no } ]
              }
            },
            {
              field: 'actions',
              sortable:false,
              label: this.formTranslation.service.dt_lbl_action
            }
          ],
          data: []
        }
      },
      getServiceData: function () {
        this.pageLoader = true;
        get('kc_get_patient_address', this.serverParams)
            .then((data) => {
              this.pageLoader = false;
              if (data.data.status !== undefined && data.data.status === true) {
  
                this.serviceList.data = [];
                this.serviceList.data = data.data.address_data
                this.totalRows = data.data.total_rows;
              } else {
                this.pageLoader = false;
                this.serviceList.data = [];
                this.totalRows = 0;
              }
            })
            .catch((error) => {
              this.pageLoader = false;
              console.log(error);
              displayErrorMessage(this.formTranslation.common.internal_server_error);
            })
      },
  
      defaultGlobalCheckboxApplyData() {
        return {
          action_perform: 'delete',
          module: 'doctor_service',
          data: []
        }
      },
  
      defaultGlobalCheckboxApplyDataActions: function () {
        return [
          {
            value: "active",
            label: this.formTranslation.service.dt_active
          },
          {
            value: "inactive",
            label: this.formTranslation.service.dt_inactive
          },
          {
            value: "delete",
            label: this.formTranslation.clinic_schedule.dt_lbl_dlt
          },
        ]
      },
  
      confirmDelete() {
        let content = '';
        if (this.globalCheckboxApplyData.action_perform === 'delete') {
          content = this.formTranslation.common.py_delete;
        } else if (this.globalCheckboxApplyData.action_perform === 'active' || this.globalCheckboxApplyData.action_perform === 'inactive') {
          content = this.formTranslation.common.py_status;
        }
        $.confirm({
          title: this.formTranslation.clinic_schedule.dt_are_you_sure,
          content: content,
          type: 'red',
          buttons: {
            ok: {
              text: this.formTranslation.common.yes,
              btnClass: 'btn-danger',
              keys: ['enter'],
              action: () => {        
                this.globalCheckboxApply();
              }
            },
            cancel:{
              text:this.formTranslation.common.cancel
            }
          }
        });
      },
  
      globalCheckboxApply() {
        this.pageLoader = true;
        post('module_wise_multiple_data_update', this.globalCheckboxApplyData)
          .then((data) => {
            this.pageLoader = false;
            if (data.data.status !== undefined && data.data.status === true) {
              displayMessage(data.data.message);
              this.getServiceData();
            } else {
              displayErrorMessage(data.data.message)
            }
          })
          .catch((error) => {
            this.pageLoader = true;
            console.log(error);
          })
      },
      
      updateParams: function(newProps) {
        this.serverParams = Object.assign({}, this.serverParams, newProps);
        this.getServiceData()
      },
  
      onPageChange(params) {
        this.updateParams({page: params.currentPage});
      },
  
      onPerPageChange(params) {
        if(this.oldServerParams.perPage === params.currentPerPage){
          return ;
        }
        this.oldServerParams.perPage = params.currentPerPage;
        this.updateParams({perPage: params.currentPerPage,page: params.currentPage});
      },
  
      onSortChange(params) {
        this.updateParams({
          sort: params,
        });
      },
      globalFilter:_.debounce(function(params) {
  
        if(this.oldServerParams.searchTerm === params.searchTerm){
          return;
        }
        this.oldServerParams.searchTerm = params.searchTerm;
        this.updateParams({searchTerm: params.searchTerm,perPage: this.serverParams.perPage,page: 1});
      },300),
      onColumnFilter:_.debounce(function(params) {
        var emptyValue =  true;
        var emptyValue2 = true;
        Object.values(params.columnFilters).map(function (value, index, array){
          if(value){
            emptyValue = false;
          }
        })
        Object.values(this.oldServerParams.columnFilters).map(function (value, index, array){
          if(value){
            emptyValue2 = false;
          }
        })
        if(!emptyValue || !emptyValue2){
          this.oldServerParams.columnFilters = Object.assign({}, params.columnFilters)
          this.updateParams({columnFilters:params.columnFilters,perPage: this.serverParams.perPage,page: 1});
        }
      },300),
      deleteServiceData: function (data) {
        if (data.index !== undefined) {
          $.confirm({
            title: this.formTranslation.clinic_schedule.dt_are_you_sure ,
            content: this.formTranslation.common.deleting_services,
            type: 'red',
            buttons: {
              ok: {
                text:this.formTranslation.common.yes,
                btnClass: 'btn-danger',
                keys: ['enter'],
                action: () => {
                  get('kc_delete_patient_address', {
                    id: data.row.id
                  })
                    .then((response) => {
                      if (response.data.status !== undefined && response.data.status === true) {
                        this.serviceList.data.splice(data.index, 1);
                        displayMessage(response.data.message);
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
                text:this.formTranslation.common.cancel
              }
            }
          });
        }
      },
      editServiceData: function (data, collapseID) {
        this.serviceId = collapseID
        this.showAddForm = false
        this.showEditForm = true
        this.visible = false
      },
      handleServiceDataForm() {
        if (!this.showAddForm) {
          this.visible = true
          this.showAddForm = true
          this.showEditForm = false
        } else {
          this.visible = false
          this.showAddForm = false
          this.showEditForm = false
        }
      },
      closeForm() {
        this.visible = false
        this.serviceId = -1;
        this.showAddForm = false
        this.showEditForm = false
      },
      formatDuration(duration){
        if(!duration){
          return '';
        }
        if(parseInt(duration) > 0 ){
          var hours = Math.floor(duration / 60);
          var minutes = duration % 60;
          minutes += 'min';
          if(hours > 0){
            return hours+ 'hr ' + minutes;
          }
          return minutes;
        }
  
        return duration;
      },
      getInitials(name) {
        if(name !== undefined && name !== '' && name !== null){
          const patient_name = name.split(" ");
          const initials = patient_name.map(patient_name => patient_name.charAt(0).toUpperCase());
          return initials.join("");
        }else{
          return ' - ';
        }
      }
    },
    computed: {
      servicesListExport() {
        return 'Services List - ' + moment().format('YYYY-MM-DD');
      },
      userData() {
        return this.$store.state.userDataModule.user;
      },
      // formTranslation: function () {
      //   return this.$store.state.staticDataModule.langTranslateData ;
      // }
    },
    watch: {}
  }
  </script>
  