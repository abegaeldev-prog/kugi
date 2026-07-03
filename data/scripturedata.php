<?php

include_once("../lib/database.php");
include_once("../lib/session.php");

$db = new Database();
//main read Bible search

if(isset($_POST['event'])){
    $event = $_POST['event'];
}

if(isset($_POST['keyword'])){
    $keyword = $_POST['keyword'];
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

if(isset($_POST['ids'])){
    $ids = $_POST['ids'];
}

if(isset($_POST['fontSize'])){
    $fontSize= $_POST['fontSize'];
}


if($event == 'getVerse'){
    //$sql = 'select id,name,scripture,verse from '.$translation.' where name in(select id from bible_tbl where name=:name) and chapter =:chapter and verse >=:verseFrom and verse >=:verseTo;';
    $sql = 'select id,name,scripture,verse from '.$translation.' where name in(select id from bible_tbl where name like :name) and chapter =:chapter and verse >=:verseFrom and verse >=:verseTo;';
    $param = array(':name' => $name,':chapter' => $chapter,':verseFrom' => $verseFrom,':verseTo' => $verseTo);
    $val = $db->getData($sql,$param);
    
    if(!empty($val)){
        //echo json_encode($val);
        
        //empty the query table
        $query_id = 0;
        //$sql = 'delete from query where id>:id;';
        $sql= 'update query set isDisplay=1 where id>:id;';
        $param = array(':id' => $query_id);
        $val = $db->runQuery($sql,$param);
        //echo $val;

        //save search to db
        $sql = 'insert into query(name,chapter,verse,scripture) select name,chapter,verse,scripture from '.$translation.' where name in(select id from bible_tbl where name like :name) and chapter=:chapter and verse>=:verseFrom and verse<=:verseTo;';
        $param = array(':name' => $name,':chapter' => $chapter,':verseFrom' => $verseFrom,':verseTo' => $verseTo);
        $val = $db->runQuery($sql,$param);
        //echo $val;

        //get data from query table
        $id=0;
        $sql = "select b.name as 'book',q.id,q.name,q.chapter,q.verse,q.scripture from query q left join bible_tbl b on q.name = b.id where q.isDisplay=0 and q.id>:id;";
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

if($event == 'display'){
    $id = 0;
    $isDisplay = 0;
    //$sql= 'update query set isDisplay=1 where id>:id;';
    $sql= 'delete from query_display where id>:id;';
    $param = array(':id' => $id);
    $val = $db->runQuery($sql,$param);
   
    $sql= 'insert into query_display(name,chapter,verse,scripture) select name,chapter,verse,scripture from query where isDisplay=:isDisplay and id in('. implode(',', $ids) .');';
    $param = array(':isDisplay' => $isDisplay);
    $val = $db->runQuery($sql,$param);
    if(!empty($val)){
        //echo json_encode('success'); 
        $sql = "select b.name,q.chapter,q.verse,q.scripture from query_display q left join bible_tbl b on q.name = b.id where q.id>:id";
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