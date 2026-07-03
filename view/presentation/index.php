

<?php include_once("view/found.php"); ?> <!-- load the condition -->
<?php if (Session::get('logIn') == true):?>
<?php include_once("view/sidebar.php"); ?>
<div class="container-fluid">
    <div class="row">
            <div class="col-sm-12">
                    <div id = "dashboardTable_id" >
          
                            <div class="row">
             <!-- col-sm-5 -------> <div class="col-sm-4 bg-light" id="displayDiv_id">
                                        <!-- song ------------------------------ -->           
                                        <div class="input-group input-group-sm mt-2">
                                            <!--<button class="btn btn-secondary btn-sm" type="button" id="presentationSaveBtn_id">Save</button>
                                            <input type="date" class="form-control" id="schedule_id">
                                            <input type="text"  class="form-control form-control-sm" placeholder="Title" aria-label="Example text with button addon" aria-describedby="button-addon1" id="presentationTitle_id">
                                            --> 
                                            <select class="form-select form-select-sm" aria-label=".form-select-sm example" style="max-width:200px;" id="searchType_id" onChange="checkSearch()">
                                            <option hidden >Search</option>
                                            <option value="Song">Song</option>
                                            <option value="Scripture">Scripture</option>
                                            <option value="Other">Other</option>
                                            </select>
                                        
                                            <input type="text" class="form-control form-control-sm" placeholder="Keyword" aria-label="Example text with button addon" aria-describedby="button-addon1" id="songSearchInput_id">
                                            <button class="btn btn-secondary btn-sm" type="button" id="searchSongBtn_id">Search Song</button>     <!-- song search button------------------------------ -->  
                                        </div> 

                                        <!-- scripture ------------------------------ -->   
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
<hr>
                                            <input type="text" class="form-control form-control-sm" placeholder="chapter" aria-label="Example text with button addon" aria-describedby="button-addon1" id="bibleChapter_id">
                                            <span class="input-group-text">:</span>
                                            <input type="number" aria-label="From" class="form-control" id="verseFromBible_id" placeholder="from">
                                            <input type="number" aria-label="To" class="form-control" id="verseToBible_id"placeholder="to">
                                            <button type="button" class="btn btn-secondary btn-sm" id = "scriptureSearchBtn_id">Search</button> <!-- verse search button------------------------------ --> 

                                        </div>

                                        <!-- editor ------------------------------ --> 
                                            <!--
                                            <pre id = "searchResultDisplay_id" class="mt-2 bg-light" style="white-space:pre-wrap;"contentEditable="true">             
                                                        <h5 id="displayVerse_id" class="card-text"></h5> 
                                                        <p id="displayRefVerse_id" class="font-italic text-center" style="font-size:0.7em; font-style: italic;"></p>
                                            </pre>
                                            --> 
                                            <!--
                                                <div class="table-responsive"> 
                                                    <table class="table table-hover" id="dataTable_id">
                                                      <thead>
                                                        <tr>
                                                          <th><input type="checkbox" onclick="toggle(this);" ></th>
                                                          <th>Context</th>
                                                          <th class="hidden" style='color:white; visibility:hidden; display:none;'>ID</th>
                                                        </tr>
                                                      </thead>f
                                                      <tbody>
                                                      </tbody>
                                                    </table>  
                                                </div> table-responsive -->
                                                <br>
                                                <button class="btn btn-secondary btn-sm" type="button" id="addToSched_id" onClick="addtoSched()">Add</button>
                                                <button class="btn btn-secondary btn-sm" type="button" onClick="BGPresTempSet(this)">Background</button>
                                                <p id = "bgPath_id">public/images/foil.jpg</p>
                                                <p id = "SongTitle_id"></p>
   <!-- First ---------->                       <pre id = "PresDisplay_id" style="white-space:pre-wrap; margin-top:50px;" class="bg-light mx-auto"></pre>
                                                
                                            <!-- <button type="button" class="btn btn-secondary btn-sm" id = "addSlideBtn_id">Add</button> -->

                                        <!--<pre id = "sec_id" style="white-space:pre-wrap;" class="mt-2"></pre>--> 
                                        

            <!-- col-sm-5 ------->  </div><!-- col-sm-5 ------->


            <!-- col-sm-5 ------->  <div class="col-sm-6 bg-light" id="detailsDiv_id" style="border:1px solid white;">

                                            <div class="input-group input-group-sm mt-2">
                                                <button class="btn btn-secondary btn-sm" type="button" id="presentationSaveBtn_id">Save</button>
                                                <input type="datetime-local" class="form-control" id="schedule_id">
                                                <input type="text"  class="form-control form-control-sm" placeholder="Title" aria-label="Example text with button addon" aria-describedby="button-addon1" id="presentationTitle_id">
                                            </div> 


                                            <!--<input type="text" placeholder="presentation" readonly class="form-control form-control-sm mt-2" id="presentationTitleDisplay_id">-->
                                            <br>
                                            <!-- <button onclick="hideChords()">Hide Chords</button>
                                            <button onclick="showChords()">Show Chords</button>-->
                                            <div class="form-check form-switch">
                                              <input class="form-check-input" type="checkbox" role="switch" id="showHideChords_id">
                                              <label class="form-check-label-sm" for="flexSwitchCheckDefault">Hide chords?</label>
                                              <!--<button class="btn btn-secondary btn-sm" type="button" id="presentationQR_id" onClick="QR()">QR</button>-->
                                              <button class="btn btn-secondary btn-sm" type="button" id="presentationQR_id" onClick="newDraft()">+</button>
                                              <input type="file" id="fileInput" />
                                              
                                            </div>
                                            <pre id = "searchResultDisplay_id" class="bg-light mt-2" style="white-space:pre-wrap;"contentEditable="true">    </pre>         
                                                        <h5 id="displayVerse_id" class="card-text"></h5> 
                                                        <p id="displayRefVerse_id" class="font-italic text-center" style="font-size:0.7em; font-style: italic;"></p>
                                            <pre id="displayPresentationDiv_id" class="mt-2 bg-light mx-auto" style="white-space:pre-wrap;"></pre>
                                            
                                            <div id ='originalDisplay_id' style='display:none;'></div>
                                            <!-- newly added on table -->

                                            <div class="table-responsive" id = "lyricsTableDisplay_id"> 
                                                    <table class="table table-hover" id="dataTable_id">
                                                      <thead>
                                                        <tr>
                                                          
                                                          <th style="display:none;">Title</th>
                                                          
                                                        </tr>
                                                      </thead>
                                                      <tbody>
                                                      </tbody>
                                                    </table>  
                                            </div><!-- table-responsive -->
            <!-- col-sm-5 ------->  </div>   

            <!-- col-sm-2 ------->  <div class="col-sm-2 bg-light" id="listDiv_id" style="border:1px solid white;">
                                       
                                    <div class="input-group input-group-sm mt-2">
                                        <button class="btn btn-secondary btn-sm" type="button" id="#">Search</button>
                                        <input type="text"  class="form-control form-control-sm" placeholder="presentation" aria-label="Example text with button addon" aria-describedby="button-addon1" id="presentationTitle_id">
                                        <input type="datetime-local" class="form-control" id="searchSchedule_id">
                                      </div>
                                                <br>
                                                <div id = "displayScheduled_id">

                                                </div>
                                                <!--<div class="table-responsive"> 
                                                    <table class="table table-hover" id="dataTable_id">
                                                      <thead>
                                                        <tr>
                                                          
                                                          <th></th>
                                                          
                                                        </tr>
                                                      </thead>
                                                      <tbody>
                                                      </tbody>
                                                    </table>  
                                                </div><--><!-- table-responsive -->
                                                                                        
                                    
            <!-- col-sm-2 ------->  </div><!-- col-sm-6 -->




                            </div><!-- row -->
              


    

                    

                    </div>

                

            </div>

            
        
    </div>  
