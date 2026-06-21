<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use PDO;

class TestProducts extends TestCase
{
    private $pdo;
    private $request;
    private $response;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
    }

    public function testGetProducts()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->equalTo([]));

        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Product 1'],
                ['id' => 2, 'name' => 'Product 2'],
            ]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('SELECT * FROM products'))
            ->willReturn($stmt);

        $products = new Products($this->pdo);
        $result = $products->getProducts($this->request, $this->response);

        $this->assertIsArray($result);
        $this->assertCount(2, $result);
    }

    public function testGetProductById()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->equalTo([1]));

        $stmt->expects($this->once())
            ->method('fetch')
            ->willReturn(['id' => 1, 'name' => 'Product 1']);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('SELECT * FROM products WHERE id = ?'))
            ->willReturn($stmt);

        $products = new Products($this->pdo);
        $result = $products->getProductById($this->request, $this->response, 1);

        $this->assertIsArray($result);
        $this->assertEquals(1, $result['id']);
    }

    public function testCreateProduct()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->equalTo(['name' => 'New Product']));

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('INSERT INTO products (name) VALUES (?)'))
            ->willReturn($stmt);

        $products = new Products($this->pdo);
        $result = $products->createProduct($this->request, $this->response, ['name' => 'New Product']);

        $this->assertIsArray($result);
        $this->assertEquals('New Product', $result['name']);
    }

    public function testUpdateProduct()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->equalTo(['name' => 'Updated Product', 'id' => 1]));

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('UPDATE products SET name = ? WHERE id = ?'))
            ->willReturn($stmt);

        $products = new Products($this->pdo);
        $result = $products->updateProduct($this->request, $this->response, 1, ['name' => 'Updated Product']);

        $this->assertIsArray($result);
        $this->assertEquals('Updated Product', $result['name']);
    }

    public function testDeleteProduct()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with($this->equalTo([1]));

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('DELETE FROM products WHERE id = ?'))
            ->willReturn($stmt);

        $products = new Products($this->pdo);
        $result = $products->deleteProduct($this->request, $this->response, 1);

        $this->assertIsArray($result);
        $this->assertEquals(1, $result['id']);
    }
}