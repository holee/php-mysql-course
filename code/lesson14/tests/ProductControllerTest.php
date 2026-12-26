<?php
declare(strict_types=1);

namespace Tests;

use App\Controller\ProductController;
use App\Model\Product;
use App\Model\ProductValidator;
use App\Repository\InMemoryProductRepository;
use PHPUnit\Framework\TestCase;
use Twig\Environment;
use Twig\Loader\FilesystemLoader;

final class ProductControllerTest extends TestCase
{
    private InMemoryProductRepository $repo;
    private ProductController $controller;

    protected function setUp(): void
    {
        $twig = new Environment(new FilesystemLoader(__DIR__ . '/../templates'));
        $twig->addGlobal('csrf_token', 'test');
        $this->repo = new InMemoryProductRepository();
        $this->controller = new ProductController($this->repo, new ProductValidator(), $twig);
    }

    public function testCreateSavesProductAndRedirects(): void
    {
        $response = $this->controller->create([
            'name' => 'Mouse', 'price' => '8.50', 'stock' => '5', 'category_id' => '1',
        ]);
        self::assertSame(303, $response->status);
        self::assertCount(1, $this->repo->all());
    }

    public function testInvalidInputIsNotSaved(): void
    {
        $response = $this->controller->create(['name' => '']);
        self::assertSame(422, $response->status);
        self::assertCount(0, $this->repo->all());
    }

    public function testListEscapesHtml(): void
    {
        $this->repo->add(new Product(1, '<script>x</script>', '1.00', 1, 1));
        $html = $this->controller->list()->body;
        self::assertStringNotContainsString('<script>', $html);
        self::assertStringContainsString('&lt;script&gt;', $html);
    }
}
