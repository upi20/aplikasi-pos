<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Admin\Industry\IndustryController as IndustryIndustryController;
use App\Models\Tracker;
use App\Http\Controllers\Controller;
use App\Models\Industry\Industry;
use Illuminate\Http\Request;

class IndustryController extends Controller
{
	public function index(Request $request)
	{
		Tracker::hit();

		$setting = (new IndustryIndustryController())->getSetting();
		$industries = Industry::getFeViewData();
		$page_attr = [
			'title' => $setting->title,
			'navigation' => 'industry',
		];

		$data = compact(
			'page_attr',
			'setting',
			'industries',
		);
		$data['compact'] = $data;
		return view('pages.frontend.industry.index', $data);
	}
}
