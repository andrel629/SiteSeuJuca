<!DOCTYPE html>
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
    
        <!-- Optional JavaScript -->
        
        

   
        <!--biblioteca Jquery-->
        <script
      src="https://code.jquery.com/jquery-3.7.1.js"
      integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
      crossorigin="anonymous"></script>
    
        <title>Adv_generic</title>
      </head>
    
<body>

    <div>
      <input type="text" placeholder="processo" id="np-bp">
      <input type="text" placeholder="digito" id="digito-bp">
      <input type="text" placeholder="ano" id="ano-bp">
      <input type="text" placeholder="orgao" id="orgao-bp">
      <input type="text" placeholder="tribunal" id="tribunal-bp">
      <input type="text" placeholder="forum" id="forum-bp">
    <input type="button" value="procurar" id="btnbp">

    </div>
    <div class="container">
      <h2 class="NP"></h2>
      <div class="">
        <span>classe Processual; </span><span class="CL"></span><br>
        <span>orgao jugador; </span><span class="OG"></span><br>
        <span>grau; </span><span class="G"></span><br>
        <span>ultima atualização; </span><span class="UA"></span><br>
          <br>
          <span>movimentação; </span><span class="M"></span><br>
          <br>
          
          <?php
          
            for ($i = 0; $i <= 25; $i++) { ?>
              
          

          
          
          

          <div class="M-<?php  echo $i;  ?>">
          <span>Nome; </span><span class="M-N"></span><br>
          <span>Data; </span><span class="M-D"></span><br>
          <span>Hora; </span><span class="M-H"></span><br>
          <hr>
          
           
          
          </div>
          
          <?php  }  ?>

    </div>
   






  <script type="module" src="B-Processos.js"></script>

 
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
    <script src="js/bootstrap.min.js"></script>

</body>
</html>