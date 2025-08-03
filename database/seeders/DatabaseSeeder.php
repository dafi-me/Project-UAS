<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Account;
use App\Models\Gender;
use App\Models\Item;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        Gender::create([
            'gender_desc' => 'Male'
        ]);

        Gender::create([
            'gender_desc' => 'Female'
        ]);

        Role::create([
            'role_name' => 'Admin'
        ]);

        Role::create([
            'role_name' => 'User'
        ]);

        Item::create([
            'item_name' => 'Vegetable 1',
            'item_desc' => 'Vegetables are part of plans that are consume by humans or other animals as food',
            'price' => '100000',
            'image' => 'https://www.pngkey.com/png/detail/974-9744755_chinese-cabbage-vegetable-cartoon-cartoon-cabbage.png'
        ]);

        Item::create([
            'item_name' => 'Vegetable 2',
            'item_desc' => 'Vegetables are part of plans that are consume by humans or other animals as food',
            'price' => '200000',
            'image' => 'https://www.pngkey.com/png/detail/974-9744755_chinese-cabbage-vegetable-cartoon-cartoon-cabbage.png'
        ]);

        Item::create([
            'item_name' => 'Vegetable 3',
            'item_desc' => 'Vegetables are part of plans that are consume by humans or other animals as food',
            'price' => '300000',
            'image' => 'https://www.pngkey.com/png/detail/974-9744755_chinese-cabbage-vegetable-cartoon-cartoon-cabbage.png'
        ]);

        Item::create([
            'item_name' => 'Vegetable 4',
            'item_desc' => 'Vegetables are part of plans that are consume by humans or other animals as food',
            'price' => '400000',
            'image' => 'https://www.pngkey.com/png/detail/974-9744755_chinese-cabbage-vegetable-cartoon-cartoon-cabbage.png'
        ]);

        Item::create([
            'item_name' => 'Vegetable 5',
            'item_desc' => 'Vegetables are part of plans that are consume by humans or other animals as food',
            'price' => '500000',
            'image' => 'https://www.pngkey.com/png/detail/974-9744755_chinese-cabbage-vegetable-cartoon-cartoon-cabbage.png'
        ]);

        Item::create([
            'item_name' => 'Vegetable 6',
            'item_desc' => 'Vegetables are part of plans that are consume by humans or other animals as food',
            'price' => '600000',
            'image' => 'https://www.pngkey.com/png/detail/974-9744755_chinese-cabbage-vegetable-cartoon-cartoon-cabbage.png'
        ]);

        Item::create([
            'item_name' => 'Vegetable 7',
            'item_desc' => 'Vegetables are part of plans that are consume by humans or other animals as food',
            'price' => '700000',
            'image' => 'https://www.pngkey.com/png/detail/974-9744755_chinese-cabbage-vegetable-cartoon-cartoon-cabbage.png'
        ]);

        Item::create([
            'item_name' => 'Vegetable 8',
            'item_desc' => 'Vegetables are part of plans that are consume by humans or other animals as food',
            'price' => '800000',
            'image' => 'https://www.pngkey.com/png/detail/974-9744755_chinese-cabbage-vegetable-cartoon-cartoon-cabbage.png'
        ]);

        Item::create([
            'item_name' => 'Vegetable 9',
            'item_desc' => 'Vegetables are part of plans that are consume by humans or other animals as food',
            'price' => '900000',
            'image' => 'https://webstockreview.net/images/cabbage-clipart-vector-10.jpg'
        ]);

        Item::create([
            'item_name' => 'Vegetable 10',
            'item_desc' => 'Vegetables are part of plans that are consume by humans or other animals as food',
            'price' => '1000000',
            'image' => 'https://webstockreview.net/images/cabbage-clipart-vector-10.jpg'
        ]);

        Item::create([
            'item_name' => 'Vegetable 11',
            'item_desc' => 'Vegetables are part of plans that are consume by humans or other animals as food',
            'price' => '1100000',
            'image' => 'https://webstockreview.net/images/cabbage-clipart-vector-10.jpg'
        ]);

        Item::create([
            'item_name' => 'Vegetable 12',
            'item_desc' => 'Vegetables are part of plans that are consume by humans or other animals as food',
            'price' => '1200000',
            'image' => 'https://webstockreview.net/images/cabbage-clipart-vector-10.jpg'
        ]);

        Item::create([
            'item_name' => 'Vegetable 13',
            'item_desc' => 'Vegetables are part of plans that are consume by humans or other animals as food',
            'price' => '1300000',
            'image' => 'https://webstockreview.net/images/cabbage-clipart-vector-10.jpg'
        ]);

        Item::create([
            'item_name' => 'Vegetable 14',
            'item_desc' => 'Vegetables are part of plans that are consume by humans or other animals as food',
            'price' => '1400000',
            'image' => 'https://webstockreview.net/images/cabbage-clipart-vector-10.jpg'
        ]);

        Item::create([
            'item_name' => 'Vegetable 15',
            'item_desc' => 'Vegetables are part of plans that are consume by humans or other animals as food',
            'price' => '1500000',
            'image' => 'https://webstockreview.net/images/cabbage-clipart-vector-10.jpg'
        ]);

        Item::create([
            'item_name' => 'Vegetable 16',
            'item_desc' => 'Vegetables are part of plans that are consume by humans or other animals as food',
            'price' => '1600000',
            'image' => 'https://webstockreview.net/images/cabbage-clipart-vector-10.jpg'
        ]);

        User::create([
            'role_id' => '1',
            'gender_id' => '1',
            'first_name' => 'Kadafi',
            'last_name' => 'Azis',
            'email' => 'groceryadmin@gmail.com',
            'display_picture_link' => 'https://cdn.5bestthings.com/wp-content/uploads/2020/04/people-2202472_1920.jpg',
            'password' => bcrypt('@Password1'),
        ]);

    }
}
