<?php
namespace App\Controllers;

use App\Controllers\Controller;
use App\Framework\Database\Database as DB;
use App\Framework\Utilities\Request;
use App\Framework\Utilities\Response;
use App\Services\Activity;

class PostController extends Controller {
	public static function shareSponsored(Request $request) {
		$user_id = $request->extras->user_id;
		$permalink = $request->params->permalink;
		$medium = $request->body->medium ?? "";
		$post = DB::query('SELECT id, content, post_type FROM posts WHERE permalink=:permalink', array(':permalink'=>$permalink));

		if ($post) {
			if ($post[0]['post_type'] == "sponsored") {
				$user = new UserController($user_id);
				if ($user->package == "affiliate") {

				}
				$content  = json_decode( $post[0]['content']);
				Response::redirect($medium == "youtube" ? $content->youtube : ($medium == "tiktok" ? $content->tiktok : $content->facebook));
			} else {
				Response::redirect("/post/".$permalink);
			}
		} else {
			Response::redirect("/post/".$permalink);
		}
	}
}