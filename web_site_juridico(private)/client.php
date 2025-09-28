<?php
session_start();

$dados=$_SESSION['dados'];

/*echo'<pre>';
print_r($dados);
echo'</pre>';
*/

if (is_array($dados) && $dados['nivel_de_acesso']==1) {?>
  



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
    <link rel="stylesheet" href="estilo.css">
    

    <!--biblioteca Jquery-->
    <script
      src="https://code.jquery.com/jquery-3.7.1.min.js"
      integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
      crossorigin="anonymous">
    </script>

    <title>Adv_generic</title>
  </head>

  <body class="">
    
    <header >
      
    <nav class="navbar navbar-expand-lg navbar-light bg-light ">
    <a class="navbar-brand" href="#">CLIENT</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
    </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">

      <ul class="navbar-nav mr-auto">
        <li class="nav-item ">
          <a class="nav-link" href="#">Home </a>
        </li>

        <li class="nav-item">
          <a class="nav-link " href="#">consultar processo</a>
        </li>

      </ul>


    <form class="form-inline my-2 my-lg-0" action="logica-login.php" method="post">
      <input name="login" class="form-control mr-sm-2" type="text" placeholder="login..." >
      <input name="senha" class="form-control mr-sm-2" type="text" placeholder="senha..." >

      <button class="btn btn-outline-success my-2 my-sm-0" type="submit">LOGIN</button>
    </form>

  </div>
  </div>
</nav>


<div id="capa" class="row ">
  <img src="img/Capa para facebook advogado moderno nude e verde escuro.png" alt="" srcset="" class="imagem-capa " >
</div>

    </header>

        <div id="corpo" class="row justify-content-center">
            <div id="esquerda" class="col-12 row ">
            <div class=" justify-content-center row col-12 mt-3 mb-3">

                <div id="apresentação" class=" justify-content-center row  ">
                <h1 class="display-6 col-10 ">Marcelo Tostes Advogados </h1>
                <h2 class=" col-11 ">Compromisso com a Inovação e Excelência Jurídica</h2>
                <p class="lead  col-12 ">
                Seja bem-vindo ao Marcelo Tostes Advogados, um escritório jurídico que há ...
                </p>
                </div>

            </div>


            <!--cards-->

            <div id="cards area de atuação" class="  justify-content-around row  col-12">
            
            <!--card inicio-->
            <div class="card col-12 col-lg-3 mt-2 ">   
            
                <img class="card-img-top d-none d-lg-block" src="img/100por180px.jpg" alt="Card image cap">

                <div class="card-body">
                    <h5 class="card-title">Direito Penal Tributário</h5>
                    <p class="card-text">Interposição de defesas, habeas corpus, recursos e demais medidas cabíveis contra eventuais denúncias ...</p>
                </div>
            
            </div>
            <!--card fim-->
            <!--card inicio-->
            <div class="card col-12 col-lg-3 mt-2 ">   
            
            <img class="card-img-top d-none d-lg-block" src="img/100por180px.jpg" alt="Card image cap">

                <div class="card-body">
                    <h5 class="card-title">Direito Trabalhista</h5>
                    <p class="card-text">Elaboração de contratos de trabalho.
                    Negociação com sindicatos e outras entidades que representam trabalhadores.
                    Defesa da empresa em ações trabalhistas.
                    Consultoria ...</p>
                </div>
            
            </div>
            <!--card fim-->
            <!--card inicio-->
            <div class="card col-12 col-lg-3 mt-2 ">   
            
            <img class="card-img-top d-none d-lg-block" src="img/100por180px.jpg" alt="Card image cap">

                <div class="card-body">
                    <h5 class="card-title">Direito Penal Tributário</h5>
                    <p class="card-text">Interposição de defesas, habeas corpus, recursos e demais medidas cabíveis contra eventuais denúncias crimes; acompanhamento de inquéritos, depoimentos, inquirições e outros atos pertinentes à área.</p>
                </div>
            </div>
            

            </div>
            <!--card fim-->
            


        </div>

        

    </div>


    <div class="row justify-content-center">
      <div class="col-5 bg-danger">
        

        <form action="send-email.php" method="post">
          <label for="Nome">Nome:</label><br>
          <input name="Nome" type="text"  id="">
          <br>
          <label for="email">email:</label><br>
          <input name="email" type="email"  id="">
          <br>
          <label for="assunto">assunto:</label><br>
          <input name="assunto" type="text"  id="">
          <br>
          <label for="mensagem">sua mensagem:</label><br>
          <textarea name="mensagem" id="" cols="30" rows="10"></textarea><br>

          <button type="submit">enviar</button>
        </form>  

      </div>

      <div class="col-5 bg-primary">
        <div id="endereço">
        <h2>Nosso Endereço</h2>
        <p>Avenida Pau no seu cu</p>
        <p>Perto da casa da sua mãe</p>
        <p>São Paulo-sp</p>
        <p>Cep</p>
        </div>
        
        <div class="">
        <i class="fa-brands fa-facebook"></i>
        <span>redeA</span>
        <br>

        <i class="fa-brands fa-facebook"></i>
        <span>redeA</span>
        <br>

        <i class="fa-brands fa-facebook"></i>
        <span>redeA</span>
        <br>

        <i class="fa-brands fa-facebook"></i>
        <span>redeA</span>
        <br>

        </div>
        

      </div>
    </div>

        <div class="row col-12 justify-content-center">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3917.2438038355745!2d-37.05105072421209!3d-10.944947122367314!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x71ab6b4992c84d3%3A0x71cce528c7989ecf!2sCEAC%20-%20Centro%20de%20Atendimento%20ao%20Cidad%C3%A3o!5e0!3m2!1spt-BR!2sbr!4v1708567531930!5m2!1spt-BR!2sbr"  class="col-12 mt-3 mb-3  my-map" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>


        <footer>
            <p>rodape</p>
        </footer>
    </div>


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
