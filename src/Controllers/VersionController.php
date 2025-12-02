<?php
namespace Src\Controllers;
require_once _DIR_ . '/BaseController.php';
class VersionController extends BaseController{
    public function show() {
        $this->ok(['version'=>'v1.0.0']);
    }
}