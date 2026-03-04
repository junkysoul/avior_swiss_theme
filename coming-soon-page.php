<?php /* Template Name: coming soon */
get_header();
?>

<style>
    .coming-soon-container {
        background: linear-gradient(108.42deg, #009FE3 4.07%, #47B1DE 99.24%);
        height: 100vh;
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
        overflow: hidden;
        padding-right: 200px;
    }
    .coming-soon-s {
        width: 660px;
        z-index: 2;
        position: relative;
    }
    .coming-soon-s .sep {
        height: 1px;
        width: 100%;
        background: #FFFFFF;
        margin-top: 20px;
        margin-bottom: 30px;
        z-index: 2;
        position: relative;
    }
    .coming-soon-s h1 {
        font-weight: bold;
        font-size: 72px;
        line-height: 1;
        color: #FFFFFF;
        text-align: right;
        z-index: 2;
        position: relative;
    }
    .coming-soon-s p {
        font-size: 24px;
        line-height: 28px;
        color: #FFFFFF;
        text-align: right;
        z-index: 2;
        position: relative;
    }
    .com-ellipse {
        position: absolute;
        z-index: 1;
        border-radius: 1000px;
    }


    .bot-ellipse {
        right: 0;
        bottom: 0;
        transform: translate(40%, 50%);
        width: 1000px;
        height: 1000px;
        background: linear-gradient(301.95deg, #5FC7F3 2%, rgba(47, 171, 223, 0) 96.84%);
    }

    .center-ellipse {
        width: 340px;
        height: 340px;
        right: 185px;
        bottom: 0;
        background: linear-gradient(301.95deg, rgba(172, 225, 255, 0.41) 2%, rgba(47, 171, 223, 0) 96.84%);
        transform: translate(0, 50px) rotate(-55.98deg);
    }
    @media (max-width: 1300px){
        .coming-soon-s h1 {
            font-size: 64px;
        }
        .coming-soon-s .sep {
            margin-top: 18px;
            margin-bottom: 25px;
        }
        .coming-soon-s {
            width: 600px;
        }
        .coming-soon-container {
            padding-right: 140px;
        }
        .bot-ellipse {
            width: 800px;
            height: 800px;
        }
    }

    @media (max-width: 1100px){
        .coming-soon-s h1 {
            font-size: 60px;
        }
        .coming-soon-s .sep {
            margin-top: 18px;
            margin-bottom: 20px;
        }
        .coming-soon-s {
            width: 520px;
        }
        .coming-soon-container {
            padding-right: 100px;
        }
        .coming-soon-s p {
            font-size: 21px;
            line-height: 26px;
        }
    }

    @media (max-width: 900px){
        .coming-soon-container {
            padding-right: 120px;
        }
        .bot-ellipse {
            width: 650px;
            height: 650px;
        }
        .coming-soon-container {
            min-height: 800px;
        }
    }

    @media (max-width: 670px){
        .coming-soon-container {
            padding-right: 20px;
            padding-bottom: 100px;
            min-height: 700px;
            justify-content: flex-start;
        }
        .coming-soon-s h1 {
            text-align: left;
            padding-left: 40px;
        }
        .coming-soon-s p {
            text-align: left;
            font-size: 18px;
            line-height: 21px;
            padding-left: 40px;
        }

        .coming-soon-s .sep {
            width: calc(100% - 80px);
            max-width: 420px;
            margin-top: 40px;
            margin-bottom: 14px;
        }

        .bot-ellipse {
            width: 650px;
            height: 650px;
            transform: translate(60%, 50%);
        }
    }
</style>
<script>
    jQuery(document).ready(function($) {

        let comingSoon = document.querySelector('.coming-soon-container');

        function changeDOM(){
            let headerHeight = document.querySelector('#header').offsetHeight;
            comingSoon.style.height = (window.innerHeight - headerHeight) + 'px';
            comingSoon.style.maxHeight = (window.innerHeight - headerHeight) + 'px';
        }

        changeDOM();
        window.onresize = changeDOM;

    });
</script>

<?php $languageSlug = pll_current_language(); ?>

    <div id="primary" class="content-area">
        <main id="main" class="site-main">

            <div class="page-content">
                <div class="coming-soon-container">
                    <div class="coming-soon-s">
                        <h1><?php echo get_option('coming_soon_product_coming_soon_title_'.$languageSlug); ?></h1>
                        <div class="sep"></div>
                        <p><?php echo get_option('coming_soon_product_coming_soon_subtitle_'.$languageSlug); ?></p>
                        <div class="com-ellipse center-ellipse"></div>
                    </div>

                    <div class="com-ellipse bot-ellipse"></div>
                    <div class="all-b"></div>
                </div>
            </div>

        </main>
    </div>

<?php
get_footer();



