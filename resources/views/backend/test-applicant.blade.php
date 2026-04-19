@extends('layouts.main')

@section('title', 'Test Applicant')

@section('content')
    <div class="main-content page-dashboard-marketing">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">Marketing Dashboard</h1>
            <nav class="breadcrumb">
                <a href="#" class="breadcrumb-item">Home</a>
                <a href="#" class="breadcrumb-item">Dashboards</a>
                <span class="breadcrumb-item active">Marketing</span>
            </nav>
        </div>

        <!-- Stats Row -->
        <div class="dashboard-grid dashboard-grid-4">
            <!-- Active Campaigns -->
            <div class="card widget-stat">
                <div class="widget-stat-header">
                    <div>
                        <div class="widget-stat-value">12</div>
                        <div class="widget-stat-label">Active Campaigns</div>
                    </div>
                    <div class="widget-stat-icon primary">
                        <i class="bi bi-megaphone"></i>
                    </div>
                </div>
                <div class="widget-stat-change positive">
                    <i class="bi bi-arrow-up"></i> 3 new this month
                </div>
            </div>

            <!-- Email Open Rate -->
            <div class="card widget-stat">
                <div class="widget-stat-header">
                    <div>
                        <div class="widget-stat-value">24.8%</div>
                        <div class="widget-stat-label">Email Open Rate</div>
                    </div>
                    <div class="widget-stat-icon success">
                        <i class="bi bi-envelope-check"></i>
                    </div>
                </div>
                <div class="widget-stat-change positive">
                    <i class="bi bi-arrow-up"></i> 2.3% vs last month
                </div>
            </div>

            <!-- Click-through Rate -->
            <div class="card widget-stat">
                <div class="widget-stat-header">
                    <div>
                        <div class="widget-stat-value">4.2%</div>
                        <div class="widget-stat-label">Click-through Rate</div>
                    </div>
                    <div class="widget-stat-icon warning">
                        <i class="bi bi-cursor"></i>
                    </div>
                </div>
                <div class="widget-stat-change negative">
                    <i class="bi bi-arrow-down"></i> 0.5% vs last month
                </div>
            </div>

            <!-- Marketing ROI -->
            <div class="card widget-stat">
                <div class="widget-stat-header">
                    <div>
                        <div class="widget-stat-value">287%</div>
                        <div class="widget-stat-label">Marketing ROI</div>
                    </div>
                    <div class="widget-stat-icon info">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                </div>
                <div class="widget-stat-change positive">
                    <i class="bi bi-arrow-up"></i> 18% vs last month
                </div>
            </div>
        </div>


    </div>

@endsection

