jQuery(document).ready(function($) {

    if(currentLanguage && currentRegion){
        let els = document.querySelectorAll('[data-lang]');
        if(els.length){
            let regexp = /\/?\w{2}\/\w{2}\//;
            els.forEach(item => {
                let href = item.getAttribute('href');
                if(href){
                    let result = href.match(regexp);
                    if(result && result[0]){
                        let newHref = href.replace(regexp, '/' + currentRegion + '/' + currentLanguage + '/');
                        item.setAttribute('href', newHref);
                    }
                }
            });
        }
    }

    let userHasInteracted = false;
    document.addEventListener('click', function(){
        userHasInteracted = true;
    });

    function currentYPosition() {
        if (self.pageYOffset) return self.pageYOffset;
        if (document.documentElement && document.documentElement.scrollTop)
            return document.documentElement.scrollTop;
        if (document.body.scrollTop) return document.body.scrollTop;
        return 0;
    }

    function showNotice(message, type='success'){
        $( '.woocommerce-error, .woocommerce-message' ).remove();
        let noticeContainer = document.querySelector('.woocommerce-notices-wrapper.avior-wrapper');
        if(!noticeContainer){
            noticeContainer = document.querySelector('.woocommerce-notices-wrapper');
        }
        let notice;
        if(message && noticeContainer){
            if(type == 'success'){
                notice = '<div class="woocommerce-message" role="alert">'+ message +'</div>';
            } else if(type == 'error'){
                notice = '<ul class="woocommerce-error" role="alert"><li>'+ message +'</li></ul>';
            }
            $(noticeContainer).append(notice);
            $( 'html, body' ).animate( {
                scrollTop: (0)
            }, 800 );
        }
    }

    /* slow hide element */
    function slowHide(el, time = 0.25){
        let processing = el.querySelector('.popup-processing');
        el.style.transition = 'all '+ time +'s ease-out';
        el.style.opacity = '0';
        setTimeout(function(){
            el.style.display = 'none';
            if(processing){
                processing.classList.add('hidden');
            }
            el.style.opacity = null;
            el.style.transition = null;
        }, 270);
    }
    /* end slow hide element */

    /* slow show element */
    function slowShow(el, display = 'flex', time = 0.25){
        el.style.transition =  'all '+ time +'s ease-out 0s';
        el.style.opacity = '0';
        el.style.display = display;
        setTimeout(function(){
            el.style.opacity = '1';
        }, 0);
        setTimeout(function(){
            el.style.opacity = null;
            el.style.transition = null;
        }, time + 100);
    }
    /* end slow show element */

    function loaderShow(){
        let loader = document.querySelector('.loader');
        if(loader && loader.classList.contains('hidden')){
            loader.classList.remove('hidden');
            loader.classList.add('visible');
        }
    }
    function loaderHide() {
        let loader = document.querySelector('.loader');
        if (loader) {
            loader.style.opacity = 0;
            setTimeout(function () {
                loader.classList.remove('visible');
                loader.classList.add('hidden');
            }, 800);
        }
    }

    function cropContent(el, p, width = 0, height = 0, step = 9){

        let regexp = /[\.\-\s\W]/;

        let outerHeight = el.offsetHeight;

        if(!width){
            width = el.offsetWidth;
        }

        p.style.overflow = 'hidden';
        p.style.width = width + 'px';
        p.style.minWidth = width + 'px';

        if(!height){
            height = el.offsetHeight;
        }

        p.style.height = height + 'px';
        p.style.maxHeight = height + 'px';

        let descriptionText = el.getAttribute('data-description');

        if (descriptionText) {

            let len = descriptionText.length;
            p.innerHTML = descriptionText;

            let innerHeight = p.scrollHeight;
            if(height){
                outerHeight = height;
            }

            if(innerHeight > outerHeight){
                while (innerHeight > outerHeight) {
                    descriptionText = descriptionText.slice(0, len - step);
                    len = descriptionText.length;
                    p.innerHTML = descriptionText;
                    outerHeight = p.offsetHeight;
                    innerHeight = p.scrollHeight;
                }

                descriptionText = descriptionText.slice(0, len - 3);

                let lastChar = descriptionText[descriptionText.length - 1];

                while (lastChar.match(regexp)) {
                    len = descriptionText.length;
                    descriptionText = descriptionText.slice(0, len - 2);
                    len = descriptionText.length;
                    lastChar = descriptionText[descriptionText.length - 1];
                }

                descriptionText = descriptionText + '...';
            }

            el.innerHTML = descriptionText;
            el.style.opacity = '1';

        }
    }

    function removeEl(el){
        let height = el.style.offsetHeight;
        el.style.height = height + 'px';
        el.style.opacity = '0';
        setTimeout(function(){
            el.style.margin = '0';
            el.style.height = '0';
            setTimeout(function(){
                el.remove();
            }, 220);
        }, 220);
    }


    /* switch language */
    {
        if(document.querySelector('.popup-switch-language') != null){

            class Locale {

                constructor(startState) {
                    this.startState = JSON.parse(JSON.stringify(startState));
                    this.currentState = JSON.parse(JSON.stringify(startState));
                }

                startState = {};
                currentState = {};
                data = {};

                get state(){
                    return this.currentState;
                }

                reset(){
                    this.currentState = JSON.parse(JSON.stringify(this.startState));
                }

                changeLocale(data){
                    let state = this.currentState;

                }

            }



            function changeDropdownStage(dropdown, state){
                if(state){
                    setTimeout(function(){
                        dropdown.classList.add('active');
                        dropdown.style.maxHeight = dropdown.scrollHeight + 'px';
                        dropdown.style.opacity = '1';
                    }, 0);
                } else {
                    setTimeout(function(){
                        dropdown.classList.remove('active');
                        dropdown.style.maxHeight = null;
                        dropdown.style.opacity = '0';
                    }, 0);
                }
            }


            let selectEls = document.querySelectorAll('.languages-select-value');
            let selectLanguageEls = document.querySelectorAll('.language.r-l-select-outer');
            let regionEl = document.querySelector('.region-value.languages-select-value');
            let regionElText = regionEl.querySelector('.r-l-select-name');

            document.addEventListener('click', function(e){
                let target = e.target;
                if(target.closest('.languages-select-value')){
                    let el = target.closest('.languages-select-value');
                    let id = el.getAttribute('data-id');
                    if(!el.classList.contains('inactive')){
                        let parent = el.closest('.r-l-select-outer');
                        let inner = parent.querySelector('.r-l-select-outer-inner');
                        if(inner){
                            el.classList.toggle('active');
                            if(el.classList.contains('active')){
                                selectEls.forEach(function(elSelect){
                                    let elSelID = elSelect.getAttribute('data-id');
                                    if(elSelID !== id){
                                        if(!elSelect.classList.contains('inactive')){
                                            let parent = elSelect.closest('.r-l-select-outer');
                                            let inner = parent.querySelector('.r-l-select-outer-inner');
                                            if(inner){
                                                elSelect.classList.remove('active');
                                                changeDropdownStage(inner, false);
                                            }
                                        }
                                    }
                                });
                                changeDropdownStage(inner, true);
                            } else {
                                changeDropdownStage(inner, false);
                            }
                        }
                    }
                }

                else if(target.closest('.r-l-select-item')){

                    let outer = target.closest('.r-l-select-outer');
                    let inner = target.closest('.r-l-select-outer-inner');
                    let selectItem = outer.querySelector('.languages-select-value');
                    let selectItemText = selectItem.querySelector('.r-l-select-name');
                    let option = target.closest('.r-l-select-item');

                    if(option){
                        let name = option.getAttribute('data-name');
                        let slug = option.getAttribute('data-value');

                        let selectItemValue = selectItem.getAttribute('data-value');

                        selectItemText.innerHTML = name;
                        selectItem.setAttribute('data-value', slug);


                        let activeEl = inner.querySelector('.r-l-select-item.selected');

                        let currentElID = option.getAttribute('data-id');

                        activeEl.classList.remove('selected');
                        activeEl.classList.remove('first-active');
                        activeEl.classList.remove('last-active');

                        let els = inner.querySelectorAll('.r-l-select-item');
                        let count = els.length;

                        currentElID = parseInt(currentElID);
                        let additionalClass;
                        if(currentElID === 1){
                            additionalClass = 'first-active';
                        } else if(currentElID === count){
                            additionalClass = 'last-active';
                        }
                        option.classList.add('selected');
                        option.classList.add(additionalClass);

                        if(outer && outer.classList.contains('region')){
                            selectLanguageEls.forEach(function(s){
                                let langSlug = s.getAttribute('data-region');
                                if(langSlug !== slug){
                                    s.classList.remove('active');
                                } else {
                                    s.classList.add('active');
                                }
                            });
                        }

                        selectItem.classList.remove('active');
                        changeDropdownStage(inner, false);

                    }

                }

                else {
                    selectEls.forEach(function(elSelect){
                        if(!elSelect.classList.contains('inactive')){
                            let parent = elSelect.closest('.r-l-select-outer');
                            let inner = parent.querySelector('.r-l-select-outer-inner');
                            if(inner && inner.classList.contains('active')){
                                elSelect.classList.remove('active');
                                changeDropdownStage(inner, false);
                            }
                        }
                    });
                }
            });

            let button = document.querySelector('.languages-switcher-button');
            let switcherPopup = document.querySelector('.popup-switch-language');
            let spinner = document.querySelector('.popup-switch-language .popup-processing');

            let currentLanguage = switcherPopup.getAttribute('data-current-language');
            let currentRegion = switcherPopup.getAttribute('data-current-region');

            button.onclick = function(e){
                slowShow(switcherPopup);
            }

            let close = switcherPopup.querySelector('.popup-close');
            let overlay = switcherPopup.querySelector('.popup-overlay');
            [close, overlay].forEach(function(cl){
                cl.onclick = function(e){
                    slowHide(switcherPopup);
                    setTimeout(function(){
                        setSwitcherValues(currentRegion, currentLanguage)
                    }, 300);
                }
            });


            function setSwitcherValues(regionSlug, langSlug){

                let regionOptions = document.querySelectorAll('.region.r-l-select-outer .r-l-select-item');
                if(regionOptions.length){
                    let rName;
                    let count = regionOptions.length;
                    regionOptions.forEach(function(option){
                        option.classList.remove('selected');
                        option.classList.remove('first-active');
                        option.classList.remove('last-active');
                        let id = option.getAttribute('data-id');
                        let value = option.getAttribute('data-value');
                        if(value === regionSlug){
                            id = parseInt(id);
                            let additionalClass;
                            if(id === 1){
                                additionalClass = 'first-active';
                            } else if(id === count){
                                additionalClass = 'last-active';
                            }
                            option.classList.add('selected');
                            option.classList.add(additionalClass);
                            rName = option.getAttribute('data-name');
                        }
                    });
                    regionEl.setAttribute('data-value', regionSlug);
                    if(rName){
                        regionElText.innerHTML = rName;
                    }

                    let lOuters = document.querySelectorAll('.language.r-l-select-outer');
                    lOuters.forEach(function(el){

                        el.classList.remove('active');
                        let rSlug = el.getAttribute('data-region');
                        if(rSlug === regionSlug){
                            el.classList.add('active');
                        }
                        let elSel = el.querySelector('.language-value');
                        let selectItemText = elSel.querySelector('.r-l-select-name');
                        let itemLanguage;
                        let itemName;

                        let regionMatching = false;
                        if(rSlug === regionSlug){
                            regionMatching = true;
                        }

                        if(!elSel.classList.contains('inactive')){
                            let elEls = el.querySelectorAll('.r-l-select-item');
                            let count = elEls.length;
                            elEls.forEach(function(option, index){
                                option.classList.remove('selected');
                                option.classList.remove('first-active');
                                option.classList.remove('last-active');
                                let id = option.getAttribute('data-id');
                                let value = option.getAttribute('data-value');
                                id = parseInt(id);

                                let additionalClass;
                                if(id === 1){
                                    additionalClass = 'first-active';
                                } else if(id === count){
                                    additionalClass = 'last-active';
                                }
                                if(regionMatching){
                                    if(value === langSlug){
                                        option.classList.add('selected');
                                        if(additionalClass){
                                            option.classList.add(additionalClass);
                                        }
                                        itemLanguage = option.getAttribute('data-value');
                                        itemName = option.getAttribute('data-name');
                                    }

                                } else {
                                    if(id === 1){
                                        option.classList.add('selected');
                                        option.classList.add('first-active');
                                        itemLanguage = option.getAttribute('data-value');
                                        itemName = option.getAttribute('data-name');
                                    }
                                }
                            });
                            elSel.setAttribute('data-value', itemLanguage);
                            if(itemName){
                                selectItemText.innerHTML = itemName;
                            }
                        }
                    });
                }
            }

            function getSelectedValues(){
                let regionSlug;
                let langSlug;
                if(regionEl){
                    regionSlug = regionEl.getAttribute('data-value');
                    let languageContActive = document.querySelector('.language.r-l-select-outer.active');
                    if(languageContActive){
                        let dataRegion = languageContActive.getAttribute('data-region');
                        if(dataRegion && dataRegion === regionSlug){
                            let languageSel = languageContActive.querySelector('.language-value');
                            if(languageSel){
                                langSlug = languageSel.getAttribute('data-value');
                            }
                        }
                    }
                }
                return {region: regionSlug, language: langSlug}
            }

            let confirm = switcherPopup.querySelector('.p-confirm');
            confirm.onclick = function(e) {
                let data = getSelectedValues();
                let chosenRegion = data.region;
                let chosenLanguage = data.language;

                if ((chosenLanguage && currentLanguage && chosenLanguage !== currentLanguage) || (chosenRegion && currentRegion && chosenRegion !== currentRegion)) {
                    spinner.classList.remove('hidden');
                    location.href = '/' + chosenRegion + '/' + chosenLanguage + '/';
                } else {
                    slowHide(switcherPopup);
                    setTimeout(function(){
                        setSwitcherValues(currentRegion, currentLanguage)
                    }, 300);
                }
            }

        }

    }
    /* end switch language */


    /* six els block */
    {
        if(document.querySelector('.cus-bb') != null){


            let imgWidth = document.querySelector('.bg-i-c').offsetWidth;
            document.querySelectorAll('.bg-i-c').forEach(function (item){
                item.style.height = Math.round(0.76*imgWidth) + 'px';
            });


            window.addEventListener('resize', function(){
                let imgWidth = document.querySelector('.bg-i-c').offsetWidth;
                document.querySelectorAll('.bg-i-c').forEach(function (item){
                    item.style.height = Math.round(0.76*imgWidth) + 'px';
                });
            });


            $('.slider-bwp').each(function () {
                $(this).slick({
                    infinite: false,
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    arrows: false,
                    dots: false,
                    fade: true,
                });
            });


            $('.icons-sl-l .sl-ic').click(function (){
                let slideno = $(this).data('slide');
                let slider = this.closest('.bwp-p-content-c').querySelector('.slider-bwp');
                $(slider).slick('slickGoTo', slideno - 1);
            });


            if(document.querySelector('.icons-sl-l .sl-ic') != null){
                document.querySelectorAll('.icons-sl-l .sl-ic').forEach(function (item){
                    item.onclick = function (){
                        let parent = this.closest('.icons-sl-l');
                        parent.querySelectorAll('.icons-sl-l .sl-ic').forEach(function (item){
                            item.classList.remove('current');
                        });
                        this.classList.add('current');
                    }
                });
            }


            $('.bwp-show_popup').click(function (e) {
                e.preventDefault();
                let id = this.getAttribute('data-id');
                let popup = document.querySelector('.popup-bwp[data-id="'+id+'"]');
                popup.classList.add('active');
                $('body').css('overflow', 'hidden');
            });
            $('.popup-bwp .close').click(function (e) {
                e.preventDefault();
                $('.popup-bwp').removeClass('active');
                $('body').css('overflow', 'auto')
            });


            $('.bl-c-item-img.bg').click(function (){
                let el = this.parentElement.parentElement.querySelector('.bl-c-item-text-cont a');
                el.click();
            });

        }


    }
    /* end six els block */


    /* image-info-half-to-half */
    {
        if(document.querySelector('.image-info-half-to-half') != null){
            function setValues() {
                let exampleContainer = document.querySelector('.example-container');
                let defaultOffset = exampleContainer.getBoundingClientRect().left;
                let containerPaddingLeft = window.getComputedStyle(exampleContainer).getPropertyValue('padding-left');
                let paddingNumber = parseInt(containerPaddingLeft.replace('px', ''));
                let productSelfContainers = document.querySelectorAll('.image-info-half-to-half');
                let selfOffset = productSelfContainers[0].getBoundingClientRect().left;
                let currentOffset = defaultOffset + paddingNumber - selfOffset;

                productSelfContainers.forEach(function (item) {

                    let prInfo = item.querySelector('.info');

                    if(window.innerWidth > 1440) {
                        prInfo.style.paddingRight = '0px';
                        prInfo.style.paddingLeft = '0px';
                    } else if(window.innerWidth <= 1440 && window.innerWidth > 900) {
                        prInfo.style.paddingRight = currentOffset + 'px';
                        prInfo.style.paddingLeft = currentOffset + 'px';
                    } else {
                        prInfo.style.paddingRight = 0 + 'px';
                        prInfo.style.paddingLeft = 0 + 'px';
                    }

                });
            }

            setValues();
            window.addEventListener('resize', setValues);
        }
    }
    /* end image-info-half-to-half */



    /* account fields */
    {
        if(document.querySelector('.account-grid-item') != null){

            function toggleFields(item, action = ''){

                if(action == 'fields_open' || action == 'fields_close'){
                    let parent = item.closest('.address-item');
                    let mainParent = item.closest('.account-grid-item');
                    let mainToggleButton = mainParent.querySelector('.toggle-edit');
                    let openClose = parent.querySelector('.close-on-open');
                    let fieldsCont = parent.querySelector('.edit-edited-fields');
                    if(action === 'fields_open'){
                        fieldsCont.classList.remove('hidden');
                        openClose.classList.add('hidden');
                        mainToggleButton.classList.add('active');
                    } else {
                        fieldsCont.classList.add('hidden');
                        openClose.classList.remove('hidden');
                        mainToggleButton.classList.remove('active');
                    }
                } else if(action == 'complex_open'){

                    let parent = item.closest('.account-grid-item');
                    let openClose = parent.querySelectorAll('.close-on-open');
                    let fieldsCont = parent.querySelectorAll('.edit-edited-fields');

                    item.classList.toggle('active');
                    if(item.classList.contains('active')){
                        openClose.forEach(function(it){
                            it.classList.add('hidden');
                        });
                        fieldsCont.forEach(function(it){
                            it.classList.remove('hidden');
                        });
                    } else {
                        openClose.forEach(function(it){
                            it.classList.remove('hidden');
                        });
                        fieldsCont.forEach(function(it){
                            it.classList.add('hidden');
                        });
                    }

                } else {
                    let parent = item.closest('.account-grid-item');
                    let openClose = parent.querySelector('.close-on-open');
                    let fieldsCont = parent.querySelector('.edit-edited-fields');
                    item.classList.toggle('active');
                    if(item.classList.contains('active')){
                        fieldsCont.classList.remove('hidden');
                        openClose.classList.add('hidden');
                    } else {
                        fieldsCont.classList.add('hidden');
                        openClose.classList.remove('hidden');
                    }
                }
            }

            document.addEventListener('click', function(e){
                if(e.target.closest('.toggle-edit')){
                    let item = e.target.closest('.toggle-edit');
                    let action = '';
                    if(item.classList.contains('complex_open')){
                        action = 'complex_open';
                    }
                    toggleFields(item, action);
                } else if(e.target.closest('.add-address')){
                    let item = e.target.closest('.add-address');
                    toggleFields(item, 'fields_open');
                } else if(e.target.closest('.close-account-customer-fields')){
                    let item = e.target.closest('.close-account-customer-fields');
                    toggleFields(item, 'fields_close');
                }
            });


        }

    }
    /* end account fields */


    /* characteristics-slider */
    {
        if(document.querySelector('.characteristics-slider') != null){
            function setValues() {

                let sliders = document.querySelectorAll('.characteristics-slider');
                sliders.forEach(function(item){
                    if(!item.classList.contains('slick-initialized')){
                        $(item).slick({
                            dots: true,
                            infinite: true,
                            speed: 300,
                            slidesToShow: 1,
                            arrows: false,
                            fade: true,
                        });

                        $(item).on('afterChange', function(event, slick, currentSlide, nextSlide){
                            let parent = item.closest('.characteristics-slider-wrapper');
                            if(window.innerWidth <= 1100){
                                let header = document.querySelector('#header');
                                let headerHeight = header.offsetHeight;
                                const topPos = parent.offsetTop;
                                console.log(topPos);
                                $('html, body').animate({
                                    scrollTop: (topPos - headerHeight)
                                }, 600);
                            }
                        });
                    }
                });

            }

            setValues();
            window.addEventListener('resize', setValues);
        }
    }
    /* end characteristics-slider */


    /* image-video-slider right-video-slider wide-container */
    {
        if(document.querySelector('.image-video-slider') != null){
            function setValues() {

                let exampleContainer = document.querySelector('.example-container');
                let defaultOffset = exampleContainer.getBoundingClientRect().left;
                let containerPaddingLeft = window.getComputedStyle(exampleContainer).getPropertyValue('padding-left');
                let paddingNumber = parseInt(containerPaddingLeft.replace('px', ''));
                let productSelfContainers = document.querySelectorAll('.image-video-slider');
                let selfOffset = productSelfContainers[0].getBoundingClientRect().left;
                let currentOffset = defaultOffset + paddingNumber - selfOffset;

                let imageSliders = document.querySelectorAll('.image-video-slider .pr-image-slider-container .image-slider');
                imageSliders.forEach(function(item){
                    if(!item.classList.contains('slick-initialized')){
                        $(item).slick({
                            dots: false,
                            infinite: true,
                            speed: 400,
                            slidesToShow: 1,
                            arrows: false,
                            fade: true,
                        });

                        let parent = item.closest('.pr-image-slider-container');

                        parent.querySelector('.fr-sl-prev').onclick = function (){
                            $(item).slick('slickPrev');
                        }
                        parent.querySelector('.fr-sl-next').onclick = function (){
                            $(item).slick('slickNext');
                        }
                    }
                });

                productSelfContainers.forEach(function (item) {
                    let prInfo = item.querySelector('.pr-info');

                    if(window.innerWidth > 1440) {
                        prInfo.style.paddingRight = '0px';
                        prInfo.style.paddingLeft = '0px';
                    } else if(window.innerWidth <= 1440 && window.innerWidth > 900) {
                        prInfo.style.paddingRight = currentOffset + 'px';
                        prInfo.style.paddingLeft = currentOffset + 'px';
                    } else {
                        prInfo.style.paddingRight = 0 + 'px';
                        prInfo.style.paddingLeft = 0 + 'px';
                    }
                });
            }

            setValues();
            window.addEventListener('resize', setValues);
        }
    }
    /* end image-video-slider right-video-slider wide-container */



    /* full width not transparent image product */
    (function(){

        if(!document.querySelector('.dropped-form-contains')){
            return;
        }

        function getFormData(form){

            const data = {
                action: 'avior_order_form',
                page: form.getAttribute('data-page-title') || 'Home',
                product: form.querySelector('.product-name').value,
                buyer: form.querySelector('input[name="buyer_radio"]:checked').value,
                message:
                    (window.innerWidth > 770)
                        ? form.querySelector('.field-message textarea').value
                        : form.querySelector('.mob-textarea textarea').value,
                mobile_phone: form.querySelector('[name="mobile_phone"]')?.value,
                tel: form.querySelector('[name="tel"]')?.value
            };

            let valid = true;
            let scrollToEl;

            let inputs = form.querySelectorAll('input');
            let scrollToIndex = 0;

            inputs.forEach(function(input, index){
                if(!input.classList.contains('product-name') && !input.classList.contains('additional_option') && !input.classList.contains('buyer_type')){
                    let parent = input.closest('.input-parent');
                    let name = input.getAttribute('name');
                    if(input.required && input.classList.contains('active')){
                        if(input.classList.contains('required-checkbox')){
                            if(!input.checked){
                                valid = false;
                                if(!scrollToIndex){
                                    scrollToIndex = index;
                                }
                            }
                        } else {
                            if(input.classList.contains('field-firm')){
                                if(input.classList.contains('active')){
                                    data[name] = input.value;
                                }
                            } else {
                                data[name] = input.value;
                                if(!input.value){
                                    valid = false;
                                    if(!scrollToIndex){
                                        scrollToIndex = index;
                                    }
                                }
                            }
                        }
                        parent.classList.add('empty');
                    }
                }
            });


            let additionOptions = form.querySelectorAll('.additional_option');
            additionOptions.forEach(function(option){
                let name = option.getAttribute('name');
                data[name] = option.checked ? 'Yes' : 'No';
            });

            if(scrollToIndex){
                let scrollToElInput = inputs[scrollToIndex];
                scrollToEl = scrollToElInput.closest('.input-parent');
            }

            return {data: data, valid: valid, scrollToIndex: scrollToIndex, scrollToEl: scrollToEl};
        }

        function scrollToElement(element){
            let currentScroll = document.documentElement.scrollTop;
            let headerHeight = document.querySelector('header').offsetHeight;
            let formOffsetTop = element.getBoundingClientRect().top;
            let position = currentScroll + formOffsetTop - headerHeight;
            $("html, body").animate({
                scrollTop: position - 8
            }, 350);
        }

        let droppedFormSections = document.querySelectorAll('.dropped-form-contains');

        droppedFormSections.forEach(function(item){

            let alwaysOpen = false;
            if(item.classList.contains('always-open')){
                alwaysOpen = true;
            }

            let parentShopIntro = item.closest('.shop-intro-els-outer');

            let innerPrContainer = item.querySelector('.dropped-form-neighbor');
            let popup = item.querySelector('.dropped-popup');

            let buttonDrop = item.querySelector('.drop-form p');
            let buttonsClose = item.querySelectorAll('.close-dropped');
            let formContainer = item.querySelector('.dropped-form-container');
            let form = formContainer.querySelector('form');
            form.onsubmit = function(e){
                e.preventDefault();
            }

            function setHeight(){

                let prContainerMarginBot = window.getComputedStyle(innerPrContainer).getPropertyValue('margin-bottom');
                prContainerMarginBot = parseInt(prContainerMarginBot.replace('px', ''));

                let parentHeight = item.offsetHeight;
                let height;
                let formHeight = formContainer.scrollHeight;
                if(formHeight <= parentHeight){
                    height = parentHeight;
                } else if (formHeight > parentHeight){
                    let delta = formHeight - parentHeight;
                    let newMargin = delta + prContainerMarginBot;
                    newMargin += 45;
                    item.style.marginBottom = newMargin + 'px';
                    height = formHeight;
                }
                formContainer.style.maxHeight = height + 'px';
                formContainer.style.height = height + 'px';

            }

            let firmField = formContainer.querySelector('.field-firm input');

            let typeRadio = form.querySelectorAll('[name="buyer_radio"]');
            for (let i = 0; i < typeRadio.length; i++) {
                typeRadio[i].addEventListener('change', function() {
                    if(this.value === 'firm'){
                        form.classList.add('firm-checked');
                        firmField.classList.add('active');
                    } else {
                        form.classList.remove('firm-checked');
                        firmField.classList.remove('active');
                    }
                    if(!alwaysOpen){
                        setTimeout(function(){
                            setHeight();
                        }, 0);
                    }
                });
            }

            let submitButton = form.querySelector('.submit-dropped-form');
            submitButton.onclick = function(e){
                e.preventDefault();

                let result = getFormData(form);
                let data = result.data;
                let valid = result.valid;
                if(valid){
                    $.ajax({
                        url: ajaxurl,
                        method: 'POST',
                        data: data,
                        success: function (response) {
                            if(response.hasOwnProperty('result')){
                                if(response.result === 'error'){
                                    console.log('error');
                                }
                            }
                        }
                    });

                    popup.style.display = 'flex';
                    formContainer.style.maxHeight = null;
                    formContainer.style.height = null;
                    item.style.marginBottom = null;
                    scrollToElement(popup);

                }

                let scrollToEl = result.scrollToEl;

            }

            if(buttonDrop){
                buttonDrop.onclick = function (e){
                    e.preventDefault();
                    setHeight();
                    scrollToElement(formContainer);
                    if(parentShopIntro){
                        let arrows = parentShopIntro.querySelectorAll('.slider-arrow');
                        arrows.forEach(function(itemArrow){
                            itemArrow.style.display = 'none';
                        });
                    }
                }
            }

            buttonsClose.forEach(function(buttonClose){
                buttonClose.onclick = function (){
                    if(parentShopIntro){
                        let arrows = parentShopIntro.querySelectorAll('.slider-arrow');
                        arrows.forEach(function(itemArrow){
                            itemArrow.style.display = 'flex';
                        });
                    }
                    formContainer.style.maxHeight = null;
                    formContainer.style.height = null;
                    item.style.marginBottom = null;
                    setTimeout(function(){
                        popup.style.display = 'none';
                    }, 10);
                }
            });

            let checksButtons = item.querySelectorAll('.checkboxes-item');
            checksButtons.forEach(function (checkItem){
                checkItem.onclick = function (e){
                    if(e.target.tagName !== 'A'){
                        if(this.classList.contains('active')){
                            this.classList.remove('active');
                        } else {
                            this.classList.add('active');
                        }
                    }
                }
            });

            let radioContainers = item.querySelectorAll('.radio-buttons');
            radioContainers.forEach(function (radioItem){
                let radioButtons = radioItem.querySelectorAll('.radio-button-el')
                radioButtons.forEach(function (radioButton){
                    radioButton.onclick = function (){
                        radioButtons.forEach(function (radioButtonItem){
                            radioButtonItem.classList.remove('active');
                        });
                        this.classList.add('active');
                    }
                });
            });

        });
    })();
    /* end full width not transparent image product */


    /* characteristics items */
    if(document.querySelector('.three-img-text-item-img') != null){
        function setValues() {

            let threeImageTextEls = document.querySelectorAll('.three-img-text-item-img');

            if(window.innerWidth > 480){
                let width = threeImageTextEls[0].offsetWidth;
                threeImageTextEls.forEach(function(item){
                    item.style.height = width + 'px';
                });
            } else {
                threeImageTextEls.forEach(function(item){
                    item.style.height = null;
                });
            }
        }

        setValues();
        window.addEventListener('resize', setValues);
    }
    /* end characteristics items */

    /* three square items */
    if(document.querySelector('.technical-characteristics-wrapper') != null){
        let characteristics = document.querySelectorAll('.technical-characteristics-wrapper');
        characteristics.forEach(function(item){
            let charEls = item.querySelectorAll('.technical-characteristics-element');
            let videos = item.querySelectorAll('video');
            charEls.forEach(function(innerItem){
                let currentID = innerItem.getAttribute('data-id');
                let clickablePoints = innerItem.querySelectorAll('.top-list-el');
                clickablePoints.forEach(function(point){
                    point.onclick = function(){
                        let id = this.getAttribute('data-id');
                        if(id && id !== currentID){
                            videos.forEach(function(video){
                                video.pause();
                            });
                            charEls.forEach(function(el){
                                let elID = el.getAttribute('data-id');
                                if(elID === id){
                                    el.classList.remove('hidden');
                                } else {
                                    el.classList.add('hidden');
                                }
                            });

                        }
                    }
                });
            });
        });
    }
    /* end three square items */



    /* full-width-left-video full-width-left-video-with-button */
    {
        /*if(document.querySelector('.full-width-left-video-self') != null){
            function setValues() {
                let exampleContainer = document.querySelector('.example-container');
                let defaultOffset = exampleContainer.getBoundingClientRect().left;
                let containerPaddingLeft = window.getComputedStyle(exampleContainer).getPropertyValue('padding-left');
                let paddingNumber = parseInt(containerPaddingLeft.replace('px', ''));
                let productSelfContainers = document.querySelectorAll('.full-width-left-video-self');
                let selfOffset = productSelfContainers[0].getBoundingClientRect().left;
                let currentOffset = defaultOffset + paddingNumber - selfOffset;

                productSelfContainers.forEach(function (item) {

                    if (window.innerWidth > 1440) {
                        item.style.paddingRight = currentOffset + 'px';
                        item.style.paddingLeft = currentOffset + 'px';
                    } else if(window.innerWidth <= 1440 && window.innerWidth > 900) {
                        item.style.paddingRight = currentOffset + 'px';
                        item.style.paddingLeft = '0px';
                    } else {
                        item.style.paddingRight = '0px';
                        item.style.paddingLeft = '0px';
                    }

                });
            }

            setValues();
            window.addEventListener('resize', setValues);
        }*/
    }
    /* end full-width-left-video full-width-left-video-with-button */



    /* small slider */
    if(document.querySelector('.small-products-slider-container .products-slider') != null){
        let slElements = document.querySelectorAll('.small-products-slider-container .products-slider');

        slElements.forEach(function (item){
            if(!item.classList.contains('slick-initialized')){
                $(item).slick({
                    centerMode: false,
                    slidesToShow: 1,
                    arrows: false,
                    draggable: false,
                    variableWidth: true,
                    dots: false,
                    slidesToScroll: 1,
                    infinite: true,
                });

                let arrowRight = item.closest('.small-products-slider-self').querySelector('.right-arr');
                arrowRight.onclick = function(){
                    $(item).slick('slickNext');
                }

                let mainParent = item.closest('.three-img-text');
                if(mainParent && mainParent.classList.contains('all-text-els')){
                    let infoPanel = item.closest('.parent-container').querySelector('.info-three-items-panel');
                    let infoItems = infoPanel.querySelectorAll('.info-three-items-panel-self p');

                    $(item).on('beforeChange', function(event, slick, currentSlide, nextSlide){
                        infoItems.forEach(it => {
                            if(parseInt(it.getAttribute('data-index')) === nextSlide){
                                it.classList.add('active');
                            } else {
                                it.classList.remove('active');
                            }
                        });
                    });
                }
            }
        });

    }
    /* end small slider */




    /* checkout process */
    {
        document.addEventListener('click', function(e){
            let target = e.target;
            if(target.closest('.checkout-submit-b-button')){
                let realButton = document.querySelector('#place_order');
                if(realButton){
                    realButton.click();
                }
            }
        });
    }
    /* end checkout process */


    /* checkout process */
    {
        document.addEventListener('click', function(e){
            let target = e.target;
            if(target.closest('.checkout-submit-b-button')){
                let realButton = document.querySelector('#place_order');
                if(realButton){
                    realButton.click();
                }
            }
        });
    }
    /* end checkout process */

    /* categories menu */
    {
        if(document.querySelector('.toggle-categories-menu') != null){

            function toggleMenuEl(el, container, mainContainer = null, headerMainContainer = null){
                let height = el.scrollHeight;
                el.classList.toggle('inactive');

                container.style.height = height + 'px';
                container.style.maxHeight = height + 'px';

                if(mainContainer){
                    let mainContHeight = mainContainer.scrollHeight;
                    mainContainer.style.height = mainContHeight + 'px';
                    mainContainer.style.maxHeight = mainContHeight + 'px';
                }

                setTimeout(function (){
                    if(el.classList.contains('inactive')){
                        container.style.height = '0';
                        container.style.maxHeight = '0';

                        if(mainContainer){
                            let mainContHeight = mainContainer.offsetHeight;
                            mainContainer.style.height = mainContHeight - height + 'px';
                            mainContainer.style.maxHeight = mainContHeight - height + 'px';
                        }
                        if(headerMainContainer && window.innerWidth <= 700){
                            let headerMainContainerHeight = headerMainContainer.offsetHeight;
                            headerMainContainer.style.height = headerMainContainerHeight - height + 'px';
                            headerMainContainer.style.maxHeight = headerMainContainerHeight - height + 'px';
                        }

                    } else {
                        container.style.height = '0';
                        container.style.maxHeight = '0';
                        container.style.height = height + 'px';
                        container.style.maxHeight = height + 'px';

                        if(mainContainer){
                            let mainContHeight = mainContainer.offsetHeight;
                            mainContainer.style.height = mainContHeight + height + 'px';
                            mainContainer.style.maxHeight = mainContHeight + height + 'px';
                        }
                        if(headerMainContainer && window.innerWidth <= 700){
                            let headerMainContainerHeight = headerMainContainer.offsetHeight;
                            headerMainContainer.style.height = headerMainContainerHeight + height + 'px';
                            headerMainContainer.style.maxHeight = headerMainContainerHeight + height + 'px';
                        }
                    }
                }, 0);
            }

            let menuItems = document.querySelectorAll('.menu-sub-item-head-toggle');
            menuItems.forEach(function(item){
                let parent = item.closest('.menu-sub-item');
                let mainContainer = parent.closest('.category-menu-body-container');
                let headerMainContainer = parent.closest('.menu-it-container');
                let subMenuContainer = parent.querySelector('.menu-sub-item-els-container');
                let subMenu = parent.querySelector('.menu-sub-item-els');
                item.onclick = function(e){
                    if(!e.target.closest('a') && subMenu != null){
                        e.preventDefault();
                        if(this.classList.contains('active')){
                            this.classList.remove('active');
                        } else {
                            this.classList.add('active');
                        }
                        toggleMenuEl(subMenu, subMenuContainer, mainContainer, headerMainContainer);
                    }
                }
            });
            let menuEls = document.querySelectorAll('.category-menu-title');
            menuEls.forEach(function(item){
                let parent = item.closest('.toggle-categories-menu-item');
                let subMenuContainer = parent.querySelector('.category-menu-body-container');
                let headerMainContainer = parent.closest('.menu-it-container');
                let subMenu = parent.querySelector('.category-menu-body');
                item.onclick = function(e){
                    if(!e.target.closest('a')){
                        if(this.classList.contains('active')){
                            this.classList.remove('active');
                        } else {
                            this.classList.add('active');
                        }
                        toggleMenuEl(subMenu, subMenuContainer, null, headerMainContainer);
                    }
                }
            });
        }
    }
    /* end categories menu */


    /* cookie agreement */
    {
        if(document.querySelector('.cookie-agreement') != null){
            let agreementTimer;
            let cookie_agreement = document.querySelector('.cookie-agreement');
            agreementTimer = setTimeout(function(){
                cookie_agreement.classList.add('active');
            }, 1500);

            let buttonsSetSettings = document.querySelectorAll('button.cookie-settings-button');
            let buttonShowInfo = document.querySelector('button.info');

            let infoTimer;
            let containerInfo = document.querySelector('.cookie-agreement-extended');
            let containerInfoContent = document.querySelector('.cookie-agreement-extended .inner-content');

            /*function setHeight(){
                let height;
                if(window.innerWidth <= 600 && window.innerWidth > 450){
                    height = window.innerHeight - 64 - 88;
                } else if(window.innerWidth <= 450) {
                    height = window.innerHeight - 64 - 104;
                } else {
                    height = window.innerHeight - 64 - 98;
                }
                containerInfoContent.style.maxHeight = height + 'px';
            }*/

            let containerInfoInner = document.querySelector('.cookie-agreement-extended .cookie-agreement-extended-inner');
            let closeInfo = document.querySelector('.cookie-agreement-extended .close');

            closeInfo.onclick = function(){
                document.querySelector('body').style.overflow = 'auto';
                clearTimeout(infoTimer);
                containerInfo.classList.remove('active');
                containerInfoInner.classList.remove('active');
                infoTimer = setTimeout(function(){
                    containerInfo.style.display = 'none';
                }, 600);
            }

            buttonShowInfo.onclick = function(){
                /*setHeight();*/
                document.querySelector('body').style.overflow = 'hidden';
                clearTimeout(infoTimer);
                containerInfo.style.display = 'block';
                infoTimer = setTimeout(function(){
                    containerInfo.classList.add('active');
                    containerInfoInner.classList.add('active');
                }, 100);
            }

            let data = {
                necessary_cookie: '1',
                customer_preferences_cookie: '1',
                targeting_cookie: '1'
            };

            function setUserCookie(data){
                data['action'] = 'set_customer_cookie';

                $.ajax({
                    url: ajaxurl,
                    method: 'POST',
                    data: data,
                    type: "POST",
                    complete: function (response) {
                        buttonsSetSettings.forEach(function(button){
                            let process = button.querySelector('.process-spinner');
                            if(process){
                                process.classList.add('hidden');
                            }
                        })
                        clearTimeout(agreementTimer);
                        cookie_agreement.classList.remove('active');
                        agreementTimer = setTimeout(function(){
                            cookie_agreement.style.display = 'none';
                        }, 600);
                        document.querySelector('body').style.overflow = 'auto';
                        clearTimeout(infoTimer);
                        containerInfo.classList.remove('active');
                        containerInfoInner.classList.remove('active');
                        infoTimer = setTimeout(function(){
                            containerInfo.style.display = 'none';
                        }, 600);
                    }

                });
            }

            buttonsSetSettings.forEach(function(button){
                button.onclick = function(){
                    let button = this;
                    let process = button.querySelector('.process-spinner');
                    process.classList.remove('hidden');
                    if(button.classList.contains('selected')){
                        let checkbox = document.querySelector('.targeting-cookie');
                        if(!checkbox.checked){
                            data['targeting_cookie'] = '0';
                        } else {
                            data['targeting_cookie'] = '1';
                        }
                    } else {
                        data = {
                            necessary_cookie: '1',
                            customer_preferences_cookie: '1',
                            targeting_cookie: '1'
                        };
                    }
                    setUserCookie(data);
                }
            })
        }
    }


    function queryPosts(filter = '', s = '', alternate = '', term_id = ''){
        let data = {
            action: 'avior_query_posts',
            filter: filter,
            s: s,
            alternate: alternate,
            term_id: term_id
        };

        let page = document.querySelector('#page');
        $(page).addClass('processing').block({
            message: null,
            overlayCSS: {
                background: '#fff',
                opacity: 0.6
            }
        });

        let container = document.querySelector('.results-container');

        $.ajax({
            url: ajaxurl,
            method: 'POST',
            data: data,
            type: "POST",
            success: function (response) {
                if(response.hasOwnProperty('html') && response.hasOwnProperty('orderby') && response.hasOwnProperty('order')){
                    let html = response.html;
                    let orderby = response.orderby;
                    let order = response.order;

                    let paramsArr = [];

                    if(response.hasOwnProperty('s') && response.s){
                        paramsArr.push('search='+response.s);
                    }
                    paramsArr.push('orderby='+orderby);
                    paramsArr.push('order='+order);
                    let newurl = window.location.protocol + "//" + window.location.host + window.location.pathname + '?' + paramsArr.join('&');
                    window.history.pushState({ path: newurl }, '', newurl);

                    $(container).empty();
                    $(container).append(html);

                    setCrop();

                    $(page).removeClass( 'processing' ).unblock();
                }

            },
        });

    }


    /* search page select sort */
    {
        if(document.querySelector('.js-select-sort')){
            const inputs = document.getElementsByClassName('js-fake-input-sort');
            const selects = document.getElementsByClassName('js-select-sort');

            for (let i = 0; i < inputs.length; i++) {
                getSelected(i);
                selects[i].addEventListener("change", function() {
                    getSelected(i);

                    let s = '';
                    let alternate = '';
                    let term_id = '';
                    let parent = selects[i].closest('.search-sort');
                    if(parent.classList.contains('search-page')){
                        s = selects[i].closest('.search-sort').getAttribute('data-s');
                        alternate = 'true';
                    } else {
                        term_id = selects[i].closest('.search-sort').getAttribute('data-category');
                    }
                    let filter = selects[i].value;

                    queryPosts(filter, s, alternate, term_id);

                });
            }
            function getSelected(i){
                inputs[i].value = selects[i].options[selects[i].selectedIndex].text;
            }
        }
    }
    /* end search page select sort */


    /* single page select variations */
    {
        if(document.querySelector('.pr-page-variation.js-select')){
            const inputs = document.getElementsByClassName('js-fake-input');
            const selects = document.getElementsByClassName('js-select');

            for (let i = 0; i < inputs.length; i++) {
                getSelected(i);
                selects[i].addEventListener("change", function() {
                    getSelected(i);
                });
            }
            function getSelected(i){
                inputs[i].value = selects[i].options[selects[i].selectedIndex].text;
            }
        }
    }
    /* end single page select variations */


    /* change variation function */
    function changeVariation(variationID){
        let productMainContainer = document.querySelector('.product-main');
        let variationGalleryContainer = document.querySelector('.pr-main-flex');
        let isVariationGallery = productMainContainer.getAttribute('data-is-variation-gallery');
        let variationEls = document.querySelectorAll('.pr-page-variations p, .product-variations-price .pr-page-price, .color-image-wrapper, .variation-label');
        let addToCartButton = document.querySelector('.pr-page-buttons-info .add-to-cart-button');

        let infoContainer = document.querySelector('.pr-delivery');
        if(infoContainer && infoContainer.classList.contains('out-of-stock-active')){
            let outOfStock = infoContainer.querySelector('.out-of-stock-info');
            if(outOfStock){
                infoContainer.classList.remove('out-of-stock-active');
                outOfStock.style.maxHeight = null;
            }
        }

        if(addToCartButton){
            addToCartButton.setAttribute('data-variation', variationID);
        }

        variationEls.forEach(function(item){
            let ID = item.getAttribute('data-variation');
            if(ID == variationID){
                item.classList.add('active');
            } else {
                item.classList.remove('active');
            }
        });

        if(isVariationGallery){

            $(variationGalleryContainer).addClass('processing').block({
                message: null,
                overlayCSS: {
                    background: '#fff',
                    opacity: 0.6
                }
            });

            let data = {};
            data['action'] = 'get_variation_gallery';
            data['variationID'] = variationID;

            $.ajax({
                url: ajaxurl,
                method: 'POST',
                data: data,
                type: "POST",
                beforeSend: function (response) {
                },
                success: function (response) {
                    if(response.hasOwnProperty('result')){

                        if (response.result === 'success') {
                            let html = response.html;
                            $(variationGalleryContainer).empty();
                            $(variationGalleryContainer).append(html);
                            setBigProductSlider();
                            setSinglePageSlider();
                            zoomSingleProductSlider();

                        } else {
                            console.log(response);
                        }

                    }
                }
            });
        }

    }
    /* end change variation function */


    /* single page variations */
    {
        let selectVariation = document.querySelector('.pr-variations-button-container select');
        let colorImages = document.querySelectorAll('.color-image-wrapper');

        if (selectVariation != null) {
            selectVariation.onchange = function () {
                let variationID = this.value;
                changeVariation(variationID);
            }
        }

        const input = document.querySelector('.js-fake-input');

        colorImages.forEach(function(item){
            item.onclick = function (){
                if(!this.classList.contains('active')){
                    let variationID = this.getAttribute('data-variation');
                    let options = selectVariation.options;
                    for (let i = 0; i < options.length; i++) {
                        let value = options[i].value;
                        if(value == variationID){
                            let text = options[i].text;
                            input.value = text;
                        }
                    }
                    selectVariation.value = variationID;
                    changeVariation(variationID);
                }
            }
        });
    }
    /* end single page variations */

    function setSinglePageSlider(){
        let miniSlider = document.querySelector('.pr-slider-mini');
        let nextButton = document.querySelector('.next-button');

        function getMiniButtonBound(button){
            if(button.classList.contains('visible')){
                return button.getBoundingClientRect();
            } else {
                return null;
            }
        }

        let x = null;
        let y = null;

        document.addEventListener('mousemove', onMouseUpdate, false);
        document.addEventListener('mouseenter', onMouseUpdate, false);

        function onMouseUpdate(e) {
            x = e.clientX;
            y = e.clientY;
        }
        function getMouseX() {
            return x;
        }
        function getMouseY() {
            return y;
        }

        let prevButtonBigSlider = document.querySelector('.pr-slider-big .big-slider-button.button-prev');
        let nextButtonBigSlider = document.querySelector('.pr-slider-big .big-slider-button.button-next');

        function setMiniActive(item){
            let slides = document.querySelectorAll('.slider-mini-item');
            slides.forEach(function(slItem){
                slItem.classList.remove('active');
            });

            item.classList.add('active');
            let index = item.getAttribute('data-slick-index');
            $(bigSlider).slick('slickGoTo', index);
        }

        miniSlider.onmousemove = function (e) {
            let target = e.target;
            let miniSlide = target.closest('.slider-mini-item');

            if (miniSlide) {
                setTimeout(function () {
                    let buttonBound = getMiniButtonBound(nextButton);

                    let left = miniSlide.getBoundingClientRect().left;
                    let right = miniSlide.getBoundingClientRect().right;
                    let top = miniSlide.getBoundingClientRect().top;
                    let bottom = miniSlide.getBoundingClientRect().bottom;

                    if (getMouseX() <= right && getMouseX() >= left && getMouseY() >= top && getMouseY() <= bottom) {
                        if (buttonBound == null) {
                            setMiniActive(miniSlide);
                        } else if (getMouseX() > buttonBound.right || getMouseX() < buttonBound.left || getMouseY() < buttonBound.top || getMouseY() > buttonBound.bottom) {
                            setMiniActive(miniSlide);
                        }
                    }
                }, 150);
            }
        }

        if(miniSlider != null){
            $(miniSlider).slick({
                dots: false,
                infinite: true,
                speed: 300,
                arrows: false,
                slidesToShow: 6,
                slidesToScroll: 1,
                variableHeight: true,
                vertical: true,
                verticalSwiping: false,
                draggable: false
            });

            $(miniSlider).on('beforeChange', function(event, slick, currentSlide, nextSlide){
                let activeEl = miniSlider.querySelector('.slider-mini-item.active');
                let activeElIndex = activeEl.getAttribute('data-slick-index');
                if(nextSlide > activeElIndex || nextSlide === 0){
                    let newActive = miniSlider.querySelector('[data-slick-index="'+nextSlide+'"]');
                    setMiniActive(newActive);
                    $(bigSlider).slick('slickGoTo', nextSlide);
                }
            });

            nextButton.onclick = function(){
                $(miniSlider).slick('slickNext');
            }
        }

        let bigSlider = document.querySelector('.pr-slider-big-self');

        if(bigSlider != null){
            $(bigSlider).slick({
                dots: false,
                infinite: true,
                speed: 300,
                slidesToShow: 1,
                arrows: false,
                fade: true,
            });

            if(prevButtonBigSlider != null){
                prevButtonBigSlider.onclick = function(){
                    $(bigSlider).slick('slickPrev');
                }
            }
            if(nextButtonBigSlider != null){
                nextButtonBigSlider.onclick = function(){
                    $(bigSlider).slick('slickNext');
                }
            }
        }

        let slickTrackHeight = 0;
        let slickTrack = miniSlider.querySelector('.slick-track');
        if(slickTrack != null){
            slickTrackHeight = slickTrack.offsetHeight;
        }
        if(bigSlider.offsetHeight <= slickTrackHeight){
            nextButton.classList.add('visible');
        } else {
            nextButton.classList.remove('visible');
        }
    }


    /* single page slider */
    {
        if(document.querySelector('.pr-slider-big') != null){
            setSinglePageSlider();
        }
    }
    /* end single page slider */


    /* single page resize */

    function setBigProductSlider(){
        if(document.querySelector('.pr-slider-big-self') != null){
            function setValues() {
                let bigSliderCont = document.querySelector('.pr-slider-big-self');
                let bigSliderItems = document.querySelectorAll('.slider-big-item');

                let sliderWidth = document.querySelector('#header').offsetWidth;
                let sliderHeight = sliderWidth*1.42;
                if(window.innerWidth <= 700){
                    bigSliderCont.style.width = sliderWidth + 'px';
                    bigSliderCont.style.maxWidth = sliderWidth + 'px';
                    bigSliderCont.style.maxHeight = sliderHeight + 'px';
                    bigSliderItems.forEach(function(item){
                        item.style.height = sliderHeight + 'px';
                    });
                } else {
                    bigSliderCont.style.width = null;
                    bigSliderCont.style.maxWidth = null;
                    bigSliderCont.style.maxHeight = null;
                    bigSliderItems.forEach(function(item){
                        item.style.height = null;
                    });
                }
                bigSliderCont.classList.add('visible');
            }
            setValues();
            window.addEventListener('resize', setValues);
        }
    }
    setBigProductSlider();
    /* end single page resize */


    function zoomSingleProductSlider(){
        function zoomImage(image, width, height, left, top, scale, clientX, clientY){
            if(window.innerWidth > 700){
                let translateX = (clientX - left)/scale;
                let translateY = (clientY - top)/scale;
                image.style.transform = 'scale('+ scale +') translate('+ (-translateX) +'px,'+ (-translateY) +'px)';
            }
        }

        function UnZoomImage(image){
            image.style.transform = 'scale(1) translate(0,0)';
        }

        function setProductSlider() {

            let images = document.querySelectorAll('.slider-big-item .big-item-img');

            let imageContainer = document.querySelector('.pr-slider-big-self');
            let width = imageContainer.offsetWidth;
            let height = imageContainer.offsetHeight;
            let left = imageContainer.getBoundingClientRect().left;
            let top = imageContainer.getBoundingClientRect().top;

            images.forEach(function(item){
                item.onmousemove = function(e){
                    zoomImage(this, width, height, left, top, 2, e.clientX, e.clientY);
                }
                item.onmouseleave = function(e){
                    UnZoomImage(this);
                }
            });
        }
        setProductSlider();
        window.addEventListener('resize', setProductSlider);
        window.addEventListener('scroll', setProductSlider);
    }


    /* zoom product page */
    {
        if(document.querySelector('.slider-big-item') != null){
            zoomSingleProductSlider();
        }
    }


    /* sticky product page */
    {
        if(document.querySelector('.pr-main-flex') != null){
            function setValues() {
                let headerHeight = document.querySelector('#header').offsetHeight;
                document.querySelector('.pr-main-flex').style.top = headerHeight + 10 + 'px';
            }
            setValues();
            window.addEventListener('resize', setValues);
        }
    }

    /* top page slider */
    {
        if(document.querySelector('.page-top-slider-s') != null){
            function setValues() {
                let exampleContainer = document.querySelector('.example-container');
                let defaultOffset = exampleContainer.getBoundingClientRect().left;
                let containerPaddingLeft = window.getComputedStyle(exampleContainer).getPropertyValue('padding-left');
                let paddingNumber = parseInt(containerPaddingLeft.replace('px', ''));
                let itemToSet = document.querySelectorAll('.page-top-slider');
                let currentOffset = defaultOffset + paddingNumber;

                itemToSet.forEach(function (item) {
                    let leftArr = item.querySelector('.slider-arrow-prev');
                    let rightArr = item.querySelector('.slider-arrow-next');
                    if(window.innerWidth <= 1440){
                        leftArr.style.left = currentOffset + 'px';
                        rightArr.style.right = currentOffset + 'px';
                    } else {
                        leftArr.style.left = null;
                        rightArr.style.right = null;
                    }
                });
            }
            setValues();
            window.addEventListener('resize', setValues);

            let topSliders = document.querySelectorAll('.page-top-slider-s');
            topSliders.forEach(function(item){
                if(!item.classList.contains('slick-initialized')){

                    let cycles = item.getAttribute('data-cycles');
                    cycles = parseInt(cycles);

                    let count = item.getAttribute('data-count');
                    count = parseInt(count);

                    let firstDuration = item.getAttribute('data-first-duration');
                    firstDuration = parseInt(firstDuration);
                    firstDuration *= 1000;

                    $(item).slick({
                        dots: false,
                        pauseOnHover: false,
                        draggable: false,
                        pauseOnFocus: false,
                        autoplay: true,
                        autoplaySpeed: firstDuration,
                        infinite: true,
                        fade: true,
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        touchThreshold: 1000,
                    });


                    let cycle = 0;

                    $(item).on('afterChange', function(event, slick, currentSlide, nextSlide){
                        if(cycle >= cycles){
                            $(item).slick('slickSetOption', 'autoplay', false);
                        }
                        if((count - 1) === currentSlide){
                            ++cycle;
                        }
                        let current = item.querySelector('[data-slick-index="'+ currentSlide +'"]');
                        if(current){
                            let newSpeed = current.getAttribute('data-duration');
                            newSpeed = parseInt(newSpeed);
                            newSpeed *= 1000;
                            $(item).slick('slickSetOption', 'autoplaySpeed', newSpeed);
                        }
                    });

                    $(item).on('beforeChange', function(event, slick, currentSlide, nextSlide){
                        let videos = item.querySelectorAll('video');
                        videos.forEach(video => {
                            video.pause();
                            video.currentTime = 0;
                        });
                        let current = item.querySelector('[data-slick-index="'+ nextSlide +'"]');
                        if(current){
                            let currentVideo;
                            if(window.innerWidth <= 500){
                                currentVideo = current.querySelector('.a-video-content-mobile video');
                            } else {
                                currentVideo = current.querySelector('.a-video-content-desktop video');
                            }
                            if(currentVideo && currentVideo?.src){
                                currentVideo.muted = true;
                                currentVideo.play().then((promise) => {});
                            }
                        }
                    });

                    let parent = item.closest('.page-top-slider');

                    parent.querySelector('.fr-sl-prev').onclick = function (){
                        $(item).slick('slickPrev');
                    }
                    parent.querySelector('.fr-sl-next').onclick = function (){
                        $(item).slick('slickNext');
                    }

                    let firstEl = item.querySelector('[data-slick-index="0"]');
                    if(firstEl){
                        let firstVideo;
                        if(window.innerWidth <= 500){
                            firstVideo = firstEl.querySelector('.a-video-content-mobile video');
                        } else {
                            firstVideo = firstEl.querySelector('.a-video-content-desktop video');
                        }
                        if(firstVideo && firstVideo?.src){
                            firstVideo.muted = true;
                            firstVideo.play().then((promise) => {});
                        }
                    }
                    function resize(){
                        let current = item.querySelector('.slick-current');
                        let currentVideo;
                        if(window.innerWidth <= 500){
                            currentVideo = current.querySelector('.a-video-content-mobile video');
                        } else {
                            currentVideo = current.querySelector('.a-video-content-desktop video');
                        }
                        if(currentVideo && currentVideo?.src){
                            currentVideo.muted = true;
                            currentVideo.play().then((promise) => {});
                        }
                    }
                    window.addEventListener('resize', resize);
                }

                function setSlidesHeight(){
                    let topSliderItems = item.querySelectorAll('.top-slider-item');
                    let headerHeight = document.querySelector('#header').offsetHeight;
                    let windowHeight = window.innerHeight;
                    let sliderHeight = windowHeight - headerHeight + 'px';
                    if(window.innerWidth <= 1200){
                        sliderHeight = null;
                    }
                    topSliderItems.forEach(function (slideItem){
                        slideItem.style.height = sliderHeight;
                        slideItem.style.setProperty('opacity', '1', 'important');
                    });
                }
                setSlidesHeight();
            });
        }

    }
    /* top page slider end */


    /* three items */
    {
        let threeItemsEl = document.querySelectorAll('.avior-flex-self-mob');
        threeItemsEl.forEach(function(item){

            if(!item.classList.contains('slick-initialized')){
                $(item).slick({
                    dots: true,
                    infinite: true,
                    speed: 400,
                    slidesToShow: 1,
                    arrows: false,
                    fade: true,
                });

            }

        });
    }
    /* three items end */



    /* three items */
    {
        let threeItemsEl = document.querySelectorAll('.avior-flex-self');
        threeItemsEl.forEach(function(item){
            if(!item.classList.contains('slick-initialized')){
                let slidesToShow = 3;
                let slickDots = true;
                let slidesToScroll = 1;
                let speed = 400;
                let autoPlay = false;
                if(item.classList.contains('logos')){
                    slidesToShow = 5;
                    slickDots = false;
                    autoPlay = true;
                }
                if(item.classList.contains('certificates')){
                    slidesToScroll = 5;
                    speed = 700;
                    autoPlay = false;
                }
                let slickData = {
                    dots: slickDots,
                    slidesToScroll: slidesToScroll,
                    horizontal: true,
                    infinite: true,
                    autoplay: autoPlay,
                    speed: speed,
                    slidesToShow: slidesToShow,
                    arrows: false,
                    pauseOnHover: false,
                    draggable: false,
                    pauseOnFocus: false
                }
                if(item.classList.contains('logos')){
                    slickData['responsive'] = [
                        {
                            breakpoint: 1300,
                            settings: {
                                slidesToShow: 4,
                            },
                        },
                        {
                            breakpoint: 950,
                            settings: {
                                slidesToShow: 3,
                            },
                        },
                        {
                            breakpoint: 700,
                            settings: {
                                slidesToShow: 2,
                            },
                        },
                        {
                            breakpoint: 550,
                            settings: {
                                slidesToShow: 1,
                            },
                        },
                    ];
                } else {
                    slickData['responsive'] = [
                        {
                            breakpoint: 1200,
                            settings: {
                                slidesToShow: 2,
                            },
                        },
                        {
                            breakpoint: 770,
                            settings: {
                                slidesToShow: 1,
                            },
                        },
                    ];
                }


                if(item.classList.contains('certificates')){
                    slickData['responsive'] = [
                        {
                            breakpoint: 1300,
                            settings: {
                                slidesToShow: 4,
                                slidesToScroll: 4
                            },
                        },
                        {
                            breakpoint: 950,
                            settings: {
                                slidesToShow: 3,
                                slidesToScroll: 3
                            },
                        },
                        {
                            breakpoint: 700,
                            settings: {
                                slidesToShow: 2,
                                slidesToScroll: 2
                            },
                        },
                        {
                            breakpoint: 550,
                            settings: {
                                slidesToShow: 1,
                                slidesToScroll: 1
                            },
                        },
                    ];
                }

                $(item).slick(slickData);

                let parent = item.closest('.avior-flex-cont');
                let leftArrow = parent.querySelector('.three-it-arrow-left');
                let rightArrow = parent.querySelector('.three-it-arrow-right');
                leftArrow.onclick = function(){
                    $(item).slick('slickPrev');
                }
                rightArrow.onclick = function(){
                    $(item).slick('slickNext');
                }
            }
        });
    }
    /* three items end */

    /* product-intro */
    {
        if(document.querySelector('.product-landing-intro-wrapper') != null){

        }
        let els = document.querySelectorAll('.product-landing-intro-wrapper');
        els.forEach(function(item){
            let currentVideo;
            if(window.innerWidth <= 500){
                currentVideo = item.querySelector('.a-video-content-mobile video');
            } else {
                currentVideo = item.querySelector('.a-video-content-desktop video');
            }
            if(currentVideo && currentVideo?.src){
                currentVideo.muted = true;
                currentVideo.play().then((promise) => {});
            }
            function resize(){
                let currentVideo;
                if(window.innerWidth <= 500){
                    currentVideo = item.querySelector('.a-video-content-mobile video');
                } else {
                    currentVideo = item.querySelector('.a-video-content-desktop video');
                }
                if(currentVideo && currentVideo?.src){
                    currentVideo.muted = true;
                    currentVideo.play().then((promise) => {});
                }
            }
            window.addEventListener('resize', resize);
        });
    }
    /* product-intro end */

    /* proven expert */
    {

        if(document.querySelector('.proven-reviews-grid') != null){

            function setItemsToShow(){
                let count;
                if(window.innerWidth < 800){
                    count = 2;
                } else {
                    count = 3;
                }
                return count;
            }

            let itemsToShow = setItemsToShow();
            let gridElement = document.querySelector('.proven-reviews-grid');
            let reviewsItems = gridElement.querySelectorAll('.proven-review-item');
            let reviewsCount = reviewsItems.length;

            let rightEdge = reviewsCount - itemsToShow;

            let points = document.querySelector('.pr-line .points');
            for(let i = 0; i <= rightEdge; i++){
                let point = document.createElement('span');
                point.setAttribute('data-item-number', i);
                points.append(point);
            }

            let pointsDots = document.querySelectorAll('.pr-line .points span');

            let gridParent = gridElement.parentElement;

            let track = document.querySelector('.pr-line');
            let thumb = document.querySelector('.pr-line-circle');

            function setValues(){

                let p = document.createElement('p');
                p.classList.add('proven-crop');
                document.querySelector('body').append(p);

                let textEls = gridElement.querySelectorAll('.proven-review-text p');

                if(window.innerWidth > 600){
                    gridElement.classList.remove('cropped');
                    textEls.forEach(function(el){
                        let width = el.offsetWidth;
                        cropContent(el, p, width, 75);
                    });
                } else {
                    if(!gridElement.classList.contains('cropped')){
                        textEls.forEach(function(el){
                            let text = el.getAttribute('data-description');
                            if(text){
                                el.innerHTML = text;
                            }
                        });
                        gridElement.classList.add('cropped');
                    }
                }

                p.remove();

                if(window.innerWidth > 600){
                    thumb.style.transition = 'none';
                    gridElement.style.transition = 'none';
                    thumb.style.transform = 'translateX(0)';
                    thumb.style.transform = 'translateY(0)';
                    gridElement.style.transform = 'translateX(0)';
                    gridElement.style.transform = 'translateY(0)';
                    thumb.style.transition = '0.15s ease-out';
                    gridElement.style.transition = '0.35s ease-out';
                }


                let itemsToShow = setItemsToShow();
                let visibleWidth = gridParent.offsetWidth;
                let gridColumnWidth;
                let currentNumber = 0;
                let gridContainer = document.querySelector('.proven-reviews-cont');

                document.querySelectorAll('.pr-arr').forEach(function (item){
                    item.onclick = function (){

                        let rightEdge = reviewsCount - itemsToShow;

                        if(this.classList.contains('pr-left-ar')){
                            if(currentNumber !== 0){
                                currentNumber--;
                            } else {
                                return;
                            }
                        } else {
                            if(currentNumber !== rightEdge){
                                currentNumber++;
                            } else {
                                return;
                            }
                        }

                        goToElement(currentNumber);
                    }
                });

                function moveContainer(clientX, clientY){

                    if(window.innerWidth <= 600){

                        let trackHeight = track.offsetHeight;
                        let clickTopOffset = clientY;
                        let elemTopOffset = track.getBoundingClientRect().top;

                        let topOffset = clickTopOffset - elemTopOffset;

                        let fullHeightGrid = gridElement.offsetHeight - gridContainer.offsetHeight;

                        let percentOffset = topOffset/trackHeight;

                        if((trackHeight - topOffset) <= thumb.offsetHeight){
                            topOffset = trackHeight - thumb.offsetHeight;
                            percentOffset = 1;
                        } else if(topOffset <= thumb.offsetHeight){
                            topOffset = 0;
                            percentOffset = 0;
                        } else {
                            topOffset = topOffset - thumb.offsetHeight/2;
                        }

                        let gridTranslateLength = percentOffset*fullHeightGrid;
                        gridElement.style.transform = 'translateY(-'+ gridTranslateLength + 'px)';
                        thumb.style.transform = 'translateY('+ topOffset + 'px)';


                    } else {
                        let rightEdge = reviewsCount - itemsToShow;
                        let elemLeftOffset = track.getBoundingClientRect().left;
                        let trackLength = track.offsetWidth;
                        let clickLeftOffset = clientX;
                        let leftOffset = clickLeftOffset - elemLeftOffset;

                        let percentOffset = leftOffset/trackLength;

                        if(leftOffset < 0 || leftOffset > trackLength){
                            return;
                        }

                        if((trackLength - leftOffset) <= thumb.offsetWidth){
                            leftOffset = trackLength - thumb.offsetWidth;
                            percentOffset = 1;
                        } else if(leftOffset <= thumb.offsetWidth){
                            leftOffset = 0;
                            percentOffset = 0;
                        } else {
                            leftOffset = leftOffset - thumb.offsetWidth/2;
                        }

                        let fullWidthGrid = gridColumnWidth*rightEdge + gridGap*rightEdge;
                        let gridTranslateLength = percentOffset*fullWidthGrid;

                        gridElement.style.transform = 'translateX(-'+ gridTranslateLength + 'px)';
                        thumb.style.transform = 'translateX('+ leftOffset + 'px)';

                        let nearestPointNumber = 0;
                        let delta = 10000;

                        pointsDots.forEach(function(item){
                            let dotLeftOffset = item.getBoundingClientRect().left;
                            let currentDelta = Math.abs(clickLeftOffset - dotLeftOffset);

                            if(currentDelta < delta){
                                delta = currentDelta;
                                nearestPointNumber = parseInt(item.getAttribute('data-item-number'));
                            }
                        });

                        currentNumber = nearestPointNumber;
                    }
                }

                function disableScroll() {
                    let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                    let scrollLeft = window.pageXOffset || document.documentElement.scrollLeft;
                    window.ontouchmove = function () {
                        window.scrollTo(scrollLeft, scrollTop);
                    };
                }
                function enableScroll() {
                    window.ontouchmove = function () {};
                }

                thumb.addEventListener('mousedown', function(e){
                    document.onmousemove = function(event){
                        thumb.style.transition = 'none';
                        gridElement.style.transition = 'none';
                        moveContainer(event.clientX, event.clientY);
                    };
                });
                document.addEventListener('mouseup', function(){
                    thumb.style.transition = '0.15s ease-out';
                    gridElement.style.transition = '0.35s ease-out';
                    document.onmousemove = null;
                });
                thumb.addEventListener('touchmove', function(e){
                    thumb.style.transition = 'none';
                    gridElement.style.transition = 'none';
                    moveContainer(e.touches[0].clientX, e.touches[0].clientY);
                });
                thumb.addEventListener('touchstart', function(e){
                    disableScroll();
                });
                thumb.addEventListener('touchend', function(e){
                    enableScroll();
                });

                track.addEventListener('click', function(e){
                    moveContainer(e.clientX, e.clientY);
                });

                function goToElement(number, delay = false){
                    let rightEdge = reviewsCount - itemsToShow;
                    let thumbWidth = thumb.offsetWidth;
                    let currentOffset = (gridColumnWidth + gridGap)*number;
                    gridElement.style.transform = 'translateX(-'+ currentOffset + 'px)';
                    let interval = 0;

                    if(delay){
                        interval = 300;
                    }
                    setTimeout(function(){
                        let leftThumbOffset = (track.offsetWidth - thumbWidth)/rightEdge*number;
                        thumb.style.transform = 'translateX('+ leftThumbOffset + 'px)';
                    }, interval);
                }

                let gridGap = window.getComputedStyle(gridElement).getPropertyValue('grid-gap');
                gridGap = parseInt(gridGap.replace('px', ''));

                gridColumnWidth = (visibleWidth - gridGap*(itemsToShow - 1))/itemsToShow;

                if(window.innerWidth > 600){
                    gridElement.style.gridTemplateColumns = 'repeat('+ reviewsCount +', '+ gridColumnWidth  + 'px' +')';
                } else {
                    gridElement.style.gridTemplateColumns = '1fr';
                    gridElement.style.gridTemplateRows = 'auto';
                }

            }

            setValues();
            window.addEventListener('resize', function(){
                setValues();
                setTimeout(setValues, 150);
            });
        }

    }
    /* proven expert end */


    /* full image products slider */
    {
        if(document.querySelector('.full-width-products-slider-container') != null){
            function setValues(){

                let slElements = document.querySelectorAll('.full-width-products-slider-self .products-slider');

                let exampleContainer = document.querySelector('.example-container');
                let defaultOffset = exampleContainer.getBoundingClientRect().left;
                let containerPaddingLeft = window.getComputedStyle(exampleContainer).getPropertyValue('padding-left');
                let paddingNumber = parseInt(containerPaddingLeft.replace('px', ''));
                let currentOffset = defaultOffset + paddingNumber;

                slElements.forEach(function (item){

                    let arrowRight = item.closest('.full-width-products-slider-self').querySelector('.right-arr.products-slider-arr');

                    let slidesToShow = 6;
                    let variableWidth = false;

                    let responsive = [
                        {
                            breakpoint: 1200,
                            settings: {
                                slidesToShow: 5,
                            },
                        },
                        {
                            breakpoint: 900,
                            settings: {
                                variableWidth: true,
                                draggable: false,
                            },
                        },
                    ];

                    if(item.classList.contains('products-slider-wide')){
                        variableWidth = true;
                    }

                    if(item.classList.contains('single-page-categories')){
                        variableWidth = false;
                        slidesToShow = 3;
                        responsive = [
                            {
                                breakpoint: 1000,
                                settings: {
                                    variableWidth: true,
                                },
                            },
                        ];
                    }

                    if(!item.classList.contains('slick-initialized')){
                        $(item).slick({
                            centerMode: false,
                            slidesToShow: slidesToShow,
                            arrows: false,
                            draggable: false,
                            variableWidth: variableWidth,
                            dots: false,
                            slidesToScroll: 1,
                            infinite: true,
                            responsive: responsive
                        });


                        arrowRight.onclick = function(){
                            $(item).slick('slickNext');
                        }

                        item.style.opacity = '1';
                    }


                });


                slElements.forEach(function (item){

                    let slidesImg = item.querySelectorAll('.products-slider-item .slider-item-img');
                    let slidesDescription = item.querySelectorAll('.products-slider-item .slider-item-description');

                    let parentCont = item.closest('.products-slider-container');

                    let coefficient = 0.62;

                    if(parentCont){
                        if(parentCont.classList.contains('big')){
                            coefficient = 0.655;
                        }
                        if(parentCont.classList.contains('horizontal')){
                            coefficient = 1.8;
                        }
                        if(parentCont.classList.contains('single-page-categories')){
                            if(window.innerWidth > 1000){
                                coefficient = 1;
                            }
                        }
                    }

                    if(slidesImg.length){
                        let width = slidesImg[0].offsetWidth;

                        if(window.innerWidth > 900){
                            let height = Math.round(width/coefficient);
                            slidesImg.forEach(item => {item.style.height = height + 'px';});
                        } else {
                            slidesImg.forEach(item => {item.style.height = null;});
                        }

                        let arrowRight = item.closest('.full-width-products-slider-self').querySelector('.right-arr.products-slider-arr');
                        let imagesHeight = item.querySelector('.slider-item-img').offsetHeight;
                        let arrowHeight = arrowRight.offsetHeight;

                        if(item.classList.contains('products-slider-wide')){
                            let sliderItem = item.querySelector('.products-slider-item');
                            let sliderItemWidth = sliderItem.offsetWidth;
                            let container = item.closest('.sl-container');
                            let containerWidth = container.offsetWidth;
                            let containerPaddingLeft = window.getComputedStyle(container).getPropertyValue('padding-left');
                            let paddingNumber = parseInt(containerPaddingLeft.replace('px', ''));
                            let viewWidth = containerWidth - paddingNumber;

                            let offsetNumber;

                            if(parentCont){
                                if(parentCont.classList.contains('big')){
                                    if(window.innerWidth > 1600){
                                        offsetNumber = 4;
                                        let arrowRightOffset = offsetNumber*sliderItemWidth;
                                        arrowRight.style.right = viewWidth - arrowRightOffset - 15*offsetNumber + 7 + 'px';
                                        arrowRight.style.transform = 'translateX(50%)';
                                    } else {
                                        arrowRight.style.right = null;
                                        arrowRight.style.transform = null;
                                    }
                                } else {

                                    if(window.innerWidth > 1400){
                                        if(window.innerWidth > 1700){
                                            offsetNumber = 7;
                                        } else {
                                            offsetNumber = 6;
                                        }
                                        let arrowRightOffset = offsetNumber*sliderItemWidth;
                                        arrowRight.style.right = viewWidth - arrowRightOffset - 10*offsetNumber + 7 + 'px';
                                        arrowRight.style.transform = 'translateX(50%)';

                                    } else {
                                        arrowRight.style.right = null;
                                        arrowRight.style.transform = null;
                                    }

                                    if(parentCont.classList.contains('single-page-categories')){
                                        if(window.innerWidth > 1000){
                                            arrowRight.style.transform = 'translateX(50%)';
                                        }
                                    }
                                }
                            }


                        }

                        let topOffset = (imagesHeight - arrowHeight)/2;
                        arrowRight.style.top = topOffset + 'px';
                    }

                });

            }
            setValues();
            window.addEventListener('resize', setValues);
        }
    }
    /* end full image products slider */


    /* autoplay video */
    {

        function getPlayedVideos(){
            let videosPlayed = getCookie('videosPlayed');
            if(!videosPlayed){
                videosPlayed = {};
            } else {
                videosPlayed = JSON.parse(videosPlayed);
            }
            return videosPlayed;
        }

        function setPlayedVideos(pageUrl,source){
            let videosPlayed = getPlayedVideos();
            let pageVideos = [];
            if(videosPlayed.hasOwnProperty(pageUrl)){
                pageVideos = videosPlayed[pageUrl];
            }
            if(!pageVideos.includes(source)){
                pageVideos.push(source);
            }
            videosPlayed[pageUrl] = pageVideos;
            videosPlayed = JSON.stringify(videosPlayed);
            setCookie('videosPlayed', videosPlayed, 60*48);
            return videosPlayed;
        }


        function aviorSetTimeout(pageUrl, source){
            let t = setTimeout(function(){
                setPlayedVideos(pageUrl,source);
            }, 500);
            return t;
        }

        let timerVideo;

        const observer = new IntersectionObserver((entries, observer) => {

            entries.forEach(entry => {

                let video = entry.target;
                let pageUrl = video.getAttribute('data-page-url');
                let source = video.querySelector('source');
                if(source){
                    source = source.src;
                }

                if(entry.isIntersecting && video.paused && !video.classList.contains('used')){

                    timerVideo = aviorSetTimeout(pageUrl, source);
                    video.muted = true;
                    video.play().then((promise) => {});

                } else {
                    if(video.played){
                        clearTimeout(timerVideo);
                        video.pause();
                    }
                }

            });
        }, { threshold: 0.5 })

        let videos = document.querySelectorAll('video.autoplay');
        videos.forEach(video => observer.observe(video));
        videos.forEach(function(item){
            item.onclick = function(){
                item.classList.add('used');
            }
        });

    }
    /* end not slider video */


    /* google reviews */
    {
        function getLoadMoreAmount(){
            let loadMoreAmount = 6;
            return loadMoreAmount;
        }

        function getGlobalCount(el){
            let currentCount = 0;
            let globalCount = el.getAttribute('data-count');
            if(globalCount){
                globalCount = parseInt(globalCount);
                currentCount = globalCount;
            }
            return currentCount;
        }

        let googleReviews = document.querySelectorAll('.google-reviews');
        googleReviews.forEach(function(item){
            let loadMore = item.querySelector('.google-reviews-load-more');
            let loadMoreButton = loadMore.querySelector('.g-load-more');
            let reviewsBody = item.querySelector('.google-reviews-body');
            let reviews = item.querySelectorAll('.g-review');
            let amount = reviewsBody.getAttribute('data-amount');
            let globalCount = reviewsBody.getAttribute('data-count');
            if(amount){
                amount = parseInt(amount);
            }
            if(loadMore.classList.contains('active')){
                loadMoreButton.onclick = function(){
                    if(amount && globalCount){
                        let toCount = getGlobalCount(reviewsBody) + getLoadMoreAmount();
                        if(toCount >= amount){
                            loadMore.classList.remove('active');
                        }
                        reviews.forEach(function(review, index){
                            let count = review.getAttribute('data-count');
                            if(count){
                                count = parseInt(count);
                                if(count <= toCount){
                                    review.classList.add('active');
                                }
                            }
                        });
                        reviewsBody.setAttribute('data-count', toCount);
                    }
                }
            }
        });
    }
    /* end google reviews */

    /* not slider video */
    {
        let videos = document.querySelectorAll('.video-container video');

        videos.forEach(function (item){
            let parent = item.closest('.video-cont');
            let button = parent.querySelector('.button-video');
            item.onplay = function(){
                button.classList.add('active');
                button.classList.add('played');
                button.querySelector('img.pause-video').style.display = 'inline';
                button.querySelector('img.play-video').style.display = 'none';
            }
            item.onpause = function(){
                button.classList.remove('active');
                button.classList.remove('played');
                button.querySelector('img.play-video').style.display = 'inline';
                button.querySelector('img.pause-video').style.display = 'none';
            }
        });

        document.querySelectorAll('.not-slider .button-video').forEach(function (item){
            item.onclick = function (){
                let videoCont = this.parentElement;
                let video =  videoCont.querySelector('video');
                video.classList.add('used');
                if (this.classList.contains('active')) {
                    video.pause();
                } else {
                    video.play();
                }
            }
        });
    }
    /* end not slider video */


    /* other not slider video */
    {
        let videos = document.querySelectorAll('.full-container-video video');

        videos.forEach(function (item){

            item.controlsList = "noplaybackrate";

            let parent = item.closest('.video-cont');
            let button = parent.querySelector('.button-video');
            item.onplay = function(){
                button.classList.add('active');
                button.classList.add('played');
                button.querySelector('img.pause-video').style.display = 'inline';
                button.querySelector('img.play-video').style.display = 'none';
                /*this.setAttribute('controls', true);*/
            }
            item.onpause = function(){
                button.classList.remove('active');
                button.classList.remove('played');
                button.querySelector('img.play-video').style.display = 'inline';
                button.querySelector('img.pause-video').style.display = 'none';
                /*this.removeAttribute('controls');*/
            }
        });
    }
    /* end other not slider video */


    /* video sliders */
    {
        let videoSliders = document.querySelectorAll('.video-slider');
        videoSliders.forEach(function (item){


            let innerEls = item.querySelectorAll('.video-slider-el');
            let innerCount = 0;
            if(innerEls){
                innerCount = innerEls.length;
            }

            if(!item.classList.contains('slick-initialized') && innerCount > 1){

                $(item).slick({
                    dots: false,
                    infinite: true,
                    speed: 400,
                    slidesToShow: 1,
                    arrows: false,
                    fade: true,
                });

                $(item).on('afterChange', function(event, slick, currentSlide, nextSlide){
                    item.querySelectorAll('.slick-slide video').forEach(function (videoItem){
                        videoItem.pause();
                    });
                    item.querySelectorAll('iframe').forEach(function (videoItem){
                        videoItem.contentWindow.postMessage('{"event":"command","func":"pauseVideo","args":""}', '*');
                    });
                    let activeEl = item.querySelector('.slick-current.slick-active');
                    let activeFrame = activeEl.querySelector('iframe');
                    if(!activeFrame){
                        button.classList.remove('hidden');
                    } else {
                        button.classList.add('hidden');
                    }

                });

                let parent = item.closest('.video-slider-container');

                let prevButton = parent.querySelector('.prev-button');
                prevButton.onclick = function(){
                    $(item).slick('slickPrev');
                }

                let nextButton = parent.querySelector('.next-button');
                nextButton.onclick = function(){
                    $(item).slick('slickNext');
                }

                let button = parent.querySelector('.button-video');
                button.onclick = function () {
                    let activeVideo = item.querySelector('.slick-current.slick-active video');
                    if (this.classList.contains('active')) {
                        activeVideo.pause();
                    } else {
                        activeVideo.play();
                    }
                }

                let activeEl = item.querySelector('.slick-current.slick-active');
                let activeFrame = activeEl.querySelector('iframe');
                if(!activeFrame){
                    button.classList.remove('hidden');
                } else {
                    button.classList.add('hidden');
                }


                let videos = item.querySelectorAll('video');
                videos.forEach(function (videoItem){
                    videoItem.onplay = function(){
                        button.classList.add('active');
                        button.classList.add('played');
                        button.querySelector('img.pause-video').style.display = 'inline';
                        button.querySelector('img.play-video').style.display = 'none';
                    }
                    videoItem.onpause = function(){
                        button.classList.remove('active');
                        button.classList.remove('played');
                        button.querySelector('img.play-video').style.display = 'inline';
                        button.querySelector('img.pause-video').style.display = 'none';
                    }
                });

            } else if(innerCount === 1 && item.querySelector('video')){
                let video = item.querySelector('video');
                let parent = item.closest('.video-slider-container');
                let button = parent.querySelector('.button-video');

                let activeElFrame = item.querySelector('iframe');
                if(!activeElFrame){
                    button.classList.remove('hidden');
                } else {
                    button.classList.add('hidden');
                }

                button.onclick = function () {
                    if (this.classList.contains('active')) {
                        video.pause();
                    } else {
                        video.play();
                    }
                }
                video.onplay = function(){
                    button.classList.add('active');
                    button.classList.add('played');
                    button.querySelector('img.pause-video').style.display = 'inline';
                    button.querySelector('img.play-video').style.display = 'none';
                }
                video.onpause = function(){
                    button.classList.remove('active');
                    button.classList.remove('played');
                    button.querySelector('img.play-video').style.display = 'inline';
                    button.querySelector('img.pause-video').style.display = 'none';
                }
            }

        });
    }
    /* end video sliders */


    /* custom grid variations */
    {
        if(document.querySelector('.appearance-custom-colors .item-color') != null){
            let colors = document.querySelectorAll('.appearance-custom-colors .item-color');
            colors.forEach(function(item){
                item.onclick = function(){

                    let variationID = this.getAttribute('data-variation');
                    let parent = this.closest('.appearance-custom-item');

                    if(variationID && parent){

                        let buyButton = parent.querySelector('.add-to-cart-button');
                        let prices = parent.querySelectorAll('.item-price');
                        let imagesSlider = parent.querySelector('.item-images-slider');
                        let colorButtons = parent.querySelectorAll('.item-color');
                        let labels = parent.querySelectorAll('.variation-label');

                        if(colorButtons){
                            colorButtons.forEach(function(button){
                                if(button.getAttribute('data-variation') === variationID){
                                    button.classList.add('active');
                                } else {
                                    button.classList.remove('active');
                                }
                            });
                            prices.forEach(function(price){
                                if(price.getAttribute('data-variation') === variationID){
                                    price.classList.add('active');
                                } else {
                                    price.classList.remove('active');
                                }
                            });
                            if(buyButton){
                                buyButton.setAttribute('data-variation', variationID);
                            }
                        }

                        if(colorButtons && imagesSlider){
                            let images = imagesSlider.querySelectorAll('.slider-item-img');
                            images.forEach(function(image){
                                if(image.getAttribute('data-variation') === variationID){
                                    image.style.zIndex = '3';
                                } else {
                                    image.style.zIndex = '2';
                                }
                            });
                        }

                        if(labels){
                            labels.forEach(function(label){
                                if(label.getAttribute('data-variation') === variationID){
                                    label.classList.add('active');
                                } else {
                                    label.classList.remove('active');
                                }
                            });
                        }
                    }
                }
            });
        }
    }
    /* end custom grid variations */

    /* youtube popup */
    {
        if(document.querySelector('.pr-yt-link-cont a') != null){
            let youtubeAnchors = document.querySelectorAll('.pr-yt-link-cont a');
            let youtubePopup = document.querySelector('.popup-container-youtube');
            let youtubeFrame = document.querySelector('.popup-container-youtube iframe');
            let body = document.querySelector('body');
            youtubeAnchors.forEach(function(item){
                item.onclick = function(e){
                    e.preventDefault();
                    let src = this.getAttribute('data-youtube-link');
                    if(src && youtubePopup){
                        youtubeFrame.src = src;
                        youtubePopup.style.display = 'flex';
                        body.style.overflow = 'hidden';
                    }
                }
            });

            let youtubePopupCloseButtons = document.querySelectorAll('.popup-container-youtube .close-youtube-popup, .popup-container-youtube .popup-overlay');
            youtubePopupCloseButtons.forEach(function(item){
                item.onclick = function(){
                    youtubeFrame.contentWindow.postMessage('{"event":"command","func":"pauseVideo","args":""}', '*');
                    youtubeFrame.setAttribute('src', '');
                    youtubePopup.style.display = 'none';
                    body.style.overflow = 'auto';
                }
            });
        }
    }
    /* end youtube popup */


    /* full-width-products-slider-container-big-img */
    {
        if(document.querySelector('.full-width-big-img') != null){

            function setValues() {

                let exampleContainer = document.querySelector('.example-container');
                let defaultOffset = exampleContainer.getBoundingClientRect().left;
                let containerPaddingLeft = window.getComputedStyle(exampleContainer).getPropertyValue('padding-left');
                let paddingNumber = parseInt(containerPaddingLeft.replace('px', ''));

                let items = document.querySelectorAll('.full-width-big-img');
                let selfOffset = items[0].getBoundingClientRect().left;
                let currentOffset = defaultOffset + paddingNumber - selfOffset;


                items.forEach(function (item) {

                    let textEl = item.querySelector('.img-text-cont');

                    if(textEl != null){

                        /* if(window.innerWidth > 1440) {

                             if(window.innerWidth > 2000){
                                 textEl.style.paddingRight = currentOffset + 'px';
                                 textEl.style.paddingLeft = currentOffset + 'px';
                             } else {
                                 if(item.classList.contains('no-padding')){
                                     if(item.classList.contains('left')){
                                         textEl.style.paddingRight = currentOffset + 'px';
                                         textEl.style.paddingLeft = '0px';
                                     } else {
                                         textEl.style.paddingRight = '0px';
                                         textEl.style.paddingLeft = currentOffset + 'px';
                                     }
                                 } else {
                                     textEl.style.paddingRight = currentOffset + 'px';
                                     textEl.style.paddingLeft = currentOffset + 'px';
                                 }
                             }



                         } else if(window.innerWidth <= 1440 && window.innerWidth > 900) {
                             if(item.classList.contains('left')){
                                 textEl.style.paddingRight = currentOffset + 'px';
                                 textEl.style.paddingLeft = '0px';
                             } else {
                                 textEl.style.paddingRight = '0px';
                                 textEl.style.paddingLeft = currentOffset + 'px';
                             }
                         } else {
                             textEl.style.paddingRight = null;
                             textEl.style.paddingLeft = null;
                         }*/
                    }
                });
            }

            setValues();
            window.addEventListener('resize', setValues);
        }
    }
    /* end full-width-products-slider-container-big-img  */

    function fullWidthProductsGrid(){
        function setValues() {

            let p = document.createElement('p');
            p.classList.add('to-crop');
            document.querySelector('body').append(p);

            let slElements = document.querySelectorAll('.full-width-products-grid .products-grid');

            let textHeight;

            slElements.forEach(function (item){

                let slides = item.querySelectorAll('.products-slider-item');

                slides.forEach(slide => {

                    let slideImg = slide.querySelector('.slider-item-img');
                    let slidesDescription = slide.querySelector('.slider-item-description');

                    let width = slideImg.offsetWidth;

                    let height;
                    if(item.classList.contains('grid-3')){
                        height = width;
                    } else {
                        height = Math.round(width/0.65);
                    }
                    if(window.innerWidth <= 800){
                        height = Math.round(width/0.65);
                    }
                    if(window.innerWidth <= 500 && window.innerWidth > 400 && item.classList.contains('custom-products')){
                        height = width;
                    }
                    slideImg.style.height = height + 'px';


                    let imageTextCont = slide.querySelector('.custom-grid-image-text');
                    let imageText = slide.querySelector('.custom-grid-image-text-cont');

                    if(imageTextCont && imageText){

                        let height = imageText.offsetHeight;

                        if(imageTextCont.classList.contains('image') || imageTextCont.classList.contains('all')){
                            let image = imageText.querySelector('.image-s-c');
                            let imageHeight;
                            if(imageTextCont.classList.contains('all')){
                                imageHeight = height - imageText.querySelector('p').offsetHeight;
                            } else {
                                imageHeight = height;
                            }
                            image.style.width = imageHeight - 40 + 'px';
                            image.style.height = imageHeight - 40 + 'px';
                        }
                    }


                });

            });

            p.remove();
        }

        setValues();
        window.addEventListener('resize', setValues);
    }

    /* products grid */
    {
        if(document.querySelector('.full-width-products-grid .products-grid') != null){
            fullWidthProductsGrid();
        }
    }
    /* end products grid  */

    /* cart popup remove */
    {
        document.addEventListener('click', function(e){
            if(e.target.closest('.cart-popup-remove')){
                let target = e.target;
                let item = e.target.closest('.cart-popup-remove');
                let cart_shipping_value = document.querySelector('.cart-shipping-value');
                let cart_total_value = document.querySelector('.cart-total-value');
                let parent = target.closest('.cart-content-item');
                let spinner = parent.querySelector('.process-spinner');
                let actions = parent.querySelector('.popup-item-actions');
                if(actions){
                    actions.classList.remove('hidden');
                }
                let key = item.getAttribute('data-key');
                if(key){
                    let data = {
                        action: 'avior_remove_from_cart',
                        remove_item_key: key
                    };
                    $.ajax({
                        url: ajaxurl,
                        method: 'POST',
                        data: data,
                        success: function (response) {
                            if(response && response.hasOwnProperty('result')){
                                if(response.result == 'success'){
                                    let notice = response.message;
                                    let noticeCont = parent.querySelector('.popup-item-actions-notice');
                                    $(noticeCont).empty();
                                    $(noticeCont).append(notice);
                                    spinner.classList.add('hidden');
                                    if(response.hasOwnProperty('shipping') && response.hasOwnProperty('total') && cart_shipping_value && cart_total_value){
                                        $(cart_shipping_value).empty();
                                        $(cart_shipping_value).append(response.shipping);
                                        $(cart_total_value).empty();
                                        $(cart_total_value).append(response.total);
                                    }
                                } else {
                                    actions.classList.add('hidden');
                                }
                            }
                        }
                    });
                }

            }
        });
    }
    /* end cart popup remove */



    /* cart popup restore */
    {
        document.addEventListener('click', function(e){
            if(e.target.closest('.cart-popup-restore')){
                let target = e.target;
                let item = e.target.closest('.cart-popup-restore');
                let parent = target.closest('.cart-content-item');
                let cart_shipping_value = document.querySelector('.cart-shipping-value');
                let cart_total_value = document.querySelector('.cart-total-value');
                let spinner = parent.querySelector('.process-spinner');
                let actions = parent.querySelector('.popup-item-actions');
                spinner.classList.remove('hidden');

                let key = item.getAttribute('data-key');
                if(key){
                    let data = {
                        action: 'avior_restore_item',
                        restore_item_key: key
                    };
                    $.ajax({
                        url: ajaxurl,
                        method: 'POST',
                        data: data,
                        success: function (response) {
                            if(response && response.hasOwnProperty('result')){
                                if(response.result == 'success'){
                                    actions.classList.add('hidden');
                                    if(response.hasOwnProperty('shipping') && response.hasOwnProperty('total') && cart_shipping_value && cart_total_value){
                                        $(cart_shipping_value).empty();
                                        $(cart_shipping_value).append(response.shipping);
                                        $(cart_total_value).empty();
                                        $(cart_total_value).append(response.total);
                                    }
                                } else {
                                    location.reload();
                                }
                            }
                        }
                    });
                }

            }
        });
    }
    /* end cart popup restore */


    let closeMobileCartPopup;

    function prepareCartPopup(){
        let cartPopup = document.querySelector('.cart-popup');
        cartPopup.classList.add('opened');
        slowShow(cartPopup, 'flex', 0.25);
    }

    function toggleCartPopup(){
        let cartPopup = document.querySelector('.cart-popup');
        let cartPopupProcessing = cartPopup.querySelector('.process-spinner');
        let processingSpinner = cartPopupProcessing.querySelector('.spinner-icon');
        let popupBody = cartPopup.querySelector('.cart-content-body');
        let popupHeight = popupBody.scrollHeight;

        let p = document.createElement('p');
        p.classList.add('cart-content-title');
        document.querySelector('body').append(p);
        let titles = cartPopup.querySelectorAll('.cart-content-title');
        titles.forEach(function(item){
            let parent = item.closest('.cart-content-item-center');
            let width = item.offsetWidth;
            let parentWidth = parent.offsetWidth;
            parent.style.minWidth = parentWidth + 'px';
            let height = item.offsetHeight;
            cropContent(item, p, width, height, 3);
        });
        p.remove();

        popupBody.style.height = popupHeight + 'px';
        setTimeout(function(){
            processingSpinner.style.display = 'none';
            cartPopupProcessing.style.background = 'transparent';
            document.querySelector('.cart-link.header-info-link').classList.remove('reload');
            setTimeout(function(){
                processingSpinner.style.display = null;
                cartPopupProcessing.style.background = null;
                cartPopupProcessing.classList.add('hidden');
            }, 320);
        }, 340);
    }



    function showCartPopup(reload = false){

        if(window.innerWidth > 900){

            if(reload){
                prepareCartPopup();
                let data = {
                    action: 'avior_ajax_get_cart_content'
                };
                $.ajax({
                    url: ajaxurl,
                    method: 'POST',
                    data: data,
                    success: function (response) {
                        if(response){
                            let popupContent = document.querySelector('.cart-inner-content');
                            if(popupContent){
                                let html = response;
                                $(popupContent).empty();
                                $(popupContent).append(html);
                            }
                            toggleCartPopup();
                        }
                    }
                });
            } else {
                prepareCartPopup();
                toggleCartPopup();
            }

        } else {
            let cartPopupMob = document.querySelector('.cart-popup-mob-container');
            cartPopupMob.classList.remove('closed');
            cartPopupMob.classList.add('opened');
            clearTimeout(closeMobileCartPopup);
            closeMobileCartPopup = setTimeout(function (){
                cartPopupMob.classList.remove('opened');
                cartPopupMob.classList.add('closed');
            }, 4000);
        }
    }


    function hideCartPopup(){
        let cartPopup = document.querySelector('.cart-popup');
        if(cartPopup){
            let popupBody = cartPopup.querySelector('.cart-content-body');
            let cartPopupProcessing = cartPopup.querySelector('.process-spinner');
            if(popupBody && cartPopupProcessing){
                cartPopup.style.display = 'none';
                popupBody.style.height = null;
                cartPopupProcessing.classList.remove('hidden');
            }
        }
        let cartPopupMob = document.querySelector('.cart-popup-mob-container');
        cartPopupMob.classList.remove('opened');
        cartPopupMob.classList.add('closed');
        cartPopup.classList.remove('opened');
    }



    /* show cart popup */
    {
        if (document.querySelector('.cart-link.header-info-link') != null) {

            document.querySelector('.cart-content-body').onmouseenter = function(){
                document.querySelector('.cart-popup').classList.add('fixed');
            };
            document.querySelector('.cart-content-body').onmouseleave = function(){
                document.querySelector('.cart-popup').classList.remove('fixed');
            };

            let timer;

            let cartIcon = document.querySelector('.cart-link.header-info-link');
            cartIcon.addEventListener('mouseenter', function () {
                if(this.classList.contains('active') && window.innerWidth > 900){
                    if(!document.querySelector('.cart-popup').classList.contains('opened')){
                        let reload = false;
                        if(this.classList.contains('reload')){
                            reload = true;
                        }
                        timer = setTimeout(function(){
                            showCartPopup(reload);
                        }, 100);
                    }
                }
            });

            cartIcon.addEventListener('mouseleave', function () {
                if(window.innerWidth > 900){
                    clearTimeout(timer);
                }
            });

            document.querySelector('.cart-popup-mob-container a').onclick = function(){
                clearTimeout(closeMobileCartPopup);
            }

            document.querySelector('body').addEventListener('click', function (e) {
                if (!e.target.closest('.cart-icon-h') && !e.target.closest('.cart-popup-mob-container') && !e.target.closest('.add-to-cart-button') && !window.innerWidth <= 900) {
                    let cartPopup = document.querySelector('.cart-popup');
                    if(cartPopup.classList.contains('opened')){
                        hideCartPopup();
                    }
                }
            });

            window.addEventListener('scroll', function (e) {
                let cartPopup = document.querySelector('.cart-popup');
                if(cartPopup.classList.contains('opened') && !cartPopup.classList.contains('fixed')){
                    hideCartPopup();
                }
            });
        }
    }
    /* end show cart popup */



    /* intro-shop */
    {
        if(document.querySelector('.shop-intro-container') != null){

            function setValues() {

                let exampleContainer = document.querySelector('.example-container');
                let defaultOffset = exampleContainer.getBoundingClientRect().left;
                let containerPaddingLeft = window.getComputedStyle(exampleContainer).getPropertyValue('padding-left');
                let paddingNumber = parseInt(containerPaddingLeft.replace('px', ''));

                let currentOffset = defaultOffset + paddingNumber;

                let shopIntroEls = document.querySelectorAll('.shop-intro-container');
                shopIntroEls.forEach(function(item){

                    let bigImage = item.querySelector('.shop-intro-container .in-s-el-img img');
                    let backgroundEl = item.querySelector('.shop-intro-container .el-it-center-back');

                    if(bigImage != null &&  backgroundEl != null){
                        let imageLeftOffset = bigImage.getBoundingClientRect().left;
                        let imageRightOffset = bigImage.getBoundingClientRect().right;
                        let width = imageLeftOffset + (imageRightOffset - imageLeftOffset)/2;

                        if(window.innerWidth > 900){
                            backgroundEl.style.left = '-' + currentOffset + 'px';
                            backgroundEl.style.width = width + 'px';
                        } else {
                            backgroundEl.style.width = null;
                            backgroundEl.style.left = null;
                        }
                    }

                });


                let shopSliders = document.querySelectorAll('.shop-intro-els.slider');
                shopSliders.forEach(function(item){
                    if(!item.classList.contains('slick-initialized')){

                        $(item).slick({
                            dots: false,
                            arrows: false,
                            pauseOnHover: false,
                            draggable: false,
                            pauseOnFocus: false,
                            autoplay: false,
                            autoplaySpeed: 5000,
                            infinite: true,
                            fade: true,
                            slidesToShow: 1,
                            slidesToScroll: 1,
                            /*touchThreshold: 1000,*/

                        });

                        let parent = item.closest('.shop-intro-els-outer');

                        parent.querySelector('.fr-sl-prev').onclick = function (){
                            $(item).slick('slickPrev');
                        }
                        parent.querySelector('.fr-sl-next').onclick = function (){
                            $(item).slick('slickNext');
                        }

                    }
                });

            }

            setValues();
            window.addEventListener('resize', setValues);
        }
    }
    /* end intro-shop  */

    /* add to favourite */
    {
        document.addEventListener('click', function(e){
            let target = e.target;

            let favoriteButton;

            if(target.closest('.add-favorite')){

                favoriteButton = target.closest('.add-favorite');

            } else if(target.closest('.it-info-favorite-s')){

                let parent = target.closest('.it-info-favorite-s');
                favoriteButton = parent.querySelector('.add-favorite');

            }

            if(favoriteButton){
                let productID = favoriteButton.getAttribute('data-id');
                let products = document.querySelectorAll('[data-id="'+ productID +'"]');

                let toDo = 'add';
                if(favoriteButton.classList.contains('active')){
                    toDo = 'remove';
                }

                products.forEach(function(item){
                    item.classList.toggle('active');
                });

                changeFavorites(productID, toDo);
            }
        });
    }
    /* end add to favourite */


    /* subcategories top menu */
    {
        if(document.querySelector('.subcategories-menu-cont') != null){

            let showAllButton = document.querySelector('.subcategories-menu-button');
            let itemsCont = document.querySelector('.subcategories-menu-flexible');
            let itemsSelfCont = document.querySelector('.subcategories-menu-cont');

            function showButton(height){
                if(itemsSelfCont.offsetHeight > height){
                    showAllButton.style.opacity = '1';
                    showAllButton.style.maxHeight = showAllButton.scrollHeight + "px";
                    itemsCont.style.marginBottom = null;
                } else {
                    showAllButton.style.opacity = '0';
                    showAllButton.style.maxHeight = '0';
                    itemsCont.style.marginBottom = '0';
                }
            }

            function setValues() {

                if(window.innerWidth <= 1200 && window.innerWidth > 800){
                    showButton(110);
                } else if(window.innerWidth <= 800){
                    showButton(1);
                } else {
                    showButton(55);
                }

                if(showAllButton != null){
                    showAllButton.onclick = function(e){
                        if(this.classList.contains('active')){
                            itemsCont.style.maxHeight = null;
                        } else {
                            itemsCont.style.maxHeight = itemsCont.scrollHeight + "px";
                        }
                        this.classList.toggle('active');
                    }
                }
            }

            setValues();
            window.addEventListener('resize', setValues);


        }
    }
    /* end subcategories top menu */

    /* close notice */
    {
        function closeNotice(parent, e){
            function hideNotice(){
                parent.style.maxHeight = '0';
                parent.style.marginBottom = '0';
                parent.style.paddingTop = '0';
                parent.style.paddingBottom = '0';
                parent.style.borderTop = 'none';
                parent.remove();
            }
            let y = e.clientY;
            let x = e.clientX;
            let parentRight = parent.getBoundingClientRect().right;
            let parentTop = parent.getBoundingClientRect().top;
            let parentBottom = parent.getBoundingClientRect().bottom;
            let height = parentBottom - parentTop;
            let rightOffset = parentRight - x;
            let topOffset = y - parentTop;

            if(rightOffset >= 0 && rightOffset <= 40 && topOffset >= 0 && topOffset <= height){
                let height = parent.offsetHeight;
                parent.style.height = height + 'px';
                parent.style.opacity = '0';
                setTimeout(hideNotice, 200);
            }
        }
        document.addEventListener('click', function(e){
            let target = e.target;
            if(target.closest('.woocommerce-error')){
                let parent = target.closest('.woocommerce-error');
                closeNotice(parent, e);

            } else if(target.closest('.woocommerce-info')){
                let parent = target.closest('.woocommerce-info');
                closeNotice(parent, e);

            } else if(target.closest('.woocommerce-message')){
                let parent = target.closest('.woocommerce-message');
                closeNotice(parent, e);
            }
        });
    }
    /* end close notice */

    function regShowNotice(response, type = 'success'){
        let page = document.querySelector('#page');
        let errorStr;
        if(response.hasOwnProperty('errors')){
            let errors = response.errors;
            let error = Object.values(errors)[0];
            if(Array.isArray(error)){
                errorStr = error[0];
            } else if(typeof error == 'string') {
                errorStr = error;
            }
        } else {
            errorStr = response['something_wrong'];
        }
        showNotice(errorStr, type);
        $(page).removeClass( 'processing' ).unblock();
    }


    /* account save data */
    {
        if(document.querySelector('.account-save-data') != null){
            let page = document.querySelector('#page');

            document.addEventListener('click', function(e){
                if(e.target.closest('.account-save-data')){

                    let item = e.target.closest('.account-save-data');

                    $(page).addClass('processing').block({
                        message: null,
                        overlayCSS: {
                            background: '#fff',
                            opacity: 0.6
                        }
                    });

                    let data = {
                        action: 'avior_account_save_data'
                    }

                    if(item.classList.contains('save-personal-data')){
                        data['type'] = 'personal';
                    }

                    let parent = item.closest('.customer-fields');
                    parent.querySelectorAll('input').forEach(function(input){
                        let value = input.value;
                        let name = input.getAttribute('name');
                        data[name] = value;
                    });

                    $.ajax({
                        url: ajaxurl,
                        method: 'POST',
                        data: data,
                        success: function (response) {
                            if(response.hasOwnProperty('result')){
                                if(response.result == 'success'){
                                    setAccountFieldsVisibility();
                                } else {
                                    $(page).removeClass( 'processing' ).unblock();
                                }
                                showNotice(response.message, response.result);
                            }
                        }
                    });

                }
            });



        }
    }
    /* end account save data */


    /* reset password */
    {
        if(document.querySelector('#reset-password-form') != null){
            let form = document.querySelector('#reset-password-form');
            let submitButton = form.querySelector('.submit-button');
            submitButton.onclick = function(){

                let page = document.querySelector('#page');
                $(page).addClass('processing').block({
                    message: null,
                    overlayCSS: {
                        background: '#fff',
                        opacity: 0.6
                    }
                });

                let new_pass = form.querySelector('[name="new_pass"]').value;
                let repeat_pass = form.querySelector('[name="repeat_pass"]').value;
                let reset_key = form.querySelector('[name="reset_key"]').value;
                let reset_login = form.querySelector('[name="reset_login"]').value;

                let data = {
                    'action': 'avior_reset_password',
                    new_pass: new_pass,
                    repeat_pass: repeat_pass,
                    reset_key: reset_key,
                    reset_login: reset_login
                };

                $.ajax({
                    url: ajaxurl,
                    method: 'POST',
                    data: data,
                    success: function (response) {
                        if(response.hasOwnProperty('result')){
                            if(response.result === 'failure'){
                                regShowNotice(response, 'error');
                            } else {
                                if(response.hasOwnProperty('message')){
                                    showNotice(response.message);
                                }
                                $(page).removeClass('processing').unblock();
                                if(response.hasOwnProperty('redirect')){
                                    setTimeout(function(){
                                        location.href = response.redirect;
                                    }, 3000);
                                }
                            }
                            console.log(response);
                        }
                    }
                });
            }
        }
    }
    /* end reset password */

    /* register */
    {
        if(document.querySelector('.change-input-type') != null){
            let changeButton = document.querySelector('.change-input-type');
            changeButton.onclick = function(){
                changeButton.classList.toggle('active');
                let container = this.closest('.r-field');
                let input = container.querySelector('input');
                let type = input.getAttribute('type');
                if(type === 'password'){
                    input.setAttribute('type', 'text');
                } else {
                    input.setAttribute('type', 'password');
                }
            }
        }
        if(document.querySelector('.login-register-container') != null){

            let loginButton = document.querySelector('.login-button');
            let restoreButton = document.querySelector('.restore-button');
            let registerButton = document.querySelector('.register-button');

            let data = {
                'action': 'register_actions'
            };

            let page = document.querySelector('#page');

            loginButton.onclick = function(){

                $(page).addClass('processing').block({
                    message: null,
                    overlayCSS: {
                        background: '#fff',
                        opacity: 0.6
                    }
                });

                let parent = this.closest('.login-register-el');

                let redirect = parent.querySelector('[name="redirect"]').value;

                let regAction = 'login';
                let email = parent.querySelector('[name="email"]').value;
                let password = parent.querySelector('[name="password"]').value;

                data['email'] = email;
                data['password'] = password;
                data['regAction'] = regAction;

                data['redirect'] = redirect;

                $.ajax({
                    url: ajaxurl,
                    method: 'POST',
                    data: data,
                    success: function (response) {
                        if(response.hasOwnProperty('result')){
                            if(response.result === 'failure'){
                                regShowNotice(response, 'error');
                            } else {
                                if(response.hasOwnProperty('redirect')){
                                    location.href = response.redirect;
                                } else {
                                    location.reload();
                                }
                            }
                        }
                    }
                });
            }


            registerButton.onclick = function(){

                $(page).addClass('processing').block({
                    message: null,
                    overlayCSS: {
                        background: '#fff',
                        opacity: 0.6
                    }
                });

                let parent = this.closest('.login-register-el');

                let redirect = parent.querySelector('[name="redirect"]').value;

                let regAction = 'register';
                let firstName = parent.querySelector('[name="name"]').value;
                let lastName = parent.querySelector('[name="last_name"]').value;
                let email = parent.querySelector('[name="email"]').value;
                let password = parent.querySelector('[name="password"]').value;

                console.log(firstName, lastName);

                let subscribe;

                if(parent.querySelector('[name="reg_agree"]').checked){
                    subscribe = '1';
                } else {
                    subscribe = '0';
                }

                data['firstName'] = firstName;
                data['lastName'] = lastName;
                data['email'] = email;
                data['password'] = password;
                data['subscribe'] = subscribe;
                data['regAction'] = regAction;
                data['redirect'] = redirect;


                $.ajax({
                    url: ajaxurl,
                    method: 'POST',
                    data: data,
                    success: function (response) {
                        if(response.hasOwnProperty('result')){
                            if(response.result === 'failure'){
                                regShowNotice(response, 'error');
                            } else {
                                if(response.hasOwnProperty('redirect')){
                                    location.href = response.redirect;
                                } else {
                                    location.reload();
                                }
                            }
                        }
                    }
                });
            }


            restoreButton.onclick = function(){

                $(page).addClass('processing').block({
                    message: null,
                    overlayCSS: {
                        background: '#fff',
                        opacity: 0.6
                    }
                });

                let parent = this.closest('.login-register-el');
                let regAction = 'restore';
                let email = parent.querySelector('[name="email"]').value;

                data['email'] = email;
                data['regAction'] = regAction;

                $.ajax({
                    url: ajaxurl,
                    method: 'POST',
                    data: data,
                    beforeSend: function (response) {
                    },
                    success: function (response) {
                        if(response.result === 'failure'){
                            regShowNotice(response, 'error');
                        } else {
                            if(response.hasOwnProperty('message')){
                                showNotice(response.message);
                            }
                        }
                        $(page).removeClass( 'processing' ).unblock();
                        console.log(response);
                    }
                });

            }


            let changeButtons = document.querySelectorAll('.change-reg-b');
            changeButtons.forEach(function(item){

                item.onclick = function(){

                    document.querySelectorAll('.toggled-register-el-top-inactive, .toggled-register-el-top-active').forEach(function(inner){
                        if(inner.classList.contains('toggled-register-el-top-inactive')){
                            inner.classList.add('hidden');
                        } else {
                            inner.classList.remove('hidden');
                        }
                    });

                    document.querySelectorAll('.change-reg-b, .register-inner').forEach(function(inner){
                        if(inner.classList.contains('active')){
                            let height = inner.offsetHeight;
                            inner.style.maxHeight = height + 'px';
                            inner.classList.add('opacity');
                            inner.style.maxHeight = 0;
                        } else {
                            inner.classList.add('opacity');
                            inner.style.maxHeight = inner.scrollHeight + 'px';
                            setTimeout(
                                function (){
                                    inner.classList.remove('opacity');
                                }, 120
                            );

                        }
                        inner.classList.toggle('active');
                    });
                }

            });

            document.querySelectorAll('.open-forgot, .close-forgot').forEach(function(item){
                item.onclick = function(){
                    document.querySelectorAll('.toggled-register-el').forEach(function(toggledItem){
                        toggledItem.classList.toggle('hidden');
                    });
                }
            });

        }
    }
    /* end register */

    /* cart */
    {
        document.addEventListener('click', function(e){
            let target = e.target;
            if(target.closest('.coupon-fields-toggled') && target.closest('.coupon-apply-title')){
                let couponContainer = document.querySelector('.coupon-fields-toggled');

                let toggleCouponFieldsButton = couponContainer.querySelector('.coupon-apply-title');
                let couponFields = couponContainer.querySelector('.coupon-apply-cont');

                toggleCouponFieldsButton.classList.toggle('active');
                if(toggleCouponFieldsButton.classList.contains('active')){
                    couponFields.style.maxHeight = couponFields.scrollHeight + 'px';
                } else {
                    couponFields.style.maxHeight = null;
                }
            }
        });
    }
    /* end cart */

    /* add to cart */
    {
        if(document.querySelector('.add-to-cart-button') != null){

            let addToCartButtons = document.querySelectorAll('.add-to-cart-button');
            let desktop = window.innerWidth > 900 ? 'yes' : 'no';

            let outOfStockPopupTimer;
            let outOfStockPopup = document.querySelector('.popup-container-out-of-stock');
            if(outOfStockPopup){
                let closeButtons = outOfStockPopup.querySelectorAll('.popup-close, .popup-overlay');
                closeButtons.forEach(function(button){
                    button.onclick = () => {
                        if(outOfStockPopupTimer){
                            clearTimeout(outOfStockPopupTimer);
                        }
                        slowHide(outOfStockPopup); 
                    }
                });
            }

            addToCartButtons.forEach(function(item){
                let favoritePage = item.classList.contains('fav-add-to-cart');
                let timer;
                item.onclick = function(e){
                    let button = this;

                    let productPage = false;
                    if(button.classList.contains('product-page-button')){
                        productPage = true;
                    }

                    let productID = button.getAttribute('data-product');
                    let variationID = button.getAttribute('data-variation');
                    if(!variationID){
                        variationID = 0;
                    }
                    if(productID){
                        let process = button.querySelector('.process-spinner');
                        process.classList.remove('hidden');
                        if(favoritePage){
                            process.classList.add('favorite');
                        }
                        button.classList.remove('active');
                        button.classList.remove('error');

                        let data = {
                            action: 'avior_ajax_add_to_cart',
                            productID: productID,
                            quantity: 1,
                            variationID: variationID,
                            desktop: desktop
                        };

                        $.ajax({
                            url: ajaxurl,
                            method: 'POST',
                            data: data,
                            beforeSend: function (response) {
                            },
                            success: function (response) {
                                if(response.hasOwnProperty('result')){
                                    if (response.result === 'success') {

                                        let quantity = response.quantity;
                                        quantity = parseInt(quantity);
                                        let quantityEls = document.querySelectorAll('.pr-qty');
                                        if(quantity > 0){
                                            quantityEls.forEach(function(item){
                                                item.innerHTML = quantity.toString();
                                                item.classList.remove('hidden');
                                            });
                                        }
                                        process.classList.add('hidden');
                                        button.classList.add('active');

                                        let popupContent = document.querySelector('.cart-inner-content');
                                        document.querySelector('.cart-link.header-info-link').classList.add('active');

                                        if(popupContent && response.hasOwnProperty('content') && desktop === 'yes'){
                                            let html = response.content;
                                            $(popupContent).empty();
                                            $(popupContent).append(html);
                                        }

                                        showCartPopup();

                                    } else {
                                        if(response.hasOwnProperty('reason') && response.reason === 'outofstock'){
                                            if(productPage){
                                                let infoContainer = document.querySelector('.pr-delivery');
                                                if(infoContainer && !infoContainer.classList.contains('out-of-stock-active')){
                                                    let outOfStock = infoContainer.querySelector('.out-of-stock-info');
                                                    if(outOfStock){
                                                        let height = outOfStock.scrollHeight;
                                                        infoContainer.classList.add('out-of-stock-active');
                                                        outOfStock.style.maxHeight = height + 'px';
                                                    }
                                                }
                                            } else {
                                                slowShow(outOfStockPopup);
                                                outOfStockPopupTimer = setTimeout(function (){
                                                    slowHide(outOfStockPopup);
                                                }, 5000);
                                            }
                                        }

                                        process.classList.add('hidden');
                                        button.classList.add('error');
                                    }
                                }
                                clearTimeout(timer);
                                timer = setTimeout(function (){
                                    button.classList.remove('active');
                                    button.classList.remove('error');
                                }, 2100);

                            },
                            complete: function (){
                            },
                        });

                    }
                };
            });
        }
    }
    /* end add to cart */


    /* gender select */
    {
        if(document.querySelector('.user-gender-select') != null){
            let selectCont = document.querySelector('.user-gender-select-cont');
            let selectGender = document.querySelector('select#user_gender');
            let thumb = selectCont.querySelector('.gender-thumb');

            selectCont.onclick = function(e){

                let target = e.target;
                let clickEl = target.closest('.user-gender-select-el');

                if(clickEl){
                    let gender = clickEl.getAttribute('data-select');

                    if(!thumb.classList.contains(gender)){
                        thumb.classList.remove('male');
                        thumb.classList.remove('female');
                        thumb.classList.add(gender);
                        selectGender.value = gender;
                    }
                }
            }
        }
    }
    /* end gender select */


    /* account add method form */
    {
        if(document.querySelector('#account-add-method-button') != null){
            let addButton = document.querySelector('#account-add-method-button');
            function clearHeightValues(){
                let form = document.querySelector('.account-payments-container #add_payment_method');
                form.classList.remove('hidden');
                form.style.maxHeight = null;
            }
            addButton.onclick = function(){
                let addButtonParent = this.closest('.account-add-method');
                if(addButtonParent){
                    setTimeout(function(){
                        addButtonParent.style.maxHeight = '0';
                    }, 0)
                }
                let form = document.querySelector('.account-payments-container #add_payment_method');
                if(form){
                    form.style.maxHeight = form.scrollHeight + 'px';
                    setTimeout(clearHeightValues, 300);
                }
            }
        }
    }
    /* end account add method form */


    /* order support ticket */
    {
        if(document.querySelector('.order-support-ticket-button') != null){


            let popup = document.querySelector('.popup-container.popup-container-ticket');
            let popupOverlay = document.querySelector('.popup-container.popup-container-ticket .popup-overlay');
            let popupConfirm = document.querySelector('.popup-container.popup-container-ticket .p-confirm');
            let popupCancel = document.querySelector('.popup-container.popup-container-ticket .p-cancel');

            let form = document.querySelector('.popup-container.popup-container-ticket form');

            let processSpinner = document.querySelector('.popup-container.popup-container-ticket .popup-processing');

            let order_id_field = document.querySelector('.popup-container.popup-container-ticket [name="order_id"]');
            /*let user_id_field = document.querySelector('.popup-container.popup-container-ticket [name="user_id"]');
            let order_link_field = document.querySelector('.popup-container.popup-container-ticket [name="order_link"]');*/

            let subject_field = document.querySelector('.popup-container.popup-container-ticket [name="subject"]');
            let message_field = document.querySelector('.popup-container.popup-container-ticket [name="message"]');
            let phone_field = document.querySelector('.popup-container.popup-container-ticket [name="phone"]');

            if(popup && popupConfirm && popupCancel){
                [popupCancel, popupOverlay].forEach(function(closeEl){
                    closeEl.onclick = function(){
                        slowHide(popup);
                    }
                });

                popupConfirm.onclick = function(e){
                    if(subject_field && message_field && subject_field.value && message_field.value && processSpinner){
                        e.preventDefault();
                        processSpinner.classList.remove('hidden');

                        let data = jQuery(form).serialize();

                        $.ajax({
                            url: ajaxurl,
                            method: 'POST',
                            data: data,
                            success: function (response) {
                                showNotice(response.message, response.result);
                                slowHide(popup);
                            },
                        });
                    }
                }
            }

            let ticketButton = document.querySelector('.order-support-ticket-button');
            ticketButton.onclick = function(){
                let order_id = this.getAttribute('data-order-id');

                if(popup && order_id && order_id_field){
                    order_id_field.value = order_id;
                    slowShow(popup);
                }
            }
        }
    }
    /* order support ticket */


    /* account delete method */
    {
        if(document.querySelector('.delete-saved-method') != null){

            let deleteButtons = document.querySelectorAll('.delete-saved-method');
            deleteButtons.forEach(function(item){
                item.onclick = function(){
                    let id = this.getAttribute('data-id');
                    let popup = document.querySelector('.popup-container.popup-container-remove');
                    if(popup){
                        popup.setAttribute('data-action', 'delete_saved_method');
                        popup.setAttribute('data-action-id', id);
                        let textEl = document.querySelector('.popup-container.popup-container-remove .popup-text');
                        let noticeText = translations.card_removing_confirmation;
                        if(noticeText && textEl){
                            textEl.innerHTML = noticeText;
                            slowShow(popup);
                        }
                    }
                }
            });
        }
    }
    /* end account delete method */


    /* account delete address */
    {
        if(document.querySelector('.delete-address') != null){

            document.addEventListener('click', function(e){
                if(e.target.closest('.delete-address')){
                    let item = e.target.closest('.delete-address');

                    let parent = item.closest('.address-item');
                    let deleteAddressType;
                    if(parent.classList.contains('billing')){
                        deleteAddressType = 'billing';
                    } else if(parent.classList.contains('shipping')){
                        deleteAddressType = 'shipping';
                    }

                    let popup = document.querySelector('.popup-container.popup-container-remove');
                    if(popup){
                        popup.setAttribute('data-action', 'delete_address');
                        popup.setAttribute('data-action-id', deleteAddressType);
                        let textEl = document.querySelector('.popup-container.popup-container-remove .popup-text');
                        let noticeText = translations.address_removing_confirmation;
                        if(noticeText && textEl){
                            textEl.innerHTML = noticeText;
                            slowShow(popup);
                        }
                    }
                }
            });

        }
    }
    /* end account delete method */


    /* popups */
    {
        if(document.querySelector('.popup-container.popup-container-remove') != null){
            let popup = document.querySelector('.popup-container.popup-container-remove');
            let popupOverlay = document.querySelector('.popup-container.popup-container-remove .popup-overlay');
            let popupConfirm = document.querySelector('.popup-container.popup-container-remove .p-confirm');
            let popupCancel = document.querySelector('.popup-container.popup-container-remove .p-cancel');
            let textEl = document.querySelector('.popup-container.popup-container-remove .popup-text');

            if(popup && popupConfirm && popupCancel && textEl){

                [popupCancel, popupOverlay].forEach(function(closeEl){
                    closeEl.onclick = function(){
                        popup.setAttribute('data-action', '');
                        popup.setAttribute('data-action-id', '');
                        slowHide(popup);
                    }
                });

                popupConfirm.onclick = function(){
                    let data_action = popup.getAttribute('data-action');
                    let id = popup.getAttribute('data-action-id');

                    if(data_action == 'delete_saved_method'){
                        delete_saved_method(id);
                    } else if(data_action == 'delete_address'){
                        delete_address(id);
                    }
                }

            }
        }
    }
    /* end popups */


    let mainMenuButtons = document.querySelectorAll('.s-hamburger');
    let mainMenu = document.querySelector('.main-menu-nav');
    /*let mainMenuCloseButton = document.querySelector('.menu-close-button');*/

    let mobL = document.querySelector('.mob-l');
    let mobR = document.querySelector('.mob-r');

    let pagesMenu = document.querySelector('.menu-item-main');
    let pagesList = pagesMenu.querySelector('.items-list-only');
    let pagesItems = pagesMenu.querySelector('.menu-it-container');
    let els = pagesMenu.querySelector('.menu-item-elements');

    function disableScroll() {
        let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        let scrollLeft = window.pageXOffset || document.documentElement.scrollLeft;
        window.onscroll = function () {
            window.scrollTo(scrollLeft, scrollTop);
        };
        window.ontouchmove = function () {
            window.scrollTo(scrollLeft, scrollTop);
        };
    }

    function enableScroll() {
        window.onscroll = function () {};
        window.ontouchmove = function () {};
    }

    function searchOpen(item){
        if(!item.classList.contains('opened')){
            item.classList.add('opened');
            clearTimeout(timer);
            if(item.closest('.mob-r')){
                mobL.classList.remove('slowest-transition');
                mobL.style.zIndex = '1';
                mobL.style.opacity = '0';
                mobR.style.zIndex = '2';
            }
            mainMenu.classList.remove('active');
            mainMenuButtons.forEach(function(item){
                item.classList.remove('open');
            });
            enableScroll();
        }
    }

    function searchClose(itemForm){
        if(itemForm.classList.contains('opened')){
            let result = itemForm.querySelector('.result');
            let timeOut = 0;
            if(result.classList.contains('not_empty')){
                closeResults(itemForm);
                timeOut = 380;
            }
            setTimeout(function(){
                itemForm.classList.remove('opened');
                itemForm.querySelector('input[name="search"]').value = '';
                mobL.style.zIndex = '2';
                mobL.classList.add('slowest-transition');
                mobL.style.opacity = '1';
                mobR.style.zIndex = '1';
                timer = setTimeout(function(){
                    mobL.classList.remove('slowest-transition');
                }, 380);
            }, timeOut);
        }
    }

    /* search */
    let timer;
    let forms = document.querySelectorAll('.search-form');

    forms.forEach(function (item){

        let input = item.querySelector('input[name="search"]');
        let button = item.querySelector('.search-button');

        input.onclick = function(){
            searchOpen(item);
        }

        button.onclick = function(){
            forms.forEach(function (itemForm){
                searchClose(itemForm);
            });
        }
    });
    /* end search */

    mainMenuButtons.forEach(function(item){
        item.onclick = function(){
            if(this.classList.contains('open')){
                this.classList.remove('open');
                mainMenu.classList.remove('active');
                enableScroll()
            } else {
                this.classList.add('open');
                mainMenu.classList.add('active');

                forms.forEach(function (itemForm){
                    searchClose(itemForm);
                });
                disableScroll();
            }
        }
    });

    /*mainMenuCloseButton.onclick = function(){
        enableScroll();
        mainMenu.classList.remove('active');
        mainMenuButtons.forEach(function(item){
            item.classList.remove('open');
        });
    }*/

    let menuItemsHeads = document.querySelectorAll('.menu-item-head:not(.other-region)');
    menuItemsHeads.forEach(function(item){
        let parent = item.closest('.menu-item');
        let menuHead = parent.querySelector('.menu-item-head');
        let menuElements = parent.querySelector('.menu-item-elements');
        let menuElContainer = parent.querySelector('.menu-it-container');
        let height;

        item.onclick = function (){

            if(parent.querySelector('#menu-header-shop-menu')){
                height = parent.querySelector('#menu-header-shop-menu').offsetHeight;
            } else {
                height = menuElements.offsetHeight;
            }

            menuElContainer.style.height = height + 'px';
            menuElContainer.style.maxHeight = height + 'px';

            menuElements.classList.toggle('inactive');
            menuHead.classList.toggle('inactive');
            menuElContainer.classList.toggle('inactive');

            setTimeout(function (){
                if(menuElements.classList.contains('inactive')){
                    menuElContainer.style.height = '0';
                    menuElContainer.style.maxHeight = '0';
                } else {
                    menuElContainer.style.height = height + 'px';
                    menuElContainer.style.maxHeight = height + 'px';
                }
            }, 0);

        }
    });


    function changeDOM(){
        let headerHeight = document.querySelector('#header').offsetHeight;
        mainMenu.style.paddingTop = headerHeight + 'px';
    }

    /*if(window.innerWidth <= 700){
        pagesList.classList.add('inactive');
        els.classList.add('inactive');
        pagesItems.style.maxHeight = 0;
        pagesItems.style.height = 0;
    }*/

    changeDOM();
    window.addEventListener('resize', changeDOM);

    /* header shop menu */
    {
        if(document.querySelector('.header-menu-shop') != null){

            function setValues(){

                let headerShopMenu = document.querySelector('.header-menu-shop');
                let innerCont = headerShopMenu.querySelector('.toggle-categories-menu');
                let shopMenuHeight = window.innerHeight;

                if(window.innerWidth > 700){

                    if(document.querySelector('.menu-logo') != null){
                        shopMenuHeight -= document.querySelector('.menu-logo').offsetHeight;
                    }
                    shopMenuHeight -= document.querySelector('#header').offsetHeight;

                    let itemsContainer = document.querySelector('.menu-items');
                    let containerMarginTop = window.getComputedStyle(itemsContainer).getPropertyValue('margin-top');
                    let menuItemsMartinTop = parseInt(containerMarginTop.replace('px', ''));
                    shopMenuHeight -= menuItemsMartinTop;
                    /*shopMenuHeight -= document.querySelector('.menu-head').offsetHeight;*/

                    innerCont.style.maxHeight = 430 + 'px';

                } else {
                    innerCont.style.maxHeight = null;
                }
            }

            setValues();
            window.addEventListener('resize', setValues);


        }
    }
    /* end header shop menu */

    function closeResults(itemForm){
        let cont = itemForm.closest('.search-cont');
        let height = window.getComputedStyle(cont).getPropertyValue('height');
        height = parseInt(height.replace('px', ''));
        let results = itemForm.querySelector('.result.not_empty');
        if(results){
            results.style.opacity = '0';
            setTimeout(function(){
                itemForm.style.height = height + 'px';
            }, 110);

            $(results).empty();
            results.classList.remove('not_empty');
        }
    }

    function cropSearchResults(){
        let forms = document.querySelectorAll('.search-form.opened');
        forms.forEach(function(item){
            let results = item.querySelector('.result.not_empty');
            if(results){
                results.style.opacity = '0';
                let p = document.createElement('p');
                p.classList.add('result-item-el');
                document.querySelector('body').append(p);
                let itemsA = results.querySelectorAll('a');
                itemsA.forEach(function(itemA){
                    let width = itemA.offsetWidth;
                    let height = itemA.offsetHeight;
                    cropContent(itemA, p, width, height, 3);
                });
                results.style.opacity = '1';
                p.remove();
            }
        })
    }
    /*window.addEventListener('resize', cropSearchResults);*/


    /* live search */
    let timeout;
    $('.search-form input[type="text"]').on("keyup input", function(e) {

        if (e.keyCode === 13) {
            clearTimeout(timeout);
        } else {

            let term = $(this).val();
            let $resultDropdown = $(this).siblings(".result");
            let form = this.closest('form');

            clearTimeout(timeout);
            timeout = setTimeout(function() {
                if (term.trim().length >= 3) {
                    console.log(term.trim());
                    let data = {
                        action: 'short_search',
                        str: term.trim()
                    };
                    $.ajax({
                        url: ajaxurl,
                        method: 'POST',
                        data: data,
                        success: function (response) {
                            if(response.hasOwnProperty('html')){

                                $resultDropdown.addClass('not_empty');
                                $resultDropdown.html(response.html);
                                form.style.height = form.scrollHeight + 'px';
                                cropSearchResults();

                            } else {
                                closeResults(form);
                            }
                        },
                    });
                } else {
                    closeResults(form);
                }
            }, 250);
        }
    });
    /* end live search */



    /* crop els */
    function setCrop(){
        let p = document.createElement('p');
        p.classList.add('to-crop');
        document.querySelector('body').append(p);
        let cropEls = document.querySelectorAll('.to-crop');
        cropEls.forEach(function(item){
            if(!item.classList.contains('no-crop')){
                cropContent(item, p);
            }
        });
        p.remove();
    }

    setCrop();
    window.addEventListener('resize', setCrop);
    /* end crop els */


    /* square images */
    {
        if(document.querySelector('.square-image') != null){

            function setValues(){
                let images = document.querySelectorAll('.square-image');
                images.forEach(function(item){
                    let width = item.offsetWidth;
                    if(width){
                        item.style.height = width + 'px';
                    }
                });
            }

            setValues();
            window.addEventListener('resize', setValues);
        }
    }
    /* end square images */


    /* loader */
    {
        if(document.querySelector('body') != null){
            document.querySelector('body').style.opacity = '1';
        }
        /*loaderHide();*/
    }
    /* end loader */

    /* functions */
    function addToCart(productID, variationID = 0, quantity = 1){
        let data = {
            action: 'avior_ajax_add_to_cart',
            productID: productID,
            quantity: quantity,
            variationID: variationID,
        };

        $.ajax({
            url: ajaxurl,
            method: 'POST',
            data: data,
            beforeSend: function (response) {
            },
            success: function (response) {
                console.log(response);
            },
        });
    }


    function delete_saved_method(id){

        let savedMethod = document.querySelector('.account-saved-method[data-id="'+ id +'"]');
        let processSpinner = document.querySelector('.popup-container.popup-container-remove .popup-processing');
        let popup = document.querySelector('.popup-container.popup-container-remove');

        if(savedMethod){

            if(processSpinner){
                processSpinner.classList.remove('hidden');
            }

            let data = {
                action: 'delete_saved_method',
                token_id: id
            };

            $.ajax({
                url: ajaxurl,
                method: 'POST',
                data: data,
                success: function (response) {
                    removeEl(savedMethod);
                    slowHide(popup);
                    showNotice(response.message, response.result);
                },
            });
        }

    }

    function setAccountFieldsVisibility(){

        let page = document.querySelector('#page');
        let container = document.querySelector('.account-top-center-container');

        let data = {
            action: 'get_account_top_center',
        };

        $.ajax({
            url: ajaxurl,
            method: 'POST',
            data: data,
            success: function (response) {
                if(response.hasOwnProperty('content')){
                    let html = response.content;
                    $(container).empty();
                    $(container).append(html);
                }
                $(page).removeClass( 'processing' ).unblock();
            },
        });

    }

    /* functions */
    function delete_address(type){

        let page = document.querySelector('#page');

        $(page).addClass('processing').block({
            message: null,
            overlayCSS: {
                background: '#fff',
                opacity: 0.6
            }
        });

        let processSpinner = document.querySelector('.popup-container.popup-container-remove .popup-processing');
        let popup = document.querySelector('.popup-container.popup-container-remove');

        if(processSpinner){
            processSpinner.classList.remove('hidden');
        }

        let data = {
            action: 'delete_address',
            type: type
        };

        $.ajax({
            url: ajaxurl,
            method: 'POST',
            data: data,
            success: function (response) {
                setAccountFieldsVisibility();
                slowHide(popup);
                showNotice(response.message, response.result);
            },
        });


    }

    function changeFavorites(productID, action, variationID = 0){
        $.ajax({
            url: ajaxurl,
            method: 'POST',
            data:{
                action: 'add_to_favorite',
                toDo: action,
                productID: productID,
                variation: variationID
            },
            success: function (response) {
                if(response.hasOwnProperty('result')){
                    if (response.result === 'success') {
                        let quantity = response.count;
                        quantity = parseInt(quantity);
                        let quantityEl = document.querySelector('.fav-qty');
                        if (quantity > 0) {
                            quantityEl.classList.remove('hidden');
                        } else {
                            quantityEl.classList.add('hidden');
                        }
                        quantityEl.innerHTML = quantity.toString();
                    }
                }
            }
        });
    }

    function setCookie(name,value,minutes = 0) { //time in minutes
        let expires = "";
        if (minutes) {
            let date = new Date();
            date.setTime(date.getTime() + (minutes*60*1000));
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + (value || "")  + expires + "; path=/";
    }
    function getCookie(name) {
        let nameEQ = name + "=";
        let ca = document.cookie.split(';');
        for(let  i=0;i < ca.length;i++) {
            let  c = ca[i];
            while (c.charAt(0)==' ') c = c.substring(1,c.length);
            if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);
        }
        return null;
    }


});

