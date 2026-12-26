<?php
declare(strict_types=1);

namespace App\Controller;

use App\Http\Response;
use App\Model\Product;
use App\Model\ProductValidator;
use App\Repository\ProductRepository;
use Twig\Environment;

final class ProductController
{
    public function __construct(
        private ProductRepository $products,
        private ProductValidator $validator,
        private Environment $twig,
    ) {
    }

    public function list(): Response
    {
        return new Response($this->twig->render('list.html.twig', [
            'products' => $this->products->all(),
            'categories' => $this->products->categories(),
        ]));
    }

    public function form(array $data = [], array $errors = [], int $status = 200): Response
    {
        return new Response($this->twig->render('form.html.twig', [
            'data' => $data,
            'errors' => $errors,
            'categories' => $this->products->categories(),
        ]), $status);
    }

    public function create(array $input): Response
    {
        $data = [];
        foreach (['name', 'price', 'stock', 'category_id'] as $key) {
            $value = $input[$key] ?? '';
            $data[$key] = is_string($value) ? trim($value) : '';
        }

        $errors = $this->validator->validate($data);
        if (!array_key_exists($data['category_id'], $this->products->categories())) {
            $errors['category_id'] = 'សូមជ្រើសរើសប្រភេទ';
        }
        if ($errors !== []) {
            return $this->form($data, $errors, 422);
        }

        $this->products->add(new Product(
            null,
            $data['name'],
            $data['price'],
            (int) $data['stock'],
            (int) $data['category_id'],
        ));
        return Response::redirect('/products');
    }
}
