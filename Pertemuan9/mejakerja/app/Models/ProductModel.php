<?php
namespace App\Models;
use CodeIgniter\Model;
class ProductModel extends Model {
 protected $table='products';protected $allowedFields=['category_id','name','description','price','stock','image'];
 public function catalog($q='',$cat=0,$sort=''){$b=$this->db->table('products p')->select('p.*,c.name as category')->join('categories c','c.id=p.category_id');if($q!=='')$b->groupStart()->like('p.name',$q)->orLike('p.description',$q)->groupEnd();if($cat)$b->where('category_id',$cat);$b->orderBy(match($sort){'low','high'=>'p.price',default=>'p.id'},$sort==='low'?'ASC':'DESC');return $b->get()->getResultArray();}
}
