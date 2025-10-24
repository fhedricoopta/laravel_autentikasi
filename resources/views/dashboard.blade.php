<x-app-layout>
    <div class="row justify-content-center align-items-center min-vh-75">
        <div class="col-12 col-md-10 col-lg-8 text-center">
            
            <!-- Welcome Badge -->
            <span class="badge badge-eric rounded-pill px-4 py-2 mb-4 fs-6">
                ✨ Premium User Dashboard
            </span>

            <!-- Profile Picture - Lebih Besar -->
            <div class="profile-container mb-4" id="profileContainer">
                @if(Auth::user()->foto_profil)
                    <img src="{{ Storage::url(Auth::user()->foto_profil) }}" 
                         class="profile-avatar rounded-circle border border-4 border-gold shadow-lg"
                         alt="{{ Auth::user()->name }}"
                         id="profileImage">
                @endif
                <div class="profile-initial rounded-circle border border-4 border-gold shadow-lg navy-gradient d-flex align-items-center justify-content-center {{ Auth::user()->foto_profil ? 'd-none' : '' }}"
                     id="profileInitial">
                    <span class="text-white fw-bold display-4">{{ substr(Auth::user()->name, 0, 1) }}</span>
                </div>
                <div class="click-hint mt-3">
                    <small class="text-gold">👆 Click profile to toggle view</small>
                </div>
            </div>

            <!-- Main Heading -->
            <h1 class="display-4 fw-bold text-dark-custom mb-4">
                Welcome to
                <span class="text-navy d-block">EricWeb Dashboard</span>
            </h1>

            <!-- Subtitle -->
            <p class="lead text-muted-custom mb-5 fs-5">
                Hello, <strong class="text-navy">{{ Auth::user()->name }}</strong>! 
                You're successfully signed in to your premium account.
            </p>

            <!-- Profile Information Card -->
            <div class="eric-card p-5 mx-auto" style="max-width: 700px;">
                <h3 class="fw-bold text-dark-custom mb-4">
                    <span class="text-gold">👤</span> Profile Information
                </h3>
                
                <div class="row g-3 text-start">
                    <div class="col-12 col-md-6">
                        <div class="d-flex justify-content-between align-items-center py-3 border-bottom border-light">
                            <span class="text-muted-custom">Student ID</span>
                            <span class="fw-bold text-dark-custom fs-5">{{ Auth::user()->nim }}</span>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="d-flex justify-content-between align-items-center py-3 border-bottom border-light">
                            <span class="text-muted-custom">Full Name</span>
                            <span class="fw-bold text-dark-custom fs-5">{{ Auth::user()->name }}</span>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="d-flex justify-content-between align-items-center py-3 border-bottom border-light">
                            <span class="text-muted-custom">Place of Birth</span>
                            <span class="fw-bold text-dark-custom fs-5">{{ Auth::user()->tempat_lahir }}</span>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="d-flex justify-content-between align-items-center py-3 border-bottom border-light">
                            <span class="text-muted-custom">Date of Birth</span>
                            <span class="fw-bold text-dark-custom fs-5">
                                {{ \Carbon\Carbon::parse(Auth::user()->tanggal_lahir)->format('F j, Y') }}
                            </span>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center py-3">
                            <span class="text-muted-custom">Email Address</span>
                            <span class="fw-bold text-dark-custom fs-5">{{ Auth::user()->email }}</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="row mt-5 g-3">
                    <div class="col-6">
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary w-100 py-3 fs-5">
                            🏠 Back to Home
                        </a>
                    </div>
                    <div class="col-6">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-eric w-100 py-3 fs-5">
                                🔄 Switch Account
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <style>
    .profile-container {
        display: inline-block;
        cursor: pointer;
        position: relative;
    }

    /* Foto Profil Lebih Besar */
    .profile-avatar {
        width: 180px;  /* Diperbesar dari 120px */
        height: 180px; /* Diperbesar dari 120px */
        object-fit: cover;
        transition: all 0.3s ease;
    }

    .profile-initial {
        width: 180px;  /* Diperbesar dari 120px */
        height: 180px; /* Diperbesar dari 120px */
        transition: all 0.3s ease;
    }

    .profile-container:hover .profile-avatar,
    .profile-container:hover .profile-initial {
        transform: scale(1.08); /* Sedikit lebih besar saat hover */
    }

    .click-hint {
        transition: all 0.3s ease;
        margin-top: 1rem;
    }

    .profile-container:hover .click-hint {
        transform: translateY(-3px);
    }

    /* Badge yang lebih proporsional dengan foto besar */
    .profile-badge {
        position: absolute;
        bottom: 15px;
        right: 15px;
        background: var(--soft-gold);
        border: 3px solid white;
        border-radius: 50%;
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    /* Ensure existing EricWeb styles are applied */
    .badge-eric {
        background: var(--light-gold);
        color: var(--navy-blue);
        border: 1px solid var(--soft-gold);
        font-weight: 500;
    }

    .gold-gradient {
        background: linear-gradient(135deg, var(--soft-gold) 0%, #d4b985 100%);
    }

    .navy-gradient {
        background: linear-gradient(135deg, var(--navy-blue) 0%, #1a237e 100%);
    }

    .border-gold {
        border-color: var(--soft-gold) !important;
    }

    .text-gold {
        color: var(--soft-gold) !important;
    }

    .text-navy {
        color: var(--navy-blue) !important;
    }

    .text-dark-custom {
        color: var(--dark-text) !important;
    }

    .text-muted-custom {
        color: #64748b !important;
    }

    .eric-card {
        background: white;
        border-radius: 20px; /* Sedikit lebih rounded */
        box-shadow: 0 8px 30px rgba(10, 17, 114, 0.12); /* Shadow lebih soft */
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .eric-card:hover {
        transform: translateY(-8px); /* Lift effect lebih terasa */
        box-shadow: 0 15px 40px rgba(10, 17, 114, 0.15);
    }

    .btn-eric {
        background: var(--navy-blue);
        color: white;
        border: none;
        padding: 15px 30px; /* Tombol sedikit lebih besar */
        border-radius: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
        font-size: 1.1rem;
    }

    .btn-eric:hover {
        background: #081055;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(10, 17, 114, 0.4);
        color: white;
    }

    /* Responsive adjustments untuk foto besar */
    @media (max-width: 768px) {
        .profile-avatar {
            width: 150px;
            height: 150px;
        }
        
        .profile-initial {
            width: 150px;
            height: 150px;
        }
        
        .eric-card {
            margin: 0 1rem;
        }
    }

    @media (max-width: 576px) {
        .profile-avatar {
            width: 130px;
            height: 130px;
        }
        
        .profile-initial {
            width: 130px;
            height: 130px;
        }
    }
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const profileContainer = document.getElementById('profileContainer');
        const profileImage = document.getElementById('profileImage');
        const profileInitial = document.getElementById('profileInitial');

        if (profileContainer && profileImage && profileInitial) {
            profileContainer.addEventListener('click', function() {
                // Toggle between image and initial
                if (profileImage.style.display !== 'none') {
                    profileImage.style.display = 'none';
                    profileInitial.classList.remove('d-none');
                } else {
                    profileImage.style.display = 'block';
                    profileInitial.classList.add('d-none');
                }
            });
        }

        // Add loading animation dengan delay untuk emphasis
        const card = document.querySelector('.eric-card');
        if (card) {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            
            setTimeout(() => {
                card.style.transition = 'all 0.6s ease';
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, 500);
        }

        // Add subtle pulse animation to profile on load
        const profile = document.querySelector('.profile-container');
        if (profile) {
            setTimeout(() => {
                profile.style.transform = 'scale(1.02)';
                setTimeout(() => {
                    profile.style.transition = 'transform 0.3s ease';
                    profile.style.transform = 'scale(1)';
                }, 300);
            }, 800);
        }
    });
    </script>
</x-app-layout>