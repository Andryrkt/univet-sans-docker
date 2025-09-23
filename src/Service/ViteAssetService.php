<?php

namespace App\Service;

use Symfony\Component\HttpFoundation\RequestStack;

class ViteAssetService
{
    private RequestStack $requestStack;
    private string $publicPath;
    private bool $isDev;
    private static ?bool $devModeCache = null;

    public function __construct(RequestStack $requestStack, string $projectDir)
    {
        $this->requestStack = $requestStack;
        $this->publicPath = $projectDir . '/public';
        $this->isDev = $this->isDevMode();
    }

    private function isDevMode(): bool
    {
        // Utiliser le cache statique pour éviter les requêtes répétées
        if (self::$devModeCache !== null) {
            return self::$devModeCache;
        }

        $request = $this->requestStack->getCurrentRequest();
        if (!$request) {
            self::$devModeCache = false;
            return false;
        }

        // Vérifier si le serveur Vite est accessible avec un timeout plus court
        $viteUrl = 'http://localhost:5173';
        $context = stream_context_create([
            'http' => [
                'timeout' => 0.5, // Timeout réduit à 500ms
                'method' => 'HEAD' // Utiliser HEAD au lieu de GET pour être plus rapide
            ]
        ]);

        $headers = @get_headers($viteUrl, 1, $context);
        $isDev = $headers && strpos($headers[0], '200') !== false;

        // Mettre en cache le résultat
        self::$devModeCache = $isDev;
        return $isDev;
    }

    public function getAssetUrl(string $entry): string
    {
        if ($this->isDev) {
            return "http://localhost:5173/assets/{$entry}.ts";
        }

        $manifest = $this->getManifest();
        $fileData = $this->findEntryInManifest($entry, $manifest);

        return '/build/' . $fileData['file'];
    }

    public function getCssAssets(string $entry): array
    {
        if ($this->isDev) {
            return ["http://localhost:5173/assets/app.css"];
        }

        $manifest = $this->getManifest();
        $fileData = $this->findEntryInManifest($entry, $manifest);

        $cssFiles = [];
        if (isset($fileData['css'])) {
            foreach ($fileData['css'] as $cssFile) {
                $cssFiles[] = '/build/' . $cssFile;
            }
        }
        return $cssFiles;
    }

    private function getManifest(): array
    {
        $manifestPath = $this->publicPath . '/build/.vite/manifest.json';

        if (!file_exists($manifestPath)) {
            throw new \RuntimeException('Vite manifest not found. Please run "npm run build".');
        }

        return json_decode(file_get_contents($manifestPath), true);
    }

    private function findEntryInManifest(string $entry, array $manifest): array
    {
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
            throw new \RuntimeException("Entry '{$entry}' not found in Vite manifest. Available entries: " . implode(', ', $availableEntries));
        }

        return $manifest[$fullEntry];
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
