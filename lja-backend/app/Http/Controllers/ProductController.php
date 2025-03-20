<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    public function index(Request $request)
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
                $query = Product::orderBy('id', 'ASC')->get();

                if($query->count()){
                    foreach($query as $item){
                        $data[] = array(
                            'id' => $item->id,
                            'kode_barang' => $item->kode_barang,
                            'nama_barang' => $item->nama_barang,
                            'gambar' => $item->gambar
                        );
                    }

                    return response()->json([
                        'status' => true,
                        'message' => 'Success',
                        'data' => $data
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

    public function getById(Request $request, $id)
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
                    'message' => 'User is Unauthorized'
                ], 400);
            }else{
                $data = Product::findOrFail($id);

                if($data->count()){
                    return response()->json([
                        'status' => true,
                        'message' => 'Success',
                        'data' => [
                            'id' => $data->id,
                            'kode_barang' => $data->kode_barang,
                            'nama_barang' => $data->nama_barang,
                            'gambar' => $data->gambar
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

    public function store(Request $request)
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
                $validator = Validator::make($request->all(), [
                    'kode_barang' => 'required|unique:products',
                    'nama_barang' => 'required',
                    'gambar' => 'required'
                ]);

                if($validator->fails()){
                    return response()->json([
                        'status' => false,
                        'message' => $validator->errors()
                    ], 400);
                }else{
                    $file_name = Str::random(34);
                    $request->file('gambar')->move('gambar', $file_name.".".$request->file('gambar')->getClientOriginalExtension());

                    $simpan = Product::create([
                        'kode_barang' => $request->input('kode_barang'),
                        'nama_barang' => $request->input('nama_barang'),
                        'gambar' => url('gambar/'.$file_name.".".$request->file('gambar')->getClientOriginalExtension())
                    ]);

                    if($simpan){
                        return response()->json([
                            'status' => true,
                            'message' => 'Data Berhasil Disimpan',
                            'data' => [
                                'kode_barang' => $simpan->kode_barang,
                                'nama_barang' => $simpan->nama_barang,
                                'gambar' => $simpan->gambar
                            ]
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

    public function update(Request $request)
    {
        $token = $request->bearerToken();
        if(!$token){
            return response()->json([
                'status' => false,
                'message' => 'Required Bearer Token!'
            ], 200);
        }else{
            $user = User::where('remember_token', $token)->first();
            if(!$user){
                return response()->json([
                    'status' => false,
                    'message' => 'User is Unauthorized'
                ], 400);
            }else{
                $validator = Validator::make($request->all(), [
                    'id' => 'required',
                    'kode_barang' => 'required',
                    'nama_barang' => 'required'
                ]);

                if($validator->fails()){
                    return response()->json([
                        'status' => false,
                        'message' => $validator->errors()
                    ], 400);
                }else{
                    $id = $request->input('id');

                    $newFile = $request->file('gambar');
                    $oldData = Product::find($id);

                    $gambarExplode = explode("/", $oldData->gambar);
                    $namaGambar = $gambarExplode[4];

                    if($newFile != ""){
                        File::delete('gambar/'.$namaGambar);

                        $file_name = Str::random(34);

                        $request->file('gambar')->move('gambar', $file_name.".".$request->file('gambar')->getClientOriginalExtension());
                    }

                    $update = Product::where('id', $id)->update([
                        'kode_barang' => $request->input('kode_barang'),
                        'nama_barang' => $request->input('nama_barang'),
                        'gambar' => $newFile != "" ? url('gambar/'.$file_name.".".$request->file('gambar')->getClientOriginalExtension()) : $oldData->gambar
                    ]);

                    if($update){
                        return response()->json([
                            'status' => true,
                            'message' => 'Data Berhasil Diupdate!'
                        ], 200);
                    }else{
                        return response()->json([
                            'status' => false,
                            'message' => 'Data Not Found!'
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
                $oldData = Product::find($id);
                $gambarExplode = explode("/", $oldData->gambar);
                $namaGambar = $gambarExplode[4];
                File::delete('gambar/'.$namaGambar);

                $delete = Product::where('id', $id)->delete();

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
}
