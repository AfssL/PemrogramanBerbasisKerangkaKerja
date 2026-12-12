<?php
namespace App\Controllers;
use App\Models\{SpaceModel,UserModel};
use CodeIgniter\Exceptions\PageNotFoundException;
class Manage extends BaseController
{
    public function index() {
        $q=trim((string)$this->request->getGet('q')); $category=(string)$this->request->getGet('category');
        $status=(string)$this->request->getGet('status');
        $m=new SpaceModel(); $spaces=$m->search($q,$category,$status)->paginate(8);
        $stats=['total'=>(new SpaceModel())->countAllResults(),'available'=>(new SpaceModel())->where('status','Tersedia')->countAllResults(),'maintenance'=>(new SpaceModel())->where('status','Pemeliharaan')->countAllResults()];
         $stats['unavailable']=$stats['total']-$stats['available']-$stats['maintenance'];
        $stats['categories']=(new SpaceModel())->select('category')->distinct()->countAllResults();
        $stats['users']=(new UserModel())->countAllResults();
        return view('panel',compact('spaces','q','category','status','stats')+['pager'=>$m->pager,'title'=>'Dashboard']);
    }
    private function findSpace($id): array { $s=(new SpaceModel())->find($id); if (!$s) throw PageNotFoundException::forPageNotFound(); return $s; }
    public function create() { return view('form',['space'=>null,'title'=>'Tambah ruang']); }
    public function edit($id) { return view('form',['space'=>$this->findSpace($id),'title'=>'Edit ruang']); }
    public function store() { return $this->saveSpace(null); }
    public function update($id) { return $this->saveSpace($this->findSpace($id)); }
    private function saveSpace(?array $space) {
        $rules=['name'=>'required|max_length[120]','category'=>'required|in_list['.implode(',',SpaceModel::CATEGORIES).']','location'=>'required|max_length[120]','capacity'=>'required|is_natural_no_zero|less_than_equal_to[10000]','status'=>'required|in_list['.implode(',',SpaceModel::STATUSES).']','description'=>'required|max_length[3000]','hours'=>'permit_empty|max_length[150]','amenities'=>'permit_empty|max_length[2000]','guidelines'=>'permit_empty|max_length[2000]' ];
        $file=$this->request->getFile('photo');
        $hasFile=$file && $file->getError() !== UPLOAD_ERR_NO_FILE;
        if ($hasFile) $rules['photo']='uploaded[photo]|is_image[photo]|mime_in[photo,image/jpeg,image/png,image/webp]|max_size[photo,2048]';
        if (!$this->validate($rules)) return redirect()->back()->withInput()->with('errors',$this->validator->getErrors());
        $data=$this->request->getPost(['name','category','location','capacity','status','description','hours','amenities','guidelines']);
        $new=null; $folder=WRITEPATH.'roomphotos';
        try {
            if ($hasFile) {
                if (!is_dir($folder) && !mkdir($folder,0755,true)) throw new \RuntimeException('Folder upload gagal dibuat');
                $new=$file->getRandomName(); $file->move($folder,$new); $data['photo']=$new;
            }
            $m=new SpaceModel(); $ok=$space ? $m->update($space['id'],$data) : $m->insert($data);
            if (!$ok) throw new \RuntimeException('Data gagal disimpan');
        } catch (\Throwable $e) {
            if ($new && is_file($folder.'/'.$new)) unlink($folder.'/'.$new);
            log_message('error',$e->getMessage()); return redirect()->back()->withInput()->with('error','Gagal menyimpan data. Periksa koneksi dan file.');
        }
        if ($new && !empty($space['photo'])) $this->removePhoto($space['photo']);
        return redirect()->to(site_url('panel'))->with('success','Data ruang berhasil disimpan.');
    }
    private function removePhoto(string $name): void { $p=WRITEPATH.'roomphotos/'.basename($name); if (is_file($p)) unlink($p); }
    public function delete($id) { $s=$this->findSpace($id); if (!(new SpaceModel())->delete($id)) return redirect()->to(site_url('panel'))->with('error','Data gagal dihapus.'); if ($s['photo']) $this->removePhoto($s['photo']); return redirect()->to(site_url('panel'))->with('success','Ruang berhasil dihapus.'); }
    public function users() { return view('users',['users'=>(new UserModel())->select('name,email,role')->findAll(),'title'=>'Pengguna']); }
}
