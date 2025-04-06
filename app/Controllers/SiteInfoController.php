<?php
namespace App\Controllers;

use App\Framework\Database\Database as DB;

class SiteInfoController {
	public static function siteTitle() {
		return DB::fetch('SELECT option_value FROM options WHERE option_name="site_title"')[0]->option_value;
	}

	public static function site_description() {
		return DB::fetch('SELECT option_value FROM options WHERE option_name="site_tagline"')[0]->option_value;
	}

	public static function home_url() {
		return DB::fetch('SELECT option_value FROM options WHERE option_name="site_url"')[0]->option_value;
	}

	public static function site_notice() {
		return DB::fetch('SELECT option_value FROM options WHERE option_name="site_notice"')[0]->option_value;
	}

	
	// public $site_tagline = DB::fetch('SELECT * FROM options WHERE option_name="site_tagline"')[0]['option_value'];
	// public $site_admin_email = DB::fetch('SELECT * FROM options WHERE option_name="site_admin_email"')[0]['option_value'];
}

?>