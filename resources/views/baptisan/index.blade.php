@extends('layouts.app')

@section('page_title', 'Data Baptisan')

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

    /* Search and Filter Section */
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
    }

    .search-box input {
        width: 100%;
        padding: 0.7rem 1rem 0.7rem 2.5rem;
        border: 2px solid #e2e8f0;
        border-radius: 40px;
        font-size: 0.9rem;
        transition: all 0.2s;
    }

    .search-box input:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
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
    .badge-date {
        background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #4f46e5;
        display: inline-block;
    }

    /* Action Buttons */
    .action-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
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
        }
        
        .modern-table {
            font-size: 0.85rem;
        }
        
        .modern-table td, 
        .modern-table th {
            padding: 0.75rem;
        }
        
        .search-box {
            max-width: 100%;
        }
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
    }

    /* Toast Notification */
    .toast-notification {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: white;
        border-radius: 16px;
        padding: 1rem 1.5rem;
        box-shadow: var(--shadow-lg);
        display: none;
        align-items: center;
        gap: 12px;
        z-index: 1000;
        animation: slideUp 0.3s ease;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(100px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="table-container">
    <div class="page-header">
        <div class="page-title">
            <div class="page-title-icon">
                <i class="bi bi-droplet-fill"></i>
            </div>
            <div>
                <h4>Data Baptisan</h4>
                <p><i class="bi bi-database"></i> Manajemen data baptisan jemaat</p>
            </div>
        </div>
        <a href="/baptisan/create" class="btn-primary-modern">
            <i class="bi bi-plus-lg"></i> Tambah Baptisan
        </a>
    </div>

    <div class="filter-section">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="searchInput" placeholder="Cari nama jemaat atau tanggal...">
        </div>
        <div>
            <small class="text-muted">
                <i class="bi bi-info-circle"></i> Total data: <strong id="totalCount">{{ $data->count() }}</strong>
            </small>
        </div>
    </div>

    @if(session('success'))
    <div class="info-alert" id="alertMessage">
        <i class="bi bi-check-circle-fill" style="font-size: 1.2rem;"></i>
        <div>
            <strong>Sukses!</strong> {{ session('success') }}
        </div>
        <button type="button" onclick="this.parentElement.remove()" style="margin-left: auto; background: none; border: none; font-size: 1.2rem;">&times;</button>
    </div>
    @endif

    @if($data->count() > 0)
    <div style="overflow-x: auto;">
        <table class="modern-table" id="dataTable">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="40%">Nama Jemaat</th>
                    <th width="25%">Tanggal Baptis</th>
                    <th width="30%">Aksi</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                @foreach($data as $no => $b)
                <tr>
                    <td class="text-center">{{ $no+1 }}</td>
                    <td>
                        <strong>{{ $b->jemaat->nama }}</strong>
                        @if(property_exists($b->jemaat, 'alamat'))
                        <br><small class="text-muted">{{ Str::limit($b->jemaat->alamat, 40) }}</small>
                        @endif
                    </td>
                    <td>
                        <span class="badge-date">
                            <i class="bi bi-calendar3"></i> 
                            {{ \Carbon\Carbon::parse($b->tanggal_baptis)->translatedFormat('d F Y') }}
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a href="/baptisan/{{ $b->id_baptisan }}/edit" class="btn-edit">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="/baptisan/{{ $b->id_baptisan }}" method="POST" class="delete-form" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn-delete delete-btn" data-id="{{ $b->id_baptisan }}" data-nama="{{ $b->jemaat->nama }}">
                                    <i class="bi bi-trash3"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if(method_exists($data, 'links'))
    <div class="pagination-modern">
        {{ $data->links() }}
    </div>
    @endif

    @else
    <div class="empty-state">
        <i class="bi bi-inbox"></i>
        <h5>Belum Ada Data Baptisan</h5>
        <p>Silakan tambah data baptisan baru dengan mengklik tombol di atas.</p>
        <a href="/baptisan/create" class="btn-primary-modern" style="margin-top: 1rem;">
            <i class="bi bi-plus-lg"></i> Tambah Baptisan Pertama
        </a>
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
        
        if (searchInput) {
            searchInput.addEventListener('keyup', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = tableBody.getElementsByTagName('tr');
                let visibleCount = 0;
                
                for (let row of rows) {
                    const namaJemaat = row.cells[1]?.innerText.toLowerCase() || '';
                    const tanggalBaptis = row.cells[2]?.innerText.toLowerCase() || '';
                    
                    if (namaJemaat.includes(searchTerm) || tanggalBaptis.includes(searchTerm)) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                }
                
                totalCountSpan.innerText = visibleCount;
                
                // Show/hide empty search result message
                let emptySearchMsg = document.getElementById('emptySearchMsg');
                if (visibleCount === 0) {
                    if (!emptySearchMsg) {
                        const tr = document.createElement('tr');
                        tr.id = 'emptySearchMsg';
                        tr.innerHTML = `<td colspan="4" class="text-center py-5">
                            <i class="bi bi-search" style="font-size: 2rem; color: #cbd5e1;"></i>
                            <p class="mt-2 text-muted">Tidak ada data yang ditemukan</p>
                        </td>`;
                        tableBody.appendChild(tr);
                    }
                } else {
                    if (emptySearchMsg) emptySearchMsg.remove();
                }
            });
        }

        // Delete confirmation with SweetAlert style (using custom confirm)
        const deleteButtons = document.querySelectorAll('.delete-btn');
        
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('.delete-form');
                const namaJemaat = this.getAttribute('data-nama');
                
                // Modern confirmation dialog
                if (confirm(`Apakah Anda yakin ingin menghapus data baptisan ${namaJemaat}?\n\nData yang dihapus tidak dapat dikembalikan!`)) {
                    form.submit();
                }
            });
        });
    });
</script>

@endsection