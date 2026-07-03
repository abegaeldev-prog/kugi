<?php
include_once("../lib/database.php");
include_once("../lib/session.php");

$db = new Database();

if(isset($_POST['event'])){
    $event = $_POST['event'];
}
if(isset($_POST['fontSize'])){
    $fontSize = $_POST['fontSize'];
}

if($event == 'clear'){
    $id = 0;
    $isDisplay = 0;
    //$sql= 'update query set isDisplay=1 where id>:id;';
    $sql= 'delete from query_display where id>:id;';
    $param = array(':id' => $id);
    $val = $db->runQuery($sql,$param);

    if(!empty($val)){
        echo json_encode('success');    
    }else{
        echo json_encode('no record found');
    }
        
    
}

if($event == 'update'){
    $sql= 'update query_display set fontSize=:fontSize';
    $param = array(':fontSize' => $fontSize);
    $val = $db->runQuery($sql,$param);

    if(!empty($val)){
        echo json_encode('success');    
    }else{
        echo json_encode('no record found');
    }
        
    
}

if($event == 'read'){
    $id=0;
    $sql= 'select b.name,q.chapter,q.verse,q.scripture from query_display q left join bible_tbl b on q.name = b.id where q.id>:id;';
    $param = array(':id' => $id);
    $val = $db->getData($sql,$param);

    if(!empty($val)){
        echo json_encode($val);    
    }else{
        echo json_encode('no record found');
    }
        
    
}