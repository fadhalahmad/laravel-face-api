<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Jenssegers\Agent\Agent;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        if(Session::has('access_token')){

            $url = Helper::api('user/dashboard');
            $getData = Helper::apiGet($url);

            $data['status'] = $getData->status;
            $data['message'] = $getData->message;
            $data['data_user'] = $getData->counts;

            $dataUser = json_decode(json_encode($data['data_user']));


            // dd($dataUser->super_admin);

            $name = Session::get('name');
            $agent = new Agent();

            // Ambil nama browser
            $browser = $agent->browser();

            $dataLogActivity = [
                'activity' => 'Dashboard',
                'log_browser' => $browser,
                'log_username' => $name
            ];


            $url = Helper::api('user/activity');
            Helper::apiPost($url, $dataLogActivity);

            return view('home.index', $data);
        }

        return view('auth.index');
    }
}
