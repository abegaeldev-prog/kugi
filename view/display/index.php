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
            background-image: url("bg.jpg");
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
    
    var source = new EventSource("sse/sse.php");
    source.onmessage = function (event) {
        console.log(event.data)
        let arrayData = JSON.parse(event.data);
        if(arrayData.length===0){
            console.log("empty");
            document.getElementById('verseContainer_id').style.display="none";
        }else{
            console.log(new Date().getTime());
                    console.log(arrayData);
                    let html = '';
                    let bookFirstVerse = '';
                    let bookLastVerse='';
                    let bookName ='';
                    let bookChapter='';
                    let i = 0;
                    let fontS = 0;
                    arrayData.forEach(e => {
                        console.log("hellos");
                        html+="<sup>"+e.verse+"</sup>"+e.scripture;
                        if(i==0){
                            bookFirstVerse=e.verse;
                            bookChapter=e.chapter;
                            bookName = e.name;
                            fontS=e.fontSize;
                        }else{
                            bookLastVerse=e.verse;
                        }
                        i=i+1;
                        console.log(e.verse);
                    
                    });
                    console.log("f"+bookFirstVerse);
                    console.log("l"+bookLastVerse);
                    if((bookFirstVerse==bookLastVerse) || (bookLastVerse=='')){
                        console.log(bookFirstVerse);
                        
                        document.getElementById("reference_id").innerHTML = bookName+" "+bookChapter+":"+bookFirstVerse;    
                    }else{
                        document.getElementById("reference_id").innerHTML = bookName+" "+bookChapter+":"+bookFirstVerse+"-"+bookLastVerse;
                    }    
                    
                    document.getElementById("verse_id").innerHTML = html;
                    if(html == ''){
                        document.getElementById("reference_id").innerHTML = '';
                        document.getElementById("verse_id").innerHTML = '';
                        document.getElementById("verseContainer_id").style.display = "none";
                    }else{
                        document.getElementById("verseContainer_id").style.display = "block";
                    }
                    console.log("fontSize:"+fontS);
                    document.getElementById("verse_id").style.fontSize = fontS+"rem";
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