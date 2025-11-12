<?php

namespace App\Http\Controllers\Warranty;   

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WarrantyController extends Controller
{
    public function index()
    {
        // Dữ liệu mẫu (hiển thị ở giao diện)
        $claims = [
            [
                'product' => 'Wireless Mouse',
                'status' => 'approved',
                'claim_id' => 'WC-001',
                'description' => 'Left click button not responding properly',
                'date' => '2025-10-25',
                'estimated' => '2025-10-30'
            ],
            [
                'product' => 'Mechanical Keyboard',
                'status' => 'in-progress',
                'claim_id' => 'WC-002',
                'description' => 'Some keys are not registering keystrokes',
                'date' => '2025-10-27',
                'estimated' => '2025-11-02'
            ]
        ];

        // Trả view bảo hành kèm dữ liệu
        return view('warranty.warranty', compact('claims'));
    }
}
