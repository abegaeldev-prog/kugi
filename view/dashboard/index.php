<?php include_once("view/found.php"); ?> <!-- load the condition -->
<?php if (Session::get('logIn') == true):?>
<?php include_once("view/sidebar.php"); ?>
<div class="container-fluid">
  <div>
    
    <div class="row" > 
      <div class="col-md-3" style="margin-top:10%">
        
      </div>
      <div class="col-md-8" style="margin-top:10%">
        <input type="text" id="taskName_id" placeholder="task">
        <input type="button" id="taskAdd_btn" value="save">
        <div id="cb_wrapper"></div>
      </div>
      <div class="col-md-1"></div>
    </div>
    
  </div> 


</div>


<?php endif; ?>	
<script>
  function updateTask(id) {

				const newValue = parseInt(
					document.getElementById("number-" + id).value
				);

				const checkboxContainer =
					document.getElementById("checkboxes-" + id);

				const checkboxes =
					checkboxContainer.querySelectorAll("input[type='checkbox']");

				checkboxes.forEach((checkbox, index) => {

					if (index < newValue) {
						checkbox.checked = true;
					} else {
						checkbox.checked = false;
					}

				});

				console.log("Task:", id);
				console.log("Updated:", newValue);
        updateTasks(id,newValue);
        readTasks2('%%');


	}

  function updateTasks(id,done){
		console.log("function is called");
    console.log(id);
    console.log(done);
		$.ajax({
			url:'data/taskdata.php',
			method:'POST',
			async:false,
			dataType:'json',
			data:{id:id,done:done,event:'update'},
			beforeSend:function(xhr){
			console.log("update function");
			},
			success:function(data){
				console.log(data);
				console.log("save");
        
				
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


   function readTasks2(keyword){

		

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
        }

    });
   }

   //delete TASK

   function deleteTask(id) {

        deleteTasks(id);
        readTasks2('%%');

	  }

    function deleteTasks(id){
		console.log("function is called");
    console.log(id); 

		$.ajax({
			url:'data/taskdata.php',
			method:'POST',
			async:false,
			dataType:'json',
			data:{id:id,event:'delete'},
			beforeSend:function(xhr){
			console.log("update function");
			},
			success:function(data){
				console.log(data);
				console.log("delete");
        
				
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


</script>
<script src="view/dashboard/js/default.js"></script>
