<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Jenssegers\Agent\Agent as AgentAgent;
use Jenssegers\Agent\Facades\Agent;

class MenuController extends Controller
{
    public function index()
    {
        $url = Helper::api('menu');
        $getData = Helper::apiGet($url);

        $data['status'] = $getData->status;
        $data['message'] = $getData->message;
        $data['data_menu'] = $getData->data;

        $name = Session::get('menu');
        $agent = new AgentAgent();

        // Ambil nama browser
        $browser = $agent->browser();

        $dataLogActivity = [
            'activity' => 'Halaman seting menu',
            'log_browser' => $browser,
            'log_username' => $name
        ];


        $url = Helper::api('user/activity');
        Helper::apiPost($url, $dataLogActivity);

        return view('setting.index', $data);
    }

    public function edit($id)
    {
        $url = Helper::api('menu/getById/'.$id);
        $permision = Helper::apiGet($url);

        $data['status'] = $permision->status;
        $data['message'] = $permision->message;
        $data['data_permision'] = $permision->data;

        return view('setting.edit', $data);
    }

    public function update(Request $request)
    {
        $validate = $request->validate([
            'id' => 'required',
            'menu1' => 'required'
        ]);

        $url = Helper::api('menu/update');
        $update = Helper::apiPost($url, $validate);

        $name = Session::get('name');
        $agent = new AgentAgent();

        // Ambil nama browser
        $browser = $agent->browser();

        $dataLogActivity = [
            'activity' => 'Merubah Menu',
            'log_browser' => $browser,
            'log_username' => $name
        ];


        $url = Helper::api('user/activity');
        Helper::apiPost($url, $dataLogActivity);

        if($update->status){
            return redirect('/menu')->with('success', $update->message);
        }
    }
}
