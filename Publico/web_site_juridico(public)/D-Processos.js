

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
  })

