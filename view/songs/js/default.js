$(document).ready(function(){


   $(document).on('click','#songsSaveBtn_id',function(){
    console.log("working");
    console.log($('#song-title').val().length);
    console.log($('#song-output').text().length);
    let title = $('#song-title').val();
    let lyrics = $('#song-output').text();
    if((title.length !=0) && (lyrics.length !=0)){
        saveSongLyricsChords(title,lyrics);
        console.log(title);
        console.log(lyrics);
    }
   });

   function saveSongLyricsChords(title,lyrics){
    $.ajax({
        url:'data/songdata.php',
        method:'POST',
        async:false,
        dataType:'json',
        data:{title:title,lyrics:lyrics,event:'save'},
        beforeSend:function(xhr){
            loadSpinner();
        },
        success:function(data){
            console.log(data);
            document.getElementById("song-output").innerHTML = "";
            //readLyrics();
            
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
    


   readSongs('%%');
   function readSongs(keyword){
    $.ajax({
        url:'data/songdata.php',
        method:'POST',
        async:false,
        dataType:'json',
        data:{keyword:keyword,event:'readSongs'},
        beforeSend:function(xhr){
            loadSpinner();
        },
        success:function(data){
           
            if(data.length!=0){
                    var dataContainer = document.querySelector('tbody')
                    dataContainer.innerHTML = ''
                    data.forEach(e => {
                        dataContainer.innerHTML += `
                            <tr onClick="getRow(this)"> 
                                <td>${e.title}</td>
                            </tr>
                        `;
                    });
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




  

   function loadSpinner(){
    $('.modal').modal('show');
    setTimeout(function(){
        $('.modal').modal('hide');
    },1000);
}



$(document).on('click','#songsSearchBtn_id',function(){
    let songTitle = $('#songSearch_id').val();
    if(songTitle.length!=0){
        readSongs('%'+songTitle+'%');
    }else{
        readSongs('%%');
    }
    
    let x = document.getElementById("dataTable_id");
    let y = document.getElementById("lyricsDiv_id");
    let z = document.getElementById("songLyricsChangesBtn_id");
    document.getElementById("song-output").innerHTML = "";
    y.style.display = "none";
    x.style.display = "block";
    z.style.display = "none";
    
    
    
}); 

let z = document.getElementById("songLyricsChangesBtn_id");
z.style.display = "none";


$(document).on('click','#songLyricsChangesBtn_id',function(){
    let lyrics = document.getElementById('song-output').innerHTML;
    let id = document.getElementById('songLyricsEditID_id').value;
    let title = document.getElementById('songLyricsEditTitle_id').value;
    console.log(lyrics);
    console.log("song id: "+id);
    console.log("song title: "+title);

    $.ajax({
        url:'data/songdata.php',
        method:'POST',
        async:false,
        dataType:'text',
        data:{title:title,lyrics:lyrics,lyricsID:id,event:'edit'},
        beforeSend:function(xhr){
            loadSpinner();
        },
        success:function(data){
            console.log(data);
            if(data.length!=15){
                document.getElementById('lyricsDisplay_id').innerHTML = data;
                var x = document.getElementById("dataTable_id");
                let y = document.getElementById("lyricsDiv_id");
                let z = document.getElementById("songLyricsChangesBtn_id");
                document.getElementById("song-output").innerHTML = "";
                y.style.display = "block";
                x.style.display = "none";
                z.style.display = "none";
                /*if (x.style.display === "none") {
                  x.style.display = "block";
                } else { 
                  x.style.display = "none";
                }*/

                
                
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

});

});