jQuery(document).ready(function($) {

    if(document.querySelector('.translations-tab') != null){

        let tabs = document.querySelectorAll('.translations-tab');
        let tabsContents = document.querySelectorAll('.translations-tab-content');

        tabs.forEach(function(item){
            item.onclick = function(e){
                e.preventDefault();

                tabs.forEach(function(itemTab){
                    itemTab.classList.remove('active');
                });

                let tab = this.getAttribute('data-tab');

                tabsContents.forEach(function(item){
                    let id = item.getAttribute('id');
                    if(tab === id){
                        item.classList.add('active');
                    } else {
                        item.classList.remove('active');
                    }
                });

                let date = new Date();
                date.setTime(date.getTime() + (600*1000));
                let expires = "; expires= " + date.toUTCString();

                document.cookie = "active_tab=" + tab + expires + "; path=/";

            }
        });
    }

    document.addEventListener('click', function(e){
        if(e.target.closest('.shop-main-menu-item')){
            e.preventDefault();
        }
    });

    /* adding category page */
    {
        let addButtons = document.querySelectorAll('.add_category_page');
        addButtons.forEach(function(item){
            item.onclick = function(e){
                e.preventDefault();

                let id = this.getAttribute('data-id');

                $.ajax({
                    url:ajaxurl,
                    method:'POST',
                    data:{
                        action: 'add_category_page',
                        id: id
                    },
                    success: function (data) {
                        if(data){
                            location.href = data;
                        } else {
                            alert('Error');
                        }
                    }
                });
            }
        });
    }

});


