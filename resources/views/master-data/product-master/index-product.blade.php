<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="container p-4 mx-auto">
        <div class="overflow-x-auto">

            {{-- Alert sukses / error --}}
            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-50 p-4 text-green-600">
                    {{ session('success') }}
                </div>
            @elseif(session('error'))
                <div class="mb-4 rounded-lg bg-red-50 p-4 text-red-600">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Form pencarian + tombol aksi --}}
            <form method="GET" action="{{ route('product-index') }}" class="mb-6 flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..."
                        class="rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                    <button type="submit"
                        class="flex items-center gap-2 rounded-lg bg-green-500 px-4 py-2 text-white shadow-lg hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                        <i class="fa-solid fa-magnifying-glass"></i> Cari
                    </button>
                </div>

                <div class="flex flex-wrap items-center gap-3 ml-auto">
                    <!-- Export to Excel -->
                    <a href="{{ route('product.export', request()->query()) }}"
                        class="flex items-center gap-2 px-5 py-2.5 text-white bg-green-500 border border-green-500 rounded-lg shadow-lg hover:bg-green-600 focus:ring-2 focus:ring-green-400 transition">
                        <i class="fa-solid fa-file-excel"></i>
                        Export Excel
                    </a>

                    <!-- Export to PDF -->
                    <a href="{{ route('product.export.pdf', request()->query()) }}"
                        class="flex items-center gap-2 px-5 py-2.5 text-white bg-red-500 border border-red-500 rounded-lg shadow-lg hover:bg-red-600 focus:ring-2 focus:ring-red-400 transition">
                        <i class="fa-solid fa-file-pdf"></i>
                        Export PDF
                    </a>

                    <!-- Export to JPG -->
                    <a href="{{ route('product.export.jpg', request()->query()) }}"
                        class="flex items-center gap-2 px-5 py-2.5 text-white bg-blue-500 border border-blue-500 rounded-lg shadow-lg hover:bg-blue-600 focus:ring-2 focus:ring-blue-400 transition">
                        <i class="fa-solid fa-image"></i>
                        Export JPG
                    </a>

                    <!-- Tambah Produk -->
                    <a href="{{ route('product-create') }}"
                        class="flex items-center gap-2 px-5 py-2.5 text-white bg-emerald-500 border border-emerald-500 rounded-lg shadow-lg hover:bg-emerald-600 focus:ring-2 focus:ring-emerald-400 transition">
                        <i class="fa-solid fa-plus"></i>
                        Add Product
                    </a>
                </div>
            </form>

            {{-- Tabel Produk --}}
            <table class="min-w-full border border-collapse border-gray-200">
                <thead>
                    <tr class="bg-gray-100 text-gray-600">
                        <th class="px-4 py-2 border border-gray-200 text-left">ID</th>

                        {{-- Kolom Sort Dinamis --}}
                        @foreach (['product_name' => 'Product Name', 'unit' => 'Unit', 'type' => 'Type', 'information' => 'Information', 'qty' => 'Qty', 'producer' => 'Producer'] as $column => $label)
                            @php
                                $currentSort = request('sort');
                                $currentDirection = request('direction');
                                $nextDirection = $currentSort === $column && $currentDirection === 'asc' ? 'desc' : 'asc';
                                $sortUrl = route('product-index', array_merge(request()->all(), [
                                    'sort' => $column,
                                    'direction' => $nextDirection,
                                ]));
                            @endphp
                            <th class="px-4 py-2 border border-gray-200 text-left">
                                <a href="{{ $sortUrl }}" class="flex items-center justify-between hover:text-green-600">
                                    {{ $label }}
                                    @if ($currentSort === $column)
                                        <i
                                            class="fa-solid {{ $currentDirection === 'asc' ? 'fa-sort-up text-green-600' : 'fa-sort-down text-green-600' }}"></i>
                                    @else
                                        <i class="fa-solid fa-sort text-gray-400"></i>
                                    @endif
                                </a>
                            </th>
                        @endforeach

                        <th class="px-4 py-2 border border-gray-200 text-left">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($data as $item)
                        <tr class="bg-white hover:bg-gray-50 transition">
                            <td class="px-4 py-2 border border-gray-200">{{ $item->id }}</td>
                            <td class="px-4 py-2 border border-gray-200 hover:text-blue-500 hover:underline">
                                <a href="{{ route('product-detail', $item->id) }}">{{ $item->product_name }}</a>
                            </td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->unit }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->type }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->information }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->qty }}</td>
                            <td class="px-4 py-2 border border-gray-200">{{ $item->producer }}</td>
                            <td class="px-4 py-2 border border-gray-200">
                                <a href="{{ route('product-edit', $item->id) }}"
                                    class="px-2 text-blue-600 hover:text-blue-800">Edit</a>
                                <button class="px-2 text-red-600 hover:text-red-800"
                                    onclick="confirmDelete('{{ route('product-deleted', $item->id) }}')">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-4 text-center text-2xl font-bold text-red-600">No Products Found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination --}}
            <div class="mt-4">
                {{ $data->appends(['search' => request('search'), 'sort' => request('sort'), 'direction' => request('direction')])->links() }}
            </div>
        </div>
    </div>

    {{-- Script konfirmasi hapus --}}
    <script>
        function confirmDelete(deleteUrl) {
            if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = deleteUrl;

                form.innerHTML = `
                    @csrf
                    @method('DELETE')
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</x-app-layout>