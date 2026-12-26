<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'places' => [
                [
                    'title_key' => 'landing.destination.cox',
                    'name' => 'Cox’s Bazar',
                    'region' => 'চট্টগ্রাম বিভাগ',
                    'image' => 'images/bangladesh/cox-bazar.jpg',
                    'description' => 'সমুদ্র, সোনালি বালু আর দিগন্তজোড়া আকাশ—বাংলাদেশের উপকূলের এক অনন্য গল্প।',
                    'credit' => 'Tanweer Morshed · CC BY-SA 3.0',
                    'source' => 'https://commons.wikimedia.org/wiki/File:Cox%27s_Bazar_sea_beach_01.jpg',
                ],
                [
                    'title_key' => 'landing.destination.lalbagh',
                    'name' => 'লালবাগ কেল্লা',
                    'region' => 'পুরান ঢাকা',
                    'image' => 'images/bangladesh/lalbagh-fort.jpg',
                    'description' => 'মুঘল স্থাপত্য, ইতিহাস আর পুরান ঢাকার প্রাণ—অতীতের সঙ্গে বর্তমানের দেখা।',
                    'credit' => 'Shmunmun · CC BY-SA 3.0',
                    'source' => 'https://commons.wikimedia.org/wiki/File:Lalbagh_Kella_(Lalbagh_Fort)_Dhaka_Bangladesh_2011_36.JPG',
                ],
                [
                    'title_key' => 'landing.destination.ratargul',
                    'name' => 'রাতারগুল',
                    'region' => 'সিলেট',
                    'image' => 'images/bangladesh/ratargul.jpg',
                    'description' => 'জল, বন আর নৌকার নীরব ছন্দে বাংলাদেশের সবুজ প্রকৃতির এক আশ্চর্য অধ্যায়।',
                    'credit' => 'Abdulmominbd · CC BY-SA 4.0',
                    'source' => 'https://commons.wikimedia.org/wiki/File:Ratargul_0276.jpg',
                ],
                [
                    'title_key' => 'landing.destination.padma',
                    'name' => 'পদ্মার পাড়',
                    'region' => 'বাংলাদেশ',
                    'image' => 'images/bangladesh/padma-river.jpg',
                    'description' => 'নদী, নৌকা আর বিস্তৃত আকাশে বয়ে চলে বাংলার প্রতিদিনের জীবন।',
                    'credit' => 'Ashikul Islam Anik · CC BY 4.0',
                    'source' => 'https://commons.wikimedia.org/wiki/File:Padma_River,_Bangladesh.jpg',
                ],
            ],
        ]);
    }
}
