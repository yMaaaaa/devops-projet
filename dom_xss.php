<?php require_once 'session.php'; ?>
<!DOCTYPE html>
<html><head><meta charset='UTF-8'><title>Bienvenue</title></head>
<body>
  <p><a href="index.php">&larr; Retour à l'accueil</a></p>
  <h1 id='welcome'>Chargement...</h1>
  <div id='theme-display'></div>

  <script>
    // ⚠️ FAILLE 1 : lecture du fragment d'URL (#) injectée dans innerHTML
    // Le fragment (#) n'est JAMAIS envoyé au serveur => invisible dans les logs
    var name = decodeURIComponent(location.hash.substring(1)) || 'visiteur';
    document.getElementById('welcome').innerHTML = 'Bienvenue ' + name;

    // ⚠️ FAILLE 2 : paramètre GET injecté dans innerHTML
    var params = new URLSearchParams(location.search);
    var theme  = params.get('theme') || 'clair';
    document.getElementById('theme-display').innerHTML =
      '<p>Thème actif : <b>' + theme + '</b></p>';
  </script>
</body></html>
