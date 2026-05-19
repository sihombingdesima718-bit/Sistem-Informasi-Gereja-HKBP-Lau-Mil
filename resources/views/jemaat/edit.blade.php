@extends('layouts.app')

@section('page_title', 'Edit Data Jemaat')

@section('content')

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
        --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        --shadow-md: 0 10px 25px -5px rgba(0, 0, 0, 0.08);
        --shadow-lg: 0 20px 40px -12px rgba(0, 0, 0, 0.1);
    }

    .form-container {
        background: white;
        border-radius: 32px;
        box-shadow: var(--shadow-lg);
        padding: 2rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        position: relative;
        overflow: hidden;
    }

    .form-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--primary-gradient);
    }

    .form-header {
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .form-title {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .form-title-icon {
        width: 56px;
        height: 56px;
        background: var(--primary-gradient);
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.75rem;
        box-shadow: 0 12px 20px -8px rgba(59, 130, 246, 0.4);
        transition: transform 0.3s ease;
    }

    .form-title-icon:hover {
        transform: scale(1.05);
    }

    .form-title h4 {
        font-size: 1.75rem;
        font-weight: 800;
        margin: 0;
        background: var(--primary-gradient);
        background-clip: text;
        -webkit-background-clip: text;
        color: transparent;
        letter-spacing: -0.02em;
    }

    .form-title p {
        font-size: 0.875rem;
        color: #64748b;
        margin-top: 0.25rem;
    }

    .form-badge {
        background: linear-gradient(135deg, #eef2ff, #e0e7ff);
        padding: 0.5rem 1.25rem;
        border-radius: 48px;
        font-size: 0.75rem;
        font-weight: 700;
        color: #4f46e5;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Modern form styling */
    .modern-form .form-group {
        margin-bottom: 1.8rem;
        position: relative;
    }

    .modern-form label {
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #334155;
        margin-bottom: 0.625rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .modern-form label i {
        color: #6366f1;
        font-size: 1rem;
        transition: all 0.2s;
    }

    .label-required::after {
        content: '*';
        color: #ef4444;
        margin-left: 4px;
        font-size: 1rem;
    }

    .input-modern {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 20px;
        font-size: 0.95rem;
        transition: all 0.25s ease;
        background: #fafcff;
        font-family: inherit;
    }

    .input-modern:hover {
        border-color: #cbd5e1;
        background: white;
    }

    .input-modern:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        background: white;
        transform: translateY(-1px);
    }

    select.input-modern {
        cursor: pointer;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        appearance: none;
        padding-right: 2.5rem;
    }

    textarea.input-modern {
        resize: vertical;
        min-height: 80px;
    }

    /* Row layout for two columns */
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    /* Alert Modern */
    .alert-modern {
        border-radius: 20px;
        border-left: 5px solid #f59e0b;
        background: linear-gradient(135deg, #fffbeb, #fffbeb);
        padding: 1.125rem 1.25rem;
        margin-bottom: 2rem;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        box-shadow: var(--shadow-sm);
        animation: slideIn 0.3s ease;
    }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    .alert-modern i {
        font-size: 1.5rem;
        color: #f59e0b;
        flex-shrink: 0;
    }

    .alert-modern strong {
        color: #92400e;
    }

    .error-list {
        margin: 0.5rem 0 0 0;
        padding-left: 1.25rem;
    }

    .error-list li {
        margin: 0.25rem 0;
        color: #dc2626;
        font-size: 0.875rem;
    }

    /* Info Card */
    .info-tip {
        background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
        border-radius: 16px;
        padding: 0.75rem 1rem;
        margin-top: 0.75rem;
        font-size: 0.75rem;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #0c4a6e;
        border: 1px solid #bae6fd;
    }

    .info-tip i {
        font-size: 1rem;
        color: #0284c7;
    }

    /* Button Group */
    .btn-group-custom {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        flex-wrap: wrap;
    }

    .btn-primary-modern {
        background: var(--primary-gradient);
        border: none;
        padding: 0.875rem 2rem;
        border-radius: 48px;
        font-weight: 700;
        font-size: 0.9rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        color: white;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }

    .btn-primary-modern::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .btn-primary-modern:hover::before {
        width: 300px;
        height: 300px;
    }

    .btn-primary-modern:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px -8px rgba(99, 102, 241, 0.5);
    }

    .btn-primary-modern:active {
        transform: translateY(-1px);
    }

    .btn-secondary-modern {
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        padding: 0.875rem 1.75rem;
        border-radius: 48px;
        font-weight: 600;
        color: #475569;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-secondary-modern:hover {
        background: #f1f5f9;
        color: #1e293b;
        border-color: #cbd5e1;
        transform: translateY(-2px);
    }

    /* Loading State */
    .btn-loading {
        opacity: 0.7;
        cursor: wait;
        pointer-events: none;
    }

    .btn-loading i {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* Separator */
    .separator {
        display: flex;
        align-items: center;
        text-align: center;
        margin: 1.5rem 0;
    }
    
    .separator::before,
    .separator::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid #e2e8f0;
    }
    
    .separator span {
        padding: 0 1rem;
        color: #94a3b8;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
    }

    /* Phone input group */
    .phone-input-group {
        position: relative;
    }
    
    .phone-input-group .input-modern {
        padding-left: 3rem;
    }
    
    .phone-prefix {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        font-weight: 600;
        z-index: 1;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .form-container {
            padding: 1.5rem;
            margin: 1rem;
            border-radius: 24px;
        }
        
        .form-title h4 {
            font-size: 1.35rem;
        }
        
        .form-title-icon {
            width: 44px;
            height: 44px;
            font-size: 1.35rem;
            border-radius: 18px;
        }
        
        .btn-group-custom {
            flex-direction: column;
        }
        
        .btn-primary-modern,
        .btn-secondary-modern {
            justify-content: center;
        }
        
        .form-row {
            grid-template-columns: 1fr;
            gap: 0;
        }
    }
</style>

<div class="form-container">
    <div class="form-header">
        <div class="form-title">
            <div class="form-title-icon">
                <i class="bi bi-pencil-fill"></i>
            </div>
            <div>
                <h4>Edit Data Jemaat</h4>
                <p><i class="bi bi-info-circle-fill text-primary me-1"></i> Perbaharui data pribadi jemaat</p>
            </div>
        </div>
        <div class="form-badge">
            <i class="bi bi-pen me-1"></i> Mode Edit
        </div>
    </div>

    @if ($errors->any())
    <div class="alert-modern" role="alert">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div style="flex: 1">
            <strong>Perlu diperhatikan!</strong> Ada beberapa kesalahan pengisian:
            <ul class="error-list mt-2 mb-0">
                @foreach ($errors->all() as $error)
                <li><i class="bi bi-dot me-1"></i>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    <form method="POST" action="/jemaat/{{ $data->id_jemaat }}" class="modern-form" id="jemaatForm">
        @csrf
        @method('PUT')

        <div class="form-row">
            <div class="form-group">
                <label class="label-required">
                    <i class="bi bi-person-fill"></i> Nama Lengkap
                </label>
                <input type="text" name="nama" value="{{ old('nama', $data->nama) }}" 
                       class="input-modern" placeholder="Contoh: John Doe" required autofocus>
            </div>

            <div class="form-group">
                <label class="label-required">
                    <i class="bi bi-gender-ambiguous"></i> Jenis Kelamin
                </label>
                <select name="jenis_kelamin" class="input-modern" required>
                    <option value="Laki-laki" {{ old('jenis_kelamin', $data->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                        <i class="bi bi-gender-male"></i> Laki-laki
                    </option>
                    <option value="Perempuan" {{ old('jenis_kelamin', $data->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                        <i class="bi bi-gender-female"></i> Perempuan
                    </option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>
                    <i class="bi bi-geo-alt-fill"></i> Tempat Lahir
                </label>
                <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $data->tempat_lahir) }}" 
                       class="input-modern" placeholder="Contoh: Jakarta">
                <div class="info-tip">
                    <i class="bi bi-info-circle-fill"></i>
                    <span>Kosongkan jika tidak diketahui</span>
                </div>
            </div>

            <div class="form-group">
                <label>
                    <i class="bi bi-calendar-date-fill"></i> Tanggal Lahir
                </label>
                <input type="date" name="tanggal_lahir" 
                       value="{{ $data->tanggal_lahir ? date('Y-m-d', strtotime($data->tanggal_lahir)) : '' }}" 
                       class="input-modern" max="{{ date('Y-m-d') }}" id="tanggalLahir">
                <div class="info-tip" style="display: none;" id="dateWarning">
                    <i class="bi bi-exclamation-triangle-fill text-warning"></i>
                    <span>Tanggal lahir tidak boleh melebihi hari ini</span>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label>
                <i class="bi bi-house-door-fill"></i> Alamat Lengkap
            </label>
            <textarea name="alamat" class="input-modern" rows="2" 
                      placeholder="Contoh: Jl. Sudirman No. 123, RT 01/RW 02, Kel. Merdeka, Kec. Sejahtera, Kota ...">{{ old('alamat', $data->alamat) }}</textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>
                    <i class="bi bi-telephone-fill"></i> Nomor HP / WhatsApp
                </label>
                <div class="phone-input-group">
                    <div class="phone-prefix">+62</div>
                    <input type="tel" name="no_hp" value="{{ old('no_hp', $data->no_hp) }}" 
                           class="input-modern" placeholder="81234567890" style="padding-left: 3rem;">
                </div>
                <div class="info-tip">
                    <i class="bi bi-info-circle-fill"></i>
                    <span>Masukkan nomor aktif (contoh: 81234567890)</span>
                </div>
            </div>

            <div class="form-group">
                <label>
                    <i class="bi bi-people-fill"></i> Keluarga
                </label>
                <select name="id_keluarga" class="input-modern">
                    <option value="">-- Pilih Keluarga --</option>
                    @foreach($keluarga as $k)
                    <option value="{{ $k->id_keluarga }}" 
                        {{ old('id_keluarga', $data->id_keluarga) == $k->id_keluarga ? 'selected' : '' }}>
                        {{ $k->nama_kepala_keluarga }}
                        @if(property_exists($k, 'alamat')) - {{ Str::limit($k->alamat, 25) }} @endif
                    </option>
                    @endforeach
                </select>
                <div class="info-tip">
                    <i class="bi bi-info-circle-fill"></i>
                    <span>Jika ingin mengganti keluarga, pilih dari daftar di atas</span>
                </div>
            </div>
        </div>

        <div class="separator">
            <span>Informasi Sistem</span>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <small class="text-muted d-block">
                    <i class="bi bi-clock-history"></i> Dibuat pada: 
                    <strong>{{ isset($data->created_at) ? $data->created_at->format('d/m/Y H:i') : '-' }}</strong>
                </small>
            </div>
            <div class="col-md-6">
                <small class="text-muted d-block">
                    <i class="bi bi-arrow-repeat"></i> Terakhir diperbarui: 
                    <strong>{{ isset($data->updated_at) ? $data->updated_at->format('d/m/Y H:i') : '-' }}</strong>
                </small>
            </div>
        </div>

        <div class="btn-group-custom">
            <button type="submit" class="btn-primary-modern" id="submitBtn">
                <i class="bi bi-check-lg"></i> 
                <span>Update Data Jemaat</span>
            </button>
            <a href="/jemaat" class="btn-secondary-modern">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar
            </a>
            <button type="reset" class="btn-secondary-modern" style="background: white;">
                <i class="bi bi-arrow-counterclockwise"></i> Reset Form
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('jemaatForm');
        const submitBtn = document.getElementById('submitBtn');
        const tanggalLahir = document.getElementById('tanggalLahir');
        const dateWarning = document.getElementById('dateWarning');
        
        // Date validation for birth date
        if (tanggalLahir) {
            tanggalLahir.addEventListener('change', function() {
                const selectedDate = new Date(this.value);
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                
                if (selectedDate > today) {
                    dateWarning.style.display = 'flex';
                    this.setCustomValidity('Tanggal lahir tidak boleh melebihi hari ini');
                } else {
                    dateWarning.style.display = 'none';
                    this.setCustomValidity('');
                }
            });
            
            if (tanggalLahir.value) {
                tanggalLahir.dispatchEvent(new Event('change'));
            }
        }
        
        // Phone number validation (only numbers)
        const noHpInput = document.querySelector('input[name="no_hp"]');
        if (noHpInput) {
            noHpInput.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        }
        
        // Form validation and loading state with confirmation
        if (form) {
            form.addEventListener('submit', function(e) {
                // Validate required fields
                const nama = document.querySelector('input[name="nama"]');
                const jenisKelamin = document.querySelector('select[name="jenis_kelamin"]');
                
                let hasError = false;
                
                if (!nama.value.trim()) {
                    nama.classList.add('border-danger');
                    hasError = true;
                } else {
                    nama.classList.remove('border-danger');
                }
                
                if (!jenisKelamin.value) {
                    jenisKelamin.classList.add('border-danger');
                    hasError = true;
                } else {
                    jenisKelamin.classList.remove('border-danger');
                }
                
                if (hasError) {
                    e.preventDefault();
                    alert('Mohon isi field yang wajib diisi (Nama dan Jenis Kelamin)');
                    return;
                }
                
                if (!form.checkValidity()) {
                    e.preventDefault();
                    form.reportValidity();
                    return;
                }
                
                // Konfirmasi sebelum update
                if (confirm('Apakah Anda yakin ingin menyimpan perubahan data ini?')) {
                    // Show loading state
                    submitBtn.classList.add('btn-loading');
                    submitBtn.querySelector('i').className = 'bi bi-hourglass-split';
                    submitBtn.querySelector('span').innerText = 'Menyimpan...';
                    submitBtn.disabled = true;
                    
                    // Submit the form
                    form.submit();
                } else {
                    e.preventDefault();
                }
            });
        }
        
        // Smooth scroll to errors
        if (document.querySelector('.alert-modern')) {
            document.querySelector('.alert-modern').scrollIntoView({ 
                behavior: 'smooth', 
                block: 'center' 
            });
        }
        
        // Auto-capitalize first letter of each word in nama field
        const namaInput = document.querySelector('input[name="nama"]');
        if (namaInput) {
            namaInput.addEventListener('blur', function() {
                this.value = this.value.replace(/\b\w/g, function(l) {
                    return l.toUpperCase();
                });
            });
        }
        
        // Warning when leaving unsaved changes
        let formChanged = false;
        const formInputs = form.querySelectorAll('input, select, textarea');
        
        formInputs.forEach(input => {
            input.addEventListener('change', function() {
                formChanged = true;
            });
        });
        
        window.addEventListener('beforeunload', function(e) {
            if (formChanged) {
                e.preventDefault();
                e.returnValue = 'Anda belum menyimpan perubahan. Yakin ingin meninggalkan halaman ini?';
                return e.returnValue;
            }
        });
        
        form.addEventListener('submit', function() {
            formChanged = false;
        });
    });
    
    // Prevent double submission
    let isSubmitting = false;
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            if (isSubmitting) {
                e.preventDefault();
                return false;
            }
            isSubmitting = true;
            setTimeout(() => { isSubmitting = false; }, 3000);
        });
    });
</script>

@endsection