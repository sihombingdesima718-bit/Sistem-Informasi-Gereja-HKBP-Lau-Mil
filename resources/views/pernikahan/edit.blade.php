@extends('layouts.app')

@section('page_title', 'Edit Data Pernikahan')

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
        background: white;
        color: #000;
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

    /* Warning Card */
    .warning-tip {
        background: linear-gradient(135deg, #fef2f2, #fee2e2);
        border-radius: 16px;
        padding: 0.75rem 1rem;
        margin-top: 0.75rem;
        font-size: 0.75rem;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #991b1b;
        border: 1px solid #fecaca;
    }

    .warning-tip i {
        font-size: 1rem;
        color: #dc2626;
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

    /* Row layout for two columns */
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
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

        select,
        select option {
            color: #000 !important;
            background: #fff !important;
        }

        select option:hover,
        select option:checked {
           background-color: #6366f1 !important;
           color: white !important;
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
                <h4>Edit Data Pernikahan</h4>
                <p><i class="bi bi-info-circle-fill text-primary me-1"></i> Perbaharui data pernikahan</p>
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

    <form method="POST" action="/pernikahan/{{ $pernikahan->id_pernikahan }}" class="modern-form" id="pernikahanForm">
        @csrf
        @method('PUT')

        <div class="form-row">
            <div class="form-group">
                <label class="label-required">
                    <i class="bi bi-gender-male"></i> Suami
                </label>
                <select name="id_suami" class="input-modern" required id="suamiSelect">
                    <option value="">-- Pilih Suami --</option>
                    @foreach($jemaat as $j)
                    <option value="{{ $j->id_jemaat }}" 
                        data-jenis-kelamin="{{ $j->jenis_kelamin }}"
                        {{ old('id_suami', $pernikahan->id_suami) == $j->id_jemaat ? 'selected' : '' }}>
                        {{ $j->nama }}
                        @if(property_exists($j, 'alamat')) - {{ Str::limit($j->alamat, 30) }} @endif
                    </option>
                    @endforeach
                </select>
                <div class="info-tip">
                    <i class="bi bi-info-circle-fill"></i>
                    <span>Pilih jemaat laki-laki sebagai suami</span>
                </div>
            </div>

            <div class="form-group">
                <label class="label-required">
                    <i class="bi bi-gender-female"></i> Istri
                </label>
                <select name="id_istri" class="input-modern" required id="istriSelect">
                    <option value="">-- Pilih Istri --</option>
                    @foreach($jemaat as $j)
                    <option value="{{ $j->id_jemaat }}" 
                        data-jenis-kelamin="{{ $j->jenis_kelamin }}"
                        {{ old('id_istri', $pernikahan->id_istri) == $j->id_jemaat ? 'selected' : '' }}>
                        {{ $j->nama }}
                        @if(property_exists($j, 'alamat')) - {{ Str::limit($j->alamat, 30) }} @endif
                    </option>
                    @endforeach
                </select>
                <div class="info-tip">
                    <i class="bi bi-info-circle-fill"></i>
                    <span>Pilih jemaat perempuan sebagai istri</span>
                </div>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label class="label-required">
                    <i class="bi bi-church-fill"></i> Pendeta
                </label>
                <select name="id_pendeta" class="input-modern" required>
                    <option value="">-- Pilih Pendeta --</option>
                    @foreach($pendeta as $p)
                    <option value="{{ $p->id_pendeta }}" 
                        {{ old('id_pendeta', $pernikahan->id_pendeta) == $p->id_pendeta ? 'selected' : '' }}>
                        Pdt. {{ $p->nama_pendeta }}
                    </option>
                    @endforeach
                </select>
                <div class="info-tip">
                    <i class="bi bi-info-circle-fill"></i>
                    <span>Pendeta yang memimpin pernikahan</span>
                </div>
            </div>

            <div class="form-group">
                <label class="label-required">
                    <i class="bi bi-calendar3"></i> Tanggal Pernikahan
                </label>
                <input type="date" name="tanggal_nikah" 
                    value="{{ date('Y-m-d', strtotime($pernikahan->tanggal_nikah)) }}" 
                    class="input-modern" required
                    max="{{ date('Y-m-d') }}"
                    id="tanggalNikah">
                <div class="warning-tip" style="display: none;" id="dateWarning">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span>Tanggal pernikahan tidak boleh melebihi hari ini</span>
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
                    <strong>{{ isset($pernikahan->created_at) ? $pernikahan->created_at->format('d/m/Y H:i') : '-' }}</strong>
                </small>
            </div>
            <div class="col-md-6">
                <small class="text-muted d-block">
                    <i class="bi bi-arrow-repeat"></i> Terakhir diperbarui: 
                    <strong>{{ isset($pernikahan->updated_at) ? $pernikahan->updated_at->format('d/m/Y H:i') : '-' }}</strong>
                </small>
            </div>
        </div>

        <div class="btn-group-custom">
            <button type="submit" class="btn-primary-modern" id="submitBtn">
                <i class="bi bi-check-lg"></i> 
                <span>Update Data Pernikahan</span>
            </button>
            <a href="/pernikahan" class="btn-secondary-modern">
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
        const form = document.getElementById('pernikahanForm');
        const submitBtn = document.getElementById('submitBtn');
        const tanggalNikah = document.getElementById('tanggalNikah');
        const dateWarning = document.getElementById('dateWarning');
        const suamiSelect = document.getElementById('suamiSelect');
        const istriSelect = document.getElementById('istriSelect');
        
        // Date validation - tidak boleh melebihi hari ini
        if (tanggalNikah) {
            tanggalNikah.addEventListener('change', function() {
                const selectedDate = new Date(this.value);
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                
                if (selectedDate > today) {
                    dateWarning.style.display = 'flex';
                    this.setCustomValidity('Tanggal pernikahan tidak boleh melebihi hari ini');
                } else {
                    dateWarning.style.display = 'none';
                    this.setCustomValidity('');
                }
            });
            
            if (tanggalNikah.value) {
                tanggalNikah.dispatchEvent(new Event('change'));
            }
        }
        
        // Validasi bahwa suami dan istri berbeda
        function validateCouple() {
            if (suamiSelect.value && istriSelect.value && suamiSelect.value === istriSelect.value) {
                alert('Suami dan istri tidak boleh sama!');
                if (document.activeElement === suamiSelect) {
                    suamiSelect.value = '';
                } else {
                    istriSelect.value = '';
                }
                return false;
            }
            return true;
        }
        
        suamiSelect.addEventListener('change', validateCouple);
        istriSelect.addEventListener('change', validateCouple);
        
        // Form validation and loading state with confirmation
        if (form) {
            form.addEventListener('submit', function(e) {
                // Validate required fields
                const suami = document.querySelector('select[name="id_suami"]');
                const istri = document.querySelector('select[name="id_istri"]');
                const pendeta = document.querySelector('select[name="id_pendeta"]');
                const tanggal = document.querySelector('input[name="tanggal_nikah"]');
                
                let hasError = false;
                
                if (!suami.value) {
                    suami.classList.add('border-danger');
                    hasError = true;
                } else {
                    suami.classList.remove('border-danger');
                }
                
                if (!istri.value) {
                    istri.classList.add('border-danger');
                    hasError = true;
                } else {
                    istri.classList.remove('border-danger');
                }
                
                if (!pendeta.value) {
                    pendeta.classList.add('border-danger');
                    hasError = true;
                } else {
                    pendeta.classList.remove('border-danger');
                }
                
                if (!tanggal.value) {
                    tanggal.classList.add('border-danger');
                    hasError = true;
                } else {
                    tanggal.classList.remove('border-danger');
                }
                
                if (suami.value && istri.value && suami.value === istri.value) {
                    alert('Suami dan istri tidak boleh sama!');
                    e.preventDefault();
                    return;
                }
                
                if (hasError) {
                    e.preventDefault();
                    alert('Mohon isi semua field yang wajib diisi');
                    return;
                }
                
                if (!form.checkValidity()) {
                    e.preventDefault();
                    form.reportValidity();
                    return;
                }
                
                // Konfirmasi sebelum update
                const suamiNama = suami.options[suami.selectedIndex]?.text.split(' - ')[0];
                const istriNama = istri.options[istri.selectedIndex]?.text.split(' - ')[0];
                
                if (confirm(`Apakah Anda yakin ingin menyimpan perubahan data pernikahan antara:\n\n${suamiNama} ♂\n${istriNama} ♀`)) {
                    // Show loading state
                    submitBtn.classList.add('btn-loading');
                    submitBtn.querySelector('i').className = 'bi bi-hourglass-split';
                    submitBtn.querySelector('span').innerText = 'Menyimpan...';
                    submitBtn.disabled = true;
                    
                    form.submit();
                } else {
                    e.preventDefault();
                }
            });
        }
        
        // Remove border-danger on input
        const inputs = document.querySelectorAll('.input-modern');
        inputs.forEach(input => {
            input.addEventListener('input', function() {
                this.classList.remove('border-danger');
            });
        });
        
        // Smooth scroll to errors
        if (document.querySelector('.alert-modern')) {
            document.querySelector('.alert-modern').scrollIntoView({ 
                behavior: 'smooth', 
                block: 'center' 
            });
        }
        
        // Warning when leaving unsaved changes
        let formChanged = false;
        const formInputs = form.querySelectorAll('input, select');
        
        formInputs.forEach(input => {
            const originalValue = input.value;
            input.addEventListener('change', function() {
                if (this.value !== originalValue) {
                    formChanged = true;
                }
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