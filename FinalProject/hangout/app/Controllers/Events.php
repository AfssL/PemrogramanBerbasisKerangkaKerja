<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\CommunityModel;
use App\Models\EventModel;
use App\Models\RegistrationModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Events extends BaseController
{
    public function index()
    {
        $q        = trim((string) $this->request->getGet('q'));
        $category = (int) $this->request->getGet('category');
        $time     = (string) $this->request->getGet('time');

        $model = (new EventModel())->detailed();

        if ($q !== '') {
            $model->groupStart()->like('events.title', $q)->orLike('events.location', $q)->orLike('communities.name', $q)->groupEnd();
        }
        if ($category) {
            $model->where('events.category_id', $category);
        }
        if ($time === 'upcoming') {
            $model->where('event_date >=', date('Y-m-d H:i:s'));
        } elseif ($time === 'past') {
            $model->where('event_date <', date('Y-m-d H:i:s'));
        }

        return view('events/index', [
            'events'     => $model->orderBy('event_date', 'DESC')->paginate(9),
            'pager'      => $model->pager,
            'categories' => (new CategoryModel())->orderBy('name')->findAll(),
            'q'          => $q,
            'category'   => $category,
            'time'       => $time,
        ]);
    }

    public function show(int $id)
    {
        $event = (new EventModel())->detailed()->where('events.id', $id)->first() ?? throw PageNotFoundException::forPageNotFound();
        $registrations = new RegistrationModel();

        return view('events/show', [
            'event'        => $event,
            'mine'         => session('user_id') ? $registrations->where(['event_id' => $id, 'user_id' => session('user_id')])->first() : null,
            'participants' => session('role') === 'admin' ? (new RegistrationModel())->participants($id) : [],
            'started'      => strtotime($event['event_date']) <= time(),
        ]);
    }

    public function form(?int $id = null)
    {
        $event = null;
        if ($id !== null) {
            $event = (new EventModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();
        }

        return view('events/form', [
            'event'       => $event,
            'categories'  => (new CategoryModel())->orderBy('name')->findAll(),
            'communities' => (new CommunityModel())->orderBy('name')->findAll(),
        ]);
    }

    public function save(?int $id = null)
    {
        $model = new EventModel();
        if ($id !== null && ! $model->find($id)) {
            throw PageNotFoundException::forPageNotFound();
        }

        // Kuota tidak boleh lebih kecil dari jumlah peserta yang sudah daftar.
        $registered = $id ? (new RegistrationModel())->where('event_id', $id)->countAllResults() : 0;
        $minQuota   = max(1, $registered);

        $rules = [
            'title'        => ['label' => 'Judul', 'rules' => 'required|min_length[5]|max_length[150]'],
            'community_id' => ['label' => 'Komunitas', 'rules' => 'required|is_natural_no_zero|is_not_unique[communities.id]'],
            'category_id'  => ['label' => 'Kategori', 'rules' => 'required|is_natural_no_zero|is_not_unique[categories.id]'],
            'location'     => ['label' => 'Lokasi', 'rules' => 'required|max_length[150]'],
            'event_date'   => ['label' => 'Jadwal', 'rules' => 'required|valid_date[Y-m-d\TH:i]'],
            'quota'        => ['label' => 'Kuota', 'rules' => "required|is_natural_no_zero|greater_than_equal_to[$minQuota]|less_than_equal_to[100000]"],
            'description'  => ['label' => 'Deskripsi', 'rules' => 'required|max_length[5000]'],
        ];

        $file      = $this->request->getFile('poster');
        $hasPoster = $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;
        if ($hasPoster) {
            $rules['poster'] = ['label' => 'Poster', 'rules' => 'uploaded[poster]|is_image[poster]|mime_in[poster,image/jpeg,image/png,image/webp]|ext_in[poster,jpg,jpeg,png,webp]|max_size[poster,2048]'];
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data               = $this->validator->getValidated();
        $data['event_date'] = str_replace('T', ' ', $data['event_date']) . ':00';

        unset($data['poster']);
        $old = $id ? ($model->find($id)['poster'] ?? null) : null;

        if ($hasPoster) {
            $data['poster'] = $file->getRandomName();
            $file->move(FCPATH . 'uploads/posters', $data['poster']);
        } elseif ($this->request->getPost('remove_poster')) {
            $data['poster'] = null;
        }

        $id ? $model->update($id, $data) : $model->insert($data);

        if (array_key_exists('poster', $data)) {
            $this->removePoster($old);
        }

        return redirect()->to('/events')->with('success', 'Event disimpan.');
    }

    public function delete(int $id)
    {
        $model = new EventModel();
        $event = $model->find($id);
        $model->delete($id);
        $this->removePoster($event['poster'] ?? null);

        return redirect()->to('/events')->with('success', 'Event dihapus.');
    }

    private function removePoster(?string $name): void
    {
        $path = FCPATH . 'uploads/posters/' . basename((string) $name);
        if ($name && is_file($path)) {
            unlink($path);
        }
    }
}
