<div class="delivery-block">
    <h3 class="light"><?=__('DELIVERY IN 2-3 DAYS', 'avior')?></h3>
    <div class="icon-list">
        <ul>
            <li>
                <img src="<?=get_template_directory_uri()?>/assets/img/fast.svg" alt="<?=__('FAST', 'avior')?>">
                <span><?=__('FAST', 'avior')?></span>
            </li>
            <li>
                <img src="<?=get_template_directory_uri()?>/assets/img/eco.svg" alt="<?=__('ECO', 'avior')?>">
                <span><?=__('ECO', 'avior')?></span>
            </li>
            <li>
                <img src="<?=get_template_directory_uri()?>/assets/img/in_stock.svg" alt="<?=__('IN STOCK', 'avior')?>">
                <span><?=__('IN STOCK', 'avior')?></span>
            </li>
        </ul>
    </div>
</div>
<style>
    .delivery-block {
        width: 100%;
        max-width: 206px;
        margin: 30px auto 0;
    }
    .delivery-block h3 {
        font-weight: normal;
        font-size: 16px;
        text-align: center;
    }
    .icon-list ul {
        display: grid;
        grid-template-columns: 33% 1fr 33%;
        justify-content: space-between;
        align-items: stretch;
        margin-top: 30px;
    }

    .icon-list ul li {
        list-style-type: none;
        display: grid;
        text-align: center;
        justify-content: center;
        align-items: center;
        justify-items: center;
        grid-row-gap: 10px;
        font-size: 12px;
    }
</style>