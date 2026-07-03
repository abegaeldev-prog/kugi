
$(document).ready(function(){

    $(document).on('click','#scriptureSearchBtn_id',function(){//scripture search button------------------------------
        let bibleName = document.getElementById('bibleSelect_id');
        let trans = document.getElementById('transSelect_id');
        let bibleNameVal = bibleName.options[bibleName.selectedIndex].value;
        let transVal = trans.options[trans.selectedIndex].value;
        let chapter = document.getElementById('bibleChapter_id').value;
        let verseFrom = document.getElementById('verseFromBible_id').value;
        let verseTo = document.getElementById('verseToBible_id').value;

        
        if(verseTo.length == 0){
            verseTo = verseFrom;
        }
        console.log(transVal);
        console.log(bibleNameVal);
        console.log(chapter);
        console.log(verseFrom);
        console.log(verseTo);
        console.log("scripture search triggered!");
        retrieveScriptureVerse(transVal,bibleNameVal,chapter,verseFrom,verseTo);
    });

    function retrieveScriptureVerse(translation,bible,chapter,verseFrom,verseTo){
       
        
            $.ajax({
                url:'data/presentationdata.php',
                method:'POST',
                async:false,
                dataType:'text',
                data:{translation:translation,name:bible,chapter:chapter,verseFrom:verseFrom,verseTo:verseTo,event:'getVerse'},
                beforeSend:function(xhr){
                    loadSpinner();
                },
                success:function(data){
                    
                    console.log(data);
                    
                    let verseHtml ="";
                    let bookName = "";
                    let chapter = 0;
                    let verseFrom = 0;
                    let verseTo = 0;
                    let i = 0;
                    if(data.length!=15){
                        document.getElementById('PresDisplay_id').innerHTML = data; 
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

    $(document).on('click','#addSlideBtn_id',function(){
        console.log(document.getElementById('searchResultDisplay_id').textContent);
        //let verseText= document.getElementById('searchResultDisplay_id').textContent;
        let verseText= document.getElementById('searchResultDisplay_id').innerHTML;
        let title = document.getElementById ('presentationTitle_id').value;
        let reference = document.getElementById ('displayRefVerse_id').innerHTML;

        let tran = document.getElementById('searchType_id');
        let trans_type = tran.options[tran.selectedIndex].value;
        let schedule = $("#schedule_id").val();
        if((title.length!=0) && (verseText.length !=0 )){  
            saveSlide(title,verseText,reference,trans_type,schedule);
            
        }
        
        console.log("hello world!");
        
    });


    function saveSlide(title,slide,reference,trans_type,schedule){
        $.ajax({
            url:'data/presentationdata.php',
            method:'POST',
            async:false,
            dataType:'json',
            data:{title:title,slide_content:slide,reference:reference,trans_type:trans_type,schedule:schedule,event:'save'},
            beforeSend:function(xhr){
                loadSpinner();
            },
            success:function(data){
                console.log(data);
                readPresentation("%%");
                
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

    
    
    readPresentation("%%");

    function readPresentation(title){
        $.ajax({
            url:'data/presentationdata.php',
            method:'POST',
            async:false,
            dataType:'json',
            data:{title:title,event:'getPresentation'},
            beforeSend:function(xhr){
                loadSpinner();
            },
            success:function(data){
                
                console.log("ID"+data);
                readTemporaryLyricsScripture(data);
                /*
                if(data.length != 15){
                    data.forEach(e => {
                        var dataContainer = document.querySelector('tbody')
                        dataContainer.innerHTML = ''
                        data.forEach(e => {
                            dataContainer.innerHTML += `
                                <tr onClick="getRow(this)"> 
                                    <td>${e.title}</td>
                                </tr>
                            `;
                            console.log(title);
                        });
                    });
                    
                }
                    */
                    
                
                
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

    function readPresentationDetails(title){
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
               
                document.getElementById('displayPresentationDiv_id').innerHTML = data;
                    
                
                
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


    $(document).on('click','#searchSongBtn_id',function(){ //song search button------------------------------  
        let title = document.getElementById('songSearchInput_id').value;
        console.log('song search here');
        if(title.length != 0){
            
            readLyrics('%'+title+'%');
        }else{
            //console.log(title.length)
        }
    });

    

    function readLyrics(title){
        $.ajax({
            url:'data/presentationdata.php',
            method:'POST',
            async:false,
            dataType:'text',
            data:{title:title,event:'getLyrics'},
            beforeSend:function(xhr){
                loadSpinner();
            },
            success:function(data){
                
                //console.log(data);
                if(data.length!=15){
                    document.getElementById('PresDisplay_id').innerHTML = data; 
                }
                //document.getElementById('searchResultDisplay_id').innerHTML = data;
                //document.getElementById('displayPresentationDiv_id').innerHTML = data;
                /*
                if(data.length!=0){
                    var dataContainer = document.querySelector('tbody')
                    dataContainer.innerHTML = ''
                    data.forEach(e => {
                        dataContainer.innerHTML += `
                            <tr onClick="getRow(this)"> 
                                <td>${e.lyrics_content}</td>
                            </tr>
                        `;
                    });
                */
                              
            },
            complete:function(){
                loadSpinner();
                //document.getElementById("editBtn_id").style.visibility = "hidden";
                //document.getElementById("deleteBtn_id").style.visibility = "hidden";
               
            },
            error:function(xhr,status,error){
                 console.log(xhr);
                 console.log(status);
                 console.log(error);
            }

        });   

    }

    function readTemporaryLyricsScripture(schedule_id){
        $.ajax({
            url:'data/presentationdata.php',
            method:'POST',
            async:false,
            dataType:'text',
            data:{schedule_id:schedule_id,event:'readTemporaryLyricsScripture'},
            beforeSend:function(xhr){
                loadSpinner();
            },
            success:function(data){
               
                document.getElementById("displayPresentationDiv_id").innerHTML = data;
                
                console.log("readTempPlease");
                
                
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

    readTemporaryLyricsScripture(0); 


    $(document).on('click','#presentationSaveBtn_id',function(){
        //let preferredDate = $('#schedule_id').val();
        let preferredDate = document.getElementById("schedule_id").value;
        let title = $('#presentationTitle_id').val();
        console.log(preferredDate);
        console.log(title);

        let background = document.getElementById("fileInput").value;
        background = background.split(/(\\|\/)/g).pop();
        let bg = "public/images/"+background;
        console.log(background);

        $.ajax({
            url:'data/presentationdata.php',
            method:'POST',
            async:false,
            dataType:'text',
            data:{title:title,schedule:preferredDate,background:bg,event:'saveNewSchedule'},
            beforeSend:function(xhr){
                console.log(bg);
                loadSpinner();
            },
            success:function(data){
                
                document.getElementById("displayScheduled_id").innerHTML = data;
                console.log("saved!");
                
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


    let orgLyrics = document.getElementById("displayPresentationDiv_id").innerHTML;
    $(document).on('change','#showHideChords_id',function(){
        
        //console.log($('#showHideChords_id').is(':checked'));
        if($('#showHideChords_id').is(':checked') == false){
            console.log('false');
            document.getElementById('displayPresentationDiv_id').innerHTML = orgLyrics;
        }else{
            console.log('true');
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
    });

    readSavedSchedule();
    function readSavedSchedule(){
        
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


  

});