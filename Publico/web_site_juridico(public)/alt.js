
   
    $("#btnA").click(function() {

        const xhr = new XMLHttpRequest();

        xhr.open("GET", "aab.html", true); // Substitua a URL pela sua API ou arquivo

        xhr.onreadystatechange = function() {
        
          if (xhr.readyState === 4 && xhr.status === 200) {
        let responseText = xhr.responseText;


        
        
        //console.log(xhr);
         // Faça algo com o responseText, como processar os dados ou atualizar a página

         document.getElementById('preencher').innerHTML=responseText;
}
};
xhr.send();


}) ;
$(document).ready( function(){
    
  //alterando o placeholder da bara de busca

  $( "#selecione_o_tipo" ).on( "change", function() {

    $("#selec_client").attr( "placeholder", $("#selecione_o_tipo").val() );

  console.log( $("#selecione_o_tipo").val()

  );
  });

  //'''''''''''''''''''''''''''''''''''''''''''''
    //buscando um client especifico
  $("#btnC").click(function(){

    //buscando um client especifico
      



    if( $("#selecione_o_tipo").val()!="" &&  $("#selec_client").val()!=""){

      let valorBusca = $("#selecione_o_tipo").val();
      //let textbusca =  $("#selec_client").val();
      let busca = $("#selec_client").val();
      let claBusca = $("."+busca.replace(" ","-")).closest("#client_box");


      
      let conteudo = claBusca.html()
      

      
      let conteudoNome = claBusca.find(".Nome_client")
      
      let conteudotel = claBusca.find(".tel-b")
      
      let conteudoprocesso = claBusca.find(".N-pro")

      let conteudoEmail=claBusca.find(".email-b")
      
      let conteudorel = claBusca.find(".relatos_client")
      
      

      
      
      
      

      if ($("#selecione_o_tipo").val()=="nome") {
        
        $("#pesquisa-nome").text(conteudoNome.text())
            $("#input-name-pesq").val(conteudoNome.text())
        $("#pesquisa-proces").text(conteudoprocesso.text())
            $("#input-proces-pesq").val(conteudoprocesso.text())
        $("#pesquisa-tel").text(conteudotel.text())
            $("#input-tel-pesq").val(conteudotel.text())
        $("#pesquisa-email").text(conteudoEmail.text())
            $("#input-email-pesq").val(conteudoEmail.text())
        $("#pesquisa-rel").text(conteudorel.text())
            $("#input-rel-pesq").val(conteudorel.text()) 
        
        
        
       

        //console.log(" a busca atravez de " +valorBusca+ " para " +textbusca+ ".")

      }else if(($("#selecione_o_tipo").val()=="tel") ){
        
        $("#pesquisa-nome").text(conteudoNome.text())
            $("#input-name-pesq").val(conteudoNome.text())
        $("#pesquisa-proces").text(conteudoprocesso.text())
            $("#input-proces-pesq").val(conteudoprocesso.text())
        $("#pesquisa-tel").text(conteudotel.text())
            $("#input-tel-pesq").val(conteudotel.text())
        $("#pesquisa-email").text(conteudoEmail.text())
            $("#input-email-pesq").val(conteudoEmail.text())
        $("#pesquisa-rel").text(conteudorel.text())
            $("#input-rel-pesq").val(conteudorel.text()) 
       
        


      }
     else if(($("#selecione_o_tipo").val()=="processo") ){ 
      
      $("#pesquisa-nome").text(conteudoNome.text())
          $("#input-name-pesq").val(conteudoNome.text())

      $("#pesquisa-proces").text(conteudoprocesso.text())
          $("#input-proces-pesq").val(conteudoprocesso.text())

      $("#pesquisa-tel").text(conteudotel.text())
          $("#input-tel-pesq").val(conteudotel.text())

      $("#pesquisa-email").text(conteudoEmail.text())
          $("#input-email-pesq").val(conteudoEmail.text())

      $("#pesquisa-rel").text(conteudorel.text())
          $("#input-rel-pesq").val(conteudorel.text()) 

       }

    }
    
  });


  //''''''''''''''''''''''''''''''''''''''''''''''''

  $("#btnAtualizar").click(function () {
    $("#fundo_do_card").addClass("d-none");

    $("#form-update").addClass("d-block");
  })


  console.log("aqui");
});







