<h1>Tulis Artikel Baru</h1>

<form method="POST" action="{{ route('articles.store') }}">
    @csrf
    <input type="text" name="title" placeholder="Judul"><br><br>
    <textarea name="content" placeholder="Isi artikel"></textarea><br><br>
    <button type="submit">Simpan</button>
</form>
