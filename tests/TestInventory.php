<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\InventoryController;
use App\Repository\InventoryRepository;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;

class TestInventory extends TestCase
{
    private $inventoryController;
    private $inventoryRepository;

    protected function setUp(): void
    {
        $this->inventoryRepository = $this->createMock(InventoryRepository::class);
        $this->inventoryController = new InventoryController($this->inventoryRepository);
    }

    public function testGetInventory(): void
    {
        $expectedResponse = ['inventory' => ['id' => 1, 'name' => 'Test Inventory']];
        $this->inventoryRepository
            ->expects($this->once())
            ->method('getAll')
            ->willReturn($expectedResponse);

        $response = $this->inventoryController->getInventory();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testPostInventory(): void
    {
        $data = ['name' => 'Test Inventory'];
        $expectedResponse = ['message' => 'Inventory created successfully'];
        $this->inventoryRepository
            ->expects($this->once())
            ->method('create')
            ->with($data)
            ->willReturn($expectedResponse);

        $response = $this->inventoryController->postInventory($data);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testPutInventory(): void
    {
        $id = 1;
        $data = ['name' => 'Updated Test Inventory'];
        $expectedResponse = ['message' => 'Inventory updated successfully'];
        $this->inventoryRepository
            ->expects($this->once())
            ->method('update')
            ->with($id, $data)
            ->willReturn($expectedResponse);

        $response = $this->inventoryController->putInventory($id, $data);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDeleteInventory(): void
    {
        $id = 1;
        $expectedResponse = ['message' => 'Inventory deleted successfully'];
        $this->inventoryRepository
            ->expects($this->once())
            ->method('delete')
            ->with($id)
            ->willReturn($expectedResponse);

        $response = $this->inventoryController->deleteInventory($id);
        $this->assertEquals($expectedResponse, $response);
    }
}



// InventoryController.php

namespace App\Controller;

use App\Repository\InventoryRepository;
use PDO;

class InventoryController
{
    private $inventoryRepository;

    public function __construct(InventoryRepository $inventoryRepository)
    {
        $this->inventoryRepository = $inventoryRepository;
    }

    public function getInventory(): array
    {
        return $this->inventoryRepository->getAll();
    }

    public function postInventory(array $data): array
    {
        return $this->inventoryRepository->create($data);
    }

    public function putInventory(int $id, array $data): array
    {
        return $this->inventoryRepository->update($id, $data);
    }

    public function deleteInventory(int $id): array
    {
        return $this->inventoryRepository->delete($id);
    }
}



// InventoryRepository.php

namespace App\Repository;

use PDO;

class InventoryRepository
{
    private $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getAll(): array
    {
        // Mocked PDO statement
        $stmt = $this->pdo->prepare('SELECT * FROM inventory');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create(array $data): array
    {
        // Mocked PDO statement
        $stmt = $this->pdo->prepare('INSERT INTO inventory (name) VALUES (:name)');
        $stmt->execute($data);
        return ['message' => 'Inventory created successfully'];
    }

    public function update(int $id, array $data): array
    {
        // Mocked PDO statement
        $stmt = $this->pdo->prepare('UPDATE inventory SET name = :name WHERE id = :id');
        $stmt->execute($data);
        return ['message' => 'Inventory updated successfully'];
    }

    public function delete(int $id): array
    {
        // Mocked PDO statement
        $stmt = $this->pdo->prepare('DELETE FROM inventory WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return ['message' => 'Inventory deleted successfully'];
    }
}