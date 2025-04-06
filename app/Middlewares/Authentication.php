<?php
namespace App\Middlewares;

use App\Controllers\Controller;
use App\Controllers\LogIn;
use App\Framework\Database\Database as DB;
use App\Framework\Utilities\JwtUtility;
use App\Framework\Utilities\Response;
use App\Framework\Utilities\Request;

class Authentication {
    public static function check (Request $request) {
        if (isset($_COOKIE['SNID'])) {
            if (JwtUtility::validate_token($_COOKIE['SNID'])) {
                $user_id = JwtUtility::getUserDetails($_COOKIE['SNID'])->user_id;
                $request->setExtras(['user_id'=> $user_id]);

                Controller::setUserId($user_id);
                return $request;
            }
            $response = array(
                'message'=>'Unauthorized user',
                'status'=>2
            );
            return Response::send($response, 401);
        }

        $response = array(
            'message'=>'Unauthorized user',
            'status'=>2
        );
        return Response::send($response, 401);
    }


    public static function checkWeb (Request $request) {
        $redirect_uri = "";
        if (isset($_COOKIE['SNID'])) {
			if (JwtUtility::validate_token($_COOKIE['SNID'])) {

				$user_id = JwtUtility::getUserDetails($_COOKIE['SNID'])->user_id;

                $request->setExtras(['user_id'=> $user_id]);
                Controller::setUserId($user_id);
                return $request;
			}
            $redirect_uri= "?redirect=" . urlencode($request->path);
            Response::redirect("/signin$redirect_uri");
		}
        $redirect_uri= "?redirect=" . urlencode($request->path);
        Response::redirect("/signin$redirect_uri");
    }

    public static function checkEbookWeb (Request $request) {
        if (isset($_COOKIE['SNID'])) {
			if (JwtUtility::validate_token($_COOKIE['SNID'])) {

				$user_id = JwtUtility::getUserDetails($_COOKIE['SNID'])->user_id;

                $request->setExtras(['user_id'=> $user_id]);
                Controller::setUserId($user_id);
                return $request;
			}
            Response::redirect("/member/signup?redirect=" . urlencode($request->path));
		}
        Response::redirect("/member/signup?redirect=" . urlencode($request->path));
    }

    public static function checkAdminApi (Request $request) {
        $user_id = LogIn::isLoggedIn();

        if (!$user_id) {
            $response = array(
                'message'=>'Unauthorized user',
                'status'=>2
            );
            return Response::send($response, 401);
        }

        Controller::setUserId($user_id);
        $user_role = DB::fetch('SELECT meta_value FROM wpzs_usermeta WHERE user_id=:userid AND meta_key="lofty-admin-role"', array(':userid'=>$user_id), true);

        if (!$user_role) {
            $response = array(
                'message'=>'Unauthorized user',
                'status'=>2
            );
            return Response::send($response, 401);
        }

        $role = $user_role[0]['meta_value'];
        if ($role != "super-admin" && $role != "admin" && $role != "lofty-super-admin" && $role != "lofty-sub-admin") {
            $response = array(
                'message'=>'Unauthorized user',
                'status'=>2
            );
            return Response::send($response, 401);
        }

        $request->setExtras(['user_id'=> $user_id]);
        return $request;
    }
}

?>