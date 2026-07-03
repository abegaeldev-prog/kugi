<?php

/**
 * 
 */
class Database extends PDO
{
	private $_table = "";

	function __construct()
	{
		parent::__construct("mysql:host=localhost;dbname=ceb;","nebuchadnezar","70986019");	
		//parent::__construct("mysql:host=freedb.tech;dbname=freedbtech_myelination","freedbtech_username","password");
		//parent::__construct("mysql:host=db4free.net;dbname=myelination_db","nebuchadnezar","inhVICG6fi5uFk8");
		//parent::__construct("mysql:host=sql201.0fees.us;dbname=0fe_23763878_review","0fe_23763878","d16r4y52");
		
		//parent::__construct("mysql:host=sql305.epizy.com;dbname=epiz_27677232_review;","epiz_27677232","Qhwm0jsJll22");
	}
	
	public function login($sql,$param = false){
		$sth = $this->prepare($sql);
		$sth->execute($param);
		$data = $sth->fetch();
		$count = $sth->rowCount();

		if($count>0){
			return $data;
		}else{
			return false;
		}
	}

	public function runQuery($sql,$param){
			$sth = $this->prepare($sql);
			$sth->execute($param);
			return "success";
	}


	public function getValue($sql,$array = array(), $fetchMode = PDO::FETCH_ASSOC){
		$sth = $this->prepare($sql);

        foreach ($array as $key => $value) {
            $sth->bindValue("$key", $value);
        }
        
        $sth->execute();
        return $sth->fetchAll($fetchMode);
	}


	public function getQuestion($sql,$params,$array = array(), $fetchMode = PDO::FETCH_ASSOC){
		$sth = $this->prepare($sql);

        foreach ($array as $key => $value) {
            $sth->bindValue("$key", $value);
        }
        
        $sth->execute($params);
        return $sth->fetchAll($fetchMode);
	}

	public function getLastInsertID(){
		$sth = $this->prepare("select max(user_id)as `id` from user_tbl");
	
		$sth->execute();
		return $sth->fetchColumn();
	}


}