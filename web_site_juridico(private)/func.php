<?php
session_start();

$dados=$_SESSION['dados'];




if (is_array($dados) && $dados['nivel_de_acesso']==2) {?>


<!doctype html>
<html lang="pt-br">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!--iconsfont awesome-->
    <script src="https://kit.fontawesome.com/51993cd510.js" crossorigin="anonymous"></script>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="estilo-adm2.css">

    <!-- Optional JavaScript -->
    
    

    <!--biblioteca Jquery-->
    <script
  src="https://code.jquery.com/jquery-3.7.1.js"
  integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
  crossorigin="anonymous"></script>

    <title>Adv_generic</title>
  </head>

  <body class="">
    
  <header class="">
        <nav class="navbar mensuspenso navbar-expand-lg navbar-light fixed-top ">
            <a class="navbar-brand text-light"  href="#"><i class="fa-solid fa-scale-balanced fa-xl"></i></a>
            <button id="btnA" class="navbar-toggler btn " type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fa-solid fa-bars fa-lg icone-navbar"></i>
            </button>
    
    
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
    
                    <ul class="navbar-nav mr-auto">
                        <li class="nav-item ">
                        <a class="nav-link text-light text-light" href="#">Home </a>
                        </li>
    
                        <li class="nav-item">
                        <a class="nav-link text-light" href="#">Exibir Clients</a>
                        </li>

                        <li class="nav-item">
                        <a class="nav-link text-light" href="#">Buscar Processos</a>
                        </li>
    
                    </ul>
    
    
                    <form class="form-inline my-2 my-lg-0" action="index.php" method="post">
                        
                        <button class="btn btn-outline-success mb-3" type="submit">SAIR</button>
                        </form>
    
                
                </div>
            </nav>

    </header>

    <section id="camada-gradiend" class="row justify-content-center container-fluid">
        

        <div class="row col-12 justify-content-center mr-auto ml-auto caixa-capa" >
                
            <div class="  col-10 col-sm-12 container ml-auto mr-auto" >
                    <div class="cont-log Op0 row justify-content-center mt-3 ml-md-auto mr-md-auto col-md-5 ">   
                        <img src="./img/Logo advogado cinza.png" alt=""  class=" " id="logo">
                    </div>
                    
                    <div class="row  container  mt-2 ml-auto mr-auto justify-content-center">
                        <h1 class="titulo col-12"> <?php print_r($dados["login"])  ?></h1>
                        
                  
                        <h4 class="subtitulo col-12"><br > Bom dia !</h4>
                    </div>
                        
                  
            </div>
        </div>

        <div class="corpoA col-12  mt-5 row justify-content-center ">
          <section class="cadastro-client row col-12 container justify-content-center  ">
            <div class="col-8 apoio">
              <form id="criação" action="Clients_adm.php" method="post" class="form-group ">

                  <label for="NomeClient">Nome ;</label>
                  <input type="text" name="NomeClient" placeholder="name" class="form-control " >
                  
                  <label for="ordem"></label>
                  <input type="text" name="ordem" placeholder="name" class="form-control d-none" value="enviar">

                  <label for="cpfClient">CPF ;</label>
                  <input type="text" name="cpfClient" placeholder="Cpf" class="form-control">

                  <label for="telefoneClient">Telefone ;</label>
                  <input type="text" name="telefoneClient" placeholder="telefone" class="form-control">

                  <label for="emailClient">E-Mail ;</label>
                  <input type="email" name="emalClient" placeholder="E-mail" class="form-control">

                  <label for="ProcessClient">N° do processo ;</label>
                  <input type="text" name="ProcessClient"  placeholder="Numero unico do processo" class="form-control">

                  <label for="relato">Relato do client ;</label>
                  <textarea name="relato" cols="30" rows="10" class="form-control"></textarea>

                      <input id="subA"  type="submit" value="Cadastrar" class="btn btn-success">

              </form>
            </div>
            
          
          <section class="consultas col-3 ">
              <div class="bloco-de-pesquisa row align-content-end ">
                  
                <div class="col-12 row  align-self-end container justify-content-center meu-form">
                  <form action="clients_adm.php" method="post"  class="col-12">
                    <input type="text" name="ordem" placeholder="name" class="form-control d-none" value="consultar">
                    <input type="submit" value="Exibir lista de clients " class="btn ExibirClients col-10">         
                  </form>
                
                  <div class="col-12">
                
                      <select name="selecione_o_tipy" id="selecione_o_tipo" class="btn">
                        <option value=""></option>
                        <option value="nome">nome completo</option>
                        <option value="tel">tel</option>
                        <option value="processo">processo</option>
                      
                      </select>

                    <input type="text" name="selec_client" id="selec_client" class="btn ">
                    <button type="button" value="buscar" id="btnC" class="btn col-10 mt-2">Aplicar filtro</button>
                  </div>
                </div>
              </div>
     


        
                <div class="bloco-de-consultas row " data-offset="0">

                <?php

//echo"<pre>";
//print_r( $_SESSION['lista']);
//echo "</pre>";


foreach($_SESSION['lista'] as $id =>$valor){

?>

<div class=" client_box col-10" >

  <div class="fundo_do_card row col-10 justify-content-between" >

  <h2 class="Nome_client col-12  <?php print_r( str_replace(" ","-", $valor['nome']))  ?>"><?php print_r($valor['nome']) ?></h2>
  
      <h4 class="col-10">n°processo</h4>
      <h4 class="N-pro col-10  <?php print_r($valor['processo']) ?>"><a href="#" class="link_n_pro"><?php print_r($valor['processo']) ?></a>  </h4>

      </div>
  

      <div class="col-12 bottoes">
        <button type="button" class="acessar btn my-btn" ><i class="fa-solid fa-user"></i></button>
        <button type="button" class="atualizar btn my-btn"><i class="fa-solid fa-pen-to-square"></i></button>
        <button type="button" class="remover btn my-btn"><i class="fa-solid fa-xmark"></i></button>
      </div>

</div>




<?php
 }
?>

      </div>

    </section>

    </section>

          
    </div>
            
    </section>

  
  

          
    </div>

      


      
          
     

    <div>notas do adv</div>
        
       
    

        <footer>
            <p>rodape</p>
        </footer>
    

    
    
  <script src="alt.js"></script>
 

            <!-- Optional JavaScript -->
    <script src="My-js.js"></script>
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
    <script src="js/bootstrap.min.js"></script>

  </body>
</html>

<?php
  }
?>