

<?php include_once("view/found.php"); ?> <!-- load the condition -->
<?php if (Session::get('logIn') == true):?>
<?php include_once("view/sidebar.php"); ?>
<div class="container-fluid">
  <div class="row">
        <div class="col-sm-12">
          <div id = "dashboardTable_id" >
          
              <div class="row">
                    <div class="col-sm-8">
                            <div class="input-group input-group-sm">
                                <button class="btn btn-secondary btn-sm" type="button" id="presentationSaveBtn_id">Save</button>
                                <input type="text"  class="form-control form-control-sm" placeholder="Title" aria-label="Example text with button addon" aria-describedby="button-addon1" id="presentationTitle_id">
                            
                            
                                <select class="form-select form-select-sm" aria-label=".form-select-sm example" style="max-width:200px;" id="searchType_id" onChange="checkSearch()">
                                  <option hidden >Search</option>
                                  <option value="Song">Song</option>
                                  <option value="Scripture">Scripture</option>
                                  <option value="Other">Other</option>
                                </select>
                               

                                <input type="text" class="form-control form-control-sm" placeholder="Keyword" aria-label="Example text with button addon" aria-describedby="button-addon1" id="songSearchInput_id">
                                <button class="btn btn-secondary btn-sm" type="button" id="searchSongBtn_id">Search</button>    
                            </div> 
                          
                            <div class="input-group input-group-sm mt-2" id="scriptureSearch_id">

                                <select class="form-select form-select-sm" aria-label=".form-select-sm example" style="max-width:200px;" id="transSelect_id">
                                  <option value = "pinadayag" selected>pinadayag</option>
                                  <option value="bugna">bugna</option>
                                  <option value="balaan">balaan</option>
                                  <option value="bisaya">bisaya</option>
                                  <option value="cebkjb">cebkjb</option>
                                </select>

                                <select class="form-select form-select-sm" aria-label=".form-select-sm example" style="max-width:200px;" id="bibleSelect_id">
                                      <option value="Genesis">Genesis</option>
                                      <option value="Exodus">Exodus</option>
                                      <option value="Leviticus">Leviticus</option>
                                      <option value="Numbers">Numbers</option>
                                      <option value="Deuteronomy">Deuteronomy</option>
                                      <option value="Joshua">Joshua</option>
                                      <option value="Judges">Judges</option>
                                      <option value="Ruth">Ruth</option>
                                      <option value="I Samuel">I Samuel</option>
                                      <option value="II Samuel">II Samuel</option>
                                      <option value="I Kings">I Kings</option>
                                      <option value="II Kings">II Kings</option>
                                      <option value="I Chronicles">I Chronicles</option>
                                      <option value="II Chronicles">II Chronicles</option>
                                      <option value="Ezra">Ezra</option>
                                      <option value="Nehemiah">Nehemiah</option>
                                      <option value="Esther">Esther</option>
                                      <option value="Job">Job</option>
                                      <option value="Psalms">Psalms</option>
                                      <option value="Proverbs">Proverbs</option>
                                      <option value="Ecclesiastes">Ecclesiastes</option>
                                      <option value="Song of Solomon">Song of Solomon</option>
                                      <option value="Isaiah">Isaiah</option>
                                      <option value="Jeremiah">Jeremiah</option>
                                      <option value="Lamentations">Lamentations</option>
                                      <option value="Ezekiel">Ezekiel</option>
                                      <option value="Daniel">Daniel</option>
                                      <option value="Hosea">Hosea</option>
                                      <option value="Joel">Joel</option>
                                      <option value="Amos">Amos</option>
                                      <option value="Obadiah">Obadiah</option>
                                      <option value="Jonah">Jonah</option>
                                      <option value="Micah">Micah</option>
                                      <option value="Nahum">Nahum</option>
                                      <option value="Habakkuk">Habakkuk</option>
                                      <option value="Zephaniah">Zephaniah</option>
                                      <option value="Zechariah">Zechariah</option>
                                      <option value="Malachi">Malachi</option>
                                      <option value="Matthew">Matthew</option>
                                      <option value="Mark">Mark</option>
                                      <option value="Luke">Luke</option>
                                      <option value="John">John</option>
                                      <option value="Acts">Acts</option>
                                      <option value="Romans">Romans</option>
                                      <option value="I Corinthians">I Corinthians</option>
                                      <option value="II Corinthians">II Corinthians</option>
                                      <option value="Galatians">Galatians</option>
                                      <option value="Ephesians">Ephesians</option>
                                      <option value="Philippians">Philippians</option>
                                      <option value="Colossians">Colossians</option>
                                      <option value="I Thessalonians">I Thessalonians</option>
                                      <option value="II Thessalonians">II Thessalonians</option>
                                      <option value="I Timothy">I Timothy</option>
                                      <option value="II Timothy">II Timothy</option>
                                      <option value="Titus">Titus"</option>
                                      <option value="Philemon">Philemon</option>
                                      <option value="Hebrews">Hebrews</option>
                                      <option value="James">James</option>
                                      <option value="I Peter">I Peter</option>
                                      <option value="II Peter">II Peter</option>
                                      <option value="I John">I John</option>
                                      <option value="II John">II John</option>
                                      <option value="III John">III John</option>
                                      <option value="Jude">Jude</option>
                                      <option value="Revelation">Revelation</option>
                                </select>

                                <input type="text" class="form-control form-control-sm" placeholder="chapter" aria-label="Example text with button addon" aria-describedby="button-addon1" id="bibleChapter_id">
                                <span class="input-group-text">Verse</span>
                                <input type="number" aria-label="From" class="form-control" id="verseFromBible_id">
                                <input type="number" aria-label="To" class="form-control" id="verseToBible_id">
                                <button type="button" class="btn btn-secondary btn-sm" id = "scriptureSearchBtn_id">Search</button>
                            </div> 
                            <pre id = "searchResultDisplay_id" class="mt-2" style="white-space:pre-wrap; border:1px solid black;"contentEditable="true">
                                        <div class="card mb-3 flex-wrap border-0"> 
                                            <div class="card-body text-center border-0">
                                                <h5 id="displayVerse_id" class="card-text"></h5> 
                                                <p id="displayRefVerse_id" class="font-italic text-center" style="font-size:0.7em; font-style: italic;"></p>
                                            </div>  
                                        </div>
                            </pre>

                            <pre id = "sec_id" style="white-space:pre-wrap;"></pre>
                            <button type="button" class="btn btn-secondary btn-sm" id = "addSlideBtn_id">Add</button>


                           

                    </div><!-- col-sm-6 -->

                    <div class="col-sm-4 container-fluid">
                        <div class="input-group input-group-sm container-fluid">
                            <button class="btn btn-secondary btn-sm" type="button" id="presentationSearchBtn_id">Search</button>
                            <input type="text"  class="form-control form-control-sm mx-auto" placeholder="Title" aria-label="Example text with button addon" aria-describedby="button-addon1" id="presentationSearch_id">
                        </div><!-- input group -->
                            <div id = "presentationSearchName_id" style="text-align:center;">Presentation1</div>
                            <div id = "presentationSlide_id">
                                <ul class="list-group list-group-sm justify-content-center container-fluid">
                                    <li class="list-group-item border-0">
                                        <div class="card text-center">
                                            <div class="card-body">         
                                                <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                                            </div>
                                        </div>
                                    </li>
                        
                                    <li class="list-group-item border-0">
                                        <div class="card text-center">
                                            <div class="card-body">         
                                                <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                                            </div>
                                        </div>
                                    </li>
                                    
                                    <li class="list-group-item border-0">
                                        <div class="card text-center">
                                            <div class="card-body">         
                                                <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                                            </div>
                                        </div>  
                                    </li>

                                    <li class="list-group-item border-0">
                                        <div class="card text-center">
                                            <div class="card-body">         
                                                <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                                            </div>
                                        </div>  
                                    </li>
                                    <li class="list-group-item border-0">
                                        <div class="card text-center">
                                            <div class="card-body">         
                                                <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                                            </div>
                                        </div>  
                                    </li>
                                    

                                </ul>
  
                            </div>
                       
                    </div><!-- col-sm-6 -->


 




              </div><!-- row -->
              <div class="row mx-auto">    
                            <ul class="list-group list-group-horizontal-sm justify-content-center border-0">
                                    <li class="list-group-item border-0">
                                        <div class="card text-center">
                                            <div class="card-body">         
                                                <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                                            </div>
                                        </div>  
                                    </li>

                                    <li class="list-group-item border-0">
                                        <div class="card text-center">
                                            <div class="card-body">         
                                                <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                                            </div>
                                        </div>  
                                    </li>

                                    <li class="list-group-item border-0">
                                        <div class="card text-center">
                                            <div class="card-body">         
                                                <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                                            </div>
                                        </div>  
                                    </li>

                                    <li class="list-group-item border-0">
                                        <div class="card text-center">
                                            <div class="card-body">         
                                                <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                                            </div>
                                        </div>  
                                    </li>
                            </ul>
              </div>


              <!--<div class="row row-fluid">-->
                    <div class="col-sm-12 fixed-bottom" style="display:none;">

                        <div id = "dashboardTable_id">
                                <ul class="list-group list-group-horizontal-sm justify-content-center">
                                    <li class="list-group-item border-0">
                                        <div class="card text-center">
                                            <div class="card-body">         
                                                <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                                            </div>
                                        </div>
                                    </li>
                        
                                    <li class="list-group-item border-0">
                                        <div class="card text-center">
                                            <div class="card-body">         
                                                <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                                            </div>
                                        </div>
                                    </li>
                                    
                                    <li class="list-group-item border-0">
                                        <div class="card text-center">
                                            <div class="card-body">         
                                                <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                                            </div>
                                        </div>  
                                    </li>

                                    <li class="list-group-item border-0">
                                        <div class="card text-center">
                                            <div class="card-body">         
                                                <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                                            </div>
                                        </div>  
                                    </li>
                                    

                                </ul>

                        </div>
                        
                    </div><!-- col-sm-12 -->

                    

             <!-- </div> row -->

             

          </div>

            
        
          </div>  
        </div>
        
       
 
       


<?php endif; ?>	

<script>
    checkSearch();
    function checkSearch(){
      let searchType = document.getElementById('searchType_id');
      let searchTypeVal = searchType.options[searchType.selectedIndex].value;
      let songSelectInput = document.getElementById('songSearchInput_id');
      let songSelect = document.getElementById('searchSongBtn_id');
      if(searchTypeVal === "Song"){
           $("#scriptureSearch_id").hide();
           songSelect.style.display = "block";
           songSelectInput.style.display = "block";
      }else if(searchTypeVal === "Scripture"){
           $("#scriptureSearch_id").show();
           songSelect.style.display = "none";
           songSelectInput.style.display = "none";
      }else{
           songSelectInput.style.display = "none";
           songSelect.style.display = "none";
           $("#scriptureSearch_id").hide();
      }
      
    }
</script>
<script src="view/presentation/js/default.js"></script>