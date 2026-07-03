<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="public/css/bootstrap.min.css">
    <link rel="stylesheet" href="public/css/styles.css">
    <style>
    /* Reset some default styles *//* Reset some default styles */


body {
  font-family: Arial, sans-serif;
  margin-top:0px;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
  
  
}

.lyrics-container {
  
  border-radius: 8px;
  padding-left: 15px;
  padding-right: 10px;
  margin-right:0px;
  
  width: 100%;
  max-width: 800px;
  overflow-y: auto;
  height: 90%;

}

.song-title {
  text-align: center;
  font-size: 24px;
  color: #333;
  margin-bottom: 20px;

}

.song-title {
  text-align: center;
  font-size: 24px;
  color: #333;
  margin-bottom: 20px;

}


.lyrics p {
  margin-bottom: 10px;
}



  </style>
</head>
<body>

<div class="lyrics-container">
    <h1 class="song-title"></h1>
    <div class="lyrics">
        <div class="verse-container" id = "verseContainer_id">
            <p class="verse" id="verse_id" style="font-size: 3.6rem;"></p>
            <p class="reference" id = "reference_id" style='font-size:1em; font-style: italic;'></p>
        </div>
    </div>
</div>

    <script>
        // Keep track of the last received ID
        let lastId = 0;
        
        // Function to connect to the SSE endpoint
        function connectSSE() {
            //const eventSource = new EventSource(`sse/sse_new.php?lastId=${lastId}`);
            const eventSource = new EventSource("sse/sse_new.php");
            
            eventSource.addEventListener('newdata', function(e) {
                let data = JSON.parse(e.data);
                //console.log(Object.values(data));
                console.log(Object.values(data));
                let html = '';
                let reference = document.getElementById('reference_id');
                //for (var key in data) {
                //if (!data.hasOwnProperty(key)) continue;
                    //console.log(key, data[key]);
                    if(data['trans_type'] == 'Scripture'){
                        reference.style.display = 'block';
                        reference.innerHTML =  data['reference'];
                    }else{
                        document.getElementById('reference_id').style.display = 'none';
                    }
                    
                    //html= html+"<pre style='white-space:pre-wrap;'><strong>"+data[key]+"</strong></pre>";
                    
                //}
                html= html+"<pre style='white-space:pre-wrap;'><strong>"+data['slide_content']+"</strong></pre>";
                
                    const chordRegex = /\b([A-G][#b]?[m]?(sus\d?|maj7|7|dim|aug|add\d?|sus)?[0-9]?)\b/g;


                    let lyricsWithoutChords = html.replace(chordRegex, '').trim();
                    lyricsWithoutChords = lyricsWithoutChords.replace(/\n\s*\n/g, '\n').trim();
                    
                    document.getElementById("verse_id").innerHTML = html;
                   
                    let fontS = 1;
                    document.getElementById("verse_id").style.fontSize = fontS+"rem";
            });
            
            eventSource.onerror = function() {
                eventSource.close();
                // Reconnect after 1 second if connection fails
                setTimeout(connectSSE, 1000);
            };

        }
        
        // Start the SSE connection
        connectSSE();
    </script>
</body>
</html>