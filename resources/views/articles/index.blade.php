<h1>Daftar Artikel</h1>
<div>
    <a href="{{ route('home') }}">Home</a>
</div>

@if(auth()->user()->role === 'user')
    <a href="{{ route('articles.create') }}">+ Tambah Artikel</a>
@endif

<ul>
    @foreach($articles as $article)
        <li>
            <strong>{{ $article->title }}</strong> 
            (oleh {{ $article->user->name }})

            <!-- Tombol Hapus -->
            <form action="{{ route('articles.delete', $article->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus artikel ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Hapus</button>
            </form>
        </li>
    @endforeach
</ul>
