
jQuery(document).ready(function($) {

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

    function cropContent(el, p, width, height = 0, step = 9){

        let regexp = /[\.\-\s\W]/;

        let outerHeight = el.offsetHeight;

        p.style.overflow = 'hidden';
        p.style.width = width + 'px';
        p.style.minWidth = width + 'px';

        if(height){
            p.style.height = height + 'px';
            p.style.maxHeight = height + 'px';
        }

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


    /* full width transparent image product */
    {
        if(document.querySelector('.product-full-width-cont-self') != null){
            function setValues() {
                let exampleContainer = document.querySelector('.example-container');
                let defaultOffset = exampleContainer.getBoundingClientRect().left;
                let containerPaddingLeft = window.getComputedStyle(exampleContainer).getPropertyValue('padding-left');
                let paddingNumber = parseInt(containerPaddingLeft.replace('px', ''));
                let productSelfContainers = document.querySelectorAll('.product-full-width-cont-self');
                let selfOffset = productSelfContainers[0].getBoundingClientRect().left;
                let currentOffset = defaultOffset + paddingNumber - selfOffset;

                productSelfContainers.forEach(function (item) {

                    if (window.innerWidth > 1440) {
                        if (item.classList.contains('right-image')) {
                            item.style.paddingLeft = currentOffset + 'px';
                            item.querySelector('.product-image-transparent-full-container').style.right = currentOffset + 'px';
                        } else if (item.classList.contains('left-image')) {
                            item.style.paddingRight = currentOffset + 'px';
                            item.querySelector('.product-image-transparent-full-container').style.left = currentOffset + 'px';
                        }
                    } else if(window.innerWidth <= 1440 && window.innerWidth > 700){
                        if (item.classList.contains('right-image')) {
                            item.style.paddingLeft = currentOffset + 'px';
                            item.querySelector('.product-image-transparent-full-container').style.right = '0';
                        } else if (item.classList.contains('left-image')) {
                            item.style.paddingRight = currentOffset + 'px';
                            item.querySelector('.product-image-transparent-full-container').style.left = '0';
                        }
                    } else if(window.innerWidth <= 700 && window.innerWidth > 600){
                        item.style.paddingLeft = 70 + 'px';
                        item.style.paddingRight = 70 + 'px';
                    } else {
                        item.style.paddingLeft = currentOffset + 'px';
                        item.style.paddingRight = currentOffset + 'px';
                    }

                });

            }

            setValues();
            window.addEventListener('resize', setValues);
        }
    }
    /* end full width transparent image product */


    /* full width not transparent image product */
    {
        if(document.querySelector('.product-full-width-img-not-transparent') != null){
            function setValues() {
                let exampleContainer = document.querySelector('.example-container');
                let defaultOffset = exampleContainer.getBoundingClientRect().left;
                let containerPaddingLeft = window.getComputedStyle(exampleContainer).getPropertyValue('padding-left');
                let paddingNumber = parseInt(containerPaddingLeft.replace('px', ''));

                let items = document.querySelectorAll('.product-full-width-img-not-transparent');

                let innerFirst = document.querySelector('.product-full-width-img-not-transparent .product-full-width-cont-self');
                let selfOffset = innerFirst.getBoundingClientRect().left;
                let currentOffset = defaultOffset + paddingNumber - selfOffset;

                items.forEach(function(item){
                    let innerEl = item.querySelector('.product-full-width-cont-self');

                    if (window.innerWidth > 1440) {
                        innerEl.style.paddingLeft = currentOffset + 'px';
                        innerEl.style.paddingRight = currentOffset + 'px';
                    } else if(window.innerWidth <= 700){
                        innerEl.style.paddingLeft = 0 + 'px';
                        innerEl.style.paddingRight = 0 + 'px';
                    } else {
                        if(item.classList.contains('img-not-transparent-left')){
                            innerEl.style.paddingLeft = '0' + 'px';
                            innerEl.style.paddingRight = currentOffset + 'px';
                        } else {
                            innerEl.style.paddingLeft = currentOffset + 'px';
                            innerEl.style.paddingRight = '0' + 'px';
                        }
                    }
                });
            }

            setValues();
            window.addEventListener('resize', setValues);

            function scrollToElement(element){
                let currentScroll = document.documentElement.scrollTop;
                let headerHeight = document.querySelector('header').offsetHeight;
                let formOffsetTop = element.getBoundingClientRect().top;
                let position = currentScroll + formOffsetTop - headerHeight;
                $("html, body").animate({
                    scrollTop: position - 10
                }, 350);
            }

            let droppedFormSections = document.querySelectorAll('.dropped-form-contains');

            droppedFormSections.forEach(function(item){

                let innerPrContainer = item.querySelector('.product-full-width-cont');

                let buttonDrop = item.querySelector('.drop-form p');
                let buttonClose = item.querySelector('.close-dropped-form');
                let form = item.querySelector('.dropped-form-container');
                form.onsubmit = function(e){
                    e.preventDefault();
                }

                let prContainerMarginBot = 65;
                let innerPrContainerHeight;

                buttonDrop.onclick = function (){

                    prContainerMarginBot = window.getComputedStyle(innerPrContainer).getPropertyValue('margin-bottom');
                    prContainerMarginBot = parseInt(prContainerMarginBot.replace('px', ''));

                    innerPrContainerHeight = innerPrContainer.offsetHeight;

                    let parentHeight = item.offsetHeight;
                    let height;
                    if(form.scrollHeight < parentHeight){
                        height = parentHeight;
                    } else if (form.scrollHeight >= parentHeight){
                        let delta = form.scrollHeight - parentHeight;
                        let newMargin = delta + prContainerMarginBot;
                        innerPrContainer.style.marginBottom = newMargin + 'px';
                        height = form.scrollHeight;
                    }
                    scrollToElement(form);
                    form.style.maxHeight = height + 'px';
                    form.style.height = height + 'px';
                }

                buttonClose.onclick = function (){
                    form.style.maxHeight = null;
                    form.style.height = null;
                    innerPrContainer.style.marginBottom = null;
                }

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
        }
    }
    /* end full width not transparent image product */


    /* search */
    {
        if(document.querySelector('.search-form') != null){

            let timer;

            let forms = document.querySelectorAll('.search-form');
            forms.forEach(function (item){

                let mobCont = item.closest('.site-branding-s-mob');
                let input = item.querySelector('input[name="search"]');

                let button = item.querySelector('.search-button');
                input.onclick = function(){
                    if(!item.classList.contains('opened')){
                        item.classList.add('opened');
                        if(mobCont){
                            clearTimeout(timer);
                            let mobL = mobCont.querySelector('.mob-l');
                            let mobR = mobCont.querySelector('.mob-r');
                            mobL.classList.remove('slowest-transition');
                            mobL.style.zIndex = '1';
                            mobL.style.opacity = '0';
                            mobR.style.zIndex = '2';
                        }
                    }
                }

                button.onclick = function(){
                    forms.forEach(function (itemForm){
                        if(itemForm.classList.contains('opened')){
                            itemForm.classList.remove('opened');
                            itemForm.querySelector('input[name="search"]').value = '';
                            if(mobCont){
                                let mobL = mobCont.querySelector('.mob-l');
                                let mobR = mobCont.querySelector('.mob-r');
                                mobL.style.zIndex = '2';
                                mobL.classList.add('slowest-transition');
                                mobL.style.opacity = '1';
                                mobR.style.zIndex = '1';
                                timer = setTimeout(function(){
                                    mobL.classList.remove('slowest-transition');
                                }, 380)
                            }
                        }
                    });
                }
            });
        }
    }
    /* end search */


    /* three square items */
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
    /* end three square items */



    /* full-width-left-video full-width-left-video-with-button */
    {
        if(document.querySelector('.full-width-left-video-self') != null){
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
        }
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
        });

        slElements.forEach(function (item){
            let parent = item.closest('.small-products-slider-self');
            if(parent){
                let arrowRight = parent.querySelector('.right-arr');
                if(arrowRight){
                    let el = item.querySelector('.slider-item-img');
                    if(el){
                        let arrowHeight = arrowRight.offsetHeight;
                        let height = el.offsetHeight;
                        console.log(arrowHeight, height);
                        let topOffset = (height - arrowHeight)/2;
                        arrowRight.style.top = topOffset + 'px';
                    }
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

                    fullWidthProductsGrid();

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

                    /*let str = '';
                    let orderby = 'price';
                    let order = 'desc';
                    let params = '?'+'orderby='+orderby+'&order='+order;


                    let newurl = window.location.protocol + "//" + window.location.host + window.location.pathname + params;

                    window.history.pushState({ path: newurl }, '', newurl);*/

                    /*console.log(selects[i].value);*/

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
                },
                complete: function (){
                },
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

                    $(item).slick({
                        dots: false,
                        infinite: true,
                        speed: 400,
                        slidesToShow: 1,
                        arrows: false,
                        fade: true,
                    });

                    let parent = item.closest('.page-top-slider');

                    parent.querySelector('.fr-sl-prev').onclick = function (){
                        $(item).slick('slickPrev');
                    }
                    parent.querySelector('.fr-sl-next').onclick = function (){
                        $(item).slick('slickNext');
                    }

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
        let threeItemsEl = document.querySelectorAll('.three-items-self-mob');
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

                let p = document.createElement('p');
                p.classList.add('crop-p');
                document.querySelector('body').append(p);

                /*let slEls = document.querySelectorAll('.slider-full-container');*/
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

                    if(item.classList.contains('products-slider-wide')){
                        variableWidth = true;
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
                            responsive: [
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
                            ]
                        });

                        /*item.style.opacity = '1';*/

                        arrowRight.onclick = function(){
                            $(item).slick('slickNext');
                        }

                        item.style.opacity = '1';
                    }


                });

                /*slEls.forEach(function (item){
                    if(window.innerWidth > 900){
                        item.style.paddingLeft = currentOffset + 'px';
                    } else {
                        item.style.paddingLeft = null;
                    }
                    item.style.opacity = '1';
                });*/

                slElements.forEach(function (item){

                    let slidesImg = item.querySelectorAll('.products-slider-item .slider-item-img');
                    let slidesDescription = item.querySelectorAll('.products-slider-item .slider-item-description');

                    let parentCont = item.closest('.products-slider-container');

                    let coefficient = 0.62;

                    if(parentCont){
                        if(parentCont.classList.contains('big')){
                            coefficient = 0.655;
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
                                }
                            }


                        }

                        let topOffset = (imagesHeight - arrowHeight)/2;
                        arrowRight.style.top = topOffset + 'px';

                        slidesDescription.forEach(function(itemDesc){
                            let innerP = itemDesc.querySelector('p');
                            cropContent(innerP, p, width);
                        });
                    }

                });

                p.remove();

            }
            setValues();
            window.addEventListener('resize', setValues);
        }
    }
    /* end full image products slider */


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

            } else if(innerCount === 1){
                let video = item.querySelector('video');
                let parent = item.closest('.video-slider-container');
                let button = parent.querySelector('.button-video');
                button.onclick = function () {
                    let activeVideo = item.querySelector('.slick-current.slick-active video');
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
            p.classList.add('crop-p');
            document.querySelector('body').append(p);

            let pTextImage = document.createElement('p');
            document.querySelector('body').append(pTextImage);

            let slElements = document.querySelectorAll('.full-width-products-grid .products-grid');

            let textHeight;

            slElements.forEach(function (item){

                let slides = item.querySelectorAll('.products-slider-item');

                slides.forEach(slide => {

                    let slideImg = slide.querySelector('.slider-item-img');
                    let slidesDescription = slide.querySelector('.slider-item-description');

                    let width = slideImg.offsetWidth;

                    if(slidesDescription){
                        let innerP = slidesDescription.querySelector('p');
                        cropContent(innerP, p, width);
                    }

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

                        if(imageTextCont.classList.contains('text') || imageTextCont.classList.contains('all')){
                            let text = imageText.querySelector('p');
                            if(imageTextCont.classList.contains('text')){
                                textHeight = height;
                            } else if(imageTextCont.classList.contains('all')){
                                textHeight = window.getComputedStyle(text).getPropertyValue('max-height');
                                textHeight = parseInt(textHeight.replace('px', ''));
                            }
                            cropContent(text, p, text.offsetWidth, textHeight);
                        }
                        if(imageTextCont.classList.contains('image') || imageTextCont.classList.contains('all')){
                            let image = imageText.querySelector('.image-s-c');
                            let imageHeight;
                            if(imageTextCont.classList.contains('all')){
                                imageHeight = height - imageText.querySelector('p').offsetHeight;
                            } else {
                                imageHeight = height;
                            }
                            image.style.width = imageHeight + 'px';
                            image.style.height = imageHeight + 'px';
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

                let bigImage = document.querySelector('.shop-intro-container .in-s-el-img img');
                let backgroundEl = document.querySelector('.shop-intro-container .el-it-center-back');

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

            addToCartButtons.forEach(function(item){
                let favoritePage = item.classList.contains('fav-add-to-cart');
                let timer;
                item.onclick = function(e){
                    let button = this;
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


    /* account delete method */
    {
        if(document.querySelector('.delete-saved-method') != null){

            let deleteButtons = document.querySelectorAll('.delete-saved-method');
            deleteButtons.forEach(function(item){
                item.onclick = function(){
                    let id = this.getAttribute('data-id');
                    let popup = document.querySelector('.popup-container');
                    if(popup){
                        popup.setAttribute('data-action', 'delete_saved_method');
                        popup.setAttribute('data-action-id', id);
                        let textEl = document.querySelector('.popup-container .popup-text');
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

                    let popup = document.querySelector('.popup-container');
                    if(popup){
                        popup.setAttribute('data-action', 'delete_address');
                        popup.setAttribute('data-action-id', deleteAddressType);
                        let textEl = document.querySelector('.popup-container .popup-text');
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
        if(document.querySelector('.popup-container') != null){
            let popup = document.querySelector('.popup-container');
            let popupOverlay = document.querySelector('.popup-container .popup-overlay');
            let popupConfirm = document.querySelector('.popup-container .p-confirm');
            let popupCancel = document.querySelector('.popup-container .p-cancel');
            let textEl = document.querySelector('.popup-container .popup-text');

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

    /* functions */
    function delete_saved_method(id){

        let savedMethod = document.querySelector('.account-saved-method[data-id="'+ id +'"]');
        let processSpinner = document.querySelector('.popup-processing');
        let popup = document.querySelector('.popup-container');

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

        let processSpinner = document.querySelector('.popup-processing');
        let popup = document.querySelector('.popup-container');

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
});










