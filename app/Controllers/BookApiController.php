<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\BookRepository;
use Core\Response;

class BookApiController
{
    public function __construct(private BookRepository $books) {}

    public function index(): Response
    {
        return Response::json($this->books->all());
    }

    public function store(): Response
    {
        $payload = $this->jsonBody();
        $titre = trim((string) ($payload['titre'] ?? ''));
        $auteur = trim((string) ($payload['auteur'] ?? ''));

        if ($titre === '' || $auteur === '') {
            return Response::error('Titre et auteur sont obligatoires', 422);
        }

        $livre = $this->books->create([
            'titre'  => $titre,
            'auteur' => $auteur,
        ]);

        return Response::json($livre, 201);
    }

    // TODO 2 — Compléter : basculer disponible / emprunté
    public function toggle(string $id): Response
    {
        // Appelez $this->books->toggleDisponible((int) $id)
        // Si null → Response::error('Livre introuvable', 404)
        // Sinon → Response::json($livre)
        return Response::error('TODO : implémenter toggle()', 501);
    }

    // TODO 3 — Compléter : supprimer un livre
    public function destroy(string $id): Response
    {
        // Si !$this->books->delete((int) $id) → erreur 404
        // Sinon → Response::json(['supprime' => true])
        return Response::error('TODO : implémenter destroy()', 501);
    }

    /** @return array<string, mixed> */
    private function jsonBody(): array
    {
        $raw = file_get_contents('php://input');
        $data = json_decode((string) $raw, true);

        return is_array($data) ? $data : [];
    }
}
