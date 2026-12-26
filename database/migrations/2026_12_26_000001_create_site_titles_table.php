<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_titles', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120);
            $table->string('locale', 8)->default('bn');
            $table->text('value');
            $table->timestamps();
            $table->unique(['slug', 'locale']);
        });

        $titles = [
            'site.name' => 'Adda',
            'site.tagline' => 'বাংলাদেশের আড্ডা',
            'site.footer_tagline' => 'কথা বলুন, গল্প ভাগ করুন, আপনজন খুঁজে নিন।',
            'site.footer_location' => 'বাংলাদেশ থেকে, সবার জন্য',
            'nav.about' => 'পরিচিতি',
            'nav.destinations' => 'বাংলাদেশ',
            'nav.login' => 'প্রবেশ করুন',
            'nav.feed' => 'ফিড',
            'nav.reels' => 'রিলস',
            'nav.market' => 'মার্কেট',
            'nav.spaces' => 'কমিউনিটি',
            'nav.live' => 'লাইভ',
            'nav.notifications' => 'নোটিফিকেশন',
            'nav.security' => 'নিরাপত্তা',
            'nav.profile' => 'প্রোফাইল',
            'nav.logout' => 'লগ আউট',
            'nav.site_titles' => 'শিরোনাম সম্পাদনা',
            'landing.page_title' => 'বাংলাদেশের আড্ডা',
            'landing.hero.kicker' => 'বাংলাদেশকে ঘিরে, মানুষের জন্য',
            'landing.hero.title_first' => 'গল্পের টানে,',
            'landing.hero.title_second' => 'আড্ডার ঠিকানায়।',
            'landing.hero.description' => 'নিজের মানুষদের খুঁজে নিন, প্রতিদিনের গল্প ভাগ করুন, আর বাংলাদেশের নানা প্রান্তের সঙ্গে যুক্ত থাকুন।',
            'landing.hero.cta' => 'আপনার আড্ডা শুরু করুন',
            'landing.hero.discover' => 'আরও জানুন',
            'landing.hero.footnote' => 'পরিচিত মানুষ, নতুন গল্প, এক উষ্ণ কমিউনিটি',
            'landing.hero.index' => 'বাংলাদেশের গল্প',
            'landing.welcome.kicker' => 'Adda-তে স্বাগতম',
            'landing.welcome.title_first' => 'কথা হোক আপন ভাষায়,',
            'landing.welcome.title_second' => 'সম্পর্ক থাকুক আপনজনের।',
            'landing.welcome.description' => 'Adda হলো বন্ধুত্ব, কমিউনিটি আর নিজের মতো করে গল্প বলার একটি সহজ জায়গা। বন্ধুদের সঙ্গে যুক্ত হোন, ছবি-ভিডিও ভাগ করুন, আপনার আগ্রহের গ্রুপে যোগ দিন—সবকিছু বাংলার প্রাণখোলা আন্তরিকতায়।',
            'landing.features.kicker' => 'এক আড্ডায় অনেক কিছু',
            'landing.features.title_first' => 'আপনার জগত,',
            'landing.features.title_second' => 'আপনার মানুষের সঙ্গে।',
            'landing.features.description' => 'বন্ধুদের খবর থেকে নতুন কমিউনিটি—Adda-তে আপনার পছন্দের সব কথোপকথন একসঙ্গে।',
            'landing.feature.friends' => 'বন্ধুদের সঙ্গে থাকুন',
            'landing.feature.community' => 'নিজের কমিউনিটি গড়ুন',
            'landing.feature.chat' => 'কথা বলুন সরাসরি',
            'landing.feature.discover' => 'নতুন কিছু আবিষ্কার করুন',
            'landing.feature.friends_description' => 'পোস্ট, ছবি আর ছোট ছোট মুহূর্তে দিনটা ভাগ করে নিন।',
            'landing.feature.community_description' => 'আগ্রহের মানুষদের নিয়ে গ্রুপ ও পেজে একসঙ্গে হন।',
            'landing.feature.chat_description' => 'প্রিয় মানুষদের সঙ্গে ব্যক্তিগত চ্যাটে যোগাযোগ রাখুন।',
            'landing.feature.discover_description' => 'রিলস, লাইভ আর শেয়ার করা গল্পে খুঁজে নিন নতুন অনুপ্রেরণা।',
            'landing.places.kicker' => 'আমাদের বাংলাদেশ',
            'landing.places.title_first' => 'এ দেশের গল্প',
            'landing.places.title_second' => 'কখনো ফুরোয় না।',
            'landing.places.description' => 'সমুদ্রের ঢেউ থেকে নদীর বুক, ইতিহাসের ইট থেকে বনের সবুজ—বাংলাদেশের প্রতিটি প্রান্তেই লুকিয়ে আছে ভাগ করে নেওয়ার মতো গল্প।',
            'landing.places.credit' => 'ছবিগুলো Wikimedia Commons থেকে, সংশ্লিষ্ট Creative Commons লাইসেন্সে ব্যবহৃত।',
            'landing.places.credits_link' => 'ছবির স্বীকৃতি ও লাইসেন্স',
            'landing.join.kicker' => 'আপনার আড্ডার জায়গা',
            'landing.join.title_first' => 'একটা হ্যালো থেকেই',
            'landing.join.title_second' => 'শুরু হোক নতুন গল্প।',
            'landing.join.description' => 'বন্ধুদের সঙ্গে যুক্ত হোন, নিজের কমিউনিটি গড়ুন, আর Adda-তে প্রতিদিনের গল্প ভাগ করুন।',
            'landing.join.cta' => 'চলুন, শুরু করি',
            'landing.destination.cox.title' => 'Cox’s Bazar',
            'landing.destination.cox.region' => 'চট্টগ্রাম বিভাগ',
            'landing.destination.cox.description' => 'সমুদ্র, সোনালি বালু আর দিগন্তজোড়া আকাশ—বাংলাদেশের উপকূলের এক অনন্য গল্প।',
            'landing.destination.lalbagh.title' => 'লালবাগ কেল্লা',
            'landing.destination.lalbagh.region' => 'পুরান ঢাকা',
            'landing.destination.lalbagh.description' => 'মুঘল স্থাপত্য, ইতিহাস আর পুরান ঢাকার প্রাণ—অতীতের সঙ্গে বর্তমানের দেখা।',
            'landing.destination.ratargul.title' => 'রাতারগুল',
            'landing.destination.ratargul.region' => 'সিলেট',
            'landing.destination.ratargul.description' => 'জল, বন আর নৌকার নীরব ছন্দে বাংলাদেশের সবুজ প্রকৃতির এক আশ্চর্য অধ্যায়।',
            'landing.destination.padma.title' => 'পদ্মার পাড়',
            'landing.destination.padma.region' => 'বাংলাদেশ',
            'landing.destination.padma.description' => 'নদী, নৌকা আর বিস্তৃত আকাশে বয়ে চলে বাংলার প্রতিদিনের জীবন।',
            'auth.page_title' => 'প্রবেশ করুন',
            'auth.visual.kicker' => 'বাংলাদেশের গল্প, আপনার ভাষায়',
            'auth.visual.title_first' => 'দূরত্ব কমুক,',
            'auth.visual.title_second' => 'আড্ডা জমুক।',
            'auth.visual.description' => 'নিজের মানুষদের সঙ্গে থাকুন—দেশের যেখানেই থাকুন না কেন।',
            'auth.welcome' => 'আপনার কমিউনিটিতে স্বাগতম',
            'auth.title' => 'আড্ডায় যোগ দিন',
            'auth.description' => 'প্রবেশ করুন অথবা নতুন অ্যাকাউন্ট খুলুন।',
            'auth.email' => 'ইমেইল',
            'auth.password' => 'পাসওয়ার্ড',
            'auth.login_cta' => 'প্রবেশ করুন',
            'auth.forgot_password' => 'পাসওয়ার্ড ভুলে গেছেন?',
            'auth.signup_prompt' => 'অথবা নতুন করে শুরু করুন',
            'auth.name' => 'আপনার নাম',
            'auth.signup_cta' => 'নতুন অ্যাকাউন্ট তৈরি করুন',
            'auth.privacy' => 'আপনার অ্যাকাউন্ট সুরক্ষিত রাখতে শক্তিশালী পাসওয়ার্ড ব্যবহার করুন।',
            'feed.page_title' => 'বন্ধুদের আড্ডা',
            'feed.kicker' => 'আপনার কমিউনিটি',
            'feed.description' => 'নতুন পোস্ট, গল্প আর বন্ধুদের আপডেট একসঙ্গে দেখুন।',
            'feed.search' => 'নামের মাধ্যমে খুঁজুন',
            'feed.stories' => 'গল্প',
            'security.page_title' => 'অ্যাকাউন্ট নিরাপত্তা',
            'security.heading' => 'নিরাপত্তা ও সাম্প্রতিক প্রবেশ',
            'security.description' => 'অ্যাকাউন্ট সুরক্ষিত রাখুন এবং আপনার সফল প্রবেশের আনুমানিক অবস্থান দেখুন।',
            'security.two_factor' => 'দুই-ধাপ যাচাইকরণ',
            'security.map_title' => 'প্রবেশের আনুমানিক অবস্থান',
            'security.history' => 'প্রবেশের ইতিহাস',
            'security.monitoring' => 'Wazuh ও XDR পর্যবেক্ষণ',
            'page.reset_password' => 'পাসওয়ার্ড রিসেট',
            'page.challenge' => 'আপনার কোড লিখুন',
            'page.forgot_password' => 'পাসওয়ার্ড ভুলে গেছেন?',
            'page.spaces' => 'গ্রুপ ও পেজ',
            'page.post' => 'পোস্ট',
            'page.reels' => 'রিলস',
            'page.market' => 'মার্কেটপ্লেস',
            'page.live' => 'লাইভ ভিডিও',
            'page.live.description' => 'একটি রুম শুরু করুন, তারপর তার লিংক পোস্ট বা চ্যাটে শেয়ার করুন।',
            'page.live.start' => 'লাইভ রুম শুরু করুন',
            'page.notifications' => 'নোটিফিকেশন',
            'page.profile' => 'প্রোফাইল',
            'page.chat' => 'চ্যাট',
            'page.publish' => 'পোস্ট প্রকাশ করুন',
            'admin.site_titles' => 'শিরোনাম সম্পাদনা',
            'admin.site_titles.description' => 'ওয়েবসাইটের শিরোনাম ও নেভিগেশন লেখা এখানে সম্পাদনা করুন।',
            'admin.site_titles.save' => 'সব শিরোনাম সংরক্ষণ করুন',
        ];

        $now = now();
        DB::table('site_titles')->insert(array_map(
            fn (string $slug, string $value): array => [
                'slug' => $slug,
                'locale' => 'bn',
                'value' => $value,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            array_keys($titles),
            array_values($titles),
        ));
    }

    public function down(): void
    {
        Schema::dropIfExists('site_titles');
    }
};
