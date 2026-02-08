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
            transform: translateY(-5px);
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
        

        /* RW Badge */
        .nama-badge {
            background: linear-gradient(135deg, rgba(255, 107, 53, 0.1) 0%, rgba(255, 215, 0, 0.1) 100%);
            border-left: 4px solid #ff6b35;
            padding: 8px 15px;
            border-radius: 8px;
            font-weight: 600;
            color: #ff6b35;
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

        
    </style>
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="page-heading h3 mb-0 text-gray-800">
            {{ auth()->user()->role_id == \App\Models\Role::ROLE_ADMIN ? 'Aduan Warga' : 'Aduan' }}</h1>
        @if (isset(auth()->user()->penduduk))
            <a href="/complaint/create" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm"><i
                    class="fas fa-plus fa-sm text-white-50"></i> Buat Aduan</a>
        @endif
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
    @if (session('error'))
        <script>
            Swal.fire({
                title: "Terjadi Kesalahan!",
                text: "{{ session()->get('error') }}",
                icon: "error"
            });
        </script>
    @endif

    {{-- Tabel --}}
    <div class="row">
        <div class="col">
            <div class="gradient-card">
                <div class="card-inner">
                    <div class="card-body p-0">
                        <table class="table table-responsive modern-table">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    @if (auth()->user()->role_id == \App\Models\Role::ROLE_ADMIN)
                                        <th>Nama Penduduk</th>
                                    @endif
                                    <th>Judul</th>
                                    <th>Isi Aduan</th>
                                    <th>Status</th>
                                    <th>Foto Bukti</th>
                                    <th>Tanggal Laporan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            @if (count($complaints) < 1)
                                <tbody>
                                    <tr>
                                        <td colspan="11">
                                            <p class="pt-3 text-center">Tidak ada data.</p>
                                        </td>
                                    </tr>
                                </tbody>
                            @else
                                <tbody>
                                    @foreach ($complaints as $item)
                                        <tr>
                                            <td><div class="number-badge">{{ $loop->iteration + $complaints->firstItem() - 1 }}</div></td>
                                            @if (auth()->user()->role_id == \App\Models\Role::ROLE_ADMIN)
                                                <td><div class="nama-badge">{{ $item->penduduk->nama }}</div></td>
                                            @endif
                                            <td>{{ $item->title }}</td>
                                            <td>{!! wordwrap($item->content, 50, "<br>\n") !!}</td>
                                            <td>
                                                <span
                                                    class="badge badge-{{ $item->status_color }}">{{ $item->status_label }}</span>
                                            </td>
                                            <td>
                                                @if (isset($item->photo_proof))
                                                    @php
                                                        $filePath = 'storage/' . $item->photo_proof;
                                                    @endphp
                                                    <a href="{{ $filePath }}" target="_blank" rel="noopener noreferrer">
                                                        <img src="{{ $filePath }}" alt="Foto Bukti"
                                                            style="max-width: 300px">
                                                    </a>
                                                @else
                                                    Tidak ada
                                                @endif
                                            </td>
                                            <td>{{ $item->report_date_label }}</td>
                                            <td>
                                                @if (auth()->user()->role_id == \App\Models\Role::ROLE_USER && isset(auth()->user()->penduduk) && $item->status == 'new')
                                                    <div class="d-flex align-items-center" style="gap: 8px;">
                                                        {{-- Edit --}}
                                                        <a href="/complaint/{{ $item->id }}"
                                                            class="btn btn-sm btn-warning" title="Edit">
                                                            <i class="fas fa-pen"></i>
                                                        </a>

                                                        {{-- Hapus --}}
                                                        <button type="button" class="btn btn-sm btn-danger"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#confirmationDelete-{{ $item->id }}"
                                                            title="Hapus">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                @elseif (auth()->user()->role_id == \App\Models\Role::ROLE_ADMIN)
                                                    <div>
                                                        <form id="formChangeStatus-{{ $item->id }}"
                                                            action="/complaint/update-status/{{ $item->id }}"
                                                            method="post">
                                                            @csrf
                                                            @method('POST')
                                                            <div class="form-group">
                                                                <select name="status" id="status" class="form-control"
                                                                    style="min-width: 150px"
                                                                    oninput="document.getElementById('formChangeStatus-{{ $item->id }}').submit()">
                                                                    @foreach ([
            (object)
    [
                'label' => 'Baru',
                'value' => 'new',
            ],
            (object) [
                'label' => 'Sedang Diproses',
                'value' => 'processing',
            ],
            (object) [
                'label' => 'Selesai',
                'value' => 'completed',
            ],
        ] as $status)
                                                                        <option value="{{ $status->value }}"
                                                                            @selected($item->status == $status->value)>
                                                                            {{ $status->label }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </form>
                                                    </div>
                                                @endif
                                            </td>
                                        </tr>
                                        @include('pages.complaint.confirmation-delete')
                                    @endforeach
                                </tbody>
                            @endif
                        </table>
                    </div>
                    {{-- @dd($complaints) --}}
                    @if ($complaints->lastPage() > 1)
                        <div class="card-footer">
                            {{ $complaints->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
