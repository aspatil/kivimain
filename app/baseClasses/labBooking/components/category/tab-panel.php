<div class="d-flex justify-content-between align-items-center flex-wrap gap-1">
    <div class="iq-kivi-tab-panel-title-animation">
        <h3 class="iq-kivi-tab-panel-title"><?php echo esc_html__("Select Service", "kc-lang"); ?></h3>
    </div>
    <div class="iq-kivi-search d-flex align-items-center gap-1">
        <label for="serviceSearch"><p class="iq-dentist-price"><?php echo esc_html__("Zipcode", "kc-lang"); ?></p></label>
        <input type="text" class="iq-kivicare-form-control iq-search-bg-color" placeholder="<?php echo esc_html__("zipcode....", "kc-lang"); ?>" id="serviceSearch">
    </div>
</div>
<hr>
<div class="widget-content">
    <div class="card-list-data flex-column gap-2 pe-2" id="packageLists" name="packageLists">
        <span class="loader-class">
            <?php if (isLoaderCustomUrl()) { ?>
                <img src="<?php echo esc_url(kcAppointmentWidgetLoader()); ?>">
            <?php } else { ?>
                <div class="double-lines-spinner"></div>
            <?php } ?>
        </span>
    </div>
</div>