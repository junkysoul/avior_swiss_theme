<?php

function getPaymentIcons($method){
    $languageSlug = pll_current_language();
    $invoiceStr = get_option('general_General_terms_invoice_'.$languageSlug);
    if(!$invoiceStr){
        $invoiceStr = 'Invoice';
    }
    $icons = array(
        'stripe' => array(
            '<img class="visa-icon" src="'.get_template_directory_uri().'/icons/visa-icon.svg" alt="">',
            '<img src="'.get_template_directory_uri().'/icons/master-card.svg" alt="">'
        ),
        'igfw_invoice_gateway' => array(
            '<div class="ic-img"><span class="ic-title">'.$invoiceStr.'</span><div class="ic-add"><span></span><span></span></div></div>',
        ),
        'paypal' => array(
            '<img class="paypal-icon" src="'.get_template_directory_uri().'/icons/paypal.svg" alt="">',
        ),
    );
    if(array_key_exists($method, $icons)){
        return $icons[$method];
    } else {
        return array();
    }
}

function snippetpress_style_stripe_font($options) {
    $options["fonts"] = array(
        array(
            "cssSrc" => "https://fonts.googleapis.com/css2?family=Work+Sans&display=swap",
        ),
    );
    return $options;
}
add_filter("wc_stripe_elements_options", "snippetpress_style_stripe_font");

function modify_stripe_fields_styles( $styles ) {
    return array(
        'base' => array(
            'color'         => '#303133',
            'fontSize'      => '16px',
            '::placeholder' => array(
                'color' => '#B3BCC2',
            ),
            "fontFamily" => "Work Sans",
            "fontWeight" => "400"
        ),
    );
}
add_filter( 'wc_stripe_elements_styling', 'modify_stripe_fields_styles' );

if(class_exists('WC_Gateway_Paypal')){
    class WC_Gateway_Paypal_With_Avior_Description extends WC_Gateway_Paypal {
        public function __construct() {
            parent::__construct();
            $this->description = get_option('cart_checkout_paypal_gateway_description_'.currentLanguageSlug());
        }
    }
}

