<?php
namespace App\Controllers;

use App\Controllers\Controller;
use App\Framework\Database\Database as DB;
use App\Models\UserModel;
use App\Framework\Utilities\Request;
use App\Framework\Utilities\Response;
use App\Models\AffiliateModel;
use App\Models\Team;
use App\Models\TeamRequest;
use App\Services\RedisService;

class TeamsController extends Controller {
	public static function createTeam(Request $request) {
		$user_id = $request->extras->user_id;
		$req_data = $request->body;

		$team_name = trim($req_data?->team_name ?? "");

		$Team = new Team();
		$AffiliateModel = new AffiliateModel();

		$team_name = preg_replace("/\s+/", " ", $team_name);

		if (strlen($team_name) < 3) {
			$message = "<span class='error'>Team name should be at least 3 characters</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if (!preg_match('/^[a-zA-Z\s]+$/', $team_name)) {
			$message = "<span class='error'>Team name can only contain letters</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}
		

		if ($Team->where('user_id', $user_id)->first()) {
			$message = "<span class='error'>User can only create 1 team</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$user = new UserController($user_id);

		if ($user->total_earnings < 1000000) {
			$message = "<span class='error'>You need a minimum of $1000 to create a team</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$Team->create([
			"id" => null,
			"user_id" => $user_id,
			"name" => $team_name,
			"slug" => strtolower(str_replace(" ", "-", $team_name)),
			"members" => 1,
			"earnings" => ($user->referral_balance + $user->first_spill + $user->second_spill),
			"status" => "active"
		]);

		$team = $Team->where('user_id', $user_id)->order()->first();

		$AffiliateModel->where('id', $user_id)->update([
			"team_id" => $team->id
		]);

		$message = "<span class='success'>Team created successfully</span>";
		Response::send([
			"status"=>1,
			"message" => $message
		], 200);
    }

	public static function joinTeam(Request $request) {
		$user_id = $request->extras->user_id;
		$req_data = $request->body;

		$user = new UserController($user_id);

		$team_slug = strtolower(trim($req_data?->team_slug ?? ""));

		$Team = new Team();
		$TeamRequest = new TeamRequest();

		$team = $Team->where("slug", $team_slug)->first();

		if (!$team) {
			$message = "<span class='error'>Invalid team code</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if ($team->user_id == $user_id) {
			$message = "<span class='error'>You can't invite yourself</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}


		if ($team->members >= 5) {
			$message = "<span class='error'>Team is already full</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if ($user->team_id == $team->id) {
			$message = "<span class='error'>Already a member of team</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if ($user->team_id != 0 ) {
			$message = "<span class='error'>Already a member of another team</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$TeamRequest->create([
			"id"=>null,
			"user_id" => $user_id,
			"team_id" => $team->id,
			"username" => $user->username,
			"slug" => $team_slug,
			"status" => "pending"
		]);

		$message = "<span class='success'>Team joined request sent successfully</span>";
		Response::send([
			"status"=>1,
			"message" => $message
		], 200);
    }

	public static function acceptRequest(Request $request) {
		$user_id = $request->extras->user_id;
		$req_data = $request->body;

		$user = new UserController($user_id);

		$team_slug = strtolower(trim($req_data?->team_slug ?? ""));
		$request_id = strtolower(trim($req_data?->request_id ?? ""));
		$invite_username = strtolower(trim($req_data?->invite_username ?? ""));

		$Team = new Team();
		$AffiliateModel = new AffiliateModel();
		$TeamRequest = new TeamRequest();
		$User = new UserModel();

		$invite_user_data = $User->where('username', $invite_username)->first();

		if (!$invite_user_data) {
			Response::send([
				"status"=>0,
				"message" => "Invited user is invalid"
			], 400);
		}

		$invite_user = new UserController($invite_user_data->id);
		$team = $Team->where("slug", $team_slug)->first();

		if (!$team) {
			$message = "<span class='error'>Invalid team code</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if ($team->members >= 5) {
			$message = "<span class='error'>Team is already at max capacity</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$teamRequest = $TeamRequest->where('id', $request_id)->and('username', $invite_username)->first();

		if (!$teamRequest) {
			Response::send([
				"status"=>0,
				"message" => "Invite not found"
			], 400);
		}

		if ($invite_user->team_id == $team->id) {
			$message = "<span class='error'>Already a member of team</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$Team->where('id', $team->id)
		->increment("members", 1)
		->increment('earnings', ($invite_user->referral_balance + $invite_user->first_spill + $invite_user->second_spill))
		->update();

		$TeamRequest->where('id', $request_id)->and('username', $invite_username)->remove();

		$AffiliateModel->where('user_id', $invite_user->user_id)->update([
			"team_id" => $team->id
		]);

		$message = "<span class='success'>Invite approved successfully</span>";
		Response::send([
			"status"=>1,
			"message" => $message
		], 200);
    }

	public static function declineRequest(Request $request) {
		$user_id = $request->extras->user_id;
		$req_data = $request->body;

		$user = new UserController($user_id);

		$team_slug = strtolower(trim($req_data?->team_slug ?? ""));
		$request_id = strtolower(trim($req_data?->request_id ?? ""));
		$invite_username = strtolower(trim($req_data?->invite_username ?? ""));


		$Team = new Team();
		$AffiliateModel = new AffiliateModel();
		$TeamRequest = new TeamRequest();
		$User = new UserModel();

		$invite_user_data = $User->where('username', $invite_username)->first();

		if (!$invite_user_data) {
			Response::send([
				"status"=>0,
				"message" => "Invited user is invalid"
			], 400);
		}

		$invite_user = new UserController($invite_user_data->id);

		$team = $Team->where("slug", $team_slug)->first();

		if (!$team) {
			$message = "<span class='error'>Invalid team code</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$teamRequest = $TeamRequest->where('id', $request_id)->and('username', $invite_username)->first();

		if (!$teamRequest) {
			Response::send([
				"status"=>0,
				"message" => "Invite not found"
			], 400);
		}

		if ($invite_user->team_id == $team->id) {
			$message = "<span class='error'>Already a member of team</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$TeamRequest->where('id', $request_id)->and('username', $invite_username)->remove();

		$message = "<span class='success'>Invite declined successfully</span>";
		Response::send([
			"status"=>1,
			"message" => $message
		], 200);
    }



	public static function teamsView(Request $request) {
		$user_id = $request->extras->user_id;
		$user = new UserController($request->extras->user_id);

		$req_query = $request->query;

		$page = 1;
		$current_page = 1;

		$AffiliateModel = new AffiliateModel();
		$Team = new Team();
		$TeamRequest = new TeamRequest();

		if ($user->team_id != 0) {
			$team = $Team->where("id", $user->team_id)->first();

			$num_of_items = DB::query("SELECT count(id) FROM coupons WHERE vendor = :vendor", [':vendor' => $user->username])[0]["count(id)"];
			$num_of_items_per_page = 10;
			$number_of_pages = ceil($num_of_items/$num_of_items_per_page);

			if (isset($req_query?->page_number)) {
				$page = $req_query->page_number;
				$current_page = $req_query->page_number;
			}

			$starting_limit_number = ($page-1)*$num_of_items_per_page;
			$page_limit = $starting_limit_number . " , " . $num_of_items_per_page;

			$team_member_list = [];
			$invite_list = [];

			$team_members = $AffiliateModel->where('team_id', $user->team_id)
			->limit($num_of_items_per_page)
			->skip($starting_limit_number)
			->get();

			foreach ($team_members as $team_member) {
				$member = new UserController($team_member->user_id);
				array_push($team_member_list, $member);
			}

			if ($user_id == $team->user_id) {
				$invite_list = $TeamRequest->where('team_id', $team->id)->get();
			}

			self::useTemplate("screens/dashboard/team_dashboard/TeamDashboard", "default", [
				"user"=>$user,
				"team"=>$team,
				"team_members"=> $team_member_list,
				"num_of_items"=> $num_of_items,
				"num_of_items_per_page"=> $num_of_items_per_page,
				"number_of_pages"=> $number_of_pages,
				"current_page"=> $current_page,
				"page_limit"=> $page_limit,
				"page" => $page,
				"path" => $request->path,
				"invite_list" => $invite_list,
			]);
		} else {
			self::useTemplate("screens/dashboard/team_dashboard/TeamDashboard", "default", [
				"user"=>$user,
				"path" => $request->path,
			]);
		}
	}


	public static function teamLeaderboardView(Request $request) {
		$Team = new Team();
		$redis = new RedisService();

        $redis_view_team = $redis::get("top-view-team");
        if ($redis_view_team) {
            $top_teams = $redis_view_team;
        } else {
			$top_teams = $Team->limit(80)->order("earnings")->get();
            $redis::set("top-view-team", $top_teams, 1800);
        }

		Controller::createView("screens/top_earners/TeamLeaderboard", params: ["top_teams"=>$top_teams]);
    }


	public static function removeTeamMember(Request $request) {
		$user_id = $request->extras->user_id;
		$req_data = $request->body;

		$team_slug = strtolower(trim($req_data?->team_slug ?? ""));
		$team_member = strtolower(trim($req_data?->team_member ?? ""));

		$Team = new Team();
		$AffiliateModel = new AffiliateModel();
		$UserModel = new UserModel();

		if (!$team_member) {
			$message = "<span class='error'>Invalid team member</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$team_user = $UserModel->where('username', $team_member)->first();

		if (!$team_user) {
			$message = "<span class='error'>Team user does not exist</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$team = $Team->where("slug", $team_slug)->first();

		if (!$team) {
			$message = "<span class='error'>Invalid team</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		if ($team->user_id != $user_id) {
			$message = "<span class='error'>User not owner of team</span>";
			Response::send([
				"status"=>0,
				"message" => $message
			], 400);
		}

		$Team->where('id', $team->id)->decrement("members", 1)->update();
		$AffiliateModel->where('id', $user_id)->update([
			"team_id" => 0
		]);

		$message = "<span class='success'>Team member successfully removed.</span>";
		Response::send([
			"status"=>1,
			"message" => $message
		], 200);
    }
}