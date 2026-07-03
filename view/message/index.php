

<?php include_once("view/found.php"); ?> <!-- load the condition -->
<?php if (Session::get('logIn') == true):?>
<?php include_once("view/sidebar.php"); ?>
<div class="container-fluid">
  <div class="row">
        <div class="col-sm-12">
          <div id = "dashboardTable_id" >
          
              <div class="row">
              <div class="col-sm-6" style="border:1px solid black;">Hetehanon, ug sa mga Amorehanon, ug sa mga Peresehanon, ug sa mga Hebehanon, ug sa mga Jebusehanon.</div>
              <div class="col-sm-6" style="border:1px solid black;">Hetehanon, ug sa mga Amorehanon, ug sa mga Peresehanon, ug sa mga Hebehanon, ug sa mga Jebusehanon.</div>
              </div>

          </div>
        </div>
        
       

  </div>
</div>


<?php endif; ?>	

<script src="view/services/js/default.js"></script>