@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
    <div class="feed-header">
        <div style="display:flex;align-items:center;gap:16px;padding:12px 0">
            <button onclick="history.back()" style="background:none;border:none;color:var(--text);padding:6px;border-radius:50%;cursor:pointer">
                <i data-lucide="arrow-left" size="20"></i>
            </button>
            <span style="font-size:17px;font-weight:700">Edit Profil</span>
        </div>
    </div>

    <div style="padding:20px 16px;max-width:500px">
        @if(session('success'))
            <div style="background:rgba(52,211,153,0.1);border:1px solid rgba(52,211,153,0.3);border-radius:8px;padding:10px 14px;margin-bottom:16px;font-size:14px;color:#34d399">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PATCH')

            <!-- Avatar -->
            <div style="display:flex;align-items:center;gap:16px;margin-bottom:24px;padding:16px;background:var(--bg-2);border:1px solid var(--border);border-radius:12px">
                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                     id="avatarPreview"
                     style="width:72px;height:72px;border-radius:50%;object-fit:cover">
                <div>
                    <label for="avatarInput" style="cursor:pointer;color:var(--accent);font-size:14px;font-weight:600">
                        Ganti foto profil
                    </label>
                    <input type="file" name="avatar" id="avatarInput" accept="image/*" style="display:none">
                    <p style="font-size:12px;color:var(--text-dim);margin-top:4px">JPG, PNG, max 2MB</p>
                </div>
            </div>

            <!-- Name -->
            <div style="margin-bottom:16px">
                <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:6px;text-transform:uppercase;letter-spacing:0.5px">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       style="width:100%;padding:11px 14px;background:var(--bg);border:1px solid var(--border);border-radius:10px;color:var(--text);font-family:'Sora',sans-serif;font-size:14px;outline:none"
                       required onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
                @error('name') <p style="font-size:12px;color:var(--red);margin-top:4px">{{ $message }}</p> @enderror
            </div>

            <!-- Username -->
            <div style="margin-bottom:16px">
                <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:6px;text-transform:uppercase;letter-spacing:0.5px">Username</label>
                <div style="position:relative">
                    <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:var(--text-muted)">@</span>
                    <input type="text" name="username" value="{{ old('username', $user->username) }}"
                           style="width:100%;padding:11px 14px 11px 28px;background:var(--bg);border:1px solid var(--border);border-radius:10px;color:var(--text);font-family:'Sora',sans-serif;font-size:14px;outline:none"
                           required onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
                </div>
                @error('username') <p style="font-size:12px;color:var(--red);margin-top:4px">{{ $message }}</p> @enderror
            </div>

            <!-- Bio -->
            <div style="margin-bottom:16px">
                <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:6px;text-transform:uppercase;letter-spacing:0.5px">Bio</label>
                <textarea name="bio" maxlength="160" rows="3"
                          style="width:100%;padding:11px 14px;background:var(--bg);border:1px solid var(--border);border-radius:10px;color:var(--text);font-family:'Sora',sans-serif;font-size:14px;outline:none;resize:none"
                          placeholder="Ceritakan sedikit tentang kamu..."
                          onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">{{ old('bio', $user->bio) }}</textarea>
                <p style="font-size:11px;color:var(--text-dim);margin-top:3px">Maks 160 karakter</p>
            </div>

            <!-- Website -->
            <div style="margin-bottom:24px">
                <label style="display:block;font-size:12px;font-weight:600;color:var(--text-muted);margin-bottom:6px;text-transform:uppercase;letter-spacing:0.5px">Website</label>
                <input type="url" name="website" value="{{ old('website', $user->website) }}"
                       style="width:100%;padding:11px 14px;background:var(--bg);border:1px solid var(--border);border-radius:10px;color:var(--text);font-family:'Sora',sans-serif;font-size:14px;outline:none"
                       placeholder="https://..."
                       onfocus="this.style.borderColor='var(--accent)'" onblur="this.style.borderColor='var(--border)'">
            </div>

            <button type="submit"
                    style="width:100%;padding:12px;background:var(--text);color:var(--bg);border:none;border-radius:10px;font-family:'Sora',sans-serif;font-size:15px;font-weight:700;cursor:pointer">
                Simpan Perubahan
            </button>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('avatarInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = ev => document.getElementById('avatarPreview').src = ev.target.result;
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush
