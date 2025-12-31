@extends('layouts.master')

@section('title', 'Tracks – List | BeatHive')
@section('heading', 'Tracks')
@section('subheading', 'Daftar music tracks dari database beathive.tracks.')

@push('head')
  <link rel="stylesheet" href="{{ asset('assets/extensions/datatables.net-bs5/css/dataTables.bootstrap5.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/compiled/css/table-datatable-jquery.css') }}">
  <style>
    .filter-row .form-select, .filter-row .form-control { min-width: 160px; }
    .pagination-wrapper nav { display: flex; justify-content: flex-end; }
    /* Loading state untuk tombol */
    .btn.loading { opacity: 0.6; pointer-events: none; }
  </style>
@endpush

@section('content')
@auth
<section class="section">
  <div class="card">
    <div class="card-header">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h5 class="card-title mb-0">Tracks Table</h5>
        <div class="d-flex flex-wrap gap-2">
          @if(auth()->user()->role == 1)
            <a href="{{ route('tracks.bulk.import') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-upload"></i> Bulk Import</a>
            <a href="{{ route('tracks.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i> Add Track</a>
          @endif
        </div>
      </div>

      {{-- FILTER BAR --}}
      <form method="GET" action="{{ route('tracks.index') }}" class="mt-3">
        <div class="row g-2 align-items-end filter-row">
          <div class="col-12 col-md">
            <label class="form-label">Search</label>
            <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Title / Artist / Tags">
          </div>
          <div class="col-6 col-md-auto">
            <label class="form-label">Genre</label>
            <select name="genre" class="form-select">
              <option value="">All</option>
              @foreach($genres as $g)
                <option value="{{ $g->id }}" @selected($genreId == $g->id)>{{ $g->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-6 col-md-auto">
            <label class="form-label">Status</label>
            <select name="published" class="form-select">
              <option value="" @selected($published === null)>All</option>
              <option value="1" @selected($published === 1)>Published</option>
              <option value="0" @selected($published === 0)>Draft</option>
            </select>
          </div>
          <div class="col-6 col-md-auto">
            <label class="form-label">Per Page</label>
            <select name="per_page" class="form-select">
              @foreach([10,25,50,100,200] as $pp)
                <option value="{{ $pp }}" @selected($perPage == $pp)>{{ $pp }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-6 col-md-auto">
            <button class="btn btn-outline-primary w-100"><i class="bi bi-filter"></i> Apply</button>
          </div>
          @if($q || $genreId || $published !== null || ($perPage ?? 50) != 50)
            <div class="col-6 col-md-auto">
              <a href="{{ route('tracks.index') }}" class="btn btn-outline-secondary w-100"><i class="bi bi-x-circle"></i> Reset</a>
            </div>
          @endif
        </div>
      </form>
    </div>

    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped align-middle" id="tracks-table">
          <thead>
            <tr>
              <th>Cover</th>
              <th>Title</th>
              <th>Artist</th>
              <th>Genre</th>
              <th>BPM / Key</th>
              <th>Duration</th>
              <th>Status</th>
              <th>Preview</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($tracks as $track)
              <tr>
                {{-- FIX: Menggunakan Accessor cover_url --}}
                <td style="width:70px">
                  <img src="{{ $track->cover_url }}" alt="cover" class="rounded" style="width:56px;height:56px;object-fit:cover">
                </td>

                <td>
                  <div class="fw-semibold">
                    <a href="{{ route('tracks.show', $track) }}">{{ $track->title }}</a>
                  </div>
                  <small class="text-muted">{{ $track->slug }}</small>
                </td>

                <td>{{ $track->artist }}</td>
                <td>{{ optional($track->genre)->name ?? '-' }}</td>
                <td>{{ $track->bpm ?? '-' }} / {{ $track->musical_key ?? '-' }}</td>
                <td>{{ gmdate("i:s", $track->duration_seconds) }}</td>

                {{-- FIX: Tombol Status --}}
                <td>
                  @if(auth()->user()->role == 1)
                    <button type="button"
                      class="btn btn-sm publish-toggle {{ $track->is_published ? 'btn-success' : 'btn-outline-secondary' }}"
                      data-id="{{ $track->id }}"
                      data-url="{{ route('tracks.publish', $track) }}">
                      {{ $track->is_published ? 'Published' : 'Draft' }}
                    </button>
                  @else
                    <span class="badge {{ $track->is_published ? 'bg-success' : 'bg-secondary' }}">
                      {{ $track->is_published ? 'Published' : 'Draft' }}
                    </span>
                  @endif
                </td>

                {{-- FIX: Menggunakan Accessor preview_url --}}
                <td>
                  @if($track->preview_url)
                    <audio src="{{ $track->preview_url }}" controls preload="none" style="width:140px; height:30px;"></audio>
                  @else
                    <span class="text-muted small">-</span>
                  @endif
                </td>

                <td>
                  <div class="d-flex gap-1">
                    @if(auth()->user()->role == 1)
                      <a href="{{ route('tracks.edit', $track) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                      <form action="{{ route('tracks.destroy', $track) }}" method="POST" onsubmit="return confirm('Delete this track?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                      </form>
                    @endif
                    <a href="{{ route('tracks.show', $track) }}" class="btn btn-sm btn-outline-secondary" title="View"><i class="bi bi-eye"></i></a>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="10" class="text-center text-muted py-4">Belum ada data.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      {{-- Pagination Manual --}}
      @if($tracks->total() > 0)
        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap">
            <div class="text-muted small">
                Showing {{ $tracks->firstItem() }} to {{ $tracks->lastItem() }} of {{ $tracks->total() }} entries
            </div>
            <div class="pagination-wrapper">
                {{ $tracks->links() }}
            </div>
        </div>
      @endif
    </div>
  </div>
  @else
    <div class="alert alert-warning mt-4">Harus login.</div>
  @endauth
</section>
@endsection

@push('scripts')
  <script src="{{ asset('assets/extensions/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/extensions/datatables.net/js/jquery.dataTables.min.js') }}"></script>
  <script src="{{ asset('assets/extensions/datatables.net-bs5/js/dataTables.bootstrap5.min.js') }}"></script>
  <script>
    $(function () {
      $('#tracks-table').DataTable({
        paging: false,
        info: false,
        searching: false,
        ordering: false,
        lengthChange: false
      });

      // --- FIX LOGIC TOGGLE PUBLISH ---
      $(document).on('click', '.publish-toggle', function (e) {
        e.preventDefault(); // Mencegah reload
        const btn = $(this);
        const url = btn.data('url');

        // Loading state
        btn.addClass('loading');
        const originalText = btn.text();
        btn.text('...');

        fetch(url, {
          method: 'PATCH',
          headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
            'Content-Type': 'application/json'
          }
        })
        .then(res => {
            if (!res.ok) throw new Error('Network err');
            return res.json();
        })
        .then(json => {
          // Update tombol dengan tegas (Hapus dulu, baru tambah class yang benar)
          if (json.is_published) {
            btn.removeClass('btn-outline-secondary').addClass('btn-success').text('Published');
          } else {
            btn.removeClass('btn-success').addClass('btn-outline-secondary').text('Draft');
          }
        })
        .catch(err => {
          console.error(err);
          alert('Gagal update status.');
          btn.text(originalText); // Kembalikan text jika gagal
        })
        .finally(() => {
          btn.removeClass('loading');
        });
      });
    });
  </script>
@endpush