<?php

include_once("../lib/database.php");
include_once("../lib/session.php");

$db = new Database();
//main read Bible search

if(isset($_POST['id'])){
    $presID = $_POST['id'];
}

if(isset($_POST['event'])){
    $event = $_POST['event'];
}

if(isset($_POST['translation'])){
    $translation = $_POST['translation']."_tbl";
}

if(isset($_POST['name'])){
    $name = $_POST['name'];
}

if(isset($_POST['chapter'])){
    $chapter = $_POST['chapter'];
}

if(isset($_POST['verseFrom'])){
    $verseFrom = $_POST['verseFrom'];
}

if(isset($_POST['verseTo'])){
    $verseTo = $_POST['verseTo'];
}

if(isset($_POST['title'])){
    $title = $_POST['title'];
}

if(isset($_POST['slide_content'])){
    $slide_content = $_POST['slide_content'];
}

if(isset($_POST['reference'])){
    $reference = $_POST['reference'];
}

if(isset($_POST['trans_type'])){
    $trans_type = $_POST['trans_type'];
}

if(isset($_POST['schedule'])){
    $schedule = $_POST['schedule'];
}

if(isset($_POST['schedule_id'])){
    $schedule_id = $_POST['schedule_id'];
}
if(isset($_POST['background'])){
    $background = $_POST['background'];
}

if(isset($_POST['bgID'])){
    $bgID = $_POST['bgID'];
}

if(isset($_POST['searchTitle'])){
    $searchTitle = $_POST['searchTitle'];
}




if($event == 'getVerse'){
    //$sql = 'select id,name,chapter,scripture,verse from '.$translation.' where name in(select id from bible_tbl where name=:name) and chapter =:chapter and verse >=:verseFrom and verse >=:verseTo;';
    $sql = 'select b.id,q.name,b.chapter,b.scripture,b.verse from '.$translation.' b left join bible_tbl q on b.name = q.id where q.name =:name and b.chapter =:chapter and b.verse between :verseFrom and :verseTo;';
    $param = array(':name' => $name,':chapter' => $chapter,':verseFrom' => $verseFrom,':verseTo' => $verseTo);
    $val = $db->getData($sql,$param);
    if(!empty($val)){
        //echo json_encode($val);
        $i = 0;
        $html ="";
        $verseHtml = "";
        foreach($val as $row) {
            $verseHtml.="<sup>".($row["verse"])."</sup>".($row["scripture"])." "; 
            $i=$i+1;

        }
        if($i>1){
            $html = "<div onClick='editPresScripture(this)'><h5 class='card-text'>".$verseHtml."</h5><p id='displayRefVerse_id' class='font-italic text-center' style='font-size:0.7em; font-style: italic;'>".($row["name"])." ".($row["chapter"]).":".$verseFrom."-".$verseTo."</p></div>";
            //$html.="<div style='visibility: hidden;' id='scriptVal_id'><h5 class='card-text'>".$verseHtml."</h5><p id='displayRefVerse_id' class='font-italic text-center' style='font-size:0.7em; font-style: italic;'>".($row["name"])." ".($row["chapter"]).":".$verseFrom."-".$verseTo."</p>"."</div>";
        }else{
        
            $html = "<div onClick='editPresScripture(this)'><h5 class='card-text'>".$verseHtml."</h5><p id='displayRefVerse_id' class='font-italic text-center' style='font-size:0.7em; font-style: italic;'>".($row["name"])." ".($row["chapter"]).":".$verseFrom."</p></div>";
            //$html.="<div style='visibility: hidden;' id='scriptVal_id'><h5 class='card-text'>".$verseHtml."</h5><p id='displayRefVerse_id' class='font-italic text-center' style='font-size:0.7em; font-style: italic;'>".($row["name"])." ".($row["chapter"]).":".$verseFrom."</p>"."</div>";
        }  
        echo $html;

    }else{
        echo ('no record found');
    }
}

