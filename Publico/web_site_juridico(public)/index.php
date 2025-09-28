<?php
session_start();
?>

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

  <body >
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
                        <a class="nav-link text-light" href="#">consultar processo</a>
                        </li>
    
                    </ul>
    
    
                    <form class="form-inline my-2 my-lg-0" action="logica-login.php" method="post">
                        
                        <input name="login" class="form-control mb-3 " type="text" placeholder="login..." >
                        <input name="senha" class="form-control mb-3 " type="text" placeholder="senha..." >
    
                        <button class="btn btn-outline-success mb-3" type="submit">LOGIN</button>
                        </form>
    
                
                </div>
            </nav>

    </header>

    <section id="camada-gradiend" class="row ">
        

        <div class="row justify-content-center mr-auto ml-auto caixa-capa" >
                
            <div class="  col-10 col-sm-12 container ml-auto mr-auto" >
                    <div class="cont-log Op0 row justify-content-center mt-3 ml-md-auto mr-md-auto col-md-5 ">   
                        <img src="./img/Logo advogado cinza.png" alt=""  class=" " id="logo">
                    </div>
                    
                    <div class="row  container  mt-2 ml-auto mr-auto justify-content-center">
                        <h1 class="titulo ">Excelência Jurídica Sem Limites</h1>
                        <h4 class="subtitulo">Nossa Missão é Alcançar Resultados Extraordinários    para Cada Cliente, Sempre com Integridade e Dedicação </h4>
                    </div>
                        
                    <div class="row  justify-content-center ml-auto mr-auto mt-5 container" id="cpa">

                        <button type="button" class="btn mb-5  " id="btnzap" value="entre em contato conosco"><i class="fa-brands fa-whatsapp fa-xl"></i>  Entre em contato conosco</button>
                    </div>
            </div>
        </div>
            
    </section>
    
    

    <section class="row cards-atu justify-content-center">
        
        <div class="card_atuacao CAP  mr-auto mr-sm-2 col-10 col-sm-5 col-md-5 col-lg-2 card ">
            
            <div class="img_card">
            <img class="card-img-top" src="./img/_b93199ec-673a-424d-9cca-cf054af730b7.jpg" alt="Card image cap">
            </div>

                <div class="card-body ">
                  <h5 class="card-title DC mr-auto ml-auto ">Direito Civil</h5>
                  <p class="card-text ">Protega seus direitos e os direitos daqueles que voce ama, fale conosco</p>
                </div>
            
        </div>
        <div class="card_atuacao CAPC ml-auto ml-sm-2 col-10 col-sm-5 col-md-5 col-lg-2 card ">
            
            <div class="img_card">
            <img class="card-img-top" src="./img/carteira de trabalho.jpg" alt="Card image cap">
            </div>

                <div class="card-body">
                  <h5 class="card-title  mr-auto ml-auto">Direito do Trabalho</h5>
                  <p class="card-text">Seus direitos trabalhistas são de suma prioridade e importancia, e temos a obrigação de lutar junto por eles.</p>
                </div>
            
        </div>
        <div class="card_atuacao CAUC mr-auto mr-sm-2 ml-lg-3 col-10  col-sm-5 col-md-5 col-lg-2 card ">
            
            <div class="img_card">
            <img class="card-img-top" src="./img/empresario-bem-sucedido-trabalhando.jpg" alt="Card image cap">
            </div>

                <div class="card-body">
                  <h5 class="card-title  mr-auto ml-auto">Direito Empresarial</h5>
                  <p class="card-text">Garantindo a segurança juridica da sua empresa, e garantindo seu crecimento.</p>
                </div>
            
        </div>
        <div class="card_atuacao CAU ml-auto ml-sm-2 col-md-5 col-10 col-sm-5 col-lg-2 card ">
            
            <div class="img_card">
            <img class="card-img-top" src="./img/Broward-Personal-Defense-Attorney.jpg" alt="Card image cap">
            </div>

                <div class="card-body">
                  <h5 class="card-title  mr-auto ml-auto">Direito Criminal</h5>
                  <p class="card-text">Com amplo conhecimento das leis e das estratégias de defesa. Agilidade, transparência e compromisso com o seu caso. </p>
                </div>
                
        
    </div>
        
    </section>

    <section class="row  avaliacoes justify-content-around">

        <div class="tituloAvaliacoes mb-3 col-12 justify-content-center mt-3 "> 
            <h2 class=" ml-3 " >Advogado 5 estrelas no Google</h2>
            
        </div>
        <div class=" mt-4 mb-5 col-12 row justify-content-center estrelas-cet ">
            <i class="fa-solid fa-star fa-lg x Op0"></i>
            <i class="fa-solid fa-star fa-xl xx  Op0"></i>
            <i class="fa-solid fa-star fa-2xl xxx  Op0"></i>
            <i class="fa-solid fa-star fa-xl xx  Op0"></i>
            <i class="fa-solid fa-star fa-lg x Op0"></i>
        </div>

        <!--os cards de avaliação comecam aqui-->
        <div class="avaliacao av1 row col-12 col-sm-8 col-md-5 mr-sm-5 ml-md-4 mb-3 mt-3  justify-content-center">
            <div class="avalicao-cabec row col-12 ">
                
                    <img src="./img/imagen-fot.png" alt="" srcset="" class="icon-ava  " >
                
                <div class="  col-8 ava-cab">
                    <p class=" p-titulo">Helington J.Silva</p>
                    <p class=" p-sub">n comentarios</p>
                </div>
                <div class="estrelas  col-12">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>    
            </div>
            
            <div class="comentario col-12 mt-3 mb-3">
                <p class="">Então.... Tarcisio sempre auxiliou eu e minha família nos assuntos relacionados ao meio jurídico em amplo temas... herança familiar... processos envolvendo prestadores de serviços....etc
                    E todos eles foram bem conduzidos e orientados pelo brilhante trabalho por ele é sua equipe.</p>
            </div>

        </div>

        <div class="avaliacao av2 star-gatilho row col-12 col-sm-8 col-md-5 ml-sm-5 mr-md-2 mb-3 mt-3 justify-content-center">
            <div class="avalicao-cabec row col-12 ">
                
                    <img src="./img/imagen-fot.png" alt="" srcset="" class="icon-ava  " >
                
                <div class="  col-8 ava-cab">
                    <p class=" p-titulo">Helington J.Silva</p>
                    <p class=" p-sub">n comentarios</p>
                </div>
                <div class="estrelas  col-12">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>    
            </div>
            
            <div class="comentario col-12 mt-3 mb-3">
                <p>Então.... Tarcisio sempre auxiliou eu e minha família nos assuntos relacionados ao meio jurídico em amplo temas... herança familiar... processos envolvendo prestadores de serviços....etc
                    E todos eles foram bem conduzidos e orientados pelo brilhante trabalho por ele é sua equipe.</p>
            </div>

        </div>
        <div class="avaliacao av3  row col-12 col-sm-8 col-md-5 mr-sm-5 ml-md-4 mb-3 mt-3  justify-content-center">
            <div class="avalicao-cabec row col-12 ">
                
                    <img src="./img/imagen-fot.png" alt="" srcset="" class="icon-ava  " >
                
                <div class="  col-8 ava-cab">
                    <p class=" p-titulo">Helington J.Silva</p>
                    <p class=" p-sub">n comentarios</p>
                </div>
                <div class="estrelas  col-12">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>    
            </div>
            
            <div class="comentario col-12 mt-3 mb-3" >
                <p>Então.... Tarcisio sempre auxiliou eu e minha família nos assuntos relacionados ao meio jurídico em amplo temas... herança familiar... processos envolvendo prestadores de serviços....etc
                    E todos eles foram bem conduzidos e orientados pelo brilhante trabalho por ele é sua equipe.</p>
            </div>

        </div>

        <div class="avaliacao av4 row col-12 col-sm-8 col-md-5 ml-sm-5 mr-md-2 mb-3 mt-3 justify-content-center">
            <div class="avalicao-cabec row col-12 ">
                
                    <img src="./img/imagen-fot.png" alt="" srcset="" class="icon-ava  " >
                
                <div class="  col-8 ava-cab">
                    <p class=" p-titulo">Helington J.Silva</p>
                    <p class=" p-sub">n comentarios</p>
                </div>
                <div class="estrelas  col-12">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>    
            </div>
            
            <div class="comentario col-12 mt-3 mb-3">
                <p>Então.... Tarcisio sempre auxiliou eu e minha família nos assuntos relacionados ao meio jurídico em amplo temas... herança familiar... processos envolvendo prestadores de serviços....etc
                    E todos eles foram bem conduzidos e orientados pelo brilhante trabalho por ele é sua equipe.</p>
            </div>

        </div>
        
    </section >
    <section class="row comunica justify-content-center ">
        
        <div class=" col-10 col-sm-9 col-md-7 col-lg-6 sjdiv ">
            <img src="./img/sem dundo.png" alt="" srcset="" class=" mt-5 mb-5 seu-juca">
        </div>

        <div class=" col-10 col-sm-9 col-md-7 col-lg-5">
            <h1 class="mr-auto mb-3 mt-lg-5 mb-lg-none">Envie seu email</h1>
            
            <form action="send-email.php" method="post" id="email-form"  class="mb-5">
            
                <input name="Nome" type="text"  id="" placeholder="Nome" class="email-form-text ml-2 mr-auto d-flex">
        
                <input name="email" type="email"  id="" placeholder="Seu email" class="email-form-email ml-2 mr-auto d-flex">
    
                <input name="assunto" type="text"  id="" placeholder="Assunto" class="email-form-text ml-2 mr-auto d-flex">
        
            
                <textarea name="mensagem" id="" rows="10" placeholder="Sua Mensagen..." class="text-rel ml-2 d-flex"></textarea><br>

            <button type="submit" id="btn-send-email" class="btn mr-auto mb-3"><i class="fa-solid fa-envelope fa-lg"></i>  Enviar</button>
            <div style="clear:both;"></div>
            </form>  
 

      </div>
    </section>
    
    





    <!--<footer class="d-block">
        <p>od direitos da imagen da capa são reservados a; <a href="https://br.freepik.com/fotos-gratis/martelo-da-corte-e-livros-conceito-de-julgamento-e-direito_8760908.htm#query=background%20direito&position=18&from_view=keyword&track=ais&uuid=9296ffc8-5baf-4541-b901-ed850f625d60">Imagem de Racool_studio</a> no Freepik</p>
        <a href="https://br.freepik.com/fotos-gratis/empresario-bem-sucedido-trabalhando_5400845.htm#query=direito%20empresarial&position=5&from_view=keyword&track=ais&uuid=bd768c66-8ff2-45a7-866b-e3f2425be4e2">Imagem de pressfoto</a> no Freepik

    </footer>-->

    <!-- Optional JavaScript -->
    <script src="My-js.js"></script>

    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
    <script src="js/bootstrap.min.js"></script>

  </body>
</html>