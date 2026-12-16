<?php
declare(strict_types=1);

namespace Controllers;

/**
 * Handles rendering the main landing page.
 */
class HomeController extends BaseController
{
    public function index(): string
    {
        $portfolio = $this->config['portfolio'] ?? [];

        return $this->render('home', [
            'pageTitle' => ($this->config['app']['name'] ?? 'Portfolio') . ' | Junior Software Engineer',
            'portfolio' => $portfolio,
        ]);
    }
}
