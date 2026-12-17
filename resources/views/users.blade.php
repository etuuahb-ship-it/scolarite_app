<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>EduSecure - Utilisateurs</title>
  <style>
    body{margin:0;background:#f6f6f8;color:#0d121b;font-family:Lexend,system-ui,sans-serif}
    main{max-width:860px;margin:32px auto;padding:0 16px}
    table,form.new{width:100%;background:#fff;border-radius:12px;padding:8px;box-shadow:0 2px 10px #0001;border-collapse:collapse}
    td,th{padding:10px;text-align:left;border-bottom:1px solid #e7ebf3}
    form.new{display:grid;gap:10px;padding:20px;box-sizing:border-box}
    input,select,button{padding:9px;border-radius:8px;border:1px solid #cfd7e7;font:inherit}
    button.p{background:#135bec;color:#fff;border:0;cursor:pointer}
    .msg{padding:10px;border-radius:8px;background:#e8f7ee}.err{background:#fde8e8;color:#b91c1c}
  </style>
</head>
<body>
<main>
  <p><a href="/profil">&larr; Retour au profil</a></p>
  <h1>Utilisateurs</h1>
  @if(session('ok')) <p class="msg">{{ session('ok') }}</p> @endif
  @if($errors->any()) <p class="msg err" role="alert">{{ $errors->first() }}</p> @endif
  <table>
    <tr><th>Nom</th><th>Email</th><th>Rôle</th><th></th></tr>
    @foreach($users as $u)
      <tr>
        <td>{{ str_replace('|', ' ', $u->name) }}</td>
        <td>{{ $u->email }}</td>
        <td>
          <form method="post" action="/utilisateurs/{{ $u->id }}/role">@csrf
            <select name="role" onchange="this.form.submit()" @disabled($u->id === auth()->id())>
              @foreach(\App\Models\User::ROLES as $k => $l)
                <option value="{{ $k }}" @selected($u->role === $k)>{{ $l }}</option>
              @endforeach
            </select>
          </form>
        </td>
        <td>
          @unless($u->id === auth()->id())
            <form method="post" action="/utilisateurs/{{ $u->id }}" onsubmit="return confirm('Supprimer cet utilisateur ?')">@csrf @method('DELETE')<button>Supprimer</button></form>
          @endunless
        </td>
      </tr>
    @endforeach
  </table>
  <h2>Nouvel utilisateur</h2>
  <form class="new" method="post" action="/utilisateurs">@csrf
    <input name="firstName" placeholder="Prénom" value="{{ old('firstName') }}" required>
    <input name="lastName" placeholder="Nom" value="{{ old('lastName') }}" required>
    <input name="email" type="email" placeholder="Email" value="{{ old('email') }}" required>
    <select name="role">@foreach(\App\Models\User::ROLES as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select>
    <input name="password" type="password" placeholder="Mot de passe (8 caractères minimum)" required>
    <button class="p">Créer le compte</button>
  </form>
</main>
</body>
</html>
