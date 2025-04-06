<?php
namespace App\Controllers;

use App\Controllers\Controller;
use App\Framework\Database\Database as DB;
use App\Framework\Utilities\Request;
use App\Framework\Utilities\Response;
use App\Models\SkillsInfo;

class SkillsController extends Controller {
	public static function dashboardView(Request $request) {
		$user_id = $request->extras->user_id;
		$user = new UserController($request->extras->user_id);

		$earnings = [];

		$skillsInfo = new SkillsInfo();

		$skill_content = "";
		$skill_group = "";
		$skill_title = "";

		$skills = $skillsInfo->get();

		$mySkills = [];

		$selectedSkills = DB::query("SELECT * FROM wave_offers WHERE user_id=:user_id ORDER BY id DESC", [':user_id'=>$user_id]);
		
		foreach ($selectedSkills as $key => $selectedSkill) {
			$skill = $skillsInfo->where('tag', $selectedSkill["offer"])->first();
			array_push($mySkills, $skill);
		}

		if (isset($request->query?->skill)) {
			$skill = $skillsInfo->where('tag', $request->query?->skill)->first();
			$skill_content = $skill->content;
			$skill_group = $skill->group_link;
			$skill_title = $skill->title;
		}

		self::useTemplate("screens/dashboard/skills/Skills", "dashboard/dashboard", ["user"=>$user, "skills"=>$skills, "skill_title"=>$skill_title, "mySkills"=>$mySkills, "skill_group"=>$skill_group, "skill_content"=>$skill_content, "earnings"=>$earnings, "path" => $request->path]);
	}


	public static function joinCourse(Request $request) {
		$user = new UserController($request->extras->user_id);
		$SkillsInfo = new SkillsInfo();
		$course = isset($request->params->course) ? $request->params->course : "none";

		$course_url = "";
		$site_course_url = "/dashboard/skills?skill=$course";
		$has_subscription = false;
		$couse_amount = 40000;


		$skill = $SkillsInfo->where('tag', $course)->first();

		if (!$skill) {
			Response::redirect("/dashboard/skills");
		}

		$skill_group = $skill->group_link;

		if (DB::fetch('SELECT id FROM wave_offers WHERE user_id=:user_id AND status="active" AND offer=:offer', array(':user_id'=>$user->user_id, ':offer'=>$course))) {
			$has_subscription = true;
			$course_url = $skill_group;
		}

		// if ($course_url == "") {
		// 	Response::redirect("/dashboard/skills");
		// }

		if ($has_subscription) {
			Response::redirect($site_course_url);
		}

		if (abs($user->points_balance) > $couse_amount) {
			DB::fetch('UPDATE affiliates SET points_balance=points_balance-:amount WHERE user_id=:user_id', [':amount'=> $couse_amount, ':user_id'=>$user->user_id]);
			DB::fetch('INSERT INTO wave_offers VALUES (null, :user_id, :username, :offer, "active")', array(':user_id'=>$user->user_id, ':username'=>$user->username, ':offer'=>$course));
			Response::redirect($site_course_url);
		} else {
			Response::redirect("/dashboard/skills?course=error");
		}
	}

}