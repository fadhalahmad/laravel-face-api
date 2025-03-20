<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Session;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;

class Helper
{

    public static function api($endPoint)
    {
        $api = "http://localhost:8000/api/" . $endPoint;
        return $api;
    }

    public static function apiAuth($url, $array)
    {
        $client = new Client();

        try {
            $result = $client->request('POST', $url, [
                'form_params' => $array,
                'verify' => false
            ]);

            return json_decode($result->getBody());
        } catch (ClientException $e) {
            $response = $e->getResponse();
            $res = $response->getBody()->getContents();

            return json_decode($res);
        }
    }

    public static function apiPost($url, $array)
    {
        $client = new Client();
        $access_token = Session::get('access_token');

        try {
            $result = $client->request('POST', $url, [
                'form_params' => $array,
                'headers' => [
                    'Authorization' => 'Bearer ' . $access_token,
                    'Accept' => 'application/json'
                ],
                'verify' => false
            ]);

            return json_decode($result->getBody());
        } catch (ClientException $e) {
            $response = $e->getResponse();
            $res = $response->getBody()->getContents();

            return json_decode($res);
        }
    }

    public static function apiGet($url)
    {
        $client = new Client();
        $access_token = Session::get('access_token');

        try {
            $result = $client->request('GET', $url, [
                'headers' => [
                    'Authorization' => 'Bearer ' . $access_token,
                    'Accept' => 'application/json'
                ],
                'verify' => false
            ]);

            return json_decode($result->getBody());
        } catch (ClientException $e) {
            $response = $e->getResponse();
            $res = $response->getBody()->getContents();

            return json_decode($res);
        }
    }

    // public static function logActivity($activity)
    // {
    //     $client = new Client();
    //     $access_token = Session::get('access_token');

    //     date_default_timezone_set("Asia/Jakarta");
    //     // get ip

    //     // get browser
    //     // $data = new LogActivity();
    //     // $data->username = Session::get('name');
    //     // $data->log_time = date("Y-m-d H:i:s");
    //     // $data->activity = $activity;
    //     // $data->save();

    //     $dataUsername = Session::get('name');
    //     $dataLogTime = date("Y-m-d H:i:s");
    //     $dataActivity = $activity;
    // }
}
