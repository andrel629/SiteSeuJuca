import BuscaProcesso from "busca-processos-judiciais";

async function buscarProcesso (num) {
    const busca = new BuscaProcesso(
      "TJSE",
      "APIKey cDZHYzlZa0JadVREZDJCendQbXY6SkJlTzNjLV9TRENyQk1RdnFKZGRQdw==",
    );
    return busca.getStringified(num); //utilizar getstringfield para evitar incosistencias
  }
//******botoes******************************************** */


    function vai_ate(tamanho,keycode,numerocha,prox){
        if(tamanho<numerocha){
            tamanho++
        console.log(tamanho)
        } else if(keycode==8){
            console.log("apagar um digito")
        } else {
            $(prox).focus()
        }
    }
  /************************* */
 $("#np-bp").focus(function(){
    $("#np-bp").val("")
 })
  $("#np-bp").keydown(function(event){
    var tamanho=($("#np-bp").val()).length
    var keycode = event.which;
    vai_ate(tamanho,keycode,7,"#digito-bp")
  })

  /****************************** */
  $("#digito-bp").focus(function(){
    $("#digito-bp").val("")
 })
  $("#digito-bp").keydown(function(event){
    var tamanho=($("#digito-bp").val()).length
    var keycode = event.which;
    vai_ate(tamanho,keycode,2,"#ano-bp")
  })
  /********************************* */
  $("#ano-bp").focus(function(){
    $("#ano-bp").val("")
 })
  $("#ano-bp").keydown(function(event){
    var tamanho=($("#ano-bp").val()).length
    var keycode = event.which;
    vai_ate(tamanho,keycode,4,"#orgao-bp")
  })
  /************************************ */
  $("#orgao-bp").focus(function(){
    $("#orgao-bp").val("")
 })
  $("#orgao-bp").keydown(function(event){
    var tamanho=($("#orgao-bp").val()).length
    var keycode = event.which;
    vai_ate(tamanho,keycode,1,"#tribunal-bp")
  })
  /************************************ */
  $("#tribunal-bp").focus(function(){
    $("#tribunal-bp").val("")
 })
  $("#tribunal-bp").keydown(function(event){
    var tamanho=($("#tribunal-bp").val()).length
    var keycode = event.which;
    vai_ate(tamanho,keycode,2,"#forum-bp")
  })
  /************************************ */
  $("#forum-bp").focus(function(){
    $("#forum-bp").val("")
 })
  $("#forum-bp").keydown(function(event){
    var tamanho=($("#forum-bp").val()).length
    var keycode = event.which;
    vai_ate(tamanho,keycode,4,"#btnbp")
  })
  
  







  var pnum;
  
  $("#btnbp").click(function(){

    var dadosbp = Array()

    dadosbp.push($("#np-bp").val())
    dadosbp.push($("#digito-bp").val())
    dadosbp.push($("#ano-bp").val())
    dadosbp.push($("#orgao-bp").val())
    dadosbp.push($("#tribunal-bp").val())
    dadosbp.push($("#forum-bp").val())

    pnum=dadosbp.join("")

    console.log(pnum)

    

    
    

  
buscarProcesso(pnum)
    .then((data) => (
      (JSON.parse(data).hits.hits).forEach(function(e,i) {
        console.log(e) //processos
        if(i>0) //pois 0 é o primeiro processo
        {
          console.log("temos mais de um processo!")
        }
      })
    ))


    .catch((erro) => console.log(erro));

  //********coletando dados********************************

    //numero do processo 
    buscarProcesso(pnum)
    .then((data) => (
      ((JSON.parse(data).hits.hits).forEach(function(e,i) {
        if(i==0){
        $(".NP").text(e._source.numeroProcesso)
        }
       //processos
      }))
    ))


    //assuntos

    //Classe processual
    buscarProcesso(pnum)
    .then((data) => (
      ((JSON.parse(data).hits.hits).forEach(function(e,i) {
        if(i==0){
          $(".CL").text(e._source.classe.nome)
        }
       //processos
      }))
    ))
    
    //orgao Jugador
        buscarProcesso(pnum)
        .then((data) => (
          ((JSON.parse(data).hits.hits).forEach(function(e,i) {
            if(i==0){
              $(".OG").text(e._source.orgaoJulgador.nome)
            }
           //processos
          }))
        ))
    
    //grau
        buscarProcesso(pnum)
        .then((data) => (
          ((JSON.parse(data).hits.hits).forEach(function(e,i) {
            if(i==0){
              $(".G").text(e._source.grau)
            }
           //processos
          }))
        ))

        //tribunal
        buscarProcesso(pnum)
        .then((data) => (
          ((JSON.parse(data).hits.hits).forEach(function(e,i) {
            if(i==0){
              $(".TB").text(e._source.grau.tribunal)
            }
           //processos
          }))
        ))

        //formato
        buscarProcesso(pnum)
        .then((data) => (
          ((JSON.parse(data).hits.hits).forEach(function(e,i) {
            if(i==0){
              $(".F").text(e._source.formato.nome)
            }
           //processos
          }))
        ))
    
    
    
    
       
    //esplorando as movimentações  
       

        

     
       
    })
        

        
