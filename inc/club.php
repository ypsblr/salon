<?php
if (!function_exists("club_config")) {
	function club_config_path() {
		return __DIR__ . "/../club.config";
	}

	function club_config_keys() {
		return array(
			"club_name",
			"club_short_name",
			"estd_date",
			"host_phone",
			"yps_website_without_www",
			"yps_website_with_www",
			"yps_website_link_label",
			"facebook_url",
			"facebook_link_label",
			"membership_join_url",
			"membership_join_label",
			"salon_website_url",
			"salon_logo_url",
			"salon_title",
			"salon_description",
			"contact_email",
			"salon_email",
			"contest_email",
			"club_contact1_label",
			"club_contact1_name",
			"club_contact1_email",
			"club_contact1_phone",
			"club_contact2_label",
			"club_contact2_name",
			"club_contact2_email",
			"club_contact2_phone",
			"address_line1",
			"address_line2",
			"city",
			"state",
			"country",
			"pincode",
			"google_maps_embed_url",
			"footer_about",
			"home_about_host",
			"fp_number_label",
			"currency_symbol",
			"status_pending_actions_help",
			"display_contest_instead_of_salon",
		);
	}

	function club_config_ini_line($key, $value) {
		if ($value === "")
			return $key . " = ";
		if ($key === "footer_about" || $key === "home_about_host" || $key === "status_pending_actions_help")
			$value = preg_replace('/\s+/u', ' ', trim(str_replace(array("\r\n", "\r", "\n"), " ", $value)));
		$escaped = str_replace(array("\\", "\""), array("\\\\", "\\\""), $value);
		return $key . ' = "' . $escaped . '"';
	}

	function club_config_save($values) {
		$lines = array(
			"; Club identity for the salon application.",
			"; Change club_name here when this system is used by another club.",
			"",
		);
		foreach (club_config_keys() as $key) {
			$val = isset($values[$key]) ? $values[$key] : "";
			$lines[] = club_config_ini_line($key, trim($val));
		}
		$path = club_config_path();
		$written = file_put_contents($path, implode("\n", $lines) . "\n", LOCK_EX);
		return $written !== false;
	}

	function display_contest_instead_of_salon() {
		$v = strtolower(trim((string) club_config("display_contest_instead_of_salon")));
		return $v === "1" || $v === "true" || $v === "yes" || $v === "on";
	}

	/** Replace Salon/SALON (and plurals) in user-visible HTML text when the club setting is enabled. */
	function club_contest_label($text) {
		if (!display_contest_instead_of_salon() || $text === "")
			return $text;
		$text = preg_replace("/\bSALONS\b/u", "CONTESTS", $text);
		$text = preg_replace("/\bSALON\b/u", "CONTEST", $text);
		$text = preg_replace("/\bSalons\b/u", "Contests", $text);
		$text = preg_replace("/\bSalon\b/u", "Contest", $text);
		$text = preg_replace("/\bsalon\b/u", "contest", $text);
		return $text;
	}

	function club_contest_label_html($text) {
		return htmlspecialchars(club_contest_label($text), ENT_QUOTES, "UTF-8");
	}

	function club_config($key = null) {
		static $config = null;
		static $config_mtime = null;
		$path = club_config_path();
		$mtime = is_file($path) ? filemtime($path) : 0;
		if ($config === null || $config_mtime !== $mtime) {
			$parsed = parse_ini_file($path);
			$config = is_array($parsed) ? $parsed : array();
			if (empty($config["club_name"]))
				$config["club_name"] = "Youth Photographic Society";
			$config_mtime = $mtime;
		}
		if ($key === null)
			return $config;
		return isset($config[$key]) ? $config[$key] : "";
	}

	function club_name() {
		return club_config("club_name");
	}

	function club_name_html() {
		return htmlspecialchars(club_name(), ENT_QUOTES, "UTF-8");
	}

	function club_name_upper_html() {
		return htmlspecialchars(strtoupper(club_name()), ENT_QUOTES, "UTF-8");
	}

	function club_short_name() {
		$name = club_config("club_short_name");
		if ($name === "")
			$name = "YPS";
		return $name;
	}

	/** True when the active contest has is_yps_salon set (see inc/get_contest.php). */
	function contest_is_yps_salon() {
		global $ypsSalon;
		return !empty($ypsSalon) && (int) $ypsSalon === 1;
	}

	function club_short_name_html() {
		return htmlspecialchars(club_short_name(), ENT_QUOTES, "UTF-8");
	}

	function club_estd_date() {
		$date = club_config("estd_date");
		if ($date === "")
			$date = "1971-09-01";
		return $date;
	}

	function club_estd_date_html() {
		return htmlspecialchars(club_estd_date(), ENT_QUOTES, "UTF-8");
	}

	function fp_number_label() {
		$label = club_config("fp_number_label");
		if ($label === "")
			$label = "FP Number";
		return $label;
	}

	function fp_number_label_html() {
		return htmlspecialchars(fp_number_label(), ENT_QUOTES, "UTF-8");
	}

	function currency_symbol() {
		$symbol = club_config("currency_symbol");
		if ($symbol === "")
			$symbol = "Rs.";
		return $symbol;
	}

	function currency_symbol_html() {
		return htmlspecialchars(currency_symbol(), ENT_QUOTES, "UTF-8");
	}

	function club_status_pending_actions_help_default() {
		return "<b><span class='text-danger'>PENDING ACTIONS</span></b> - Pictures uploaded are reviewed by {club_short_name} Review team "
			. "to help the participants submit qualifying pictures. If the review team identifies any compliance issues or "
			. "opportunities for improvement with the pictures uploaded, an email notification is generated to the "
			. "participant. If the participant does not address the issue by replacing the picture / title, the picture may "
			. "get rejected during the judging. If this column shows &quot;YES&quot;, it means that emails have been sent to "
			. "the participant notifying corrective actions required. Please check your emails. Please write to us if you need "
			. "any assistance.";
	}

	function club_status_pending_actions_help_raw() {
		$text = club_config("status_pending_actions_help");
		if ($text === "")
			$text = club_status_pending_actions_help_default();
		return $text;
	}

	function club_status_pending_actions_help_raw_html() {
		return htmlspecialchars(club_status_pending_actions_help_raw(), ENT_QUOTES, "UTF-8");
	}

	function club_status_pending_actions_help_html() {
		$tpl = club_status_pending_actions_help_raw();
		$map = array(
			"{club_short_name}" => club_short_name_html(),
		);
		return club_contest_label(str_replace(array_keys($map), array_values($map), $tpl));
	}

	/** Years since establishment (DateInterval from estd date to today). */
	function club_age() {
		$estd = date_create(club_estd_date());
		if ($estd === false)
			$estd = date_create("1971-09-01");
		return date_diff($estd, date_create());
	}

	function host_phone() {
		$phone = club_config("host_phone");
		// if ($phone === "")
		// 	$phone = "+91-9513-YPS-BLR (+91-9513-977-257)";
		return $phone;
	}

	function host_phone_html() {
		return htmlspecialchars(host_phone(), ENT_QUOTES, "UTF-8");
	}

	function yps_website_without_www() {
		$url = club_config("yps_website_without_www");
		if ($url === "")
			$url = "https://ypsbengaluru.com";
		return rtrim($url, "/");
	}

	function yps_website_with_www() {
		$url = club_config("yps_website_with_www");
		if ($url === "")
			$url = "https://www.ypsbengaluru.com";
		return rtrim($url, "/");
	}

	function yps_website_without_www_html() {
		return htmlspecialchars(yps_website_without_www(), ENT_QUOTES, "UTF-8");
	}

	function yps_website_with_www_html() {
		return htmlspecialchars(yps_website_with_www(), ENT_QUOTES, "UTF-8");
	}

	function yps_website_link_label() {
		$label = club_config("yps_website_link_label");
		if ($label !== "")
			return $label;
		$host = parse_url(yps_website_without_www(), PHP_URL_HOST);
		if ($host !== false && $host !== null && $host !== "")
			return $host;
		return "ypsbengaluru.com";
	}

	function yps_website_link_label_html() {
		return htmlspecialchars(yps_website_link_label(), ENT_QUOTES, "UTF-8");
	}

	function facebook_url() {
		$url = club_config("facebook_url");
		if ($url === "")
			$url = "https://www.facebook.com/ypsbengaluru/";
		return $url;
	}

	function facebook_url_html() {
		return htmlspecialchars(facebook_url(), ENT_QUOTES, "UTF-8");
	}

	function facebook_link_label() {
		$label = club_config("facebook_link_label");
		if ($label === "")
			$label = "/ypsbengaluru";
		return $label;
	}

	function facebook_link_label_html() {
		return htmlspecialchars(facebook_link_label(), ENT_QUOTES, "UTF-8");
	}

	function membership_join_url_raw() {
		return club_config("membership_join_url");
	}

	function membership_join_url_raw_html() {
		return htmlspecialchars(membership_join_url_raw(), ENT_QUOTES, "UTF-8");
	}

	function membership_join_url() {
		$url = membership_join_url_raw();
		if ($url === "")
			$url = yps_website_with_www() . "/membership-join/";
		return $url;
	}

	function membership_join_url_html() {
		return htmlspecialchars(membership_join_url(), ENT_QUOTES, "UTF-8");
	}

	function membership_join_label_raw() {
		return club_config("membership_join_label");
	}

	function membership_join_label_raw_html() {
		return htmlspecialchars(membership_join_label_raw(), ENT_QUOTES, "UTF-8");
	}

	function membership_join_label() {
		$label = membership_join_label_raw();
		if ($label === "")
			$label = "Become a Member of " . club_short_name();
		return $label;
	}

	function membership_join_label_html() {
		return htmlspecialchars(membership_join_label(), ENT_QUOTES, "UTF-8");
	}

	function salon_website_url() {
		$url = club_config("salon_website_url");
		if ($url === "")
			$url = "https://salon.ypsbengaluru.in";
		return rtrim($url, "/");
	}

	function salon_website_url_html() {
		return htmlspecialchars(salon_website_url(), ENT_QUOTES, "UTF-8");
	}

	function salon_logo_url_raw() {
		return club_config("salon_logo_url");
	}

	function salon_logo_url_raw_html() {
		return htmlspecialchars(salon_logo_url_raw(), ENT_QUOTES, "UTF-8");
	}

	function salon_logo_url() {
		$url = salon_logo_url_raw();
		if ($url === "")
			$url = salon_website_url() . "/img/44NS2026.png";
		return $url;
	}

	function salon_logo_url_html() {
		return htmlspecialchars(salon_logo_url(), ENT_QUOTES, "UTF-8");
	}

	function salon_title() {
		$title = club_config("salon_title");
		if ($title === "")
			$title = club_short_name() . " National Salon 2026";
		return $title;
	}

	function salon_title_html() {
		return htmlspecialchars(salon_title(), ENT_QUOTES, "UTF-8");
	}

	function salon_title_display_html() {
		return htmlspecialchars(club_contest_label(salon_title()), ENT_QUOTES, "UTF-8");
	}

	function salon_description() {
		$desc = club_config("salon_description");
		if ($desc === "")
			$desc = "44th National Salon by " . club_short_name();
		return $desc;
	}

	function salon_description_html() {
		return htmlspecialchars(salon_description(), ENT_QUOTES, "UTF-8");
	}

	function salon_description_display_html() {
		return htmlspecialchars(club_contest_label(salon_description()), ENT_QUOTES, "UTF-8");
	}

	function club_footer_about_default() {
		return '<a href="{website_url}" target="_blank" class="white">{club_name} ({club_short_name}) {city}</a>, '
			. 'the hosts for this contest, is a not-for-profit organization started in {estd_year} to further the Art of Photography. '
			. 'With over 600 members, {club_short_name} is among the largest Photography Clubs in India and also boasts of hosting 50 National and '
			. 'International Salons. It has been nurtured by doyens of Indian Photography like Late Mr. T N A Perumal, '
			. 'Late Mr. E Hanumantha Rao and Late Mr. C Rajagopal. The club conducts regular slide-shows on every first and '
			. 'third Saturday of the month, alongside exhibitions and workshops, for the benefit of its members.';
	}

	function club_footer_about_raw() {
		$text = club_config("footer_about");
		if ($text === "")
			$text = club_footer_about_default();
		return $text;
	}

	function club_footer_about_raw_html() {
		return htmlspecialchars(club_footer_about_raw(), ENT_QUOTES, "UTF-8");
	}

	function club_footer_about_html() {
		$tpl = club_footer_about_raw();
		$estd_year = substr(club_estd_date(), 0, 4);
		$city_name = city();
		if ($city_name === "")
			$city_name = "Bengaluru";
		$map = array(
			"{website_url}" => yps_website_without_www_html(),
			"{club_name}" => club_name_html(),
			"{club_short_name}" => club_short_name_html(),
			"{city}" => htmlspecialchars($city_name, ENT_QUOTES, "UTF-8"),
			"{estd_year}" => htmlspecialchars($estd_year, ENT_QUOTES, "UTF-8"),
		);
		return club_contest_label(str_replace(array_keys($map), array_values($map), $tpl));
	}

	function club_home_about_host_default() {
		return '<b>{club_name}</b> ({club_short_name}) is one of the oldest photo clubs in India with {estd_years} '
			. 'successful years behind it. Over the last few years, {club_short_name} has gone through a digital transformation modernizing its services. '
			. 'Visit <a href="{website_url}" target="_blank">{club_short_name} Website</a> to know more. We are pleased to welcome you '
			. 'to <b>{contest_name}</b>. Find more details of the salon below. We aim to make your participation experience seamless '
			. 'and memorable.';
	}

	function club_home_about_host_raw() {
		$text = club_config("home_about_host");
		if ($text === "")
			$text = club_home_about_host_default();
		return $text;
	}

	function club_home_about_host_raw_html() {
		return htmlspecialchars(club_home_about_host_raw(), ENT_QUOTES, "UTF-8");
	}

	function club_home_about_host_html($contest_name = "") {
		$tpl = club_home_about_host_raw();
		$years = club_age()->format("%y");
		$map = array(
			"{website_url}" => yps_website_without_www_html(),
			"{club_name}" => club_name_html(),
			"{club_short_name}" => club_short_name_html(),
			"{estd_years}" => htmlspecialchars($years, ENT_QUOTES, "UTF-8"),
			"{contest_name}" => htmlspecialchars($contest_name, ENT_QUOTES, "UTF-8"),
		);
		return club_contest_label(str_replace(array_keys($map), array_values($map), $tpl));
	}

	function contact_email() {
		$email = club_config("contact_email");
		if ($email === "")
			$email = "contactus@ypsbengaluru.com";
		return $email;
	}

	function contact_email_html() {
		return htmlspecialchars(contact_email(), ENT_QUOTES, "UTF-8");
	}

	function salon_email() {
		$email = club_config("salon_email");
		if ($email === "")
			$email = "salon@ypsbengaluru.in";
		return $email;
	}

	function salon_email_html() {
		return htmlspecialchars(salon_email(), ENT_QUOTES, "UTF-8");
	}

	function contest_email() {
		$email = club_config("contest_email");
		if ($email === "")
			$email = "contest@ypsbengaluru.com";
		return $email;
	}

	function contest_email_html() {
		return htmlspecialchars(contest_email(), ENT_QUOTES, "UTF-8");
	}

	function club_contact1_label() {
		return club_config("club_contact1_label");
	}

	function club_contact1_label_html() {
		return htmlspecialchars(club_contact1_label(), ENT_QUOTES, "UTF-8");
	}
	
	function club_contact1_name() {
		return club_config("club_contact1_name");
	}

	function club_contact1_name_html() {
		return htmlspecialchars(club_contact1_name(), ENT_QUOTES, "UTF-8");
	}
	
	
	function club_contact1_email() {
		return club_config("club_contact1_email");
	}

	function club_contact1_email_html() {
		return htmlspecialchars(club_contact1_email(), ENT_QUOTES, "UTF-8");
	}
	
	
	function club_contact1_phone() {
		return club_config("club_contact1_phone");
	}

	function club_contact1_phone_html() {
		return htmlspecialchars(club_contact1_phone(), ENT_QUOTES, "UTF-8");
	}
	
	
	function club_contact2_label() {
		return club_config("club_contact2_label");
	}

	function club_contact2_label_html() {
		return htmlspecialchars(club_contact2_label(), ENT_QUOTES, "UTF-8");
	}
	
	
	function club_contact2_name() {
		return club_config("club_contact2_name");
	}

	function club_contact2_name_html() {
		return htmlspecialchars(club_contact2_name(), ENT_QUOTES, "UTF-8");
	}
	
	
	function club_contact2_email() {
		return club_config("club_contact2_email");
	}

	function club_contact2_email_html() {
		return htmlspecialchars(club_contact2_email(), ENT_QUOTES, "UTF-8");
	}

	function club_contact2_phone() {
		return club_config("club_contact2_phone");
	}

	function club_contact2_phone_html() {
		return htmlspecialchars(club_contact2_phone(), ENT_QUOTES, "UTF-8");
	}
	
	
	function address_line1() {
		return club_config("address_line1");
	}

	function address_line1_html() {
		return htmlspecialchars(address_line1(), ENT_QUOTES, "UTF-8");
	}
	
	
	function address_line2() {
		return club_config("address_line2");
	}

	function address_line2_html() {
		return htmlspecialchars(address_line2(), ENT_QUOTES, "UTF-8");
	}
	
	
	function city() {
		return club_config("city");
	}

	function city_html() {
		return htmlspecialchars(city(), ENT_QUOTES, "UTF-8");
	}
	
	
	function state() {
		return club_config("state");
	}

	function state_html() {
		return htmlspecialchars(state(), ENT_QUOTES, "UTF-8");
	}
	
	
	function country() {
		return club_config("country");
	}

	function country_html() {
		return htmlspecialchars(country(), ENT_QUOTES, "UTF-8");
	}
	
	
	function pincode() {
		return club_config("pincode");
	}

	function pincode_html() {
		return htmlspecialchars(pincode(), ENT_QUOTES, "UTF-8");
	}

	function google_maps_embed_url() {
		return trim(club_config("google_maps_embed_url"));
	}

	function google_maps_embed_url_html() {
		return htmlspecialchars(google_maps_embed_url(), ENT_QUOTES, "UTF-8");
	}

	/** Sanitized embed URL for iframe src (https Google Maps embed only). */
	function google_maps_embed_src() {
		$url = google_maps_embed_url();
		if ($url === "")
			return "";
		$parsed = parse_url($url);
		if (! is_array($parsed) || empty($parsed["host"]))
			return "";
		$host = strtolower($parsed["host"]);
		if ($host !== "www.google.com" && $host !== "google.com" && $host !== "maps.google.com")
			return "";
		if (empty($parsed["path"]) || strpos($parsed["path"], "/maps/embed") !== 0)
			return "";
		if (! empty($parsed["scheme"]) && strtolower($parsed["scheme"]) !== "https")
			return "";
		return $url;
	}

	function google_maps_embed_src_html() {
		return htmlspecialchars(google_maps_embed_src(), ENT_QUOTES, "UTF-8");
	}

	function club_logo_filename() {
		return "ypsLogo.png";
	}

	function club_logo_path() {
		return __DIR__ . "/../img/" . club_logo_filename();
	}

	function club_logo_exists() {
		return is_file(club_logo_path());
	}

	function club_logo_web_path() {
		return "img/" . club_logo_filename();
	}

	function club_logo_version_suffix() {
		if (!club_logo_exists())
			return "";
		return "?v=" . (int) filemtime(club_logo_path());
	}

	function club_logo_url_root() {
		return "/" . club_logo_web_path();
	}

	/** Site-root path for &lt;img src&gt; (e.g. /img/ypsLogo.png?v=…). */
	function club_logo_src() {
		return club_logo_url_root() . club_logo_version_suffix();
	}

	function club_logo_src_html() {
		return htmlspecialchars(club_logo_src(), ENT_QUOTES, "UTF-8");
	}

	/** Absolute URL for payment gateways, PDF builders, etc. */
	function club_logo_url() {
		if (!function_exists("http_method"))
			return club_logo_src();
		return http_method() . $_SERVER["SERVER_NAME"] . club_logo_src();
	}

	function club_logo_url_html() {
		return htmlspecialchars(club_logo_url(), ENT_QUOTES, "UTF-8");
	}

	/** Mail/HTML template token replacements for club logo. */
	function club_logo_mail_pairs() {
		return array("club-logo-url" => club_logo_url());
	}

	/**
	 * Save uploaded club logo to img/ypsLogo.png (used site-wide).
	 * Accepts PNG, JPEG, or GIF; non-PNG formats are converted when GD is available.
	 *
	 * @param array $file One entry from $_FILES
	 * @return true on success, false on failure; true if no file was uploaded
	 */
	function site_favicon_filename() {
		return "favicon.png";
	}

	function site_favicon_path() {
		return __DIR__ . "/../img/" . site_favicon_filename();
	}

	function site_favicon_exists() {
		return is_file(site_favicon_path());
	}

	function site_favicon_web_path() {
		return "img/" . site_favicon_filename();
	}

	function site_favicon_version_suffix() {
		if (!site_favicon_exists())
			return "";
		return "?v=" . (int) filemtime(site_favicon_path());
	}

	function site_favicon_url_root() {
		return "/" . site_favicon_web_path();
	}

	function site_favicon_src() {
		return site_favicon_url_root() . site_favicon_version_suffix();
	}

	function site_favicon_src_html() {
		return htmlspecialchars(site_favicon_src(), ENT_QUOTES, "UTF-8");
	}

	/**
	 * Save uploaded site favicon to img/favicon.png.
	 * Accepts PNG, JPEG, or GIF; non-PNG formats are converted when GD is available.
	 *
	 * @param array $file One entry from $_FILES
	 * @return true on success, false on failure; true if no file was uploaded
	 */
	function site_favicon_save_upload($file) {
		if (!isset($file["error"]) || $file["error"] === UPLOAD_ERR_NO_FILE)
			return true;
		if ($file["error"] !== UPLOAD_ERR_OK)
			return false;
		if (!is_uploaded_file($file["tmp_name"]))
			return false;

		$img_dir = __DIR__ . "/../img";
		if (!is_dir($img_dir) && !@mkdir($img_dir, 0775, true))
			return false;

		$name = isset($file["name"]) ? strtolower($file["name"]) : "";
		if (preg_match('/\.ico$/', $name)) {
			$dest = $img_dir . "/favicon.ico";
			if (@move_uploaded_file($file["tmp_name"], $dest)) {
				if (is_file(site_favicon_path()))
					@unlink(site_favicon_path());
				return true;
			}
			return false;
		}

		$info = @getimagesize($file["tmp_name"]);
		if ($info === false)
			return false;

		$dest = site_favicon_path();
		$type = $info[2];

		if (is_file($img_dir . "/favicon.ico"))
			@unlink($img_dir . "/favicon.ico");

		if ($type === IMAGETYPE_PNG)
			return move_uploaded_file($file["tmp_name"], $dest);

		if (!function_exists("imagepng"))
			return false;

		$src = null;
		if ($type === IMAGETYPE_JPEG && function_exists("imagecreatefromjpeg"))
			$src = @imagecreatefromjpeg($file["tmp_name"]);
		elseif ($type === IMAGETYPE_GIF && function_exists("imagecreatefromgif"))
			$src = @imagecreatefromgif($file["tmp_name"]);
		if ($src === false || $src === null)
			return false;

		imagealphablending($src, false);
		imagesavealpha($src, true);
		$ok = imagepng($src, $dest);
		imagedestroy($src);
		return $ok;
	}

	/** Path for &lt;link rel="icon"&gt; (prefers img/favicon.ico if present). */
	function site_favicon_link_href() {
		$ico = __DIR__ . "/../img/favicon.ico";
		if (is_file($ico))
			return "/img/favicon.ico?v=" . (int) filemtime($ico);
		return site_favicon_src();
	}

	function site_favicon_link_href_html() {
		return htmlspecialchars(site_favicon_link_href(), ENT_QUOTES, "UTF-8");
	}

	function site_favicon_link_type() {
		$ico = __DIR__ . "/../img/favicon.ico";
		if (is_file($ico))
			return "image/x-icon";
		return "image/png";
	}

	function site_favicon_link_type_html() {
		return htmlspecialchars(site_favicon_link_type(), ENT_QUOTES, "UTF-8");
	}

	function club_logo_save_upload($file) {
		if (!isset($file["error"]) || $file["error"] === UPLOAD_ERR_NO_FILE)
			return true;
		if ($file["error"] !== UPLOAD_ERR_OK)
			return false;
		if (!is_uploaded_file($file["tmp_name"]))
			return false;

		$info = @getimagesize($file["tmp_name"]);
		if ($info === false)
			return false;

		$img_dir = __DIR__ . "/../img";
		if (!is_dir($img_dir))
			return false;

		$dest = club_logo_path();
		$type = $info[2];

		if ($type === IMAGETYPE_PNG)
			return move_uploaded_file($file["tmp_name"], $dest);

		if (!function_exists("imagepng"))
			return false;

		$src = null;
		if ($type === IMAGETYPE_JPEG && function_exists("imagecreatefromjpeg"))
			$src = @imagecreatefromjpeg($file["tmp_name"]);
		elseif ($type === IMAGETYPE_GIF && function_exists("imagecreatefromgif"))
			$src = @imagecreatefromgif($file["tmp_name"]);
		if ($src === false || $src === null)
			return false;

		imagealphablending($src, false);
		imagesavealpha($src, true);
		$ok = imagepng($src, $dest);
		imagedestroy($src);
		return $ok;
	}

	function salon_logo_filename() {
		return "salon_logo.jpg";
	}

	function salon_logo_yearmonth_valid($yearmonth) {
		$ym = (string) $yearmonth;
		return preg_match('/^\d{6}$/', $ym) === 1;
	}

	function salon_logo_dir($yearmonth) {
		return __DIR__ . "/../salons/" . $yearmonth . "/img";
	}

	function salon_logo_path($yearmonth) {
		return salon_logo_dir($yearmonth) . "/" . salon_logo_filename();
	}

	function salon_logo_exists($yearmonth) {
		if (!salon_logo_yearmonth_valid($yearmonth))
			return false;
		return is_file(salon_logo_path($yearmonth));
	}

	function salon_logo_web_path($yearmonth) {
		return "salons/" . $yearmonth . "/img/" . salon_logo_filename();
	}

	function salon_logo_url_root($yearmonth) {
		return "/" . salon_logo_web_path($yearmonth);
	}

	function salon_logo_version_suffix($yearmonth) {
		if (!salon_logo_exists($yearmonth))
			return "";
		return "?v=" . (int) filemtime(salon_logo_path($yearmonth));
	}

	/** Site-root path for &lt;img src&gt; (e.g. /salons/202208/img/salon_logo.jpg?v=…). */
	function salon_logo_src($yearmonth) {
		return salon_logo_url_root($yearmonth) . salon_logo_version_suffix($yearmonth);
	}

	function salon_logo_src_html($yearmonth) {
		return htmlspecialchars(salon_logo_src($yearmonth), ENT_QUOTES, "UTF-8");
	}

	/** Relative path from manage/ for preview images. */
	function salon_logo_manage_src($yearmonth) {
		return "../" . salon_logo_web_path($yearmonth) . salon_logo_version_suffix($yearmonth);
	}

	function salon_logo_ensure_dir($yearmonth) {
		if (!salon_logo_yearmonth_valid($yearmonth))
			return false;
		$base = __DIR__ . "/../salons/" . $yearmonth;
		if (!is_dir($base) && !@mkdir($base, 0775, true))
			return false;
		$blob = $base . "/blob";
		if (!is_dir($blob) && !@mkdir($blob, 0775, true))
			return false;
		$img = salon_logo_dir($yearmonth);
		if (!is_dir($img) && !@mkdir($img, 0775, true))
			return false;
		return is_dir($img);
	}

	/**
	 * Save uploaded salon logo to salons/{yearmonth}/img/salon_logo.jpg.
	 * Accepts PNG, JPEG, or GIF; non-JPEG formats are converted when GD is available.
	 *
	 * @param string|int $yearmonth Salon ID (YYYYMM)
	 * @param array $file One entry from $_FILES
	 * @return true on success, false on failure; true if no file was uploaded
	 */
	function salon_logo_save_upload($yearmonth, $file) {
		if (!isset($file["error"]) || $file["error"] === UPLOAD_ERR_NO_FILE)
			return true;
		if ($file["error"] !== UPLOAD_ERR_OK)
			return false;
		if (!salon_logo_yearmonth_valid($yearmonth))
			return false;
		if (!is_uploaded_file($file["tmp_name"]))
			return false;

		$info = @getimagesize($file["tmp_name"]);
		if ($info === false)
			return false;

		if (!salon_logo_ensure_dir($yearmonth))
			return false;

		$dest = salon_logo_path($yearmonth);
		$type = $info[2];

		if ($type === IMAGETYPE_JPEG)
			return move_uploaded_file($file["tmp_name"], $dest);

		if (!function_exists("imagejpeg"))
			return false;

		$src = null;
		if ($type === IMAGETYPE_PNG && function_exists("imagecreatefrompng"))
			$src = @imagecreatefrompng($file["tmp_name"]);
		elseif ($type === IMAGETYPE_GIF && function_exists("imagecreatefromgif"))
			$src = @imagecreatefromgif($file["tmp_name"]);
		elseif ($type === IMAGETYPE_JPEG && function_exists("imagecreatefromjpeg"))
			$src = @imagecreatefromjpeg($file["tmp_name"]);
		if ($src === false || $src === null)
			return false;

		if ($type === IMAGETYPE_PNG) {
			imagealphablending($src, true);
			imagesavealpha($src, true);
		}

		$ok = imagejpeg($src, $dest, 90);
		imagedestroy($src);
		return $ok;
	}

}
