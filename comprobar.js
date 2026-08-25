$(document).ready(function() 
{    
	var timeSlide = 1000;
	  $('#timer').hide(0);
	  $('#timer').css('display','none');
	  
    $('#login_button').click(function(){
		//se comprueba si esta vacio 
		 setTimeout(function(){
			if ( $('#user').val() != "" && $('#password').val() != "" )
			{
				var username = $('#user').val();        
				var password = $('#password').val();        
				var dataString = 'username=' + username + '&password=' + password;
				//muestra un spin de cargando
				//$('#msj').html('<i class="fas fa-spinner fa-spin"></i>');
				$.ajax({
					type: "POST",
					url: "checklogin.php",
					data: dataString,
					success: function(msj) {
						//si el resultado es uno, aparece un mensaje 
						if ( msj == 1 ){
							var parentClass = $('#user').attr('class');
							//$('#user').removeClass();
							$('#user').css({"background-color": "rgb(87, 184, 70)", "color": "#fff"});
							$('#password').css({"background-color": "rgb(87, 184, 70)", "color": "#fff"});
							//$('#msj').html("<span class='txt1'>Wait Please...</span>");
							setTimeout(function(){
									
									window.location.href = "system/index.php";
								},(timeSlide + 120));
							
							//$('#msj').html('<span class="txt3">This Username exist c:</span>');
							//$('#symbol').css("color", "#28a745");;
						}	
						//Si no quiere decir que el usuario no existe y el input se volvera rojo
						else if(msj == 0){	
							$('#password').css({"background-color": "#e03636", "color": "#fff"});
							$('#msj').html("<span class='txt3'>Incorrect password, retry.</span>");
							$('#msj').slideDown(1120);
							$('#msj').fadeOut(2120);
						}
						else
						{
							$('#user').css({"background-color": "#e03636", "color": "#fff"});
							$('#msj').html("<span class='txt3'>This username does not exist or is inactive.</span>");
							$('#msj').slideDown(1120);
							$('#msj').fadeOut(2120);
						}
					},
					error: function() 
					{
						alert("Error while trying to connect.");
					}
				});
			}
			else
			{
				alert("Empty Fields!.");
			}
		 });
		return false;		 
    });
});    