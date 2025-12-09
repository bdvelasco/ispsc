<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\RegistrationModel;
use CodeIgniter\Database\Database;

class Registration extends Controller {
    public function index() {
        $model = new RegistrationModel();

        // $data["register"] = $model->findAll();

        $db = \Config\Database::connect();

        $query = $db->query("SELECT * FROM registrations");
        $data["register"] = $query->getResult();

        return view("registration/default", $data);
    }

    public function save() {
        $email = $this->request->getPost("email");
        $fname = $this->request->getPost("fname");
        $mname = $this->request->getPost("mname");
        $lname = $this->request->getPost("lname");
        $contact_no = $this->request->getPost("contact-no");

        $data = [
            "reg_email" => $email,
            "reg_firstname" => $fname,
            "reg_middlename" => $mname,
            "reg_lastname" => $lname,
            "reg_contactnumber" => $contact_no,
        ];

        $model = new RegistrationModel();

        if (!$model->insert($data)) {
            return redirect()->back()->with("error", "failed to register");
        } else {
            return redirect()->back()->with("success", "successfully saved");
        }
    }

    public function edit() {
        $model = new RegistrationModel();

        $data["register"] = $model->findAll();

        $reg_no = $this->request->getGet("no");

        $data['user'] = $model->find($reg_no);

        return view("registration/edit", $data);
    }

    public function saveEdit() {

        $reg_no = $this->request->getPost("no"); 
        $email = $this->request->getPost("email");
        $fname = $this->request->getPost("fname");
        $mname = $this->request->getPost("mname");
        $lname = $this->request->getPost("lname");
        $contact_no = $this->request->getPost("contact-no");

        $data = [
            "reg_email" => $email,
            "reg_firstname" => $fname,
            "reg_middlename" => $mname,
            "reg_lastname" => $lname,
            "reg_contactnumber" => $contact_no,
        ];

        $model = new RegistrationModel();

        if (!$model->update($reg_no, $data)) {
            return redirect()->back()->with("error", "failed to register");
        } else {
            return redirect()->to("/")->with("success", "successfully updated");
        }
    }

    public function delete($reg_no) {
        // $reg_no = $this->request->getGet("no");

        $model = new RegistrationModel();
        
        if (!$model->delete($reg_no)) {
            return redirect()->back()->with("error", "failed to delete user");
        } else {
            return redirect()->to("/");
        }
    }
} 