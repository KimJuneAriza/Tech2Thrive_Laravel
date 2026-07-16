@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<section class="dashboard-section">

    <div class="container">

        <!-- Welcome Banner -->
        <div class="dashboard-banner mb-4">

            <div>

                <h2 class="fw-bold mb-2">
                    Welcome back, {{ auth()->user()->name }}
                </h2>

                <p class="text-muted mb-0">
                    Glad to see you again. Here's an overview of your Tech2Thrive account.
                </p>

            </div>

        </div>

        <div class="row g-4">

            <!-- Profile Card -->
            <div class="col-lg-4">

                <div class="dashboard-card text-center">

                    <div class="profile-avatar">

                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                    </div>

                    <h4 class="mt-3">
                        {{ auth()->user()->name }}
                    </h4>

                    <p class="text-muted">
                        {{ auth()->user()->email }}
                    </p>

                    <hr>

                    <button class="btn btn-primary w-100">
                        Edit Profile
                    </button>

                </div>

            </div>

            <!-- Statistics -->
            <div class="col-lg-8">

                <div class="row g-4">

                    <div class="col-md-4">

                        <div class="stat-card">

                            <h3>0</h3>

                            <p>Courses</p>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="stat-card">

                            <h3>0</h3>

                            <p>Certificates</p>

                        </div>

                    </div>

                    <div class="col-md-4">

                        <div class="stat-card">

                            <h3>0%</h3>

                            <p>Progress</p>

                        </div>

                    </div>

                </div>

                <!-- Quick Actions -->

                <div class="dashboard-card mt-4">

                    <h4 class="mb-4">
                        Quick Actions
                    </h4>

                    <div class="row g-3">

                        <div class="col-md-6">

                            <button class="btn btn-outline-primary w-100 py-3">

                                📚 Browse Courses

                            </button>

                        </div>

                        <div class="col-md-6">

                            <button class="btn btn-outline-success w-100 py-3">

                                🤖 AI Assistant

                            </button>

                        </div>

                        <div class="col-md-6">

                            <button class="btn btn-outline-warning w-100 py-3">

                                🏆 My Certificates

                            </button>

                        </div>

                        <div class="col-md-6">

                            <button class="btn btn-outline-secondary w-100 py-3">

                                ⚙️ Settings

                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection