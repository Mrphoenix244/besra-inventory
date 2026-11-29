<?php

namespace App\Http\Controllers;

use App\Application\Services\UserService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request, UserService $service): View
    {
        return view('users.index', ['page'=>$service->page(trim((string)$request->query('search')), (int)$request->query('page',1))]);
    }
    public function create(): View { return view('users.form', ['record'=>[]]); }
    public function store(Request $request, UserService $service): RedirectResponse
    {
        $service->create($request->validate($this->rules()));
        return redirect()->route('users.index')->with('success','Pengguna berhasil ditambahkan.');
    }
    public function edit(int $id, UserService $service): View { return view('users.form',['record'=>$service->find($id)]); }
    public function update(int $id, Request $request, UserService $service): RedirectResponse
    {
        $service->update($id,$request->validate($this->rules($id)));
        return redirect()->route('users.index')->with('success','Pengguna berhasil diperbarui.');
    }
    public function destroy(int $id, Request $request, UserService $service): RedirectResponse
    {
        try { $service->delete($id,(int)$request->user()->id); return back()->with('success','Pengguna berhasil dihapus.'); }
        catch (\Throwable $e) { return back()->withErrors(['delete'=>$e->getMessage() ?: 'Pengguna tidak dapat dihapus karena sudah memiliki transaksi.']); }
    }
    private function rules(?int $id=null): array
    {
        return [
            'name'=>['required','string','max:150'],
            'email'=>['required','email','max:150',Rule::unique('users')->ignore($id)],
            'password'=>[$id ? 'nullable':'required','string','min:8','confirmed'],
            'role'=>['required',Rule::in(['admin','petugas','pimpinan'])],
            'is_active'=>['required','boolean'],
        ];
    }
}
