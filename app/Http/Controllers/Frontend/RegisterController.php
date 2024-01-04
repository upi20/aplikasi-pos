<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Admin\Register\RegisterController as RegisterRegisterController;
use App\Models\Tracker;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
	public function index(Request $request)
	{
		Tracker::hit();
		$setting = (new RegisterRegisterController())->getSetting();
		$page_attr = [
			'title' => $setting->title,
			'navigation' => 'register',
		];

		$data = compact(
			'page_attr',
			'setting',
		);
		$data['compact'] = $data;
		return view('pages.frontend.register.index', $data);
	}
}
