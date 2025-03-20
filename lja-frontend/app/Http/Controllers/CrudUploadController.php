<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class CrudUploadController extends Controller
{
    public function index()
    {
        $url = Helper::api('product');
        $getData = Helper::apiGet($url);

        $data['status'] = $getData->status;
        $data['message'] = $getData->message;
        $data['data_product'] = $getData->data;

        return view('crud_upload.index', $data);
    }

    public function add()
    {
        return view('crud_upload.add');
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'kode_barang' => 'required',
            'nama_barang' => 'required'
        ]);

        $access_token = Session::get('access_token');
        $image = $request->file('gambar');

        $result = Http::withToken($access_token)
            ->attach('gambar', file_get_contents($image), 'image.jpg')
            ->post('http://localhost:8000/api/product/store', $request->all());

        $response = json_decode($result->body());

        if($response->status){
            return redirect('/crud_upload')->with('success', $response->message);
        }else{
            return redirect('/crud_upload')->with('success', 'ERROR!');
        }

    }

    public function delete($id){
        $url = Helper::api('product/delete/'.$id);
        $delete = Helper::apiGet($url);

        if($delete->status){
            return redirect('/crud_upload')->with('success', $delete->message);
        }
    }
}
