$(document).ready(function(){
	
	

	$(document).on('click','#logout_btn',function(){
		console.log("log out please");
	});

	
   readTask('%%');
   //Function to read task ----------------------------------------------------------------

     function readTask(keyword){
		console.log('read function');
    $.ajax({
        url:'data/taskdata.php',
        method:'POST',
        async:false,
        dataType:'json',
        data:{keyword:keyword,event:'readTask'},
        beforeSend:function(xhr){
            //loadSpinner();
        },
        success:function(data){
			let outputVal;
			let html = "";
			
			//const wrap = document.getElementById('cb_wrapper');
			//const cb = document.createElement("input");
			
			data.forEach(e => {
                taskName = e.task;
				taskDone = e.done;
				console.log(taskName);
				console.log(taskDone);
				//createCheckbox(taskDone);
				html+="<hr><p>"+taskName+" <input type='number' placeholder='"+taskDone+"'>&nbsp;<input type='button' value='update'>&nbsp;<input type='button' value='delete'></p>";
				for(let x = 0 ; x<365 ; x++){
					if(x<taskDone){
						html+="<input type='checkbox' checked='true'>";
					}else{
						html+="<input type='checkbox'>";
					}
					
				}
				
				
            });
			document.getElementById("cb_wrapper").innerHTML = html;
			//console.log(output);
            //document.getElementById("taskDisplay_id").innerHTML = output;
            
        },
        complete:function(){
            //loadSpinner();
           
        },
        error:function(xhr,status,error){
             console.log(xhr);
             console.log(status);
             console.log(error);
        }

    });
   }

	$(document).on('click','#taskAdd_btn',function(){
		console.log("task save clicked!");
		const taskName = document.getElementById("taskName_id").value;
		const taskDone = 0;
		console.log(taskName);
		console.log(taskDone);
		/*
		const taskName = document.getElementById("taskName_input").value;
		const selectedStatus = document.querySelector('input[name="taskStatusGroup"]:checked')?.value; 

		saveTask(taskName,selectedStatus);
		*/
	});

	//Function to save task ----------------------------------------------------------------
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

	

	
});