if($event == 'save'){
    $sql= 'insert into presentation_tbl(title,slide_content,reference,trans_type,schedule) values(:title,:slide_content,:reference,:trans_type,:schedule)';
    $param = array(':title' => $title,':slide_content' => $slide_content,':reference' => $reference,':trans_type' => $trans_type,':schedule' => $schedule);
    $val = $db->runQuery($sql,$param);

    if(!empty($val)){
        $id=0;
        $sql = 'select title,slide_content,reference,trans_type,schedule from presentation_tbl where id>:id;';
        $param = array(':id' => $id);
        $val = $db->getData($sql,$param);
        if(!empty($val)){
            echo json_encode($val);
        }else{
            echo json_encode('no record found');
        }   
    }else{
        echo json_encode('no record found');
    }   
    
}

if($event == 'getPresentation'){
    //$sql = 'select id,title,slide_content,reference,trans_type,schedule_id from presentation_tbl where title like :title group by title;';
    $sql = 'select max(schedule_id)as "id" from presentationtemp_tbl where title like :title';
    $param = array(':title' => '%%');
    $val = $db->getData($sql,$param);
    if(!empty($val)){
        //echo json_encode($val);
        foreach($val as $row) {
            echo $row['id'];
        }
    }else{
        echo json_encode('no record found');
    }
}

if($event == 'getPresentationDetails'){
    $html ="";
    $sql = 'select id,title,slide_content,reference,trans_type,schedule from presentation_tbl where title like :title;';
    $param = array(':title' => $title);
    $val = $db->getData($sql,$param);
    if(!empty($val)){
        foreach($val as $row) {
            //$html.= "<h2>" . $row["title"] . "</h2>";
            $html.= "<hr><div onClick='presentLive(this)'><p>" . ($row["slide_content"]) . "</p><input type='hidden' value=".($row["id"])."><label style='visibility: hidden;'>".($row["title"])."</label></div>";
            //$html.= "<div onClick='editLyrics(this)'><p>" . ($row["lyrics_content"]) . "</p><input type='hidden' value=".($row["id"])."><label style='visibility: hidden;'>".($row["title"])."</label></div><hr>";
        }
        echo $html;
    }else{
        echo json_encode('no record found');
    }
}


if($event == 'getLyrics'){
    $html = "";
    //$sql = 'select id,name,chapter,scripture,verse from '.$translation.' where name in(select id from bible_tbl where name=:name) and chapter =:chapter and verse >=:verseFrom and verse >=:verseTo;';
    $sql = "select id,title,lyrics_content from lyrics_tbl where title like :title;";
    $param = array(':title' => $title);
    $val = $db->getData($sql,$param);
    if(!empty($val)){
        //echo json_encode($val);
        $c = 0;
        foreach($val as $row) {
            if($c==0){
                $html.="<div id='titleGetLyrics_id'>".($row["title"]) ."</div><br>";
            }
            //$html.= "<div onClick='editPresLyrics(this)'><img src='public/images/edit_btn_orange.png' title='edit' width='20' height='20' style='cursor: pointer; border: 1px solid orange;' id='editBtn_id'>&nbsp;<img src='public/images/delete_btn_red.png' width='20' height='20' title='delete' style='cursor: pointer; border: 1px solid red;' id='deleteBtn_id'><p>" . ($row["lyrics_content"]) . "</p><input type='hidden' value=".($row["id"])."><label style='visibility: hidden;'>".($row["title"])."</label></div><hr>";
            $html.= "<div onClick='editPresLyrics(this)'><p>" . ($row["lyrics_content"]) . "</p><input type='hidden' value=".($row["id"])."><label style='visibility: hidden;'>".($row["title"])."</label></div><hr>";
            $c = $c+1;
        }
        echo $html;
        
    }else{
        echo json_encode('no record found');
    }
}


