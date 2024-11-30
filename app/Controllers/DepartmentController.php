<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DepartmentModel;

class DepartmentController extends BaseController {
    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger){
        parent::initController($request, $response, $logger);
        if($this->session->get('logged_in') !== true){
            //$this->session->set_flashdata('msg', 'Sorry, you must have login first');
            $response->redirect(base_url());
        } 
        
    }
    public function index() {
        echo view('Include/header');
	    echo view('Department/departmentList');
	    echo view('Include/footer');
	    echo view('Include/sidebar');
    }

    public function add() {
        $mast_dept_id  = $this->request->getPost('mast_dept_id');
        //  echo $mast_dept_id;
        $data = [
            'mast_dept_name' => $this->request->getPost('name')
            
        ];
        try {
            $status = true;
            $DepartmentModel = new DepartmentModel();
            if($mast_dept_id=='' || $mast_dept_id == NULL){
                $DepartmentModel->save($data);
                 $mast_dept_id = $DepartmentModel->getInsertID();
                $message= 'Department added successfully';
            }else{
                 $DepartmentModel->where('mast_dept_id', $mast_dept_id)->set(['mast_dept_name' => $this->request->getPost('name')])->update();
                 $message="Department updated successfully";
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
        $DepartmentModel = new DepartmentModel();
        $deptList = $DepartmentModel->findAll();
        $html = '';
        if ($deptList) {
            $html =' <table id="example" class="display" style="width:100%">
                <thead>
                    <tr>
                        <th scope="col">Action</th>
                        <th scope="col">Sr No</th>
                        <th scope="col">Department Name</th>
                       
                    </tr>
                </thead>
            <tbody>';
            foreach ($deptList as $row) {
                 $deptCheck = $db->query("select dept_id from employee where dept_id=".$row['mast_dept_id']);

                $srno++;
                $html .= '<tr>
                    <td class="text-center text-nowrap">
                        <a class="btn btn-icon btn-sm btn-primary btn-hover" href="#" id="edit_btn'.$row['mast_dept_id'].'" onclick="edit_dept('.$row['mast_dept_id'].')"><i class="demo-pli-pen-5 fs-5"></i></a>';
                     
                          if(isset($deptCheck) && $deptCheck->getNumRows()>0){}else{
                        $html .= '<a class="btn btn-icon btn-sm btn-danger btn-hover"hred="#" id="delete_btn'.$row['mast_dept_id'].'" onclick="delete_dept('.$row['mast_dept_id'].')"><i class="demo-pli-trash fs-5"></i></a>';
                          }
                     $html .= '</td>
                    <td >'.$srno.'</td>
                    <td style="text-transform: uppercase">'.$row['mast_dept_name'].'</td>
                    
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
         $DepartmentModel = new DepartmentModel();
        $dept = $DepartmentModel->find($id);
        return $this->response->setJSON([
            'error' => false,
            'message' => $dept
        ]);
    }
    public function delete($id = null) {
        $DepartmentModel = new DepartmentModel();
        $dept = $DepartmentModel->find($id);
        $DepartmentModel->delete($id);
        return $this->response->setJSON([
            'error' => false,
            'message' => 'Successfully deleted!'
        ]);
    }
    // public function detail($id = null) {
    //     $DepartmentModel = new DepartmentModel();
    //     $student = $DepartmentModel->select('*,mast_student.id as student_id')->join('mast_course','mast_course.id=mast_student.course_id')->find($id);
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