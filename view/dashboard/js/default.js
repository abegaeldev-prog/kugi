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
			//addded - 08-26-2026
		data.forEach(e => {

			html += `
				<div class="task-row" id="row-${e.id}">
					<hr>

					<p>
						${e.task}

						<input 
							type="number"
							id="number-${e.id}"
							value="${e.done}"
							min="0"
							max="365"
						>

						<input 
							type="button"
							value="update"
							onclick="updateTask(${e.id})"
						>

						<input 
							type="button"
							value="delete"
							onclick="deleteTask(${e.id})"
						>
					</p>

					<div id="checkboxes-${e.id}">
			`;

			for (let x = 0; x < 365; x++) {
				if (x < e.done) {
					html += "<input type='checkbox' checked>";
				} else {
					html += "<input type='checkbox'>";
				}
			}

			html += `
					</div>
				</div>
			`;
		});

		//addded - 08-26-2026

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
			 console.log("Response:", xhr.responseText);
        }

    });
   }

		


   //Function to save task ----------------------------------------------------------------
	function saveTasks(task,done){
		console.log("function is called");
		$.ajax({
			url:'data/taskdata.php',
			method:'POST',
			async:false,
			dataType:'json',
			data:{task:task,done:done,event:'save'},
			beforeSend:function(xhr){
			console.log("save function");
			},
			success:function(data){
				console.log(data);
				console.log("save");
				readTask('%%');
				
			},
			complete:function(){
			
			
			},
			error:function(xhr,status,error){
				console.log(xhr);
				console.log(status);
				console.log(error);
				console.log("Response:", xhr.responseText);
			}

		});
   }

	$(document).on('click','#taskAdd_btn',function(){
		console.log("task save clicked!");
		const taskName = document.getElementById("taskName_id").value;
		const taskDone = 0;
		console.log(taskName);
		console.log(taskDone+"updated");
		saveTasks(taskName,taskDone);
		/*
		const taskName = document.getElementById("taskName_input").value;
		const selectedStatus = document.querySelector('input[name="taskStatusGroup"]:checked')?.value; 
		*/
		
		
	});

	

	

	
});