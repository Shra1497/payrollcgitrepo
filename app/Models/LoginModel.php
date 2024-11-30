<?php
//defined('BASEPATH') OR exit('No direct script access allowed');
namespace App\Models;
use CodeIgniter\Model;

class LoginModel extends Model {
	public function login($username,$password){
	   $query = $this->db->query("SELECT * FROM login_master where username ='$username' AND userpass='$password'");
        if($query &&  $query->getNumRows()>0){
            return $query;
        }else{
            return false;
        }       
	}
}