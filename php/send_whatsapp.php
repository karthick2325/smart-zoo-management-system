<?php

function sendWhatsAppMessage($to, $message, $role){

    // ===============================
    // META ACCOUNT - ZOO KEEPERS
    // ===============================
    if($role == "ZOOKEEPER"){

        $phoneNumberId = "936343192904460";
        $accessToken   = "EAAYDmz6VE7cBQppapm5ZBOPHJ0czM8Cds5k91FoSby1QJYu1LwCvVuc5e36KZAbFPMZA4DAUHwtKzRvOcBonmjWuxZBaejTsnjYZAgZBEZC0xw5P0CZBFlaPRDZBxv1i1CXPUZBcblB0a0FowvSoaZCBYntFVGZCpw5gWUlSHht5D2E0RL3NsOf0o2V4VU4oJFC9ZAN9RIVFrCigBSS2rrB80EK92FtJYFNJxndhEGxV1L1UmVTBSGr8ZARAJDwAUEihdyjDnp4Q6gdlWqdF4UdnpvmISzSKnSTwZDZD";

    }

    // ===============================
    // META ACCOUNT - VET DOCTORS
    // ===============================
    elseif($role == "VET_DOCTOR"){

        $phoneNumberId = "1011440645383266";
        $accessToken   = "EAAR8su2YtIMBQruSVyTY8JUOuWo2ioooaiyLiJHxLOMVGKGNxskZAR0ZA3UJKlw7Wrg25jSekDyhUYjv45Q05hS3oageBG4knxpsOhVPe6dO7I1Y4H4syn2tAZA6bzs5FQQpzL9MF9QetxFhgXww8cZC1ZCJB4s6t2cCmZAZBAaKXeDltAr2dd29I7QB0uq1AaNmR864L8yZBAzShocH3C1SVsP0ZAzlk1rWc3qi883GiGzHGMdCmz0R13ydqw2MyYV0ZCwIa2oIufEgEcUpfq9FPk";

    }
    else{
        return false;
    }

    $url = "https://graph.facebook.com/v22.0/$phoneNumberId/messages";

    $data = [
        "messaging_product" => "whatsapp",
        "to" => $to,
        "type" => "text",
        "text" => [
            "body" => $message
        ]
    ];

    $headers = [
        "Authorization: Bearer $accessToken",
        "Content-Type: application/json"
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $response = curl_exec($ch);
    curl_close($ch);

    return true;
}
?>
