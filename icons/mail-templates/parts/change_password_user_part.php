<?php

$user = $args['user'];
$nickname = $user->nickname;
$first_name = $user->first_name;
$reset_key = get_password_reset_key($user);
$user_id = $user->ID;

?>





<table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="25" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>

<table bgcolor="#ffffff" width="100%" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="width: 100%; padding-left:0; background-color: rgb(255,255,255);">
    <tbody>

    <tr>

        <td>

            <table style="display: table;" width="100%" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation">
                <tbody>
                <tr>

                    <td align="center">

                        <table border="0" cellpadding="0" cellspacing="0" width="100%" style="width:100%;display:table; vertical-align:top; padding:0; margin:0;" role="presentation">
                            <tbody>
                            <tr>
                                <td align="center" class="" style="padding-left: 25px; padding-right: 25px; width: 100%;">


                                    <table align="left" border="0" cellpadding="0" cellspacing="0" role="presentation" style="dwidth:100%;">
                                        <tr>
                                            <td class="">
                                      <span style="line-height: 140%; font-weight: 600; font-size: 22px; color: #000000;">
                                          Hallo&nbsp;<?= $first_name ?>,
                                      </span>
                                            </td>
                                        </tr>
                                    </table>


                                    <table align="left" border="0" cellpadding="0" cellspacing="0" role="presentation" style="width:100%;">
                                        <tr>
                                            <td>
                                      <span style="line-height: 140%; font-weight: 400; font-size: 17px; color: #000000;">
                                          Sicherheitsbenachrichtigung!
                                      </span>

                                            </td>
                                        </tr>
                                    </table>

                                    <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true" style="width:100%;"><tbody><tr><td height="25" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>

                                    <table align="left" border="0" cellpadding="0" cellspacing="0" role="presentation" style="width:100%;">
                                        <tr>
                                            <td>
                                      <span style="line-height: 140%; font-weight: 400; font-size: 15px; color: #000000;">
                                         <?php echo sprintf(__("Someone has requested a new password for the following account on %s:", 'woocommerce'),  'AVIOR SWISS') ?>
                                      </span>
                                            </td>
                                        </tr>
                                    </table>

                                    <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true" style="width:100%;"><tbody><tr><td height="25" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>


                                    <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="width:100%;">
                                        <tr>
                                            <td aria-hidden="true" align="left" valign="middle">
                                                <a target="_blank" href="<?php echo esc_url( add_query_arg( array( 'key' => $reset_key, 'id' => $user_id ), wc_get_endpoint_url( 'lost-password', '', wc_get_page_permalink( 'myaccount' ) ) ) ); ?>" style="color: #000000!important; text-decoration: none!important; font-size: 16px; font-weight: 600;">
                                                    <span><?php echo __("Click here to reset your password", 'woocommerce'); ?></span>
                                                </a>
                                            </td>
                                        </tr>

                                    </table>


                                </td>
                            </tr>
                            </tbody>
                        </table>

                    </td>

                </tr>
                </tbody>
            </table>

        </td>

    </tr>

    </tbody>
</table>

<table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true" style="width:100%;"><tbody><tr><td height="30" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>




<table bgcolor="#A383FF" width="100%" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="width: 100%; padding-left:0; background-color: rgb(163,131,255);">
    <tbody>

    <tr>

        <td>

            <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="35" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>

            <table style="display: table;" width="100%" align="center" border="0" cellpadding="0" cellspacing="0" role="presentation">
                <tbody>
                <tr>

                    <td align="center">

                        <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width:270px;width:100%;display:inline-block;vertical-align:top; padding:0; margin:0;" role="presentation">
                            <tbody>
                            <tr>
                                <td align="left" valign="top" style="padding: 0;">

                                    <img style="display: block; max-width: 100%; width: 100%" height="auto" src="https://avior-swiss.com/wp-content/themes/avior_swiss/images/change-2.jpg" alt="">

                                </td>
                            </tr>
                            </tbody>
                        </table>

                        <table border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width:364px;width:100%;display:inline-block;vertical-align:top; padding:0; margin:0;" role="presentation">
                            <tbody>
                            <tr>
                                <td align="center" class="" style="padding-left: 25px; padding-right: 25px; width: 100%;">

                                    <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="25" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>

                                    <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="display:inline-block;width:100%; max-width: 270px;">
                                        <tr>
                                            <td colspan="2" class="">
                                                    <span style="line-height: 140%; font-weight: 600; font-size: 24px; color: #ffffff;">
                                                        FINDEN SIE IHRE INSPIRATION<br>
                                                    <span style="font-weight: 400;">mit</span><br>
                                                    AVIOR-SWISS
                                                    </span>
                                            </td>
                                        </tr>
                                    </table>


                                    <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true" style="display:inline-block;width:100%; max-width: 270px;"><tbody><tr><td height="40" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>


                                    <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="display:inline-block;width:100%; max-width: 270px;">
                                        <tr>
                                            <td>
                                                <table border="0" cellpadding="0" cellspacing="0" width="100%" style="display:table;vertical-align:top; width:100%; padding:0; margin:0;" role="presentation">
                                                    <tbody>
                                                    <tr>
                                                        <td align="left" valign="top" style="padding: 0">

                                                            <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true">

                                                                <tbody>
                                                                <tr>
                                                                    <td aria-hidden="true" align="left" valign="middle">
                                                                        <a target="_blank" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>" style="color: #ffffff!important; text-decoration: none!important; font-size: 18px; width: 170px;">
                                                                            <span>Erkunden Sie die Vorteile</span>
                                                                        </a>
                                                                    </td>
                                                                    <td aria-hidden="true" align="left" valign="middle" width="80">
                                                                        <a target="_blank" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>" style="display: inline-block; color: #ffffff; text-decoration: none!important; font-size: 26px; font-weight: 600;">
                                                                            &#10095;
                                                                        </a>
                                                                    </td>
                                                                </tr>
                                                                </tbody>

                                                            </table>


                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>

                                            </td>
                                        </tr>

                                    </table>


                                    <table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true" style="display:inline-block;width:100%; max-width: 270px;"><tbody><tr><td height="25" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>

                                </td>
                            </tr>
                            </tbody>
                        </table>

                    </td>

                </tr>
                </tbody>
            </table>

        </td>

    </tr>

    </tbody>
</table>

<table border="0" cellpadding="0" cellspacing="0" width="100%" aria-hidden="true"><tbody><tr><td height="15" style="font-size:0px;line-height:0px">&nbsp;</td></tr></tbody></table>


