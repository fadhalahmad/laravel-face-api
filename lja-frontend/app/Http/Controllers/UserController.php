<?php

namespace App\Http\Controllers;

use App\Exports\LogsExport;
use App\Helpers\Helper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Jenssegers\Agent\Agent as AgentAgent;
use Jenssegers\Agent\Facades\Agent;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{

    public function index(Request $request)
    {
        $url = Helper::api('user');
        $getData = Helper::apiGet($url);

        $data['status'] = $getData->status;
        $data['message'] = $getData->message;
        $data['data_user'] = $getData->data;


        $name = Session::get('name');
        // $ipAddress = $request->ip(); // Mendapatkan IP address user
        $agent = new AgentAgent();

        // Ambil nama browser
        $browser = $agent->browser();

        $dataLogActivity = [
            'activity' => 'Halaman data user',
            'log_browser' => $browser,
            'log_username' => $name
        ];

        // dd($dataLogActivity);

        $url = Helper::api('user/activity');
        Helper::apiPost($url, $dataLogActivity);

        return view('user.index', $data);
    }

    public function add()
    {
        $url = Helper::api('role');
        $getData = Helper::apiGet($url);

        $data['status'] = $getData->status;
        $data['message'] = $getData->message;
        $data['data_role'] = $getData->data;

        return view('user.add', $data);
    }


    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
            'role' => 'required'
        ]);

        $access_token = Session::get('access_token');
        $image = $request->file('u_img');

        $result = Http::withToken($access_token)
            ->attach('u_img', file_get_contents($image), 'image.jpg')
            ->post('http://localhost:8000/api/user/store', $request->all());

        $response = json_decode($result->body());

        $name = Session::get('name');
        $agent = new AgentAgent();

        // Ambil nama browser
        $browser = $agent->browser();

        $dataLogActivity = [
            'activity' => 'menambahkan data user',
            'log_browser' => $browser,
            'log_username' => $name
        ];


        $url = Helper::api('user/activity');
        Helper::apiPost($url, $dataLogActivity);

        if($response->status){
            return redirect('/user')->with('success', $response->message);
        }else{
            return redirect('/user')->with('success', 'ERROR!');
        }

    }

    public function edit($id)
    {
        $url = Helper::api('user/getById/'.$id);
        $user = Helper::apiGet($url);

        $data['status'] = $user->status;
        $data['message'] = $user->message;
        $data['data_user'] = $user->data;

        $url = Helper::api('role');
        $getData = Helper::apiGet($url);

        $data['status'] = $getData->status;
        $data['message'] = $getData->message;
        $data['data_role'] = $getData->data;

        return view('user.edit', $data);
    }

    public function update(Request $request)
    {
        $validate = $request->validate([
            'id' => 'required',
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
            'role' => 'required',
            'u_img' => ''
        ]);
        // dd($request->all());
        $access_token = Session::get('access_token');
        $image = $request->file('u_img');

        $result = Http::withToken($access_token)
            ->attach('u_img', file_get_contents($image), 'image.jpg')
            ->post('http://localhost:8000/api/user/update', $request->all());
        $response = json_decode($result->body());
        $name = Session::get('name');
        $agent = new AgentAgent();

        // Ambil nama browser
        $browser = $agent->browser();

        $dataLogActivity = [
            'activity' => 'mengubah data user',
            'log_browser' => $browser,
            'log_username' => $name
        ];


        $url = Helper::api('user/activity');
        Helper::apiPost($url, $dataLogActivity);

        if($response->status){
            return redirect('/user')->with('success', $response->message);
        }
    }

    public function delete($id)
    {
        $url = Helper::api('user/delete/'.$id);
        $delete = Helper::apiGet($url);

        $name = Session::get('name');
        $agent = new AgentAgent();

        // Ambil nama browser
        $browser = $agent->browser();

        $dataLogActivity = [
            'activity' => 'menghapus data user',
            'log_browser' => $browser,
            'log_username' => $name
        ];


        $url = Helper::api('user/activity');
        Helper::apiPost($url, $dataLogActivity);

        if($delete->status){
            return redirect('/user')->with('success', $delete->message);
        }
    }

    public function activity()
    {

        $url = Helper::api('activity');
        $getData = Helper::apiGet($url);

        $data['status'] = $getData->status;
        $data['message'] = $getData->message;
        $data['data_log'] = $getData->data;

        return view('log.index', $data);

    }

    public function export()
    {
        $url = Helper::api('activity');
        $response = Helper::apiGet($url);

        $data = $response->data;
        // dd($data);
        $formattedData = [];
        $counter = 1; // Mulai dari 1
        foreach ($data as $log) {
            $formattedData[] = [
                'no' => $counter++,
                'activity' => $log->activity ?? 'N/A', // Pastikan field tersedia
                'log_browser' => $log->log_browser ?? 'N/A',
                'log_username' => $log->log_username ?? 'N/A',
                'created_at' => $log->created_at ?? 'N/A',
            ];
        }

        // Ekspor data ke XLSX menggunakan LogsExport
        return Excel::download(new LogsExport($formattedData), 'api_logs_' . date('Ymd_His') . '.xlsx');
    }

    public function updateFace()
    {
        return view('user.register-face');
    }

    public function faceProses(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'face_descriptor' => 'required|array|min:128|max:128',
            'id' => 'required'
        ]);

        $url = Helper::api('user/update/face');

        $postData = array(
            'face_descriptor' => $request->input('face_descriptor'),
            'id' => $request->input('id')
        );
        // dd($postData);

        $apiRes = Helper::apiPost($url, $postData);
        dd($apiRes);
        if (!isset($apiRes->status) || $apiRes->status !== true) {
            return redirect('/user')->with('alert', $apiRes->message ?? 'descriptor failed due to server error');
        }

    }
}
