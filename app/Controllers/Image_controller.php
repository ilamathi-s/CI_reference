<?php
namespace App\Controllers;
use App\Models\Image_model;

class Image_controller extends BaseController
{
    public function index(): string
    {
        $data['fileName'] = [];
        $data['category'] = ''; 
        return view('gallery_dash');
    }
    public function storing()
    {
        return view('image_store');
    }
    public function dash()
    {
        
        $model=new Image_model();
        $file=$this->request->getFile('file');
        $type=$this->request->getPost('type');
        $category=$this->request->getPost('category');
        $fileName=$file->getName();
        $file->move(FCPATH . 'uploads',$fileName);
         $model->store([
            'file' => $fileName,
            'type' => $type,
            'category' => $category
        ]);
        return view('gallery_dash');
    }
    public function category($category)
    {
        $model=new Image_model();
        $data['fileName']=$model->category($category);
        $data['category']=$category;
        return view('gallery_dash',$data);
    }
}
