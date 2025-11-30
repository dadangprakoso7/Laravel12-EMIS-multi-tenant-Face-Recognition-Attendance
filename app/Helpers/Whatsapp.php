<?php

namespace App\Helpers;

class Whatsapp
{
    public static function send($phone, $message)
    {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.fonnte.com/send",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => http_build_query([
                "target" => $phone,
                "message" => $message,
            ]),
            CURLOPT_HTTPHEADER => [
                "Authorization: nkLmmKx3eg2TJoLA5KMu", // Ganti dengan token Anda dari Fonnte
            ],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        return $response;
    }
}
