<?php

namespace App\Http\Controllers;

use Exception;
use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Jenssegers\Agent\Agent;

class AuthController extends Controller
{
    public function index()
    {

        if(Session::has('access_token')){
            $url = Helper::api('/user/dashboard');
            $getData = Helper::apiGet($url);

            $data['status'] = $getData->status;
            $data['message'] = $getData->message;
            $data['data_user'] = $getData->data;

            // dd($data['data_user']);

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

            return redirect()->back();
        }
        return view('auth.index');
    }

    public function proses(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $url = Helper::api('login');

        $postData = array(
            'email' => $request->input('email'),
            'password' => $request->input('password')
        );

        $apiRes = Helper::apiAuth($url, $postData);

        if ($apiRes->status == true) {
            $request->session()->regenerate();
            Session::put('id', $apiRes->data->id);
            Session::put('name', $apiRes->data->name);
            Session::put('email', $apiRes->data->email);
            Session::put('access_token', $apiRes->access_token);

            $name = Session::get('name');
            $agent = new Agent();

            // Ambil nama browser
            $browser = $agent->browser();

            $dataLogActivity = [
                'activity' => 'Login',
                'log_browser' => $browser,
                'log_username' => $name
            ];


            $url = Helper::api('user/activity');
            Helper::apiPost($url, $dataLogActivity);

            return redirect()->route('home.index');
        } else {
            return redirect('login')->with('alert', $apiRes->message);
        }
    }

    public function faceRecognition()
    {
        return view('auth.index2');
    }

    public function faceProsses(Request $request)
    {
        // dd($request->all());

        $request->validate([
            'face_descriptor' => 'required|array|min:128|max:128'
        ]);

        $url = Helper::api('login-face');

        $postData = array(
            'face_descriptor' => $request->input('face_descriptor'),
        );
        // dd($postData);

        $apiRes = Helper::apiAuth($url, $postData);
        dd($apiRes);
        if (!isset($apiRes->status) || $apiRes->status !== true) {
            return redirect('login')->with('alert', $apiRes->message ?? 'Login failed due to server error');
        }

        if ($apiRes->status == true) {
            $request->session()->regenerate();
            Session::put('id', $apiRes->data->id);
            Session::put('name', $apiRes->data->name);
            Session::put('email', $apiRes->data->email);
            Session::put('access_token', $apiRes->access_token);

            $name = Session::get('name');
            $agent = new Agent();

            // Ambil nama browser
            $browser = $agent->browser();

            $dataLogActivity = [
                'activity' => 'Login',
                'log_browser' => $browser,
                'log_username' => $name
            ];


            $url = Helper::api('user/activity');
            Helper::apiPost($url, $dataLogActivity);

            return redirect()->route('home.index');
        } else {
            return redirect('login')->with('alert', $apiRes->message);
        }
    }

    public function logout()
    {
        $name = Session::get('name');
        $agent = new Agent();

        // Ambil nama browser
        $browser = $agent->browser();

        $dataLogActivity = [
            'activity' => 'Logout',
            'log_browser' => $browser,
            'log_username' => $name
        ];

        $url = Helper::api('user/activity');
        Helper::apiPost($url, $dataLogActivity);
        try {
            $url = Helper::api('logout');

            $postData = array(
                'id' => Session::get('id')
            );

            $apiRes = Helper::apiPost($url, $postData);

            if ($apiRes->status == true) {
                Session::flush();
                return redirect()->route('auth.index');
            } else {
                Session::flush();
                return redirect()->route('auth.index');
            }
        } catch (Exception $e) {
            Session::flush();
            // return view('auth.index');
            return redirect()->route('auth.index');
        }
    }
}
