<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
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
                $query = User::orderBy('id', 'ASC')->get();

                if($query->count())
                {
                    foreach($query as $row){
                        $datas[] = array(
                            'id' => $row->id,
                            'name' => $row->name,
                            'email' => $row->email,
                            'role' => $row->role,
                            'u_img' => $row->u_img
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

    public function activityIndex(Request $request)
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
                $query = Activity::orderBy('id', 'ASC')->get();

                if($query->count())
                {
                    foreach($query as $row){
                        $datas[] = array(
                            'id' => $row->id,
                            'activity' => $row->activity,
                            'log_browser' => $row->log_browser,
                            'log_username' => $row->log_username,
                            'created_at' => $row->created_at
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

    public function dashboard(Request $request){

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
                $query = User::orderBy('id', 'ASC')->get();

                if($query->count())
                {
                    $superAdminCount = User::where('role', 1)->count();
                    $adminCount = User::where('role', 2)->count();
                    $userCount = User::where('role', 3)->count();

                    return response()->json([
                        'status' => true,
                        'message' => 'Success',
                        'counts' => [
                            'super_admin' => $superAdminCount,
                            'admin' => $adminCount,
                            'user' => $userCount
                        ]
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
                    'name' => 'required',
                    'email' => 'required',
                    'password' => 'required',
                    'role' => 'required',
                    'u_img' => ''
                ]);

                if($validator->fails()){
                    return response()->json([
                        'status' => false,
                        'message' => $validator->errors()
                    ], 400);
                }else{
                    $file_name = Str::random(34);
                    $request->file('u_img')->move('u_img', $file_name.".".$request->file('u_img')->getClientOriginalExtension());

                    $user = User::create([
                        'name' => $request->input('name'),
                        'email' => $request->input('email'),
                        'password' => Hash::make($request->input('password')),
                        'role' => $request->input('role'),
                        'u_img' => url('u_img/'.$file_name.".".$request->file('u_img')->getClientOriginalExtension())
                    ]);

                    if($user){
                        return response()->json([
                            'status' => true,
                            'message' => 'Data Berhasil Disimpan',
                            'data' => [
                                'name' => $user->name,
                                'email' => $user->email,
                                'role' => $user->role,
                                'u_img' => $user->u_img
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
                    $data = User::findOrFail($id);

                    if($data->count()){
                        return response()->json([
                            'status' => true,
                            'message' => 'Success',
                            'data' => [
                                'id' => $data->id,
                                'name' => $data->name,
                                'email' => $data->email,
                                'role' => $data->role,
                                'u_img' => $data->u_img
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
                    'name' => 'required',
                    'email' => 'required',
                    'password' => 'required',
                    'role' => 'required',
                    'u_img' => ''
                ]);

                if($validator->fails()){
                    return response()->json([
                        'status' => false,
                        'message' => $validator->errors()
                    ], 400);
                }else{
                    $id = $request->input('id');

                    $newFile = $request->file('u_img');
                    $oldData = User::find($id);

                    // $ = explode("/", $oldData->gambar);
                    $namaGambar = basename($oldData->u_img);

                    if($newFile != ""){
                        File::delete('u_img/'.$namaGambar);

                        $file_name =  Str::random(34);

                        $request->file('u_img')->move('u_img', $file_name.".".$request->file('u_img')->getClientOriginalExtension());
                    }

                    $update = User::where('id', $id)->update([
                        'name' => $request->input('name'),
                        'email' => $request->input('email'),
                        'password' => Hash::make($request->input('password')),
                        'role' => $request->input('role'),
                        'u_img' => $newFile != "" ? url('u_img/'.$file_name.".".$request->file('u_img')->getClientOriginalExtension()) : $oldData->gambar
                    ]);

                    if($update){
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

    public function descRiptor(Request $request)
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
                    'face_descriptor' => 'required'
                ]);

                if($validator->fails()){
                    return response()->json([
                        'status' => false,
                        'message' => $validator->errors()
                    ], 400);
                }else{
                    $id = $request->input('id');
                    $face =  json_encode($request->input('face_descriptor'));
                    // dd($face);
                    $update = User::where('id', $id)->update([
                        'face_descriptor' => $face
                        ]);

                    if($update){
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
                'message' => 'Required Bearer Token!'
            ], 400);
        }else{
            $user = User::where('remember_token', $token)->first();

            if(!$user){
                return response()->json([
                    'status' => false,
                    'message' => 'User is Unauthorized!'
                ], 400);
            }else{

                // Hapus File di Folder
                $oldData = User::find($id);
                // $gambarExplode = explode("/", $oldData->u_img);
                $namaGambar = basename($oldData->u_img);
                File::delete('u_img/'.$namaGambar);

                $delete = User::where('id', $id)->delete();

                if($delete){
                    return response()->json([
                        'status' => true,
                        'message' => 'Data Berhasil Dihapus!'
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

    public function activity(Request $request)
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
                    'activity' => 'required',
                    'log_browser' => 'required',
                    'log_username' => 'required'
                ]);

                if($validator->fails()){
                    return response()->json([
                        'status' => false,
                        'message' => $validator->errors()
                    ], 400);
                }else{

                    $activity = Activity::create([
                        'activity' => $request->input('activity'),
                        'log_browser' => $request->input('log_browser'),
                        'log_username' => $request->input('log_username'),
                    ]);

                    if($activity){
                        return response()->json([
                            'status' => true,
                            'message' => 'Data Berhasil Disimpan',
                            'data' => [
                                'activity' => $activity->activity,
                                'log_browser' => $activity->log_browser,
                                'log_username' => $activity->log_username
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
}
