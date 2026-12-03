<?php
class Taches
{
    private string $fichier;

    public function __construct(string $dossier)
    {
        $this->fichier = rtrim($dossier, '/') . '/taches.json';
    }

    public function toutes(): array
    {
        if (!file_exists($this->fichier)) {
            return [];
        }
        $donnees = json_decode(file_get_contents($this->fichier), true);
        return is_array($donnees) ? $donnees : [];
    }

    public function ajouter(string $titre): array
    {
        $titre = trim($titre);
        if ($titre === '') {
            throw new InvalidArgumentException('Le titre est vide');
        }
        $liste = $this->toutes();
        $id = $liste ? max(array_column($liste, 'id')) + 1 : 1;
        $tache = ['id' => $id, 'titre' => $titre];
        $liste[] = $tache;
        $this->ecrire($liste);
        return $tache;
    }

    public function supprimer(int $id): bool
    {
        $liste = $this->toutes();
        $reste = array_values(array_filter($liste, fn($t) => $t['id'] !== $id));
        if (count($reste) === count($liste)) {
            return false;
        }
        $this->ecrire($reste);
        return true;
    }

    private function ecrire(array $liste): void
    {
        file_put_contents(
            $this->fichier,
            json_encode($liste, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
}