if($event == 'getLyricsSaveToSchedule'){
    $sql= 'insert into schedule_tbl(title,schedule) values(:searchTitle,now())';
    $param = array(':searchTitle'=>$searchTitle);
    $val = $db->runQuery($sql,$param);
    $maxID = 1;
    if(!empty($val)){
        $id=0;
        $sql = 'select id from schedule_tbl where id>:id order by id desc limit 1;';
        $param = array(':id' => $id);
        $val = $db->getData($sql,$param);
        if(!empty($val)){
            foreach($val as $row) {
                $id=$row["id"];
                $maxID = $id;
            }
            $sql= 'insert into presentationtemp_tbl(title,slide_content,reference,created_at,trans_type,schedule_id,background) select title,lyrics_content,title,now(),"Song",'.$id.',"public/images/'.$background.'" from lyrics_tbl where title like :title';
            $param = array(':title'=>$searchTitle);
            $val = $db->runQuery($sql,$param);  
            if(!empty($val)){


            $html = "<div class='sortable'>";
            $sql = 'select id,title,slide_content,reference,trans_type,background from presentationTemp_tbl where schedule_id=:id;';
            $param = array(':id' => $maxID);
            $val = $db->getData($sql,$param);
            if(!empty($val)){
                //echo json_encode($val);
                foreach($val as $row) {
                    
                    //$html.= "<div onClick='editPresLyrics(this)'><img src='public/images/edit_btn_orange.png' title='edit' width='20' height='20' style='cursor: pointer; border: 1px solid orange;' id='editBtn_id'>&nbsp;<img src='public/images/delete_btn_red.png' width='20' height='20' title='delete' style='cursor: pointer; border: 1px solid red;' id='deleteBtn_id'><p>" . ($row["lyrics_content"]) . "</p><input type='hidden' value=".($row["id"])."><label style='visibility: hidden;'>".($row["title"])."</label></div><hr>";
                    $html.="<div onClick='removePresTemp(this)' style='width:20px; float:left;'><img src='public/images/icons8-x-24.png' width='20' height='20' title='delete' style='cursor: pointer;' id='deleteBtn_id'><input type='hidden' value=".($row["id"])."></div>";
                    $html.="<div onClick='livePresTemp(this)' style='width:20px; float:left;'><img src='public/images/icons8-youtube-24.png' width='20' height='20' title='live' style='cursor: pointer;' id='liveBtn_id'><input type='hidden' value=".($row["id"])."><p style='display:none;'>" . ($row["slide_content"]) . "</p><h6 class='font-italic text-center' style='display:none;'>".($row["reference"])."</h6><label style='display:none;'>".($row["trans_type"])."</label><h3 style='display:none;'>".($row["background"])."</h3></div>";
                    $html.="<br><div style='background-image: url(".($row["background"]).");'><p>" . ($row["slide_content"]) . "</p><label style='visibility: hidden;'>".($row["title"])."</label><div onClick='BGPresTemp(this)' style='width:20px; float:left;'><img src='public/images/icons8-background-remover-50.png' width='20' height='20' title='delete' style='cursor: pointer; float:left;' id='bgBtn_id'><input type='file' id='fileInput' style='display: none;' /><p style='display:none;'>".($row["id"])."</p></div></div>";
                    $html.="<h6 id='versePresentID' class='font-italic text-center' style='font-size:0.7em; font-style: italic;'>".($row["reference"])."</h6><hr>";
                    //$html.= "<div><p>" . ($row["slide_content"]) . "</p><input type='hidden' value=".($row["id"])."><label style='visibility: hidden;'>".($row["title"])."</label></div><hr>";
                    
                }
                $html.="</div>";
                echo $html;
            }else{
                echo "";
            }   


            }else{
                echo "";
            }  
        }    
    }else{
        echo json_encode('no record found');
    }
}


