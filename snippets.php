<?php

function counter_add() {
    add_menu_page(
        'Counter settings',
        'Counter settings',
        'manage_options',
        'counter_settings',
        'counter_settings',
        'dashicons-admin-site',
        3
    );
}

add_action( 'admin_menu', 'counter_add' );
add_option('counter_end_date');
add_option('counter_end_time');
add_option('counter_end_timezone');
add_option('counter_test_mode');
add_option('counter_active');

function counter_settings(){ ?>

    <div class="api-settings-page" style="margin-top: 15px">

        <?php if (isset($_POST['_wpnonce'])) {
            if (wp_verify_nonce($_POST['_wpnonce'], 'counter_add')):

                if (isset($_POST['counter_end_date'])) {
                    $value = str_replace(' ', '', $_POST['counter_end_date']);
                    $value = trim($value);
                    update_option('counter_end_date', $value);
                }
                if (isset($_POST['counter_end_timezone'])) {
                    $value = str_replace(' ', '', $_POST['counter_end_timezone']);
                    $value = trim($value);
                    update_option('counter_end_timezone', $value);
                }
                if (isset($_POST['counter_end_time'])) {
                    $value = str_replace(' ', '', $_POST['counter_end_time']);
                    $value = trim($value);
                    update_option('counter_end_time', $value);
                }

                if (isset($_POST['counter_test_mode'])) {
                    $value = str_replace(' ', '', $_POST['counter_test_mode']);
                    $value = trim($value);
                    update_option('counter_test_mode', $value);
                } else {
                    update_option('counter_test_mode', '');
                }


                if (isset($_POST['counter_active'])) {
                    $value = str_replace(' ', '', $_POST['counter_active']);
                    $value = trim($value);
                    update_option('counter_active', $value);
                } else {
                    update_option('counter_active', '');
                }
            endif;

        } ?>

        <h1 style="font-size:23px;font-weight:400;margin:0 0 15px 0;padding:9px 0 4px;line-height:1.3;">Counter settings</h1>

        <div class="api-settings">
            <form method="POST" action="<?php echo $_SERVER['SCRIPT_NAME']; ?>?page=counter_settings">

                <?php wp_nonce_field('counter_add'); ?>

                <div class="c-s" style="display: flex; flex-direction: column; margin-bottom: 15px;">
                    <label for="">Counter end date. Format: YYYY-MM-DD. Example: 2022-09-03</label>
                    <input style="width: 180px" type="text" id="counter_end_date" name="counter_end_date" value="<?php echo get_option('counter_end_date'); ?>">
                </div>

                <div class="c-s" style="display: flex; flex-direction: column; margin-bottom: 15px;">
                    <label for="">Counter end time. Format: HH:MM:SS. Example: 23:45:29</label>
                    <input style="width: 180px" type="text" id="counter_end_time" name="counter_end_time" value="<?php echo get_option('counter_end_time'); ?>">
                </div>

                <div class="c-s" style="display: flex; flex-direction: column; margin-bottom: 15px;">
                    <label style="margin-bottom: 10px" for="">Active</label>
                    <input type="checkbox" name="counter_active" <?php if(get_option('counter_active')): echo 'checked'; endif; ?>>
                </div>



                <?php submit_button(); ?>
            </form>
        </div>

    </div>

    <?php

}

function getTimerData(){

    $timezoneNameSWITZ = timezone_name_from_abbr("", 3600, false);
    date_default_timezone_set($timezoneNameSWITZ);

    $date = get_option('counter_end_date');
    $time = get_option('counter_end_time');
    $active = get_option('counter_active');

    $deltaTimestamp = 0;
    $goalTimestamp = 0;


    if($date && $time){
        $fullDate = $date.'T'.$time;
        $goalTimestamp = strtotime($fullDate);
    }

    $nowSWITZDate = date('d-m-Y G:i:s');
    $nowSWITZTimestamp = strtotime($nowSWITZDate);

    if($goalTimestamp && $nowSWITZTimestamp){
        $deltaTimestamp = $goalTimestamp - $nowSWITZTimestamp;
    }

    $hours = intdiv($deltaTimestamp, 3600);
    $l = $deltaTimestamp - $hours*3600;
    $minutes = intdiv($l, 60);
    $l = $deltaTimestamp - $hours*3600 - $minutes*60;
    $seconds = 0;
    if($l){
        $seconds = $l;
    }

    if($seconds < 10 && ($minutes || $hours)){
        $s = '0'.$seconds;
    } else {
        $s = $seconds;
    }
    $str = '<span class="t-el"><span class="c-un">Sekunden</span>' .$s.'</span>';

    if($minutes || $hours){
        if($minutes < 10 && $hours){
            $s = '0'.$minutes;
        } else {
            $s = $minutes;
        }
        $str =  '<span class="t-el"><span class="c-un">Minuten</span>' .$s.'</span><span class="t-sep">:</span>'.$str;
    }
    if($hours){
        $str = '<span class="t-el"><span class="c-un">Stunden</span>' .$hours.'</span><span class="t-sep">:</span>'.$str;
    }

    if($deltaTimestamp <= 0){
        $str = '<span class="t-el"><span class="c-un">Sekunden</span>0</span>';
        update_option('counter_active', '');
    }

    return array('active' => $active, 'hours' => $hours, 'minutes' => $minutes, 'seconds' => $seconds, 'str' => $str, 'delta' => $deltaTimestamp, 'goal' => $goalTimestamp, 'current' => $nowSWITZTimestamp);
}

add_action( 'template_redirect', 'redirect_to_start_page' );

function redirect_to_start_page() {
    if(!get_current_user_id()){
        $data = getTimerData();
        $delta = $data['delta'];
        $active = $data['active'];
        if ( $delta > 0 && !is_page_template('counter.php') && $active) {
            wp_redirect( '/ch/de/start' );
        }
        if (is_page_template('counter.php') && ($delta <= 0 || !$active)) {
            update_option('counter_active', '');
            wp_redirect( '/' );
        }
    }
}
