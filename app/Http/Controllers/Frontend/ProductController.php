<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Admin\Product\AvailableForController;
use App\Http\Controllers\Admin\Product\ContractManagementController;
use App\Http\Controllers\Admin\Product\HeadcountManagementController;
use App\Http\Controllers\Admin\Product\HeroController;
use App\Http\Controllers\Admin\Product\MethodologyController;
use App\Http\Controllers\Admin\Product\PayrollManagementController;
use App\Http\Controllers\Admin\Product\RecruitmentProcessController;
use App\Http\Controllers\Admin\Product\SolutionController;
use App\Http\Controllers\Admin\Product\ToolsController;
use App\Models\Product\AvailableFor;
use App\Models\Product\ContractManagement;
use App\Models\Product\HeadcountManagement;
use App\Models\Product\Methodology;
use App\Models\Product\PayrollManagement;
use App\Models\Product\RecruitmentProcess;
use App\Models\Product\Solution;
use App\Models\Product\Tools;
use App\Models\Tracker;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
	public function index(Request $request)
	{
		Tracker::hit();

		$page_attr = [
			'title' => 'Product',
			'navigation' => 'product',
		];
		// Hero =========================================================================
		$hero = (array)(new HeroController())->getSetting();

		// Recruitment Process ==========================================================
		$recruitment_process = (object)[
			'setting' => (new RecruitmentProcessController())->getSetting(),
			'datas' => RecruitmentProcess::getFeViewData(),
		];

		// Methodology ==================================================================
		$methodology = (object)[
			'setting' => (new MethodologyController())->getSetting(),
			'datas' => Methodology::getFeViewData(),
		];

		// Tools ========================================================================
		$tools = (object)[
			'setting' => (new ToolsController())->getSetting(),
			'datas' => Tools::getFeViewData(),
		];

		// Solution =====================================================================
		$solution = (object)[
			'setting' => (new SolutionController())->getSetting(),
			'datas' => Solution::getFeViewData(),
		];

		// Contract Management ==========================================================
		$contract_management = (object)[
			'setting' => (new ContractManagementController())->getSetting(),
			'datas' => ContractManagement::getFeViewData(),
		];

		// Available For ================================================================
		$available_for = (object)[
			'setting' => (new AvailableForController())->getSetting(),
			'datas' => AvailableFor::getFeViewData(),
		];

		// Headcount Management =========================================================
		$hc = (object)[
			'setting' => (new HeadcountManagementController())->getSetting(),
			'datas' => HeadcountManagement::getFeViewData(),
		];

		// Payroll Management ===========================================================
		$payroll_management = (object)[
			'setting' => (new PayrollManagementController())->getSetting(),
			'datas' => PayrollManagement::getFeViewData(),
		];

		$data = compact(
			'page_attr',
			'hero',
			'recruitment_process',
			'methodology',
			'tools',
			'contract_management',
			'available_for',
			'hc',
			'payroll_management',
			'solution',
		);
		$data['compact'] = $data;
		return view('pages.frontend.product.index', $data);
	}
}