if($event == 'addToTemp'){
    $sql= 'insert into presentationTemp_tbl(title,slide_content,reference,trans_type,background) values(:title,:slide_content,:reference,:trans_type,"public/images/foil.jpg")';
    $param = array(':title' => $title,':slide_content' => $slide_content,':reference' => $reference,':trans_type' => $trans_type);
    $val = $db->runQuery($sql,$param);

    if(!empty($val)){
        $html ='';
        $id=0;
        $sql = 'select id,title,slide_content,reference,trans_type,background from presentationTemp_tbl where schedule_id=:id;';
        $param = array(':id' => $id);
        $val = $db->getData($sql,$param);
        if(!empty($val)){
            //echo json_encode($val);
            foreach($val as $row) {
        
                $html.="<div onClick='removePresTemp(this)' style='width:20px; float:left;'><img src='public/images/icons8-x-24.png' width='20' height='20' title='delete' style='cursor: pointer;' id='deleteBtn_id'><input type='hidden' value=".($row["id"])."></div>";
                $html.="<div onClick='livePresTemp(this)' style='width:20px; float:left;'><img src='public/images/icons8-youtube-24.png' width='20' height='20' title='live' style='cursor: pointer;' id='liveBtn_id'><input type='hidden' value=".($row["id"])."><p style='display:none;'>" . ($row["slide_content"]) . "</p><h6 class='font-italic text-center' style='display:none;'>".($row["reference"])."</h6><label style='display:none;'>".($row["trans_type"])."</label><h3 style='display:none;'>".($row["background"])."</h3></div>";
                $html.="<br><div style='background-image: url(".($row["background"]).");'><p>" . ($row["slide_content"]) . "</p><label style='visibility: hidden;'>".($row["title"])."</label><div onClick='BGPresTemp(this)' style='width:20px; float:left;'><img src='public/images/icons8-background-remover-50.png' width='20' height='20' title='delete' style='cursor: pointer; float:left;' id='bgBtn_id'><input type='file' id='fileInput' style='display: none;' /><p style='display:none;'>".($row["id"])."</p></div></div>";
                $html.="<h6 id='versePresentID' class='font-italic text-center' style='font-size:0.7em; font-style: italic;'>".($row["reference"])."</h6><hr>";
                
            }
            echo $html;
        }else{
            //echo json_encode('no record found');
        }   
    }else{
        echo json_encode('no record found');
    }   
    
}

//first to load

if($event == 'readTemporaryLyricsScripture'){
        $html = "<div class='sortable'>";
        $sql = 'select id,title,slide_content,reference,trans_type,background from presentationTemp_tbl where schedule_id=:id;';
        $param = array(':id' => $schedule_id);
        $val = $db->getData($sql,$param);
        if(!empty($val)){
            //echo json_encode($val);
            foreach($val as $row) {
                
                //$html.= "<div onClick='editPresLyrics(this)'><img src='public/images/edit_btn_orange.png' title='edit' width='20' height='20' style='cursor: pointer; border: 1px solid orange;' id='editBtn_id'>&nbsp;<img src='public/images/delete_btn_red.png' width='20' height='20' title='delete' style='cursor: pointer; border: 1px solid red;' id='deleteBtn_id'><p>" . ($row["lyrics_content"]) . "</p><input type='hidden' value=".($row["id"])."><label style='visibility: hidden;'>".($row["title"])."</label></div><hr>";
                $html.="<div onClick='removePresTemp(this)' style='width:20px; float:left;'><img src='public/images/icons8-x-24.png' width='20' height='20' title='delete' style='cursor: pointer;' id='deleteBtn_id'><input type='hidden' value=".($row["id"])."></div>";
                $html.="<div onClick='livePresTemp(this)' style='width:20px; float:left;'><img src='public/images/icons8-youtube-24.png' width='20' height='20' title='live' style='cursor: pointer;' id='liveBtn_id'><input type='hidden' value=".($row["id"])."><p style='display:none;'>" . ($row["slide_content"]) . "</p><h6 class='font-italic text-center' style='display:none;'>".($row["reference"])."</h6><label style='display:none;'>".($row["trans_type"])."</label><h3 style='display:none;'>".($row["background"])."</h3></div>";
                $html.="<br><div style='background-image: url(".($row["background"]).");'><p>" . ($row["slide_content"]) . "</p><label style='visibility: hidden;'>".($row["title"])."</label><div onClick='BGPresTemp(this)' style='width:20px; float:left;'><img src='public/images/icons8-background-remover-50.png' width='20' height='20' title='delete' style='cursor: pointer; float:left;' id='bgBtn_id'><input type='file' id='fileInput' style='display: none;' /><p style='display:none;'>".($row["id"])."</p></div></div>";
                $html.="<h6 id='versePresentID' class='font-italic text-center' style='font-size:0.7em; font-style: italic;'>".($row["reference"])."</h6><hr>";
                //$html.= "<div><p>" . ($row["slide_content"]) . "</p><input type='hidden' value=".($row["id"])."><label style='visibility: hidden;'>".($row["title"])."</label></div><hr>";
                
            }
            $html.="</div>";
            echo $html;
        }else{
            echo "";
        }   
}


