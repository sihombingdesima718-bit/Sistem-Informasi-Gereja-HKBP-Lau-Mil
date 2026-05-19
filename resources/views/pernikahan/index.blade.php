@extends('layouts.app')

@section('page_title', 'Data Pernikahan')

@section('content')

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
        --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        --shadow-md: 0 10px 25px -5px rgba(0, 0, 0, 0.08);
        --shadow-lg: 0 20px 40px -12px rgba(0, 0, 0, 0.1);
    }

    .table-container {
        background: white;
        border-radius: 28px;
        box-shadow: var(--shadow-lg);
        padding: 1.5rem;
        overflow: hidden;
        position: relative;
    }

    .table-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--primary-gradient);
    }

    .page-header {
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .page-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .page-title-icon {
        width: 48px;
        height: 48px;
        background: var(--primary-gradient);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        box-shadow: 0 8px 16px -6px rgba(59, 130, 246, 0.4);
    }

    .page-title h4 {
        font-size: 1.6rem;
        font-weight: 700;
        margin: 0;
        background: var(--primary-gradient);
        background-clip: text;
        -webkit-background-clip: text;
        color: transparent;
    }

    .page-title p {
        margin: 0;
        font-size: 0.85rem;
        color: #64748b;
    }

    .btn-primary-modern {
        background: var(--primary-gradient);
        border: none;
        padding: 0.7rem 1.5rem;
        border-radius: 40px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.2s;
        color: white;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-primary-modern:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(59, 130, 246, 0.3);
        color: white;
    }

    /* Search Section */
    .filter-section {
        margin-bottom: 1.5rem;
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
    }

    .search-box {
        position: relative;
        flex: 1;
        max-width: 350px;
    }

    .search-box i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        z-index: 1;
    }

    .search-box input {
        width: 100%;
        padding: 0.7rem 1rem 0.7rem 2.5rem;
        border: 2px solid #e2e8f0;
        border-radius: 40px;
        font-size: 0.9rem;
        transition: all 0.2s;
        background: #fafcff;
    }

    .search-box input:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    .info-stats {
        background: #f1f5f9;
        padding: 0.5rem 1rem;
        border-radius: 40px;
        font-size: 0.85rem;
        color: #475569;
    }

    .info-stats i {
        color: #6366f1;
        margin-right: 5px;
    }

    /* Modern Table */
    .modern-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 1rem;
    }

    .modern-table thead th {
        background: linear-gradient(135deg, #1e293b, #0f172a);
        color: white;
        padding: 1rem 1rem;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    .modern-table thead th:first-child {
        border-radius: 16px 0 0 0;
    }

    .modern-table thead th:last-child {
        border-radius: 0 16px 0 0;
    }

    .modern-table tbody tr {
        transition: all 0.2s;
        border-bottom: 1px solid #f1f5f9;
    }

    .modern-table tbody tr:hover {
        background: #f8fafc;
        transform: scale(1.01);
        box-shadow: var(--shadow-sm);
    }

    .modern-table tbody td {
        padding: 1rem;
        vertical-align: middle;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
    }

    /* Badge Styling */
    .badge-couple {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f1f5f9;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
        color: #1e293b;
    }

    .badge-male {
        color: #2563eb;
    }

    .badge-female {
        color: #db2777;
    }

    .badge-date {
        background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        color: #4f46e5;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .badge-pendeta {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        color: #065f46;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        justify-content: center;
    }

    .btn-edit {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        border: none;
        padding: 0.4rem 1rem;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 600;
        color: white;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
        color: white;
    }

    .btn-delete {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        border: none;
        padding: 0.4rem 1rem;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 600;
        color: white;
        transition: all 0.2s;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-state i {
        font-size: 4rem;
        color: #cbd5e1;
        margin-bottom: 1rem;
    }

    .empty-state h5 {
        color: #64748b;
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        color: #94a3b8;
    }

    /* Pagination */
    .pagination-modern {
        display: flex;
        justify-content: center;
        gap: 0.5rem;
        margin-top: 2rem;
        flex-wrap: wrap;
    }

    .pagination-modern a, 
    .pagination-modern span {
        padding: 0.5rem 1rem;
        border-radius: 40px;
        text-decoration: none;
        color: #475569;
        background: #f1f5f9;
        transition: all 0.2s;
        font-weight: 500;
    }

    .pagination-modern a:hover {
        background: var(--primary-gradient);
        color: white;
        transform: translateY(-2px);
    }

    .pagination-modern .active span {
        background: var(--primary-gradient);
        color: white;
    }

    /* Info Alert */
    .info-alert {
        background: linear-gradient(135deg, #e0e7ff, #ede9fe);
        border-radius: 16px;
        padding: 1rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 12px;
        color: #4f46e5;
        border-left: 4px solid #6366f1;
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

    /* Couple Names */
    .couple-names {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .husband-name, .wife-name {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .table-container {
            padding: 1rem;
        }
        
        .page-title h4 {
            font-size: 1.3rem;
        }
        
        .page-title-icon {
            width: 40px;
            height: 40px;
            font-size: 1.2rem;
        }
        
        .action-buttons {
            flex-direction: column;
            align-items: center;
        }
        
        .modern-table {
            font-size: 0.8rem;
        }
        
        .modern-table td, 
        .modern-table th {
            padding: 0.6rem;
        }
        
        .search-box {
            max-width: 100%;
        }
        
        .filter-section {
            flex-direction: column;
            align-items: stretch;
        }
        
        .badge-date, .badge-pendeta {
            font-size: 0.7rem;
        }
    }
</style>

<div class="table-container">
    <div class="page-header">
        <div class="page-title">
            <div class="page-title-icon">
                <i class="bi bi-heart-fill"></i>
            </div>
            <div>
                <h4>Data Pernikahan</h4>
                <p><i class="bi bi-database"></i> Manajemen data pernikahan jemaat</p>
            </div>
        </div>
        <a href="/pernikahan/create" class="btn-primary-modern">
            <i class="bi bi-plus-lg"></i> Tambah Pernikahan
        </a>
    </div>

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
    <div class="info-alert" id="alertMessage">
        <i class="bi bi-check-circle-fill" style="font-size: 1.2rem;"></i>
        <div>
            <strong>Sukses!</strong> {{ session('success') }}
        </div>
        <button type="button" onclick="this.parentElement.remove()" style="margin-left: auto; background: none; border: none; font-size: 1.2rem; cursor: pointer;">&times;</button>
    </div>
    @endif

    {{-- SEARCH --}}
    <div class="filter-section">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="searchInput" placeholder="Cari nama suami, istri, atau pendeta...">
        </div>
        <div class="info-stats">
            <i class="bi bi-hearts"></i>
            Total Pernikahan: <strong id="totalCount">{{ $data->count() }}</strong>
        </div>
    </div>

    {{-- TABLE --}}
    <div style="overflow-x: auto;">
        <table class="modern-table" id="dataTable">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="30%">Pasangan Suami Istri</th>
                    <th width="15%">Tanggal Pernikahan</th>
                    <th width="20%">Pendeta</th>
                    <th width="15%">Aksi</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                @forelse($data as $no => $p)
                <tr data-suami="{{ strtolower($p->suami->nama ?? '') }}" 
                    data-istri="{{ strtolower($p->istri->nama ?? '') }}"
                    data-pendeta="{{ strtolower($p->pendeta->nama_pendeta ?? '') }}">
                    <td class="text-center">{{ $no + 1 }}</td>
                    <td>
                        <div class="couple-names">
                            <span class="husband-name">
                                <i class="bi bi-gender-male badge-male"></i>
                                <strong>{{ $p->suami->nama ?? '-' }}</strong>
                            </span>
                            <span class="wife-name">
                                <i class="bi bi-gender-female badge-female"></i>
                                <span>{{ $p->istri->nama ?? '-' }}</span>
                            </span>
                        </div>
                        @if(isset($p->created_at))
                        <small class="text-muted">
                            <i class="bi bi-calendar3"></i> 
                            Tercatat: {{ $p->created_at->format('d/m/Y') }}
                        </small>
                        @endif
                    </td>
                    <td class="text-center">
                        <span class="badge-date">
                            <i class="bi bi-calendar-event"></i> 
                            {{ \Carbon\Carbon::parse($p->tanggal_nikah)->translatedFormat('d F Y') }}
                        </span>
                        <br>
                        <small class="text-muted">
                            <i class="bi bi-clock"></i> 
                            {{ \Carbon\Carbon::parse($p->tanggal_nikah)->diffForHumans() }}
                        </small>
                    </td>
                    <td class="text-center">
                        <span class="badge-pendeta">
                            <i class="bi bi-church"></i>
                            {{ $p->pendeta->nama_pendeta ?? '-' }}
                        </span>
                    </td>
                    <td class="text-center">
                        <div class="action-buttons">
                            <a href="/pernikahan/{{ $p->id_pernikahan }}/edit" class="btn-edit">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="/pernikahan/{{ $p->id_pernikahan }}" method="POST" class="delete-form" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn-delete delete-btn" 
                                        data-id="{{ $p->id_pernikahan }}" 
                                        data-suami="{{ $p->suami->nama ?? '-' }}"
                                        data-istri="{{ $p->istri->nama ?? '-' }}">
                                    <i class="bi bi-trash3"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            <h5>Belum Ada Data Pernikahan</h5>
                            <p>Silakan tambah data pernikahan baru dengan mengklik tombol di atas.</p>
                            <a href="/pernikahan/create" class="btn-primary-modern" style="margin-top: 1rem;">
                                <i class="bi bi-plus-lg"></i> Tambah Pernikahan Pertama
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($data, 'links') && $data->count() > 0)
    <div class="pagination-modern">
        {{ $data->links() }}
    </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto hide alert after 3 seconds
        const alertMessage = document.getElementById('alertMessage');
        if (alertMessage) {
            setTimeout(() => {
                alertMessage.style.opacity = '0';
                setTimeout(() => {
                    if (alertMessage) alertMessage.remove();
                }, 300);
            }, 3000);
        }

        // Search functionality
        const searchInput = document.getElementById('searchInput');
        const tableBody = document.getElementById('tableBody');
        const totalCountSpan = document.getElementById('totalCount');
        const originalRows = Array.from(tableBody.querySelectorAll('tr'));
        
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const searchTerm = this.value.toLowerCase().trim();
                let visibleCount = 0;
                
                originalRows.forEach(row => {
                    const suami = row.getAttribute('data-suami') || '';
                    const istri = row.getAttribute('data-istri') || '';
                    const pendeta = row.getAttribute('data-pendeta') || '';
                    
                    if (suami.includes(searchTerm) || 
                        istri.includes(searchTerm) || 
                        pendeta.includes(searchTerm)) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });
                
                totalCountSpan.innerText = visibleCount;
                
                // Check if no results found
                let emptyMsg = document.getElementById('emptySearchMsg');
                if (visibleCount === 0 && originalRows.length > 0) {
                    if (!emptyMsg) {
                        const tr = document.createElement('tr');
                        tr.id = 'emptySearchMsg';
                        tr.innerHTML = `<td colspan="5">
                            <div class="empty-state" style="padding: 2rem;">
                                <i class="bi bi-search" style="font-size: 2.5rem;"></i>
                                <h5>Tidak ada data ditemukan</h5>
                                <p>Coba dengan kata kunci yang berbeda</p>
                            </div>
                            </td>`;
                        tableBody.appendChild(tr);
                    }
                } else {
                    if (emptyMsg) emptyMsg.remove();
                }
            });
        }

        // Delete confirmation
        const deleteButtons = document.querySelectorAll('.delete-btn');
        
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('.delete-form');
                const suami = this.getAttribute('data-suami');
                const istri = this.getAttribute('data-istri');
                
                if (confirm(`Apakah Anda yakin ingin menghapus data pernikahan:\n\n${suami} ♂\n${istri} ♀\n\n⚠️ Data yang dihapus tidak dapat dikembalikan!`)) {
                    form.submit();
                }
            });
        });
    });
</script>

@endsection