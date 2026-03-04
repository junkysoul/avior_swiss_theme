<?php
/**
 * Email Header
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/email-header.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates\Emails
 * @version 4.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=<?php bloginfo( 'charset' ); ?>" />
		<title><?php echo get_bloginfo( 'name', 'display' ); ?></title>

        <link rel="icon" href="https://avior-swiss.com/wp-content/uploads/2022/01/cropped-Favicon-32x32.png" sizes="32x32">
        <link rel="icon" href="https://avior-swiss.com/wp-content/uploads/2022/01/cropped-Favicon-192x192.png" sizes="192x192">
        <link rel="apple-touch-icon" href="https://avior-swiss.com/wp-content/uploads/2022/01/cropped-Favicon-180x180.png">
        <meta name="msapplication-TileImage" content="https://avior-swiss.com/wp-content/uploads/2022/01/cropped-Favicon-270x270.png">

        <style type="text/css">
            #outlook a { padding:0; }
            body { margin:0;padding:0;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%; }
            img { border:0;height:auto;line-height:100%; outline:none;text-decoration:none;-ms-interpolation-mode:bicubic; }
            p { display:block;margin:13px 0; }
            td[valign="top"] {
                padding: 0!important;
            }
        </style>
        <!--[if mso]>
        <noscript>
            <xml>
                <o:OfficeDocumentSettings>
                    <o:AllowPNG/>
                    <o:PixelsPerInch>96</o:PixelsPerInch>
                </o:OfficeDocumentSettings>
            </xml>
        </noscript>
        <![endif]-->
        <!--[if lte mso 11]>
        <style type="text/css">
            .mj-outlook-group-fix { width:100% !important; }
        </style>
        <![endif]-->

        <style type="text/css">
            @media only screen and (min-width:480px) {
                .mj-column-per-100 { width:100% !important; max-width: 100%; }
                .mj-column-per-33-333333333333336 { width:33.333333333333336% !important; max-width: 33.333333333333336%; }
                .mj-column-px-300 { width:300px !important; max-width: 300px; }
                .mj-column-per-25 { width:25% !important; max-width: 25%; }
                .mj-column-px-400 { width:400px !important; max-width: 400px; }
                .mj-column-per-20 { width:20% !important; max-width: 20%; }
                .mj-column-per-40 { width:40% !important; max-width: 40%; }
                .mj-column-px-240 { width:240px !important; max-width: 240px; }
            }
        </style>
        <style media="screen and (min-width:480px)">
            .moz-text-html .mj-column-per-100 { width:100% !important; max-width: 100%; }
            .moz-text-html .mj-column-per-33-333333333333336 { width:33.333333333333336% !important; max-width: 33.333333333333336%; }
            .moz-text-html .mj-column-px-300 { width:300px !important; max-width: 300px; }
            .moz-text-html .mj-column-per-25 { width:25% !important; max-width: 25%; }
            .moz-text-html .mj-column-px-400 { width:400px !important; max-width: 400px; }
            .moz-text-html .mj-column-per-20 { width:20% !important; max-width: 20%; }
            .moz-text-html .mj-column-per-40 { width:40% !important; max-width: 40%; }
            .moz-text-html .mj-column-px-240 { width:240px !important; max-width: 240px; }
        </style>


        <style type="text/css">


            /* woo styles */
            body {
                padding: 0;
            }

            #wrapper {
                background-color: #f7f7f7;
                margin: 0;
                padding: 0;
                -webkit-text-size-adjust: none !important;
                width: 100%;
            }

            #template_container {
                box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1) !important;
                background-color: #ffffff;
                border: 1px solid #dedede;
                border-radius: 3px !important;
                max-width: 600px;
                overflow: hidden;
                box-sizing: border-box;
            }

            #template_header h1,
            #template_header h1 a {
                color: #303133;
                background-color: inherit;
            }

            #template_header_image img {
                margin-left: 0;
                margin-right: 0;
            }

            #template_footer td {
                padding: 0;
                border-radius: 6px;
            }

            #template_footer #credit {
                border: 0;
                color: #303133;
                font-size: 12px;
                line-height: 150%;
                text-align: center;
                padding: 24px 0;
            }

            #template_footer #credit p {
                margin: 0 0 16px;
            }

            #body_content {
                background-color: #ffffff;
                padding: 0!important;
            }

            #body_content table td th {
                padding: 12px;
            }

            #body_content td ul.wc-item-meta {
                font-size: small;
                margin: 1em 0 0;
                padding: 0;
                list-style: none;
            }

            #body_content td ul.wc-item-meta li {
                margin: 0.5em 0 0;
                padding: 0;
            }

            #body_content td ul.wc-item-meta li p {
                margin: 0;
            }

            .body_content_inner {
                color: #303133;

                font-size: 15px;
                line-height: 150%;
                text-align: left;
            }

            .address {
                padding: 12px;
                color: #303133;
                border: none;
            }

            .text {
                color: #303133;
            }

            .link {
                color: #009FE3;
            }

            #header_wrapper {
                padding: 36px 48px;
                display: block;
            }

            h1 {
                color: #303133;

                font-size: 30px;
                font-weight: 300;
                line-height: 150%;
                margin: 0;
                text-align: left;
                text-shadow: none;
            }

            h2 {
                color: #303133;
                display: block;

                font-size: 18px;
                font-weight: bold;
                line-height: 130%;
                margin: 0 0 18px;
                text-align: left;
            }

            h3 {
                color: #303133;
                display: block;

                font-size: 16px;
                font-weight: bold;
                line-height: 130%;
                margin: 16px 0 8px;
                text-align: left;
            }

            a {
                color: #009FE3;
                font-weight: normal;
                text-decoration: underline;
            }

            .address-el a {
                color: #303133;
                text-decoration: none;
            }
            /* end woo styles */

            * {
                font-family: 'MS Sans Serif','Helvetica Neue', Helvetica, Roboto, Arial, sans-serif;
            }

            .b-c-el-t {
                padding: 10px 35px;
            }

            .row-t {
                padding: 5px 25px 0 25px !important
            }

            .products-table table {
                border-collapse: separate;
            }

            .products-table tr {
                padding-bottom: 20px;
            }

            .white-color div {
                color: #ffffff !important;
            }

            .white-color {
                color: #ffffff !important;
            }

            .grey-color div {
                color: #303133 !important;
            }

            .grey-color {
                color: #303133 !important;
            }

            .footer {
                text-transform: uppercase !important;
            }

            .foot-column td {

                font-style: normal;
                font-weight: normal;
                font-size: 14px;
                line-height: 19px;
                color: #FFFFFF;
            }

            .foot-anc {
                text-decoration: none;
                color: #fff;
            }

            .body_content_inner {
                padding: 0 25px;
            }

            .soc-anc-bot img {
                height: 50px;
                display: inline-block;
            }

            .full-width-screen-price {
                overflow: hidden;
            }

            #body_content p {
                margin: 0 0 10px;
            }

            .soc-anc img {
                height: 34px;
                display: inline-block;
            }

            @media only screen and (max-width: 580px) {
                td.l-p-t-1 {
                    padding: 0 10px 20px 40px !important;
                }

                td.l-p-t-2 {
                    padding: 0 10px 0 40px !important;
                }
            }

            @media only screen and (max-width: 540px) {
                .foot-column td {
                    font-size: 12px;
                    line-height: 15px;
                }
                .b-c-el-t {
                    padding: 10px 25px!important;
                }
                .social-wrapper-bot.mj-column-px-400 {
                    width: 280px !important;
                    max-width: 280px !important;
                }
                #social-wrapper {
                    width: 220px !important;
                    max-width: 220px;
                }

                #bot-wr {
                    width: 280px!important;
                }

                .social-wrapper.mj-column-px-300 {
                    width: 220px !important;
                    max-width: 220px !important;
                }
                .soc-anc-bot img {
                    height: 38px;
                    display: inline-block;
                }
                table.mj-full-width-mobile { width: 100% !important; }
                td.mj-full-width-mobile { width: auto !important; }
            }

            @media only screen and (max-width: 510px) {
                td.foot-img-td {
                    padding: 0 0 20px 0 !important;
                }

                td.l-p-t-1.foot-img-td {
                    padding: 0 0px 20px 40px !important;
                }

                td.l-p-t-2.foot-img-td {
                    padding: 0 0px 0 40px !important;
                }

                img.foot-img {
                    width: 22px;
                    height: auto;
                }
            }

            @media only screen and (max-width: 480px) {
                .bottom-divider p, .foot-divider p {
                    width: 100% !important;
                }

                .b-s-text > div, .b-c-b-text div, .b-c-s div {
                    font-size: 16px !important;
                }

                .soc-anc img {
                    height: 30px;
                    display: inline-block;
                }

                .b-c-el-t {
                    padding: 10px 20px!important;
                }

                .mob-foot.mj-column-px-240 {
                    width: 240px !important;
                    max-width: 240px !important;
                }

                .mob-foot {
                    display: inline-block !important;
                }

                .foot-desk {
                    display: none !important;
                }
            }
            @media only screen and (max-width: 380px) {
                .b-c-el-t {
                    padding: 10px 13px!important;
                }
            }


        </style>


	</head>
	<body <?php echo is_rtl() ? 'rightmargin' : 'leftmargin'; ?>="0" marginwidth="0" topmargin="0" marginheight="0" offset="0">
		<div id="wrapper" dir="<?php echo is_rtl() ? 'rtl' : 'ltr'; ?>">
			<table border="0" cellpadding="0" cellspacing="0" height="100%" width="100%">
				<tr>
					<td align="center" valign="top">

						<table style="max-width: 600px" border="0" cellpadding="0" cellspacing="0" width="100%" id="template_container">


                            <tr>
								<td align="center" valign="top">
									<!-- Header -->


                                    <!--[if mso | IE]><table align="center" border="0" cellpadding="0" cellspacing="0" class="" style="width:600px;" width="600" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->

                                    <div  style="margin:0px auto;max-width:600px;">

                                        <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="width:100%;">
                                            <tbody>
                                            <tr>
                                                <td style="direction:ltr;font-size:0px;padding:0px;text-align:center;">
                                                    <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:600px;" ><![endif]-->

                                                    <div class="mj-column-per-100 mj-outlook-group-fix" style="background-color:#009FE3;font-size:0px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">

                                                        <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                                            <tbody>
                                                            <tr>
                                                                <td align="left" style="font-size:0px;padding:10px 25px;padding-top:20px;padding-bottom:0px;word-break:break-word;">

                                                                    <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse:collapse;border-spacing:0px;">
                                                                        <tbody>
                                                                        <tr>
                                                                            <td style="width:170px; padding: 10px 0 20px 0">
                                                                                <img alt="AS" height="auto" src="https://avior-swiss.com/wp-content/themes/avior_swiss/images/white-mail-logo.png" style="border:0;display:block;outline:none;text-decoration:none;height:auto;width:100%;font-size:13px;" width="133"/>
                                                                            </td>
                                                                        </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>

                                                            </tbody>
                                                        </table>

                                                    </div>

                                                    <!--[if mso | IE]></td></tr></table><![endif]-->
                                                </td>
                                            </tr>


                                            </tbody>
                                        </table>

                                    </div>


                                    <!--[if mso | IE]></td></tr></table><table align="center" border="0" cellpadding="0" cellspacing="0" class="" role="presentation" style="width:100%;" width="100%" ><tr><td style="line-height:0px;font-size:0px;mso-line-height-rule:exactly;"><![endif]-->


                                    <div style="margin:0px auto 20px auto;max-width:600px;">

                                        <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="width:100%;">
                                            <tbody>
                                            <tr>
                                                <td style="direction:ltr;font-size:0px;padding:0px;text-align:center;">
                                                    <!--[if mso | IE]><table role="presentation" border="0" cellpadding="0" cellspacing="0"><tr><td class="" style="vertical-align:top;width:100%;" ><![endif]-->

                                                    <div class="mj-column-per-100 mj-outlook-group-fix" style="font-size:0px;text-align:left;direction:ltr;display:inline-block;vertical-align:top;width:100%;">

                                                        <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:top;" width="100%">
                                                            <tbody>


                                                            <tr>
                                                                <td align="left" style="font-size:0px; padding: 35px 25px 0 25px; word-break:break-word;">
                                                                    <div>
                                                                        <h1 style="text-shadow: none!important;  font-size: 18px; font-weight: 600; line-height: 24px; text-align: left; color: #303133;">
                                                                            <?php echo $email_heading; ?>
                                                                        </h1>
                                                                    </div>
                                                                </td>
                                                            </tr>

                                                            </tbody>
                                                        </table>

                                                    </div>

                                                    <!--[if mso | IE]></td></tr></table><![endif]-->
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <!--[if mso | IE]></td></tr></table><![endif]-->
                                </td>
							</tr>
                            <!-- End Header -->

                            <tr>
								<td align="center" valign="top">
									<!-- Body -->
									<table border="0" cellpadding="0" cellspacing="0" width="100%" id="template_body">
										<tr>
											<td valign="top" id="body_content">
												<!-- Content -->
												<table border="0" cellpadding="20" cellspacing="0" width="100%">
													<tr>
														<td valign="top">
															<div class="body_content_inner">

