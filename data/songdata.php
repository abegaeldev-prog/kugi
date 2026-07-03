<?php

include_once("../lib/database.php");
include_once("../lib/session.php");

$db = new Database();

if(isset($_POST['event'])){
    $event = $_POST['event'];
}

if(isset($_POST['title'])){
    $title = $_POST['title'];
}

if(isset($_POST['lyrics'])){
    $lyrics = $_POST['lyrics'];
}

if(isset($_POST['keyword'])){
    $keyword = $_POST['keyword'];
}

if(isset($_POST['lyricsID'])){
    $lyricsID = $_POST['lyricsID'];
}




if($event == 'save'){
    $sql= 'insert into lyrics_tbl(title,lyrics_content) values(:title,:lyrics_content)';
    $param = array(':title' => $title,':lyrics_content' => $lyrics);
    $val = $db->runQuery($sql,$param);

    if(!empty($val)){
        echo json_encode('success');    
    }else{
        echo json_encode('no record found');
    }   
    
}


if($event == 'edit'){
    $sql= 'update lyrics_tbl set lyrics_content=:lyrics_content where id=:id';
    $param = array(':id' => $lyricsID,':lyrics_content' => $lyrics);
    $val = $db->runQuery($sql,$param);

    if(!empty($val)){
        //echo json_encode('success'); 
        
        $html="";
        $sql = "select id,title,lyrics_content from lyrics_tbl where title=:title order by id asc";
        $param = array(':title' => $title);
        $val = $db->getData($sql,$param);
        
        if(!empty($val)){
            foreach($val as $row) {
                //$html.= "<h2>" . $row["title"] . "</h2>";
                $html.= "<div onClick='editLyrics(this)'><p>" . ($row["lyrics_content"]) . "</p><input type='hidden' value=".($row["id"])."><label style='visibility: hidden;'>".($row["title"])."</label></div><hr>";
            }
            echo $html;
        }else{
            echo json_encode('no record found');    
        }   
        
        
    }else{
        echo json_encode('no record found');
    }   



    
}

if($event == 'read'){
    $id=0;
    $html = "";
    $sql = "select id,title,lyrics_content,created_at from lyrics_tbl where id>:id";
    $param = array(':id' => $id);
    $val = $db->getData($sql,$param);
    
    if(!empty($val)){
        foreach($val as $row) {
            //$html.= "<h2>" . $row["title"] . "</h2>";
            $html.= "<p>" . ($row["lyrics_content"]) . "</p><hr>";
        }
        echo $html;


    }else{
        echo json_encode('no record found');    
    }   

    
}


if($event == 'readSongs'){
    $sql = "select title from lyrics_tbl  where title like :keyword group by title limit 5;";
    $param = array(':keyword' => $keyword);
    $val = $db->getData($sql,$param);
    
    if(!empty($val)){
        echo json_encode($val);
    }else{
        echo json_encode('no record found');    
    }   

    
}

if($event == 'readLyrics'){
    $id=0;
    $html="";
    $sql = "select id,title,lyrics_content from lyrics_tbl where title=:title order by id asc";
    $param = array(':title' => $title);
    $val = $db->getData($sql,$param);
    
    if(!empty($val)){
        foreach($val as $row) {
            //$html.= "<h2>" . $row["title"] . "</h2>";
            $html.= "<div onClick='editLyrics(this)'><p>" . ($row["lyrics_content"]) . "</p><input type='hidden' value=".($row["id"])."><label style='visibility: hidden;'>".($row["title"])."</label></div><hr>";
        }
        echo $html;
    }else{
        echo json_encode('no record found');    
    }   

    
}