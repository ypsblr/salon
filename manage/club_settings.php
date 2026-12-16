<?php
include("inc/session.php");
include("inc/connect.php");
include("inc/lib.php");

if (!isset($_SESSION['admin_id'])) {
	header("Location: index.php");
	die();
}

include("inc/load_common_data.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_club_settings'])) {
	$values = array();
	foreach (club_config_keys() as $key) {
		if ($key === "display_contest_instead_of_salon")
			$values[$key] = (isset($_POST[$key]) && $_POST[$key] === "1") ? "1" : "0";
		else
			$values[$key] = isset($_POST[$key]) ? $_POST[$key] : "";
	}
	$config_saved = club_config_save($values);
	$logo_saved = true;
	if (isset($_FILES['club_logo']) && $_FILES['club_logo']['error'] !== UPLOAD_ERR_NO_FILE)
		$logo_saved = club_logo_save_upload($_FILES['club_logo']);
	$favicon_saved = true;
	if (isset($_FILES['site_favicon']) && $_FILES['site_favicon']['error'] !== UPLOAD_ERR_NO_FILE)
		$favicon_saved = site_favicon_save_upload($_FILES['site_favicon']);

	$errors = array();
	if (!$config_saved)
		$errors[] = "Could not write club.config. Check file permissions on the server.";
	if (!$logo_saved)
		$errors[] = "Could not upload the club logo. Use a PNG, JPEG, or GIF image (max size allowed by PHP).";
	if (!$favicon_saved)
		$errors[] = "Could not upload the favicon. Use a PNG, JPEG, GIF, or ICO file (max size allowed by PHP).";

	if ($errors)
		$_SESSION['err_msg'] = implode(" ", $errors);
	else {
		$parts = array();
		if ($config_saved)
			$parts[] = "Club settings saved.";
		if (isset($_FILES['club_logo']) && $_FILES['club_logo']['error'] !== UPLOAD_ERR_NO_FILE && $logo_saved)
			$parts[] = "Club logo updated.";
		if (isset($_FILES['site_favicon']) && $_FILES['site_favicon']['error'] !== UPLOAD_ERR_NO_FILE && $favicon_saved)
			$parts[] = "Site favicon updated.";
		if ($parts)
			$_SESSION['success_msg'] = implode(" ", $parts);
	}
	header("Location: club_settings.php");
	die();
}

$config = club_config();
?>
<!DOCTYPE html>
<html>
<head>
	<title><?php echo club_name_html(); ?> | Club Settings</title>
	<?php include "inc/header.php"; ?>
</head>
<body class="fixed-navbar fixed-sidebar">

	<div class="splash">
		<div class="color-line"></div>
		<div class="splash-title">
			<h1><?php echo club_short_name_html(); ?> SALON MANAGEMENT PANEL</h1>
			<p>Please Wait.</p>
			<div class="spinner">
				<div class="rect1"></div>
				<div class="rect2"></div>
				<div class="rect3"></div>
				<div class="rect4"></div>
				<div class="rect5"></div>
			</div>
		</div>
	</div>

<?php
	include "inc/master_topbar.php";
	include "inc/master_sidebar.php";
