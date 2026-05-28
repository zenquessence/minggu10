<!DOCTYPE html>
<html>
<head>
    <title>Cek Ongkir RajaOngkir</title>

    <style>
        body{
            font-family: Arial;
            width:700px;
            margin:auto;
            margin-top:40px;
            background:#f5f5f5;
        }

        .container{
            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        h2{
            text-align:center;
        }

        label{
            font-weight:bold;
        }

        input,
        select,
        button{
            width:100%;
            padding:10px;
            margin-top:5px;
            margin-bottom:15px;
            box-sizing:border-box;
        }

        button{
            background:#007bff;
            color:white;
            border:none;
            cursor:pointer;
        }

        button:hover{
            background:#0056b3;
        }

        .card{
            background:white;
            border-left:5px solid #007bff;
            padding:15px;
            margin-top:15px;
            border-radius:8px;
            box-shadow:0 0 5px rgba(0,0,0,0.1);
        }

        .error{
            background:#ffdede;
            color:red;
            padding:15px;
            border-radius:8px;
            margin-top:20px;
        }

        .success{
            background:#d9ffd9;
            padding:15px;
            border-radius:8px;
            margin-top:20px;
        }
    </style>
</head>
<body>

<div class="container">

<h2>Cek Ongkir RajaOngkir (Komerce API)</h2>

<form method="POST">

    <label>Kota Asal</label>
    <select name="origin" required>
        <option value="501">Semarang</option>
        <option value="114">Jakarta Barat</option>
        <option value="39">Bandung</option>
    </select>

    <label>Kota Tujuan</label>
    <select name="destination" required>
        <option value="114">Jakarta Barat</option>
        <option value="501">Semarang</option>
        <option value="78">Surabaya</option>
    </select>

    <label>Berat (gram)</label>
    <input type="number"
           name="weight"
           required
           placeholder="1000">

    <label>Kurir</label>
    <select name="courier">
        <option value="jne">JNE</option>
        <option value="pos">POS</option>
        <option value="tiki">TIKI</option>
    </select>

    <button type="submit">
        Cek Ongkir
    </button>

</form>

<?php

if($_SERVER['REQUEST_METHOD']=="POST"){

    $origin =$_POST['origin'];
    $destination =$_POST['destination'];
    $weight =$_POST['weight'];
    $courier =$_POST['courier'];

    // API KEY ANDA
    $apiKey = "sAcia0PXd83c031602681d31WX0b6nf8";
    $curl = curl_init();
    curl_setopt_array($curl, [

        CURLOPT_URL =>
        "https://rajaongkir.komerce.id/api/v1/calculate/domestic-cost",

        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_TIMEOUT => 60,
        CURLOPT_POST => true,

        // PENTING:
        // gunakan FORM URL ENCODED
        CURLOPT_POSTFIELDS =>
        http_build_query([
            "origin" =>
            $origin,

            "destination" =>
            $destination,

            "weight" =>
            $weight,

            "courier" =>
            $courier,

            "price" =>
            "lowest"
        ]),

        CURLOPT_HTTPHEADER => [

            "Accept: application/json",

            "key: ".$apiKey,

            "Content-Type: application/x-www-form-urlencoded"
        ]
    ]);

    $result =curl_exec($curl);

    $error =curl_error($curl);

    $httpCode =
    curl_getinfo(
        $curl,
        CURLINFO_HTTP_CODE
    );

    curl_close($curl);

    if($error){

        echo "
        <div class='error'>
        $error
        </div>";
    }
    else{

        $response =
        json_decode(
            $result,
            true
        );

        if(
            isset(
                $response['data']
            )
            &&
            count(
                $response['data']
            ) > 0
        ){

            echo "
            <div class='success'>
            Ongkir berhasil ditemukan
            </div>";

            foreach(
                $response['data']
                as $ongkir
            ){

                echo "
                <div class='card'>

                <h3>
                ".$ongkir['service']."
                </h3>

                <b>Kurir:</b>
                ".$ongkir['name']."
                <br><br>

                <b>Deskripsi:</b>
                ".$ongkir['description']."
                <br><br>

                <b>Biaya:</b>
                Rp ".
                number_format(
                    $ongkir['cost']
                )."

                <br><br>

                <b>Estimasi:</b>
                ".$ongkir['etd']."

                </div>
                ";
            }

        }
        else{

            echo "
            <div class='error'>

            Data ongkir tidak ditemukan

            <br><br>

            HTTP Code:
            ".$httpCode."

            <pre>";

            print_r(
                $response
            );

            echo "</pre>

            </div>";
        }
    }
}

?>

</div>

</body>
</html>
