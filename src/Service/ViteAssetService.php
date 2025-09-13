<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\RequestStack;

class ViteAssetService
{
    private RequestStack $requestStack;
    private string $publicPath;
    private bool $isDev;

    public function __construct(RequestStack $requestStack, string $projectDir)
    {
        $this->requestStack = $requestStack;
        $this->publicPath = $projectDir . '/public';
        $this->isDev = $this->isDevMode();
    }

    private function isDevMode(): bool
    {
        $request = $this->requestStack->getCurrentRequest();
        if (!$request) {
            return false;
        }

        // Vérifier si le serveur Vite est accessible
        $viteUrl = 'http://localhost:5173';
        $context = stream_context_create(['http' => ['timeout' => 1]]);
        $result = @file_get_contents($viteUrl, false, $context);

        return $result !== false;
    }

    public function getAssetUrl(string $entry): string
    {
        if ($this->isDev) {
            return "http://localhost:5173/{$entry}";
        }

        $manifestPath = $this->publicPath . '/build/.vite/manifest.json';

        if (!file_exists($manifestPath)) {
            throw new \RuntimeException('Manifest Vite non trouvé. Exécutez "npm run build" d\'abord.');
        }

        $manifest = json_decode(file_get_contents($manifestPath), true);

        // Chercher l'entrée avec le chemin complet et les extensions possibles
        $extensions = ['.ts', '.js', '.tsx', '.jsx'];
        $fullEntry = null;

        foreach ($extensions as $ext) {
            $testEntry = "assets/{$entry}{$ext}";
            if (isset($manifest[$testEntry])) {
                $fullEntry = $testEntry;
                break;
            }
        }

        if (!$fullEntry) {
            $availableEntries = array_keys($manifest);
            throw new \RuntimeException("L'entrée '{$entry}' n'est pas trouvée dans le manifest Vite. Entrées disponibles: " . implode(', ', $availableEntries));
        }

        return '/build/' . $manifest[$fullEntry]['file'];
    }

    public function getDevServerUrl(): ?string
    {
        return $this->isDev ? 'http://localhost:5173' : null;
    }

    public function isDev(): bool
    {
        return $this->isDev;
    }
}
