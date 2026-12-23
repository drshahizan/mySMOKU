<x-default-layout>
    <style>
        .account-settings {
            --account-purple: #50177c;
            max-width: 1200px;
            margin: 0 auto;
        }
        .account-settings .account-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }
        .account-settings .account-card {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            min-width: 0;
            padding: clamp(1.25rem, 2vw, 2.25rem);
            background: #fff;
            border: 1px solid #e7e3ed;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(56, 19, 86, .05);
        }
        .account-settings .account-heading {
            display: flex;
            align-items: center;
            gap: .85rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid #eeeaf3;
            margin: 0;
        }
        .account-settings .account-heading i {
            padding: .8rem;
            border-radius: 10px;
            background: #f3edfa;
            color: var(--account-purple);
            font-size: 1.35rem;
        }
        .account-settings .photo-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 1.75rem;
            padding: .5rem;
        }
        .account-settings .image-input-wrapper {
            background-position: center;
            background-size: cover;
            border-radius: 50%;
        }
        .account-settings .field-label {
            display: block;
            margin-bottom: .55rem;
            font-weight: 600;
        }
        .account-settings .form-control:focus {
            border-color: #8152a5;
            box-shadow: 0 0 0 3px #f3edfa;
        }
        .account-settings .password-hint {
            background: #f6f2fb;
            color: #514361;
            padding: .9rem 1rem;
            border-radius: 8px;
            margin: .75rem 0 0;
        }
        .account-settings .save-account {
            background: var(--account-purple);
            color: white;
            margin-top: auto;
            align-self: flex-end;
        }
        .account-settings .save-account:hover { background: #381054; color: white; }
        .account-settings button:focus-visible { outline: 3px solid #9966bd; outline-offset: 2px; }
        @media (max-width: 991px) {
            .account-settings .account-grid { grid-template-columns: minmax(0, 1fr); }
        }
        @media (max-width: 575px) {
            .account-settings .save-account { width: 100%; }
        }
    </style>

    <div class="account-settings">
        <h1 class="fs-3 fw-bold mb-1">Tetapan Akaun</h1>
        <nav aria-label="Lokasi halaman" class="fs-7">
            <a href="{{ route('dashboard') }}">Laman Utama</a>
            <span class="mx-2" aria-hidden="true">/</span>
            <span aria-current="page">Tetapan Akaun</span>
        </nav>

        @if ($errors->any())
            <div class="alert alert-danger mt-5" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="account-grid">
            <form class="account-card" action="{{ route('simpan.profil') }}" method="POST" enctype="multipart/form-data" aria-labelledby="profile-heading">
                @csrf
                <h2 class="account-heading fs-3" id="profile-heading">
                    <i class="bi bi-person" aria-hidden="true"></i> Profil
                </h2>
                <div class="photo-row">
                    <div class="image-input image-input-outline image-input-circle" data-kt-image-input="true">
                        @if(Auth::user()->profile_photo_path !== null)
                            <div class="image-input-wrapper w-100px h-100px" style="background-image: url('/assets/profile_photo_path/{{Auth::user()->profile_photo_path}}')"></div>
                        @else
                            <div class="image-input-wrapper w-100px h-100px" style="background-image: url('{{ asset('assets/media/auth/default.png') }}')"></div>
                        @endif
                        <label class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="change" data-bs-toggle="tooltip" title="Kemas kini gambar">
                            <i class="ki-duotone ki-pencil fs-7">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            <input id="account-photo" type="file" aria-label="Gambar profil" name="profile_photo_path" accept=".png, .jpg, .jpeg" />
                            <input type="hidden" name="avatar_remove" />
                        </label>
                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="cancel" data-bs-toggle="tooltip" title="Batal gambar">
                            <i class="ki-duotone ki-cross fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                        </span>
                        <span class="btn btn-icon btn-circle btn-active-color-primary w-25px h-25px bg-body shadow" data-kt-image-input-action="remove" data-bs-toggle="tooltip" title="Padam gambar">
                            <i class="ki-duotone ki-cross fs-2">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                        </span>
                    </div>
                    <div class="flex-grow-1" style="flex-basis: 12rem; color: #595268">
                        <label for="account-photo" class="field-label required text-dark">Gambar Profil</label>
                        <p class="mb-1">Pilih gambar setiap kali menyimpan profil.</p>
                        <span class="fs-7">PNG, JPG atau JPEG · Maksimum 2 MB</span>
                    </div>
                </div>
                <div>
                    <label class="field-label required" for="account-name">Nama</label>
                    <input class="form-control" type="text" id="account-name" name="nama" autocomplete="name" value="{{ old('nama', Auth::user()->nama) }}">
                </div>
                <div>
                    <label class="field-label required" for="account-email">E-mel</label>
                    <input class="form-control" type="email" id="account-email" name="email" autocomplete="email" value="{{ old('email', Auth::user()->email) }}">
                </div>
                <button type="submit" id="kt_ecommerce_customer_profile_submit" class="btn save-account">Simpan Profil</button>
            </form>

            <form class="account-card" action="{{ route('simpan.katalaluan') }}" method="POST" aria-labelledby="password-heading">
                @csrf
                <h2 class="account-heading fs-3" id="password-heading">
                    <i class="bi bi-lock" aria-hidden="true"></i> Tukar Kata Laluan
                </h2>
                @foreach (['password_old' => 'Kata Laluan Lama', 'password' => 'Kata Laluan Baharu', 'password_confirmation' => 'Pengesahan Kata Laluan Baharu'] as $field => $label)
                    <div @if ($field === 'password') data-kt-password-meter="true" @endif>
                        <label for="{{ $field }}" class="field-label required">{{ $label }}</label>
                        <div class="position-relative">
                            <input type="password" class="form-control pe-15" id="{{ $field }}" name="{{ $field }}"
                                   autocomplete="{{ $field === 'password_old' ? 'current-password' : 'new-password' }}"
                                   @if ($field === 'password') aria-describedby="password-hint" @endif>
                            <button type="button" class="btn btn-icon position-absolute top-50 end-0 translate-middle-y me-1"
                                    aria-controls="{{ $field }}" aria-label="Papar {{ strtolower($label) }}" aria-pressed="false">
                                <i class="bi bi-eye-slash fs-2" aria-hidden="true"></i>
                            </button>
                        </div>
                        @if ($field === 'password')
                            <div class="d-flex gap-2 mt-3" data-kt-password-meter-control="highlight">
                                @for ($i = 0; $i < 4; $i++)
                                    <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px"></div>
                                @endfor
                            </div>
                            <p class="password-hint" id="password-hint">Gunakan sekurang-kurangnya 12 aksara dengan gabungan huruf, nombor dan simbol.</p>
                        @endif
                    </div>
                @endforeach
                <button type="submit" id="kt_ecommerce_customer_profile_hantar" class="btn save-account">Tukar Kata Laluan</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script>
        document.querySelectorAll('.account-settings button[aria-controls]').forEach(button => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.getAttribute('aria-controls'));
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                button.setAttribute('aria-pressed', String(show));
                button.querySelector('i').className = show ? 'bi bi-eye fs-2' : 'bi bi-eye-slash fs-2';
            });
        });

        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berjaya!',
                text: @json(session('success')),
                confirmButtonText: 'OK'
            });
        @endif
    </script>
</x-default-layout>
