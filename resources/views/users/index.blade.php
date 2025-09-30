<h1>Daftar User</h1>

<ul>
    @foreach($users as $user)
        <li>{{ $user->name }} ({{ $user->role }})</li>
    @endforeach
</ul>
