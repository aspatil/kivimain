<?php
global $wpdb;
$healthians_cart = $wpdb->prefix . 'kc_patient_address';
// Calculate the min and max dates
$currentDate = new DateTime();
$minDate = $currentDate->modify('-120 years')->format('Y-m-d');
$maxDate = $currentDate->modify('+115 years')->format('Y-m-d'); // Adding back 115 years to get the max date

$patient_id = 0;
$user_data = $gender = $dob = '';
$address_data = [];

if (is_user_logged_in()) {
    $patient_id = get_current_user_id();
    $allUserMetaData = get_user_meta($patient_id);
    $user_data = !empty($allUserMetaData['basic_data'][0]) ? $allUserMetaData['basic_data'][0] : [];

    if (!empty($user_data)) {
        $basic_data = json_decode(stripslashes($user_data));
        $gender = $basic_data->gender;
        $dob = $basic_data->dob;

        $query = "SELECT * FROM {$healthians_cart} WHERE patient_id = {$patient_id} AND status = 1 AND is_default = 1";
        $address_data = $wpdb->get_results($query);
    }
    // Sort the address data to put the default address on top
    /* usort($address_data, function($a, $b) {
        return $b->is_default - $a->is_default;
    }); */
}

//$mt4 = (empty($gender) && empty($dob)) ? '' : 'mt-4';

?>

<div class="iq-kivi-tab-panel-title-animation">
    <h3 class="iq-kivi-tab-panel-title"><?php echo esc_html__('User Detail', 'kc-lang'); ?></h3>
</div>
<hr>
<div class="widget-content" style="position: relative">
    <div class="row" id="user_detail_content">
        <div class="col-md-12">
            <div class="d-flex flex-wrap gap-2 mt-4 mb-4">
                <?php if (empty($dob)): ?>
                    <div class="flex-1">
                        <div class="form-group">
                            <label class="form-label" for="userDob"><?php echo esc_html__('DOB', 'kc-lang'); ?>
                                <span>*</span></label>
                            <input type="date" name="dob" id="userDob" class="iq-kivicare-form-control"  min="<?php echo esc_attr($minDate); ?>" max="<?php echo esc_attr($maxDate); ?>">
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (empty($gender)): ?>
                    <div class="flex-1">
                        <div class="form-group">
                            <label class="form-label" for="gender"><?php echo esc_html__('Gender', 'kc-lang'); ?>
                                <span>*</span>
                            </label>
                            <div class="d-flex flex-wrap">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="male" name="gender" value="male" class="custom-control-input" required>
                                    <label class="custom-control-label" for="male"><?php echo esc_html__('Male', 'kc-lang'); ?></label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="female" name="gender" value="female" class="custom-control-input">
                                    <label class="custom-control-label" for="female"><?php echo esc_html__('Female', 'kc-lang'); ?></label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline" id="otherGenderOption">
                                    <input type="radio" id="other" name="gender" value="other" class="custom-control-input">
                                    <label class="custom-control-label" for="other"><?php echo esc_html__('Other', 'kc-lang'); ?></label>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div id="appointment-address">
                <div class="form-group">
                    <div class="d-flex justify-content-between flex-wrap">
                        <label class="form-label" for="appointment-address-field"><?php echo esc_html__('Address', 'kc-lang'); ?>
                            <i class="mt-1 kc-booking-zipcode"></i>
                        </label>
                    </div>
                    <?php
                    if(!empty($address_data)){
                        foreach($address_data as $address){
                            //if($address->is_default === 1){
                                //$readOnlyClass = ($address->is_default != 1) ? ' readonly' : '';
                                $readOnlyClass = '';
                    ?>
                    <div class="d-flex align-items-center select-address-form">
                        <div class="form-check">
                            <input class="form-check-input address-radio" type="radio" name="flexRadioDefault" id="flexRadioDefault<?php echo esc_attr($address->id); ?>" value="<?php echo esc_attr($address->id); ?>" <?php echo $address->is_default == 1 ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="flexRadioDefault<?php echo esc_attr($address->id); ?>">
                                <span class="address-title">Address</span>
                                <!-- <span class="address-title">Address <?php echo esc_attr($address->id); ?></span> -->
                                <textarea class="iq-kivicare-form-control appointment-address-field<?php echo $readOnlyClass; ?>" id="appointment-address-field" placeholder="<?php echo esc_html__('Enter Address', 'kc-lang'); ?>"><?php echo esc_html($address->address); ?></textarea>
                            </label>
                        </div>
                    </div>
                    <?php
                            //}
                        }
                    }else{
                        ?>
                        <div class="d-flex align-items-center select-address-form">
                            <div class="form-check">
                                <input class="form-check-input address-radio" type="radio" name="flexRadioDefault" id="flexRadioDefault" checked>
                                <label class="form-check-label" for="flexRadioDefault">
                                    <span class="address-title">Address</span>
                                    <textarea class="iq-kivicare-form-control appointment-address-field" id="appointment-address-field" placeholder="<?php echo esc_html__('Enter Address', 'kc-lang'); ?>"></textarea>
                                </label>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
