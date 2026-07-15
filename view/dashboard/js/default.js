$(document).ready(function(){
	
	
	$(document).on('click','#logout_btn',function(){
		console.log("log out please");
	});

	function saveTask(task,status){
		$.ajax({
			url:'data/taskdata.php',
			method:'POST',
			async:false,
			dataType:'json',
			data:{task:task,status:status,event:'save'},
			beforeSend:function(xhr){
			},
			success:function(data){
				console.log(data);
				
			},
			complete:function(){
			
			
			},
			error:function(xhr,status,error){
				console.log(xhr);
				console.log(status);
				console.log(error);
			}

		});
   }

	$(document).on('click','#taskNew_btn',function(){
		console.log("task save clicked!");
		
		const taskName = document.getElementById("taskName_input").value;
		const selectedStatus = document.querySelector('input[name="taskStatusGroup"]:checked')?.value; 

		saveTask(taskName,selectedStatus);
	});

	

	
});