if($event == 'removeFromTemp'){
    $sql= 'delete from presentationTemp_tbl where id=:id';
    $param = array(':id' => $presID);
    $val = $db->runQuery($sql,$param);

    if(!empty($val)){
        $html='';
        $id=0;
        $sql = 'select id,title,slide_content,reference,trans_type,background from presentationTemp_tbl where schedule_id=:id;';
        $param = array(':id' => $id);
        $val = $db->getData($sql,$param);
        if(!empty($val)){
            //echo json_encode($val);
            foreach($val as $row) {
        
                //$html.= "<div onClick='editPresLyrics(this)'><img src='public/images/edit_btn_orange.png' title='edit' width='20' height='20' style='cursor: pointer; border: 1px solid orange;' id='editBtn_id'>&nbsp;<img src='public/images/delete_btn_red.png' width='20' height='20' title='delete' style='cursor: pointer; border: 1px solid red;' id='deleteBtn_id'><p>" . ($row["lyrics_content"]) . "</p><input type='hidden' value=".($row["id"])."><label style='visibility: hidden;'>".($row["title"])."</label></div><hr>";
                //$html.= "<img onClick='removePresTemp(this)' src='public/images/icons8-x-24.png' width='20' height='20' title='delete' style='cursor: pointer;' id='deleteBtn_id'><div><p>" . ($row["slide_content"]) . "</p><input type='hidden' value=".($row["id"])."><label style='visibility: hidden;'>".($row["title"])."</label></div><hr>";
                //$html.= "<div><p>" . ($row["slide_content"]) . "</p><input type='hidden' value=".($row["id"])."><label style='visibility: hidden;'>".($row["title"])."</label></div><hr>";
                //$html.= "<div onClick='removePresTemp(this)' style='width:20px;'><img src='public/images/icons8-x-24.png' width='20' height='20' title='delete' style='cursor: pointer;' id='deleteBtn_id'><input type='hidden' value=".($row["id"])."></div><div><p>" . ($row["slide_content"]) . "</p><label style='visibility: hidden;'>".($row["title"])."</label></div><hr>";

                $html.="<div onClick='removePresTemp(this)' style='width:20px; float:left;'><img src='public/images/icons8-x-24.png' width='20' height='20' title='delete' style='cursor: pointer;' id='deleteBtn_id'><input type='hidden' value=".($row["id"])."></div>";
                $html.="<div onClick='livePresTemp(this)' style='width:20px; float:left;'><img src='public/images/icons8-youtube-24.png' width='20' height='20' title='live' style='cursor: pointer;' id='liveBtn_id'><input type='hidden' value=".($row["id"])."><p style='display:none;'>" . ($row["slide_content"]) . "</p><h6 class='font-italic text-center' style='display:none;'>".($row["reference"])."</h6><label style='display:none;'>".($row["trans_type"])."</label><h3 style='display:none;'>".($row["background"])."</h3></div>";
                $html.="<br><div style='background-image: url(".($row["background"]).");'><p>" . ($row["slide_content"]) . "</p><label style='visibility: hidden;'>".($row["title"])."</label><div onClick='BGPresTemp(this)' style='width:20px; float:left;'><img src='public/images/icons8-background-remover-50.png' width='20' height='20' title='delete' style='cursor: pointer; float:left;' id='bgBtn_id'><input type='file' id='fileInput' style='display: none;' /><p style='display:none;'>".($row["id"])."</p></div></div>";
                $html.="<h6 id='versePresentID' class='font-italic text-center' style='font-size:0.7em; font-style: italic;'>".($row["reference"])."</h6><hr>";
            }
            echo $html;
        }else{
            //echo json_encode('no record found');
        }   
    }else{
        echo json_encode('no record found');
    }   
    
}



