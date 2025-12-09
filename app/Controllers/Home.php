<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $sample = "ISPSC";

        // $data = [
        //     "title" => $sample
        // ];

        $data = array("title" => $sample);

        return view('hello_world', $data);
    }

    public function displays() {
        $button = $this->request->getGet("action");

        $data = array("answer" => null);
        
        if (!empty($button)) {
            $n1 = $this->request->getGet("n1");
            $n2 = $this->request->getGet("n2");
            $operators = $this->request->getGet("operators");

            if ($operators == '1') {
                $answer = $n1 + $n2;
            } else if ($operators == '2') {
                $answer = $n1 - $n2;
            } else if ($operators == '3') {
                $answer = $n1 / $n2;
            } else if ($operators == '4') {
                $answer = $n1 * $n2;
            }

            $data['answer'] = $answer;
        }

        return view("display", $data);
    }
}
