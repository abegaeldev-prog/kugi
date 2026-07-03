<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" type="text/css" href="public/css/bootstrap.min.css">
    <link rel="stylesheet" href="public/css/styles.css">
    <style>
        body{
            background-image: linear-gradient(black, white);
            background-image: url("public/images/bg1.jpg");
            background-repeat: no-repeat;
            background-size: cover;
            background-size: 100% 100%;
        }
        .container{
            max-width: 900px;
            font-family: sans-serif;
            margin: auto;
        }
        h1{
            text-align: center;
            margin-bottom: 30px;
        }
        table{
            width: 100%;
            border-spacing: 0px;
        }
        table th,
        table td{
            padding: 15px 0px;
            border-bottom: 1px solid #cacaca;
            text-align: left;
        }
        td:last-child{
            width: 600px;
        }

        .text-wrap {
        white-space: normal;
        width: 100vw;
        height: 100vh;
        border: 1px solid black;
    }
  

    
    </style>
</head>
<body>

<div class="fullscreen">
        <div class="verse-container" id = "verseContainer_id">
            <p class="verse" id="verse_id" style="font-size: 3.6rem;"></p>
            <p class="reference" id = "reference_id"></p>
        </div>
    </div>
    
<script>
    console.log("hello world!");
    
    var source = new EventSource("sse/sse_live.php");
    source.onmessage = function (event) {
        console.log(event.data)
        let arrayData = JSON.parse(event.data);
        if(arrayData.length===0){
            console.log("empty");
            document.getElementById('verseContainer_id').style.display="none";
        }else{
            //console.log(new Date().getTime());
                    console.log(arrayData);
                    let html = '';
                    
                    arrayData.forEach(e => {
                        
                        html+="<pre style='white-space:pre-wrap;'><strong>"+e.slide_content+"</strong></pre>";
                    
                       
                    });


                    //let originalLyrics = document.getElementById("displayPresentationDiv_id").innerHTML;

                    const chordRegex = /\b([A-G][#b]?[m]?(sus\d?|maj7|7|dim|aug|add\d?|sus)?[0-9]?)\b/g;


                    let lyricsWithoutChords = html.replace(chordRegex, '').trim();
                    lyricsWithoutChords = lyricsWithoutChords.replace(/\n\s*\n/g, '\n').trim();
                    
                    document.getElementById("verse_id").innerHTML = lyricsWithoutChords;
                    let fontS = 6;
                    document.getElementById("verse_id").style.fontSize = fontS+"rem";
                    
                    //document.getElementById('verseContainer_id').style.background-image="url('public/images/bg1.jpg')";
                    
        }
        
    }


  function openFullscreen() {
    if (elem.requestFullscreen) {
        elem.requestFullscreen();
    } else if (elem.webkitRequestFullscreen) { /* Safari */
        elem.webkitRequestFullscreen();
    } else if (elem.msRequestFullscreen) { /* IE11 */
        elem.msRequestFullscreen();
    }
}
    
    
</script>
</body>
</html>