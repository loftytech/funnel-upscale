<?php
namespace App\Controllers;

use App\Controllers\Controller;

class CronController extends Controller {
	public function __construct(string $action) {
		if ($action == "earnings-hike") {
			ProfileController::resolveEarningsHike();
		}

		if ($action == "resolve-activities") {
			ProfileController::resolveActivityEarnings();
		}
	}
}
