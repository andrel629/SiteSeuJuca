import BuscaProcesso from "./node_modules/busca-processos-judiciais/dist/index.mjs";

async function buscarProcesso (num) {
    const busca = new BuscaProcesso(
      "TJSE",
      "APIKey cDZHYzlZa0JadVREZDJCendQbXY6SkJlTzNjLV9TRENyQk1RdnFKZGRQdw==",
    );
    return busca.getCleanResult(num);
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

    pnum = "00292086320178250001";

    
    

  
buscarProcesso(pnum)
    .then((data) => console.log(data))
    .catch((erro) => console.log(erro));

  //********coletando dados********************************

    //numero do processo 
    buscarProcesso(pnum)
    .then((data) => $(".NP").text("n°Processo= "+data.numeroProcesso))
    //Classe processual
        buscarProcesso(pnum)
        .then((data) => $(".CL").text(data.classeProcessual
        ))
    //orgao Jugador
        buscarProcesso(pnum)
        .then((data) => $(".OG").text(data.orgaoJulgador))
    //grau
        buscarProcesso(pnum)
        .then((data) => $(".G").text(data.grau
        ))
    //ultima atualização
        buscarProcesso(pnum)
        .then((data) => $(".UA").text(data.ultimaAtualizacao))
    //movimentos
       
    //esplorando as movimentações  
       

        

       $(document).ready(function(){
        for (let id = 10; id > 4; id--) {
            console.log(id)
        }
       
       }) 
       
    })
        

       