<?php
namespace App\Models;
use CodeIgniter\Model;
class SpaceModel extends Model
{
    protected $table='spaces';
    protected $allowedFields=['name','category','location','capacity','status','description','photo','hours','amenities','guidelines','source_url'];
    protected $useTimestamps=true;
    public const CATEGORIES=['Ruang Diskusi','Laboratorium','Auditorium','Ruang Belajar','Ruang Kelas','Olahraga','Ibadah','Hunian','Kesehatan','Layanan Mahasiswa'];
    public const STATUSES=['Tersedia','Pemeliharaan','Tidak tersedia'];
    public function search(string $q,string $category,string $status=''): self {
        if ($q!=='') $this->groupStart()->like('name',$q)->orLike('location',$q)->orLike('description',$q)->groupEnd();
        if (in_array($category,self::CATEGORIES,true)) $this->where('category',$category);
        if (in_array($status,self::STATUSES,true)) $this->where('status',$status);
        return $this->orderBy('id','DESC');
    }
}
