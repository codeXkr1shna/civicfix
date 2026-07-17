<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Employee;

class EmployeeController extends Controller
{
    public function store(Request $request){

    // $request->all()->except('token');
       $data = [
       'name' => $request->name,
       'phone' =>$request->phone,
       'salary' => $request->salary,
       ];
       dd($data);
       Employee::create($data);
       
    }
}
