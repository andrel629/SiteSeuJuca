$(document).ready(
    function () {
      $("#btnA").click(function(){

      $.get("adv.php", function(data, status){
      console.log("Data: " + data + "\nStatus: " + status);
      });
    
    });
    });

    let ap1='ap1d1';
    
    let ap2='ap2d1';
    
    let ap3='ap3d1';
    let dbpc='dbpc';
    
    function animamy(target,animacao,){
     
    

      $(target).addClass(animacao)

      $(target).removeClass('Op0')
      

   
      
    };


     
    

    

    let camadaG = document.querySelector("#camada-gradiend") ;
    
    let capaobsr = new IntersectionObserver((e)=>{
      
      e.forEach(en => {
        if(en.isIntersecting==true){
          

          animamy(".cont-log",ap1 )
          animamy(".titulo",ap2)
          animamy(".subtitulo",ap3)
          animamy("#btnzap",dbpc)
        }

      });
    });
    
    capaobsr.observe(camadaG)

    
    let  secCardAtua = document.querySelector(".cards-atu") ;
    let carAT1 = document.querySelector(".CAP") ;
    let carAT2 = document.querySelector(".CAPC") ;
    let carAT3 = document.querySelector(".CAUC") ;
    let carAT4 = document.querySelector(".CAU") ;
    
   

    let cardAtua = new IntersectionObserver((e)=>{
      
      e.forEach(en => {
        if(en.isIntersecting==true){
          console.log("ola")
         animamy(carAT1,'cardanim')
         animamy(carAT2,'cardanim2')
         animamy(carAT3,'cardanim2')
         animamy(carAT4,'cardanim')
        }
      });
    });

    cardAtua.observe(secCardAtua);

 
    $(carAT1).hover(function(){
      $(carAT1).removeClass('my-col-10')
      $(carAT1).addClass('my-col-12')
    },function(){
      $(carAT1).addClass('my-col-10')
      $(carAT1).removeClass('my-col-12')
    })

    $(carAT2).hover(function(){
      $(carAT2).removeClass('my-col-10')
      $(carAT2).addClass('my-col-12')
    },function(){
      $(carAT2).addClass('my-col-10')
      $(carAT2).removeClass('my-col-12')
    })

    $(carAT3).hover(function(){
      $(carAT3).removeClass('my-col-10')
      $(carAT3).addClass('my-col-12')
    },function(){
      $(carAT3).addClass('my-col-10')
      $(carAT3).removeClass('my-col-12')
    })

    $(carAT4).hover(function(){
      $(carAT4).removeClass('my-col-10')
      $(carAT4).addClass('my-col-12')
    },function(){
      $(carAT4).addClass('my-col-10')
      $(carAT4).removeClass('my-col-12')
    })



    let est = document.querySelector(".star-gatilho") ;
    let avaliacoes = document.querySelector(".avaliacoes") ;
    
    let estrelaG = new IntersectionObserver((e)=>{
      
      e.forEach(en => {
        if(en.isIntersecting==true){
          

          animamy(".x",'star' )
          animamy(".xx",'starxx')
          animamy(".xxx",'starxxx')
         
          
        }

      });
    },{
      rootMargin:'0px'
    } );
    
    estrelaG.observe(avaliacoes)

    
    
    let Avobs = new IntersectionObserver((e)=>{
      
      e.forEach(en => {
        if(en.isIntersecting==true){
          

          animamy(".av1",'SdDAV1' )
          animamy(".av2",'SdDAV2')
          animamy(".av3",'SdDAV3')
          animamy(".av4",'SdDAV4')
        }

      });
    });
    
    Avobs.observe(avaliacoes)


    function destaque(target,aDireita,aEsquerda){
          $(target).addClass("My-col-lg-4")
          $(aDireita).addClass("intermediario")
          $(aDireita).removeClass("card_atuacao")

          $(aEsquerda).addClass("intermediario")
          $(aEsquerda).removeClass("card_atuacao")

          $(target).removeClass("card_atuacao")


    }
    function desfocar(target,aDireita,aEsquerda){
      $(target).removeClass("My-col-lg-4")
      $(aDireita).removeClass("intermediario")
      $(aDireita).addClass("card_atuacao")
      
      $(aEsquerda).removeClass("intermediario")
      $(aEsquerda).addClass("card_atuacao")

      $(target).addClass("card_atuacao")
    }




    $(".CAP").hover(function(){
      destaque(".CAP",".CAPC")
      
    },function(){ 
      desfocar(".CAP",".CAPC")

    })
    $(".CAPC").hover(function(){
      destaque(".CAPC",".CAP",".CAUC")
      
    },function(){ 
      desfocar(".CAPC",".CAP",".CAUC")

    })
    $(".CAUC").hover(function(){
      destaque(".CAUC",".CAPC",".CAU")
      
    },function(){ 
      desfocar(".CAUC",".CAPC",".CAU")

    })
    $(".CAU").hover(function(){
      destaque(".CAU",".CAUC")
      
    },function(){ 
      desfocar(".CAU",".CAUC")

    })
    /***** fim do index php*******************/
    /********inicio do func php**************************** */

    