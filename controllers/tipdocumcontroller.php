<?php

require_once 'model/tipdocummodel.php';
require_once 'config/database.php';

class tipdocumcontroller {
    private $db;
    private $tipdocummodel;

    public function __construct() 
    {
        $database = new database();
        $this->db = $database->getConnection();
        $this->tipdocummodel = new tipdocummodel($this->db);
    }

    public function listTipDocum() 
    {
        return $this->tipdocummodel->gettipdocum();
    }
}
?>