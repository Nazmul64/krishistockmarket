<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $blogUploadDir = public_path('upload/blogs');
        if (!File::isDirectory($blogUploadDir)) {
            File::makeDirectory($blogUploadDir, 0777, true, true);
        }

        // Copy real local images into public/upload/blogs/
        $sourceImages = [
            'blog_sample_1.jpg' => public_path('upload/slider/1679081809mocqo.jpg'),
            'blog_sample_2.jpg' => public_path('upload/slider/1679081809NaHnE.jpg'),
            'blog_sample_3.jpg' => public_path('upload/slider/1679081809PiS4V.jpg'),
            'blog_sample_4.jpg' => public_path('upload/slider/1681488670wHdZM-main.jpg'),
            'blog_sample_5.jpg' => public_path('upload/slider/1786000363IhW5w.jpg'),
            'blog_sample_6.jpg' => public_path('upload/slider/1787083264_2_QRgvn.jpg'),
        ];

        foreach ($sourceImages as $destName => $srcPath) {
            $destPath = $blogUploadDir . '/' . $destName;
            if (!File::exists($destPath) && File::exists($srcPath)) {
                File::copy($srcPath, $destPath);
            }
        }

        // 1. Seed Blog Categories
        $categoriesData = [
            [
                'name' => 'আধুনিক কৃষি',
                'description' => 'স্মার্ট ফার্মিং, আধুনিক কৃষি প্রযুক্তি ও উচ্চফলনশীল চাষাবাদ বিষয়ক আর্টিকেল।',
                'sort_order' => 1,
            ],
            [
                'name' => 'অর্গানিক ও নিরাপদ খাদ্য',
                'description' => 'বিষমুক্ত সবজি, অর্গানিক চাল-ডাল ও স্বাস্থ্যকর খাদ্য উৎপাদন সম্পর্কিত তথ্য।',
                'sort_order' => 2,
            ],
            [
                'name' => 'বিনিয়োগ ও খামার ব্যবস্থাপনা',
                'description' => 'কৃষি বিনিয়োগ, জমি ও খামার পরিকল্পনা এবং লাভজনক ব্যবসা গাইড।',
                'sort_order' => 3,
            ],
            [
                'name' => 'মাঠ পর্যায়ের সংবাদ',
                'description' => 'ই-কৃষি সেবার নতুন আউটলেট, কার্যক্রম ও মাঠ পর্যায়ের সাফল্যের গল্প।',
                'sort_order' => 4,
            ],
            [
                'name' => 'কৃষি টিপস ও গাইড',
                'description' => 'মৌসুমি ফসল পরিচর্যা, সার ব্যবস্থাপনা ও রোগবালাই দমনের সহজ পরামর্শ।',
                'sort_order' => 5,
            ],
        ];

        $categories = [];
        foreach ($categoriesData as $catData) {
            $existing = BlogCategory::where('name', $catData['name'])->first();
            if ($existing) {
                $categories[$catData['name']] = $existing;
            } else {
                $categories[$catData['name']] = BlogCategory::create([
                    'name' => $catData['name'],
                    'slug' => BlogCategory::generateUniqueSlug($catData['name']),
                    'description' => $catData['description'],
                    'status' => 1,
                    'sort_order' => $catData['sort_order'],
                ]);
            }
        }

        $adminUser = User::whereIn('role', ['super_admin', 'admin'])->first() ?: User::first();

        // 2. Seed Sample Blogs with Pictures & Clickable Tags
        $blogsData = [
            [
                'category' => 'আধুনিক কৃষি',
                'title' => 'স্মার্ট ফার্মিং ও আধুনিক প্রযুক্তিতে ধান চাষে দ্বিগুণ ফলন',
                'image' => 'blog_sample_1.jpg',
                'short_description' => 'সঠিক বীজ নির্বাচন, মাটি পরীক্ষা এবং আধুনিক সেচ ব্যবস্থাপনার মাধ্যমে কীভাবে ধানের ফলন উল্লেখযোগ্য হারে বাড়ানো যায় তা জানুন।',
                'description' => "বাংলাদেশের কৃষি খাতে এখন আধুনিক প্রযুক্তির ছোঁয়া লেগেছে। প্রচলিত পদ্ধতির পাশাপাশি স্মার্ট ফার্মিং ও সঠিক সার ব্যবস্থাপনা প্রয়োগ করে কৃষকরা আগের চেয়ে অনেক বেশি ফলন পাচ্ছেন।\n\nসঠিক সময়ে জমি প্রস্তুত করা, মানসম্মত প্রত্যয়িত বীজ ব্যবহার এবং সুষম জৈব ও রাসায়নিক সারের সমন্বয় ধান চাষের মূল চাবিকাঠি। নিয়মিত ক্ষেত পরিদর্শন ও আগাছা দমন করলে রোগবালাইয়ের আক্রমণ অনেক কমে যায়।\n\nই-কৃষি সেবা মাঠ পর্যায়ে কৃষকদের জন্য আধুনিক কৃষি পরামর্শ ও মানসম্মত উপকরণ সরবরাহ করে যাচ্ছে, যাতে প্রতিটি কৃষক লাভজনক চাষাবাদ করতে পারেন।",
                'tags' => 'কৃষি, ধান চাষ, স্মার্ট ফার্মিং, আধুনিক কৃষি',
                'is_featured' => true,
                'views' => 245,
            ],
            [
                'category' => 'অর্গানিক ও নিরাপদ খাদ্য',
                'title' => 'পরিবারের সুস্বাস্থ্যের জন্য কেন বেছে নেবেন বিষমুক্ত অর্গানিক পণ্য?',
                'image' => 'blog_sample_2.jpg',
                'short_description' => 'দৈনন্দিন খাদ্যতালিকায় রাসায়নিকমুক্ত চাল, ডাল, তেল ও মশলার গুরুত্ব এবং খাঁটি পণ্য চেনার উপায়।',
                'description' => "বর্তমান সময়ে ভেজাল ও রাসায়নিকযুক্ত খাবারের ভিড়ে পরিবারের জন্য নিরাপদ খাদ্য নিশ্চিত করা সবচেয়ে বড় চ্যালেঞ্জ। অর্গানিক পদ্ধতিতে উৎপাদিত খাদ্যশস্য শুধু পুষ্টিকরই নয়, দীর্ঘমেয়াদি স্বাস্থ্যঝুঁকিও কমায়।\n\nসরাসরি কৃষকের মাঠ থেকে সংগৃহীত এবং মান নিয়ন্ত্রিত প্রক্রিয়ায় প্যাকেটজাত চাল, ডাল, সরিষার তেল ও মশলা খাবারের আসল স্বাদ ও পুষ্টিগুণ বজায় রাখে।\n\nই-কৃষি সেবার মাসিক বাজার ও সুপারশপ আউটলেটে প্রতিটি পণ্য যাচাই করে গ্রাহকদের হাতে পৌঁছে দেওয়া হয়।",
                'tags' => 'অর্গানিক, নিরাপদ খাদ্য, সুপারশপ, ই-কৃষি সেবা',
                'is_featured' => true,
                'views' => 189,
            ],
            [
                'category' => 'বিনিয়োগ ও খামার ব্যবস্থাপনা',
                'title' => 'কৃষি ও প্রপার্টি খাতে নিরাপদ বিনিয়োগের ৫টি কার্যকরী কৌশল',
                'image' => 'blog_sample_3.jpg',
                'short_description' => 'সঠিক পরিকল্পনা ও যাচাইকৃত প্রজেক্টে বিনিয়োগের মাধ্যমে দীর্ঘমেয়াদি ও স্থিতিশীল মুনাফা অর্জনের গাইডলাইন।',
                'description' => "নিরাপদ ও হালাল বিনিয়োগের ক্ষেত্রে কৃষিভিত্তিক প্রজেক্ট এবং যাচাইকৃত জমি-প্রপার্টি বর্তমানে অন্যতম নির্ভরযোগ্য মাধ্যম। তবে যেকোনো বিনিয়োগের আগে প্রজেক্টের স্বচ্ছতা, আইনি কাগজপত্র এবং ব্যবস্থাপনা দক্ষতা যাচাই করা অত্যন্ত জরুরি।\n\n১. প্রজেক্টের বাস্তব অবস্থান ও দলিলপত্র যাচাই করুন।\n২. ঝুঁকি কমাতে এক জায়গায় সব অর্থ না রেখে বহুমুখী খাতে বিনিয়োগ করুন।\n৩. নিয়মিত আয়-ব্যয়ের রিপোর্ট ও মনিটরিং ব্যবস্থা আছে কিনা নিশ্চিত হন।\n৪. অভিজ্ঞ ও নিবন্ধিত প্রতিষ্ঠানের সাথে যুক্ত হোন।\n৫. দীর্ঘমেয়াদি লক্ষ্য নির্ধারণ করে ধাপে ধাপে এগিয়ে যান।",
                'tags' => 'বিনিয়োগ, কৃষি, খামার ব্যবস্থাপনা, ই-কৃষি সেবা',
                'is_featured' => false,
                'views' => 164,
            ],
            [
                'category' => 'মাঠ পর্যায়ের সংবাদ',
                'title' => 'ঢাকায় ই-কৃষি সেবার নতুন সুপারশপ আউটলেট ও গ্রাহক সেবা কার্যক্রম',
                'image' => 'blog_sample_4.jpg',
                'short_description' => 'নিত্যপ্রয়োজনীয় বাজার আরও সহজলভ্য করতে নতুন শাখায় শুরু হলো সরাসরি খামার থেকে সংগৃহীত পণ্যের সম্ভার।',
                'description' => "গ্রাহকদের দোরগোড়ায় সাশ্রয়ী মূল্যে খাঁটি ও নিরাপদ পণ্য পৌঁছে দিতে ই-কৃষি সেবা নিয়মিত নতুন আউটলেট সম্প্রসারণ করছে। আমাদের প্রতিটি আউটলেটে মাসিক বাজার, তাজা চাল-ডাল, ভোজ্যতেল ও দৈনন্দিন সুপারশপ পণ্য এক ছাদের নিচে পাওয়া যাচ্ছে।\n\nমেম্বারশিপ কার্ডধারী গ্রাহকরা প্রতিটি কেনাকাটায় বিশেষ ডিসকাউন্ট ও ক্যাশব্যাক সুবিধা উপভোগ করতে পারবেন। পাশাপাশি অনলাইন অর্ডারের মাধ্যমে দ্রুত হোম ডেলিভারি সেবাও চালু রয়েছে।",
                'tags' => 'সুপারশপ, ই-কৃষি সেবা, সংবাদ, নিরাপদ খাদ্য',
                'is_featured' => false,
                'views' => 132,
            ],
            [
                'category' => 'কৃষি টিপস ও গাইড',
                'title' => 'ছাদবাগান ও ঘরোয়া সবজি চাষে জৈব সার তৈরির সহজ পদ্ধতি',
                'image' => 'blog_sample_5.jpg',
                'short_description' => 'রান্নাঘরের প্রতিদিনের বর্জ্য থেকেই ঘরে বসে তৈরি করুন পুষ্টিসমৃদ্ধ কম্পোস্ট ও জৈব সার।',
                'description' => "শহরের ব্যস্ত জীবনে ছাদবাগান এখন শুধু শখ নয়, পরিবারের জন্য টাটকা সবজি পাওয়ার চমৎকার মাধ্যম। রাসায়নিক সারের বদলে ঘরে তৈরি কম্পোস্ট সার ব্যবহার করলে গাছের বৃদ্ধি ভালো হয় এবং মাটির উর্বরতা দীর্ঘদিন অটুট থাকে।\n\nসবজির খোসা, ফলের অবশিষ্টাংশ, শুকনো পাতা ও সামান্য মাটি একটি ছিদ্রযুক্ত পাত্রে স্তরে স্তরে রেখে নিয়মিত হালকা আর্দ্রতা বজায় রাখলে ৪৫ থেকে ৬০ দিনের মধ্যেই চমৎকার জৈব সার তৈরি হয়ে যায়।",
                'tags' => 'অর্গানিক, কৃষি, ছাদবাগান, স্মার্ট ফার্মিং',
                'is_featured' => false,
                'views' => 118,
            ],
            [
                'category' => 'আধুনিক কৃষি',
                'title' => 'শীতকালীন সবজি চাষে রোগবালাই দমন ও পরিচর্যার সঠিক নিয়ম',
                'image' => 'blog_sample_6.jpg',
                'short_description' => 'ফুলকপি, বাঁধাকপি, টমেটো ও শিম চাষে পোকার আক্রমণ রোধে জৈব বালাইনাশক ও আধুনিক পরিচর্যা টিপস।',
                'description' => "শীত মৌসুমে বাংলাদেশের বিভিন্ন অঞ্চলে ব্যাপক হারে সবজি চাষ হয়। তবে কুয়াশা ও তাপমাত্রা কমে যাওয়ার কারণে লেট ব্লাইট, জাবপোকা ও পাতা কোঁকড়ানো রোগের প্রকোপ বাড়তে পারে।\n\nসকালের রোদ উঠলে নিয়মিত ক্ষেত পর্যবেক্ষণ করা, ফেরোমন ফাঁদ ব্যবহার করা এবং প্রয়োজনে নিম তেলভিত্তিক জৈব বালাইনাশক স্প্রে করলে পরিবেশবান্ধব উপায়ে ফসল সুরক্ষিত রাখা সম্ভব।",
                'tags' => 'কৃষি, অর্গানিক, সবজি চাষ, আধুনিক কৃষি',
                'is_featured' => false,
                'views' => 97,
            ],
        ];

        foreach ($blogsData as $idx => $data) {
            if (Blog::where('title', $data['title'])->exists()) {
                continue;
            }

            $category = $categories[$data['category']] ?? collect($categories)->first();
            $blog = Blog::create([
                'blog_category_id' => $category->id,
                'user_id' => $adminUser ? $adminUser->id : null,
                'title' => $data['title'],
                'slug' => Blog::generateUniqueSlug($data['title']),
                'image' => $data['image'],
                'short_description' => $data['short_description'],
                'description' => $data['description'],
                'tags' => $data['tags'],
                'views' => $data['views'],
                'status' => 1,
                'is_featured' => $data['is_featured'],
                'published_at' => now()->subDays(count($blogsData) - $idx),
            ]);

            $blog->syncTagsFromString($data['tags']);
        }
    }
}
