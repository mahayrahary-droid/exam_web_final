<?php

namespace App\Controllers\Operator;

use App\Controllers\BaseController;
use App\Models\PrefixModel;

class Prefixes extends BaseController
{
    public function index()
    {
        $model = new PrefixModel();
        $data['prefixes'] = $model->orderBy('type')->orderBy('code')->findAll();
        $data['title'] = 'Gestion des préfixes';

        return view('operator/prefixes', $data);
    }

    public function create()
    {
        $rules = [
            'code' => 'required|exact_length[3]|is_unique[prefixes.code]',
            'label' => 'required|max_length[255]',
            'type' => 'required|in_list[own,other]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $model = new PrefixModel();
        $model->save([
            'code' => $this->request->getPost('code'),
            'label' => $this->request->getPost('label'),
            'type' => $this->request->getPost('type'),
        ]);

        return redirect()->back()->with('success', 'Préfixe créé');
    }

    public function edit(int $id)
    {
        $model = new PrefixModel();
        $prefix = $model->find($id);

        $rules = [
            'label' => 'required|max_length[255]',
            'type' => 'required|in_list[own,other]',
        ];

        if ($this->request->getPost('code') !== $prefix->code) {
            $rules['code'] = 'required|exact_length[3]|is_unique[prefixes.code,id,' . $id . ']';
        } else {
            $rules['code'] = 'required|exact_length[3]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'code'  => $this->request->getPost('code'),
            'label' => $this->request->getPost('label'),
            'type'  => $this->request->getPost('type'),
        ]);

        return redirect()->back()->with('success', 'Préfixe mis à jour');
    }

    public function toggle(int $id)
    {
        $model = new PrefixModel();
        $prefix = $model->find($id);

        $model->update($id, [
            'is_active' => $prefix->is_active ? 0 : 1,
        ]);

        return redirect()->back()->with('success', 'Statut changé');
    }

    public function delete(int $id)
    {
        $model = new PrefixModel();
        $model->delete($id);

        return redirect()->back()->with('success', 'Préfixe supprimé');
    }
}
