<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Jenssegers\Agent\Facades\Agent;
use Jenssegers\Agent\Agent as AgentAgent;


class PermisionController extends Controller
{
    public function index()
    {
        $url = Helper::api('role');
        $getData = Helper::apiGet($url);

        $data['status'] = $getData->status;
        $data['message'] = $getData->message;
        $data['data_role'] = $getData->data;

        $name = Session::get('name');
        $agent = new AgentAgent();

        // Ambil nama browser
        $browser = $agent->browser();

        $dataLogActivity = [
            'activity' => 'Halaman data role',
            'log_browser' => $browser,
            'log_username' => $name
        ];


        $url = Helper::api('user/activity');
        Helper::apiPost($url, $dataLogActivity);

        return view('permision.index', $data);
    }

    public function add()
    {
        return view('permision.add');
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'role_name' => 'required',
            'role_cod' => 'required',
            'role_description' => ''
        ]);


        $url = Helper::api('role/store');
        $simpan = Helper::apiPost($url, $validate);
        // dd($simpan);

        $name = Session::get('name');
        $agent = new AgentAgent();

        // Ambil nama browser
        $browser = $agent->browser();

        $dataLogActivity = [
            'activity' => 'Menambahkan data role',
            'log_browser' => $browser,
            'log_username' => $name
        ];


        $url = Helper::api('user/activity');
        Helper::apiPost($url, $dataLogActivity);

        if($simpan->status){
            return redirect('/permision')->with('success', $simpan->message);
        }
    }

    public function edit($id)
    {
        $url = Helper::api('role/getById/'.$id);
        $permision = Helper::apiGet($url);

        $data['status'] = $permision->status;
        $data['message'] = $permision->message;
        $data['data_permision'] = $permision->data;

        return view('permision.edit', $data);
    }

    public function update(Request $request)
    {
        $validate = $request->validate([
            'id' => 'required',
            'role_name' => 'required',
            'role_cod' => 'required',
            'role_description' => 'required'
        ]);

        $url = Helper::api('role/update');
        $update = Helper::apiPost($url, $validate);

        $name = Session::get('name');
        $agent = new AgentAgent();

        // Ambil nama browser
        $browser = $agent->browser();

        $dataLogActivity = [
            'activity' => 'Merubah data role',
            'log_browser' => $browser,
            'log_username' => $name
        ];


        $url = Helper::api('user/activity');
        Helper::apiPost($url, $dataLogActivity);

        if($update->status){
            return redirect('/permision')->with('success', $update->message);
        }
    }

    public function delete($id)
    {
        $url = Helper::api('role/delete/'.$id);
        $delete = Helper::apiGet($url);

        $name = Session::get('name');
        $agent = new AgentAgent();

        // Ambil nama browser
        $browser = $agent->browser();

        $dataLogActivity = [
            'activity' => 'Menghapus data role',
            'log_browser' => $browser,
            'log_username' => $name
        ];


        $url = Helper::api('user/activity');
        Helper::apiPost($url, $dataLogActivity);

        if($delete->status){
            return redirect('/permision')->with('success', $delete->message);
        }
    }
}
