<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="public/css/bootstrap.min.css">
    <!--<link rel="stylesheet" href="public/css/styles.css"> -->
    <style>
        body {
            margin: 0;
            padding: 10px 15px; /* 10px top/bottom, 15px left/right margins */
            height: 100vh;
            box-sizing: border-box;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f5f5f5;
            overflow: hidden; /* Prevent any scrolling */
        }
        
        .text-container {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
            overflow: hidden; /* Disable scrollbars */
        }
        
        .content {
            max-height: 100%;
            width: 100%;
            margin: 0 auto;
            line-height: 1.2;
        }
        
        p {
            margin: 0.5em 0;
            padding-left: 10px;
            padding-right: 10px;
            padding-bottom: 0;
            padding-top:-10px;
            
        }
    </style>
</head>
<body style="background-image: url('public/images/bg_text.jpg');">
    <div class="text-container">
        <div class="content" id="adjustableText">

           <!-- <p id="verse_id" style='color:white; text-shadow: -2px 2px 4px #000;'> -->  
            <p id="verse_id" style='color:white; text-shadow: 2px 2px 2px black, 0 0r 1em black, 0 0 0.2em black;'> 

            <!--<p id="verse_id" style='color:white; text-shadow: -2px 2px 4px #000;'>    -->
            <p id="verse_id" style='color:white; text-shadow: 2px 2px 2px black, 0 0 1em black, 0 0 0.2em black;'>    

            <!--
            <div class="verse-container" id = "verseContainer_id" style="background-color: hsla(30, 6.10%, 87.10%, 0.10);margin-top:-90px;">
            <p class="verse" id="verse_id" style="font-size: 3.6rem; color:black; font-weight: 900; text-shadow: 2px 2px 2px rgba(0, 0, 0, 0.5);" ></p>
            <p class="reference" id = "reference_id" style='font-size:1em; font-style: italic;font-weight: bold;'></p>
            -->
            </p>
        </div>
            </p>
          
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
                
                //for (var key in data) {
                //if (!data.hasOwnProperty(key)) continue;
                    //console.log(key, data[key]);
                   
                    
                    //html= html+"<pre style='white-space:pre-wrap;'><strong>"+data[key]+"</strong></pre>";
                    
                //}
                console.log("background: "+data['background'].replace("public/images/", ""));

                document.body.style.background = "url('"+data['background'].replace("public/images/", "")+"') no-repeat center/cover";

                if(data['trans_type'] == 'Scripture'){
                    html= html+"<pre style='white-space:pre-wrap;'><strong>"+data['slide_content']+"</strong><br><h1>"+data['reference']+"</h1></pre>";
                }else{

                    html= html+"<pre style='white-space:pre-wrap;' id='lyricsID'><strong>"+data['slide_content']+"</strong></pre>";    
                    
                }
                //html= html+data['slide_content'];
                
                    //const chordRegex = /\b([A-G][#b]?[m]?(sus\d?|maj7|7|dim|aug|add\d?|sus)?[0-9]?)\b/g;
                    const chordRegex = /(\[([^\]]+)\])|(\b[A-G][#b]?(?:maj|min|m|M|aug|dim|sus|add)?[0-9]*(?:\/[A-G][#b]?)?\b)/g;
                
                    


                    let lyricsWithoutChords = html.replace(chordRegex, '').trim();
                    lyricsWithoutChords = lyricsWithoutChords.replace(/#/g, '');
                    lyricsWithoutChords = lyricsWithoutChords.replace(/\n\s*\n/g, '\n').trim();
                   
                    
                   
                    document.getElementById("verse_id").innerHTML = lyricsWithoutChords;
                    console.log(lyricsWithoutChords);

                    // Run on load and resize
                    window.addEventListener('load', adjustFontSize);
                    window.addEventListener('resize', adjustFontSize);
                    
                    // Run immediately if page is already loaded
                    if (document.readyState === 'complete') {
                        adjustFontSize();
                    }

                    //remove empty lines
                    const target = document.getElementById('lyricsID');
                    const lineHeight = parseFloat(getComputedStyle(target).lineHeight);
                    target.style.marginTop = `-${lineHeight}px`;
            });
            
            eventSource.onerror = function() {
                eventSource.close();
                // Reconnect after 1 second if connection fails
                setTimeout(connectSSE, 1000);
            };

        }
        
        // Start the SSE connection
        connectSSE();

        // Start the SSE design
        function adjustFontSize() {
                const container = document.querySelector('.text-container');
                const content = document.getElementById('adjustableText');
                const minFontSize = 8;
                const maxFontSize = 140;
                console.log(minFontSize);
                // Reset to default size
                content.style.fontSize = '';
                
                // Binary search for optimal font size
                let low = minFontSize;
                let high = maxFontSize;
                let size = high;
                let fits = false;
                
                // Perform binary search
                while (high - low > 0.5) {
                    size = (high + low) / 2;
                    content.style.fontSize = `${size}px`;
                    
                    if (content.scrollHeight > container.clientHeight || 
                        content.scrollWidth > container.clientWidth) {
                        high = size; // Too big
                    } else {
                        low = size; // Fits
                        fits = true;
                    }
                }
                
                // Use the largest fitting size
                if (fits) {
                    content.style.fontSize = `${low}px`;
                    //content.style.fontWeight = "bold";
                    //content.style.fontFamily = "sans-serif, Helvetica Neue, Lucida Grande, Arial";
                    //content.style.fontFamily = "Arial";
                    content.style.scrollbar = "hidden";
                } else {
                    // If even minimum size doesn't fit, use it anyway
                    content.style.fontSize = `${minFontSize}px`;
                    content.style.scrollbar = "hidden";
                }
                
        }
    </script>




</body>
</html>