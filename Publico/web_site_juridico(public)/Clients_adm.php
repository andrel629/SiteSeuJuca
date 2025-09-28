<?php

session_start();

class clients{
    private $name;
    private $tel;
    private $email;
    private $processo;
    private $cpf;
    private $relato;

    public function __construct(array $post) {
        echo "<pre>";
        print_r($_POST);
        echo "</pre>";

        foreach($post as $id => $valor){

            
            if ($id == "NomeClient") {
                $this->__set("name",$valor) ;

            }
            elseif ($id == "cpfClient") {
                $this->__set("cpf",$valor) ;

            }
            elseif ($id == "telefoneClient") {
                $this->__set("tel",$valor) ;

            }
            elseif ($id == "emalClient") {
                $this->__set("email",$valor) ;

            }
            elseif ($id == "ProcessClient") {
                $this->__set("processo",$valor) ;

            }
            elseif ($id == "relato") {
                $this->__set("relato",$valor) ;

            }elseif ($id == "relato") {
                $this->__set("relato",$valor) ;

            };

            
        };
        
    }

    public function __get($att){
        return $this->$att;
    }

    public function __set($att,$valor){
        $this->$att=$valor;

    }
    

    public function Creator(){
        $pdo = new PDO("mysql:host=localhost;dbname=tb_autentication", "root", "");


        
        $codigo = "SELECT * FROM `clients`";
            
            


        $stmt = $pdo->prepare($codigo);

       


        $stmt->execute();

        $lista=$stmt->fetchall(PDO::FETCH_ASSOC);

            

            $valid=true;
            foreach ($lista as $id=>$valor) 
            { 
                if ( $valor["nome"] == $this->__get("name") ) {
                    echo "o nome já existe!!!";
                    $valid=false;
                    break;
                }elseif ($valor["processo"] == $this->__get("processo")) {
                    echo "o processo já existe!!!";
                    $valid=false;
                }elseif ($valor["tel"] == $this->__get("tel")) {
                    echo "o processo já existe!!!";
                    $valid=false;
                }
               
               

            };

            if(isset($valid) && $valid==true){

            $codigo = "INSERT INTO clients(nome,tel,email,cpf,relato,processo) VALUES (";
            $codigo .=":nome ,";    //nome
            $codigo .=" :tel ,";  //tel
            $codigo .=" :email ,";    //email
            $codigo .=" :cpf ,";  //cpf
            $codigo .=" :relato ,";  //processo
            $codigo .=" :processo );";  //processo

           


            $stmt = $pdo->prepare($codigo);

            $stmt->bindValue(':nome',$this->__get("name"));
            $stmt->bindValue(':tel',$this->__get("tel"));
            $stmt->bindValue(':email',$this->__get("email"));
            $stmt->bindValue(':processo',$this->__get("processo"));
            $stmt->bindValue(':cpf',$this->__get("cpf"));
            $stmt->bindValue(':relato',$this->__get("relato"));


            $stmt->execute();

            }

            



          



           // print_r($stmt);




    //criação de clients
      
    }

