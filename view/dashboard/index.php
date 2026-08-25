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

<script src="view/dashboard/js/default.js"></script>
