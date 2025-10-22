<?php
add_action('acf/init', function () {
    acf_update_setting('google_api_key', GMAPS_API_KEY);
});

add_filter('acf/load_field/name=gravity_form', function ($field) {
    $field['choices'] = array();

    if (class_exists('GFAPI')) {
        $forms = GFAPI::get_forms();

        if (count($forms)) {
            $field['choices'][''] = 'Select a form';

            foreach ($forms as $form) {
                $field['choices'][$form['id']] = $form['title'];
            }
        } else {
            $field['choices']['error'] = 'Please create at least 1 Gravity Form';
        }
    } else {
        $field['choices']['error'] = 'Make sure Gravity Forms is installed';
    }

    return $field;
});
