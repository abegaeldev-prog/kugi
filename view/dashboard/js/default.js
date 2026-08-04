$(document).ready(function(){
	
	
	$(document).on('click','#logout_btn',function(){
		console.log("log out please");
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
			let output = "";
			
			data.forEach(e => {
                outputVal = e.task;
				
				output+= '<tr><td class="ps-3 py-3">';
				output+= '<span class="d-block fw-semibold text-dark mb-1">'+outputVal+'</span>';
				output+='<span class="badge bg-warning bg-opacity-20 text-warning-emphasis border border-warning border-opacity-50 small rounded-pill px-2.5 py-1">In Progress</span>';
				output+='</td>';
				output+='<td class="text-end text-nowrap pe-3 py-3">';
				output+='<button type="button" class="btn btn-sm btn-light border fw-medium me-1" title="Edit">Edit</button>';
				output+='<button type="button" class="btn btn-sm btn-outline-danger fw-medium" title="Delete">Delete</button>';
				output+='</td>';
				output+='</tr>';
				output+='</tbody>';
        		output+='</table>'; 
      			output+='</div>';

				console.log(outputVal);
            });

			//console.log(output);
            document.getElementById("taskDisplay_id").innerHTML = output;
            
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

	$(document).on('click','#taskNew_btn',function(){
		console.log("task save clicked!");
		
		const taskName = document.getElementById("taskName_input").value;
		const selectedStatus = document.querySelector('input[name="taskStatusGroup"]:checked')?.value; 

		saveTask(taskName,selectedStatus);
	});

	

	
});