if (class_exists('WC_Gateway_Stripe'))
{
    class Stripe_Payment_fields extends WC_Gateway_Stripe {

        public function elements_form() {
            ?>
            <fieldset id="wc-<?php echo esc_attr( $this->id ); ?>-cc-form" class="wc-credit-card-form wc-payment-form" style="background:transparent;">
                <?php do_action( 'woocommerce_credit_card_form_start', $this->id ); ?>

                <!-- Used to display form errors -->
                <div class="stripe-source-errors" role="alert"></div>

                <?php if ( $this->inline_cc_form ) { ?>
                    <label for="card-element">
                        <?php esc_html_e( 'Credit or debit card', 'woocommerce-gateway-stripe' ); ?>
                    </label>

                    <div id="stripe-card-element" class="wc-stripe-elements-field">
                        <!-- a Stripe Element will be inserted here. -->
                    </div>
                <?php } else { ?>
                    <div class="form-row form-row-wide">
                        <label for="stripe-card-element"><?php echo get_option('general_general_terms_credit_cart_number_' . pll_current_language()); ?> <span class="required">*</span></label>
                        <div class="stripe-card-group">
                            <div id="stripe-card-element" class="wc-stripe-elements-field">
                                <!-- a Stripe Element will be inserted here. -->
                            </div>

                            <i class="stripe-credit-card-brand stripe-card-brand" alt="Credit Card"></i>
                        </div>
                    </div>

                    <div class="form-row form-row-first">
                        <label for="stripe-exp-element"><?php esc_html_e( get_option('general_general_terms_validity_'.pll_current_language()), 'woocommerce-gateway-stripe' ); ?> <span class="required">*</span></label>

                        <div id="stripe-exp-element" class="wc-stripe-elements-field">
                            <!-- a Stripe Element will be inserted here. -->
                        </div>
                    </div>

                    <div class="form-row form-row-last">
                        <label for="stripe-cvc-element"><?php esc_html_e( get_option('general_general_terms_card_verification_number_'.pll_current_language()), 'woocommerce-gateway-stripe' ); ?> <span class="required">*</span></label>
                        <div id="stripe-cvc-element" class="wc-stripe-elements-field">
                            <!-- a Stripe Element will be inserted here. -->
                        </div>
                    </div>
                    <div class="clear"></div>
                <?php } ?>

                <?php do_action( 'woocommerce_credit_card_form_end', $this->id ); ?>
                <div class="clear"></div>

            </fieldset>
            <?php
        }

        function get_l4($tokenID){
            global $wpdb;
            $query = "SELECT `meta_value` from `wp_woocommerce_payment_tokenmeta` WHERE `payment_token_id` = {$tokenID} and `meta_key` = 'last4';";
            return $wpdb->get_row($query)->meta_value;
        }
        function expiry_y($tokenID){
            global $wpdb;
            $query = "SELECT `meta_value` from `wp_woocommerce_payment_tokenmeta` WHERE `payment_token_id` = {$tokenID} and `meta_key` = 'expiry_year';";
            return $wpdb->get_row($query)->meta_value;
        }
        function expiry_m($tokenID){
            global $wpdb;
            $query = "SELECT `meta_value` from `wp_woocommerce_payment_tokenmeta` WHERE `payment_token_id` = {$tokenID} and `meta_key` = 'expiry_month';";
            return $wpdb->get_row($query)->meta_value;
        }
        function card_t($tokenID){
            global $wpdb;
            $query = "SELECT `meta_value` from `wp_woocommerce_payment_tokenmeta` WHERE `payment_token_id` = {$tokenID} and `meta_key` = 'card_type';";
            return $wpdb->get_row($query)->meta_value;
        }

        public function get_new_payment_method_option_html() {
            $label = apply_filters( 'woocommerce_payment_gateway_get_new_payment_method_option_html_label', $this->new_method_label ? $this->new_method_label : __( 'Use a new payment method', 'woocommerce' ), $this );
            $html  = sprintf(
                '<li class="woocommerce-SavedPaymentMethods-new">
                    <input id="wc-%1$s-payment-token-new" type="radio" name="wc-%1$s-payment-token" value="new" style="width:auto;" class="stripe-radio woocommerce-SavedPaymentMethods-tokenInput" />
                    <label class="saved-method-title stripe-radio" for="wc-%1$s-payment-token-new">%2$s</label>
                    
                </li>',
                esc_attr( $this->id ),
                '<span class="payment-name">'.get_option('general_general_terms_new_credit_card_' . pll_current_language()).'</span>
                    <div class="payment-icons checkout-icons-p">
                        <div class="p-icon">
                            <img class="visa-icon" src="'.get_template_directory_uri().'/icons/visa-icon.svg" alt="">
                        </div>
                        <div class="p-icon m-icon">
                            <img src="'.get_template_directory_uri().'/icons/master-card.svg" alt="">
                        </div>
                    </div>'
            );

            return apply_filters( 'woocommerce_payment_gateway_get_new_payment_method_option_html', $html, $this );
        }

        public function getIcons($card_type){
            $el = '';
            if($card_type == 'visa' || $card_type == 'mastercard'){
                $el .= '<div class="saved-method-img">';
            }

            $filePath = get_template_directory_uri().'/icons/' . $card_type . '.svg';
            if (!file_exists($_SERVER['DOCUMENT_ROOT'] . '/themes/avior_swiss/icons/' . $card_type . '.svg')):
                $filePath = get_template_directory_uri().'/icons/credit-card.svg';
            endif;

            $el .= '<img src="'.$filePath.'" alt="">';

            if($card_type == 'visa' || $card_type == 'mastercard'){
                $el .= '</div>';
            }
            return $el;
        }

        public function get_saved_payment_method_option_html( $token ) {
            $tokenID = $token->get_id();
            $html = sprintf(
                '<li class="woocommerce-SavedPaymentMethods-token">
                    <input id="wc-%1$s-payment-token-%2$s" type="radio" name="wc-%1$s-payment-token" value="%2$s" style="width:auto;" class="stripe-radio woocommerce-SavedPaymentMethods-tokenInput" %4$s />
                    <label class="saved-method-title stripe-radio" for="wc-%1$s-payment-token-%2$s">
                    
                    
                    %3$s</label>
                    <div class="saved-method-data">
                    <span class="s-t">'.get_option('general_general_terms_credit_cart_number_' . pll_current_language()).'</span>
                    <div class="body-input-data">
                                        <span>**** **** **** '.$this->get_l4($tokenID).'</span>
                                    </div>
                                    </div>
                </li>',
                esc_attr( $this->id ),
                esc_attr( $token->get_id() ),
                '<span class="payment-name">'.get_option('general_general_terms_credit_card_' . pll_current_language()).'</span>'.$this->getIcons($this->card_t($tokenID)),
                checked( $token->is_default(), true, false )
            );

            return apply_filters( 'woocommerce_payment_gateway_get_saved_payment_method_option_html', $html, $token, $this );
        }

        public function payment_fields() {
            global $wp;
            $user                 = wp_get_current_user();
            $display_tokenization = $this->supports( 'tokenization' ) && is_checkout() && $this->saved_cards;
            $total                = WC()->cart->total;
            $user_email           = '';
            $description          = $this->get_description();
            $description          = ! empty( $description ) ? $description : '';
            $firstname            = '';
            $lastname             = '';

            // If paying from order, we need to get total from order not cart.
            if ( isset( $_GET['pay_for_order'] ) && ! empty( $_GET['key'] ) ) { // wpcs: csrf ok.
                $order      = wc_get_order( wc_clean( $wp->query_vars['order-pay'] ) ); // wpcs: csrf ok, sanitization ok.
                $total      = $order->get_total();
                $user_email = $order->get_billing_email();
            } else {
                if ( $user->ID ) {
                    $user_email = get_user_meta( $user->ID, 'billing_email', true );
                    $user_email = $user_email ? $user_email : $user->user_email;
                }
            }

            if ( is_add_payment_method_page() ) {
                $firstname = $user->user_firstname;
                $lastname  = $user->user_lastname;
            }

            ob_start();

            echo '<div
			id="stripe-payment-data"
			data-email="' . esc_attr( $user_email ) . '"
			data-full-name="' . esc_attr( $firstname . ' ' . $lastname ) . '"
			data-currency="' . esc_attr( strtolower( get_woocommerce_currency() ) ) . '">';

            if ( $this->testmode ) {
                /* translators: link to Stripe testing page */
                $description .= ' ' . sprintf( __( 'TEST MODE ENABLED. In test mode, you can use the card number 4242424242424242 with any CVC and a valid expiration date or check the <a href="%s" target="_blank">Testing Stripe documentation</a> for more card numbers.', 'woocommerce-gateway-stripe' ), 'https://stripe.com/docs/testing' );
            }

            $description = trim( $description );

            echo apply_filters( 'wc_stripe_description', wpautop( wp_kses_post( $description ) ), $this->id );

            if ( $display_tokenization ) {
                $this->tokenization_script();

                $html = '<ul class="woocommerce-SavedPaymentMethods wc-saved-payment-methods" data-count="' . esc_attr( count( $this->get_tokens() ) ) . '">';

                if(count($this->get_tokens()) != 0){
                    $html .= '<style>.payment-t[data-method="stripe"]{display: none;}</style>';
                }

                foreach ( $this->get_tokens() as $token ) {
                    $html .= $this->get_saved_payment_method_option_html( $token );
                }

                $html .= $this->get_new_payment_method_option_html();
                $html .= '</ul>';

                echo apply_filters( 'wc_payment_gateway_form_saved_payment_methods_html', $html, $this );
            }

            $this->elements_form();

            if ( apply_filters( 'wc_stripe_display_save_payment_method_checkbox', $display_tokenization ) && ! is_add_payment_method_page() && ! isset( $_GET['change_payment_method'] ) ) { // wpcs: csrf ok.
                $this->save_payment_method_checkbox();
            }

            do_action( 'wc_stripe_payment_fields_stripe', $this->id );

            echo '</div>';

            ob_end_flush();
        }
    }
}