<?php

namespace App\Controllers;

use App\Framework\Database\Database as DB;

class LogIn {
	public static function isLoggedIn() {
		if (isset($_COOKIE['SNID'])) {
				if (DB::fetch('SELECT user_id FROM login_token WHERE token=:token', array(':token'=>sha1($_COOKIE['SNID'])))) {
					if (DB::fetch('SELECT user_id FROM login_token WHERE token=:token', array(':token'=>sha1($_COOKIE['SNID'])))) {
							$userid = DB::fetch('SELECT user_id FROM login_token WHERE token=:token', array(':token'=>sha1($_COOKIE['SNID'])))[0]->user_id;

							if (isset($_COOKIE['SNID_'])) {

									return $userid;

							} else {
									$cstrong = True;
									$token = bin2hex(openssl_random_pseudo_bytes(64, $cstrong));
									DB::fetch('INSERT INTO login_token VALUES (null, :token, :user_id)', array(':token'=>sha1($token), ':user_id'=>$userid));
									DB::fetch('DELETE FROM login_token WHERE token=:token', array(':token'=>sha1($_COOKIE['SNID'])));

									setcookie("SNID", $token, time() + 60 * 60 * 24 * 7, '/', NULL, NULL, TRUE);
									setcookie("SNID_", '1', time() + 60 * 60 * 24 * 3, '/', NULL, NULL, TRUE);

							}
					} else {
							return false;
					}
				}
		}
		return false;
	}
}

?>