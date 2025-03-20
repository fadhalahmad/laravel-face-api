<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EmployeeController extends Controller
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
                $query = Employee::orderBy('id', 'ASC')->get();

                if($query->count())
                {
                    foreach($query as $row){
                        $datas[] = array(
                            'id' => $row->id,
                            'nip' => $row->nip,
                            'nama_lengkap' => $row->nama_lengkap,
                            'nomor_hp' => $row->nomor_hp,
                            'alamat' => $row->alamat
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
                    'nip' => 'required|unique:employees',
                    'nama_lengkap' => 'required',
                    'nomor_hp' => 'required',
                    'alamat' => 'required'
                ]);

                if($validator->fails()){
                    return response()->json([
                        'status' => false,
                        'message' => $validator->errors()
                    ], 400);
                }else{
                    $employee = Employee::create([
                        'nip' => $request->input('nip'),
                        'nama_lengkap' => $request->input('nama_lengkap'),
                        'nomor_hp' => $request->input('nomor_hp'),
                        'alamat' => $request->input('alamat')
                    ]);

                    if($employee){
                        return response()->json([
                            'status' => true,
                            'message' => 'Data Berhasil Disimpan',
                            'data' => [
                                'nip' => $employee->nip,
                                'nama_lengkap' => $employee->nama_lengkap,
                                'nomor_hp' => $employee->nomor_hp,
                                'alamat' => $employee->alamat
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
                    $data = Employee::findOrFail($id);

                    if($data->count()){
                        return response()->json([
                            'status' => true,
                            'message' => 'Success',
                            'data' => [
                                'id' => $data->id,
                                'nip' => $data->nip,
                                'nama_lengkap' => $data->nama_lengkap,
                                'nomor_hp' => $data->nomor_hp,
                                'alamat' => $data->alamat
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
                    'id' => 'required',
                    'nip' => 'required',
                    'nama_lengkap' => 'required',
                    'nomor_hp' => 'required',
                    'alamat' => 'required'
                ]);

                if($validator->fails()){
                    return response()->json([
                        'status' => false,
                        'message' => $validator->errors()
                    ], 400);
                }else{
                    $id = $request->input('id');
                    
                    $employee = Employee::where('id', $id)->update([
                        'nip' => $request->input('nip'),
                        'nama_lengkap' => $request->input('nama_lengkap'),
                        'nomor_hp' => $request->input('nomor_hp'),
                        'alamat' => $request->input('alamat')
                    ]);

                    if($employee){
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
                $delete = Employee::where('id', $id)->delete();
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
