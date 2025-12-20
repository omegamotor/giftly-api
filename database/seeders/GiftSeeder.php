<?php

namespace Database\Seeders;

use App\Models\Gift;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GiftSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        Gift::create([
            'name' => 'Explodujące kotki',
            'gifts_list_id' => 1,
            'description' => 'Gra planszowa',
            'price_estimation' => '70',
            'link' => 'https://www.ceneo.pl/57138484?fto=591830245&se=A_CLDx0dbd5vX20VEyky8Xfmh46Jrlju&gad_source=1&gad_campaignid=21635506739&gclid=Cj0KCQiAjJTKBhCjARIsAIMC44-C-TB8Zb3ZYjT14OccDZPEivPHfRtVjCccpNFZLILn4CVYgafiZ6YaAu5AEALw_wcB',
        ]);

        Gift::create([
            'name' => 'Lego Stranger Things',
            'gifts_list_id' => 1,
            'description' => 'Klocki lego na bazie serialu',
            'price_estimation' => '349.99',
            'link' => 'https://www.empik.com/lego-brickheadz-40801-figurki-dustina-mike-a-willa-i-lucasa-lego,p1674042585,zabawki-p?utm_medium=oferty_cpc&utm_source=ceneo.pl&utm_content=p1674042585&utm_term=Zabawki&utm_campaign=22504&mpShopId=22504&%243p=a_custom_1121418919869422945&~campaign=Zabawki%20>%20Klocki%20>%20Klocki%20plastikowe&~campaignId=Zabawki&~ad_set_name=p1674042585&~ad_name=22504&%24web_only=true&_branch_match_id=1530697190069551401&_branch_referrer=H4sIAAAAAAAAA21Qy2rDMBD8GvumxJaVV0GU0jYQeught17MWt44qvVCljDtId9euUmaFgpiYWZ2dnZ1DMENd%2FO5tu%2Bonexn4NxMSdPPV%2FtqqRrWFbG5zyirHIdaxCFYXZclLVm53pSb9XLDKN2wRZ5aRmxqa9QHDz7iRBxAqQZEX0ev%2BHFKyqqHjG7TG8dxdg4UViessLOk8VL0R4T2k7BiXZTkILvoe0nalCsNEC17JEBGqRQQSVQUMACZvBl9dOVyxQpGF%2BtFQp%2FQwJisLqu2MehaYyujzqone0AfPmrhREaXkzLY6AUmRaBBO3PqwgtrApqQhD%2BTv7WAfpr1dg65GkA7kJ1JAqWLgiVau%2F3Rul17pfLTtWnX8os7v63Hb8vdOvlPSpFVz6m%2BKCv%2Bg05B%2BqbejpifoK0NaOSX1AQHDGfq1zX57X5%2BvT4%2FeUxbeGm6uvF2HNDzV4cevgD1KGcuKwIAAA%3D%3D#ceneo_cid=571cc266-e562-9d6a-44aa-1e70f45f2411',
        ]);


        Gift::create([
            'name' => 'Explodujące kotki',
            'gifts_list_id' => 2,
            'description' => 'Gra planszowa',
            'price_estimation' => '70',
            'link' => 'https://www.ceneo.pl/57138484?fto=591830245&se=A_CLDx0dbd5vX20VEyky8Xfmh46Jrlju&gad_source=1&gad_campaignid=21635506739&gclid=Cj0KCQiAjJTKBhCjARIsAIMC44-C-TB8Zb3ZYjT14OccDZPEivPHfRtVjCccpNFZLILn4CVYgafiZ6YaAu5AEALw_wcB',
        ]);

        Gift::create([
            'name' => 'Lego Stranger Things',
            'gifts_list_id' => 2,
            'description' => 'Klocki lego na bazie serialu',
            'price_estimation' => '349.99',
            'link' => 'https://www.empik.com/lego-brickheadz-40801-figurki-dustina-mike-a-willa-i-lucasa-lego,p1674042585,zabawki-p?utm_medium=oferty_cpc&utm_source=ceneo.pl&utm_content=p1674042585&utm_term=Zabawki&utm_campaign=22504&mpShopId=22504&%243p=a_custom_1121418919869422945&~campaign=Zabawki%20>%20Klocki%20>%20Klocki%20plastikowe&~campaignId=Zabawki&~ad_set_name=p1674042585&~ad_name=22504&%24web_only=true&_branch_match_id=1530697190069551401&_branch_referrer=H4sIAAAAAAAAA21Qy2rDMBD8GvumxJaVV0GU0jYQeught17MWt44qvVCljDtId9euUmaFgpiYWZ2dnZ1DMENd%2FO5tu%2Bonexn4NxMSdPPV%2FtqqRrWFbG5zyirHIdaxCFYXZclLVm53pSb9XLDKN2wRZ5aRmxqa9QHDz7iRBxAqQZEX0ev%2BHFKyqqHjG7TG8dxdg4UViessLOk8VL0R4T2k7BiXZTkILvoe0nalCsNEC17JEBGqRQQSVQUMACZvBl9dOVyxQpGF%2BtFQp%2FQwJisLqu2MehaYyujzqone0AfPmrhREaXkzLY6AUmRaBBO3PqwgtrApqQhD%2BTv7WAfpr1dg65GkA7kJ1JAqWLgiVau%2F3Rul17pfLTtWnX8os7v63Hb8vdOvlPSpFVz6m%2BKCv%2Bg05B%2BqbejpifoK0NaOSX1AQHDGfq1zX57X5%2BvT4%2FeUxbeGm6uvF2HNDzV4cevgD1KGcuKwIAAA%3D%3D#ceneo_cid=571cc266-e562-9d6a-44aa-1e70f45f2411',
        ]);
    }
}
