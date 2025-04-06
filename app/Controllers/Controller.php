<?php
namespace App\Controllers;

use App\Framework\View\View;

class Controller {
	public static $user_id = 0;

	public static function setUserId($user_id = 0) {
		self::$user_id = $user_id;
	}

	public static function createView($viewName, $params = []) {
		$params = (array) $params;

		$data = [
			'site_title'=>env('APP_NAME'),
		];
		View::useLayout($viewName, array_merge($data, $params));
	}

	public static function useTemplate($viewName, string $layout = "default", array $inputData = []) {
		$homeURL = SiteInfoController::home_url();
		$site_title = SiteInfoController::siteTitle();
		$site_tagline = SiteInfoController::site_description();

		$data = [
			'site_title'=>$site_title,
			'homeURL'=>$homeURL,
			'site_tagline'=>$site_tagline
		];
		// View::make($viewName, $data);
		session_start();
		$cstrong = True;
		$token = bin2hex(openssl_random_pseudo_bytes(64, $cstrong));
		if (!isset($_SESSION['token'])) {
			$_SESSION['token'] = $token;
		}

		View::useLayout($viewName, array_merge($data, $inputData), $layout);
	}
}

?>