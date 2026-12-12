<?php

declare(strict_types=1);

return [
    'resource' => [
        'label' => 'মেনু',
        'plural_label' => 'মেনুসমূহ',
        'name' => 'নাম',
        'locations' => 'অবস্থান',
        'no_locations' => 'কোনোটি নয়',
        'location_taken' => ':menu দ্বারা ব্যবহৃত',
        'items' => 'আইটেম',
        'is_visible' => 'দৃশ্যমান',
        'settings' => 'সেটিংস',
    ],
    'item_types' => [
        'link' => 'লিংক',
        'text' => 'টেক্সট',
        'route' => 'রুট',
    ],
    'form' => [
        'title' => 'শিরোনাম',
        'url' => 'URL',
        'route' => 'রুট',
        'route_parameters' => 'রুট প্যারামিটার',
        'open_in_new_tab' => 'নতুন ট্যাবে খুলুন',
        'advanced' => 'অ্যাডভান্সড',
        'rel' => 'Rel অ্যাট্রিবিউট',
        'icon' => 'আইকন',
        'classes' => 'CSS ক্লাস',
        'is_visible' => 'দৃশ্যমান',
    ],
    'items' => [
        'heading' => 'আইটেম',
        'toggle' => 'সাব-আইটেম দেখান/লুকান',
        'hidden' => 'লুকানো',
        'broken' => 'ভাঙা লিংক',
        'empty' => [
            'heading' => 'এই মেনুতে কোনো আইটেম নেই',
            'description' => 'তৈরি শুরু করতে লিংক, পেজ বা শিরোনাম যোগ করুন।',
        ],
    ],
    'actions' => [
        'add_item' => 'আইটেম যোগ করুন',
        'add_child' => 'ভিতরে :type যোগ করুন',
        'create' => [
            'heading' => ':type যোগ করুন',
        ],
        'delete' => [
            'description' => 'এর সাব-আইটেমটিও মুছে ফেলা হবে।|এর :countটি সাব-আইটেমও মুছে ফেলা হবে।',
        ],
        'reorder' => 'টেনে ক্রম বদলান',
        'duplicateItem' => 'ডুপ্লিকেট করুন',
        'moveUp' => 'উপরে নিন',
        'moveDown' => 'নিচে নিন',
        'indent' => 'ইন্ডেন্ট করুন',
        'unindent' => 'আউটডেন্ট করুন',
    ],
    'notifications' => [
        'duplicated' => [
            'title' => 'ডুপ্লিকেট করা হয়েছে',
        ],
        'move_rejected' => [
            'title' => 'এই আইটেমটি সেখানে রাখা যাবে না',
            'body' => 'মেনু আইটেম :depth স্তরের বেশি গভীরে নেস্ট করা যাবে না।|মেনু আইটেম :depth স্তরের বেশি গভীরে নেস্ট করা যাবে না।',
            'nesting' => 'এই মেনু আইটেমটি ওই আইটেমের ভিতরে নেস্ট করা যাবে না।',
        ],
    ],
    'validation' => [
        'url' => ':attribute অবশ্যই একটি ওয়েব ঠিকানা, পাথ, অথবা mailto: বা tel: লিংক হতে হবে।',
        'icon' => ':attribute অবশ্যই ইনস্টল করা কোনো আইকনের নাম হতে হবে, যেমন heroicon-o-home।',
        'route_parameters' => ':parameters রুট প্যারামিটারটি পূরণ করুন।|:parameters রুট প্যারামিটারগুলো পূরণ করুন।',
    ],
];
