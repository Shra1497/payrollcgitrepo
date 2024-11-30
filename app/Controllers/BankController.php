<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BankModel;

class BankController extends BaseController {
     public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger){
        parent::initController($request, $response, $logger);
        if($this->session->get('logged_in') !== true){
            //$this->session->set_flashdata('msg', 'Sorry, you must have login first');
            $response->redirect(base_url());
        } 
        
    }
    public function index() {
        echo view('Include/header');
	    echo view('Bank/BankList');
	    echo view('Include/footer');
	    echo view('Include/sidebar');
    }

    public function add() {
        $mast_bank_id = $this->request->getPost('mast_bank_id');
        $data = [
            'bank_name' => $this->request->getPost('bank_name'),
            'add1' => $this->request->getPost('add1'),
            'branch' => $this->request->getPost('branch'),
            'city' => $this->request->getPost('city'),
            'ifsc_code' => $this->request->getPost('ifsc_code'),
            'pin_code' => $this->request->getPost('pin_code'),
        ];
        try {
            $status = true;
            $BankModel = new BankModel();
            if($mast_bank_id=='' || $mast_bank_id == NULL){
                $BankModel->save($data);
                 $Bank_id = $BankModel->getInsertID();
                $message= 'Client Group added successfully';
            }else{
                  $BankModel->where('mast_bank_id', $mast_bank_id)->set($data)->update();
                  $message = "Client Group updated successfully";
            }
            
        }catch(\Exception $e) {
            $status=false;
            $message  ="Something went wrong";
        }
        return $this->response->setJSON( [
            'status' => $status,
            'message' => $message,
        ]);
    }
    public function fetchAll() {
        $srno=0;
         $db = \Config\Database::connect();
        $BankModel = new BankModel();
        $BankList = $BankModel->findAll();
        $html = '';
        if ($BankList) {
            $html =' <table id="example" class="display" style="width:100%">
                <thead>
                    <tr>
                        <th scope="col">Action</th>
                        <th scope="col">Sr No</th>
                        <th scope="col">Bank Name</th>
                        <th scope="col">Branch</th>
                        <th scope="col">Address</th>
                        <th scope="col">IFSC Code</th>
                        <th scope="col">City</th>
                        <th scope="col">Pin Code</th>
                    </tr>
                </thead>
            <tbody>';
            foreach ($BankList as $row) {
                 $cliCheck = $db->query("select bank_id from employee where bank_id=".$row['mast_bank_id']);

                $srno++;
                $html .= '<tr>
                    <td class="text-center text-nowrap">
                        <a class="btn btn-icon btn-sm btn-primary btn-hover" href="#" id="edit_btn'.$row['mast_bank_id'].'" onclick="edit_bank('.$row['mast_bank_id'].')"><i class="demo-pli-pen-5 fs-5"></i></a>';
                     
                          if(isset($cliCheck) && $cliCheck->getNumRows()>0){}else{
                        $html .= '<a class="btn btn-icon btn-sm btn-danger btn-hover"hred="#" id="delete_btn'.$row['mast_bank_id'].'" onclick="delete_bank('.$row['mast_bank_id'].')"><i class="demo-pli-trash fs-5"></i></a>';
                          }
                     $html .= '</td>
                    <td >'.$srno.'</td>
                    <td style="text-transform: uppercase">'.$row['bank_name'].'</td>
                    <td style="text-transform: uppercase">'.$row['branch'].'</td>
                    <td style="text-transform: uppercase">'.$row['add1'].'</td>
                    <td style="text-transform: uppercase">'.$row['ifsc_code'].'</td>
                    <td style="text-transform: uppercase">'.$row['city'].'</td>
                    <td style="text-transform: uppercase">'.$row['pin_code'].'</td>
                </tr>';
            } 
             $html .= '</tbody></table>';          
            return $this->response->setJSON( [
                'error' => false,
                'message' => $html
            ]);
        } else {
            return $this->response->setJSON([
                'error' => false,
                'message' => '<div class="text-secondary text-center fw-bold my-5">No data found!</div>'
            ]);
        }
    }

    public function edit($id) {
         $BankModel = new BankModel();
        $Bank = $BankModel->find($id);
        return $this->response->setJSON([
            'error' => false,
            'message' => $Bank
        ]);
    }
    public function delete($id = null) {
        $BankModel = new BankModel();
        $Bank = $BankModel->find($id);
        $BankModel->delete($id);
        return $this->response->setJSON([
            'error' => false,
            'message' => 'Successfully deleted!'
        ]);
    }
    // public function detail($id = null) {
    //     $BankModel = new BankModel();
    //     $student = $ClientModel->select('*,mast_student.id as student_id')->join('mast_course','mast_course.id=mast_student.course_id')->find($id);
    //     $result =[
    //         'fullname' => $student['fullname'],
    //         'birthdate' => date('d M y', strtotime($student['birthdate'])),
    //         'hobbies' => $student['Hobbies'],
    //         'courses' => $student['name'],
    //         'subjects' => ''
    //     ];
    //   return $this->response->setJSON([
    //         'error' => false,
    //         'message' => $result
    //     ]);
    // }
}