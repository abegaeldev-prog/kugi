

<?php include_once("view/found.php"); ?> <!-- load the condition -->
<?php if (Session::get('logIn') == true):?>
<?php include_once("view/sidebar.php"); ?>
<div class="container-fluid">
  <div class="row">
    <div class="col-12">
      <div id = "dashboardTable_id">
      <input type = "hidden" id = "tab_id" value = "songs_id">
        
              <div class="row">
                  <div class="col-sm-6" style="margin-top:8px;">
                     
                        
                              
                                        
                                          <div class="input-group input-group-sm">
                                              <button class="btn btn-outline-secondary btn-sm" type="button" id="songsSaveBtn_id">Save</button>
                                              <input type="text" class="form-control" placeholder="Title" aria-label="Example text with button addon" aria-describedby="button-addon1" id="song-title">
                                          </div> 
                                         
                                          <!--<textarea class="form-control" rows="10" style="margin-top:10px;" id="lyrics-input" placeholder="Enter lyrics with chords like [C] and [G]." style="resize:vertical; white-space: pre-wrap;  font-size: 20px!important;"></textarea>-->
                                          <label style="font-size:10pt;margin-top:7px; font-style: italic;">Kindly paste the song lyrics and chords below.</label>
                                          <div id="song-output" class="output" style="margin-top:10px;" contentEditable="true"></div>
                                          <input type="hidden" id="raw-lyrics" name="lyrics_content" />
                                          <button class="btn btn-outline-secondary btn-sm" type="button" id="songLyricsChangesBtn_id" style="margin-top:20px;">Save changes</button>
                                          <input type="hidden" id = "songLyricsEditID_id"/>
                                          <input type="hidden" id = "songLyricsEditTitle_id"/>
                                        
                             
                      
                     
                  </div><!-- row -->


                  <div class="col-sm-6" style="margin-top:8px;">
                                             
                                          <div class="input-group input-group-sm">
                                              <button class="btn btn-outline-secondary btn-sm" type="button" id="songsSearchBtn_id">Search</button>
                                              <input type="text" class="form-control" placeholder="Title" aria-label="Example text with button addon" aria-describedby="button-addon1" id="songSearch_id">
                                          </div>     
                                                <div class="table-responsive"> 
                                                    <table class="table table-hover" id="dataTable_id">
                                                      <thead>
                                                        <tr>
                                                          
                                                          <th>Title</th>
                                                          
                                                        </tr>
                                                      </thead>
                                                      <tbody>
                                                      </tbody>
                                                    </table>  
                                                </div><!-- table-responsive 
                                                <button type="button" class="btn btn-secondary btn-sm" id="displaySongResult_id" style="margin-bottom:10px;">Display</button>-->
                                          <div id = "lyricsDiv_id">      
                                          <label style="font-size:13pt;margin-top:7px; margin-bottom:7px; font-weight: bold;" id = "songNameLabel_id"></label>
                                          <pre id = "lyricsDisplay_id" style="white-space:pre-wrap;" class="bg-light mx-auto"></pre>  
                                          </div>
                  </div><!-- row -->
              </div>

      </div>
    </div>
  </div>
</div>


<?php endif; ?>	
<script>
  function getRow(row){
    let title=row.getElementsByTagName("td")[0].innerHTML;
    document.getElementById('songNameLabel_id').innerHTML = title;
    $.ajax({
        url:'data/songdata.php',
        method:'POST',
        async:false,
        dataType:'text',
        data:{title:title,event:'readLyrics'},
        beforeSend:function(xhr){
            loadSpinner();
        },
        success:function(data){
            if(data.length!=15){
              document.getElementById('lyricsDisplay_id').innerHTML = data;
              let x = document.getElementById("dataTable_id");
              let y = document.getElementById("lyricsDiv_id");
              let z = document.getElementById("songLyricsChangesBtn_id");
              document.getElementById("song-output").innerHTML = "";
              y.style.display = "block";
              x.style.display = "none";
              z.style.display = "none";
            }
            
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


  function editLyrics(row){
    
    let lyrics = row.getElementsByTagName("p")[0].innerHTML;
    let id = row.getElementsByTagName("input")[0].value;
    //let id = row.getElementById('songChordLyrics_id').value;
    let title = row.getElementsByTagName("label")[0].innerHTML;
    console.log(lyrics);
    console.log(id);
    console.log(title);
    document.getElementById('song-output').innerHTML = lyrics;
    document.getElementById('songLyricsEditID_id').value = id;
    document.getElementById('songLyricsEditTitle_id').value = title;
    let x = document.getElementById("dataTable_id");
    let y = document.getElementById("lyricsDiv_id");
    let z = document.getElementById("songLyricsChangesBtn_id");

    y.style.display = "block";
    x.style.display = "none";
    z.style.display = "block";
  }


  function loadSpinner(){
    $('.modal').modal('show');
    setTimeout(function(){
        $('.modal').modal('hide');
    },1000);
}
</script>
<script src="view/songs/js/control.js"></script>
<script src="view/songs/js/default.js"></script>



