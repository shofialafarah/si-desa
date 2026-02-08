@extends('layouts.app')

@section('content')
    <style>
        /* Modern Gradient Card */
        .gradient-card {
            background: linear-gradient(135deg, #ff6b35 0%, #f7931e 50%, #ffd700 100%);
            border-radius: 20px;
            padding: 3px;
            box-shadow: 0 10px 30px rgba(255, 107, 53, 0.3);
            transition: all 0.3s ease;
        }
        
        .gradient-card:hover {
            box-shadow: 0 15px 40px rgba(255, 107, 53, 0.4);
        }
        
        .card-inner {
            background: white;
            border-radius: 18px;
            padding: 0;
            overflow: hidden;
        }
        
        /* Modern Table Styling */
        .modern-table {
            margin: 0;
            border: none;
        }
        
        .modern-table thead {
            background: linear-gradient(135deg, #ff6b35 0%, #f7931e 50%, #ffd700 100%);
        }
        
        .modern-table thead th {
            color: white;
            font-weight: 600;
            padding: 18px 15px;
            border: none;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }
        
        .modern-table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .modern-table tbody tr:hover {
            background: linear-gradient(90deg, rgba(255, 107, 53, 0.08) 0%, rgba(255, 215, 0, 0.08) 100%);
            transform: scale(1.01);
        }
        
        .modern-table tbody td {
            padding: 16px 15px;
            border: none;
            vertical-align: middle;
            color: #333;
        }
        
        /* Modern Buttons */
        .btn-modern-edit {
            background: linear-gradient(135deg, #ffd700 0%, #f7931e 100%);
            border: none;
            border-radius: 10px;
            padding: 8px 12px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(247, 147, 30, 0.3);
        }
        
        .btn-modern-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(247, 147, 30, 0.5);
        }
        
        .btn-modern-delete {
            background: linear-gradient(135deg, #ff6b35 0%, #ff4757 100%);
            border: none;
            border-radius: 10px;
            padding: 8px 12px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(255, 107, 53, 0.3);
        }
        
        .btn-modern-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(255, 107, 53, 0.5);
        }
        
        .btn-modern-add {
            background: linear-gradient(135deg, #ff6b35 0%, #f7931e 50%, #ffd700 100%);
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(255, 107, 53, 0.3);
        }
        
        .btn-modern-add:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 107, 53, 0.5);
        }
        
        /* Page Heading */
        .page-heading {
            background: linear-gradient(135deg, #ff6b35 0%, #f7931e 50%, #ffd700 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-weight: 700;
            font-size: 2rem;
        }
        
        /* Number Badge */
        .number-badge {
            background: linear-gradient(135deg, #ff6b35 0%, #ffd700 100%);
            color: white;
            padding: 5px 12px;
            border-radius: 10px;
            font-weight: 600;
            display: inline-block;
        }
        
        /* RW Badge */
        .nama-badge {
            background: linear-gradient(135deg, rgba(255, 107, 53, 0.1) 0%, rgba(255, 215, 0, 0.1) 100%);
            border-left: 4px solid #ff6b35;
            padding: 8px 15px;
            border-radius: 8px;
            font-weight: 600;
            color: #ff6b35;
        }
        
        /* Pagination Modern */
        .pagination .page-link {
            border: 2px solid #ff6b35;
            color: #ff6b35;
            border-radius: 10px;
            margin: 0 3px;
            transition: all 0.3s ease;
        }
        
        .pagination .page-link:hover {
            background: linear-gradient(135deg, #ff6b35 0%, #ffd700 100%);
            color: white;
            transform: translateY(-2px);
        }
        
        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #ff6b35 0%, #ffd700 100%);
            border-color: #ff6b35;
        }
        
        /* Empty State */
        .empty-state {
            padding: 60px 20px;
            text-align: center;
        }
        
        .empty-state i {
            font-size: 4rem;
            background: linear-gradient(135deg, #ff6b35 0%, #ffd700 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 20px;
        }
        
        .empty-state p {
            color: #999;
            font-size: 1.1rem;
        }
    </style>
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="page-heading h3 mb-0 text-gray-800">Daftar Akun Penduduk</h1>
    </div>

    @if (session('success'))
        <script>
            Swal.fire({
                title: "Berhasil!",
                text: "{{ session()->get('success') }}",
                icon: "success"
            });
        </script>
    @endif

    {{-- Tabel --}}
    <div class="row">
        <div class="col">
            <div class="gradient-card">
                <div class="card-inner">
                    <div class="card-body p-0">
                        <table class="table modern-table">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            @if (count($users) < 1)
                                <tbody>
                                    <tr>
                                        <td colspan="11">
                                            <p class="pt-3 text-center">Tidak ada data.</p>
                                        </td>
                                    </tr>
                                </tbody>
                            @else
                                <tbody>
                                    @foreach ($users as $item)
                                        <tr>
                                            <td><div class="number-badge">{{ $loop->iteration + $users->firstItem() - 1 }}</div></td>
                                            <td><div class="nama-badge">{{ $item->name }}</div></td>
                                            <td>{{ $item->email }}</td>
                                            <td>
                                                @if ($item->status == 'approved')
                                                    <span class="badge badge-success">Aktif</span>
                                                @else
                                                    <span class="badge badge-danger">Tidak Aktif</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex" style="gap: 10px">
                                                    @if ($item->status == 'approved')
                                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#confirmationReject-{{ $item->id }}">
                                                        Non-aktifkan Akun
                                                    </button>
                                                    @else
                                                        <button type="button" class="btn btn-sm btn-outline-success"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#confirmationApprove-{{ $item->id }}">
                                                        Aktifkan Akun
                                                    </button>
                                                    @endif
                                                    
                                                    
                                                </div>
                                            </td>
                                        </tr>
                                        @include('pages.daftar-akun.confirmation-approve')
                                        @include('pages.daftar-akun.confirmation-reject')
                                    @endforeach
                                </tbody>
                            @endif
                        </table>
                    </div>
                </div>
                @if ($users->lastPage() > 1)
                    <div class="card-footer">
                        {{ $users->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
