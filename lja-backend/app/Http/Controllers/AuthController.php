<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{

    public function register(Request $request)
    {
        $validate = $this->validate($request, [
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required'
        ]);

        $user = new User();
        $user->name = $validate['name'];
        $user->email = $validate['email'];
        $user->password = Hash::make($validate['password']);
        $user->save();

        return response()->json($user, 201);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required'
        ]);

        $email = $request->input('email');
        $password = $request->input('password');

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'messages' => $validator->errors()
            ], 400);
        } else {
            $user = User::where('email', $email)->first();

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Login failed'
                ], 400);
            }

            $isValidPassword = Hash::check($password, $user->password);

            if (!$isValidPassword) {
                return response()->json([
                    'status' => false,
                    'message' => 'Login failed'
                ], 400);
            }

            $generateToken = auth()->login($user);

            $user->update([
                'remember_token' => $generateToken
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Login success',
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ],
                'access_token' => $user->remember_token
            ], 200);
        }

    }

    public function faceRecognition(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'face_descriptor' => ['required', 'array', function ($attribute, $value, $fail) {
                if (count($value) !== 128) {
                    $fail('Face descriptor must have exactly 128 elements.');
                }
            }]
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'messages' => $validator->errors()
            ], 400);
        }

        $inputDescriptor = $request->input('face_descriptor');

        // Ambil semua user dengan face_descriptor yang valid
        $users = User::whereNotNull('face_descriptor')->get();

        $bestMatch = null;
        $bestDistance = PHP_FLOAT_MAX;
        $threshold = 0.4;

        foreach ($users as $user) {
            $storedDescriptor = json_decode($user->face_descriptor, true);

            if (!is_array($storedDescriptor) || count($storedDescriptor) !== 128) {
                continue;
            }

            $distance = $this->euclideanDistance($inputDescriptor, $storedDescriptor);

            if ($distance < $bestDistance) {
                $bestDistance = $distance;
                $bestMatch = $user;
            }
        }

        if ($bestMatch === null || $bestDistance > $threshold) {
            return response()->json([
                'status' => false,
                'message' => 'Login failed (Face not recognized)'
            ], 400);
        }

        // Autentikasi dengan JWT
        $token = auth()->login($bestMatch);

        if (!$token) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to generate token'
            ], 500);
        }

        return response()->json([
            'status' => true,
            'message' => 'Login success',
            'data' => [
                'id' => $bestMatch->id,
                'name' => $bestMatch->name,
                'email' => $bestMatch->email,
            ],
            'access_token' => $token
        ], 200);
    }

    // Fungsi menghitung jarak Euclidean
    private function euclideanDistance($desc1, $desc2)
    {
        return sqrt(array_sum(array_map(fn($a, $b) => pow($a - $b, 2), $desc1, $desc2)));
    }


    public function logout(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required'
        ]);

        $id = $request->input('id');
        $token = $request->bearerToken();

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()
            ], 400);
        } else {
            $user = User::where('remember_token', $token)->first();

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized'
                ], 400);
            } else {
                auth()->logout();

                if ($id) {
                    User::where('id', $id)->update(['remember_token' => ""]);
                }

                return response()->json([
                    'status' => true,
                    'message' => 'You are Logged Out'
                ], 200);
            }
        }
    }

}