if($event == 'liveFromTemp'){
    $ids = 0;
    $sql= 'delete from live_display where id>:id';
    $param = array(':id' => $ids);
    $val = $db->runQuery($sql,$param);

    if(!empty($val)){
        $sql= 'insert into live_display(slide_content,reference,trans_type,background) values(:slide_content,:reference,:trans_type,:background);';
        $param = array(':slide_content' => $slide_content,':reference' => $reference,':trans_type' => $trans_type,':background' => $background);
        $val = $db->runQuery($sql,$param);
        if(!empty($val)){
            echo "success";
        }else{
            echo "unable to process your request!";
        }
    }else{
        echo json_encode('no record found');
    }   
    
}

if($event == 'saveNewSchedule'){
    $bg = $background;
    $sql= 'insert into schedule_tbl(title,schedule) values(:title,:schedule)';
    $param = array(':title' => $title,':schedule' => $schedule);
    $val = $db->runQuery($sql,$param);

    if(!empty($val)){
        $id=0;
        $sql = 'select id from schedule_tbl where id>:id order by id asc limit 1;';
        $param = array(':id' => $id);
        $val = $db->getData($sql,$param);
        if(!empty($val)){
            foreach($val as $row) {
                $id=$row["id"];
            }
            $sql= 'update presentationTemp_tbl set schedule_id=:id, background=:background where schedule_id = 0;';
            $param = array(':id'=>$id,':background'=>$bg);
            $val = $db->runQuery($sql,$param);
            if(!empty($val)){
                $html="";
                $id = 0;
                $sql = "select id,title,schedule from schedule_tbl where id>:id order by id asc;";
                $param = array(':id' => $id);
                $val = $db->getData($sql,$param);
                    
                if(!empty($val)){
                    foreach($val as $row) {
                        //$html.= "<h2>" . $row["title"] . "</h2>";
                        $html.="<div onClick='removeSaveSched(this)' style='width:20px; float:right;'><img src='public/images/icons8-x-24.png' width='20' height='20' title='delete' style='cursor: pointer;' id='deleteBtn_id'><input type='hidden' value=".($row["id"])."></div>";
                        $html.= "<div onClick='showSavedSchedule(this)'><h6>" . ($row["title"]) . "</h6><p style='font-size:0.7em; font-style: italic;'>" . ($row["schedule"]) . "</p><input type='hidden' value=".($row["id"])."></div><hr>";
                    }

                    echo $html;
                }else{
                    echo json_encode('no record found');    
                }
            }else{
                
            }
        }else{
            echo "no record found";    
        }

    }else{
        echo "no record found";
    }   


}


