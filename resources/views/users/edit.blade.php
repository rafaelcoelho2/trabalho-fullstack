<h1>Editar Usuário</h1>
<form action="/update/{{ $user->id }}" method="POST">
    @csrf
    <input type="text" name="nome" value="{{ $user->nome }}" required>
    <input type="email" name="email" value="{{ $user->email }}" required>
    <button type="submit">Atualizar</button>
</form>