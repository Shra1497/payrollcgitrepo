<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ClientGroupModel;

class ClientGroupController extends BaseController {
    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger){
        parent::initController($request, $response, $logger);
        if($this->session->get('logged_in') !== true){
            //$this->session->set_flashdata('msg', 'Sorry, you must have login first');
            $response->redirect(base_url());
        } 
        
    }
    public function index() {
        echo view('Include/header');
	    echo view('ClientGroup/list');
	    echo view('Include/footer');
	    echo view('Include/sidebar');
    }

    public function add() {
        $client_group_id = $this->request->getPost('client_group_id');
        $data = [
            'group_name' => $this->request->getPost('group_name'),
            'esicode' => $this->request->getPost('esi_code'),
            'pfcode' => $this->request->getPost('pf_code'),
        ];
        try {
            $status = true;
            $cliGrpModel = new ClientGroupModel();
            if($client_group_id=='' || $client_group_id == NULL){
                $cliGrpModel->save($data);
                 $client_grp_id = $cliGrpModel->getInsertID();
                $message= 'Client Group added successfully';
            }else{
                 $cliGrpModel->update($client_group_id, (object)$data);
                 $message="Client Group updated successfully";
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
        $cliGrpModel = new ClientGroupModel();
        $clientGrpList = $cliGrpModel->findAll();
        $html = '';
        if ($clientGrpList) {
            $html =' <table id="example" class="display" style="width:100%">
                <thead>
                    <tr>
                        <th scope="col">Action</th>
                        <th scope="col">Sr No</th>
                        <th scope="col">Group Name</th>
                        <th scope="col">ESI Code</th>
                        <th scope="col">PF Code</th>
                    </tr>
                </thead>
            <tbody>';
            foreach ($clientGrpList as $row) {
                 $cliCheck = $db->query("select mast_client_id from mast_client where group_id=".$row['id']);

                $srno++;
                $html .= '<tr>
                    <td class="text-center text-nowrap">
                        <a class="btn btn-icon btn-sm btn-primary btn-hover" href="#" id="edit_btn'.$row['id'].'" onclick="edit_group('.$row['id'].')"><i class="demo-pli-pen-5 fs-5"></i></a>';
                     
                          if(isset($cliCheck) && $cliCheck->getNumRows()>0){}else{
                        $html .= '<a class="btn btn-icon btn-sm btn-danger btn-hover"hred="#" id="delete_btn'.$row['id'].'" onclick="delete_group('.$row['id'].')"><i class="demo-pli-trash fs-5"></i></a>';
                          }
                     $html .= '</td>
                    <td >'.$srno.'</td>
                    <td style="text-transform: uppercase">'.$row['group_name'].'</td>
                    <td style="text-transform: uppercase">'.$row['esicode'].'</td>
                    <td style="text-transform: uppercase">'.$row['pfcode'].'</td>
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
         $cliGrpModel = new ClientGroupModel();
        $clGrp = $cliGrpModel->find($id);
        return $this->response->setJSON([
            'error' => false,
            'message' => $clGrp
        ]);
    }
    public function delete($id = null) {
        $cliGrpModel = new ClientGroupModel();
        $clGrp = $cliGrpModel->find($id);
        $cliGrpModel->delete($id);
        return $this->response->setJSON([
            'error' => false,
            'message' => 'Successfully deleted!'
        ]);
    }
    
}