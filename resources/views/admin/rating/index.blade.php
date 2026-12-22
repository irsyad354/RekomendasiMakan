@extends('layouts.panel')

@section('title', 'Rating')
@section('heading', 'Moderasi rating')
@section('subheading', 'Rating menu dari customer. Hapus rating yang tidak wajar atau spam.')

@section('content')
    @if ($ratings->isEmpty())
        <x-empty-state icon="fa-star" judul="Belum ada rating">Rating dari customer akan tampil di sini.</x-empty-state>
    @else
        <div class="card table-wrap">
            <table class="tabel">
                <thead><tr><th>Menu</th><th>Customer</th><th>Rating</th><th>Waktu</th><th><span class="sr-only">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach ($ratings as $r)
                        <tr>
                            <td>
                                <p class="font-medium">{{ $r->menu?->nama_menu }}</p>
                                <p class="text-xs text-muted">{{ $r->menu?->tempatMakan?->nama }}</p>
                            </td>
                            <td class="text-muted">{{ $r->user?->name }}</td>
                            <td class="whitespace-nowrap text-amber-400" aria-label="{{ $r->rating }} bintang">
                                @for ($n = 1; $n <= 5; $n++)<i class="fa-solid fa-star text-xs {{ $n <= $r->rating ? '' : 'text-line' }}"></i>@endfor
                            </td>
                            <td class="whitespace-nowrap text-muted">{{ $r->updated_at->diffForHumans() }}</td>
                            <td class="text-right">
                                <form method="POST" action="{{ route('admin.rating.destroy', $r) }}" data-confirm="Hapus rating ini?" data-confirm-label="Hapus">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-ghost btn-sm text-danger"><i class="fa-regular fa-trash-can"></i><span class="sr-only">Hapus</span></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $ratings->links() }}</div>
    @endif
@endsection
