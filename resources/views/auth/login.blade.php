<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>EduSecure - Connexion admin</title>
  <style>
    body{margin:0;min-height:100vh;display:grid;place-items:center;background:#f6f6f8;color:#0d121b;font-family:Lexend,system-ui,sans-serif}
    form{width:min(340px,86vw);background:#fff;padding:32px;border-radius:12px;box-shadow:0 8px 30px #0001}
    label{display:block;font-size:14px;margin:16px 0 6px}
    input,button{box-sizing:border-box;width:100%;padding:11px;border-radius:8px;border:1px solid #cfd7e7;font:inherit}
    button{margin-top:22px;background:#135bec;border:0;color:#fff;cursor:pointer}
  </style>
</head>
<body>
  <form method="post" action="/login">
    @csrf
    <h1 style="margin:0;font-size:22px">EduSecure</h1>
    <p style="color:#4c669a;margin:4px 0">Connexion administrateur</p>
    @error('email') <p role="alert" style="color:#dc2626;font-size:14px">{{ $message }}</p> @enderror
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
    <label for="password">Mot de passe</label>
    <input id="password" name="password" type="password" required>
    <button>Se connecter</button>
  </form>
</body>
</html>
