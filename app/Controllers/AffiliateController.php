<?php
namespace App\Controllers;

use App\Controllers\Controller;
use App\Models\AffiliateModel;
use App\Models\UserModel;
use App\Services\RedisService;

class AffiliateController {
    public $user_id;
    public $email;
    public $username;
    public $first_name;
    public $last_name;
    public $phone;
    public $country;
    public $currency_symbol = "₦";
    public $currency_code = "NGN";
    public $verified_email;
    public $verified_phone;
    public $date_registered;
    public $type;
    public $rate;
    public $is_vendor;
    public $is_locked;

    public $affiliate_id;
    public $upline_id;
    public $shares_balance;
    public $points_balance;
    public $referral_balance;
    public $ebook_sales;
    public $total_earnings;
    public $package;
    public $withdrawals;
    public $coupon;
    public $referrals;
    public $indirect_referrals;
    public $meta_data;
    public $upline_share;
    public $wallet_balance;
    public $mlm_count;
    public $has_upline;
    public $is_expired;
    public $resub_count;
    public $team_id;
    public $first_spill;
    public $second_spill;
    public $hike_balance;
    public $rank;
    public $ref_contest;


    public function __construct(string | int | null $affiliate_id = null) {
        $userModel = new UserModel();
        $affiliateModel = new AffiliateModel();
        $redis = new RedisService();


        $redis_affiliate = $redis::get("affiliate-$affiliate_id");
        if ($redis_affiliate) {
            $affiliate = $redis_affiliate;
        } else {
            $affiliate = $affiliateModel->findById($affiliate_id);
            $redis::set("affiliate-$affiliate_id", $affiliate, 30);
        }

        if (!$affiliate) {
            $redis_affiliate = $redis::get("affiliate-1");
            if ($redis_affiliate) {
                $affiliate = $redis_affiliate;
            } else {
                $affiliate = $affiliateModel->findById(1);
                $redis::set("affiliate-1", $affiliate, 30);
            }
        }

        $redis_user = $redis::get("user-$affiliate?->user_id");
        if ($redis_user) {
            $user = $redis_user;
        } else {
            $user = $userModel->findById($affiliate?->user_id);
            $redis_user = $redis::set("user-$affiliate?->user_id", $user, 30);
        }

        $this->user_id = $user?->id;
        $this->email = $user?->email;
        $this->username = $user?->username;
        $this->first_name = $user?->first_name;
        $this->last_name = $user?->last_name;
        $this->country = $user?->country;
        $this->phone = $user?->phone;
        $this->type = $user?->type;
        $this->verified_email = $user?->verified_email;
        $this->verified_phone = $user?->verified_phone;
        $this->date_registered = $user?->date_created;
        $this->is_vendor = $user?->is_vendor == "yes";
        $this->is_locked = $user?->is_locked == "yes";
        $this->rate = $user?->country == "nigeria" ? 1000 : 1000;

        if ($this->country == "Ghana") {
            $this->rate = 1000;
            $this->currency_symbol = "₵";
            $this->currency_code = "₵";

        } else if ($this->country == "Kenya") {
            $this->rate = 1000;
            $this->currency_symbol = null;
            $this->currency_code = "KES";

        } else if ($this->country == "Cameroon") {
            $this->rate = 1000;
            $this->currency_symbol = null;
            $this->currency_code = "FCFA";

        } else if ($this->country == "Ivory Coast") {
            $this->rate = 1000;
            $this->currency_symbol = null;
            $this->currency_code = "CFA";

        } else if ($this->country == "Uganda") {
            $this->rate = 1000;
            $this->currency_symbol = null;
            $this->currency_code = "UGX";

        } else if ($this->country == "Gambia") {
            $this->rate = 1000;
            $this->currency_symbol = null;
            $this->currency_code = "GMD";

        } else if ($this->country == "South Africa") {
            $this->rate = 1000;
            $this->currency_symbol = null;
            $this->currency_code = "R";

        } else if ($this->country == "Sierra Leone") {
            $this->rate = 1000;
            $this->currency_symbol = null;
            $this->currency_code = "Le";

        } else {
            $this->rate = 1000;
            $this->currency_symbol = "₦";
            $this->currency_code = "₦";
        }

        
        $this->affiliate_id = $affiliate?->id;
        $this->upline_id = $affiliate?->referrer_id;
        $this->shares_balance = $affiliate?->shares_balance;
        $this->points_balance = $affiliate?->points_balance;
        $this->referral_balance = $affiliate?->referral_balance;
        $this->ebook_sales = $affiliate?->ebook_sales;
        $this->total_earnings = $affiliate?->total_earnings;
        $this->package = $affiliate?->package;
        $this->withdrawals = $affiliate?->withdrawals;
        $this->coupon = $affiliate?->coupon;
        $this->referrals = $affiliate?->referrals;
        $this->indirect_referrals = $affiliate?->indirect_referrals;
        $this->meta_data = $affiliate?->meta_data;
        $this->upline_share = $affiliate?->upline_share;
        $this->wallet_balance = $affiliate?->wallet_balance;
        $this->mlm_count = $affiliate?->mlm_count;
        $this->resub_count = $affiliate?->resub_count;
        $this->team_id = $affiliate?->team_id;
        $this->first_spill = $affiliate?->first_spill;
        $this->second_spill = $affiliate?->second_spill;
        $this->hike_balance = $affiliate?->hike_balance;
        $this->ref_contest = $affiliate?->ref_contest;

        if ($this->mlm_count == 6) {
            $this->is_expired = true;
        } else {
            $this->is_expired = false;
        }

        if ($this->upline_id == 1) {
            $this->has_upline = false;
        } else {
            $this->has_upline = true;
        }

        if ($this->total_earnings >= 5000000) {
            $this->rank = "Anchorer";
        } else if ($this->total_earnings > 1000000) {
            $this->rank = "Master";
        } else if ($this->total_earnings > 500000) {
            $this->rank = "Veteran";
        } else if ($this->total_earnings > 150000) {
            $this->rank = "Expert";
        } else {
            $this->rank = "Beginner";
        }
    }

