<?php



namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Seller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class SellerController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $seller = Seller::where('email', $request->email)->first();

        if (!$seller || !Hash::check($request->password, $seller->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials'],
            ]);
        }

        $token = $seller->createToken('seller-token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'role' => 'seller'
        ], 200);
    }
}

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use App\Models\Seller;
// use Illuminate\Support\Facades\Hash;
// use Illuminate\Validation\ValidationException;

// class SellerController extends Controller
// {
//     public function login(Request $request)
//     {
//         $request->validate([
//             'email'=>'required|email',
//             'password'=>'required'
//         ]);

//         $seller = Seller::where('email', $request->email)->first();

//         if (!$seller || !Hash::check($request->password, $seller->password)) {
//             throw ValidationException::withMessages([
//                 'email' => ['Invalid credentials'],
//             ]);
//         }

//         $token = $seller->createToken('seller-token')->plainTextToken;

//         return response()->json([
//             'access_token' => $token,
//             'role' => 'seller'
//         ], 200);
//     }
// }

