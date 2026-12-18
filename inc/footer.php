<?php
include_once(__DIR__ . "/club.php");
    //$soc_title=urlencode('Share On Facebook');
    //$soc_url=urlencode('http://salon.ypsbengaluru.in/social-buttons-jquery-popup-dialog.php');
    //$soc_summary=urlencode('34th YPS All India Digital Salon Of Photography 2016');
    //$soc_image=urlencode('http://salon.ypsbengaluru.in/img/share_logo.jpg');
?>
<style type="text/css">
.white{
color:#fff !important;
}
</style>
<footer class="footer-dark">
	<div class="container">
		<div class="row">
			<!-- Contact Us -->
			<div class="col-sm-6">
				<h3 class="text-color white"><span class="border-color">Contacts</span></h3>
				<div class="content">
					<p>
						<b><u><?php echo club_contact1_label_html(); ?></u></b>: <?php echo club_contact1_name_html(); ?> | <?php echo club_contact1_email_html(); ?><br>
						<b><u><?php echo club_contact2_label_html(); ?></u></b>: <?php echo club_contact2_name_html(); ?> | <?php echo club_contact2_email_html(); ?><br><br>
						<!-- <strong><?php echo club_name_html(); ?> Bengaluru</strong><br/> -->
						<strong><?php echo club_name_html(); ?></strong><br/>
						<?php echo address_line1_html(); ?><br/>
						<?php if (address_line2() !== "") { echo address_line2_html() . "<br/>"; } ?>
						<?php echo city_html(); ?>, <?php echo state_html(); ?>,<br/>
                        <?php echo country_html(); ?> - <?php echo pincode_html(); ?>.<br/>
						Email: <a href="mailto:<?php echo salon_email_html(); ?>" class="white"><?php echo salon_email_html(); ?></a><br/>
						<?php if (trim(host_phone()) !== "") { ?>
						    Phone: <?php echo host_phone_html(); ?><br/>
						<?php } ?>
						<br>
						<a href="<?php echo yps_website_without_www_html(); ?>" target="_blank"  class="white"><i class="fa fa-globe"></i> <?php echo yps_website_link_label_html(); ?></a><br/>
						<a href="<?php echo facebook_url_html(); ?>" target="_blank" class="white"><i class="fa fa-facebook-square"></i> <?php echo facebook_link_label_html(); ?></a><br/>
						<a href="<?php echo membership_join_url_html(); ?>" target="_blank" class="white"><i class="fa fa-globe"></i> <?php echo membership_join_label_html(); ?></a>
					</p>
				</div>
				<div class="content social">
					<div class="clearfix"></div>
				</div>
			</div>
			<!-- Subscribe -->
			<div class="col-sm-6">
				<a href="<?php echo yps_website_without_www_html(); ?>" target="_blank"><h3 class="text-color white"><span><?php echo club_name_html(); ?></span></h3></a>
				<div class="content footer-about">
					<div><?php echo club_footer_about_html(); ?></div>
				</div>
			</div>
        </div>
        <div class="row">
			<div class="col-sm-12">
				<hr>
			</div>
        </div>
        <!-- Copyrights -->
        <div class="row footer-copyright">
			<div class="col-sm-12">
				<p class="white" style="margin-bottom: 0;">
					<!-- &copy; <?php echo club_short_name_html(); ?> <?php echo date('Y'); ?>. <a href="term_condition.php" target="_blank" class="white">Terms &amp; Conditions</a>
					| Designed &amp; Developed by <?php echo club_short_name_html(); ?> <?php echo city_html(); ?> in consultation with <a href="http://www.imcanny.com/" target="_blank" class="white">www.imcanny.com</a> -->
                    &copy; YPS 2026. Terms & Conditions | Designed & Developed by Youth Photographic Society
                </p>
			</div>
        </div>
	</div>
</footer> <!-- Style Toggle -->
