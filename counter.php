<?php /* Template Name: counter */ ?>

<?php

$data = getTimerData();
$delta = $data['delta'];
$goal = $data['goal'];
$str = $data['str'];
$current = $data['current'];

?>

<!doctype html>
<html <?php language_attributes(); ?> style="margin-top: 0!important;">

<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0,user-scalable=0"/>
    <meta name="format-detection" content="telephone=no">
    <link rel="profile" href="https://gmpg.org/xfn/11" />
    <?php wp_head(); ?>
</head>

<style>
    html, body, * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    .counter-s {
        width: 100%;
        height: 100%;
        position: fixed;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        font-size: 36px;
        box-sizing: border-box;
    }
    .s-t {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        flex-grow: 1;
        max-height: calc(100% - 300px);
        width: 100%;
    }

    .s-b {
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
    }

    .s-b a {
        color: #fff;
        font-weight: 400;
        font-size: 24px;
        line-height: 148.3%;
    }

    .s-b h2 {
        font-weight: 600;
        font-size: 24px;
        line-height: 148.3%;
        color: #fff;
    }

    .curr-d {
        font-weight: 700;
        font-size: 128px;
        line-height: 150px;
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
    }
    .sep-c {
        height: 1px;
        width: 800px;
        max-width: calc(100% - 60px);
        margin: 40px auto;
        background: #fff;
    }
    .sep-b {
        height: 1px;
        width: 250px;
        max-width: calc(100% - 60px);
        margin: 20px auto;
        background: #fff;
    }
    .curr-d-js {
        font-weight: 600;
        font-size: 40px;
        line-height: 47px;
    }

    .curr-d .t-sep {
        margin-left: 30px;
        margin-right: 30px;
        font-size: 70px;
    }

    .t-el {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }

    .t-el .c-un {
        position: absolute;
        top: calc(100%);
        left: auto;
        right: auto;
        font-weight: 500;
        font-size: 24px;
        line-height: 28px;
    }

    @media (max-width: 1200px){
        .curr-d {
            font-size: 80px;
            line-height: 100px;
        }
        .curr-d-js {
            font-size: 35px;
            line-height: 42px;
        }

        .curr-d .t-sep {
            margin-left: 20px;
            margin-right: 20px;
            font-size: 40px;
        }

        .t-el .c-un {
            font-size: 18px;
            line-height: 22px;
        }

        .sep-c {
            width: 500px;
            margin: 35px auto;
        }
        .sep-b {
            width: 220px;
            margin: 15px auto;
        }

        .s-b a {
            font-size: 20px;
        }

        .s-b h2 {
            font-size: 20px;
        }
    }
    @media (max-width: 700px){
        .curr-d {
            font-size: 50px;
            line-height: 70px;
        }
        .curr-d-js {
            font-size: 24px;
            line-height: 28px;
        }

        .curr-d .t-sep {
            margin-left: 15px;
            margin-right: 15px;
            font-size: 30px;
        }

        .s-t {
            max-height: calc(100% - 200px);
        }

        .t-el .c-un {
            font-size: 15px;
            line-height: 18px;
        }

        .sep-c {
            width: 350px;
            margin: 25px auto;
        }
        .sep-b {
            width: 220px;
            margin: 15px auto;
        }

        .s-b a {
            font-size: 17px;
        }

        .s-b h2 {
            font-size: 17px;
        }
    }
    @media (max-width: 350px){
        .curr-d {
            font-size: 40px;
            line-height: 60px;
        }
        .curr-d .t-sep {
            margin-left: 10px;
            margin-right: 10px;
            font-size: 24px;
        }
    }
</style>

<body style="opacity: 1!important;">

<div class="counter-s background-center" style="background-image: url('<?= get_template_directory_uri() ?>/images/timer.jpg'); color: #fff;">
    <div class="s-t">
       <!-- <div class="curr-d-js">Bald starten</div>
        <div class="sep-c"></div>-->
        <div class="curr-d"><?= $str ?></div>
    </div>
    <div class="s-b">
        <h2>AVIOR SWISS AG</h2>
        <div class="sep-b"></div>
        <a href="https://www.avior-swiss.com">www.avior-swiss.com</a>
        <a href="mailto:info@avior-swiss.com">info@avior-swiss.com</a>
        <a href="tel:+410415014110">+41 (0) 41 501 41 10</a>
    </div>

</div>

<script>
    jQuery(document).ready(function($) {

        setTimeout(function(){
            location.reload();
        }, 1000*30);

        function setNotActive(){
            $.ajax({
                url: ajaxurl,
                method: 'POST',
                data: {action: 'set_not_active'},
                type: "POST",
                complete: function (response) {
                    location.href = '/ch/de/';
                }
            });
        }


        let d = document.querySelector('.curr-d');

        let delta = '<?php echo $delta ?>';
        delta = parseInt(delta);

        let goal = '<?php echo $goal ?>';
        goal = parseInt(goal);


        if(delta <= 0){
            setNotActive();
        } else {

            const intervalID = setInterval(function(){

                delta -= 1;

                if(delta <= 0){
                    setNotActive();
                } else {

                    let hours = 0;
                    let minutes = 0;
                    let seconds = 0;

                    let l = 0;
                    let s = '';
                    let str = '';

                    hours = delta/3600;

                    if(hours >= 0){

                        hours = Math.floor(hours);
                        l = delta - hours*3600;
                        minutes = l/60;
                        minutes = Math.floor(minutes);
                        l = delta - hours*3600 - minutes*60;
                        if(l > 0){
                            seconds = l;
                        }

                        seconds = Math.floor(seconds);

                        if(seconds < 10 && (minutes || hours)){
                            s = '0'+ seconds;
                        } else {
                            s = seconds;
                        }

                        str += '<span class="t-el"><span class="c-un">Sekunden</span>'+ s +'</span>';

                        if(minutes || hours){
                            if(minutes < 10 && hours){
                                s = '0' + minutes;
                            } else {
                                s = minutes;
                            }
                            str = '<span class="t-el"><span class="c-un">Minuten</span>'+ s +'</span>' + '<span class="t-sep s">:</span>' + str;
                        }

                        if(hours){
                            str = '<span class="t-el"><span class="c-un">Stunden</span>'+ hours +'</span>' + '<span class="t-sep m">:</span>' + str;
                        }

                    } else {
                        str = '<span class="t-el"><span class="c-un">Sekunden</span>0</span>';
                    }
                    $(d).empty();
                    $(d).append(str);
                }

                }, 1000);
        }


        if(delta <= 0){
            setNotActive();
        }

    });
</script>

</body>

</html>


