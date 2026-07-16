<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Download;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::updateOrCreate(
            ['email' => 'admin@freedownload.com'],
            ['name' => 'Admin', 'password' => bcrypt('12345678')]
        );

        // Categories
        $cats = [
            ['name' => 'Game', 'slug' => 'game', 'icon' => 'gamepad', 'description' => 'Game PC, Mobile hay nhất', 'order' => 1],
            ['name' => 'Ứng dụng', 'slug' => 'ung-dung', 'icon' => 'mobile-alt', 'description' => 'Ứng dụng hữu ích', 'order' => 2],
            ['name' => 'Trình duyệt', 'slug' => 'trinh-duyet', 'icon' => 'globe', 'description' => 'Trình duyệt web', 'order' => 3],
            ['name' => 'Phần mềm', 'slug' => 'phan-mem', 'icon' => 'laptop', 'description' => 'Phần mềm máy tính', 'order' => 4],
            ['name' => 'Công cụ', 'slug' => 'cong-cu', 'icon' => 'tools', 'description' => 'Công cụ tiện ích', 'order' => 5],
            ['name' => 'App Mobile', 'slug' => 'app-mobile', 'icon' => 'mobile-alt', 'description' => 'Ứng dụng iOS, Android', 'order' => 6],
        ];
        foreach ($cats as $cat) Category::create($cat);

        $g = Category::where('slug','game')->first();
        $a = Category::where('slug','ung-dung')->first();
        $b = Category::where('slug','trinh-duyet')->first();
        $s = Category::where('slug','phan-mem')->first();
        $t = Category::where('slug','cong-cu')->first();
        $m = Category::where('slug','app-mobile')->first();

        $downloads = [
            ['category_id'=>$g->id,'title'=>'Genshin Impact','slug'=>'genshin-impact','version'=>'5.0','developer'=>'miHoYo','description'=>'Game nhập vai thế giới mở. Đồ họa anime tuyệt đẹp.','file_name'=>'GenshinImpact.exe','file_path'=>'games/genshin.exe','file_size'=>65000000000,'downloads_count'=>125000,'views_count'=>500000,'is_featured'=>true],
            ['category_id'=>$g->id,'title'=>'Valorant','slug'=>'valorant','version'=>'8.0','developer'=>'Riot Games','description'=>'Game FPS 5v5 cạnh tranh. Nhiều agent độc đáo.','file_name'=>'Valorant.exe','file_path'=>'games/valorant.exe','file_size'=>35000000000,'downloads_count'=>98000,'views_count'=>350000,'is_featured'=>true],
            ['category_id'=>$g->id,'title'=>'Minecraft','slug'=>'minecraft','version'=>'1.21','developer'=>'Mojang','description'=>'Game sinh tồn và sáng tạo nổi tiếng.','file_name'=>'Minecraft.exe','file_path'=>'games/minecraft.exe','file_size'=>800000000,'downloads_count'=>200000,'views_count'=>800000,'is_featured'=>true],
            ['category_id'=>$g->id,'title'=>'Fortnite','slug'=>'fortnite','version'=>'31.0','developer'=>'Epic Games','description'=>'Game battle royale miễn phí.','file_name'=>'Fortnite.exe','file_path'=>'games/fortnite.exe','file_size'=>45000000000,'downloads_count'=>75000,'views_count'=>280000,'is_featured'=>false],
            ['category_id'=>$a->id,'title'=>'Zalo PC','slug'=>'zalo-pc','version'=>'40.0','developer'=>'VNG Corporation','description'=>'Nhắn tin miễn phí. Gọi video, gửi file.','file_name'=>'ZaloSetup.exe','file_path'=>'apps/zalo.exe','file_size'=>120000000,'downloads_count'=>350000,'views_count'=>900000,'is_featured'=>true],
            ['category_id'=>$a->id,'title'=>'Telegram Desktop','slug'=>'telegram-desktop','version'=>'5.10','developer'=>'Telegram','description'=>'Nhắn tin nhanh và bảo mật. Bot đa năng.','file_name'=>'Telegram.exe','file_path'=>'apps/telegram.exe','file_size'=>45000000,'downloads_count'=>280000,'views_count'=>750000,'is_featured'=>true],
            ['category_id'=>$a->id,'title'=>'Discord','slug'=>'discord','version'=>'1.0.9','developer'=>'Discord Inc.','description'=>'Giao tiếp voice chat. Screen share, bots.','file_name'=>'Discord.exe','file_path'=>'apps/discord.exe','file_size'=>95000000,'downloads_count'=>180000,'views_count'=>450000,'is_featured'=>false],
            ['category_id'=>$b->id,'title'=>'Google Chrome','slug'=>'google-chrome','version'=>'127.0','developer'=>'Google','description'=>'Trình duyệt phổ biến nhất. Nhanh, bảo mật.','file_name'=>'ChromeSetup.exe','file_path'=>'browsers/chrome.exe','file_size'=>150000000,'downloads_count'=>500000,'views_count'=>2000000,'is_featured'=>true],
            ['category_id'=>$b->id,'title'=>'Mozilla Firefox','slug'=>'firefox','version'=>'128.0','developer'=>'Mozilla','description'=>'Trình duyệt mã nguồn mở. Privacy-focused.','file_name'=>'FirefoxSetup.exe','file_path'=>'browsers/firefox.exe','file_size'=>55000000,'downloads_count'=>200000,'views_count'=>600000,'is_featured'=>false],
            ['category_id'=>$b->id,'title'=>'Microsoft Edge','slug'=>'edge','version'=>'127.0','developer'=>'Microsoft','description'=>'Dựa trên Chromium. Tích hợp AI Copilot.','file_name'=>'EdgeSetup.exe','file_path'=>'browsers/edge.exe','file_size'=>180000000,'downloads_count'=>150000,'views_count'=>400000,'is_featured'=>false],
            ['category_id'=>$s->id,'title'=>'Microsoft Office 365','slug'=>'office-365','version'=>'2024','developer'=>'Microsoft','description'=>'Bộ ứng dụng văn phòng. Word, Excel, PowerPoint.','file_name'=>'OfficeSetup.exe','file_path'=>'softs/office.exe','file_size'=>3500000000,'downloads_count'=>420000,'views_count'=>1500000,'is_featured'=>true],
            ['category_id'=>$s->id,'title'=>'Visual Studio Code','slug'=>'vscode','version'=>'1.92','developer'=>'Microsoft','description'=>'Trình soạn thảo code. IntelliSense, Debug, Extensions.','file_name'=>'VSCode.exe','file_path'=>'softs/vscode.exe','file_size'=>95000000,'downloads_count'=>280000,'views_count'=>700000,'is_featured'=>true],
            ['category_id'=>$t->id,'title'=>'WinRAR','slug'=>'winrar','version'=>'7.0','developer'=>'RARLAB','description'=>'Nén và giải nén file. Hỗ trợ RAR, ZIP, 7Z.','file_name'=>'WinRAR.exe','file_path'=>'tools/winrar.exe','file_size'=>3500000,'downloads_count'=>600000,'views_count'=>2500000,'is_featured'=>true],
            ['category_id'=>$t->id,'title'=>'IDM','slug'=>'idm','version'=>'6.42','developer'=>'Tonec Inc.','description'=>'Tăng tốc tải file 5x. Tự bắt link, đa luồng.','file_name'=>'IDM.exe','file_path'=>'tools/idm.exe','file_size'=>12000000,'downloads_count'=>520000,'views_count'=>2000000,'is_featured'=>true],
            ['category_id'=>$t->id,'title'=>'7-Zip','slug'=>'7zip','version'=>'24.0','developer'=>'Igor Pavlov','description'=>'Nén file miễn phí. Mã nguồn mở, đa định dạng.','file_name'=>'7zSetup.exe','file_path'=>'tools/7zip.exe','file_size'=>1500000,'downloads_count'=>300000,'views_count'=>800000,'is_featured'=>false],
            ['category_id'=>$m->id,'title'=>'Zalo','slug'=>'zalo-mobile','version'=>'24.0','developer'=>'VNG Corporation','description'=>'Nhắn tin miễn phí. ZaloPay, Stories, Mini Apps.','file_name'=>'zalo.apk','file_path'=>'mobile/zalo.apk','file_size'=>85000000,'downloads_count'=>900000,'views_count'=>3000000,'is_featured'=>true],
            ['category_id'=>$m->id,'title'=>'Shopee','slug'=>'shopee','version'=>'34.0','developer'=>'Sea Group','description'=>'Mua sắm online. Freeship, Flash Sale.','file_name'=>'shopee.apk','file_path'=>'mobile/shopee.apk','file_size'=>75000000,'downloads_count'=>750000,'views_count'=>2500000,'is_featured'=>false],
            ['category_id'=>$m->id,'title'=>'Genshin Mobile','slug'=>'genshin-mobile','version'=>'5.0','developer'=>'miHoYo','description'=>'Game nhập vai thế giới mở trên mobile.','file_name'=>'genshin.apk','file_path'=>'mobile/genshin.apk','file_size'=>25000000000,'downloads_count'=>500000,'views_count'=>1800000,'is_featured'=>false],
        ];
        foreach ($downloads as $dl) Download::create($dl);
    }
}
