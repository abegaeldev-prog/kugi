

<?php include_once("view/found.php"); ?> <!-- load the condition -->
<?php if (Session::get('logIn') == true):?>
<?php include_once("view/sidebar.php"); ?>
<div class="container-fluid">
  <div class="row">
    <div class="col-12">
      <div id = "dashboardTable_id" style="border:1px solid black;">
      <input type = "hidden" id = "tab_id" value = "services_id">
        <!--<div id="rewardTbl_id" style="height: 390px; overflow: scroll;"></div>-->
        
        <div class="col-sm-12">
                <div class="card bg-light" style="border:none;">
                <div class="card-body">
                    <div class="row">
                        <div class="col-6" style="text-align:left;float:left;margin:0px;padding:0px;">
                            <h5 class="card-title"><img  src="public/images/questionDash.svg" alt=""></h5>
                                </div>
                                <div class="col-6" style="text-align:right;">
                            <p class="card-text" style="font-size:30px; color:#424141;float:right;margin-left:0px;">207</p>
                        </div>
                    </div>
                    <p style="text-align:right;" class="card-text">Questions and different category of questions are waiting.</p>
                </div>
                </div>
                <br>
        </div>


      </div>
    </div>
  </div>
</div>


<?php endif; ?>	

<script src="view/services/js/default.js"></script>