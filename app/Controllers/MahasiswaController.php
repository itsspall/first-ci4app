<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MahasiswaModel;

class MahasiswaController extends BaseController
{
    public function index()
    {
        try {
            $model = new MahasiswaModel();
            $data['mahasiswa'] = $model->findAll();
            return view('MahasiswaView', $data);
        } catch (\Exception $e) {
            return "❌ Error: " . $e->getMessage();
        }
    }
    public function create()
    {
        return view('MahasiswaCreate');
    }

    
}
?>