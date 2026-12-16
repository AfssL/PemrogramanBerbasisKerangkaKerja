<?php

namespace App\Controllers;

use App\Models\CommunityModel;
use App\Models\EventModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Communities extends BaseController
{
    public function index()
    {
        $q     = trim((string) $this->request->getGet('q'));
        $model = (new CommunityModel())
            ->select('communities.*')
            ->select('(SELECT COUNT(*) FROM events e WHERE e.community_id = communities.id) AS events', false);

        if ($q !== '') {
            $model->like('name', $q);
        }

        return view('communities/index', ['communities' => $model->orderBy('name')->findAll(), 'q' => $q]);
    }

    public function show(int $id)
    {
        $community = (new CommunityModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $now       = date('Y-m-d H:i:s');

        return view('communities/show', [
            'community' => $community,
            'joined'    => db_connect()->table('registrations r')->join('events e', 'e.id = r.event_id')->where('e.community_id', $id)->countAllResults(),
            'total'     => (new EventModel())->where('community_id', $id)->countAllResults(),
            'others'    => (new CommunityModel())->where('id !=', $id)->orderBy('name')->findAll(3),
            'upcoming'  => (new EventModel())->detailed()->where('events.community_id', $id)->where('event_date >=', $now)->orderBy('event_date')->findAll(),
            'past'      => (new EventModel())->detailed()->where('events.community_id', $id)->where('event_date <', $now)->orderBy('event_date', 'DESC')->findAll(8),
        ]);
    }

    public function form(?int $id = null)
    {
        $community = null;
        if ($id !== null) {
            $community = (new CommunityModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();
        }

        return view('communities/form', ['community' => $community]);
    }

    public function save(?int $id = null)
    {
        $model = new CommunityModel();
        if ($id !== null && ! $model->find($id)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'id'          => 'permit_empty|is_natural_no_zero',
            'name'        => ['label' => 'Nama komunitas', 'rules' => 'required|min_length[3]|max_length[100]|is_unique[communities.name,id,{id}]'],
            'description' => ['label' => 'Deskripsi', 'rules' => 'required|max_length[2000]'],
        ];
        $input       = $this->request->getPost(['name', 'description']);
        $input['id'] = $id;

        if (! $this->validateData($input, $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        unset($input['id']);
        $id ? $model->update($id, $input) : $model->insert($input);

        return redirect()->to('/communities')->with('success', 'Komunitas disimpan.');
    }

    public function delete(int $id)
    {
        if ((new EventModel())->where('community_id', $id)->countAllResults() > 0) {
            return redirect()->to('/communities')->with('error', 'Komunitas masih punya event. Hapus atau pindahkan event-nya dulu.');
        }
        (new CommunityModel())->delete($id);

        return redirect()->to('/communities')->with('success', 'Komunitas dihapus.');
    }
}
