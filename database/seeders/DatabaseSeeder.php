<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Invoice;
use App\Models\Member;
use App\Models\Product;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' =>'Administrator1',
            'email'=>'admin@gmail.com',
            'level'=>'Admin',
            'password'=> bcrypt('1235')
        ]);
        User::create([
            'name' =>'Raden',
            'email'=>'raden@gmail.com',
            'level'=>'Admin',
            'password'=> bcrypt('123')
        ]);

        User::create([
            'name'=>'Member1',
            'email'=>'member1@gmail.com',
            'level'=>'Member',
            'password'=> bcrypt('123')
        ]);
        User::create([
            'name'=>'Dian',
            'email'=>'dian@gmail.com',
            'level'=>'Member',
            'password'=> bcrypt('1234')
        ]);

        Member::create([
            'name'=>'Member1',
            // 'gender'=>'L',
            // 'birthday'=>'2002-07-08',
            'address'=>'Jakarta',
            'number_phone'=>'08456876576',
            'users_id'=> 3,
            // 'foto' => 'epomaker.jpg'

        ]);
        Member::create([
            'name'=>'Jahrodin',
            // 'gender'=>'L',
            // 'birthday'=>'2002-07-08',
            'address'=>'Sindang Palay',
            'number_phone'=>'0854567876543',
            'users_id'=> 4,
            // 'foto' => 'epomaker.jpg'

        ]);

        Category::create([
            'name'=>'Tshirt'
        ]);
        Category::create([
            'name'=>'Pants'
        ]);
        Category::create([
            'name'=>'Accessories'
        ]);

        Product::create([
            'name'=>'Dickies 874',
            'price'=>50000,
            'description'=>'Used Good Condition',
            'image'=>'dc.jpg',
            'categories_id'=>1,
        ]);
        Product::create([
            'name'=>'Dickies Double Knee',
            'price'=>51500,
            'description'=>'Used Good Condition',
            'image'=>'dickiess db.jpg',
            'categories_id'=>2,
        ]);
        Product::create([
            'name'=>'Dystopia Dog',
            'price'=>50000,
            'description'=>'Used Good Condition',
            'image'=>'dystopia.jpg',
            'categories_id'=>3,
        ]);
        Product::create([
            'name'=>'Sticker THXSMN',
            'price'=>20000,
            'description'=>'New',
            'image'=>'sticker.jpg',
            'categories_id'=>4,
        ]);
    }
}
