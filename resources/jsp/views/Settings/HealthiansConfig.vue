<template>
    <b-row>
        <b-col sm="12" md="12" lg="12">
            <b-overlay :show="userData.addOns.kiviHelper != true" variant="white" :opacity="0.4">
                <template #overlay>
                    <overlay-message addon_type="helper"></overlay-message>
                </template>
                <b-card class="p-0 shadow" header-tag="header" footer-tag="footer">
                    <template v-slot:header>
                        <b-row>
                            <b-col sm="12" md="8" lg="8">
                                <h2 class="mb-0">
                                    {{ formTranslation.healthians_packages.healthians_config }}
                                </h2>
                            </b-col>
                        </b-row>
                    </template>
                    <b-card>
                        <form
                            id="healthians_base_url_form"
                            name="healthians_base_url_form"
                            @submit.prevent="saveHealthiansAPIConfig('submit')"
                            :novalidate="true"
                            enctype="multipart/form-data"
                        >
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="healthians_base_url" class="form-control-label">
                                                {{ formTranslation.healthians_packages.healthians_api_base_url_lbl }} <span class="text-danger">*</span>
                                                </label>
                                                <input
                                                    type="text"
                                                    id="healthians_base_url"
                                                    :placeholder="formTranslation.healthians_packages.healthians_api_base_url_lbl"
                                                    class="form-control"
                                                    name="healthians_base_url"
                                                    v-model="HealthiansAPIConfig.healthians_base_url"
                                                />
                                            </div>
                                            <div v-if="submitted && !$v.HealthiansAPIConfig.healthians_base_url.required"
                                                class="invalid-feedback">{{ formTranslation.healthians_packages.healthians_api_base_url_required }}
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="username" class="form-control-label"> {{
                                                    formTranslation.healthians_packages.username_lbl }} <span class="text-danger">*</span>
                                                </label>
                                                <input id="username" v-model="HealthiansAPIConfig.username"
                                                    :placeholder="formTranslation.healthians_packages.username_lbl" name="healthians_username"
                                                    type="text" class="form-control">
                                                <div v-if="submitted && !$v.HealthiansAPIConfig.username.required"
                                                    class="invalid-feedback">{{ formTranslation.healthians_packages.username_required }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="password" class="form-control-label"> {{
                                                    formTranslation.healthians_packages.pwd_lbl }} <span class="text-danger">*</span>
                                                </label>
                                                <input id="password" v-model="HealthiansAPIConfig.password"
                                                    :placeholder="formTranslation.healthians_packages.pwd_lbl" name="healthians_password"
                                                    type="text" class="form-control">
                                                <div v-if="submitted && !$v.HealthiansAPIConfig.password.required"
                                                    class="invalid-feedback">{{ formTranslation.healthians_packages.pwd_required }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="d-flex justify-content-end">
                                        <b-button v-if="!loading" variant="primary" class=" mr-2" type="submit"> <i
                                            :class=" 'fa fa-save'"></i> {{ formTranslation.common.save }}</b-button>
                                        <!-- <b-button v-if="!loading" variant="primary" class=" mr-2" @click="saveHealthiansAPIConfig"> <i
                                            :class=" 'fa fa-save'"></i> {{
                                                formTranslation.common.save }}</b-button> -->
                                        <b-button v-else variant="primary" class=" mr-2" disabled> <i
                                            :class=" 'fa fa-sync fa-spin'"></i> {{ formTranslation.common.save }}</b-button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </b-card>
                </b-card>
            </b-overlay>
        </b-col>
    </b-row>
</template>
<script>

import { post, get } from "../../config/request";
import { required } from "vuelidate/lib/validators";
import { validateForm } from "../../config/helper";

export default {
    data: () => {
        return {
            HealthiansAPIConfig:{
                username: '',
                password: '',
                healthians_base_url: '',
            },
            isLoading: false,
            loading: false,
            submitted: false,
        }
    },
    validations: {
        HealthiansAPIConfig: {
            username: {
                required,
            },
            password: {
                required,
            },
            healthians_base_url: {
                required,
            }
        }
    },
    mounted() {
        if (!['administrator'].includes(this.getUserRole())) {
            this.$router.push({ name: "403" })
        }
        this.init();
        this.getHealthiansAPIConfig();
    },
    methods: {
        init: function () { },
        saveHealthiansAPIConfig: function () {
            this.loading = true;
            this.submitted = true;

            this.$v.$touch();
            if (this.$v.HealthiansAPIConfig.$invalid) {
                this.loading = false;
                return;
            }

            post('save_healthians_api_config', this.HealthiansAPIConfig)
                .then((response) => {
                    if (response.data.status !== undefined && response.data.status === true) {
                        displayMessage(response.data.message)
                    }
                    this.loading = false;
                    this.submitted = false;
                })
                .catch((error) => {
                    displayErrorMessage(this.formTranslation.common.internal_server_error);
                    this.loading = false;
                    this.submitted = false;
                })
        },
        getHealthiansAPIConfig: function () {
            get('get_healthians_api_config').then(response => {
                if (response.data.status !== undefined && response.data.status === true) {
                    this.HealthiansAPIConfig = response.data.data;
                }
            })
        }
    },
    computed: {
        userData() {
            return this.$store.state.userDataModule.user;
        }
    }
}
</script>