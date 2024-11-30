<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\LoginModel;
use App\Models\GetQueryModel;

class LoginController extends BaseController {

	public function index(){
		return view('Login/index');
	}

	public function signIn()
	{
        /*$validation =  \Config\Services::validation();
        $rules = [
            "username" => [
                "label" => "Username", 
                "rules" => "required"
            ],
            "password" => [
                "label" => "Password", 
                "rules" => "required"
            ],
        ];
        
        if ($this->validate($rules)) {*/
             $loginModel = new LoginModel();
		     $username      = $this->request->getPost('username');
		     $password      =$this->request->getPost('password');
             $login     	= $loginModel->login($username,$password);
             if(isset($login) && $login!=false){
	                $data = $login->getResultArray()[0];
	                print_r($data);
				    $session_data = [
                        'log_id' => $data['log_id'],
           			    'name' => $data['fname'],
				        'username'  => $data['username'],
				        'logged_in' => TRUE,
				        'login_type' => $data['login_type'],
				        'comp_id' => $data['comp_id']
                    ];

                    session()->set($session_data);
				   return redirect()->route('dashboard');
			}else {
           	   session()->setFlashdata('msg', 'Incorrect username/password combination');
              return redirect()->to(base_url());
            }
       /* }else{
            echo 'Outside of validation';
        }*/
	}
	public function logout(){
	    $data = ['log_id', 'name','username','logged_in','login_type','comp_id'];
    	session()->remove($data);
  		return redirect()->to(base_url());
	}
}
