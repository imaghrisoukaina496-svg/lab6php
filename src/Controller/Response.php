<?php
declare(strict_types=1);

namespace App\Controller;

class Response
{
    private $success; // bool
    private $data;    // mixed|null
    private $error;   // string|null

    public function __construct($success, $data = null,  $error = null)
    {
        $this->success = $success; $this->data = $data; $this->error = $error;
    }
    public function isSuccess(){ return $this->success; }
    public function getData() { return $this->data; }
    public function getError() { return $this->error; }
}
/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

