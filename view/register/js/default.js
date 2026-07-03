$(document).ready(function(){
	$(document).on('click','#register_btn',function(){
		username = "";
		password = "";
		username = $('#userRegister_id').val();
		password = $('#passRegister_id').val();
		if ((username !== "") && (password !== "")) {
			
		
			$.ajax({
				url:'data/registerdata.php',
				method:'POST',
				async:true,
				dataType:'text',
				data:{action:'register',username:username,password:password},
				beforeSend:function(xhr){
				},
				success:function(data){
					if(data == "success"){
							 window.location.href="http://localhost/ryb/dashboard";		
						}else{
							console.log(data);
							alert("Informations provided are existing in database.");
							$('#userRegister_id').val("");
							$('#passRegister_id').val("");
						}
						
				},
				error:function(xhr,status,error){
					 console.log(xhr);
					 console.log(status);
					 console.log(error);
				}
	
			});
			
		} else {
			
			
			alert("please fill all the boxes.");
		}


		
		


		
		
		
	});	
});

