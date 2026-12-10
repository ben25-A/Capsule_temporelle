<?php

function render(string $vue, array $data = []): void
{
    extract($data);

    ob_start();
    require __DIR__ . '/../Views/' . $vue . '.php';
    $content = ob_get_clean();

    require __DIR__ . '/../Views/layout.php';
}

function hydrate(string $classe, array $ligne): object
    {
        // Création d'une instance de la classe spécifiée
        $objet = new $classe();
        foreach ($ligne as $colonne => $valeur) {
            $setter = 'set' . str_replace('_', '', ucwords($colonne, '_'));

            if (method_exists($objet, $setter)) {
                $objet->$setter($valeur);
            }
        }
        return $objet;
    }