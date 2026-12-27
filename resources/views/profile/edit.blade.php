{{-- halaman profil + form ganti password, dipakai semua role --}}
<x-layouts.app title="Profil">

    <h2 class="text-2xl font-bold text-slate-800 mb-6">Profil Saya</h2>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- info akun (hanya ditampilkan) --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200 h-fit">
            <div class="card-body p-6">
                <div class="flex items-center gap-4 mb-4">
                    <div class="w-14 h-14 rounded-full bg-primary text-primary-content flex items-center justify-center text-xl font-bold">
                        {{ strtoupper(substr($user->nama, 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-bold text-slate-800">{{ $user->nama }}</p>
                        <span class="badge badge-outline capitalize">{{ $user->role }}</span>
                    </div>
                </div>

                <div class="text-sm space-y-2">
                    <div>
                        <p class="text-slate-500">Email</p>
                        <p class="font-medium text-slate-800 break-all">{{ $user->email }}</p>
                    </div>
                    @if ($user->role === 'pasien')
                    <div>
                        <p class="text-slate-500">No. Rekam Medis</p>
                        <p class="font-medium text-slate-800">{{ $user->no_rm ?? '-' }}</p>
                    </div>
                    @endif
                    @if ($user->role === 'dokter')
                    <div>
                        <p class="text-slate-500">Poli</p>
                        <p class="font-medium text-slate-800">{{ $user->poli->nama_poli ?? '-' }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- form ganti password --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200 lg:col-span-2">
            <div class="card-body p-6 md:p-8">
                <h3 class="text-lg font-bold text-slate-800">Ganti Password</h3>
                <p class="text-sm text-slate-500 mb-6">Gunakan minimal 8 karakter dan berbeda dari password lama.</p>

                {{-- novalidate: matikan validasi browser biar pesan error dari server yang tampil --}}
                <form action="{{ route('profile.password.update') }}" method="POST" novalidate>
                    @csrf
                    @method('PUT') {{-- form HTML cuma GET/POST, jadi PUT disimulasikan --}}

                    @php
                        // 3 kolom yang diminta soal, ditulis sekali lalu di-loop
                        $fields = [
                            'current_password' => ['label' => 'Password Lama', 'autocomplete' => 'current-password'],
                            'password' => ['label' => 'Password Baru', 'autocomplete' => 'new-password'],
                            'password_confirmation' => ['label' => 'Konfirmasi Password Baru', 'autocomplete' => 'new-password'],
                        ];
                    @endphp

                    @foreach ($fields as $name => $field)
                    <div class="mb-5">
                        <label for="{{ $name }}" class="block text-sm font-semibold text-slate-700 mb-1">
                            {{ $field['label'] }} <span class="text-red-500">*</span>
                        </label>
                        {{-- input + ikon mata buat lihat password, sama seperti di form login --}}
                        <div class="flex items-center gap-3 px-4 py-2 border-2 rounded-lg focus-within:border-primary
                                    @error($name) border-red-500 @enderror">
                            <input type="password" id="{{ $name }}" name="{{ $name }}"
                                autocomplete="{{ $field['autocomplete'] }}" required
                                class="grow bg-transparent focus:outline-none">
                            <i class="fas fa-eye text-slate-400 cursor-pointer" id="toggle_{{ $name }}"
                                onclick="togglePassword('{{ $name }}', 'toggle_{{ $name }}')"></i>
                        </div>
                        {{-- pesan error tampil tepat di bawah kolom yang salah --}}
                        @error($name)
                        <p id="{{ $name }}-error" class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    @endforeach

                    <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-primary hover:bg-primary/90 text-white font-semibold text-sm transition">
                        <i class="fas fa-key mr-1"></i>
                        Simpan Password
                    </button>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // tampilkan/sembunyikan password: ubah type input password <-> text dan ganti ikon mata (sama seperti di login)
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
    @endpush

</x-layouts.app>
