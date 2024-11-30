<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ClientModel;

class ClientController extends BaseController {
    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger){
        parent::initController($request, $response, $logger);
        if($this->session->get('logged_in') !== true){
            //$this->session->set_flashdata('msg', 'Sorry, you must have login first');
            $response->redirect(base_url());
        } 
        
    }
    public function index() {
        $data=[];
        $db = \Config\Database::connect();
        $query = $db->query("select * from client_group order by id asc");
        $data['groups'] =  $query->getResultArray();
        echo view('Include/header');
	    echo view('Client/list',$data);
	    echo view('Include/footer');
	     echo view('Include/sidebar');
	   
    }

    public function add() {
         $client_id = $this->request->getPost('client_id');
       $data = [
            'client_name' => $this->request->getPost('client_name'),
            'client_add1' => $this->request->getPost('address'),
            'pfcode' => $this->request->getPost('pf_code'),
            'esicode' => $this->request->getPost('esi_code'),
            'tanno' => $this->request->getPost('tan_no'),
            'panno' => $this->request->getPost('pan_no'),
            'gstno' => $this->request->getPost('gst_no'),
            'group_id' => $this->request->getPost('group_id'),
            'email' => $this->request->getPost('email_id'),
            'ser_charges' => $this->request->getPost('service_charges'),
            'current_month' =>  date('Y-m-d',strtotime($this->request->getPost('month'))),
            
        ];
       if($client_id=='' || $client_id == NULL){
            $data['dbadd_date'] = date('Y-m-d H:i:s');
        }else{
            $data['db_update'] = date('Y-m-d H:i:s');
        }
        try {
            $status = true;
            $ClientModel = new ClientModel();
            if($client_id=='' || $client_id == NULL){
                $ClientModel->save($data);
                 $client_id = $ClientModel->getInsertID();
                $message= 'Client added successfully';
            }else{
                 $ClientModel->where('mast_client_id', $client_id)->set((object)$data)->update();
                 $message="Client updated successfully";
            }
            
        }catch(\Exception $e) {
            $status=false;
            $message  ="Something went wrong";
        }
        return $this->response->setJSON( [
            'status' => $status,
            'message' => $message,
            'data' => $data,
        ]);
    }
    public function fetchAll() {
        $srno=0;
        $ClientModel = new ClientModel();
        $clientList = $ClientModel->select('*,client_group.group_name as group_name')->join('client_group','mast_client.group_id=client_group.id')->findAll();
        $html = '';
        if ($clientList) {
            $html =' <table id="example" class="display" style="width:100%">
                <thead>
                    <tr>
                        <th scope="col">Action</th>
                        <th scope="col">Sr No</th>
                        <th scope="col">Name</th>
                        <th scope="col">Client Group</th>
                        <th scope="col">Address</th>
                        <th scope="col">ESI Code</th>
                        <th scope="col">PAN No</th>
                    </tr>
                </thead>
            <tbody>';
            foreach ($clientList as $row) {
                $srno++;
                $html .= '<tr>
                    <td class="text-center text-nowrap">
                        <a class="btn btn-icon btn-sm btn-primary btn-hover" href="#" id="edit_btn'.$row['mast_client_id'].'" onclick="edit_client('.$row['mast_client_id'].')"><i class="demo-pli-pen-5 fs-5"></i></a>
                        <a class="btn btn-icon btn-sm btn-danger btn-hover" href="#" id="delete_btn'.$row['mast_client_id'].'" onclick="delete_client('.$row['mast_client_id'].')"><i class="demo-pli-trash fs-5"></i></a>
                    </td>
                    <td >'.$srno.'</td>
                    <td style="text-transform: uppercase">'.$row['client_name'].'</td>
                    <td style="text-transform: uppercase">'.$row['group_name'].'</td>
                    <td style="text-transform: uppercase">'.$row['client_add1'].'</td>
                    <td style="text-transform: uppercase">'.$row['esicode'].'</td>
                    <td style="text-transform: uppercase">'.$row['panno'].'</td>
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
        $ClientModel = new ClientModel();
        $client = $ClientModel->where('mast_client_id', $id)->first();
        return $this->response->setJSON([
            'error' => false,
            'message' => $client
        ]);
    }
    public function delete($id) {
        $ClientModel = new ClientModel();
        $client = $ClientModel->where('mast_client_id', $id)->delete();
        return $this->response->setJSON([
            'error' => false,
            'message' => 'Successfully deleted!'
        ]);
    }
}