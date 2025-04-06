<?php
namespace App\Controllers;

use App\Controllers\Controller;
use Mailgun\Mailgun;


class EmailController extends Controller {
	public static function sendEmail (string $to, string $subject, string $message) {
		try {
			$mg = Mailgun::create(env("MAILGUN_SECRET_KEY"));
			$mg->messages()->send('Anchor.pro', [
			'from'    => 'Anchor <noreply@Anchor.pro>',
			'to'      => $to,
			'subject' => $subject,
			'html'    => $message
			]);
		} catch (\Throwable $th) {
			// throw $th;
		}
	}
}