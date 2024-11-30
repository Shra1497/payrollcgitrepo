<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DesignationModel;

class DesignationController extends BaseController {
    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger){
        parent::initController($request, $response, $logger);
        if($this->session->get('logged_in') !== true){
            //$this->session->set_flashdata('msg', 'Sorry, you must have login first');
            $response->redirect(base_url());
        } 
        
    }
    public function index() {
        echo view('Include/header');
	    echo view('Designation/ListDesignation');
	    echo view('Include/footer');
	    echo view('Include/sidebar');
    }

    public function add() {
        $mast_desg_id  = $this->request->getPost('mast_desg_id');
        //  echo $mast_desg_id;
        $data = [
            'mast_desg_name' => $this->request->getPost('name')
            
        ];
        try {
            $status = true;
            $DesignationModel = new DesignationModel();
            if($mast_desg_id=='' || $mast_desg_id == NULL){
                $DesignationModel->save($data);
                 $mast_desg_id = $DesignationModel->getInsertID();
                $message= 'Designation added successfully';
            }else{
                 $DesignationModel->where('mast_desg_id', $mast_desg_id)->set(['mast_desg_name' => $this->request->getPost('name')])->update();
                 $message="Designation updated successfully";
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
        $DesignationModel = new DesignationModel();
        $deptList = $DesignationModel->findAll();
        $html = '';
        if ($deptList) {
            $html =' <table id="example" class="display" style="width:100%">
                <thead>
                    <tr>
                        <th scope="col">Action</th>
                        <th scope="col">Sr No</th>
                        <th scope="col">Designation Name</th>
                       
                    </tr>
                </thead>
            <tbody>';
            foreach ($deptList as $row) {
                 $qualifCheck = $db->query("select qualif_id from employee where qualif_id=".$row['mast_desg_id']);

                $srno++;
                $html .= '<tr>
                    <td class="text-center text-nowrap">
                        <a class="btn btn-icon btn-sm btn-primary btn-hover" href="#" id="edit_btn'.$row['mast_desg_id'].'" onclick="edit_desg('.$row['mast_desg_id'].')"><i class="demo-pli-pen-5 fs-5"></i></a>';
                     
                          if(isset($qualifCheck) && $qualifCheck->getNumRows()>0){}else{
                        $html .= '<a class="btn btn-icon btn-sm btn-danger btn-hover"hred="#" id="delete_btn'.$row['mast_desg_id'].'" onclick="delete_desg('.$row['mast_desg_id'].')"><i class="demo-pli-trash fs-5"></i></a>';
                          }
                     $html .= '</td>
                    <td >'.$srno.'</td>
                    <td style="text-transform: uppercase">'.$row['mast_desg_name'].'</td>
                    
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
         $DesignationModel = new DesignationModel();
        $dept = $DesignationModel->find($id);
        return $this->response->setJSON([
            'error' => false,
            'message' => $dept
        ]);
    }
    public function delete($id = null) {
        $DesignationModel = new DesignationModel();
        $dept = $DesignationModel->find($id);
        $DesignationModel->delete($id);
        return $this->response->setJSON([
            'error' => false,
            'message' => 'Successfully deleted!'
        ]);
    }
    // public function detail($id = null) {
    //     $DesignationModel = new DesignationModel();
    //     $student = $DesignationModel->select('*,mast_student.id as student_id')->join('mast_course','mast_course.id=mast_student.course_id')->find($id);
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