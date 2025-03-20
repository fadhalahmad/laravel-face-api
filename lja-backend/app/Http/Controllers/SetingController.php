<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SetingController extends Controller
{
    public function index(Request $request)
    {
        $token = $request->bearerToken();

        if(!$token){
            return response()->json([
                'status' => false,
                'message' => 'Required Bearer Token !!'
            ], 400);
        }else{
            $user = User::where('remember_token', $token)->first();

            if(!$user){
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized !!'
                ], 400);
            }else{
                $query = Menu::orderBy('id', 'ASC')->get();

                if($query->count())
                {
                    foreach($query as $row){
                        $datas[] = array(
                            'id' => $row->id,
                            'menu1' => $row->menu1,
                        );
                    }

                    return response()->json([
                        'status' => true,
                        'message' => 'Success',
                        'data' => $datas
                    ], 200);
                }else{
                    return response()->json([
                        'status' => true,
                        'message' => 'Data Not Found'
                    ], 200);
                }
            }
        }
    }

    // public function getById(Request $request, $id)
    // {

    //     $token = $request->bearerToken();

    //     if(!$token){
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Required Bearer Token'
    //         ], 400);
    //     }else{
    //         $user = User::where('remember_token', $token)->first();

    //         if(!$user){
    //             return response()->json([
    //                 'status' => false,
    //                 'message' => 'Unauthorized !!'
    //             ], 400);
    //         }else{
    //             if(!$id){
    //                 return response()->json([
    //                     'status' => false,
    //                     'message' => 'Required id'
    //                 ], 400);
    //             }else{
    //                 $data = Menu::findOrFail($id);

    //                 if($data->count()){
    //                     return response()->json([
    //                         'status' => true,
    //                         'message' => 'Success',
    //                         'data' => [
    //                             'id' => $data->id,
    //                             'menu1' => $data->menu1
    //                         ]
    //                     ], 200);
    //                 }else{
    //                     return response()->json([
    //                         'status' => true,
    //                         'message' => 'Data Not Found!'
    //                     ], 200);
    //                 }
    //             }
    //         }
    //     }
    // }
    public function update(Request $request)
    {
        $token = $request->bearerToken();

        if(!$token){
            return response()->json([
                'status' => false,
                'message' => 'Required Bearer Token!!'
            ], 400);
        }else{
            $user = User::where('remember_token', $token)->first();

            if(!$user){
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized!!'
                ], 400);
            }else{
                $validator = Validator::make($request->all(), [
                    'menu1' => 'required'
                ]);

                if($validator->fails()){
                    return response()->json([
                        'status' => false,
                        'message' => $validator->errors()
                    ], 400);
                }else{
                    $id = $request->input('id');

                    $role = Menu::where('id', $id)->update([
                        'menu1' => $request->input('menu1')
                    ]);

                    if($role){
                        return response()->json([
                            'status' => true,
                            'message' => 'Update Data Berhasil'
                        ], 200);
                    }else{
                        return response()->json([
                            'status' => false,
                            'message' => 'Failed!'
                        ], 400);
                    }
                }
            }
        }
    }


}
