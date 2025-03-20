<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class CrudStandarController extends Controller
{
    public function index()
    {
        $url = Helper::api('employee');
        $getData = Helper::apiGet($url);

        $data['status'] = $getData->status;
        $data['message'] = $getData->message;
        $data['data_employee'] = $getData->data;

        return view('crud_standar.index', $data);
    }

    public function add()
    {
        return view('crud_standar.add');
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'nip' => 'required',
            'nama_lengkap' => 'required',
            'nomor_hp' => 'required',
            'alamat' => 'required'
        ]);

        $url = Helper::api('employee/store');
        $simpan = Helper::apiPost($url, $validate);

        if($simpan->status){
            return redirect('/crud_standar')->with('success', $simpan->message);
        }
    }

    public function edit($id)
    {
        $url = Helper::api('employee/getById/'.$id);
        $employee = Helper::apiGet($url);

        $data['status'] = $employee->status;
        $data['message'] = $employee->message;
        $data['data_employee'] = $employee->data;

        return view('crud_standar.edit', $data);
    }

    public function update(Request $request)
    {
        $validate = $request->validate([
            'id' => 'required',
            'nip' => 'required',
            'nama_lengkap' => 'required',
            'nomor_hp' => 'required',
            'alamat' => 'required'
        ]);

        $url = Helper::api('employee/update');
        $update = Helper::apiPost($url, $validate);

        if($update->status){
            return redirect('/crud_standar')->with('success', $update->message);
        }
    }

    public function delete($id)
    {
        $url = Helper::api('employee/delete/'.$id);
        $delete = Helper::apiGet($url);

        if($delete->status){
            return redirect('/crud_standar')->with('success', $delete->message);
        }
    }
}