    public function consultar(){
        $pdo = new PDO("mysql:host=localhost;dbname=tb_autentication", "root", "");



            $codigo = 'SELECT * FROM `clients` ';
            
            


            $stmt = $pdo->prepare($codigo);

           


            $stmt->execute();

            $lista=$stmt->fetchall(PDO::FETCH_ASSOC);


            echo"<pre>";
            print_r($lista);
            echo"</pre>";

            $_SESSION['lista']=$lista;

            

    }
    public function update(){
        //recuperar o dado 
        $pdo = new PDO("mysql:host=localhost;dbname=tb_autentication", "root", "");
            

            $codigo = "SELECT * FROM `clients` where  nome =";
            $codigo .= ":update OR tel=";
            $codigo .= ":tel OR processo=";
            $codigo .= ":processo ";
            echo "<br />".$codigo."<br />";

            $stmt = $pdo->prepare($codigo);
            $stmt->bindValue(':update', $_POST["NomeClient"]);
            $stmt->bindValue(':tel', $_POST["telefoneClient"]);
            $stmt->bindValue(':processo', $_POST["ProcessClient"]);




            $stmt->execute();

            $target=$stmt->fetchall(PDO::FETCH_ASSOC);

            echo "<pre>";
            print_r($target);
            echo "</pre>";

            
        //atualizar o dado
            //analizar e substituir dados que nao sejam iguais
            $novaSaida=array();
            $novaSaida=$target["0"];

            foreach ($target["0"] as $id => $value) {
               

                if ($id=="nome") {
                    $novaSaida["nome"]=$_POST["NomeClient"];

                }elseif ($id=="tel") {
                    $novaSaida["tel"]=$_POST["telefoneClient"];
                
                }elseif ($id=="processo") {
                    $novaSaida["processo"]=$_POST["ProcessClient"];

                    print_r($novaSaida["processo"]."=".$_POST["ProcessClient"]);
                
                }elseif ($id=="email") {
                    $novaSaida["email"]=$_POST["emalClient"];
                
                }elseif ($id=="relato") {
                    $novaSaida["relato"]=$_POST["relato"];

                }

            }


            //UPDATE(SQL) DOS DADOS **************estou aqui****************
            $pdo = new PDO("mysql:host=localhost;dbname=tb_autentication", "root", "");

            $codigo_Update ="UPDATE `clients` SET ";
            $codigo_Update .="nome=:nome,";
            $codigo_Update .="email=:email,";
            $codigo_Update .="processo=:processo,";
            $codigo_Update .="cpf=:cpf,";
            $codigo_Update .="tel=:tel,";
            $codigo_Update .="relato=:relato ";
            $codigo_Update .="WHERE id=:id";

            echo"<pre>";
            print_r($codigo_Update);
            echo"</pre>";

            $ustmt = $pdo->prepare($codigo_Update);

            $ustmt->bindValue(':id',$novaSaida["id"]);

            $ustmt->bindValue(':nome',$novaSaida["nome"]);
            $ustmt->bindValue(':email', $novaSaida["email"]);
            $ustmt->bindValue(':processo', $novaSaida["processo"]);
            $ustmt->bindValue(':cpf', $novaSaida["cpf"]);
            $ustmt->bindValue(':tel', $novaSaida["tel"]);
            $ustmt->bindValue(':relato', $novaSaida["relato"]);

            $ustmt->execute();

            

            echo "<pre>";
            print_r($target);
            echo "</pre>";



            echo "<hr /><pre>";
            print_r($novaSaida);
            echo "</pre>";

    }

    public function remove(){
        $pdo = new PDO("mysql:host=localhost;dbname=tb_autentication", "root", "");

//*******************consultando client************************************************************************************* */ 

            $codigo = "SELECT * FROM `clients` where  nome =";
            $codigo .= ":update OR tel=";
            $codigo .= ":tel OR processo=";
            $codigo .= ":processo ";
            

            $stmt = $pdo->prepare($codigo);
            $stmt->bindValue(':update', $_POST["NomeClient"]);
            $stmt->bindValue(':tel', $_POST["telefoneClient"]);
            $stmt->bindValue(':processo', $_POST["ProcessClient"]);




            $stmt->execute();

            $lista=$stmt->fetchall(PDO::FETCH_ASSOC);
            $target=$lista["0"];
            print_r($target);

//******************removendo client********************************************************************** */
       

        $codigo_remove="DELETE FROM `clients` WHERE id=";
        $codigo_remove .=":id ;";
     
        $rstmt= $pdo->prepare($codigo_remove);
        $rstmt->bindValue(':id',$target["id"]);

        $rstmt->execute();

        echo"<hr />foi removido";


    }

    //consulta de clients


};


$client= new clients($_POST);


if (!empty($_POST)  &&  $_POST['ordem']=="enviar") {
    $client->Creator();
    header('Location:func.php'); 
}elseif(!empty($_POST)  &&  $_POST['ordem']=="consultar"){
    $client->consultar();
    header('Location:func.php'); 
}elseif (!empty($_POST)  &&  $_POST['ordem']=="update") {
   $client->update();
   header('Location:func.php'); 
}elseif (!empty($_POST)  &&  $_POST['ordem']=="remover") {
    $client->remove();
    header('Location:func.php'); 
 }
 


//atualização de clients

//remoção de clients





?>

