<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class CategoryController extends BaseController {
    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger){
        parent::initController($request, $response, $logger);
        if($this->session->get('logged_in') !== true){
            //$this->session->set_flashdata('msg', 'Sorry, you must have login first');
            $response->redirect(base_url());
        } 
        
    }
    public function index() {
        echo view('Include/header');
	    echo view('Category/ListCategory');
	    echo view('Include/footer');
	    echo view('Include/sidebar');
    }

    public function add() {
        $mast_category_id  = $this->request->getPost('mast_category_id');
        //  echo $mast_category_id;
        $data = [
            'mast_category_name' => $this->request->getPost('name')
            
        ];
        try {
            $status = true;
            $CategoryModel = new CategoryModel();
            if($mast_category_id=='' || $mast_category_id == NULL){
                $CategoryModel->save($data);
                 $mast_category_id = $CategoryModel->getInsertID();
                $message= 'Category added successfully';
            }else{
                 $CategoryModel->where('mast_category_id', $mast_category_id)->set(['mast_category_name' => $this->request->getPost('name')])->update();
                 $message="Category updated successfully";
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
        $CategoryModel = new CategoryModel();
        $deptList = $CategoryModel->findAll();
        $html = '';
        if ($deptList) {
            $html =' <table id="example" class="display" style="width:100%">
                <thead>
                    <tr>
                        <th scope="col">Action</th>
                        <th scope="col">Sr No</th>
                        <th scope="col">Category Name</th>
                       
                    </tr>
                </thead>
            <tbody>';
            foreach ($deptList as $row) {
                 $qualifCheck = $db->query("select qualif_id from employee where qualif_id=".$row['mast_category_id']);

                $srno++;
                $html .= '<tr>
                    <td class="text-center text-nowrap">
                        <a class="btn btn-icon btn-sm btn-primary btn-hover" href="#" id="edit_btn'.$row['mast_category_id'].'" onclick="edit_Category('.$row['mast_category_id'].')"><i class="demo-pli-pen-5 fs-5"></i></a>';
                     
                          if(isset($qualifCheck) && $qualifCheck->getNumRows()>0){}else{
                        $html .= '<a class="btn btn-icon btn-sm btn-danger btn-hover"hred="#" id="delete_btn'.$row['mast_category_id'].'" onclick="delete_Category('.$row['mast_category_id'].')"><i class="demo-pli-trash fs-5"></i></a>';
                          }
                     $html .= '</td>
                    <td >'.$srno.'</td>
                    <td style="text-transform: uppercase">'.$row['mast_category_name'].'</td>
                    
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
         $CategoryModel = new CategoryModel();
        $dept = $CategoryModel->find($id);
        return $this->response->setJSON([
            'error' => false,
            'message' => $dept
        ]);
    }
    public function delete($id = null) {
        $CategoryModel = new CategoryModel();
        $dept = $CategoryModel->find($id);
        $CategoryModel->delete($id);
        return $this->response->setJSON([
            'error' => false,
            'message' => 'Successfully deleted!'
        ]);
    }
    // public function detail($id = null) {
    //     $CategoryModel = new CategoryModel();
    //     $student = $CategoryModel->select('*,mast_student.id as student_id')->join('mast_course','mast_course.id=mast_student.course_id')->find($id);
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