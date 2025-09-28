<?php

session_start();

$DadosDeAcesso=null;




$servername="localhost";
$username="root";
$password="";

echo '<pre>';
print_r($_POST);
echo '</pre>';

$pdo = new PDO("mysql:host=$servername;dbname=tb_autentication", $username, $password);



$codigo="SELECT * FROM login WHERE ";
$codigo .="login= :aa ";
$codigo .="AND senha= :bb;";





$stmt = $pdo->prepare($codigo);

$stmt->bindValue(':aa',$_POST['login']);
$stmt->bindValue(':bb',$_POST['senha']);


$stmt->execute();







$selecao = $stmt->fetch(PDO::FETCH_ASSOC);


//logica de login
/*foreach ($selecao as $key => $value) {

    if ($value['login']==$_POST['login'] &&  $value['senha']==$_POST['senha'] && $value['acesso']==1) {

        $DadosDeAcesso = $value;

    }

    
}*/

$dados=$selecao;

$_SESSION['dados']=$dados;

if ($selecao!=null) {
    
    echo '<pre>';
    print_r($selecao);
    echo '</pre>';

    if ($selecao['nivel_de_acesso'] == 1) {
        header('Location:client.php');    
    //nivel de acesso
    //1 client
    }elseif ($selecao['nivel_de_acesso'] == 2) {
        header('Location:func.php');  
    //nivel de acesso
    //2 funcionario
    }elseif ($selecao['nivel_de_acesso'] == 3) {
        header('Location:adv.php');     
    //nivel de acesso
    //3 client
    }

   

}else{
    
    echo "vazio";
    header('Location:index.php?opa=ali');
}


//nivel de acesso
    //1 client
    //2 funcionarios
    //3 adv


?>