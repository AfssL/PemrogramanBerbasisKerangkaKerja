<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\EventModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Categories extends BaseController
{
    public function index()
    {
        $categories = (new CategoryModel())
            ->select('categories.*')
            ->select('(SELECT COUNT(*) FROM events e WHERE e.category_id = categories.id) AS events', false)
            ->orderBy('name')->findAll();

        return view('categories/index', ['categories' => $categories]);
    }

    public function form(?int $id = null)
    {
        $category = null;
        if ($id !== null) {
            $category = (new CategoryModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();
        }

        return view('categories/form', ['category' => $category]);
    }

    public function save(?int $id = null)
    {
        $model = new CategoryModel();
        if ($id !== null && ! $model->find($id)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'id'   => 'permit_empty|is_natural_no_zero',
            'name' => ['label' => 'Nama kategori', 'rules' => 'required|min_length[3]|max_length[80]|is_unique[categories.name,id,{id}]'],
        ];
        $input       = $this->request->getPost(['name']);
        $input['id'] = $id;

        if (! $this->validateData($input, $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        unset($input['id']);
        $id ? $model->update($id, $input) : $model->insert($input);

        return redirect()->to('/categories')->with('success', 'Kategori disimpan.');
    }

    public function delete(int $id)
    {
        if ((new EventModel())->where('category_id', $id)->countAllResults() > 0) {
            return redirect()->to('/categories')->with('error', 'Kategori masih dipakai event.');
        }
        (new CategoryModel())->delete($id);

        return redirect()->to('/categories')->with('success', 'Kategori dihapus.');
    }
}
