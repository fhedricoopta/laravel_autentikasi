<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>EricWeb - Elegant & Secure</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --navy-blue: #0A1172;
            --soft-gold: #C5A46D;
            --light-gold: #f4e8c7;
            --dark-text: #1e293b;
            --light-bg: #f8fafc;
        }
        
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: linear-gradient(135deg, var(--light-bg) 0%, #ffffff 100%);
            min-height: 100vh;
            color: var(--dark-text);
            line-height: 1.6;
        }
        
        .eric-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(10, 17, 114, 0.08);
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        
        .eric-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(10, 17, 114, 0.12);
        }
        
        .btn-eric {
            background: var(--navy-blue);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-eric:hover {
            background: #081055;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(10, 17, 114, 0.3);
            color: white;
        }
        
        .btn-gold {
            background: var(--soft-gold);
            color: var(--navy-blue);
            border: none;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-gold:hover {
            background: #b8945a;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(197, 164, 109, 0.3);
            color: var(--navy-blue);
        }
        
        .nav-eric {
            background: rgba(255,255,255,0.98);
            backdrop-filter: blur(10px);
            border-bottom: 2px solid var(--light-gold);
        }
        
        .text-navy {
            color: var(--navy-blue) !important;
        }
        
        .text-gold {
            color: var(--soft-gold) !important;
        }
        
        .bg-navy {
            background-color: var(--navy-blue) !important;
        }
        
        .bg-gold {
            background-color: var(--soft-gold) !important;
        }
        
        .bg-light-gold {
            background-color: var(--light-gold) !important;
        }
        
        .border-gold {
            border-color: var(--soft-gold) !important;
        }
        
        .badge-eric {
            background: var(--light-gold);
            color: var(--navy-blue);
            border: 1px solid var(--soft-gold);
            font-weight: 500;
        }
        
        .feature-icon {
            width: 70px;
            height: 70px;
            background: var(--light-gold);
            border: 2px solid var(--soft-gold);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: var(--navy-blue);
            margin: 0 auto 1rem;
            transition: all 0.3s ease;
        }
        
        .feature-icon:hover {
            transform: rotate(5deg) scale(1.1);
            background: var(--soft-gold);
            color: white;
        }
        
        .gold-gradient {
            background: linear-gradient(135deg, var(--soft-gold) 0%, #d4b985 100%);
        }
        
        .navy-gradient {
            background: linear-gradient(135deg, var(--navy-blue) 0%, #1a237e 100%);
        }
        
        /* Ensure text readability */
        .text-dark-custom {
            color: var(--dark-text) !important;
        }
        
        .text-muted-custom {
            color: #64748b !important;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg py-3 nav-eric">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('home') }}">
                <div class="navy-gradient rounded-2 d-flex align-items-center justify-content-center me-2" style="width: 45px; height: 45px;">
                    <span class="text-white fw-bold">E</span>
                </div>
                <span class="fs-4 text-navy">EricWeb</span>
            </a>

            <div class="d-flex align-items-center">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-dark-custom text-decoration-none me-4 fw-medium">
                        📊 Dashboard
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            🚪 Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-dark-custom text-decoration-none me-4 fw-medium">
                        🔑 Login
                    </a>
                    <a href="{{ route('register') }}" class="btn-eric">
                        🚀 Get Started
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow-1 py-5">
        <div class="container">
            {{ $slot }}
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-4 mt-5 bg-white border-top border-gold">
        <div class="container text-center">
            <div class="text-muted-custom">
                <strong class="text-navy">EricWeb</strong> - <span class="text-gold">Max secured</span>
                <div class="mt-2 small">
                    &copy; FHEDRICO OPTA SUSILO
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>