</div>
        
       
 
       


<?php endif; ?>	

<script>
var bgset = "";
function getRow(row){
    let title=row.getElementsByTagName("td")[0].innerHTML;
    document.getElementById('presentationTitleDisplay_id').value = title;

        $.ajax({
            url:'data/presentationdata.php',
            method:'POST',
            async:false,
            dataType:'text',
            data:{title:title,event:'getPresentationDetails'},
            beforeSend:function(xhr){
                loadSpinner();
            },
            success:function(data){
                
                console.log(data);
                //
                document.getElementById('displayPresentationDiv_id').innerHTML = data;
                //document.getElementById('searchResultDisplay_id').innerHTML = data;
                    
                
                
            },
            complete:function(){
                loadSpinner();
               
            },
            error:function(xhr,status,error){
                 console.log(xhr);
                 console.log(status);
                 console.log(error);
            }

        });    
    
  }

    $('#ListBtn_id').click(function(){
        
        $('#displayDiv_id').removeClass('col-sm-5');
        $('#listDiv_id').removeClass('col-sm-2');
        $('#detailsDiv_id').removeClass('col-sm-5');

        $('#displayDiv_id').addClass('col-sm-6');
        //$('#listDiv_id').addClass('col-sm-0');
        $('#listDiv_id').hide();
        $('#detailsDiv_id').addClass('col-sm-6');

      
    });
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

    function loadSpinner(){
        $('.modal').modal('show');
        setTimeout(function(){
            $('.modal').modal('hide');
        },1000);
    }


    function presentLive(row){
    
    let lyrics = row.getElementsByTagName("p")[0].innerHTML;
    let id = row.getElementsByTagName("input")[0].value;
    //let id = row.getElementById('songChordLyrics_id').value;
    let title = row.getElementsByTagName("label")[0].innerHTML;
    console.log(lyrics);
    console.log(id);
    console.log(title);
    
  }



  function editPresLyrics(row){
    
    let slide_content = row.getElementsByTagName("p")[0].innerHTML;
    let id = row.getElementsByTagName("input")[0].value;
    //let id = row.getElementById('songChordLyrics_id').value;
    let title = row.getElementsByTagName("label")[0].innerHTML;
    //console.log(slide_content);
    /*console.log(id);
    console.log(title);
    */
    console.log("selected lyricss");
    let tran = document.getElementById('searchType_id');
    let trans_type = tran.options[tran.selectedIndex].value;
    console.log(trans_type);
    console.log(title);
    
    addLyricsVerseTemp(slide_content,title,'temp',trans_type);
  }

  function editPresScripture(row){
    
    let slide_content = row.getElementsByTagName("h5")[0].innerHTML;
    //let slide_content=document.getElementById('scriptVal_id').innerHTML;

    //let id = row.getElementsByTagName("input")[0].value;
    //let id = row.getElementById('songChordLyrics_id').value;
    let title = row.getElementsByTagName("p")[0].innerHTML;
    //console.log(slide_content);
    /*console.log(id);
    console.log(title);
    */
    console.log("selected lyricss");
    let tran = document.getElementById('searchType_id');
    let trans_type = tran.options[tran.selectedIndex].value;
    console.log(trans_type);
    console.log(title);
    
    addLyricsVerseTemp(slide_content,title,'temp',trans_type);
  }


  function addLyricsVerseTemp(slide_content,reference,title,trans_type){
    $.ajax({
            url:'data/presentationdata.php',
            method:'POST',
            async:false,
            dataType:'text',
            data:{slide_content:slide_content,reference:reference,title:title,trans_type:trans_type,event:'addToTemp'},
            beforeSend:function(xhr){
                loadSpinner();
            },

            success:function(data){
                //console.log(data);
                //readPresentation("%%");
                document.getElementById("displayPresentationDiv_id").innerHTML = data;
                

            },
            complete:function(){
                loadSpinner();
               
            },
            error:function(xhr,status,error){
                 console.log(xhr);
                 console.log(status);
                 console.log(error);
            }
    
        });
  }

   let orgLyrics = document.getElementById("displayPresentationDiv_id").innerHTML;
   document.getElementById('originalDisplay_id').innerHTML = orgLyrics;
   // Function to hide chords
   function hideChords() {
      orgLyrics = document.getElementById("displayPresentationDiv_id").innerHTML;
      let originalLyrics = document.getElementById("displayPresentationDiv_id").innerHTML;
      //console.log(originalLyrics);
      // Regex pattern to find chords (e.g., G, D, C, Am, F, etc.)
      //const chordRegex = /\b([A-G][#b]?[m]?)\b/g;
      const chordRegex = /\b([A-G][#b]?[m]?(sus\d?|maj7|7|dim|aug|add\d?|sus)?[0-9]?)\b/g;

      // Replace chords with an empty string or spaces
      let lyricsWithoutChords = originalLyrics.replace(chordRegex, '').trim();
      lyricsWithoutChords = lyricsWithoutChords.replace(/\n\s*\n/g, '\n').trim();
      console.log("without chords");
      //console.log(lyricsWithoutChords);
      // Display the lyrics without chords
      //document.getElementById('displayPresentationDiv_id').innerText = lyricsWithoutChords;
      document.getElementById('displayPresentationDiv_id').innerHTML = lyricsWithoutChords;
    }

    // Function to show the original lyrics with chords
    function showChords() {
      document.getElementById('displayPresentationDiv_id').innerHTML = orgLyrics;
    }


    function remoteTempSlide(id){
    $.ajax({
            url:'data/presentationdata.php',
            method:'POST',
            async:false,
            dataType:'text',
            data:{id:id,event:'removeFromTemp'},
            beforeSend:function(xhr){
                loadSpinner();
            },
            success:function(data){
                //console.log(data);
                document.getElementById("displayPresentationDiv_id").innerHTML = data;
                
            },
            complete:function(){
                loadSpinner();
               
            },
            error:function(xhr,status,error){
                 console.log(xhr);
                 console.log(status);
                 console.log(error);
            }
    
        });
  }

    function removePresTemp(row){
      let id = row.getElementsByTagName("input")[0].value;
      console.log('delete id: '+id);
      remoteTempSlide(id);
    }

    function liveTempSlide(id,slide_content,reference,trans_type,background){
    $.ajax({
            url:'data/presentationdata.php',
            method:'POST',
            async:false,
            dataType:'text',
            data:{id:id,slide_content:slide_content,reference:reference,trans_type:trans_type,background:background,event:'liveFromTemp'},
            beforeSend:function(xhr){
                //loadSpinner();
            },
            success:function(data){
                console.log(data);
                //document.getElementById("displayPresentationDiv_id").innerHTML = data;
                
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

    function livePresTemp(row){
      let id = row.getElementsByTagName("input")[0].value;
      let slide_content = row.getElementsByTagName("p")[0].innerHTML;
      let reference = row.getElementsByTagName("h6")[0].innerHTML;
      let trans_type = row.getElementsByTagName("label")[0].innerHTML;
      let background = row.getElementsByTagName("h3")[0].innerHTML;
      row.style.border = "2px solid red";
      
      console.log('slide content: '+slide_content);
      console.log('slide content: '+reference);
      console.log('slide content: '+trans_type);
      console.log('slide content background: '+background);
      
      console.log("poppppeddddddd")
      
      liveTempSlide(id,slide_content,reference,trans_type,background);
    }

//function that updates the selected background image in database
function BGUpdateTemp(background,id){
       $.ajax({
            url:'data/presentationdata.php',
            method:'POST',
            async:false,
            dataType:'text',
            data:{bgID:id,background:background,event:'BGUpdateTemp'},
            beforeSend:function(xhr){
                //loadSpinner();
            },
            success:function(data){
                console.log("data: "+data);
                document.getElementById("displayPresentationDiv_id").innerHTML = data;
                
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
let x = 0;
//--Assign background image--//
    function BGPresTemp(row){
      
      
      const fileInput = document.getElementById('fileInput');
      
      
     
  fileInput.click();

  fileInput.addEventListener('change', () => {
    const selectedFile = fileInput.files[0];
    if (selectedFile) {
      x+=1;
      if(x==2){
        let id =row.getElementsByTagName("p")[0].innerHTML;
        //let backgroundName = "public/images/"+selectedFile.name;
        let backgroundName = "public/images/"+selectedFile.name;
        //bgset = backgroundName;
        //document.getElementById('bgPath_id').innerHTML = bgset;
        BGUpdateTemp(backgroundName,id);
        x=0;
      }
  
      
    }
    
  },false);
    }




  function BGPresTempSet(row){ 
  console.log(document.getElementById('bgPath_id').innerHTML);
  let backgroundName = "";
  const fileInput = document.getElementById('fileInput');
  fileInput.click();
  fileInput.addEventListener('change', () => {
    const selectedFile = fileInput.files[0];
    backgroundName = "public/images/"+selectedFile.name;
    if (selectedFile) {
      x+=1;
      if(x==2){
        let id =row.getElementsByTagName("p")[0].innerHTML;
        backgroundName = "public/images/"+selectedFile.name;
        bgset = backgroundName;
        console.log(selectedFile.name+"set image");
        document.getElementById('bgPath_id').innerHTML = backgroundName;
        //BGUpdateTemp(backgroundName,id);
        x=0;
      }
  
      
    }
            console.log(backgroundName+"set image");
        document.getElementById('bgPath_id').innerHTML = backgroundName;
    
  },false);
    }






  

    function readScheduleToDiv(schedule_id){
        $.ajax({
            url:'data/presentationdata.php',
            method:'POST',
            async:false,
            dataType:'text',
            data:{schedule_id:schedule_id,event:'readAgainTempTable'},
            beforeSend:function(xhr){
                loadSpinner();
            },
            success:function(data){
               
                document.getElementById("displayPresentationDiv_id").innerHTML = data;
                //console.log(data);
                
                
            },
            complete:function(){
                loadSpinner();
               
            },
            error:function(xhr,status,error){
                 console.log(xhr);
                 console.log(status);
                 console.log(error);
            }

        });    
    }



    function showSavedSchedule(row){
      let id = row.getElementsByTagName("input")[0].value;
      console.log(id);
      readScheduleToDiv(id);
    }


    function removeSaveSchedule(id){
    $.ajax({
            url:'data/presentationdata.php',
            method:'POST',
            async:false,
            dataType:'text',
            data:{schedule_id:id,event:'removeFromSavedSchedule'},
            beforeSend:function(xhr){
                loadSpinner();
            },
            success:function(data){
                //console.log(data);
                document.getElementById("displayScheduled_id").innerHTML = data;
                
            },
            complete:function(){
                loadSpinner();
               
            },
            error:function(xhr,status,error){
                 console.log(xhr);
                 console.log(status);
                 console.log(error);
            }
    
        });
  }

    function removeSaveSched(row){
      let id = row.getElementsByTagName("input")[0].value;
      console.log(id);
      removeSaveSchedule(id);
    }





   var items = document.querySelector('.sortable');  Sortable.create(items, {      
   animation: 150,      
    chosenClass: "selected",      
    ghostClass: "ghost",      
    dragClass: "drag",      
     onEnd: () => {          
        console.log('an element was inserted');      
     },      
     group: "cards",      
     store: {          
        set:(sortable) => {              
        const orden = sortable.toArray();              
        localStorage.setItem(sortable.options.group.name, orden.join('|'));          
        },          
      //get list order       
      get: (sortable) => {              
      const orden = localStorage.getItem(sortable.options.group.name);              
      return orden ? orden.split('|') : [];          
       }      
       }  
      });  

/*function QR(){
    $.ajax({
            url:'data/presentationdata.php',
            method:'POST',
            async:false,
            dataType:'text',
            data:{event:'QR'},
            beforeSend:function(xhr){
                loadSpinner();
            },
            success:function(data){
                console.log(data);
                
                
            },
            complete:function(){
                loadSpinner();
               
            },
            error:function(xhr,status,error){
                 console.log(xhr);
                 console.log(status);
                 console.log(error);
            }
    
        });
}
*/
document.getElementById('fileInput').addEventListener('change', function(event) {
      const fileName = event.target.files.name;
      let x = document.getElementById("fileInput").value;
      x = x.split(/(\\|\/)/g).pop();
      console.log(x);
});


function newDraft(){
        $.ajax({
            url:'data/presentationdata.php',
            method:'POST',
            async:false,
            dataType:'text',
            data:{event:'clearTemp'},
            beforeSend:function(xhr){
                loadSpinner();
            },
            success:function(data){
                console.log(data);
                
                document.getElementById("displayScheduled_id").innerHTML = data;
                document.getElementById("displayPresentationDiv_id").innerHTML = "";
                
            },
            complete:function(){
                loadSpinner();
               
            },
            error:function(xhr,status,error){
                 console.log(xhr);
                 console.log(status);
                 console.log(error);
            }
    
        });
        
}




    function readSavedSchedules(){
        
        $.ajax({
            url:'data/presentationdata.php',
            method:'POST',
            async:false,
            dataType:'text',
            data:{event:'readSavedSchedule'},
            beforeSend:function(xhr){
                loadSpinner();
            },
            success:function(data){
               
                document.getElementById("displayScheduled_id").innerHTML = data;
                
                //console.log(data);
                
                
            },
            complete:function(){
                loadSpinner();
               
            },
            error:function(xhr,status,error){
                 console.log(xhr);
                 console.log(status);
                 console.log(error);
            }

        });
    }


function addtoSched(){
/*
console.log(document.getElementById('bgPath_id').innerHTML);
  let backgroundName = "";
  const fileInput = document.getElementById('fileInput');
  fileInput.click();
  fileInput.addEventListener('change', () => {
    const selectedFile = fileInput.files[0];
    backgroundName = "public/images/"+selectedFile.name;
    if (selectedFile) {
      x+=1;
      if(x==2){
        let id =row.getElementsByTagName("p")[0].innerHTML;
        backgroundName = "public/images/"+selectedFile.name;
        bgset = backgroundName;
        console.log(selectedFile.name+"set image");
        document.getElementById('bgPath_id').innerHTML = backgroundName;
        
        x=0;
      }
  
      
    }
            console.log(backgroundName+"set image");
        document.getElementById('bgPath_id').innerHTML = backgroundName;
    
  },false);

  */
  let searchTitle = document.getElementById('songSearchInput_id').innerHTML;
  //let background = document.getElementById("fileInput").value;
  let background = document.getElementById('bgPath_id').innerHTML;
  let st = document.getElementById('titleGetLyrics_id').innerHTML;
  console.log(st);
  console.log("triggered Click"+st);
  console.log("triggered Click"+background);
  //background = background.split(/(\\|\/)/g).pop();
  
  $.ajax({
            url:'data/presentationdata.php',
            method:'POST',
            async:false,
            dataType:'text',
            data:{searchTitle:st,background:background,event:'getLyricsSaveToSchedule'},
            beforeSend:function(xhr){
                console.log(background);
                console.log(searchTitle);
                loadSpinner();
            },
            success:function(data){
                //console.log(data);
                document.getElementById("displayPresentationDiv_id").innerHTML = data;
                readSavedSchedules();
                
            },
            complete:function(){
                loadSpinner();
               
            },
            error:function(xhr,status,error){
                 console.log(xhr);
                 console.log(status);
                 console.log(error);
            }
    
        });  
        
}

</script>
<script src="view/presentation/js/default.js"></script>