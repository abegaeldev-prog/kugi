



<?php include_once("view/found.php"); ?> <!-- load the condition -->
<?php if (Session::get('logIn') == true):?>
<?php include_once("view/sidebar.php"); ?>
<div class="container-fluid">
  <div class="row">
    <div class="col-12">
      <div id = "dashboardTable_id">
      
      <input type = "hidden" id = "tab_id" value = "activity_id">
      <button style="margin-bottom:10px; background-color:#fa8d34; " id = "random_btn" data-backdrop="static" data-keyboard="false" show="true" class="btn btn-sm" role="dialog">
      <img src="public/images/random.svg" alt="random"> Random
      </button>
        <div id="activityTbl_id" style="height: 390px; overflow: scroll;"></div>

      </div>
    </div>
  </div>
</div>

<div id = "spinnerAct_id" style="  visibility:hidden; margin-left:50%; ">
  <img src="public/images/flower.gif" alt="">
</div>

<?php include_once("view/activity/activity_modal.php"); ?> 
<?php endif; ?>	

<script src="view/activity/js/default.js"></script>