?>

	<div id="wrapper">
		<div class="normalheader transition animated fadeIn">
			<div class="hpanel">
				<div class="panel-body">
					<h3 class="font-light m-b-xs">Club Settings</h3>
					<p class="text-muted">Values are stored in <code>club.config</code> at the site root and apply across the salon application.</p>
				</div>
			</div>
		</div>

		<div class="content">
			<form role="form" method="post" action="club_settings.php" id="club_settings_form" enctype="multipart/form-data">
				<input type="hidden" name="save_club_settings" value="1">

				<div class="hpanel">
					<div class="panel-heading"><h4>Identity</h4></div>
					<div class="panel-body">
						<div class="row form-group">
							<div class="col-sm-6">
								<label for="club_name">Club name</label>
								<input type="text" class="form-control" name="club_name" id="club_name"
									value="<?php echo club_name_html(); ?>">
							</div>
							<div class="col-sm-6">
								<label for="club_short_name">Short name (abbreviation)</label>
								<input type="text" class="form-control" name="club_short_name" id="club_short_name"
									value="<?php echo club_short_name_html(); ?>">
							</div>
						</div>
						<div class="row form-group">
							<div class="col-sm-4">
								<label for="estd_date">Estd Date</label>
								<input type="date" class="form-control" name="estd_date" id="estd_date"
									value="<?php echo club_estd_date_html(); ?>">
								<p class="text-muted small">Used on the home page to show how many years the club has been established.</p>
							</div>
							<div class="col-sm-8">
								<label for="host_phone">Host Phone Number</label>
								<input type="text" class="form-control" name="host_phone" id="host_phone"
									value="<?php echo host_phone_html(); ?>"
									placeholder="+91-9513-YPS-BLR (+91-9513-977-257)">
								<p class="text-muted small">Shown in the site footer after “Phone:”.</p>
							</div>
						</div>
						<div class="row form-group">
							<div class="col-sm-6">
								<label for="club_logo">Club logo</label>
								<p class="text-muted small">Saved as <code>img/<?php echo club_logo_filename(); ?></code> and used across the site (navbar, emails, payment pages, etc.).</p>
								<?php if (club_logo_exists()) { ?>
									<p><img src="../<?php echo club_logo_web_path(); ?>?v=<?php echo (int) filemtime(club_logo_path()); ?>" alt="<?php echo club_name_html(); ?>" style="max-height: 120px; max-width: 100%; border: 1px solid #ddd; padding: 4px; background: #fff;"></p>
								<?php } else { ?>
									<p class="text-warning"><i class="fa fa-exclamation-triangle"></i> No logo file yet. Upload one below.</p>
								<?php } ?>
								<input type="file" class="form-control" name="club_logo" id="club_logo" accept=".png,.jpg,.jpeg,.gif,image/png,image/jpeg,image/gif">
							</div>
							<div class="col-sm-6">
								<label for="site_favicon">Site favicon</label>
								<p class="text-muted small">Saved as <code>img/favicon.png</code> (or <code>img/favicon.ico</code> if you upload an ICO). Used in browser tabs site-wide.</p>
								<?php
									$favicon_preview = "";
									if (is_file(__DIR__ . "/../img/favicon.ico"))
										$favicon_preview = "../img/favicon.ico?v=" . (int) filemtime(__DIR__ . "/../img/favicon.ico");
									elseif (site_favicon_exists())
										$favicon_preview = "../" . site_favicon_web_path() . site_favicon_version_suffix();
								?>
								<?php if ($favicon_preview !== "") { ?>
									<p><img src="<?php echo htmlspecialchars($favicon_preview, ENT_QUOTES, "UTF-8"); ?>" alt="Site favicon" style="width: 32px; height: 32px; border: 1px solid #ddd; padding: 2px; background: #fff;"></p>
								<?php } else { ?>
									<p class="text-warning"><i class="fa fa-exclamation-triangle"></i> No favicon uploaded yet. Browsers may show a generic icon until you upload one.</p>
								<?php } ?>
								<input type="file" class="form-control" name="site_favicon" id="site_favicon" accept=".png,.jpg,.jpeg,.gif,.ico,image/png,image/jpeg,image/gif,image/x-icon">
							</div>
						</div>
					</div>
				</div>

				<div class="hpanel">
					<div class="panel-heading"><h4>Websites</h4></div>
					<div class="panel-body">
						<div class="row form-group">
							<div class="col-sm-6">
								<label for="yps_website_without_www">Website (no www)</label>
								<input type="url" class="form-control" name="yps_website_without_www" id="yps_website_without_www"
									value="<?php echo yps_website_without_www_html(); ?>">
							</div>
							<div class="col-sm-6">
								<label for="yps_website_with_www">Website (with www)</label>
								<input type="url" class="form-control" name="yps_website_with_www" id="yps_website_with_www"
									value="<?php echo yps_website_with_www_html(); ?>">
							</div>
						</div>
						<div class="row form-group">
							<div class="col-sm-4">
								<label for="yps_website_link_label">Website link text (footer)</label>
								<input type="text" class="form-control" name="yps_website_link_label" id="yps_website_link_label"
									value="<?php echo yps_website_link_label_html(); ?>"
									placeholder="e.g. ypsbengaluru.com">
								<p class="text-muted small">Shown next to the globe icon in the site footer. Leave blank to use the host from “Website (no www)”.</p>
							</div>
							<div class="col-sm-4">
								<label for="facebook_url">Facebook page URL</label>
								<input type="url" class="form-control" name="facebook_url" id="facebook_url"
									value="<?php echo facebook_url_html(); ?>"
									placeholder="https://www.facebook.com/ypsbengaluru/">
							</div>
							<div class="col-sm-4">
								<label for="facebook_link_label">Facebook link text (footer)</label>
								<input type="text" class="form-control" name="facebook_link_label" id="facebook_link_label"
									value="<?php echo facebook_link_label_html(); ?>"
									placeholder="e.g. /ypsbengaluru">
							</div>
						</div>
						<div class="row form-group">
							<div class="col-sm-8">
								<label for="membership_join_url">Membership join URL (footer)</label>
								<input type="url" class="form-control" name="membership_join_url" id="membership_join_url"
									value="<?php echo membership_join_url_raw_html(); ?>"
									placeholder="https://www.ypsbengaluru.com/membership-join/">
								<p class="text-muted small">“Become a member” link in the footer. Can differ from Website (with www). Leave blank to use that website plus <code>/membership-join/</code>.</p>
							</div>
							<div class="col-sm-4">
								<label for="membership_join_label">Membership link text (footer)</label>
								<input type="text" class="form-control" name="membership_join_label" id="membership_join_label"
									value="<?php echo membership_join_label_raw_html(); ?>"
									placeholder="Become a Member of YPS">
								<p class="text-muted small">Leave blank for “Become a Member of” plus the club short name.</p>
							</div>
						</div>
					</div>
				</div>

				<div class="hpanel">
					<div class="panel-heading"><h4>Status page</h4></div>
					<div class="panel-body">
						<div class="row form-group">
							<div class="col-sm-12">
								<label for="status_pending_actions_help">“Pending actions” column help text</label>
								<textarea class="form-control" name="status_pending_actions_help" id="status_pending_actions_help" rows="6"><?php echo club_status_pending_actions_help_raw_html(); ?></textarea>
								<p class="text-muted small">Shown below the status table on <code>status.php</code>. HTML is allowed (e.g. <code>&lt;b&gt;</code>, <code>&lt;span class="text-danger"&gt;</code>). Placeholder: <code>{club_short_name}</code>. Leave blank to use the built-in default.</p>
							</div>
						</div>
					</div>
				</div>

				<div class="hpanel">
					<div class="panel-heading"><h4>Registration</h4></div>
					<div class="panel-body">
						<div class="row form-group">
							<div class="col-sm-6">
								<label for="fp_number_label">FP Number label</label>
								<input type="text" class="form-control" name="fp_number_label" id="fp_number_label"
									value="<?php echo fp_number_label_html(); ?>"
									placeholder="FP Number">
								<p class="text-muted small">Label for the profile-number field on signup, profile update, and the member page. Leave blank to use “FP Number”.</p>
							</div>
							<div class="col-sm-6">
								<label for="currency_symbol">Currency symbol</label>
								<input type="text" class="form-control" name="currency_symbol" id="currency_symbol"
									value="<?php echo currency_symbol_html(); ?>"
									placeholder="Rs."
									maxlength="16">
								<p class="text-muted small">Shown before money amounts on awards, sponsorship, and similar pages (e.g. <code>Rs.</code>, <code>$</code>, <code>€</code>). Leave blank to use <code>Rs.</code></p>
							</div>
						</div>
					</div>
				</div>

				<div class="hpanel">
					<div class="panel-heading"><h4>Salon</h4></div>
					<div class="panel-body">
						<div class="row form-group">
							<div class="col-sm-8">
								<label for="salon_website_url">Salon Website URL</label>
								<input type="url" class="form-control" name="salon_website_url" id="salon_website_url"
									value="<?php echo salon_website_url_html(); ?>"
									placeholder="https://salon.ypsbengaluru.in">
								<p class="text-muted small">Public URL of this salon contest site (e.g. Open Graph <code>og:url</code> in the page header).</p>
							</div>
						</div>
						<div class="row form-group">
							<div class="col-sm-8">
								<label for="salon_logo_url">Salon Logo URL</label>
								<input type="url" class="form-control" name="salon_logo_url" id="salon_logo_url"
									value="<?php echo salon_logo_url_raw_html(); ?>"
									placeholder="https://salon.ypsbengaluru.in/img/44NS2026.png">
								<p class="text-muted small">Share image for social meta tags (<code>og:image</code>, etc.). Leave blank to use Salon Website URL plus <code>/img/44NS2026.png</code>.</p>
							</div>
						</div>
						<div class="row form-group">
							<div class="col-sm-8">
								<label for="salon_title">Title</label>
								<input type="text" class="form-control" name="salon_title" id="salon_title"
									value="<?php echo salon_title_html(); ?>"
									placeholder="YPS National Salon 2026">
								<p class="text-muted small">Used for <code>og:title</code>, <code>og:site_name</code>, Twitter title, and related meta tags in the page header.</p>
							</div>
						</div>
						<div class="row form-group">
							<div class="col-sm-8">
								<label for="salon_description">Description</label>
								<input type="text" class="form-control" name="salon_description" id="salon_description"
									value="<?php echo salon_description_html(); ?>"
									placeholder="44th National Salon by YPS">
								<p class="text-muted small">Used for <code>og:description</code>, Twitter description, and related meta tags in the page header.</p>
							</div>
						</div>
						<div class="row form-group">
							<div class="col-sm-8">
								<div class="checkbox">
									<label for="display_contest_instead_of_salon">
										<input type="checkbox" name="display_contest_instead_of_salon" id="display_contest_instead_of_salon" value="1"
											<?php echo display_contest_instead_of_salon() ? "checked" : ""; ?>>
										Display Contest in place of Salon
									</label>
								</div>
								<p class="text-muted small">When enabled, public HTML labels that say Salon or SALON are shown as Contest or CONTEST on the member-facing site (not in manage, admin, or jury panel).</p>
							</div>
						</div>
					</div>
				</div>

				<div class="hpanel">
					<div class="panel-heading"><h4>About Host (Home Page)</h4></div>
					<div class="panel-body">
						<div class="row form-group">
							<div class="col-sm-12">
								<label for="home_about_host">Intro text on the home page</label>
								<textarea class="form-control" name="home_about_host" id="home_about_host" rows="8"><?php echo club_home_about_host_raw_html(); ?></textarea>
								<p class="text-muted small">HTML is allowed. Placeholders:
									<code>{club_name}</code>, <code>{club_short_name}</code>, <code>{estd_years}</code>,
									<code>{website_url}</code>, <code>{contest_name}</code> (current salon from the database).</p>
							</div>
						</div>
					</div>
				</div>

				<div class="hpanel">
					<div class="panel-heading"><h4>Footer “about” paragraph</h4></div>
					<div class="panel-body">
						<div class="row form-group">
							<div class="col-sm-12">
								<label for="footer_about">About text (right column of site footer)</label>
								<textarea class="form-control" name="footer_about" id="footer_about" rows="8"><?php echo club_footer_about_raw_html(); ?></textarea>
								<p class="text-muted small">HTML is allowed (e.g. <code>&lt;a class="white" ...&gt;</code>). Placeholders:
									<code>{website_url}</code>, <code>{club_name}</code>, <code>{club_short_name}</code>,
									<code>{city}</code> (from postal address), <code>{estd_year}</code> (from Estd Date).</p>
							</div>
						</div>
					</div>
				</div>

				<div class="hpanel">
					<div class="panel-heading"><h4>Email addresses</h4></div>
					<div class="panel-body">
						<div class="row form-group">
							<div class="col-sm-4">
								<label for="contact_email">Contact email</label>
								<input type="email" class="form-control" name="contact_email" id="contact_email"
									value="<?php echo contact_email_html(); ?>">
							</div>
							<div class="col-sm-4">
								<label for="salon_email">Salon email</label>
								<input type="email" class="form-control" name="salon_email" id="salon_email"
									value="<?php echo salon_email_html(); ?>">
							</div>
							<div class="col-sm-4">
								<label for="contest_email">Contest email</label>
								<input type="email" class="form-control" name="contest_email" id="contest_email"
									value="<?php echo contest_email_html(); ?>">
							</div>
						</div>
					</div>
				</div>

				<div class="hpanel">
					<div class="panel-heading"><h4>Primary contact</h4></div>
					<div class="panel-body">
						<div class="row form-group">
							<div class="col-sm-3">
								<label for="club_contact1_label">Label</label>
								<input type="text" class="form-control" name="club_contact1_label" id="club_contact1_label"
									value="<?php echo club_contact1_label_html(); ?>">
							</div>
							<div class="col-sm-5">
								<label for="club_contact1_name">Name / honors line</label>
								<input type="text" class="form-control" name="club_contact1_name" id="club_contact1_name"
									value="<?php echo club_contact1_name_html(); ?>">
							</div>
							<div class="col-sm-2">
								<label for="club_contact1_email">Email</label>
								<input type="email" class="form-control" name="club_contact1_email" id="club_contact1_email"
									value="<?php echo club_contact1_email_html(); ?>">
							</div>
							<div class="col-sm-2">
								<label for="club_contact1_phone">Phone</label>
								<input type="text" class="form-control" name="club_contact1_phone" id="club_contact1_phone"
									value="<?php echo club_contact1_phone_html(); ?>">
							</div>
						</div>
					</div>
				</div>

				<div class="hpanel">
					<div class="panel-heading"><h4>Secondary contact</h4></div>
					<div class="panel-body">
						<div class="row form-group">
							<div class="col-sm-3">
								<label for="club_contact2_label">Label</label>
								<input type="text" class="form-control" name="club_contact2_label" id="club_contact2_label"
									value="<?php echo club_contact2_label_html(); ?>">
							</div>
							<div class="col-sm-5">
								<label for="club_contact2_name">Name / honors line</label>
								<input type="text" class="form-control" name="club_contact2_name" id="club_contact2_name"
									value="<?php echo club_contact2_name_html(); ?>">
							</div>
							<div class="col-sm-2">
								<label for="club_contact2_email">Email</label>
								<input type="email" class="form-control" name="club_contact2_email" id="club_contact2_email"
									value="<?php echo club_contact2_email_html(); ?>">
							</div>
							<div class="col-sm-2">
								<label for="club_contact2_phone">Phone</label>
								<input type="text" class="form-control" name="club_contact2_phone" id="club_contact2_phone"
									value="<?php echo club_contact2_phone_html(); ?>">
							</div>
						</div>
					</div>
				</div>

				<div class="hpanel">
					<div class="panel-heading"><h4>Postal address</h4></div>
					<div class="panel-body">
						<div class="row form-group">
							<div class="col-sm-6">
								<label for="address_line1">Address line 1</label>
								<input type="text" class="form-control" name="address_line1" id="address_line1"
									value="<?php echo address_line1_html(); ?>">
							</div>
							<div class="col-sm-6">
								<label for="address_line2">Address line 2</label>
								<input type="text" class="form-control" name="address_line2" id="address_line2"
									value="<?php echo address_line2_html(); ?>">
							</div>
						</div>
						<div class="row form-group">
							<div class="col-sm-3">
								<label for="city">City</label>
								<input type="text" class="form-control" name="city" id="city"
									value="<?php echo city_html(); ?>">
							</div>
							<div class="col-sm-3">
								<label for="state">State</label>
								<input type="text" class="form-control" name="state" id="state"
									value="<?php echo state_html(); ?>">
							</div>
							<div class="col-sm-3">
								<label for="country">Country</label>
								<input type="text" class="form-control" name="country" id="country"
									value="<?php echo country_html(); ?>">
							</div>
							<div class="col-sm-3">
								<label for="pincode">Pincode</label>
								<input type="text" class="form-control" name="pincode" id="pincode"
									value="<?php echo pincode_html(); ?>">
							</div>
						</div>
						<div class="row form-group">
							<div class="col-sm-12">
								<label for="google_maps_embed_url">Google Maps embed URL (Contact Us page)</label>
								<input type="url" class="form-control" name="google_maps_embed_url" id="google_maps_embed_url"
									value="<?php echo google_maps_embed_url_html(); ?>"
									placeholder="https://www.google.com/maps/embed?pb=...">
								<p class="text-muted small">In Google Maps: Share → Embed a map → copy the <code>src</code> URL from the iframe (starts with <code>https://www.google.com/maps/embed</code>). Leave blank to hide the map on Contact Us.</p>
							</div>
						</div>
					</div>
				</div>

				<div class="row form-group">
					<div class="col-sm-12">
						<button type="submit" class="btn btn-primary pull-right"><i class="fa fa-save"></i> Save settings</button>
					</div>
				</div>
			</form>
		</div>
	</div>

<?php include "inc/footer.php"; ?>

</body>
</html>
