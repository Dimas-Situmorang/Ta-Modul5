<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(){

        return view('students.index');
    }
    public function login(){
        return view('students.login');
    }
    public function register(){
        return view('students.register');
    }
    public function pencegahan(){
        return view('students.pencegahan');
    }
    public function dashboard(){
        return view('students.dashboard');
    }
}

