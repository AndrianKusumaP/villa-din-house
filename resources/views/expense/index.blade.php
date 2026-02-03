@extends('layouts.app')
@section('title', 'Pengeluaran')

@section('content')
    @push('js')
        @if (session('success'))
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: @json(session('success')),
                        timer: 2000,
                        showConfirmButton: true
                    });
                });
            </script>
        @endif
    @endpush

    <div class="page-heading">
        <div class="page-title mb-3">
            <h3>Data Pengeluaran</h3>
            <p class="text-subtitle text-muted">Pengeluaran operasional villa</p>
        </div>

        {{-- FILTER --}}
        <div class="card mb-3">
            <div class="card-body row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" id="filterDateFrom" class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" id="filterDateTo" class="form-control">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Kategori</label>
                    <select id="filterCategory" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label d-block">&nbsp;</label>
                    <button id="resetFilter" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </button>
                </div>
            </div>
        </div>

        <section class="section">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="card-title">Tabel Pengeluaran</h5>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                        <i class="fa fa-plus"></i> Tambah
                    </button>
                </div>

                <div class="card-body">
                    <table class="table" id="expenseTable">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Kategori</th>
                                <th>Keterangan</th>
                                <th>Jumlah</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($expenses as $i => $e)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $e->date }}</td>
                                    <td>{{ $e->category->name }}</td>
                                    <td>{{ $e->description }}</td>
                                    <td>Rp {{ number_format($e->amount, 0, ',', '.') }}</td>
                                    <td>
                                        {{-- EDIT --}}
                                        <button class="btn btn-sm btn-outline-warning editBtn" data-id="{{ $e->id }}"
                                            data-date="{{ $e->date }}" data-category="{{ $e->expense_category_id }}"
                                            data-description="{{ $e->description }}" data-amount="{{ $e->amount }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        {{-- DELETE --}}
                                        <button class="btn btn-sm btn-outline-danger deleteBtn"
                                            data-id="{{ $e->id }}" data-description="{{ $e->description }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>

    {{-- MODAL TAMBAH EXPENSE --}}
    <div class="modal fade" id="addModal">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('expense.store') }}" class="modal-content">
                @csrf
                <div class="modal-header bg-primary">
                    <h5 class="modal-title white">Tambah Pengeluaran</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Tanggal</label>
                        <input type="date" name="date" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Kategori</label>
                        <div class="input-group">
                            <select name="expense_category_id" id="categorySelect" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                @foreach ($categories as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                            <button type="button" class="btn btn-outline-primary" id="addCategoryBtn">
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Keterangan</label>
                        <textarea name="description" class="form-control"></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Jumlah (Rp)</label>
                        <input type="number" name="amount" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL EDIT EXPENSE --}}
    <div class="modal fade" id="editModal">
        <div class="modal-dialog">
            <form method="POST" id="editForm" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header bg-warning">
                    <h5 class="modal-title white">Edit Pengeluaran</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Tanggal</label>
                        <input type="date" name="date" id="editDate" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Kategori</label>
                        <div class="input-group">
                            <select name="expense_category_id" id="editCategory" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                @foreach ($categories as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                            <button type="button" class="btn btn-outline-primary" id="addCategoryBtnEdit">
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Keterangan</label>
                        <textarea name="description" id="editDescription" class="form-control"></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Jumlah (Rp)</label>
                        <input type="number" name="amount" id="editAmount" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-warning">Update</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL TAMBAH KATEGORI --}}
    <div class="modal fade" id="addCategoryModal">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <form id="addCategoryForm">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Kelola Kategori</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <input type="text" name="name" class="form-control mb-2" placeholder="Nama kategori"
                            required>

                        <ul class="list-group" id="categoryList">
                            @foreach ($categories as $c)
                                <li class="list-group-item d-flex justify-content-between align-items-center"
                                    data-id="{{ $c->id }}">
                                    {{ $c->name }}
                                    <button type="button" class="btn btn-sm btn-outline-danger btnDeleteCategory"
                                        data-id="{{ $c->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-primary w-100">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            let table = $('#expenseTable').DataTable({
                order: [
                    [1, 'desc']
                ]
            });

            // Filter Function
            function loadFiltered() {
                let dateFrom = $('#filterDateFrom').val();
                let dateTo = $('#filterDateTo').val();
                let category = $('#filterCategory').val();

                $.get("{{ route('expense.filter') }}", {
                    date_from: dateFrom,
                    date_to: dateTo,
                    category: category
                }, function(data) {
                    table.clear();

                    data.forEach((e, i) => {
                        table.row.add([
                            i + 1,
                            e.date,
                            e.category.name,
                            e.description,
                            'Rp ' + Number(e.amount).toLocaleString('id-ID'),
                            `
                                <button class="btn btn-sm btn-outline-warning editBtn"
                                    data-id="${e.id}"
                                    data-date="${e.date}"
                                    data-category="${e.expense_category_id}"
                                    data-description="${e.description}"
                                    data-amount="${e.amount}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger deleteBtn"
                                    data-id="${e.id}"
                                    data-description="${e.description}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            `
                        ]);
                    });

                    table.draw(false);
                });
            }

            // Apply Filters
            $('#filterDateFrom, #filterDateTo, #filterCategory').on('change', loadFiltered);

            // Reset Filter
            $('#resetFilter').on('click', function(e) {
                e.preventDefault();
                $('#filterDateFrom').val('');
                $('#filterDateTo').val('');
                $('#filterCategory').val('');
                loadFiltered();
            });

            // Add Category Button
            $('#addCategoryBtn, #addCategoryBtnEdit').on('click', function() {
                $('#addCategoryModal').modal('show');
            });

            // Submit Add Category
            $('#addCategoryForm').on('submit', function(e) {
                e.preventDefault();

                $.ajax({
                    url: "{{ route('expense.category.store') }}",
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(res) {
                        let cat = res.data;

                        // Tambah ke semua select
                        $('#categorySelect, #editCategory, #filterCategory').append(
                            `<option value="${cat.id}" selected>${cat.name}</option>`
                        );

                        // Tambah ke list modal
                        $('#categoryList').append(`
                <li class="list-group-item d-flex justify-content-between align-items-center"
                    data-id="${cat.id}">
                    ${cat.name}
                    <button type="button"
                        class="btn btn-sm btn-outline-danger btnDeleteCategory"
                        data-id="${cat.id}">
                        <i class="bi bi-trash"></i>
                    </button>
                </li>
            `);

                        $('#addCategoryForm')[0].reset();

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: 'Kategori ditambahkan',
                            timer: 1500
                        });
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: xhr.responseJSON.errors.name[0]
                            });
                        }
                    }
                });
            });

            // Delete Category Button
            $(document).on('click', '.btnDeleteCategory', function() {
                let id = $(this).data('id');
                let li = $(this).closest('li');

                Swal.fire({
                    title: 'Hapus kategori?',
                    text: li.text().trim(),
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/expense/category/' + id,
                            type: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(res) {
                                if (res.success) {
                                    li.remove();
                                    $(`option[value="${id}"]`).remove();

                                    Swal.fire('Berhasil', res.message, 'success');
                                }
                            },
                            error: function(xhr) {
                                Swal.fire(
                                    'Gagal',
                                    xhr.responseJSON.message,
                                    'error'
                                );
                            }
                        });
                    }
                });
            });

            // Edit Button
            $(document).on('click', '.editBtn', function() {
                let btn = $(this);
                let id = btn.data('id');

                $('#editForm').attr('action', '/expense/' + id);
                $('#editDate').val(btn.data('date'));
                $('#editCategory').val(btn.data('category'));
                $('#editDescription').val(btn.data('description'));
                $('#editAmount').val(btn.data('amount'));

                $('#editModal').modal('show');
            });

            // Delete Button
            $(document).on('click', '.deleteBtn', function() {
                let btn = $(this);
                let id = btn.data('id');
                let description = btn.data('description');

                Swal.fire({
                    title: 'Hapus Pengeluaran?',
                    html: `Keterangan: <b>${description}</b>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/expense/' + id,
                            type: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(res) {
                                if (res.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil!',
                                        text: res.message,
                                        timer: 2000
                                    }).then(() => {
                                        loadFiltered();
                                    });
                                }
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush
