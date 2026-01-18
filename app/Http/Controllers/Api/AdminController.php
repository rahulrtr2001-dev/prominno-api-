<?php




namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Seller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin || !Hash::check($request->password, $admin->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials'],
            ]);
        }

        $token = $admin->createToken('admin-token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'role' => $admin->role
        ]);
    }
}

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use App\Models\Admin;
// use Illuminate\Support\Facades\Hash;
// use Illuminate\Validation\ValidationException;

// class AdminController extends Controller
// {
//     public function login(Request $request)
//     {
//         $request->validate([
//             'email'=>'required|email',
//             'password'=>'required'
//         ]);

//         $admin = Admin::where('email', $request->email)->first();

//         if (!$admin || !Hash::check($request->password, $admin->password)) {
//             throw ValidationException::withMessages([
//                 'email' => ['Invalid credentials'],
//             ]);
//         }

//         $token = $admin->createToken('admin-token')->plainTextToken;

//         return response()->json([
//             'access_token' => $token,
//             'role' => $admin->role
//         ], 200);
//     }

//     public function createSeller(Request $request)
//     {
//         $request->validate([
//             'name'=>'required|string|max:255',
//             'email'=>'required|email|unique:sellers,email',
//             'mobile_no'=>'required',
//             'country'=>'required',
//             'state'=>'required',
//             'skills'=>'required|array',
//             'password'=>'required|string|min:6',
//         ]);

//         $seller = \App\Models\Seller::create([
//             'name'=>$request->name,
//             'email'=>$request->email,
//             'mobile_no'=>$request->mobile_no,
//             'country'=>$request->country,
//             'state'=>$request->state,
//             'skills'=>json_encode($request->skills),
//             'password'=>Hash::make($request->password),
//         ]);

//         return response()->json(['message'=>'Seller created','seller'=>$seller],201);
//     }

//     public function listSellers(Request $request)
//     {
//         $perPage = $request->get('per_page', 10);
//         $sellers = \App\Models\Seller::paginate($perPage);

//         return response()->json($sellers, 200);
//     }
// }
