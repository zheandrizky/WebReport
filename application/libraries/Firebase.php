<?php 
if (!defined('BASEPATH')) exit('No direct script access allowed');  
 
require_once APPPATH."/third_party/Firebase/src/Client.php";
 
class Firebase extends Clients{
    public function __construct() {
        parent::__construct();
        // $this->cekLogin();
    }
}