<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    public function index(){
        // $products = [
        //     [
        //         "name" => "Monitor MSI",
        //         "description" => "Produk=Led Monitor Gaming MSI G255F 25180Hz Fhd IPS 1ms Hdmi DP,Berat=15000 gram",
        //         "image" => "msi.jpg",
        //         "price" => 500000,
        //     ],
        //     [
        //         "name" => "Keyboard EPO",
        //         "description" => "Produk=Led Monitor Gaming MSI G255F 25180Hz Fhd IPS 1ms Hdmi DP,Berat=15000 gram",
        //         "image" => "epomaker.jpg",
        //         "price" => 450000
        //     ],
        //     [
        //         "name" => "AMD RADEON RYZEN 7",
        //         "description" => "Produk=Led Monitor Gaming MSI G255F 25180Hz Fhd IPS 1ms Hdmi DP,Berat=15000 gram",
        //         "image" => "ryzen.jpg",
        //         "price" => 2300000
        //     ],
        // ];
        //     $monitor  = [

        //         [
        //             "name" => "Monitor",
        //             "description" => "Produk=Led Monitor Gaming MSI G255F 25180Hz Fhd IPS 1ms Hdmi DP,Berat=15000 gram",
        //             "image" => "msi.jpg",
        //             "price" => 250000
        //         ],
        //     ];
        //     $keyboard =[

        //         [
        //             "name" => "Headset Gaming",
        //             "description" => "Produk=Led Monitor Gaming MSI G255F 25180Hz Fhd IPS 1ms Hdmi DP,Berat=15000 gram",
        //             "image" => "epomaker.jpg",
        //             "price" => 570000
        //         ],
        //     ];
        //     $chipset = [

        //         [
        //             "name" => "Laptop ROG",
        //             "description" => "Produk=Led Monitor Gaming MSI G255F 25180Hz Fhd IPS 1ms Hdmi DP,Berat=15000 gram",
        //             "image" => "ryzen.jpg",
        //             "price" => 5700000
        //         ],
        //     ];

        $data ['category'] = Category::all();
        $data['product'] = Product::all();
        $data['user'] = "Panca";

        return view('home', $data);
    }
}
