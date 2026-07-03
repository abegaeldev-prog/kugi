$(document).ready(function(){

	$(document).on('click','#login_btn',function(){
		username = $('#inputUsernameLogin').val();
		password = $('#inputPasswordLogin').val();

		console.log(username);
		console.log(password);

		$.ajax({
			url:'data/logdata.php',
			method:'POST',
			async:true,
			dataType:'text',
			data:{event:'login',username:username,password:password},
			beforeSend:function(xhr){
			},
			success:function(data){
				console.log(data+" result");
				if(data == "passed"){
					window.location.href="http://localhost/ryb/presentation";
				}
				if(data == "failed"){
					alert("incorrect username or password!");
				}
			},
			error:function(xhr,status,error){
				 console.log(xhr);
				 console.log(status);
				 console.log(error);
			}

		});

	});
});