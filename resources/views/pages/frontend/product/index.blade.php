@extends('layouts.frontend.bootstrap5.master')
@section('content')
    {{-- hero --}}
    @if ($hero['visible'])
        @include('pages.frontend.product._hero', $hero)
    @endif

    {{-- Recruitment Process --}}
    @if ($recruitment_process->setting->visible)
        @include('pages.frontend.product._recruitment_process', [
            'recruitment_processs' => $recruitment_process->datas,
            'setting' => $recruitment_process->setting,
        ])
    @endif

    {{-- Methodology --}}
    @if ($methodology->setting->visible)
        @include('pages.frontend.product._methodology', [
            'methodologies' => $methodology->datas,
            'setting' => $methodology->setting,
        ])
    @endif

    {{-- Tools --}}
    @if ($tools->setting->visible)
        @include('pages.frontend.product._tools', [
            'tools' => $tools->datas,
            'setting' => $tools->setting,
        ])
    @endif

    {{-- hero --}}
    @if ($hero['visible'])
        @include('pages.frontend.product._hero_globe', $hero)
    @endif

    {{-- Contract Management --}}
    @if ($contract_management->setting->visible)
        @include('pages.frontend.product._contract_management', [
            'contract_management' => $contract_management->datas,
            'setting' => $contract_management->setting,
        ])
    @endif

    {{-- Available for --}}
    @if ($available_for->setting->visible)
        @include('pages.frontend.product._available_for', [
            'available_for' => $available_for->datas,
            'setting' => $available_for->setting,
        ])
    @endif

    {{-- Headcount Management --}}
    @if ($hc->setting->visible)
        @include('pages.frontend.product._hc', [
            'hc' => $hc->datas,
            'setting' => $hc->setting,
        ])
    @endif

    {{-- Payrol Management --}}
    @if ($payroll_management->setting->visible)
        @include('pages.frontend.product._payroll_management', [
            'payroll_management' => $payroll_management->datas,
            'setting' => $payroll_management->setting,
        ])
    @endif

    {{-- solution --}}
    @if ($solution->setting->visible)
        @include('pages.frontend.product._solution', [
            'solutions' => $solution->datas,
            'setting' => $solution->setting,
        ])
    @endif
@endsection

@section('javascript')
    <script>
        {
            const autoHeight = [
                '.methodology-product-card',
                '.methodology.service-card',
                '.tool-product-card',
                '.tool.service-card',
                '.hc-product-card',
                '.hc-head',
                '.hc.card.service-card',
            ];
            for (element of autoHeight) {
                let height = 0;
                $(element).each((i, e) => {
                    height = height < e.offsetHeight ? e.offsetHeight : height;
                })
                $(element).height(height);
            }
        }
    </script>
@endsection