if($event == 'readSavedSchedule'){
        $html="";
        $id = 0;
        $sql = "select id,title,schedule from schedule_tbl where id>:id order by id asc;";
        $param = array(':id' => $id);
        $val = $db->getData($sql,$param);
        
        if(!empty($val)){
            foreach($val as $row) {
                //$html.= "<h2>" . $row["title"] . "</h2>";
                $html.="<div onClick='removeSaveSched(this)' style='width:20px; float:right;'><img src='public/images/icons8-x-24.png' width='20' height='20' title='delete' style='cursor: pointer;' id='deleteBtn_id'><input type='hidden' value=".($row["id"])."></div>";
                $html.= "<div onClick='showSavedSchedule(this)'><h6>" . ($row["title"]) . "</h6><p style='font-size:0.7em; font-style: italic;'>" . ($row["schedule"]) . "</p><input type='hidden' value=".($row["id"])."></div><hr>";
            }

            echo $html;
        }else{
            echo json_encode('no record found');    
        }   

}


if($event == 'readAgainTempTable'){
    
    $html = '';
    $sql = 'select id,title,slide_content,reference,trans_type,background from presentationTemp_tbl where schedule_id=:id;';
    $param = array(':id' => $schedule_id);
    $val = $db->getData($sql,$param);
    if(!empty($val)){
        //echo json_encode($val);read again
        foreach($val as $row) {
    
            $html.="<div onClick='removePresTemp(this)' style='width:20px; float:left;'><img src='public/images/icons8-x-24.png' width='20' height='20' title='delete' style='cursor: pointer;' id='deleteBtn_id'><input type='hidden' value=".($row["id"])."></div>";
            $html.="<div onClick='livePresTemp(this)' style='width:20px; float:left;'><img src='public/images/icons8-youtube-24.png' width='20' height='20' title='live' style='cursor: pointer;' id='liveBtn_id'><input type='hidden' value=".($row["id"])."><p style='display:none;'>" . ($row["slide_content"]) . "</p><h6 class='font-italic text-center' style='display:none;'>".($row["reference"])."</h6><label style='display:none;'>".($row["trans_type"])."</label><h3 style='display:none;'>".($row["background"])."</h3></div>";
            $html.="<br><div><p>" . ($row["slide_content"]) . "</p><label style='visibility: hidden;'>".($row["title"])."</label><div onClick='BGPresTemp(this)' style='width:20px; float:left;'><img src='public/images/icons8-background-remover-50.png' width='20' height='20' title='delete' style='cursor: pointer; float:left;' id='bgBtn_id'><input type='file' id='fileInput' style='display: none;' /><p style='display:none;'>".($row["id"])."</p></div></div>";
            $html.="<h6 id='versePresentID' class='font-italic text-center' style='font-size:0.7em; font-style: italic;'>".($row["reference"])." | ".($row["background"])."</h6><hr>";
            
        }
        echo $html;
    }else{
        echo "no record";
    }   
    
}


if($event == 'removeFromSavedSchedule'){
    $sql= 'delete from schedule_tbl where id=:id';
    $param = array(':id' => $schedule_id);
    $val = $db->runQuery($sql,$param);

    if(!empty($val)){
        $html="";
        $id = 0;
        $sql = "select id,title,schedule from schedule_tbl where id>:id order by id asc;";
        $param = array(':id' => $id);
        $val = $db->getData($sql,$param);
        
        if(!empty($val)){
            foreach($val as $row) {
                //$html.= "<h2>" . $row["title"] . "</h2>";
                $html.="<div onClick='removeSaveSched(this)' style='width:20px; float:right;'><img src='public/images/icons8-x-24.png' width='20' height='20' title='delete' style='cursor: pointer;' id='deleteBtn_id'><input type='hidden' value=".($row["id"])."></div>";
                $html.= "<div onClick='showSavedSchedule(this)'><h6>" . ($row["title"]) . "</h6><p style='font-size:0.7em; font-style: italic;'>" . ($row["schedule"]) . "</p><input type='hidden' value=".($row["id"])."></div><hr>";
            }

            echo $html;
        }else{
            echo json_encode('no record found');    
        }
    }else{
        echo "error";
    }
}




