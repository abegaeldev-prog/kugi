$(document).ready(function(){
	
	
	$(document).on('click','#logout_btn',function(){
		console.log("log out please");
	});

	$(document).on('click','#taskNew_btn',function(){
		console.log("task save clicked!");
		const taskName = document.getElementById("taskName_input").value;
		const selectedStatus = document.querySelector('input[name="taskStatusGroup"]:checked')?.value; 
		console.log(taskName);
		console.log(selectedStatus);
	});

	
});