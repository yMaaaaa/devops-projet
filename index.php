<?php
// index.php (racine du projet)
// Le site se trouve dans public/ : on y redirige le visiteur.
// En production, configurer plutôt la racine web du serveur directement sur public/.

header('Location: public/');
exit;