if($event == 'BGUpdateTemp'){
    $sql= 'update presentationTemp_tbl set background=:background where id=:id;';
    $param = array(':id'=>$bgID,':background'=>$background);
    $val = $db->runQuery($sql,$param);
    
        if(!empty($val)){
            $html='';
            $id=0;
            $sql = 'select id,title,slide_content,reference,trans_type,background from presentationTemp_tbl where schedule_id=:id;';
            $param = array(':id' => $id);
            $val = $db->getData($sql,$param);
            if(!empty($val)){
               
                foreach($val as $row) {
            
                $html.="<div onClick='removePresTemp(this)' style='width:20px; float:left;'><img src='public/images/icons8-x-24.png' width='20' height='20' title='delete' style='cursor: pointer;' id='deleteBtn_id'><input type='hidden' value=".($row["id"])."></div>";
                $html.="<div onClick='livePresTemp(this)' style='width:20px; float:left;'><img src='public/images/icons8-youtube-24.png' width='20' height='20' title='live' style='cursor: pointer;' id='liveBtn_id'><input type='hidden' value=".($row["id"])."><p style='display:none;'>" . ($row["slide_content"]) . "</p><h6 class='font-italic text-center' style='display:none;'>".($row["reference"])."</h6><label style='display:none;'>".($row["trans_type"])."</label><h3 style='display:none;'>".($row["background"])."</h3></div>";
                $html.="<br><div style='background-image: url(".($row["background"]).");'><p>" . ($row["slide_content"]) . "</p><label style='visibility: hidden;'>".($row["title"])."</label><div onClick='BGPresTemp(this)' style='width:20px; float:left;'><img src='public/images/icons8-background-remover-50.png' width='20' height='20' title='delete' style='cursor: pointer; float:left;' id='bgBtn_id'><input type='file' id='fileInput' style='display: none;' /><p style='display:none;'>".($row["id"])."</p></div></div>";
                $html.="<h6 id='versePresentID' class='font-italic text-center' style='font-size:0.7em; font-style: italic;'>".($row["id"])."</h6><div id ></div><hr>";
                }
                echo $html;
            }else{
              
            }   
        }else{
            echo json_encode('no record found');
        } 
        
}

#if($event == 'QR'){
#$command="/sbin/ifconfig eth0 | grep 'inet addr:' | cut -d: -f2 | awk '{ print $1}'";
#$localIP = exec ($command);
#echo $localIP;
#}
if($event == "clearTemp"){
        $id = 0;
        $sql= 'delete from presentationTemp_tbl where schedule_id=:id;';
        $param = array(':id'=>$id);
        $val = $db->runQuery($sql,$param);
    
        if(!empty($val)){
            $html="";
            $id = 0;
            $sql = "select id,title,schedule from schedule_tbl where id>:id order by id asc;";
            $param = array(':id' => $id);
            $val = $db->getData($sql,$param);
            
            if(!empty($val)){
                foreach($val as $row) {
                    //$html.= "<h2>" . $row["title"] . "</h2>";
                    $html.="<div onClick='removeSaveSched(this)' style='width:20px; float:right;'><img src='public/images/icons8-x-24.png' width='20' height='20' title='delete' style='cursor: pointer;' id='deleteBtn_id'><input type='hidden' value=".($row["id"])."></div>";
                    $html.= "<div onClick='showSavedSchedule(this)'><h6>" . ($row["title"]) . "</h6><p style='font-size:0.7em; font-style: italic;'>" . ($row["schedule"]) . "</p><input type='hidden' value=".($row["id"])."></div><hr>";
                }

                echo $html;
            }else{
                echo json_encode('no record found');    
            }     
        }else{
            echo json_encode('no record found');
        } 
           
}

