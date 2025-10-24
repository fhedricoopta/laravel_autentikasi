<x-app-layout>
    <div class="row justify-content-center align-items-center min-vh-75">
        <div class="col-12 col-md-10 col-lg-8 text-center">
            
            <!-- Welcome Badge -->
            <span class="badge badge-eric rounded-pill px-4 py-2 mb-4 fs-6">
                Secure Authentication
            </span>

            <!-- Main Heading -->
            <h1 class="display-4 fw-bold text-dark-custom mb-4">
                Welcome to
                <span class="text-navy d-block">EricWeb</span>
            </h1>

            <!-- Subtitle -->
            <p class="lead text-muted-custom mb-5 fs-5">
                Experience to store your personal data safely and reliably. 
                Secure, fast, and beautifully simple.
            </p>

            @auth
                <!-- Logged In State -->
                <div class="eric-card p-5 mx-auto" style="max-width: 450px;">
                    <div class="feature-icon mx-auto">
                        <span class="text-navy">🎉</span>
                    </div>
                    <h3 class="fw-bold text-dark-custom mb-3">Welcome Back!</h3>
                    <p class="text-muted-custom mb-4 fs-6">You're successfully signed in as <strong class="text-navy">{{ Auth::user()->name }}</strong></p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('dashboard') }}" class="btn-eric btn-lg py-3">
                            📊 Go to Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-secondary btn-lg py-3">
                                🔄 Switch Account
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <!-- Guest State -->
                <div class="eric-card p-5 mx-auto" style="max-width: 450px;">
                    <h3 class="fw-bold text-dark-custom mb-4">Begin Your Journey</h3>
                    <p class="text-muted-custom mb-4 fs-6">Join EricWeb today and experience elegant authentication</p>
                    
                    <div class="d-grid gap-3">
                        <a href="{{ route('register') }}" class="btn-eric btn-lg py-3 fs-6">
                            🚀 Create Account
                        </a>
                        <a href="{{ route('login') }}" class="btn-gold btn-lg py-3 fs-6">
                            🔑 Sign In
                        </a>
                    </div>

                    <!-- Features -->
                    <div class="row mt-5 pt-4 border-top border-gold">
                        <div class="col-4">
                            <div class="feature-icon" style="width: 60px; height: 60px;">
                                ⚡
                            </div>
                            <div class="text-dark-custom small fw-medium">Lightning Fast</div>
                        </div>
                        <div class="col-4">
                            <div class="feature-icon" style="width: 60px; height: 60px;">
                                🔒
                            </div>
                            <div class="text-dark-custom small fw-medium">Bank-Level Security</div>
                        </div>
                        <div class="col-4">
                            <div class="feature-icon" style="width: 60px; height: 60px;">
                                🎨
                            </div>
                            <div class="text-dark-custom small fw-medium">Simple</div>
                        </div>
                    </div>
                </div>
            @endauth

            <!-- Stats -->
            <div class="row mt-5 g-4 justify-content-center">
                <div class="col-6 col-md-3">
                    <div class="eric-card p-4 text-center">
                        <div class="text-navy fw-bold display-6 mb-2">99.9%</div>
                        <div class="text-muted-custom small fw-medium">Uptime Guarantee</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="eric-card p-4 text-center">
                        <div class="text-navy fw-bold display-6 mb-2">1++</div>
                        <div class="text-muted-custom small fw-medium">User</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="eric-card p-4 text-center gold-gradient text-white">
                        <div class="fw-bold display-6 mb-2">⚡</div>
                        <div class="small fw-medium">Instant Setup</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="eric-card p-4 text-center navy-gradient text-white">
                        <div class="fw-bold display-6 mb-2">🔒</div>
                        <div class="small fw-medium">Secure</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>