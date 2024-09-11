<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        DB::table('countries')->insert(
            [
                [
                    "country_code" => "AU",
                    "currency" => "AUD",
                    "country_name" => "Australia",
                    "image_url" => "https://flagcdn.com/w320/au.png",
                ],
                [
                    "country_code" => "BG",
                    "currency" => "BGN",
                    "country_name" => "Bulgaria",
                    "image_url" => "https://flagcdn.com/w320/bg.png",
                ],
                [
                    "country_code" => "CA",
                    "currency" => "CAD",
                    "country_name" => "Canada",
                    "image_url" => "https://flagcdn.com/w320/ca.png",
                ],
                [
                    "country_code" => "CN",
                    "currency" => "CNY",
                    "country_name" => "China",
                    "image_url" => "https://flagcdn.com/w320/cn.png",
                ],
                [
                    "country_code" => "CZ",
                    "currency" => "CZK",
                    "country_name" => "Czechia",
                    "image_url" => "https://flagcdn.com/w320/cz.png",
                ],
                [
                    "country_code" => "DE",
                    "currency" => "EUR",
                    "country_name" => "Germany",
                    "image_url" => "https://flagcdn.com/w320/de.png",
                ],

                [
                    "country_code" => "FI",
                    "currency" => "EUR",
                    "country_name" => "Finland",
                    "image_url" => "https://flagcdn.com/w320/fi.png",
                ],
                [
                    "country_code" => "FR",
                    "currency" => "EUR",
                    "country_name" => "France",
                    "image_url" => "https://flagcdn.com/w320/fr.png",
                ],

                [
                    "country_code" => "GE",
                    "currency" => "GEL",
                    "country_name" => "Georgia",
                    "image_url" => "https://flagcdn.com/w320/ge.png",
                ],
                [
                    "country_code" => "HU",
                    "currency" => "HUF",
                    "country_name" => "Hungary",
                    "image_url" => "https://flagcdn.com/w320/hu.png",
                ],

                [
                    "country_code" => "IN",
                    "currency" => "INR",
                    "country_name" => "India",
                    "image_url" => "https://flagcdn.com/w320/in.png",
                ],
                [
                    "country_code" => "IE",
                    "currency" => "EUR",
                    "country_name" => "Ireland",
                    "image_url" => "https://flagcdn.com/w320/ie.png",
                ],
                [
                    "country_code" => "IT",
                    "currency" => "EUR",
                    "country_name" => "Italy",
                    "image_url" => "https://flagcdn.com/w320/it.png",
                ],
                [
                    "country_code" => "KG",
                    "currency" => "KGS",
                    "country_name" => "Kyrgyzstan",
                    "image_url" => "https://flagcdn.com/w320/kg.png",
                ],

                [
                    "country_code" => "LV",
                    "currency" => "EUR",
                    "country_name" => "Latvia",
                    "image_url" => "https://flagcdn.com/w320/lv.png",
                ],
                [
                    "country_code" => "LT",
                    "currency" => "EUR",
                    "country_name" => "Lithuania",
                    "image_url" => "https://flagcdn.com/w320/lt.png",
                ],
                [
                    "country_code" => "MT",
                    "currency" => "EUR",
                    "country_name" => "Malta",
                    "image_url" => "https://flagcdn.com/w320/mt.png",
                ],
                [
                    "country_code" => "MY",
                    "currency" => "MYR",
                    "country_name" => "Malaysia",
                    "image_url" => "https://flagcdn.com/w320/my.png",
                ],
                [
                    "country_code" => "NZ",
                    "currency" => "NZD",
                    "country_name" => "New Zealand",
                    "image_url" => "https://flagcdn.com/w320/nz.png",
                ],
                [
                    "country_code" => "NL",
                    "currency" => "EUR",
                    "country_name" => "Netherlands",
                    "image_url" => "https://flagcdn.com/w320/nl.png",
                ],
                [
                    "country_code" => "PL",
                    "currency" => "PLN",
                    "country_name" => "Poland",
                    "image_url" => "https://flagcdn.com/w320/pl.png",
                ],
                [
                    "country_code" => "RU",
                    "currency" => "RUB",
                    "country_name" => "Russia",
                    "image_url" => "https://flagcdn.com/w320/ru.png",
                ],
                [
                    "country_code" => "ES",
                    "currency" => "EUR",
                    "country_name" => "Spain",
                    "image_url" => "https://flagcdn.com/w320/es.png",
                ],
                [
                    "country_code" => "CH",
                    "currency" => "CHF",
                    "country_name" => "Switzerland",
                    "image_url" => "https://flagcdn.com/w320/ch.png",
                ],
                [
                    "country_code" => "SE",
                    "currency" => "SEK",
                    "country_name" => "Sweden",
                    "image_url" => "https://flagcdn.com/w320/se.png",
                ],
                [
                    "country_code" => "KR",
                    "currency" => "KRW",
                    "country_name" => "South Korea",
                    "image_url" => "https://flagcdn.com/w320/kr.png",
                ],
                [
                    "country_code" => "GB",
                    "currency" => "GBP",
                    "country_name" => "United Kingdom",
                    "image_url" => "https://flagcdn.com/w320/gb.png",
                ],
                [
                    "country_code" => "US",
                    "currency" => "USD",
                    "country_name" => "United States",
                    "image_url" => "https://flagcdn.com/w320/us.png",
                ],
                [
                    "country_code" => "AE",
                    "currency" => "AED",
                    "country_name" => "United Arab Emirates",
                    "image_url" => "https://flagcdn.com/w320/ae.png",
                ],
                [
                    "country_code" => "UA",
                    "currency" => "UAH",
                    "country_name" => "Ukraine",
                    "image_url" => "https://flagcdn.com/w320/ua.png",
                ],
                [
                    "country_code" => "UZ",
                    "currency" => "UZS",
                    "country_name" => "Uzbekistan",
                    "image_url" => "https://flagcdn.com/w320/uz.png",
                ],
            ]
        );
    }
}