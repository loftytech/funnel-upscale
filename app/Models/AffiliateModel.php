<?php
namespace App\Models;

use App\Framework\Model\BaseModel;
use App\Framework\Schema\Schema;

class AffiliateModel extends BaseModel {
    protected static $tableName = 'affiliates';


    public static function table() {
        $schema = new Schema(self::$tableName);
        $schema->id();
        $schema->integer('user_id', 11);
        $schema->integer('referrer_id', 11);
        $schema->integer('shares_balance', 11);
        $schema->integer('points_balance', 11);
        $schema->integer('referral_balance', 11);
        $schema->integer('ebook_sales', 11);
        $schema->integer('total_earnings', 11);
        $schema->string('package');
        $schema->integer('withdrawals');
        $schema->string('coupon');
        $schema->integer('referrals', 11);
        $schema->integer('indirect_referrals', 11);
        $schema->integer('upline_share', 10);
        $schema->double('wallet_balance', 11);
        $schema->integer('mlm_count', 11);
        $schema->integer('resub_count', 11);
        $schema->text('meta_data');
        $schema->integer('ref_contest', 11);
        $schema->integer('team_id', 11);
        $schema->integer('first_spill', 11);
        $schema->integer('second_spill', 11);
        $schema->integer('hike_balance', 11);
        $schema->create();
    }
}

?>