<?php
namespace App\Controllers;
use App\Models\SpaceModel;
use CodeIgniter\Exceptions\PageNotFoundException;
class Spaces extends BaseController
{
    public function index() {
        $q=trim((string)$this->request->getGet('q')); $category=(string)$this->request->getGet('category');
        $status=(string)$this->request->getGet('status');
        $m=new SpaceModel(); $spaces=$m->search($q,$category,$status)->paginate(9);
        $total=(new SpaceModel())->countAllResults();
        $available=(new SpaceModel())->where('status','Tersedia')->countAllResults();
        $categories=(new SpaceModel())->select('category')->distinct()->countAllResults();
        return view('catalog',['spaces'=>$spaces,'pager'=>$m->pager,'q'=>$q,'category'=>$category,'status'=>$status,'total'=>$total,'available'=>$available,'categories'=>$categories,'title'=>'Jelajahi ruang']);
    }
    public function detail($id) {
        $space=(new SpaceModel())->find($id); if (!$space) throw PageNotFoundException::forPageNotFound();
        $related=(new SpaceModel())->where('category',$space['category'])->where('id !=',$id)->orderBy('id','DESC')->findAll(3);
        return view('detail',compact('space','related')+['title'=>$space['name']]);
    }
    public function about() { return view('about',['title'=>'Tentang']); }
    public function photo($id) {
        $space=(new SpaceModel())->find($id);
        if (!$space || !$space['photo']) throw PageNotFoundException::forPageNotFound();
        $path=WRITEPATH.'roomphotos/'.basename($space['photo']);
        if (!is_file($path)) throw PageNotFoundException::forPageNotFound();
        $mime=(new \finfo(FILEINFO_MIME_TYPE))->file($path);
        if (!in_array($mime,['image/jpeg','image/png','image/webp'],true)) throw PageNotFoundException::forPageNotFound();
        return $this->response->setContentType($mime)->setHeader('X-Content-Type-Options','nosniff')->setBody(file_get_contents($path));
    }
}