    public function commit () {
        $redis = new RedisService();

        $user = (object) [
            'id'=>$this->user_id,
            'username'=> $this->username,
            'first_name'=> $this->first_name,
            'last_name'=>$this->last_name,
            'email'=> $this->email,
            'phone'=> $this->phone,
            'type'=> $this->type,
            'verified_email'=> $this->verified_email,
            'verified_phone'=> $this->verified_phone,
            'country'=> $this->country,
            'tracked_country'=> $this->country,
            'is_vendor' => $this->is_vendor,
            'is_locked' => $this->is_locked,
            'currency_symbol' => $this->currency_symbol,
            'currency_code' => $this->currency_code,
            'date_created' => $this->date_registered,
            'rate' => $this->rate
        ];

        $affiliate = (object) [
            'id' => $this->affiliate_id,
            'referrer_id' => $this->upline_id,
            'user_id' => $this->user_id,
            'shares_balance' => $this->shares_balance,
            'points_balance' => $this->points_balance,
            'referral_balance' => $this->referral_balance,
            'ebook_sales' => $this->ebook_sales,
            'total_earnings' => $this->total_earnings,
            'package' => $this->package,
            'withdrawals' => $this->withdrawals,
            'coupon' => $this->coupon,
            'referrals' => $this->referrals,
            'indirect_referrals' => $this->indirect_referrals,
            'upline_share'=>$this->upline_share,
            'wallet_balance'=>$this->wallet_balance,
            'mlm_count'=>$this->mlm_count,
            'resub_count'=>$this->resub_count,
            'meta_data' => $this->meta_data,
            'ref_contest'=>$this->ref_contest,
            'team_id' => $this->team_id,
            'first_spill' => $this->first_spill,
            'second_spill' => $this->second_spill,
            'hike_balance' => $this->hike_balance
        ];
        $redis::set("affiliate-$this->affiliate_id", $affiliate, 30);
        $redis::set("user-$this->user_id", $user, 30);
    }
}
?>