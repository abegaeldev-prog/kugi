
<script src="view/scripture/js/toggle.js"></script>
<?php include_once("view/found.php"); ?> <!-- load the condition -->
<?php if (Session::get('logIn') == true):?>
<?php include_once("view/sidebar.php"); ?>
<div class="container-fluid">
    <div class="row">
      <div class="col-12">
        <div id = "dashboardTable_id" >
        <input type = "hidden" id = "tab_id" value = "scripture_id">
          <!--<div id="rewardTbl_id" style="height: 390px; overflow: scroll;"></div>-->
          
          <div class="col-sm-12">
                  <div class="card bg-light" style="border:none;">
                    <div class="card-body">
                        <div class="row">  
                          
                            <div class="col-sm-3" style="margin-top:8px;">
                              <div class="input-group input-group-sm flex-nowrap">
                                <span class="input-group-text" id="addon-wrapping">Translation</span>
                                <input list="translationData_id" name="translation" id="translationDataOpt_id" class="form-control" placeholder="Search" aria-label="Translation" aria-describedby="addon-wrapping">
                                <datalist id="translationData_id">
                                  <option value="pinadayag">  
                                  <option value="bugna">  
                                  <option value="balaan">  
                                  <option value="bisaya">  
                                  <option value="cebkjb">  
                                </datalist>
                              </div><!-- input-group input-group-sm flex-nowrap -->
                            </div><!-- col-sm-3 -->

                            <div class="col-sm-3" style="margin-top:8px;">   <!-- col --> 
                              <!--<div class="form-floating"> label --> 
                              <div class="input-group input-group-sm flex-nowrap">
                                <span class="input-group-text" id="addon-wrapping">Bible</span>
                                <input list="booksData_id" name="books" id="booksDataOpt_id" class="form-control" placeholder="Search" aria-label="Bible" aria-describedby="addon-wrapping">
                              </div>
                                <!--<input list="books" name="books" id="books_id">--> 
                                  <datalist id="booksData_id">
                                      <option value="Genesis">
                                      <option value="Exodus">
                                      <option value="Leviticus">
                                      <option value="Numbers">
                                      <option value="Deuteronomy">
                                      <option value="Joshua">
                                      <option value="Judges">
                                      <option value="Ruth">
                                      <option value="I Samuel">
                                      <option value="II Samuel">
                                      <option value="I Kings">
                                      <option value="II Kings">
                                      <option value="I Chronicles">
                                      <option value="II Chronicles">
                                      <option value="Ezra">
                                      <option value="Nehemiah">
                                      <option value="Esther">
                                      <option value="Job">
                                      <option value="Psalms">
                                      <option value="Proverbs">
                                      <option value="Ecclesiastes">
                                      <option value="Song of Solomon">
                                      <option value="Isaiah">
                                      <option value="Jeremiah">
                                      <option value="Lamentations">
                                      <option value="Ezekiel">
                                      <option value="Daniel">
                                      <option value="Hosea">
                                      <option value="Joel">
                                      <option value="Amos">
                                      <option value="Obadiah">
                                      <option value="Jonah">
                                      <option value="Micah">
                                      <option value="Nahum">
                                      <option value="Habakkuk">
                                      <option value="Zephaniah">
                                      <option value="Zechariah">
                                      <option value="Malachi">
                                      <option value="Matthew">
                                      <option value="Mark">
                                      <option value="Luke">
                                      <option value="John">
                                      <option value="Acts">
                                      <option value="Romans">
                                      <option value="I Corinthians">
                                      <option value="II Corinthians">
                                      <option value="Galatians">
                                      <option value="Ephesians">
                                      <option value="Philippians">
                                      <option value="Colossians">
                                      <option value="I Thessalonians">
                                      <option value="II Thessalonians">
                                      <option value="I Timothy">
                                      <option value="II Timothy">
                                      <option value="Titus">
                                      <option value="Philemon">
                                      <option value="Hebrews">
                                      <option value="James">
                                      <option value="I Peter">
                                      <option value="II Peter">
                                      <option value="I John">
                                      <option value="II John">
                                      <option value="III John">
                                      <option value="Jude">
                                      <option value="Revelation">
                                  </datalist>
                                  
                            </div><!-- col-3 --> 
                          

                            <div class="col-sm-3" style="margin-top:8px;">
                              <div class="input-group input-group-sm flex-nowrap">
                                <span class="input-group-text" id="addon-wrapping">Chapter</span>
                                <input type="number" aria-label="chapter" class="form-control" id="chapterDataOpt_id">
                              </div>
                            </div>

                            <div class="col-sm-3" style="margin-top:8px;">
                              <div class="input-group input-group-sm flex-nowrap">
                                <span class="input-group-text">Verse</span>
                                <input type="number" aria-label="From" class="form-control" id="verseFromDataOpt_id">
                                <input type="number" aria-label="To" class="form-control" id="verseToDataOpt_id">
                                <button type="button" class="btn btn-secondary btn-sm" id = "scriptureSearch_id">Search</button>
                              </div>
                      </div> <!-- div - end row of first  -->

                      <div class="row">
                            <div class="col-sm-6" style="margin-top:8px; padding-left:13px;padding-right:2px;">
                                        <div class="card border-0">
                                          <div class="card-header font-weight-bold" id="scriptureHead_id"></div>
                                            <div class="card-body">
                                                <div class="table-responsive"> 
                                                    <table class="table table-hover" id="dataTable_id">
                                                      <thead>
                                                        <tr>
                                                          <th><input type="checkbox" onclick="toggle(this);" ></th>
                                                          <th>Verse</th>
                                                          <th>Scripture</th>
                                                          <th class="hidden" style='color:white; visibility:hidden; display:none;'>ID</th>
                                                        </tr>
                                                      </thead>
                                                      <tbody>
                                                      </tbody>
                                                    </table>  
                                                </div><!-- table-responsive -->
                                                <button type="button" class="btn btn-secondary btn-sm" id="displayResult_id">Display</button>
                                            </div><!-- card body -->
                                        </div><!-- card header-->
                            </div>
                            <div class="col-sm-6" style="margin-top:8px; padding-left:25px; padding-right:0px;">
                                        
                                        <div class="card border-secondary mb-3 flex-wrap" style="margin-top:40px;">
                                          <div class="card-header bg-transparent border-secondary">

                                            <div class="form-check form-switch">
                                              
                                              <input class="form-check-input" type="checkbox" role="switch" id="formDisplay_id">
                                              <label class="form-check-label" for="flexSwitchCheckDefault">Display Slide</label>
                                              
                                            </div>
                                            <div class="input-group input-group-sm" style="max-width: 18rem;">
                                              <button class="btn btn-outline-secondary btn-sm" type="button" id="fontSizeBtn_id">Font Size</button>
                                              <input type="number" class="form-control" placeholder="" aria-label="Example text with button addon" aria-describedby="button-addon1" id="fontSizeEdit_id" value="3.6">
                                          </div>
                                          </div>
                                                                                       
                                                  <div class="card-body text-center">
                                                    <div id="displayVerse_id" class="card-text"></div> 
                                                    <p id="displayRefVerse_id" class="font-italic text-center" style="font-size:0.7em; font-style: italic;"></p>
                                                  </div>  
                                              
                                        </div>
                                        
                                       
                            </div>
                      </div><!-- div - row second row  -->
                          <!-- ////////////////////////////////////////// -->

                          <!-- div - row  -->
                        
                          <!-- row -->
                    </div><!-- card-body-->
                  </div><!-- card bg-light-->
                  <br>
          </div><!-- col-sm-12-->


        </div><!-- dashboardTable_id-->
      </div><!-- col-12 -->
    </div><!-- row -->
</div><!-- container-fluid -->


<?php endif; ?>	

<script src="view/scripture/js/default.js"></script>