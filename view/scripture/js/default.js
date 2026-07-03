$(document).ready(function(){
   
    
   
 

    $('#translationDataOpt_id').change(function() {
        if(($('#translationDataOpt_id').val().length)==0){
            $('#translationDataOpt_id').addClass("border border-danger");     
        }else{
            $('#translationDataOpt_id').removeClass("border border-danger");    
        }
    });
    $('#booksDataOpt_id').change(function() {
        if(($('#booksDataOpt_id').val().length)==0){
            $('#booksDataOpt_id').addClass("border border-danger");     
        }else{
            $('#booksDataOpt_id').removeClass("border border-danger");    
        }
    });

    $('#chapterDataOpt_id').change(function() {
        if(($('#chapterDataOpt_id').val().length)==0){
            $('#chapterDataOpt_id').addClass("is-invalid");     
        }else{
            $('#chapterDataOpt_id').removeClass("is-invalid");    
        }
    });

    $('#verseFromDataOpt_id').change(function() {
        if(($('#verseFromDataOpt_id').val().length)==0){
            $('#verseFromDataOpt_id').addClass("border border-danger");     
        }else{
            $('#verseFromDataOpt_id').removeClass("border border-danger");    
        }
    });

    $(document).on('click','#scriptureSearch_id',function(){  
        console.log('searcccccc');
       
        if(($('#translationDataOpt_id').val().length!=0) && ($('#booksDataOpt_id').val().length!=0) && ($('#chapterDataOpt_id').val().length!=0) && ($('#verseFromDataOpt_id').val().length!=0)){                
            let verseTo = 0;
            let translation = $('#translationDataOpt_id').val();
            let bibleID = $('#booksDataOpt_id').val()+'%';
            let chapter = $('#chapterDataOpt_id').val();
            let verseFrom = $('#verseFromDataOpt_id').val();
            if(($('#verseToDataOpt_id').val().length)!=0){
                verseTo = $('#verseToDataOpt_id').val();
            }else{
                verseTo = $('#verseFromDataOpt_id').val();
            }  
            
            console.log(translation);
            console.log(bibleID);
            console.log(chapter);
            console.log(verseFrom);
            console.log(verseTo);

            readVerse(translation,bibleID,chapter,verseFrom,verseTo);
            
        }else{
            $('#translationDataOpt_id').addClass("border border-danger");
            alert("Kindly fill out all the information needed.");
        }


        
        
    });



    function readVerse(translation,book,chapter,verseFrom,verseTo){
        let html = "";
            console.log(book);
            $.ajax({
                url:'data/scripturedata.php',
                method:'POST',
                async:false,
                dataType:'json',
                data:{translation:translation,name:book,chapter:chapter,verseFrom:verseFrom,verseTo:verseTo,event:'getVerse'},
                beforeSend:function(xhr){
                    loadSpinner();
                },
                success:function(data){
                    //console.log(data);
                    if(data != "no record found"){
                        console.log('no rec');
                        var dataContainer = document.querySelector('tbody')
                        dataContainer.innerHTML = ''
                        data.forEach(e => {
                            dataContainer.innerHTML += `
                                <tr>
                                    <td><input type="checkbox" value="${e.id}" class="checkbox"></td>
                                    <td>${e.verse}</td>
                                    <td>${e.scripture}</td>
                                    <td style='color:white; visibility:hidden; display:none;'>${e.id}</td>
                                </tr>
                            `;

                            document.getElementById('scriptureHead_id').innerHTML = e.book+" chapter "+e.chapter;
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


    let checkedRows = [];
    document.getElementById('displayResult_id').onclick = function (){

        console.log("display button triggered!");
        checkedRows = [];
        console.log('display button triggered!');
        
        let checkboxes = document.querySelectorAll('.checkbox');
        let rows = document.querySelectorAll('#dataTable_id tbody tr');
        
        checkboxes.forEach((checkbox, index) => {
            if (checkbox.checked) {
                let rowData = [];
                let cells = rows[index].querySelectorAll('td');
                cells.forEach((cell, cellIndex) => {
                    //if (cellIndex > 0) { // Skip the first cell (checkbox)
                    if (cellIndex == 3) { // Skip the first cell (checkbox)
                        rowData.push(cell.textContent.trim());
                        checkedRows.push(cell.textContent.trim());
                    }
                });
                //checkedRows.push(rowData);
                
            }
        });

        ReadSecondMonitorDisplay(checkedRows);
    }


    function ReadSecondMonitorDisplay(checkedRows){
        $.ajax({
            url:'data/scripturedata.php',
            method:'POST',
            async:false,
            dataType:'json',
            data:{ids:checkedRows,event:'display'},
            beforeSend:function(xhr){
                //loadSpinner();
                console.log("loadddd");
            },
            success:function(data){
                console.log(data);
                let verseHtml = "";
                let bookName="";
                let chapter = "";
                let verseFrom = "";
                let verseTo = "";
                let i=0;
                data.forEach(e => {
                    if(i==0){
                        verseFrom=e.verse;
                    }
                    verseHtml+=e.scripture+" ";
                    bookName = e.name;
                    chapter= e.chapter;
                    verseTo=e.verse;
                    i=+1;
                });
                document.getElementById('displayVerse_id').innerHTML = verseHtml;
                if(verseFrom == verseTo){
                    document.getElementById('displayRefVerse_id').innerHTML = bookName+" "+chapter+":"+verseFrom;
                }else{
                    document.getElementById('displayRefVerse_id').innerHTML = "-"+bookName+" "+chapter+":"+verseFrom+"-"+verseTo;
                }    
                
                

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


    function updateDisplaySearchResult(fontSize){
        //console.log(checkedRows);
        $.ajax({
            url:'db/bible.php',
            method:'POST',
            async:false,
            dataType:'text',
            data:{fontSize:fontSize,event:'update'},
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


    //////////----------------------DISPLAY-----------------------------

    $(document).on('change','#formDisplay_id',function(){
        console.log($('#formDisplay_id').is(':checked'));
        if($('#formDisplay_id').is(':checked') == false){
            clearSearchResult();
        }
    });

    function clearSearchResult(){
        $.ajax({
            url:'data/displaydata.php',
            method:'POST',
            async:false,
            dataType:'text',
            data:{event:'clear'},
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

    $(document).on('click','#fontSizeBtn_id',function(){
        
        let fontSize = $('#fontSizeEdit_id').val();

        if(fontSize > 0){
            console.log(fontSize);
            updateDisplaySearchResult(fontSize);
        }
    });

    function updateDisplaySearchResult(fontSize){
        //console.log(checkedRows);
        $.ajax({
            url:'data/displaydata.php',
            method:'POST',
            async:false,
            dataType:'text',
            data:{fontSize:fontSize,event:'update'},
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


    function readSecondDisplay(){
        console.log('hello world!');
        $.ajax({
            url:'data/displaydata.php',
            method:'POST',
            async:false,
            dataType:'json',
            data:{event:'read'},
            beforeSend:function(xhr){
                loadSpinner();
            },
            success:function(data){
                console.log(data);
                let verseHtml = "";
                let bookName="";
                let chapter = "";
                let verseFrom = "";
                let verseTo = "";
                let i=0;

                if(data.length != 15){
                    data.forEach(e => {
                        if(i==0){
                            verseFrom=e.verse;
                        }
                        verseHtml+=e.scripture+" ";
                        bookName = e.name;
                        chapter= e.chapter;
                        verseTo=e.verse;
                        i=+1;
                    });
                    document.getElementById('displayVerse_id').innerHTML = verseHtml;
                    if(verseFrom == verseTo){
                        document.getElementById('displayRefVerse_id').innerHTML = bookName+" "+chapter+":"+verseFrom;
                    }else{
                        document.getElementById('displayRefVerse_id').innerHTML = "-"+bookName+" "+chapter+":"+verseFrom+"-"+verseTo;
                    }  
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

    readSecondDisplay();


    function loadSpinner(){
        $('.modal').modal('show');
        setTimeout(function(){
            $('.modal').modal('hide');
        },1000);
    }


  
   
});