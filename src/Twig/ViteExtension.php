<?php

namespace App\Twig;

use App\Service\ViteAssetService;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class ViteExtension extends AbstractExtension
{
    private ViteAssetService $viteAssetService;

    public function __construct(ViteAssetService $viteAssetService)
    {
        $this->viteAssetService = $viteAssetService;
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('vite_asset', [$this, 'getAssetUrl']),
            new TwigFunction('vite_css_assets', [$this, 'getCssAssets']),
            new TwigFunction('vite_dev_server', [$this, 'getDevServerUrl']),
            new TwigFunction('vite_is_dev', [$this, 'isDev']),
        ];
    }

    public function getAssetUrl(string $entry): string
    {
        return $this->viteAssetService->getAssetUrl($entry);
    }

    public function getCssAssets(string $entry): array
    {
        return $this->viteAssetService->getCssAssets($entry);
    }

    public function getDevServerUrl(): ?string
    {
        return $this->viteAssetService->getDevServerUrl();
    }

    public function isDev(): bool
    {
        return $this->viteAssetService->isDev();
    }
}
