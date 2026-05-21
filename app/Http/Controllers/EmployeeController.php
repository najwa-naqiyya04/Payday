<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeRequest;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class EmployeeController extends Controller
{
    public function index() {
        //mengambil data karyawan melalui model
        $employees = Employee::all();
        return view('employee.index',compact('employees'));
    }
    public function create() {
        return view('employee.create');
    }

    public function store(EmployeeRequest $request) {

        Employee::create($request->validated());
        return redirect()->route('karyawan.index')->with('sucses', 'karyawan berhasil ditambahkan');
    }

    public function edit($id) {
        //mencari data karyawan bedasarkan id
        $employee = Employee::findOrfail($id);
        return view('employee.edit', compact('employee'));
    }

    public function update(EmployeeRequest $request, $id) {
        $employee = Employee::findOrFail($id);
        $employee->update($request->validated());

        return redirect()->route('karyawan.index')->with('success', 'data berhasil di simpan');
    }

    public function destroy($id) {
        //mengambil data yg mau di hapus bedasarkan id
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect()->route('karyawan.index')->with('success', 'berhasil menghapus data');
    }
}
