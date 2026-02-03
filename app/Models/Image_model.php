<?php
namespace App\Models;

use CodeIgniter\Model;

class Image_model extends Model
{
        protected $table= "gallery";
        protected $allowedFields= ['file','type','category'];
        public function store($data){
            return $this->insert($data);
        }  
        public function category($category)
        {
            return $this->where('category',$category)->findAll();
        }     
}