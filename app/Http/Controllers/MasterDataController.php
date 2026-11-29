<?php

namespace App\Http\Controllers;

use App\Application\Services\MasterDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MasterDataController extends Controller
{
    public function index(string $resource, Request $request, MasterDataService $service): View
    {
        $meta = $this->meta($resource);
        $page = $service->page($resource, trim((string)$request->query('search')), (int)$request->query('page', 1));
        return view('master.index', compact('resource','meta','page'));
    }

    public function create(string $resource, MasterDataService $service): View
    {
        $meta = $this->meta($resource);
        $record = [];
        $options = $this->options($resource, $service);
        return view('master.form', compact('resource','meta','record','options'));
    }

    public function store(string $resource, Request $request, MasterDataService $service): RedirectResponse
    {
        $service->create($resource, $request->validate($this->rules($resource)));
        return redirect()->route('master.index', $resource)->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit(string $resource, int $id, MasterDataService $service): View
    {
        $meta = $this->meta($resource);
        $record = $service->find($resource, $id);
        $options = $this->options($resource, $service);
        return view('master.form', compact('resource','meta','record','options'));
    }

    public function update(string $resource, int $id, Request $request, MasterDataService $service): RedirectResponse
    {
        $service->update($resource, $id, $request->validate($this->rules($resource, $id)));
        return redirect()->route('master.index', $resource)->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(string $resource, int $id, MasterDataService $service): RedirectResponse
    {
        try {
            $service->delete($resource, $id);
            return back()->with('success', 'Data berhasil dihapus.');
        } catch (\Throwable) {
            return back()->withErrors(['delete' => 'Data tidak dapat dihapus karena sudah digunakan pada data lain.']);
        }
    }

    private function meta(string $resource): array
    {
        return match($resource) {
            'categories' => ['title'=>'Kategori','singular'=>'Kategori'],
            'units' => ['title'=>'Satuan','singular'=>'Satuan'],
            'suppliers' => ['title'=>'Pemasok','singular'=>'Pemasok'],
            'items' => ['title'=>'Barang','singular'=>'Barang'],
            default => abort(404),
        };
    }

    private function rules(string $resource, ?int $id = null): array
    {
        return match($resource) {
            'categories' => ['name'=>['required','string','max:100',Rule::unique('categories')->ignore($id)],'description'=>['nullable','string','max:1000']],
            'units' => ['name'=>['required','string','max:100',Rule::unique('units')->ignore($id)],'symbol'=>['required','string','max:20',Rule::unique('units')->ignore($id)]],
            'suppliers' => ['code'=>['required','string','max:30',Rule::unique('suppliers')->ignore($id)],'name'=>['required','string','max:150'],'address'=>['nullable','string','max:1000'],'phone'=>['nullable','string','max:30']],
            'items' => ['code'=>['required','string','max:30',Rule::unique('items')->ignore($id)],'name'=>['required','string','max:150'],'category_id'=>['required','exists:categories,id'],'unit_id'=>['required','exists:units,id'],'minimum_stock'=>['required','integer','min:0'],'is_active'=>['required','boolean'],'description'=>['nullable','string','max:1000']],
            default => abort(404),
        };
    }

    private function options(string $resource, MasterDataService $service): array
    {
        return $resource === 'items' ? ['categories'=>$service->options('categories'),'units'=>$service->options('units')] : [];
    }
}
