Ma Liste de Tâches

Petite application web : HTML, CSS, JavaScript et API PHP (stockage JSON).
Lancer en local
    php -S localhost:8000 -t public

Lancer avec Docker
    docker build -t ma-todo:1.0 .
    docker run -d --name todo -p 8000:8000 -v todo-data:/app/data ma-todo:1.0

Tests
    php tests/lint.php
    php tests/run.php

Équipe / règles
Une branche par fonctionnalité, jamais de commit direct sur `main`.
Toute modification passe par une Pull Request relue.