<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RoleController extends Controller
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
                $query = Role::orderBy('id', 'ASC')->get();

                if($query->count())
                {
                    foreach($query as $row){
                        $datas[] = array(
                            'id' => $row->id,
                            'role_name' => $row->role_name,
                            'role_cod' => $row->role_cod,
                            'role_description' => $row->role_description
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
    public function store(Request $request)
    {
        $token = $request->bearerToken();
        if(!$token){
            return response()->json([
                'status' => false,
                'message' => 'Required Bearer Token'
            ], 400);
        }else{
            $user = User::where('remember_token', $token)->first();
            if(!$user){
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized'
                ], 400);
            }else{
                // Proses Simpan Data
                $validator = Validator::make($request->all(), [
                    'role_name' => 'required',
                    'role_cod' => 'required'
                ]);

                if($validator->fails()){
                    return response()->json([
                        'status' => false,
                        'message' => $validator->errors()
                    ], 400);
                }else{
                    $role = Role::create([
                        'role_name' => $request->input('role_name'),
                        'role_cod' => $request->input('role_cod'),
                        'role_description' => $request->input('role_description')
                    ]);

                    if($role){
                        return response()->json([
                            'status' => true,
                            'message' => 'Data Berhasil Disimpan',
                            'data' => [
                                'role_name' => $role->role_name,
                                'role_cod' => $role->role_cod,
                                'role_description' => $role->role_description
                            ]
                        ], 200);
                    }else{
                        return response()->json([
                            'status' => false,
                            'message' => 'Simpan Gagal!'
                        ], 400);
                    }
                }
            }
        }
    }

    public function getById(Request $request, $id)
    {
        $token = $request->bearerToken();

        if(!$token){
            return response()->json([
                'status' => false,
                'message' => 'Required Bearer Token'
            ], 400);
        }else{
            $user = User::where('remember_token', $token)->first();

            if(!$user){
                return response()->json([
                    'status' => false,
                    'message' => 'Unauthorized !!'
                ], 400);
            }else{
                if(!$id){
                    return response()->json([
                        'status' => false,
                        'message' => 'Required id'
                    ], 400);
                }else{
                    $data = Role::findOrFail($id);

                    if($data->count()){
                        return response()->json([
                            'status' => true,
                            'message' => 'Success',
                            'data' => [
                                'id' => $data->id,
                                'role_name' => $data->role_name,
                                'role_cod' => $data->role_cod,
                                'role_description' => $data->role_description
                            ]
                        ], 200);
                    }else{
                        return response()->json([
                            'status' => true,
                            'message' => 'Data Not Found!'
                        ], 200);
                    }
                }
            }
        }
    }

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
                    'role_name' => 'required',
                    'role_cod' => 'required',
                    'role_description' => 'required'
                ]);

                if($validator->fails()){
                    return response()->json([
                        'status' => false,
                        'message' => $validator->errors()
                    ], 400);
                }else{
                    $id = $request->input('id');

                    $role = Role::where('id', $id)->update([
                        'role_name' => $request->input('role_name'),
                        'role_cod' => $request->input('role_cod'),
                        'role_description' => $request->input('role_description')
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

    public function delete(Request $request, $id)
    {
        $token = $request->bearerToken();
        if(!$token){
            return response()->json([
                'status' => false,
                'message' => 'Required Bearer Token'
            ], 400);
        }else{
            $user = User::where('remember_token', $token)->first();
            if(!$user){
                return response()->json([
                    'status' => false,
                    'message' => 'User is Unauthorized!'
                ], 400);
            }else{
                $delete = Role::where('id', $id)->delete();
                if($delete){
                    return response()->json([
                        'status' => true,
                        'message' => 'Delete Success'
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
