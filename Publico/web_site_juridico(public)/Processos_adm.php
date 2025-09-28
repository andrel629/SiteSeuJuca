<?php

//endpoint
$url = "https://api-publica.datajud.cnj.jus.br/api_publica_tjse/_search";


//n° processo
$data = [
    'size' => 10,
    'query' => [
        'bool' => [
            'match' => array(
                "numeroProcesso" => "0001393-60.2023.8.25.0008"
            )
        ]
    ],
 
];

$headers  = array(
    'http' => array(
        'header' => "Content-Type: application/json\r\n" .
                    "Authorization: APIKey cDZHYzlZa0JadVREZDJCendQbXY6SkJlTzNjLV9TRENyQk1RdnFKZGRQdw==\r\n",
        'method' => 'POST',
        'Content' => json_encode($data)
    )
);

$context = stream_context_create($headers);
$response = file_get_contents($url, false, $context);

$datas = json_decode($response, true);

echo "<pre>";
print_r($datas);
echo"</pre>";


//$datas["hits"] 
    //numero de retornos
//$datas["hits"]["hits"]
    //processos
//$datas["hits"]["hits"]["0"]
    //dados do tribunal
//$datas["hits"]["hits"]["0"]["_source"]
    // aqui os dados do processo 0
//



?>