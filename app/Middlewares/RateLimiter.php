<?php
namespace App\Middlewares;

use App\Controllers\Controller;
use App\Controllers\LogIn;
use App\Framework\Database\Database as DB;
use App\Framework\Utilities\JwtUtility;
use App\Framework\Utilities\Response;
use App\Framework\Utilities\Request;
use App\Services\RedisService;

class RateLimiter {

    public static function log(Request $request) {
        if(!empty($_SERVER['HTTP_CLIENT_IP'])) { 
			$ip_address = $_SERVER['HTTP_CLIENT_IP']; 
		} elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) { 
			$ip_address = $_SERVER['HTTP_X_FORWARDED_FOR']; 
		} else{ 
			$ip_address = $_SERVER['REMOTE_ADDR']; 
		}

        $redis = new RedisService();
        $user_ip_log = $redis::get("user-ip-$ip_address");
        $baned_ip_log = $redis::get("baned-ip-$ip_address");

        if ($baned_ip_log) {
            Response::redirect("/restricted");
        }
        if ($user_ip_log) {
            $updated_count = $user_ip_log + 1;
            if ($updated_count > 20) {
                $redis::set("baned-ip-$ip_address", $ip_address, 300);
                Response::redirect("/restricted");
            }
            $redis::set("user-ip-$ip_address", $updated_count, 10);
        } else {
            $redis::set("user-ip-$ip_address", 1, 10);
        }

        return $request;
    }
}

?>