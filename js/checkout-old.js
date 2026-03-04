/* global wc_checkout_params */
jQuery( function( $ ) {

    let initStripeMethod;

    function getFields(){

        let firstFormShipping = document.querySelector('.v-shipping-fields');

        let secondFormShipping = document.querySelector('.step-2-shipping');
        let secondFormBilling = document.querySelector('.step-2-billing');

        let phone = document.querySelector('[name="billing_phone"]');

        let mainFields = document.querySelector('.hidden-inputs');

        let data = {

            'mainFormBillingFirstName': mainFields.querySelector('[name="billing_first_name"]').value,
            'mainFormBillingLastName': mainFields.querySelector('[name="billing_last_name"]').value,
            'mainFormBillingAddress': mainFields.querySelector('[name="billing_address_1"]').value,
            'mainFormBillingPostCode': mainFields.querySelector('[name="billing_postcode"]').value,
            'mainFormBillingCity': mainFields.querySelector('[name="billing_city"]').value,
            'mainFormBillingCompany': mainFields.querySelector('[name="billing_company"]').value,
            'mainFormBillingEmail': mainFields.querySelector('[name="billing_email"]').value,


            'mainFormBillingFirstNameField': mainFields.querySelector('[name="billing_first_name"]'),
            'mainFormBillingLastNameField': mainFields.querySelector('[name="billing_last_name"]'),
            'mainFormBillingAddressField': mainFields.querySelector('[name="billing_address_1"]'),
            'mainFormBillingPostCodeField': mainFields.querySelector('[name="billing_postcode"]'),
            'mainFormBillingCityField': mainFields.querySelector('[name="billing_city"]'),
            'mainFormBillingCompanyField': mainFields.querySelector('[name="billing_company"]'),
            'mainFormBillingEmailField': mainFields.querySelector('[name="billing_email"]'),


            'mainFormShippingFirstName': mainFields.querySelector('[name="shipping_first_name"]').value,
            'mainFormShippingLastName': mainFields.querySelector('[name="shipping_last_name"]').value,
            'mainFormShippingAddress': mainFields.querySelector('[name="shipping_address_1"]').value,
            'mainFormShippingPostCode': mainFields.querySelector('[name="shipping_postcode"]').value,
            'mainFormShippingCity': mainFields.querySelector('[name="shipping_city"]').value,
            'mainFormShippingCompany': mainFields.querySelector('[name="shipping_company"]').value,


            'mainFormShippingFirstNameField': mainFields.querySelector('[name="shipping_first_name"]'),
            'mainFormShippingLastNameField': mainFields.querySelector('[name="shipping_last_name"]'),
            'mainFormShippingAddressField': mainFields.querySelector('[name="shipping_address_1"]'),
            'mainFormShippingPostCodeField': mainFields.querySelector('[name="shipping_postcode"]'),
            'mainFormShippingCityField': mainFields.querySelector('[name="shipping_city"]'),
            'mainFormShippingCompanyField': mainFields.querySelector('[name="shipping_company"]'),

            'phone': phone.value,
            'phoneField': phone,

            'firstFormShippingFirstName': firstFormShipping.querySelector('[name="s_first_name"]').value,
            'firstFormShippingLastName': firstFormShipping.querySelector('[name="s_last_name"]').value,
            'firstFormShippingAddress': firstFormShipping.querySelector('[name="s_address_1"]').value,
            'firstFormShippingPostCode': firstFormShipping.querySelector('[name="s_postcode"]').value,
            'firstFormShippingCity': firstFormShipping.querySelector('[name="s_city"]').value,
            'firstFormShippingCompany': firstFormShipping.querySelector('[name="s_company"]').value,
            'firstFormShippingEmail': firstFormShipping.querySelector('[name="b_email"]').value,


            'firstFormShippingFirstNameField': firstFormShipping.querySelector('[name="s_first_name"]'),
            'firstFormShippingLastNameField': firstFormShipping.querySelector('[name="s_last_name"]'),
            'firstFormShippingAddressField': firstFormShipping.querySelector('[name="s_address_1"]'),
            'firstFormShippingPostCodeField': firstFormShipping.querySelector('[name="s_postcode"]'),
            'firstFormShippingCityField': firstFormShipping.querySelector('[name="s_city"]'),
            'firstFormShippingCompanyField': firstFormShipping.querySelector('[name="s_company"]'),
            'firstFormShippingEmailField': firstFormShipping.querySelector('[name="b_email"]'),


            'secondFormShippingFirstName': secondFormShipping.querySelector('[name="s_first_name"]').value,
            'secondFormShippingLastName': secondFormShipping.querySelector('[name="s_last_name"]').value,
            'secondFormShippingAddress': secondFormShipping.querySelector('[name="s_address_1"]').value,
            'secondFormShippingPostCode': secondFormShipping.querySelector('[name="s_postcode"]').value,
            'secondFormShippingCity': secondFormShipping.querySelector('[name="s_city"]').value,
            'secondFormShippingCompany': secondFormShipping.querySelector('[name="s_company"]').value,
            'secondFormShippingEmail': secondFormShipping.querySelector('[name="b_email"]').value,


            'secondFormShippingFirstNameField': secondFormShipping.querySelector('[name="s_first_name"]'),
            'secondFormShippingLastNameField': secondFormShipping.querySelector('[name="s_last_name"]'),
            'secondFormShippingAddressField': secondFormShipping.querySelector('[name="s_address_1"]'),
            'secondFormShippingPostCodeField': secondFormShipping.querySelector('[name="s_postcode"]'),
            'secondFormShippingCityField': secondFormShipping.querySelector('[name="s_city"]'),
            'secondFormShippingCompanyField': secondFormShipping.querySelector('[name="s_company"]'),
            'secondFormShippingEmailField': secondFormShipping.querySelector('[name="b_email"]'),


            'secondFormBillingFirstName': secondFormBilling.querySelector('[name="b_first_name"]').value,
            'secondFormBillingLastName': secondFormBilling.querySelector('[name="b_last_name"]').value,
            'secondFormBillingAddress': secondFormBilling.querySelector('[name="b_address_1"]').value,
            'secondFormBillingPostCode': secondFormBilling.querySelector('[name="b_postcode"]').value,
            'secondFormBillingCity': secondFormBilling.querySelector('[name="b_city"]').value,
            'secondFormBillingCompany': secondFormBilling.querySelector('[name="b_company"]').value,


            'secondFormBillingFirstNameField': secondFormBilling.querySelector('[name="b_first_name"]'),
            'secondFormBillingLastNameField': secondFormBilling.querySelector('[name="b_last_name"]'),
            'secondFormBillingAddressField': secondFormBilling.querySelector('[name="b_address_1"]'),
            'secondFormBillingPostCodeField': secondFormBilling.querySelector('[name="b_postcode"]'),
            'secondFormBillingCityField': secondFormBilling.querySelector('[name="b_city"]'),
            'secondFormBillingCompanyField': secondFormBilling.querySelector('[name="b_company"]'),

        };

        return data;

    }

    function toggleFields(item){
        let openClose = item.querySelector('.close-on-open');
        let fieldsCont = item.querySelector('.edit-edited-fields');
        let fields = item.querySelector('.checkout-main-user-fields');

        let button = item.querySelector('.edit-fields-checkout');

        button.classList.toggle('active');

        if(button.classList.contains('active')){
            fields.classList.add('active');
            fieldsCont.classList.remove('hidden');
            openClose.classList.add('hidden');

        } else {
            fields.classList.remove('active');
            fieldsCont.classList.add('hidden');
            openClose.classList.remove('hidden');
        }
    }


    function goToStageOnError(goToStage, goToStep, final = false){
        let mainContainer = document.querySelector('.checkout-container');
        mainContainer.setAttribute('data-stage', goToStage);
        mainContainer.setAttribute('data-step', goToStep);

        let stageIndicatorItems = document.querySelectorAll('.checkout-stage-el');
        stageIndicatorItems.forEach(function(item){
            let stageNumber = item.getAttribute('data-stage-number');
            if(parseInt(stageNumber) < goToStage){
                item.classList.remove('active');
                item.classList.add('has-done');
            } else if(parseInt(stageNumber) == goToStage){
                item.classList.add('active');
                item.classList.remove('has-done');
            } else if(parseInt(stageNumber) > goToStage){
                item.classList.remove('active');
                item.classList.remove('has-done');
            }
        });

        wc_checkout_form.$checkout_form.removeClass( 'processing' ).unblock();
    }

    $(document)
        .on(
            'stripeError',
            function () {
                if(document.querySelector('.checkout-container') != null){
                    goToStageOnError(3, 0);
                }
            }
        );

    $(document)
        .on(
            'checkout_error',
            function () {console.log('checkout_er');}
        );

    function appendInnerHtml(elsArray = [], parentsSelector){
        let values = [];

        elsArray.forEach(function(item){
            if(item){
                values.push(item);
            }
        });

        if(values){
            document.querySelectorAll(parentsSelector).forEach(function(item){
                item.innerHTML = values.join(' ');
            });
        }
    }

    function loaderShow(){
        let loader = document.querySelector('.loader');
        if(loader){
            if(loader.classList.contains('hidden')){
                loader.classList.remove('hidden');
                loader.classList.add('visible');
            }
        }
    }

    function loaderHide() {
        let loader = document.querySelector('.loader');
        if (loader) {
            if (loader.classList.contains('visible')) {
                loader.style.opacity = 0;
                setTimeout(function () {
                    loader.classList.remove('visible');
                    loader.classList.add('hidden');
                }, 800);
            }
        }
    }

    // wc_checkout_params is required to continue, ensure the object exists
    if ( typeof wc_checkout_params === 'undefined' ) {
        return false;
    }

    $.blockUI.defaults.overlayCSS.cursor = 'default';

    var wc_checkout_form = {
        updateTimer: false,
        dirtyInput: false,
        selectedPaymentMethod: false,
        xhr: false,
        $order_review: $( '#order_review' ),
        $checkout_form: $( 'form.checkout' ),
        init: function() {
            $( document.body ).on( 'update_checkout', this.update_checkout );
            $( document.body ).on( 'init_checkout', this.init_checkout );


            // Payment methods
            this.$checkout_form.on( 'click', 'input[name="payment_method"]', this.payment_method_selected );

            this.$checkout_form.on( 'click', 'input[name="wc-stripe-payment-token"]', this.removeDis );

            this.$checkout_form.on( 'click', '.checkout-stage-el.to-stage', this.to_stage );

            if ( $( document.body ).hasClass( 'woocommerce-order-pay' ) ) {
                this.$order_review.on( 'click', 'input[name="payment_method"]', this.payment_method_selected );
                this.$order_review.on( 'submit', this.submitOrder );
                this.$order_review.attr( 'novalidate', 'novalidate' );
            }

            // Prevent HTML5 validation which can conflict.
            this.$checkout_form.attr( 'novalidate', 'novalidate' );

            // Form submission
            this.$checkout_form.on( 'submit', this.submit );

            // Inline validation
            this.$checkout_form.on( 'input validate change', '.input-text, select, input:checkbox', this.validate_field );

            // Manual trigger
            this.$checkout_form.on( 'update', this.trigger_update_checkout );

            // Check main user fields
            /*$( document.body ).on( 'click', '.stage-next-button p.enabled', this.checkUserFields );*/

            $( document.body ).on( 'click', '.edit-fields-checkout', this.goToStageManual );

            $( document.body ).on( 'click', '.stage-next-button p.enabled:not(.disabled)', this.nextStage );

            // Inputs/selects which update totals
            this.$checkout_form.on( 'change', 'select.shipping_method, input[name^="shipping_method"], #ship-to-different-address input, .update_totals_on_change select, .update_totals_on_change input[type="radio"], .update_totals_on_change input[type="checkbox"]', this.trigger_update_checkout ); // eslint-disable-line max-len
            this.$checkout_form.on( 'change', '.address-field select', this.input_changed );
            this.$checkout_form.on( 'change', '.address-field input.input-text, .update_totals_on_change input.input-text', this.maybe_input_changed ); // eslint-disable-line max-len
            this.$checkout_form.on( 'keydown', '.address-field input.input-text, .update_totals_on_change input.input-text', this.queue_update_checkout ); // eslint-disable-line max-len

            // Address fields
            this.$checkout_form.on( 'change', '#ship-to-different-address input', this.ship_to_different_address );

            // Trigger events
            this.$checkout_form.find( '#ship-to-different-address input' ).trigger( 'change' );
            this.init_payment_methods();

            // Update on page load
            if ( wc_checkout_params.is_checkout === '1' ) {
                $( document.body ).trigger( 'init_checkout' );
            }
            if ( wc_checkout_params.option_guest_checkout === 'yes' ) {
                $( 'input#createaccount' ).on( 'change', this.toggle_create_account ).trigger( 'change' );
            }
        },
        init_payment_methods: function() {
            var $payment_methods = $( '.woocommerce-checkout' ).find( 'input[name="payment_method"]' );

            // If there is one method, we can hide the radio input
            if ( 1 === $payment_methods.length ) {
                $payment_methods.eq(0).hide();
            }

            // If there was a previously selected method, check that one.
            if ( wc_checkout_form.selectedPaymentMethod ) {
                $( '#' + wc_checkout_form.selectedPaymentMethod ).prop( 'checked', true );

            }

            if(wc_checkout_form.selectedPaymentMethod !== false){

                document.addEventListener('click', function(e){
                    if(e.target.closest('input[name="wc-stripe-payment-token"]')){
                        e.target.closest('input[name="wc-stripe-payment-token"]').classList.add('active');
                        $( '#payment_method_stripe' ).prop( 'checked', true );
                        $( '#payment_method_stripe' ).trigger( 'click' );
                        $( 'div.payment_box:not(.payment_method_stripe)' ).filter( ':visible' ).slideUp( 230 );
                    }
                });

                if(wc_checkout_form.selectedPaymentMethod == 'payment_method_stripe'){
                    let stripeInputsCont = document.querySelector('#payment_method_stripe').closest('.payment_method_stripe');
                    if(stripeInputsCont){
                        stripeInputsCont.querySelectorAll('input[name="wc-stripe-payment-token"]').forEach(function(item){
                            if(item.checked){
                                initStripeMethod = item;
                                if(!initStripeMethod || initStripeMethod == item){
                                    item.classList.add('active');
                                }
                            }
                        });
                    }
                } else if(wc_checkout_form.selectedPaymentMethod !== 'payment_method_stripe'){
                    let stripeInputsCont = document.querySelector('#payment_method_stripe').closest('.payment_method_stripe');
                    if(stripeInputsCont){
                        stripeInputsCont.querySelectorAll('input[name="wc-stripe-payment-token"]').forEach(function(item){
                            item.classList.remove('active');
                        });
                    }
                }

                let stripeInputsCont = document.querySelector('#payment_method_stripe').closest('.payment_method_stripe');
                if(stripeInputsCont){
                    stripeInputsCont.querySelectorAll('input[name="wc-stripe-payment-token"]').forEach(function(item){
                        if(initStripeMethod != item || !initStripeMethod){
                            item.classList.remove('active');
                        }
                    });
                }
            }


            // If there are none selected, select the first.
            if ( 0 === $payment_methods.filter( ':checked' ).length ) {
                $payment_methods.eq(0).prop( 'checked', true );
            }

            // Get name of new selected method.
            var checkedPaymentMethod = $payment_methods.filter( ':checked' ).eq(0).prop( 'id' );

            if ( $payment_methods.length > 1 ) {
                // Hide open descriptions.
                /*$( 'div.payment_box:not(".' + checkedPaymentMethod + '")' ).filter( ':visible' ).slideUp( 0 );*/
            }

            // Trigger click event for selected method
            $payment_methods.filter( ':checked' ).eq(0).trigger( 'click' );

        },

        get_payment_method: function() {
            return wc_checkout_form.$checkout_form.find( 'input[name="payment_method"]:checked' ).val();
        },

        removeDis: function(){
            document.querySelector('.check-payment-fields').classList.remove('disabled');
        },

        payment_method_selected: function( e ) {

            wc_checkout_form.removeDis();

            e.stopPropagation();

            if ( $( '.payment_methods input.input-radio' ).length > 1 ) {
                var target_payment_box = $( 'div.payment_box.' + $( this ).attr( 'ID' ) ),
                    is_checked         = $( this ).is( ':checked' );

                if ( is_checked && ! target_payment_box.is( ':visible' ) ) {

                    $( 'div.payment_box:not(.payment_method_stripe)' ).filter( ':visible' ).slideUp( 230 );
                    target_payment_box.slideDown( 230 );

                }
            } else {
                $( 'div.payment_box' ).show();
            }

            if ( $( this ).data( 'order_button_text' ) ) {
                $( '#place_order' ).text( $( this ).data( 'order_button_text' ) );
            } else {
                $( '#place_order' ).text( $( '#place_order' ).data( 'value' ) );
            }

            var selectedPaymentMethod = $( '.woocommerce-checkout input[name="payment_method"]:checked' ).attr( 'id' );

            if ( selectedPaymentMethod !== wc_checkout_form.selectedPaymentMethod ) {
                $( document.body ).trigger( 'payment_method' );
            }

            wc_checkout_form.selectedPaymentMethod = selectedPaymentMethod;

            if(wc_checkout_form.selectedPaymentMethod !== 'payment_method_stripe'){
                let stripeInputsCont = document.querySelector('#payment_method_stripe').closest('.payment_method_stripe');
                if(stripeInputsCont){
                    stripeInputsCont.querySelectorAll('input[name="wc-stripe-payment-token"]').forEach(function(item){
                        item.classList.remove('active');
                    });
                }
            }
            /*let payments = document.querySelector('.checkout-payments');
            payments.style.position = 'relative';
            payments.style.opacity = '1';*/
        },
        toggle_create_account: function() {
            $( 'div.create-account' ).hide();

            if ( $( this ).is( ':checked' ) ) {
                // Ensure password is not pre-populated.
                $( '#account_password' ).val( '' ).trigger( 'change' );
                $( 'div.create-account' ).slideDown();
            }
        },
        init_checkout: function() {
            $( document.body ).trigger( 'update_checkout' );
        },
        maybe_input_changed: function( e ) {
            if ( wc_checkout_form.dirtyInput ) {
                wc_checkout_form.input_changed( e );
            }
        },
        input_changed: function( e ) {
            wc_checkout_form.dirtyInput = e.target;
            wc_checkout_form.maybe_update_checkout();
        },
        queue_update_checkout: function( e ) {
            var code = e.keyCode || e.which || 0;

            if ( code === 9 ) {
                return true;
            }

            wc_checkout_form.dirtyInput = this;
            wc_checkout_form.reset_update_checkout_timer();
            wc_checkout_form.updateTimer = setTimeout( wc_checkout_form.maybe_update_checkout, '1000' );
        },
        trigger_update_checkout: function() {
            wc_checkout_form.reset_update_checkout_timer();
            wc_checkout_form.dirtyInput = false;
            $( document.body ).trigger( 'update_checkout' );
        },
        maybe_update_checkout: function() {
            var update_totals = true;

            if ( $( wc_checkout_form.dirtyInput ).length ) {
                var $required_inputs = $( wc_checkout_form.dirtyInput ).closest( 'div' ).find( '.address-field.validate-required' );

                if ( $required_inputs.length ) {
                    $required_inputs.each( function() {
                        if ( $( this ).find( 'input.input-text' ).val() === '' ) {
                            update_totals = false;
                        }
                    });
                }
            }
            if ( update_totals ) {
                wc_checkout_form.trigger_update_checkout();
            }
        },
        ship_to_different_address: function() {
            $( 'div.shipping_address' ).hide();
            if ( $( this ).is( ':checked' ) ) {
                $( 'div.shipping_address' ).slideDown();
            }
        },
        reset_update_checkout_timer: function() {
            clearTimeout( wc_checkout_form.updateTimer );
        },
        is_valid_json: function( raw_json ) {
            try {
                var json = JSON.parse( raw_json );

                return ( json && 'object' === typeof json );
            } catch ( e ) {
                return false;
            }
        },
        validate_field: function( e ) {
            var $this             = $( this ),
                $parent           = $this.closest( '.form-row' ),
                validated         = true,
                validate_required = $parent.is( '.validate-required' ),
                validate_email    = $parent.is( '.validate-email' ),
                validate_phone    = $parent.is( '.validate-phone' ),
                pattern           = '',
                event_type        = e.type;

            if ( 'input' === event_type ) {
                $parent.removeClass( 'woocommerce-invalid woocommerce-invalid-required-field woocommerce-invalid-email woocommerce-invalid-phone woocommerce-validated' ); // eslint-disable-line max-len
            }

            if ( 'validate' === event_type || 'change' === event_type ) {

                if ( validate_required ) {
                    if ( 'checkbox' === $this.attr( 'type' ) && ! $this.is( ':checked' ) ) {
                        $parent.removeClass( 'woocommerce-validated' ).addClass( 'woocommerce-invalid woocommerce-invalid-required-field' );
                        validated = false;
                    } else if ( $this.val() === '' ) {
                        $parent.removeClass( 'woocommerce-validated' ).addClass( 'woocommerce-invalid woocommerce-invalid-required-field' );
                        validated = false;
                    }
                }

                if ( validate_email ) {
                    if ( $this.val() ) {
                        /* https://stackoverflow.com/questions/2855865/jquery-validate-e-mail-address-regex */
                        pattern = new RegExp( /^([a-z\d!#$%&'*+\-\/=?^_`{|}~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]+(\.[a-z\d!#$%&'*+\-\/=?^_`{|}~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]+)*|"((([ \t]*\r\n)?[ \t]+)?([\x01-\x08\x0b\x0c\x0e-\x1f\x7f\x21\x23-\x5b\x5d-\x7e\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]|\\[\x01-\x09\x0b\x0c\x0d-\x7f\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]))*(([ \t]*\r\n)?[ \t]+)?")@(([a-z\d\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]|[a-z\d\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF][a-z\d\-._~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]*[a-z\d\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])\.)+([a-z\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]|[a-z\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF][a-z\d\-._~\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]*[0-9a-z\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])\.?$/i ); // eslint-disable-line max-len

                        if ( ! pattern.test( $this.val() ) ) {
                            $parent.removeClass( 'woocommerce-validated' ).addClass( 'woocommerce-invalid woocommerce-invalid-email woocommerce-invalid-phone' ); // eslint-disable-line max-len
                            validated = false;
                        }
                    }
                }

                if ( validate_phone ) {
                    pattern = new RegExp( /[\s\#0-9_\-\+\/\(\)\.]/g );

                    if ( 0 < $this.val().replace( pattern, '' ).length ) {
                        $parent.removeClass( 'woocommerce-validated' ).addClass( 'woocommerce-invalid woocommerce-invalid-phone' );
                        validated = false;
                    }
                }

                if ( validated ) {
                    $parent.removeClass( 'woocommerce-invalid woocommerce-invalid-required-field woocommerce-invalid-email woocommerce-invalid-phone' ).addClass( 'woocommerce-validated' ); // eslint-disable-line max-len
                }
            }
        },
        update_checkout: function( event, args ) {
            // Small timeout to prevent multiple requests when several fields update at the same time
            wc_checkout_form.reset_update_checkout_timer();
            wc_checkout_form.updateTimer = setTimeout( wc_checkout_form.update_checkout_action, '5', args );

        },
        update_checkout_action: function( args ) {
            if ( wc_checkout_form.xhr ) {
                wc_checkout_form.xhr.abort();
            }

            if ( $( 'form.checkout' ).length === 0 ) {
                return;
            }

            args = typeof args !== 'undefined' ? args : {
                update_shipping_method: true
            };

            var country			 = $( '#billing_country' ).val(),
                state			 = $( '#billing_state' ).val(),
                postcode		 = $( ':input#billing_postcode' ).val(),
                city			 = $( '#billing_city' ).val(),
                address			 = $( ':input#billing_address_1' ).val(),
                address_2		 = $( ':input#billing_address_2' ).val(),
                s_country		 = country,
                s_state			 = state,
                s_postcode		 = postcode,
                s_city			 = city,
                s_address		 = address,
                s_address_2		 = address_2,
                $required_inputs = $( wc_checkout_form.$checkout_form ).find( '.address-field.validate-required:visible' ),
                has_full_address = true;

            if ( $required_inputs.length ) {
                $required_inputs.each( function() {
                    if ( $( this ).find( ':input' ).val() === '' ) {
                        has_full_address = false;
                    }
                });
            }

            if ( $( '#ship-to-different-address' ).find( 'input' ).is( ':checked' ) ) {
                s_country		 = $( '#shipping_country' ).val();
                s_state			 = $( '#shipping_state' ).val();
                s_postcode		 = $( ':input#shipping_postcode' ).val();
                s_city			 = $( '#shipping_city' ).val();
                s_address		 = $( ':input#shipping_address_1' ).val();
                s_address_2		 = $( ':input#shipping_address_2' ).val();
            }

            var data = {
                security        : wc_checkout_params.update_order_review_nonce,
                payment_method  : wc_checkout_form.get_payment_method(),
                country         : country,
                state           : state,
                postcode        : postcode,
                city            : city,
                address         : address,
                address_2       : address_2,
                s_country       : s_country,
                s_state         : s_state,
                s_postcode      : s_postcode,
                s_city          : s_city,
                s_address       : s_address,
                s_address_2     : s_address_2,
                has_full_address: has_full_address,
                post_data       : $( 'form.checkout' ).serialize()
            };

            if ( false !== args.update_shipping_method ) {
                var shipping_methods = {};

                // eslint-disable-next-line max-len
                $( 'select.shipping_method, input[name^="shipping_method"][type="radio"]:checked, input[name^="shipping_method"][type="hidden"]' ).each( function() {
                    shipping_methods[ $( this ).data( 'index' ) ] = $( this ).val();
                } );

                data.shipping_method = shipping_methods;
            }

            $( '.woocommerce-checkout-payment, .woocommerce-checkout-review-order-table' ).block({
                message: null,
                overlayCSS: {
                    background: '#fff',
                    opacity: 0.6
                }
            });

            wc_checkout_form.xhr = $.ajax({
                type:		'POST',
                url:		wc_checkout_params.wc_ajax_url.toString().replace( '%%endpoint%%', 'update_order_review' ),
                data:		data,
                success:	function( data ) {

                    // Reload the page if requested
                    if ( data && true === data.reload ) {
                        window.location.reload();
                        return;
                    }

                    // Remove any notices added previously
                    $( '.woocommerce-NoticeGroup-updateOrderReview' ).remove();

                    var termsCheckBoxChecked = $( '#terms' ).prop( 'checked' );

                    // Save payment details to a temporary object
                    var paymentDetails = {};
                    $( '.payment_box :input' ).each( function() {
                        var ID = $( this ).attr( 'id' );

                        if ( ID ) {
                            if ( $.inArray( $( this ).attr( 'type' ), [ 'checkbox', 'radio' ] ) !== -1 ) {
                                paymentDetails[ ID ] = $( this ).prop( 'checked' );
                            } else {
                                paymentDetails[ ID ] = $( this ).val();
                            }
                        }
                    });

                    // Always update the fragments
                    if ( data && data.fragments ) {
                        $.each( data.fragments, function ( key, value ) {
                            if ( ! wc_checkout_form.fragments || wc_checkout_form.fragments[ key ] !== value ) {
                                $( key ).replaceWith( value );
                            }
                            $( key ).unblock();
                        } );
                        wc_checkout_form.fragments = data.fragments;
                    }

                    // Recheck the terms and conditions box, if needed
                    if ( termsCheckBoxChecked ) {
                        $( '#terms' ).prop( 'checked', true );
                    }

                    // Fill in the payment details if possible without overwriting data if set.
                    if ( ! $.isEmptyObject( paymentDetails ) ) {
                        $( '.payment_box :input' ).each( function() {
                            var ID = $( this ).attr( 'id' );
                            if ( ID ) {
                                if ( $.inArray( $( this ).attr( 'type' ), [ 'checkbox', 'radio' ] ) !== -1 ) {
                                    $( this ).prop( 'checked', paymentDetails[ ID ] ).trigger( 'change' );
                                } else if ( $.inArray( $( this ).attr( 'type' ), [ 'select' ] ) !== -1 ) {
                                    $( this ).val( paymentDetails[ ID ] ).trigger( 'change' );
                                } else if ( null !== $( this ).val() && 0 === $( this ).val().length ) {
                                    $( this ).val( paymentDetails[ ID ] ).trigger( 'change' );
                                }
                            }
                        });
                    }

                    // Check for error
                    if ( data && 'failure' === data.result ) {

                        var $form = $( 'form.checkout' );

                        // Remove notices from all sources
                        $( '.woocommerce-error, .woocommerce-message' ).remove();

                        // Add new errors returned by this event
                        if ( data.messages ) {
                            $form.prepend( '<div class="woocommerce-NoticeGroup woocommerce-NoticeGroup-updateOrderReview">' + data.messages + '</div>' ); // eslint-disable-line max-len
                        } else {
                            $form.prepend( data );
                        }

                        // Lose focus for all fields
                        $form.find( '.input-text, select, input:checkbox' ).trigger( 'validate' ).trigger( 'blur' );

                        wc_checkout_form.scroll_to_notices();
                    }

                    // Re-init methods
                    wc_checkout_form.init_payment_methods();

                    // Fire updated_checkout event.
                    $( document.body ).trigger( 'updated_checkout', [ data ] );

                    let payments = document.querySelector('.checkout-payments');
                    payments.style.position = 'relative';
                    payments.style.opacity = '1';

                }

            });
        },
        handleUnloadEvent: function( e ) {
            // Modern browsers have their own standard generic messages that they will display.
            // Confirm, alert, prompt or custom message are not allowed during the unload event
            // Browsers will display their own standard messages

            // Check if the browser is Internet Explorer
            if((navigator.userAgent.indexOf('MSIE') !== -1 ) || (!!document.documentMode)) {
                // IE handles unload events differently than modern browsers
                e.preventDefault();
                return undefined;
            }

            return true;
        },
        attachUnloadEventsOnSubmit: function() {
            $( window ).on('beforeunload', this.handleUnloadEvent);
        },
        detachUnloadEventsOnSubmit: function() {
            $( window ).off('beforeunload', this.handleUnloadEvent);
        },
        blockOnSubmit: function( $form ) {
            var isBlocked = $form.data( 'blockUI.isBlocked' );

            if ( 1 !== isBlocked ) {
                $form.block({
                    message: null,
                    overlayCSS: {
                        background: '#fff',
                        opacity: 0.6
                    }
                });
            }

        },
        submitOrder: function() {
            wc_checkout_form.blockOnSubmit( $( this ) );
        },

        to_stage: function(e){
            let el = e.target.closest('.checkout-stage-el');
            if(el){
                let mainContainer = document.querySelector('.checkout-container');
                let maxStage = mainContainer.getAttribute('data-max-stage');
                let maxStep = mainContainer.getAttribute('data-max-step');
                maxStage = parseInt(maxStage);
                let stage = el.getAttribute('data-stage-number');
                let step = el.getAttribute('data-step-number');
                if(stage && step && maxStage >= 3){
                    let back = true;
                    wc_checkout_form.goToStage(stage, step, false, true, false, back);
                }
            }
        },

        goToStageManual: function(){

            var $form = $( 'form.woocommerce-checkout' );

            $form.addClass('processing').block({
                message: null,
                overlayCSS: {
                    background: '#fff',
                    opacity: 0.6
                }
            });

            wc_checkout_form.blockOnSubmit( $form );
            let mainContainer = document.querySelector('.checkout-container');

            let item = this;
            let goToStage = item.getAttribute('data-go-to-stage');
            let goToStep = item.getAttribute('data-go-to-step');

            let action = item.getAttribute('data-action');

            if(goToStage && goToStep){

                goToStage = parseInt(goToStage);
                goToStep = parseInt(goToStep);

                if(goToStage === 2){
                    let itemCont;
                    let term = item.getAttribute('data-term');
                    if(term == 'shipping'){
                        itemCont = document.querySelector('.data-group-shipping');
                    } else {
                        itemCont = document.querySelector('.data-group-billing');
                    }
                    toggleFields(itemCont);
                    if(action !== 'open'){
                        wc_checkout_form.goToStage(2, 2, false, false, false, true, false, false);
                    } else {
                        wc_checkout_form.$checkout_form.removeClass( 'processing' ).unblock();
                    }
                } else if(goToStage === 3){
                    wc_checkout_form.goToStage(3, 0, false, false, false, true, false, false);
                }
            }
        },

        checkPaymentFields: function(){
            if(wc_checkout_form.get_payment_method() === 'stripe'){
                var $form = $( 'form.woocommerce-checkout' );
                console.log(wc_checkout_form.get_payment_method());
                if ( $form.triggerHandler( 'check_fields' ) !== false && $form.triggerHandler( 'check_fields_' + wc_checkout_form.get_payment_method() ) !== false ) {
                    console.log(true);
                    return false;
                } else {
                    console.log(false);
                    return false;
                }
            } else {
                return true;
            }
        },

        nextStage: function(){

            let goToStage = this.getAttribute('data-go-to-stage');
            let goToStep = this.getAttribute('data-go-to-step');

            goToStage = parseInt(goToStage);
            goToStep = parseInt(goToStep);

            var $form = $( 'form.woocommerce-checkout' );

            $form.addClass('processing').block({
                message: null,
                overlayCSS: {
                    background: '#fff',
                    opacity: 0.6
                }
            });

            wc_checkout_form.blockOnSubmit( $form );

            var dataFields;


            if(goToStep == 2 && goToStage == 2){

                dataFields = $('.v-shipping-fields :input').serialize();

                let data = {
                    action: 'check_main_user_fields',
                    dataFields: dataFields,
                };

                wc_checkout_form.checkUserFields(data, goToStage, goToStep);

            }

            else if(goToStage == 3){

                let userFields = getFields();

                let dataFields;
                let addingFields;

                let updateShipping = false;
                let updateBilling = false;

                let shipping = document.querySelector('.step-2-shipping');
                let billing = document.querySelector('.step-2-billing');

                if(document.querySelector('[name="billing_phone"]').value){
                    dataFields = $('.customer-phone :input').serialize();
                }

                if(shipping.classList.contains('active')){
                    updateShipping = true;
                    addingFields = $('.step-2-shipping :input').serialize();
                    if(dataFields){
                        dataFields = dataFields + '&' + addingFields;
                    } else {
                        dataFields = addingFields;
                    }

                } if(billing.classList.contains('active')){
                    updateBilling = true;
                    if(userFields['secondFormBillingFirstName'] || userFields['secondFormBillingLastName'] || userFields['secondFormBillingAddress'] || userFields['secondFormBillingPostCode'] || userFields['secondFormBillingCity']){
                        addingFields = $('.step-2-billing :input').serialize();
                        if(dataFields){
                            dataFields = dataFields + '&' + addingFields;
                        } else {
                            dataFields = addingFields;
                        }
                    }
                }

                let data = {
                    action: 'check_main_user_fields',
                    dataFields: dataFields,
                };

                wc_checkout_form.checkUserFields(data, goToStage, goToStep, updateShipping, updateBilling);
            }

            else if(goToStage != 5) {
                wc_checkout_form.goToStage(goToStage, goToStep);
            }

        },

        checkUserFields: function(data, goToStage, goToStep, updateShipping = false, updateBilling = false){

            $.ajax({
                url: ajaxurl,
                method: 'POST',
                data: data,
                success: function (response) {
                    /*console.log(response);*/
                    if(response.result === 'success'){
                        wc_checkout_form.goToStage(goToStage, goToStep, false, true, false, false, updateShipping, updateBilling);
                    } else {
                        wc_checkout_form.submit_error(response.message );
                    }
                },
                error:	function( jqXHR, textStatus, errorThrown ) {
                    wc_checkout_form.submit_error( '<div class="woocommerce-error">' + errorThrown + '</div>' );
                }
            });
        },

        goToStage: function(goToStage, goToStep, error = false, scroll = true, scrollToElement = false, back = false, updateShipping = false, updateBilling = false){


            if (goToStep == 2 && back == false){

                let userFields = getFields();

                appendInnerHtml([userFields['firstFormShippingFirstName'], userFields['firstFormShippingLastName']], '.c-firstname-lastname');
                appendInnerHtml([userFields['firstFormShippingAddress']], '.c-address');
                appendInnerHtml([userFields['firstFormShippingPostCode'], userFields['firstFormShippingCity']], '.c-postcode-city');
                appendInnerHtml([userFields['firstFormShippingEmail']], '.c-email');

                let editedShippingCont =  document.querySelector('.step-2-shipping');

                editedShippingCont.querySelector('[name="s_first_name"]').value = userFields['firstFormShippingFirstName'];
                editedShippingCont.querySelector('[name="s_last_name"]').value = userFields['firstFormShippingLastName'];
                editedShippingCont.querySelector('[name="s_address_1"]').value = userFields['firstFormShippingAddress'];
                editedShippingCont.querySelector('[name="s_postcode"]').value = userFields['firstFormShippingPostCode'];
                editedShippingCont.querySelector('[name="s_city"]').value = userFields['firstFormShippingCity'];

                editedShippingCont.querySelector('[name="s_company"]').value = userFields['firstFormShippingCompany'];
                editedShippingCont.querySelector('[name="b_email"]').value = userFields['firstFormShippingEmail'];

            } else if(goToStage == 3){

                let userFields = getFields();

                if(updateShipping){
                    userFields['firstFormShippingFirstNameField'].value = userFields['secondFormShippingFirstName'];
                    userFields['firstFormShippingLastNameField'].value = userFields['secondFormShippingLastName'];
                    userFields['firstFormShippingAddressField'].value = userFields['secondFormShippingAddress'];
                    userFields['firstFormShippingPostCodeField'].value = userFields['secondFormShippingPostCode'];
                    userFields['firstFormShippingCityField'].value = userFields['secondFormShippingCity'];
                    userFields['firstFormShippingCompanyField'].value = userFields['secondFormShippingCompany'];
                    userFields['firstFormShippingEmailField'].value = userFields['secondFormShippingEmail'];

                    appendInnerHtml([userFields['secondFormShippingFirstName'], userFields['secondFormShippingLastName']], '.c-firstname-lastname');
                    appendInnerHtml([userFields['secondFormShippingAddress']], '.c-address');
                    appendInnerHtml([userFields['secondFormShippingPostCode'], userFields['secondFormShippingCity']], '.c-postcode-city');
                    appendInnerHtml([userFields['secondFormShippingEmail']], '.c-email');

                } else {

                    userFields['secondFormShippingFirstNameField'].value = userFields['firstFormShippingFirstName'];
                    userFields['secondFormShippingLastNameField'].value = userFields['firstFormShippingLastName'];
                    userFields['secondFormShippingAddressField'].value = userFields['firstFormShippingAddress'];
                    userFields['secondFormShippingPostCodeField'].value = userFields['firstFormShippingPostCode'];
                    userFields['secondFormShippingCityField'].value = userFields['firstFormShippingCity'];
                    userFields['secondFormShippingCompanyField'].value = userFields['firstFormShippingCompany'];
                    userFields['secondFormShippingEmailField'].value = userFields['firstFormShippingEmail'];

                }

                userFields = getFields();

                let closeInfo = false;

                if(userFields['secondFormBillingFirstName'] && userFields['secondFormBillingLastName'] && userFields['secondFormBillingAddress'] && userFields['secondFormBillingPostCode'] && userFields['secondFormBillingCity']){
                    if(userFields['secondFormShippingFirstName'] != userFields['secondFormBillingFirstName'] || userFields['secondFormShippingLastName'] != userFields['secondFormBillingLastName'] || userFields['secondFormShippingAddress'] != userFields['secondFormBillingAddress'] || userFields['secondFormBillingPostCode'] != userFields['secondFormShippingPostCode'] || userFields['secondFormShippingCity'] != userFields['secondFormBillingCity']){
                        appendInnerHtml([userFields['secondFormBillingFirstName'], userFields['secondFormBillingLastName']], '.c-billing-firstname-lastname');
                        appendInnerHtml([userFields['secondFormBillingAddress']], '.c-billing-address');
                        appendInnerHtml([userFields['secondFormBillingPostCode'], userFields['secondFormBillingCity']], '.c-billing-postcode-city');
                        closeInfo = true;
                    }
                }

                let infoMessages = document.querySelectorAll('.billing-message');
                let infoAddresses = document.querySelectorAll('.billing-address-data');

                if(closeInfo){
                    infoMessages.forEach(function(it){
                        it.classList.add('hidden');
                    });
                    infoAddresses.forEach(function(it){
                        it.classList.remove('hidden');
                    });
                } else {
                    infoMessages.forEach(function(it){
                        it.classList.remove('hidden');
                    });
                    infoAddresses.forEach(function(it){
                        it.classList.add('hidden');
                    });
                }

                if(!closeInfo){
                    userFields['mainFormBillingFirstNameField'].value = userFields['firstFormShippingFirstName'];
                    userFields['mainFormBillingLastNameField'].value = userFields['firstFormShippingLastName'];
                    userFields['mainFormBillingAddressField'].value = userFields['firstFormShippingAddress'];
                    userFields['mainFormBillingPostCodeField'].value = userFields['firstFormShippingPostCode'];
                    userFields['mainFormBillingCityField'].value = userFields['firstFormShippingCity'];
                    userFields['mainFormBillingCompanyField'].value = userFields['firstFormShippingCompany'];
                } else if(updateBilling) {
                    userFields['mainFormBillingFirstNameField'].value = userFields['secondFormBillingFirstName'];
                    userFields['mainFormBillingLastNameField'].value = userFields['secondFormBillingLastName'];
                    userFields['mainFormBillingAddressField'].value = userFields['secondFormBillingAddress'];
                    userFields['mainFormBillingPostCodeField'].value = userFields['secondFormBillingPostCode'];
                    userFields['mainFormBillingCityField'].value = userFields['secondFormBillingCity'];
                    userFields['mainFormBillingCompanyField'].value = userFields['secondFormBillingCompany'];
                }

                userFields = getFields();

                userFields['secondFormBillingFirstNameField'].value = userFields['mainFormBillingFirstName'];
                userFields['secondFormBillingLastNameField'].value = userFields['mainFormBillingLastName'];
                userFields['secondFormBillingAddressField'].value = userFields['mainFormBillingAddress'];
                userFields['secondFormBillingPostCodeField'].value = userFields['mainFormBillingPostCode'];
                userFields['secondFormBillingCityField'].value = userFields['mainFormBillingCity'];
                userFields['secondFormBillingCompanyField'].value = userFields['mainFormBillingCompany'];

                userFields['mainFormShippingFirstNameField'].value = userFields['firstFormShippingFirstName'];
                userFields['mainFormShippingLastNameField'].value = userFields['firstFormShippingLastName'];
                userFields['mainFormShippingAddressField'].value = userFields['firstFormShippingAddress'];
                userFields['mainFormShippingPostCodeField'].value = userFields['firstFormShippingPostCode'];
                userFields['mainFormShippingCityField'].value = userFields['firstFormShippingCity'];
                userFields['mainFormShippingCompanyField'].value = userFields['firstFormShippingCompany'];

                userFields['mainFormBillingEmailField'].value = userFields['firstFormShippingEmail'];

                let editCont = document.querySelectorAll('.data-group-s');

                editCont.forEach(function(it){
                    let openClose = it.querySelector('.close-on-open');
                    let fieldsCont = it.querySelector('.edit-edited-fields');
                    let fields = it.querySelector('.checkout-main-user-fields');
                    let button = it.querySelector('.edit-fields-checkout');

                    button.classList.remove('active');
                    fields.classList.remove('active');
                    fieldsCont.classList.add('hidden');
                    openClose.classList.remove('hidden');

                });

            }

            wc_checkout_form.finalStage(goToStage, goToStep, back, scroll, error);

        },

        finalStage: function(goToStage, goToStep, back, scroll, error){

            let mainContainer = document.querySelector('.checkout-container');

            $( '.woocommerce-NoticeGroup-checkout, .woocommerce-error, .woocommerce-message' ).remove();

            let maxStage = mainContainer.getAttribute('data-max-stage');
            let maxStep = mainContainer.getAttribute('data-max-step');
            maxStage = parseInt(maxStage);
            maxStep = parseInt(maxStep);

            if(!back){
                if(maxStage > goToStage){
                    goToStage = maxStage
                }
                if(maxStep > goToStep){
                    goToStep = maxStep
                }
                mainContainer.setAttribute('data-max-stage', goToStage);
                mainContainer.setAttribute('data-max-step', goToStep);
            }

            let stageIndicatorItems = document.querySelectorAll('.checkout-stage-el');
            stageIndicatorItems.forEach(function(item){
                let stageNumber = item.getAttribute('data-stage-number');
                if(parseInt(stageNumber) < goToStage){
                    item.classList.remove('active');
                    item.classList.add('has-done');
                } else if(parseInt(stageNumber) == goToStage){
                    item.classList.add('active');
                    item.classList.remove('has-done');
                } else if(parseInt(stageNumber) > goToStage){
                    item.classList.remove('active');
                    item.classList.remove('has-done');
                }
            });

            mainContainer.setAttribute('data-stage', goToStage);
            mainContainer.setAttribute('data-step', goToStep);
            wc_checkout_form.$checkout_form.removeClass( 'processing' ).unblock();
            if(scroll){
                if(error){
                    $.scroll_to_notices($( '#stripe-payment-data' ));
                } else {
                    wc_checkout_form.scroll_to_notices();
                }
            }
        },

        submit: function() {
            wc_checkout_form.reset_update_checkout_timer();
            var $form = $( this );

            if ( $form.is( '.processing' ) ) {
                return false;
            }

            // Trigger a handler to let gateways manipulate the checkout if needed
            // eslint-disable-next-line max-len
            if ( $form.triggerHandler( 'checkout_place_order' ) !== false && $form.triggerHandler( 'checkout_place_order_' + wc_checkout_form.get_payment_method() ) !== false ) {

                $form.addClass( 'processing' );

                wc_checkout_form.blockOnSubmit( $form );

                // Attach event to block reloading the page when the form has been submitted
                wc_checkout_form.attachUnloadEventsOnSubmit();

                // ajaxSetup is global, but we use it to ensure JSON is valid once returned.
                $.ajaxSetup( {
                    dataFilter: function( raw_response, dataType ) {
                        // We only want to work with JSON
                        if ( 'json' !== dataType ) {
                            return raw_response;
                        }

                        if ( wc_checkout_form.is_valid_json( raw_response ) ) {
                            return raw_response;
                        } else {
                            // Attempt to fix the malformed JSON
                            var maybe_valid_json = raw_response.match( /{"result.*}/ );

                            if ( null === maybe_valid_json ) {
                                console.log( 'Unable to fix malformed JSON' );
                            } else if ( wc_checkout_form.is_valid_json( maybe_valid_json[0] ) ) {
                                console.log( 'Fixed malformed JSON. Original:' );
                                console.log( raw_response );
                                raw_response = maybe_valid_json[0];
                            } else {
                                console.log( 'Unable to fix malformed JSON' );
                            }
                        }

                        return raw_response;
                    }
                } );

                $.ajax({
                    type:		'POST',
                    url:		wc_checkout_params.checkout_url,
                    data:		$form.serialize(),
                    dataType:   'json',
                    success:	function( result ) {

                        // Detach the unload handler that prevents a reload / redirect
                        wc_checkout_form.detachUnloadEventsOnSubmit();

                        try {
                            if ( 'success' === result.result && $form.triggerHandler( 'checkout_place_order_success', result ) !== false ) {
                                if ( -1 === result.redirect.indexOf( 'https://' ) || -1 === result.redirect.indexOf( 'http://' ) ) {
                                    window.location = result.redirect;
                                } else {
                                    window.location = decodeURI( result.redirect );
                                }
                            } else if ( 'failure' === result.result ) {
                                throw 'Result failure';
                            } else {
                                throw 'Invalid response';
                            }
                        } catch( err ) {
                            // Reload page
                            if ( true === result.reload ) {
                                window.location.reload();
                                return;
                            }

                            // Trigger update in case we need a fresh nonce
                            if ( true === result.refresh ) {
                                $( document.body ).trigger( 'update_checkout' );
                            }

                            // Add new errors
                            if ( result.messages ) {
                                wc_checkout_form.submit_error( result.messages );
                            } else {
                                wc_checkout_form.submit_error( '<div class="woocommerce-error">' + wc_checkout_params.i18n_checkout_error + '</div>' ); // eslint-disable-line max-len
                            }
                        }
                    },
                    error:	function( jqXHR, textStatus, errorThrown ) {
                        // Detach the unload handler that prevents a reload / redirect
                        wc_checkout_form.detachUnloadEventsOnSubmit();
                        wc_checkout_form.submit_error( '<div class="woocommerce-error">' + errorThrown + '</div>' );
                    }
                });
            }

            return false;
        },
        submit_error: function( error_message, timeout = 0 ) {
            $( '.woocommerce-NoticeGroup-checkout, .woocommerce-error, .woocommerce-message' ).remove();
            wc_checkout_form.$checkout_form.prepend( '<div class="woocommerce-NoticeGroup woocommerce-NoticeGroup-checkout">' + error_message + '</div>' );
            wc_checkout_form.$checkout_form.removeClass( 'processing' ).unblock();
            wc_checkout_form.$checkout_form.find( '.input-text, select, input:checkbox' ).trigger( 'validate' ).trigger( 'blur' );
            wc_checkout_form.scroll_to_notices();
            $( document.body ).trigger( 'checkout_error' , [ error_message ] );
        },
        scroll_to_notices: function() {
            $( 'html, body' ).animate( {
                scrollTop: (0)
            }, 800 );
        }
    };

    var wc_checkout_coupons = {
        init: function() {
            $( document.body ).on( 'change', 'select.item-cart-qty', this.update_qty );
            $( document.body ).on( 'click', 'a.showcoupon', this.show_coupon_form );
            $( document.body ).on( 'click', '.woocommerce-remove-coupon', this.remove_coupon );
            $( '.coupon-checkout-cont .checkout-coupon-b' ).on( 'click', this.submit );
        },

        update_qty: function (e) {
            e.preventDefault();

            var itemsContainer = $('.checkout-order-review-cont');
            itemsContainer.addClass('processing').block({
                message: null,
                overlayCSS: {
                    background: '#fff',
                    opacity: 0.6
                }
            });

            var container = $('.woocommerce-checkout-review-order');
            container.addClass('processing').block({
                message: null,
                overlayCSS: {
                    background: '#fff',
                    opacity: 0.6
                }
            });

            var dataQty = $('.checkout-order-review-cont :input').serialize();

            let data = {
                action: 'checkout_update_qty',
                dataQty: dataQty,
            };

            $.ajax({
                url: ajaxurl,
                method: 'POST',
                data: data,
                success: function (response) {
                    if(response.hasOwnProperty('items')){
                        $(document.body).trigger('update_checkout', {update_shipping_method: false});
                        $(itemsContainer).empty();
                        $(itemsContainer).append(response['items']);
                    }
                },
                complete: function () {
                    itemsContainer.removeClass( 'processing' ).unblock();
                    container.removeClass( 'processing' ).unblock();
                    let qty = 0;
                    let qtyEls = document.querySelectorAll('select.item-cart-qty');
                    qtyEls.forEach(function(el){
                        let value = el.value;
                        if(parseInt(value)){
                            qty += parseInt(value);
                        }
                    });
                    let cartIcon = document.querySelector('.cart-link.header-info-link');
                    let quantityEls = document.querySelectorAll('.pr-qty');
                    quantityEls.forEach(function(qtyEl){
                        if(qty > 0){
                            cartIcon.classList.add('active');
                            cartIcon.classList.add('reload');
                            qtyEl.classList.remove('hidden');
                        } else {
                            qtyEl.classList.add('hidden');
                            cartIcon.classList.remove('active');
                            cartIcon.classList.remove('reload');
                        }
                        qtyEl.innerHTML = qty.toString();
                    });
                }
            });
        },

        show_coupon_form: function() {
            $( '.checkout_coupon' ).slideToggle( 400, function() {
                $( '.checkout_coupon' ).find( ':input:eq(0)' ).trigger( 'focus' );
            });
            return false;
        },
        submit: function() {

            var $form = $('.coupon-checkout-cont');

            if ( $form.is( '.processing' ) ) {
                return false;
            }

            $form.addClass( 'processing' ).block({
                message: null,
                overlayCSS: {
                    background: '#fff',
                    opacity: 0.6
                }
            });

            var data = {
                security:		wc_checkout_params.apply_coupon_nonce,
                coupon_code:	$form.find( 'input[name="coupon_code_checkout"]' ).val()
            };

            $.ajax({
                type:		'POST',
                url:		wc_checkout_params.wc_ajax_url.toString().replace( '%%endpoint%%', 'apply_coupon' ),
                data:		data,
                success:	function( code ) {
                    $( '.woocommerce-error, .woocommerce-message' ).remove();
                    $form.removeClass( 'processing' ).unblock();

                    if ( code ) {
                        $('form.woocommerce-checkout').prepend(code);
                        $( document.body ).trigger( 'applied_coupon_in_checkout', [ data.coupon_code ] );
                        $( document.body ).trigger( 'update_checkout', { update_shipping_method: false } );
                        if(document.querySelector('.woocommerce-grey-container-inner .woocommerce-error') != null || document.querySelector('.woocommerce-grey-container-inner .woocommerce-message') != null){
                            wc_checkout_form.scroll_to_notices();
                        }
                    }
                },
                dataType: 'html'
            });

            return false;
        },
        remove_coupon: function( e ) {
            e.preventDefault();

            var container = $( this ).parents( '.woocommerce-checkout-review-order' ),
                coupon    = $( this ).data( 'coupon' );

            container.addClass( 'processing' ).block({
                message: null,
                overlayCSS: {
                    background: '#fff',
                    opacity: 0.6
                }
            });

            var data = {
                security: wc_checkout_params.remove_coupon_nonce,
                coupon:   coupon
            };

            $.ajax({
                type:    'POST',
                url:     wc_checkout_params.wc_ajax_url.toString().replace( '%%endpoint%%', 'remove_coupon' ),
                data:    data,
                success: function( code ) {
                    $( '.woocommerce-error, .woocommerce-message' ).remove();
                    container.removeClass( 'processing' ).unblock();

                    if ( code ) {

                        $( 'form.woocommerce-checkout' ).before( code );

                        $( document.body ).trigger( 'removed_coupon_in_checkout', [ data.coupon ] );
                        $( document.body ).trigger( 'update_checkout', { update_shipping_method: false } );

                        if(document.querySelector('.woocommerce-grey-container-inner .woocommerce-error') != null || document.querySelector('.woocommerce-grey-container-inner .woocommerce-message') != null){
                            wc_checkout_form.scroll_to_notices();
                        }

                        // Remove coupon code from coupon field
                        $( '.coupon-checkout-cont' ).find( 'input[name="coupon_code_checkout"]' ).val( '' );
                    }
                },
                error: function ( jqXHR ) {
                    if ( wc_checkout_params.debug_mode ) {
                        console.log( jqXHR.responseText );
                    }
                },
                dataType: 'html'
            });
        }
    };

    var wc_checkout_login_form = {
        init: function() {
            $( document.body ).on( 'click', 'a.showlogin', this.show_login_form );
        },
        show_login_form: function() {
            $( 'form.login, form.woocommerce-form--login' ).slideToggle();
            return false;
        }
    };

    var wc_terms_toggle = {
        init: function() {
            $( document.body ).on( 'click', 'a.woocommerce-terms-and-conditions-link', this.toggle_terms );
        },

        toggle_terms: function() {
            if ( $( '.woocommerce-terms-and-conditions' ).length ) {
                $( '.woocommerce-terms-and-conditions' ).slideToggle( function() {
                    var link_toggle = $( '.woocommerce-terms-and-conditions-link' );

                    if ( $( '.woocommerce-terms-and-conditions' ).is( ':visible' ) ) {
                        link_toggle.addClass( 'woocommerce-terms-and-conditions-link--open' );
                        link_toggle.removeClass( 'woocommerce-terms-and-conditions-link--closed' );
                    } else {
                        link_toggle.removeClass( 'woocommerce-terms-and-conditions-link--open' );
                        link_toggle.addClass( 'woocommerce-terms-and-conditions-link--closed' );
                    }
                } );

                return false;
            }
        }
    };

    wc_checkout_form.init();
    wc_checkout_coupons.init();
    wc_checkout_login_form.init();
    wc_terms_toggle.init();
});
