<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class TopController extends Controller
{
  //ゲストトップページ
  public function toppage()
  {
    return view('toppage');
  }

  //管理者ページ
  public function index()
  {
    return view('admin.index');
  }

  //ログイン後
  public function members_top()
  {
    return view('members.top');
  }
}
